<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Pages légales et suppression de compte, exigées par Google Play. */
class AppCompteController extends Controller
{
    public function suppression(): View
    {
        if (! Auth::check()) {
            /* Après la connexion, le site ramène l'utilisateur ici. */
            session(['url.intended' => url('/suppression-compte')]);
        }

        return view('app-legal.suppression', ['user' => Auth::user()]);
    }

    public function supprimer(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        if ($user->is_admin) {
            throw ValidationException::withMessages(['password' => 'Un compte administrateur ne se supprime pas ici.']);
        }
        if (filled($user->password) && ! Hash::check((string) $request->input('password'), $user->password)) {
            throw ValidationException::withMessages(['password' => 'Mot de passe incorrect.']);
        }
        $request->validate(['confirmer' => ['accepted']], ['confirmer.accepted' => 'Cochez la case pour confirmer.']);

        $photos = [];
        DB::transaction(function () use ($user, &$photos) {
            foreach (Listing::where('user_id', $user->id)->with('photos')->get() as $annonce) {
                foreach ($annonce->photos as $photo) {
                    $photos[] = $photo;
                }
            }
            /* Les annonces, leurs photos et les demandes reçues partent avec le compte (clés étrangères). */
            DB::table('contact_events')->where('seller_id', $user->id)->orWhere('user_id', $user->id)->delete();
            DB::table('contact_requests')->where('buyer_id', $user->id)->delete();
            if ($user->email) {
                DB::table('login_codes')->where('email', $user->email)->delete();
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            }
            DB::table('personal_access_tokens')->where('tokenable_type', $user->getMorphClass())->where('tokenable_id', $user->id)->delete();
            DB::table('notifications')->where('notifiable_type', $user->getMorphClass())->where('notifiable_id', $user->id)->delete();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }
            $user->delete();
        });
        /* Les fichiers sont effacés une fois la base à jour. */
        foreach ($photos as $photo) {
            $photo->deleteFileIfUnused();
        }

        Auth::guard('web')->logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson() ? response()->json(['ok' => true]) : redirect('/suppression-compte')->with('fait', true);
    }
}
