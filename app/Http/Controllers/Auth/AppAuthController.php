<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response;

/** Connexion depuis l'application mobile Agrikoom : code WhatsApp et compte Google. */
class AppAuthController extends Controller
{
    /** L'application lit ici ce qui est activé, et reçoit son jeton CSRF. */
    public function etat(): JsonResponse
    {
        return response()->json([
            'whatsapp' => WhatsAppCode::actif(),
            'google' => filled(config('services.google.client_id')) && filled(config('services.google.client_secret')),
            'jeton' => csrf_token(),
            /* Pour la suppression de compte : faut-il demander le mot de passe ? */
            'compte' => Auth::check() ? ['motdepasse' => filled(Auth::user()->password)] : null,
        ])->header('Cache-Control', 'no-store');
    }

    /* ---------- WhatsApp ---------- */

    public function envoyer(Request $request): JsonResponse
    {
        abort_unless(WhatsAppCode::actif(), 404);
        $numero = WhatsAppCode::numero($request->input('phone'));
        $request->validate(['but' => ['required', 'in:creer,oubli']]);
        if (! preg_match(config('agrikoom_app.whatsapp.numeros'), $numero)) {
            $this->refus('phone', 'Entrez un numéro WhatsApp sénégalais, par exemple 77 123 45 67.');
        }
        $user = $this->compte($numero);
        if ($request->but === 'creer') {
            $this->validerProfil($request);
            if ($user) {
                $this->refus('phone', 'Ce numéro a déjà un compte. Connectez-vous.');
            }
        } elseif (! $user || $user->is_admin) {
            $this->refus('phone', 'Aucun compte avec ce numéro.');
        }
        if ($s = WhatsAppCode::frein($numero, (string) $request->ip())) {
            $this->refus('phone', 'Trop de codes demandés. Réessayez dans '.max(1, (int) ceil($s / 60)).' minutes.');
        }

        $code = (string) random_int(100000, 999999);
        if (! WhatsAppCode::envoyer($numero, $code)) {
            return response()->json(['message' => 'WhatsApp ne répond pas. Réessayez dans quelques minutes.'], 503);
        }
        session(['app_wa' => ['numero' => $numero, 'but' => $request->but, 'code' => Hash::make($code), 'fin' => now()->addMinutes(10)->timestamp]]);

        return response()->json(['ok' => true]);
    }

    public function verifier(Request $request): JsonResponse
    {
        $a = session('app_wa');
        if (! $a || $a['fin'] < now()->timestamp) {
            session()->forget('app_wa');
            $this->refus('code', 'Ce code a expiré. Demandez-en un nouveau.');
        }
        /* Compté par numéro et non par session, pour qu'on ne puisse pas repartir de zéro. */
        $cle = 'wa-essai:'.$a['numero'];
        if (RateLimiter::tooManyAttempts($cle, 10)) {
            session()->forget('app_wa');
            $this->refus('code', 'Trop d\'essais. Réessayez dans une heure.');
        }
        $creer = $a['but'] === 'creer';
        $creer ? $this->validerProfil($request) : $request->validate(['password' => ['required', 'string', Password::defaults()]]);
        if (! Hash::check(preg_replace('/\D/', '', (string) $request->input('code')), $a['code'])) {
            RateLimiter::hit($cle, 3600);
            $this->refus('code', 'Code incorrect. Vérifiez le message WhatsApp.');
        }
        session()->forget('app_wa');
        RateLimiter::clear($cle);

        $user = $this->compte($a['numero']);
        if ($creer) {
            if ($user) {
                $this->refus('phone', 'Ce numéro a déjà un compte. Connectez-vous.');
            }
            $user = User::create([
                'name' => $request->name,
                'phone' => $a['numero'],
                'location' => $request->region,
                'actor_type' => 'producer',
                'phone_verified_at' => now(),
                'password' => Hash::make($request->password),
            ]);
        } else {
            if (! $user || $user->is_admin) {
                $this->refus('phone', 'Aucun compte avec ce numéro.');
            }
            $user->forceFill(['password' => Hash::make($request->password), 'phone_verified_at' => now(), 'remember_token' => Str::random(60)])->save();
            /* Mot de passe changé : on ferme les sessions ouvertes ailleurs. */
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }
        }

