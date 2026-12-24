<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Compteur de vues des articles, avec les mêmes règles que ListingViews.
 * Les migrations ne sont pas lancées sur l'hébergement : la colonne est créée au premier besoin.
 */
class ArticleViews
{
    /**
     * La colonne views_since marque la remise à zéro demandée le 24/12/2026 : les anciennes vues
     * comptaient chaque chargement, robots et équipe compris. Une fois créée, plus rien n'est effacé.
     */
    public static function available(): bool
    {
        try {
            return Cache::rememberForever('schema.articles.views_since', function () {
                if (! Schema::hasColumn('articles', 'views_since')) {
                    Log::info('Vues des articles avant remise à zéro', Article::query()->pluck('views_count', 'slug')->all());
                    Schema::table('articles', function (Blueprint $table) {
                        $table->timestamp('views_since')->nullable();
                    });
                    Article::query()->toBase()->update(['views_count' => 0, 'views_since' => now()]);
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::warning('Compteur de vues des articles indisponible : '.$e->getMessage());

            return false;
        }
    }

    public static function record(Article $article): void
    {
        // Ni robots, ni équipe Agrikoom, ni brouillons.
        if (ListingViews::isBot(request()->userAgent()) || request()->user()?->is_admin || $article->status !== 'published') {
            return;
        }

        // Une vue par visiteur et par article toutes les 6 heures.
        $key = 'article_viewed_'.$article->id;
        if (session()->has($key) && now()->timestamp - (int) session($key) < 21600) {
            return;
        }

        if (! static::available()) {
            return;
        }
        session([$key => now()->timestamp]);

        // Sans passer par le modèle : la date de modification de l'article ne change pas.
        Article::query()->toBase()->where('id', $article->id)->increment('views_count');
    }
}
