<?php

namespace App\Http\Controllers;

use App\Models\ContactEvent;
use App\Models\Listing;
use App\Models\User;
use App\Support\ListingViews;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackContactClickController extends Controller
{
    /** Clic WhatsApp ou Appeler depuis une annonce. */
    public function __invoke(Request $request, Listing $listing): JsonResponse
    {
        return $this->track($request, $listing->user_id, $listing);
    }

    /** Clic WhatsApp ou Appeler depuis la page d'un vendeur, sans annonce précise. */
    public function seller(Request $request, User $user): JsonResponse
    {
        return $this->track($request, $user->id);
    }

    private function track(Request $request, ?int $sellerId, ?Listing $listing = null): JsonResponse
    {
        $channel = in_array($request->input('channel'), ['whatsapp', 'phone', 'form'], true)
            ? $request->input('channel')
            : 'whatsapp';

        $user = $request->user();

        // Mêmes règles que les vues : ni robots, ni équipe Agrikoom, ni vendeur sur sa propre annonce.
        if (ListingViews::isBot($request->userAgent()) || $user?->is_admin || ($user && $user->id === $sellerId)) {
            return response()->json(['status' => 'ignored', 'channel' => $channel]);
        }

        // Un contact depuis une liste prouve que l'annonce a été vue, même sans ouvrir la fiche.
        if ($listing) {
            ListingViews::record($listing);
        }

        // Un clic par visiteur, par canal et par annonce toutes les 6 heures, comme pour les vues.
        $key = 'contact_tracked_'.($listing ? 'a'.$listing->id : 'v'.$sellerId).'_'.$channel;
        if ($request->hasSession()) {
            if (now()->timestamp - (int) $request->session()->get($key, 0) < 21600) {
                return response()->json(['status' => 'duplicate', 'channel' => $channel]);
            }
            $request->session()->put($key, now()->timestamp);
        }

        ContactEvent::create([
            'listing_id' => $listing?->id,
            'seller_id' => $sellerId,
            'user_id' => $user?->id,
            'channel' => $channel,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        return response()->json(['status' => 'tracked', 'channel' => $channel]);
    }
}
