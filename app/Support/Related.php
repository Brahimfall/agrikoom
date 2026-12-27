<?php

namespace App\Support;

use App\Models\JobOffer;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Annonces et offres proposées en bas d'une fiche.
 *
 * Le choix suit l'ordre de publication et reprend au début arrivé au bout : chaque fiche est ainsi
 * citée par d'autres fiches, même ancienne. Sans lien vers elle, Google ne l'explore ou ne l'indexe pas.
 */
class Related
{
    /** @return Collection<int, Listing> */
    public static function listings(Listing $listing, int $limit = 8): Collection
    {
        $active = fn () => Listing::query()->active()->with(['category', 'photos']);
        $same = self::following($active()->where('category_id', $listing->category_id), $listing->id, $limit - 2);

        return $same->concat(self::following($active(), $listing->id, $limit))->unique('id')->take($limit)->values();
    }

    /** @return Collection<int, JobOffer> */
    public static function jobs(JobOffer $job, int $limit = 6): Collection
    {
        $active = fn () => JobOffer::query()->active();
        $near = $job->location
            ? self::following($active()->where('location', $job->location), $job->id, $limit - 3)
            : collect();

        return $near->concat(self::following($active(), $job->id, $limit))->unique('id')->take($limit)->values();
    }

    /** Les fiches publiées juste avant celle-ci, puis les plus récentes s'il en manque. */
    private static function following(Builder $query, int $id, int $limit): Collection
    {
        $before = (clone $query)->where('id', '<', $id)->orderByDesc('id')->limit($limit)->get();
        $missing = $limit - $before->count();

        return $missing > 0
            ? $before->concat((clone $query)->where('id', '>', $id)->orderByDesc('id')->limit($missing)->get())
            : $before;
    }
}
