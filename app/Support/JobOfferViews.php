<?php

namespace App\Support;

use App\Models\JobOffer;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Compteur de vues des offres d'emploi, avec les mêmes règles que ListingViews.
 * Les migrations ne sont pas lancées sur l'hébergement : la colonne est créée au premier besoin.
 */
class JobOfferViews
{
    public static function available(): bool
    {
        try {
            return Cache::rememberForever('schema.job_offers.views_count', function () {
                if (! Schema::hasColumn('job_offers', 'views_count')) {
                    Schema::table('job_offers', function (Blueprint $table) {
                        $table->unsignedInteger('views_count')->default(0);
                    });
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::warning("Compteur de vues des offres indisponible : ".$e->getMessage());

            return false;
        }
    }

    public static function record(JobOffer $job): void
    {
        $agent = (string) request()->userAgent();
        if (auth()->user()?->is_admin || $agent === '' || preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview/i', $agent)) {
            return;
        }

        // Une vue par visiteur et par offre toutes les 6 heures.
        $key = 'job_viewed_'.$job->id;
        if (session()->has($key) && now()->timestamp - (int) session($key) < 21600) {
            return;
        }

        if (! static::available()) {
            return;
        }
        session([$key => now()->timestamp]);

        // Sans passer par le modèle : la date de modification de l'offre ne change pas.
        JobOffer::query()->toBase()->where('id', $job->id)->increment('views_count');
        $job->views_count = (int) $job->views_count + 1;
        $job->syncOriginalAttribute('views_count');
    }
}
