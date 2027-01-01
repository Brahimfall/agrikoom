<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobOfferController as AdminJobOfferController;
use App\Http\Controllers\Admin\MarketPriceController as AdminMarketPriceController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PushController;
use App\Http\Controllers\ContactRequestController;
use App\Http\Controllers\ContactSellerController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\TrackContactClickController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/annonces', [ListingController::class, 'index'])->name('listings.index');
Route::get('/produits', [ProductController::class, 'index'])->name('products.index');
Route::get('/annonces/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::post('/annonces/{listing}/contact', ContactSellerController::class)->middleware('throttle:6,1')->name('listings.contact');
Route::get('/vendeurs/{user}', [SellerController::class, 'show'])->whereNumber('user')->name('sellers.show');
Route::post('/annonces/{listing}/track-contact', TrackContactClickController::class)->middleware('throttle:60,1')->name('listings.track-contact');
Route::post('/vendeurs/{user}/track-contact', [TrackContactClickController::class, 'seller'])->whereNumber('user')->middleware('throttle:60,1')->name('sellers.track-contact');
Route::get('/emplois', [JobOfferController::class, 'index'])->name('jobs.index');
Route::get('/emplois/{jobOffer}', [JobOfferController::class, 'show'])->name('jobs.show');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{article:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::view('/credits-photos', 'credits')->name('credits');
Route::view('/qui-sommes-nous', 'about')->name('about');
Route::get('/prix-agricoles-senegal', fn () => view('prices', [
    'prices' => \App\Support\Geo::prices(),
    'categories' => \App\Models\Category::query()->where('is_active', true)
        ->withCount(['listings as active_count' => fn ($q) => $q->active()->where('type', 'offer')])
        ->orderBy('name')->get()->where('active_count', '>', 0),
]))->name('prices.index');

/* Notifications des visiteurs. Sans jeton CSRF : l'application et le service worker n'ont pas de page Laravel. */
Route::get('/notifications/cle', [PushController::class, 'key'])->middleware('throttle:60,1')->name('push.key');
Route::get('/notifications/derniere', [PushController::class, 'latest'])->name('push.latest');
Route::withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)->middleware('throttle:20,1')->group(function () {
    Route::post('/notifications/abonnement', [PushController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/notifications/desabonnement', [PushController::class, 'unsubscribe'])->name('push.unsubscribe');
});

Route::get('/sitemap.xml', function () {
    $xml = \Illuminate\Support\Facades\Cache::remember('agrikoom.sitemap.v5', 3600, function () {
        $urls = [
            ['loc' => url('/').'/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('products.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('jobs.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        $prices = \App\Support\Geo::prices();
        if ($prices->isNotEmpty()) {
            $urls[] = [
                'loc' => route('prices.index'),
                'lastmod' => \App\Support\Geo::pricesDate($prices)->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ];
        }

        foreach (\App\Models\Category::query()->where('is_active', true)->whereHas('listings', fn ($q) => $q->active()->where('type', 'offer'))->withMax(['listings as last_listing_at' => fn ($q) => $q->active()->where('type', 'offer')], 'updated_at')->get() as $cat) {
            $urls[] = [
                'loc' => route('products.index', ['category' => $cat->slug]),
                'lastmod' => \Illuminate\Support\Carbon::parse($cat->last_listing_at)->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'daily',
            ];
        }

        foreach (\App\Models\Listing::query()->active()->latest()->limit(500)->get(['id', 'updated_at']) as $listing) {
            $urls[] = [
                'loc' => route('listings.show', $listing),
                'lastmod' => $listing->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ];
        }

        foreach (\App\Models\JobOffer::query()->active()->latest()->limit(200)->get(['slug', 'updated_at']) as $job) {
            $urls[] = [
                'loc' => route('jobs.show', $job),
                'lastmod' => $job->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ];
        }

        foreach (\App\Models\Article::query()->where('status', 'published')->latest()->limit(200)->get(['slug', 'updated_at']) as $article) {
            $urls[] = [
                'loc' => route('blog.show', $article->slug),
                'lastmod' => $article->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        $out = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $out .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $u) {
            $out .= "  <url>\n";
            $out .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            if (!empty($u['lastmod'])) {
                $out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            }
            $out .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $out .= '    <priority>' . $u['priority'] . "</priority>\n";
            $out .= "  </url>\n";
        }
        $out .= "</urlset>\n";

        return $out;
    });

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

/* Résumé du site pour les assistants IA (llmstxt.org) */
Route::get('/llms.txt', fn () => response(
    \Illuminate\Support\Facades\Cache::remember('agrikoom.llms.v1', 3600, fn () => \App\Support\Geo::llms()),
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8']
))->name('llms');

Route::get('/dashboard', function () {
    if (auth()->user()?->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/admin', AdminDashboardController::class)->name('admin.dashboard.short');
    Route::get('/admin/dashboard', AdminDashboardController::class)->name('admin.dashboard');
    Route::get('/admin/dashboard/stats', [AdminDashboardController::class, 'stats'])->name('admin.dashboard.stats');
    Route::get('/admin/emplois', [AdminJobOfferController::class, 'index'])->name('admin.jobs.index');
    Route::get('/admin/emplois/ajouter', [AdminJobOfferController::class, 'create'])->name('admin.jobs.create');
    Route::post('/admin/emplois', [AdminJobOfferController::class, 'store'])->name('admin.jobs.store');
    Route::get('/admin/emplois/{jobOffer}/modifier', [AdminJobOfferController::class, 'edit'])->name('admin.jobs.edit');
    Route::patch('/admin/emplois/{jobOffer}', [AdminJobOfferController::class, 'update'])->name('admin.jobs.update');
    Route::delete('/admin/emplois/{jobOffer}', [AdminJobOfferController::class, 'destroy'])->name('admin.jobs.destroy');

    Route::get('/admin/mercuriale', [AdminMarketPriceController::class, 'index'])->name('admin.mercuriale.index');
    Route::get('/admin/mercuriale/ajouter', [AdminMarketPriceController::class, 'create'])->name('admin.mercuriale.create');
    Route::post('/admin/mercuriale', [AdminMarketPriceController::class, 'store'])->name('admin.mercuriale.store');
    Route::get('/admin/mercuriale/{marketPrice}/modifier', [AdminMarketPriceController::class, 'edit'])->name('admin.mercuriale.edit');
    Route::patch('/admin/mercuriale/{marketPrice}', [AdminMarketPriceController::class, 'update'])->name('admin.mercuriale.update');
    Route::patch('/admin/mercuriale/{marketPrice}/toggle', [AdminMarketPriceController::class, 'toggle'])->name('admin.mercuriale.toggle');
    Route::delete('/admin/mercuriale/{marketPrice}', [AdminMarketPriceController::class, 'destroy'])->name('admin.mercuriale.destroy');

    Route::get('/admin/articles', [AdminArticleController::class, 'index'])->name('admin.articles.index');
    Route::get('/admin/articles/creer', [AdminArticleController::class, 'create'])->name('admin.articles.create');
    Route::post('/admin/articles', [AdminArticleController::class, 'store'])->name('admin.articles.store');
    Route::post('/admin/articles/images', [AdminArticleController::class, 'uploadImage'])->name('admin.articles.images.store');
    Route::get('/admin/articles/{article}/modifier', [AdminArticleController::class, 'edit'])->name('admin.articles.edit');
    Route::patch('/admin/articles/{article}', [AdminArticleController::class, 'update'])->name('admin.articles.update');
    Route::patch('/admin/articles/{article}/toggle', [AdminArticleController::class, 'toggle'])->name('admin.articles.toggle');
    Route::delete('/admin/articles/{article}', [AdminArticleController::class, 'destroy'])->name('admin.articles.destroy');

    Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/admin/categories/creer', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{category}/modifier', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::patch('/admin/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::patch('/admin/categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])->name('admin.categories.toggle');
    Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    Route::get('/publier', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/publier', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/mes-annonces', [ListingController::class, 'mine'])->name('listings.mine');
    Route::get('/annonces/{listing}/modifier', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/annonces/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/annonces/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::patch('/annonces/{listing}/vendue', [ListingController::class, 'markSold'])->name('listings.sold');
    Route::patch('/annonces/{listing}/renouveler', [ListingController::class, 'renew'])->name('listings.renew');
    Route::delete('/annonces/{listing}/photos/{photo}', [ListingController::class, 'destroyPhoto'])->scopeBindings()->name('listings.photos.destroy');
    Route::patch('/annonces/{listing}/photos/{photo}/principale', [ListingController::class, 'setMainPhoto'])->scopeBindings()->name('listings.photos.main');
    Route::get('/mes-demandes', [ContactRequestController::class, 'index'])->name('contact-requests.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/app-auth.php';
