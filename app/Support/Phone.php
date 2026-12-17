<?php

namespace App\Support;

/**
 * Normalise les numéros sénégalais pour les liens WhatsApp (wa.me) et d'appel (tel:).
 * Les numéros saisis sans indicatif (« 77 123 45 67 ») envoyaient vers un mauvais pays.
 */
class Phone
{
    public static function whatsapp(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        // Numéro national à 9 chiffres (mobiles 7x, fixes 33) : on ajoute l'indicatif 221.
        if (strlen($digits) === 9 && preg_match('/^(7[0-9]|3[0-9])/', $digits)) {
            $digits = '221'.$digits;
        }

        return $digits;
    }

    public static function tel(?string $raw): string
    {
        $digits = static::whatsapp($raw);

        return $digits === '' ? '' : '+'.$digits;
    }
}
