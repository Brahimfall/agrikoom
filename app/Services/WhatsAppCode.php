<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

/** Envoi des codes de vérification par l'API officielle WhatsApp (Meta Cloud API). */
class WhatsAppCode
{
    public static function actif(): bool
    {
        return filled(config('agrikoom_app.whatsapp.token')) && filled(config('agrikoom_app.whatsapp.phone_id'));
    }

    /** Un seul format pour tous les numéros : +221771234567. */
    public static function numero(?string $s): string
    {
        $n = preg_replace('/^00/', '+', preg_replace('/[^\d+]/', '', (string) $s));
        if (preg_match('/^7\d{8}$/', $n)) {
            return '+221'.$n;
        }

        return preg_match('/^2217\d{8}$/', $n) ? '+'.$n : $n;
    }

    /** Formes sous lesquelles un ancien compte a pu enregistrer ce numéro. */
    public static function variantes(string $numero): array
    {
        return [$numero, ltrim($numero, '+'), preg_replace('/^\+221/', '', $numero)];
    }

    /** Freins contre les abus : chaque message envoyé est facturé par Meta. */
    public static function frein(string $numero, string $ip): ?int
    {
        $regles = [
            ['wa-num:'.$numero, 3, 900],
            ['wa-num-jour:'.$numero, 8, 86400],
            ['wa-ip:'.$ip, 30, 3600],
            ['wa-total', (int) config('agrikoom_app.whatsapp.max_par_jour'), 86400],
        ];
        foreach ($regles as [$cle, $max]) {
            if (RateLimiter::tooManyAttempts($cle, $max)) {
                return RateLimiter::availableIn($cle);
            }
        }
        foreach ($regles as [$cle, , $duree]) {
            RateLimiter::hit($cle, $duree);
        }

        return null;
    }

    public static function envoyer(string $numero, string $code): bool
    {
        $c = config('agrikoom_app.whatsapp');
        $texte = [['type' => 'text', 'text' => $code]];
        try {
            $r = Http::withToken($c['token'])->acceptJson()->timeout(15)
                ->post("https://graph.facebook.com/{$c['version']}/{$c['phone_id']}/messages", [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => ltrim($numero, '+'),
                    'type' => 'template',
                    'template' => [
                        'name' => $c['modele'],
                        'language' => ['code' => $c['langue']],
                        'components' => [
                            ['type' => 'body', 'parameters' => $texte],
                            ['type' => 'button', 'sub_type' => 'url', 'index' => '0', 'parameters' => $texte],
                        ],
                    ],
                ]);
        } catch (\Throwable $e) {
            logger()->error('WhatsApp injoignable : '.$e->getMessage());

            return false;
        }
        if ($r->failed()) {
            /* On note l'erreur de Meta, jamais le code ni le numéro complet. */
            logger()->error('WhatsApp a refusé un code', ['statut' => $r->status(), 'erreur' => $r->json('error.code'), 'message' => $r->json('error.message'), 'fin' => substr($numero, -2)]);
        }

        return $r->successful();
    }
}
