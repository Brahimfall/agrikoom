<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\JobOffer;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\MarketPrice;
use App\Models\User;
use App\Support\BestDeals;
use App\Support\ListingViews;
use App\Support\Related;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(): View
    {
        $activeListings = Listing::query()->active();
        $categoryTiles = Category::query()
            ->where('is_active', true)
            ->withCount(['listings as active_listings_count' => fn ($query) => $query->active()])
            ->orderByRaw("CASE name WHEN 'Cereales' THEN 1 WHEN 'Legumes' THEN 2 WHEN 'Elevage' THEN 3 WHEN 'Materiel agricole' THEN 4 WHEN 'Intrants' THEN 5 WHEN 'Fruits' THEN 6 WHEN 'Tubercules' THEN 7 ELSE 99 END")
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category) => $category->active_listings_count > 0)
            ->values();

        return view('listings.index', [
            'stats' => [
                'active' => (clone $activeListings)->count(),
                'offers' => (clone $activeListings)->where('type', 'offer')->count(),
                'requests' => (clone $activeListings)->where('type', 'request')->count(),
                'categories' => $categoryTiles->count(),
            ],
            'categoryTiles' => $categoryTiles,
            'bestDeals' => BestDeals::get(),
            'jobOffers' => JobOffer::query()
                ->active()
                ->orderByDesc('is_featured')
                ->orderByRaw('CASE WHEN deadline IS NULL THEN 1 ELSE 0 END')
                ->orderBy('deadline')
                ->limit(4)
                ->get(),
            'jobOfferCount' => JobOffer::query()->active()->count(),
            'marketPrices'  => MarketPrice::query()->active()->get(),
            'marketPricesLastUpdated' => MarketPrice::query()->max('updated_at'),
            'latestArticles' => Article::query()->published()->limit(3)->get(),
        ]);
    }

    public function create(): View
    {
        return view('listings.form', $this->formViewData());
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveListing($request);
    }

    public function show(Listing $listing): View
    {
        $listing->load(['category', 'photos', 'user']);

        $isPubliclyVisible = $listing->status === 'active'
            && ($listing->expires_at === null || $listing->expires_at->isFuture());

        abort_if(! $isPubliclyVisible && Auth::id() !== $listing->user_id && ! Auth::user()?->is_admin, 404);

        if ($isPubliclyVisible && Auth::id() !== $listing->user_id) {
            ListingViews::record($listing);
        }

        return view('listings.show', [
            'listing' => $listing,
            'relatedListings' => Related::listings($listing),
            'relatedArticles' => Related::articles($listing),
        ]);
    }

    public function edit(Listing $listing): View
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        return view('listings.form', $this->formViewData($listing->load('photos')));
    }

    public function update(Request $request, Listing $listing): RedirectResponse
    {
        return $this->saveListing($request, $listing);
    }

    private function formViewData(?Listing $listing = null): array
    {
        $isAdmin = (bool) Auth::user()?->is_admin;

        return [
            'listing'    => $listing,
            'categories' => Category::query()->where('is_active', true)->orderBy('name')->get(),
            'vendors'    => $isAdmin
                ? User::query()->orderBy('name')->get(['id', 'name', 'phone', 'email', 'location'])
                : collect(),
            'vendorMode' => old('vendor_mode', request()->query('vendor_mode') === 'new' ? 'new' : 'existing'),
        ];
    }

    private function saveListing(Request $request, ?Listing $listing = null): RedirectResponse
    {
        if ($listing) {
            abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);
        }

        $title = trim((string) $request->input('title', ''));
        $product = trim((string) $request->input('product', ''));
        if ($title === '' && $product !== '') {
            $title = $product;
        } elseif ($product === '' && $title !== '') {
            $product = $title;
        }

        $vendorNewName = trim((string) $request->input('vendor_new_name', ''));
        $vendorNewPhone = trim((string) $request->input('vendor_new_phone', ''));
        $vendorNewLocation = trim((string) $request->input('vendor_new_location', ''));

        $location = trim((string) $request->input('location', ''));
        if ($location === '') {
            $location = $vendorNewLocation !== ''
                ? $vendorNewLocation
                : (Auth::user()?->location ?: 'Sénégal');
        }

        $isAdmin = (bool) Auth::user()?->is_admin;
        $vendorMode = (string) $request->input('vendor_mode', 'existing');
        if ($isAdmin && ($vendorNewName !== '' || $vendorNewPhone !== '')) {
            $vendorMode = 'new';
        }
        if ($isAdmin && $vendorMode === 'new' && $vendorNewLocation === '') {
            $vendorNewLocation = $location;
        }

        $request->merge([
            'title'               => $title,
            'product'             => $product,
            'location'            => $location,
            'vendor_mode'         => $vendorMode,
            'vendor_new_location' => $vendorNewLocation,
        ]);

        $rules = [
            'type'              => ['required', 'in:offer,request'],
            'title'             => ['required', 'string', 'max:160'],
            'product'           => ['required', 'string', 'max:120'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'category_id'       => ['required', 'exists:categories,id'],
            'quantity'          => ['nullable', 'numeric', 'min:0'],
            'unit'              => ['nullable', 'string', 'max:40'],
            'price'             => ['nullable', 'numeric', 'min:0'],
            'location'          => ['required', 'string', 'max:255'],
            'availability_type' => ['required', 'in:immediate,later'],
            'photos'            => ['nullable', 'array', 'max:5'],
            'photos.*'          => ['image', 'max:5120'],
        ];

        if ($request->input('availability_type') === 'later') {
            $rules['available_from'] = ['required', 'date'];
        }

        $messages = [
            'title.required'            => 'Le titre de l\'annonce est obligatoire.',
            'product.required'          => 'Le nom du produit est obligatoire.',
            'category_id.required'      => 'Veuillez choisir une catégorie pour votre produit.',
            'category_id.exists'        => 'La catégorie choisie est invalide.',
            'location.required'         => 'La localisation est obligatoire.',
            'quantity.numeric'          => 'La quantité doit être un nombre valide.',
            'price.numeric'             => 'Le prix doit être un nombre valide.',
            'available_from.required'   => 'Veuillez indiquer la date de disponibilité.',
            'photos.max'                => 'Une annonce ne peut pas dépasser 5 photos.',
            'photos.*.image'            => 'Chaque fichier doit être une image valide.',
            'photos.*.max'              => 'Chaque image ne doit pas dépasser 5 Mo.',
        ];

        if ($isAdmin && $vendorMode === 'new') {
            $rules['vendor_new_name']     = ['required', 'string', 'max:120'];
            $rules['vendor_new_phone']    = ['required', 'string', 'max:30'];
            $rules['vendor_new_email']    = ['nullable', 'email', 'max:120'];
            $rules['vendor_new_location'] = ['nullable', 'string', 'max:255'];
            $messages['vendor_new_name.required']  = 'Le nom du nouveau client/vendeur est obligatoire.';
            $messages['vendor_new_phone.required'] = 'Le numéro de téléphone du client est obligatoire.';
        }

        $data = $request->validate($rules, $messages);

        $uploadedPhotos = $request->file('photos', []);
        $existingPhotoCount = $listing ? $listing->photos()->count() : 0;
        if ($existingPhotoCount + count($uploadedPhotos) > 5) {
            return back()->withInput()->withErrors([
                'photos' => 'Une annonce ne peut pas dépasser 5 photos.',
            ]);
        }

        $targetUserId = Auth::id();

        if ($isAdmin) {
            if ($vendorMode === 'new') {
                $targetUserId = $this->resolveOrCreateClientUser(
                    $vendorNewName,
                    $vendorNewPhone,
                    trim((string) $request->input('vendor_new_email', '')),
                    $vendorNewLocation ?: $location,
                );
            } elseif ((int) $request->input('user_id') > 0) {
                $targetUserId = (int) $request->input('user_id');
            }
        } elseif ($listing) {
            $targetUserId = $listing->user_id;
        }

        $finalAvailableFrom = $data['availability_type'] === 'immediate'
            ? now()->toDateString()
            : ($request->input('available_from') ?: now()->toDateString());

        $listingData = [
            'user_id'        => $targetUserId,
            'category_id'    => (int) $data['category_id'],
            'type'           => $data['type'],
            'title'          => $data['title'],
            'product'        => $data['product'],
            'description'    => $data['description'] ?? null,
            'quantity'       => isset($data['quantity']) && $data['quantity'] !== '' ? (float) $data['quantity'] : null,
            'unit'           => $this->normalizeUnit($data['unit'] ?? null),
            'price'          => isset($data['price']) && $data['price'] !== '' ? (float) $data['price'] : null,
            'is_negotiable'  => $request->boolean('is_negotiable'),
            'location'       => $data['location'],
            'available_from' => $finalAvailableFrom,
            'expires_at'     => $listing?->expires_at ?? Listing::newExpiry(),
            'status'         => $listing?->status ?? 'active',
        ];

        try {
            $savedListing = $listing
                ? tap($listing)->update($listingData)
                : Listing::create($listingData);

            $lastSortOrder = $savedListing->photos()->max('sort_order');
            $nextSortOrder = $lastSortOrder === null ? 0 : (int) $lastSortOrder + 1;

            foreach ($uploadedPhotos as $index => $photo) {
                $savedListing->photos()->create([
                    'path'       => $photo->store('listings', 'public'),
                    'sort_order' => $nextSortOrder + $index,
                ]);
            }

            return redirect()
                ->route('listings.show', $savedListing)
                ->with('status', 'Annonce enregistrée avec succès.');
        } catch (\Throwable $e) {
            Log::error('Erreur enregistrement annonce: ' . $e->getMessage(), ['exception' => $e]);

            return back()->withInput()->withErrors([
                'general' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage(),
            ]);
        }
    }

    private function normalizeUnit(?string $unit): string
    {
        $unit = mb_strtolower(trim((string) $unit));

        return match ($unit) {
            '', 'kilo', 'kilos', 'kgs' => 'kg',
            'unite', 'unité', 'unites', 'unités', 'piece', 'pièce', 'pieces', 'pièces' => 'pièce',
            'tonnes', 't' => 'tonne',
            'sacs' => 'sac',
            'litres', 'l' => 'litre',
            'tetes', 'têtes', 'tete' => 'tête',
            default => $unit,
        };
    }

    private function resolveOrCreateClientUser(string $name, string $rawPhone, string $rawEmail, string $location): int
    {
        $digits = preg_replace('/\D+/', '', $rawPhone);

        $existingUser = User::where('phone', $rawPhone)->first();
        if (! $existingUser && strlen($digits) >= 9) {
            $existingUser = User::where('phone', 'LIKE', '%' . substr($digits, -9))->first();
        }

        if ($existingUser) {
            if ($existingUser->id !== Auth::id()) {
                $updates = array_filter([
                    'name'     => $name !== '' ? $name : null,
                    'location' => $location !== '' ? $location : null,
                ]);
                if ($updates !== []) {
                    $existingUser->update($updates);
                }
            }

            return $existingUser->id;
        }

        $email = $rawEmail !== '' ? $rawEmail : null;
        if ($email && User::where('email', $email)->exists()) {
            $email = null;
        }

        $newVendor = User::create([
            'name'              => $name,
            'phone'             => $rawPhone,
            'email'             => $email,
            'password'          => Hash::make(Str::random(32)),
            'location'          => $location ?: 'Sénégal',
            'actor_type'        => 'producer',
            'is_admin'          => false,
            'phone_verified_at' => now(),
        ]);

        return $newVendor->id;
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        foreach ($listing->photos as $photo) {
            $photo->deleteFileIfUnused();
        }

        $listing->delete();

        return redirect()->route('listings.mine')->with('status', 'Annonce supprimée avec succès.');
    }

    public function destroyPhoto(Listing $listing, ListingPhoto $photo): RedirectResponse
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        $photo->delete();
        $photo->deleteFileIfUnused();

        return redirect()->route('listings.edit', $listing)->with('status', 'Photo supprimée avec succès.');
    }

    public function setMainPhoto(Listing $listing, ListingPhoto $photo): RedirectResponse
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        $otherPhotos = $listing->photos()->whereKeyNot($photo->id)->orderBy('id')->get();

        $photo->update(['sort_order' => 0]);
        foreach ($otherPhotos as $index => $otherPhoto) {
            $otherPhoto->update(['sort_order' => $index + 1]);
        }

        return redirect()->route('listings.edit', $listing)->with('status', 'Photo principale mise à jour.');
    }

    public function mine(): View
    {
        $user = Auth::user();
        $isAdmin = (bool) $user->is_admin;
        $filter = request('filter', $isAdmin ? 'all' : 'mine');

        $query = Listing::query()->with(['category', 'photos', 'user'])->withCount([
            'contactEvents as whatsapp_clicks' => fn ($q) => $q->where('channel', 'whatsapp'),
            'contactEvents as phone_clicks' => fn ($q) => $q->where('channel', 'phone'),
            'contactRequests as requests_count',
        ]);

        if (! $isAdmin || $filter === 'mine') {
            $query->where('user_id', $user->id);
        }

        if ($isAdmin && request()->filled('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        // Comptés avant les filtres de statut et de recherche, sur les mêmes annonces que l'onglet affiché.
        $expiredCount = (clone $query)->expired()->count();
        $soonCount = (clone $query)->expiringSoon()->count();

        $status = request('status');
        match (true) {
            blank($status) => null,
            $status === 'expired' => $query->expired(),
            $status === 'soon' => $query->expiringSoon()->orderBy('expires_at'),
            $status === 'active' => $query->active(),
            default => $query->where('status', $status),
        };

        if (request()->filled('search')) {
            $search = trim((string) request('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('product', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $listings = $query->latest()->paginate(15)->withQueryString();

        return view('listings.mine', [
            'listings' => $listings,
            'isAdmin' => $isAdmin,
            'currentFilter' => $filter,
            'expiredCount' => $expiredCount,
            'soonCount' => $soonCount,
            'allCount' => $isAdmin ? Listing::query()->count() : null,
            'myCount' => $user->listings()->count(),
            'showViews' => ListingViews::available(),
            'newRequestsCount' => \App\Models\ContactRequest::query()->where('seller_id', $user->id)->where('contacted_at', '>=', now()->subDays(30))->count(),
            'sellers' => $isAdmin ? \App\Models\User::has('listings')->orderBy('name')->get(['id', 'name', 'phone']) : collect(),
        ]);
    }

    public function markSold(Listing $listing): RedirectResponse
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        $listing->update(['status' => 'sold']);

        return back()->with('status', 'Annonce marquée comme vendue.');
    }

    public function renew(Listing $listing): RedirectResponse
    {
        abort_unless(Auth::id() === $listing->user_id || Auth::user()?->is_admin, 403);

        $listing->update([
            'status' => 'active',
            'expires_at' => Listing::newExpiry(),
        ]);

        return back()->with('status', 'Annonce renouvelée pour '.Listing::MONTHS_ONLINE.' mois.');
    }
}
