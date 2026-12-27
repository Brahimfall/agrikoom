<?php

namespace App\Support;

use App\Models\Listing;
use Illuminate\Support\Str;

/**
 * Texte affiché après un prix : « / kg », « / hectare »… ou « au total ».
 * Pour un terrain, le prix saisi est parfois celui de toute la parcelle. On ne le dit que si la ligne « Prix »
 * de la description le montre. Même règle que la fonction total() de l'application (mobile/app.js).
 */
class PriceUnit
{
    public static function label(Listing $listing): string
    {
        if (! filled($listing->unit)) {
            return '';
        }

        return self::isLandTotal($listing) ? 'au total' : '/ '.$listing->unit;
    }

    public static function isLandTotal(Listing $listing): bool
    {
        if (! ($listing->price > 0) || ! in_array(Str::lower(trim((string) $listing->unit)), ['hectare', 'm²'], true)) {
            return false;
        }

        $line = collect(preg_split('/\R/u', (string) $listing->description))
            ->first(fn ($line) => preg_match('/^[•\s]*prix\b/iu', $line) && preg_match('/\d/', $line));

        if (! $line) {
            return false;
        }

        // « 15 000 000 FCFA par hectare » : prix unitaire seulement si c'est bien le prix saisi dans l'annonce.
        $perUnit = '~(\d[\d\s.]*)(?:fcfa|francs?|f)?\s*(?:le|par|/|l[\'’])\s*(?:m²|m2|hectare|ha)(?!\p{L})~iu';

        return ! (preg_match($perUnit, $line, $found)
            && (float) preg_replace('/\D/', '', $found[1]) === (float) $listing->price);
    }
}
