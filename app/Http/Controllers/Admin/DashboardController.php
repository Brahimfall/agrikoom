<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactEvent;
use App\Models\JobOffer;
use App\Models\Listing;
use App\Models\MarketPrice;
use App\Models\User;
use App\Support\DashboardStats;
use App\Support\ListingViews;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless($request->user()?->is_admin, 403);

        return view('admin.dashboard', [
            'stats' => (new DashboardStats((string) $request->query('period', 'month')))->toArray(),
            'performance' => DashboardStats::performance(),
            'countedSince' => Carbon::parse(ListingViews::COUNTED_SINCE)->format('d/m/Y'),
            'activities' => $this->recentActivities(),
            'sellersToVerify' => User::query()
                ->has('listings')
                ->whereNull('phone_verified_at')
                ->withCount(['listings', 'receivedContactEvents'])
                ->orderByDesc('listings_count')
                ->limit(6)
                ->get(),
            'sections' => [
                ['Annonces', Listing::query()->active()->count().' en ligne', route('listings.mine'), 'Publier', route('listings.create')],
                ['Offres d\'emploi', JobOffer::query()->active()->count().' actives', route('admin.jobs.index'), 'Publier', route('admin.jobs.create')],
                ['Filières', Category::query()->where('is_active', true)->count().' actives', route('admin.categories.index'), 'Ajouter', route('admin.categories.create')],
                ['Prix du marché', MarketPrice::query()->where('is_active', true)->count().' cours affichés', route('admin.mercuriale.index'), 'Ajouter', route('admin.mercuriale.create')],
                ['Blog', Article::query()->where('status', 'published')->count().' articles publiés', route('admin.articles.index'), 'Rédiger', route('admin.articles.create')],
            ],
        ]);
    }

    /** Chiffres d'une période, demandés par la page sans la recharger. */
    public function stats(Request $request): JsonResponse
    {
        abort_unless($request->user()?->is_admin, 403);

        return response()->json((new DashboardStats((string) $request->query('period', 'month')))->toArray());
    }

    private function recentActivities(): Collection
    {
        $roles = ['producer' => 'Producteur', 'seller' => 'Vendeur', 'buyer' => 'Acheteur', 'both' => 'Vendeur et acheteur'];

        $events = ContactEvent::query()->with(['listing', 'seller'])->latest()->limit(8)->get()
            ->map(fn (ContactEvent $e) => [
                'kind' => $e->channel,
                'title' => ['whatsapp' => 'Clic WhatsApp', 'phone' => 'Clic sur Appeler'][$e->channel] ?? 'Demande par formulaire',
                'detail' => $e->listing?->title ?? 'Page du vendeur',
                'meta' => $e->seller?->name ?? 'Vendeur supprimé',
                'at' => $e->created_at,
            ]);

        $users = User::query()->latest()->limit(4)->get()
            ->map(fn (User $u) => [
                'kind' => 'user',
                'title' => 'Nouvelle inscription',
                'detail' => $u->name,
                'meta' => collect([$roles[$u->actor_type] ?? 'Membre', $u->location])->filter()->implode(', '),
                'at' => $u->created_at,
            ]);

        return $events->concat($users)->sortByDesc('at')->take(8)->values();
    }
}