        return $this->ouvrir($request, $user);
    }

    /* ---------- Google ---------- */

    /** Ouvert dans le navigateur du téléphone, où le compte Google est déjà connecté. */
    public function google(Request $request): Response
    {
        $v = $request->validate(['retour' => ['required', 'in:app,pwa'], 'defi' => ['required_if:retour,app', 'regex:/^[a-f0-9]{64}$/'], 'paquet' => ['sometimes', Rule::in(config('agrikoom_app.android'))]]);
        session(['app_google' => ['retour' => $v['retour'], 'defi' => $v['defi'] ?? null, 'paquet' => $v['paquet'] ?? 'sn.agrikoom.test', 'fin' => now()->addMinutes(10)->timestamp]]);

        return Socialite::driver('google')->with(['prompt' => 'select_account'])->redirect();
    }

    /** Remplace le retour Google du site, qui reste inchangé quand la demande ne vient pas de l'application. */
    public function retourGoogle(Request $request): Response
    {
        $a = session()->pull('app_google');
        if (! $a || $a['fin'] < now()->timestamp) {
            if (Auth::check()) {
                return redirect()->route('dashboard');
            }

            return app(GoogleAuthController::class)->callback();
        }
        try {
            $g = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            logger()->error('Retour Google (application) : '.$e->getMessage());

            return $this->fin($a, null);
        }
        $email = strtolower(trim((string) $g->getEmail()));
        if ($email === '' || ! ($g->user['email_verified'] ?? $g->user['verified_email'] ?? false)) {
            return $this->fin($a, null);
        }
        $user = User::where('google_id', (string) $g->getId())->first() ?? User::where('email', $email)->first();
        if ($user) {
            $user->forceFill([
                'google_id' => $user->google_id ?: (string) $g->getId(),
                'avatar_path' => $user->avatar_path ?: $g->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();
        } else {
            $user = User::create([
                'name' => $g->getName() ?: explode('@', $email)[0],
                'email' => $email,
                'google_id' => (string) $g->getId(),
                'avatar_path' => $g->getAvatar(),
                'actor_type' => 'producer',
                'email_verified_at' => now(),
            ]);
        }

        return $this->fin($a, $user);
    }

    /** L'application échange son jeton à usage unique contre une session. */
    public function entrer(Request $request): JsonResponse
    {
        $v = $request->validate(['jeton' => ['required', 'string', 'size:64'], 'secret' => ['required', 'string', 'min:32', 'max:128']]);
        $a = Cache::pull('app-jeton:'.hash('sha256', $v['jeton']));
        $user = $a && hash_equals($a['defi'], hash('sha256', $v['secret'])) ? User::find($a['id']) : null;
        if (! $user) {
            $this->refus('jeton', 'La connexion Google a expiré. Recommencez.');
        }

        return $this->ouvrir($request, $user);
    }

    /* ---------- Outils ---------- */

    private function fin(array $a, ?User $user): Response
    {
        if ($a['retour'] === 'pwa') {
            if ($user) {
                Auth::login($user, remember: true);
                session()->regenerate();
            }

            return redirect(url('/mobile/index.html').($user ? '#connexion-google' : '#connexion-echec'));
        }
        /* Un compte administrateur ne s'ouvre pas par ce chemin. */
        $jeton = '';
        if ($user && ! $user->is_admin) {
            $jeton = Str::random(64);
            Cache::put('app-jeton:'.hash('sha256', $jeton), ['id' => $user->id, 'defi' => $a['defi']], 180);
        }
        /* Le nom du paquet est imposé : aucune autre application ne peut recevoir le jeton. */
        $lien = 'intent://connexion?jeton='.$jeton.'#Intent;scheme=agrikoom;package='.$a['paquet'].';end';
        $titre = $jeton ? 'Compte Google reconnu' : 'Connexion Google impossible';

        return response('<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Agrikoom</title>'
            .'<style>body{margin:0;min-height:100vh;display:grid;place-content:center;gap:16px;padding:24px;text-align:center;font:17px/1.5 system-ui,sans-serif;background:#FAF8F5;color:#2B211D}h1{font-size:22px;margin:0}a{display:block;padding:15px 24px;border-radius:14px;background:#7D5A50;color:#fff;font-weight:700;text-decoration:none}</style></head>'
            .'<body><h1>'.$titre.'</h1><a id="r" href="'.e($lien).'">Revenir dans Agrikoom</a><script>location.href=document.getElementById("r").href</script></body></html>')
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    private function ouvrir(Request $request, User $user): JsonResponse
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }

    private function compte(string $numero): ?User
    {
        return User::whereIn('phone', WhatsAppCode::variantes($numero))->first();
    }

    private function validerProfil(Request $request): void
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'in:'.implode(',', CompleteProfileController::REGIONS)],
            'password' => ['required', 'string', Password::defaults()],
        ]);
    }

    private function refus(string $champ, string $message): never
    {
        throw ValidationException::withMessages([$champ => $message]);
    }
}
