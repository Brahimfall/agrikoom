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
