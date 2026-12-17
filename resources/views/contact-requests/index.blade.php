<x-app-layout title="Demandes reçues — AgriKoom">
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-950">Demandes reçues</h1>
                <p class="mt-1 text-sm text-slate-600">Les acheteurs qui ont rempli le formulaire sur vos annonces. Rappelez-les vite : un acheteur rappelé dans l'heure achète plus souvent.</p>
            </div>
            <a href="{{ route('listings.mine') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">&larr; Mes annonces</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if ($isAdmin)
                <div class="mb-4 flex items-center gap-2 text-xs">
                    <a href="{{ route('contact-requests.index') }}" class="rounded-lg px-3 py-1.5 font-bold {{ request('filter') !== 'mine' ? 'bg-[#7D5A50] text-white' : 'bg-slate-100 text-slate-700' }}">Toute la plateforme</a>
                    <a href="{{ route('contact-requests.index', ['filter' => 'mine']) }}" class="rounded-lg px-3 py-1.5 font-bold {{ request('filter') === 'mine' ? 'bg-[#7D5A50] text-white' : 'bg-slate-100 text-slate-700' }}">Mes annonces</a>
                </div>
            @endif

            <div class="space-y-3">
                @forelse ($requests as $req)
                    @php
                        $buyerWa = \App\Support\Phone::whatsapp($req->buyer_phone);
                        $replyText = urlencode('Bonjour '.$req->buyer_name.', je vous réponds suite à votre demande sur AgriKoom pour : '.($req->listing->title ?? 'mon annonce'));
                    @endphp
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-950">{{ $req->buyer_name }} <span class="font-medium text-slate-500">· {{ $req->buyer_phone ?: 'téléphone non indiqué' }}</span></p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $req->contacted_at?->diffForHumans() }} ·
                                    @if ($req->listing)
                                        <a href="{{ route('listings.show', $req->listing) }}" class="font-semibold text-[#7D5A50] underline">{{ $req->listing->title }}</a>
                                    @else
                                        annonce supprimée
                                    @endif
                                    @if ($isAdmin && request('filter') !== 'mine' && $req->seller)
                                        · vendeur : {{ $req->seller->name }}
                                    @endif
                                </p>
                                @if ($req->message)
                                    <p class="mt-2 whitespace-pre-line rounded-lg bg-slate-50 p-3 text-sm text-slate-700">{{ $req->message }}</p>
                                @endif
                            </div>
                            @if ($buyerWa !== '')
                                <div class="flex shrink-0 gap-2">
                                    <a href="https://wa.me/{{ $buyerWa }}?text={{ $replyText }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Répondre sur WhatsApp</a>
                                    <a href="tel:{{ \App\Support\Phone::tel($req->buyer_phone) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Appeler</a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center">
                        <p class="font-bold text-slate-800">Aucune demande pour le moment.</p>
                        <p class="mt-1 text-xs text-slate-500">Les acheteurs peuvent maintenant vous écrire depuis vos annonces, même sans compte.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $requests->links() }}</div>
        </div>
    </div>
</x-app-layout>
