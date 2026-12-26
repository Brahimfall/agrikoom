<?php

use App\Models\Listing;
use App\Support\BestDeals;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/listings', function () {
    $deals = BestDeals::get();

    return Listing::query()
        ->active()
        ->with(['category:id,name,slug,image', 'user:id,name,location', 'photos'])
        ->latest()
        ->orderByDesc('id')
        ->paginate(20)
        ->through(function (Listing $listing) use ($deals) {
            // L'application lit ici la photo actuelle : une photo changée sur le site y arrive aussitôt.
            $photo = $listing->photos->first();
            $category = $listing->category;

            return array_merge($listing->withoutRelations()->toArray(), [
                'photo' => $photo ? Storage::url($photo->path) : null,
                'category' => $category ? $category->only(['id', 'name', 'slug']) + ['photo' => filled($category->image) ? $category->image_url : null] : null,
                'user' => $listing->user?->only(['id', 'name', 'location']),
                // Rangée « Les moins chers du marché » de l'application : % sous la moyenne des autres annonces.
                'deal' => $deals->get($listing->id)?->percent,
            ]);
        });
});
