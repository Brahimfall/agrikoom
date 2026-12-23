<?php

namespace App\Http\Controllers;

use App\Models\JobOffer;
use App\Models\Listing;
use App\Support\JobOfferViews;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobOfferController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = JobOffer::query()
            ->active()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search');

                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('location'), fn ($query) => $query->where('location', 'like', '%'.$request->string('location').'%'))
            // Offres encore ouvertes d'abord, offres dont la date limite est passée en bas de liste
            ->orderByRaw('CASE WHEN deadline IS NOT NULL AND deadline < ? THEN 1 ELSE 0 END', [now()->toDateString()])
            // Puis les offres mises en avant, puis les plus récentes
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('jobs.index', [
            'jobs' => $jobs,
            'jobCount' => JobOffer::query()->active()->count(),
        ] + $this->marketplacePreview());
    }

    public function show(JobOffer $jobOffer): View
    {
        abort_unless($jobOffer->status === 'active', 404);

        // L'application lit aussi cette page en arrière-plan : elle signale ses vues à part (app.vue-offre).
        if (request()->header('Sec-Fetch-Dest') !== 'empty') {
            JobOfferViews::record($jobOffer);
        }

        $relatedJobs = JobOffer::query()
            ->active()
            ->whereKeyNot($jobOffer->id)
            ->when($jobOffer->location, fn ($query) => $query->where('location', $jobOffer->location))
            ->latest()
            ->limit(3)
            ->get();

        if ($relatedJobs->isEmpty()) {
            $relatedJobs = JobOffer::query()
                ->active()
                ->whereKeyNot($jobOffer->id)
                ->latest()
                ->limit(3)
                ->get();
        }

        return view('jobs.show', [
            'job' => $jobOffer,
            'relatedJobs' => $relatedJobs,
            'jobCount' => JobOffer::query()->active()->count(),
        ] + $this->marketplacePreview());
    }

    /**
     * Aperçu du Marketplace pour les visiteurs venus pour les offres d'emploi.
     */
    private function marketplacePreview(): array
    {
        // Produits tirés au sort, un seul par vendeur : chacun profite des visites venues pour un emploi.
        $offres = Listing::query()->active()->where('type', 'offer');

        return [
            'marketplaceListings' => (clone $offres)->whereHas('photos')->with(['category', 'photos', 'user'])
                ->inRandomOrder()->limit(40)->get()->unique('user_id')->take(8)->values(),
            'listingCount' => $offres->count(),
        ];
    }
}
