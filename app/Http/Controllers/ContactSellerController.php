<?php

namespace App\Http\Controllers;

use App\Models\ContactEvent;
use App\Models\ContactRequest;
use App\Models\Listing;
use App\Notifications\ListingContacted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactSellerController extends Controller
{
    public function __invoke(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless(
            $listing->status === 'active' && ($listing->expires_at === null || $listing->expires_at->isFuture()),
            404
        );

        $user = $request->user();

        abort_if($user && $listing->user_id === $user->id, 422, 'Vous ne pouvez pas contacter votre propre annonce.');

        // Champ piège invisible : les robots le remplissent, les humains non.
        if (filled($request->input('website'))) {
            return back()->with('status', 'Votre demande a été envoyée au vendeur.');
        }

        $data = $request->validate([
            'buyer_name' => [$user ? 'nullable' : 'required', 'string', 'max:120'],
            'buyer_phone' => [$user ? 'nullable' : 'required', 'string', 'max:40', 'regex:/^[0-9+().\s-]{8,}$/'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'buyer_name.required' => 'Indiquez votre nom.',
            'buyer_phone.required' => 'Indiquez votre numéro de téléphone pour que le vendeur puisse vous rappeler.',
            'buyer_phone.regex' => 'Ce numéro de téléphone ne semble pas valide.',
        ]);

        $buyerPhone = trim($data['buyer_phone'] ?? '') ?: $user?->phone;
        $buyerName = trim($data['buyer_name'] ?? '') ?: ($user?->name ?? 'Visiteur');

        $contact = ContactRequest::create([
            'listing_id' => $listing->id,
            'buyer_id' => $user?->id,
            'seller_id' => $listing->user_id,
            'buyer_name' => $buyerName,
            'buyer_phone' => $buyerPhone,
            'message' => $data['message'] ?? null,
            'contacted_at' => now(),
        ]);

        ContactEvent::create([
            'listing_id' => $listing->id,
            'seller_id' => $listing->user_id,
            'user_id' => $user?->id,
            'channel' => 'form',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            $listing->user->notify(new ListingContacted($contact));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('status', 'Votre demande a été envoyée au vendeur. Il la retrouve dans son espace et peut vous rappeler.');
    }
}
