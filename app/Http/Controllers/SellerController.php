<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\View\View;

class SellerController extends Controller
{
    public function show(User $user): View
    {
        $listings = Listing::query()
            ->active()
            ->where('user_id', $user->id)
            ->with(['category', 'photos'])
            ->latest()
            ->paginate(12);

        abort_if($listings->total() === 0 && ! $user->listings()->exists(), 404);

        return view('sellers.show', [
            'seller' => $user,
            'listings' => $listings,
            'soldCount' => $user->listings()->where('status', 'sold')->count(),
        ]);
    }
}
