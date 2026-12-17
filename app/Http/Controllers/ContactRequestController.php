<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContactRequestController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $query = ContactRequest::query()->with(['listing', 'seller'])->latest('contacted_at');

        if (! $user->is_admin || request('filter') === 'mine') {
            $query->where('seller_id', $user->id);
        }

        return view('contact-requests.index', [
            'requests' => $query->paginate(20)->withQueryString(),
            'isAdmin' => (bool) $user->is_admin,
        ]);
    }
}
