<?php

use App\Http\Controllers\Auth\AppAuthController;
use App\Http\Controllers\AppCompteController;
use Illuminate\Support\Facades\Route;

/* Si le serveur garde une ancienne configuration en cache, on charge quand même ces réglages. */
if (config('agrikoom_app') === null) {
    config(['agrikoom_app' => require base_path('config/agrikoom_app.php')]);
}

/* Connexion de l'application mobile. Ce fichier se charge après routes/auth.php. */
Route::get('connexion-app/etat', [AppAuthController::class, 'etat'])->name('app.etat');
Route::post('connexion-app/whatsapp/envoyer', [AppAuthController::class, 'envoyer'])->middleware('throttle:10,1')->name('app.whatsapp.envoyer');
Route::post('connexion-app/whatsapp/verifier', [AppAuthController::class, 'verifier'])->middleware('throttle:20,1')->name('app.whatsapp.verifier');
Route::get('connexion-app/google', [AppAuthController::class, 'google'])->middleware('throttle:20,1')->name('app.google');
Route::post('connexion-app/google/entrer', [AppAuthController::class, 'entrer'])->middleware('throttle:20,1')->name('app.google.entrer');

/* Même adresse que le retour Google du site : le contrôleur rend la main au site si besoin. */
Route::get('auth/google/callback', [AppAuthController::class, 'retourGoogle'])->name('auth.google.callback');

/* Pages exigées par Google Play. */
Route::view('confidentialite', 'app-legal.confidentialite')->name('app.confidentialite');
Route::view('conditions', 'app-legal.conditions')->name('app.conditions');
Route::get('suppression-compte', [AppCompteController::class, 'suppression'])->name('app.suppression');
Route::post('suppression-compte', [AppCompteController::class, 'supprimer'])->middleware(['auth', 'throttle:6,1'])->name('app.supprimer');

/* Application Android à télécharger. Le fichier se dépose dans public/assets/app/agrikoom.apk. */
Route::view('application', 'application.index')->name('app.page');
Route::get('telecharger/agrikoom.apk', function () {
    $apk = public_path('assets/app/agrikoom.apk');
    abort_unless(is_file($apk), 404);

    return response()->download($apk, 'agrikoom.apk', ['Content-Type' => 'application/vnd.android.package-archive', 'Cache-Control' => 'no-cache']);
})->name('app.apk');

/* Rend le site installable sur téléphone. L'identifiant ne change pas : à l'arrivée du dossier mobile/, l'application installée ouvre la version complète. */
Route::get('application.webmanifest', function () {
    $icone = fn (string $f, string $t, string $p) => ['src' => asset($f), 'sizes' => $t, 'type' => 'image/png', 'purpose' => $p];

    return response()->json([
        'id' => '/mobile/',
        'name' => 'Agrikoom, le marché agricole du Sénégal',
        'short_name' => 'Agrikoom',
        'description' => "Achetez et vendez des produits agricoles, consultez les offres d'emploi et les conseils agricoles.",
        'lang' => 'fr',
        'start_url' => is_file(base_path('mobile/index.html')) ? '/mobile/index.html' : '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#FFFFFF',
        'theme_color' => '#FFFFFF',
        'icons' => [
            $icone('favicon-192x192.png', '192x192', 'any'),
            $icone('assets/app/icone-512.png', '512x512', 'any'),
            $icone('assets/app/icone-masque-512.png', '512x512', 'maskable'),
        ],
    ], 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'no-cache'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
})->name('app.manifest');

/* L'application ouvre une annonce sans charger sa page : elle signale la vue ici. Mêmes règles que sur le site. */
Route::get('annonces/{listing}/vue', function (\App\Models\Listing $listing) {
    abort_unless($listing->status === 'active' && ($listing->expires_at === null || $listing->expires_at->isFuture()), 404);
    if (auth()->id() !== $listing->user_id) {
        \App\Support\ListingViews::record($listing);
    }

    return response()->json(['vues' => (int) $listing->views_count])->header('Cache-Control', 'no-store');
})->middleware('throttle:120,1')->name('app.vue');
Route::get('emplois/{jobOffer}/vue', function (\App\Models\JobOffer $jobOffer) {
    abort_unless($jobOffer->status === 'active', 404);
    \App\Support\JobOfferViews::record($jobOffer);

    return response()->json(['vues' => (int) $jobOffer->views_count])->header('Cache-Control', 'no-store');
})->middleware('throttle:120,1')->name('app.vue-offre');
Route::get('blog/{article:slug}/vue', function (\App\Models\Article $article) {
    abort_unless($article->status === 'published' && ($article->published_at === null || $article->published_at <= now()), 404);
    \App\Support\ArticleViews::record($article);

    return response()->json(['vues' => (int) $article->fresh()->views_count])->header('Cache-Control', 'no-store');
})->middleware('throttle:120,1')->name('app.vue-article');
