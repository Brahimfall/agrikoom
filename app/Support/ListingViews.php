<?php

namespace App\Support;

use App\Models\Listing;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Compteur de vues des annonces.
 * Les migrations ne sont pas lancées sur l'hébergement : la colonne est créée au premier besoin.
 */
class ListingViews
{
    /** Mise en service du compteur. Les clics plus anciens n'ont pas de vues en face : on ne les compare pas. */
    public const COUNTED_SINCE = '2026-12-18';

    public const DAILY_TABLE = 'listing_view_days';

    /** Vues datées, une ligne par annonce et par jour : permet un taux de clics par période. */
    public static function dailyAvailable(): bool
    {
        try {
            return Cache::rememberForever('schema.listing_view_days', function () {
                if (! Schema::hasTable(self::DAILY_TABLE)) {
                    Schema::create(self::DAILY_TABLE, function (Blueprint $table) {
                        $table->id();
                        $table->unsignedBigInteger('listing_id');
                        $table->date('day');
                        $table->unsignedInteger('views')->default(0);
                        $table->unique(['listing_id', 'day']);
                        $table->index('day');
                    });
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::warning('Vues datées indisponibles : '.$e->getMessage());

            return false;
        }
    }

    public static function isBot(?string $agent): bool
    {
        return blank($agent) || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview/i', $agent) === 1;
    }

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

        // Ni robots, ni équipe Agrikoom : seules les visites de vrais acheteurs comptent.
        if (static::isBot(request()->userAgent()) || request()->user()?->is_admin) {
            return;
        }

        // Une vue par visiteur et par annonce toutes les 6 heures.
        $key = 'listing_viewed_'.$listing->id;
        if (session()->has($key) && now()->timestamp - (int) session($key) < 21600) {
            return;
        }
        session([$key => now()->timestamp]);

        // Sans passer par le modèle : une vue ne change pas la date de modification donnée à Google (sitemap).
        Listing::query()->toBase()->where('id', $listing->id)->increment('views_count');
        static::recordDay($listing);
        $listing->views_count = (int) $listing->views_count + 1;
        $listing->syncOriginalAttribute('views_count');
    }

    private static function recordDay(Listing $listing): void
    {
        if (! static::dailyAvailable()) {
            return;
        }

        try {
            $row = ['listing_id' => $listing->id, 'day' => today()->toDateString()];
            DB::table(self::DAILY_TABLE)->insertOrIgnore($row + ['views' => 0]);
            DB::table(self::DAILY_TABLE)->where($row)->increment('views');
        } catch (\Throwable $e) {
            Log::warning('Vue datée non enregistrée : '.$e->getMessage());
        }
    }
}
