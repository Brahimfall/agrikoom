<?php

namespace App\Support;

use App\Models\Listing;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Compteur de vues des annonces.
 * Les migrations ne sont pas lancées sur l'hébergement : la colonne est créée au premier besoin.
 */
class ListingViews
{
    public static function available(): bool
    {
        try {
            return Cache::rememberForever('schema.listings.views_count', function () {
                if (! Schema::hasColumn('listings', 'views_count')) {
                    Schema::table('listings', function (Blueprint $table) {
                        $table->unsignedInteger('views_count')->default(0);
                    });
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::warning('Compteur de vues indisponible : '.$e->getMessage());

            return false;
        }
    }

    public static function record(Listing $listing): void
    {
        if (! static::available()) {
            return;
        }

        $agent = (string) request()->userAgent();
        if ($agent === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview/i', $agent)) {
            return;
        }

        // Une vue par visiteur et par annonce toutes les 6 heures.
        $key = 'listing_viewed_'.$listing->id;
        if (session()->has($key) && now()->timestamp - (int) session($key) < 21600) {
            return;
        }
        session([$key => now()->timestamp]);

        Listing::query()->whereKey($listing->id)->increment('views_count');
        $listing->views_count = (int) $listing->views_count + 1;
        $listing->syncOriginalAttribute('views_count');
    }
}
