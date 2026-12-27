@php
    $sellerWa = \App\Support\Phone::whatsapp($seller->phone);
@endphp
<x-app-layout
    :title="$seller->name.' — Vendeur sur Agrikoom'"
    :description="'Toutes les annonces agricoles de '.$seller->name.($seller->location ? ' ('.$seller->location.')' : '').' sur Agrikoom, la marketplace agricole du Sénégal.'"
>
    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:flex sm:items-center sm:justify-between sm:gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Vendeur</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-950">{{ $seller->name }}</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $seller->location ?: 'Localisation non renseignée' }}
                        · Membre depuis {{ $seller->created_at?->translatedFormat('F Y') }}
                    </p>
                    <p class="mt-2 text-sm text-slate-700">
                        <span class="font-bold">{{ $listings->total() }}</span> annonce{{ $listings->total() > 1 ? 's' : '' }} en ligne
                        @if ($soldCount > 0)
                            · <span class="font-bold">{{ $soldCount }}</span> marquée{{ $soldCount > 1 ? 's' : '' }} vendue{{ $soldCount > 1 ? 's' : '' }}
                        @endif
                    </p>
                </div>
                @if ($sellerWa !== '' && $listings->total() > 0)
                    <div class="mt-4 flex gap-2 sm:mt-0">
                        <a href="https://wa.me/{{ $sellerWa }}?text={{ urlencode('Bonjour, je vous contacte depuis Agrikoom à propos de vos annonces.') }}" data-track-seller="{{ $seller->id }}" data-track-channel="whatsapp" target="_blank" rel="noopener" class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">WhatsApp</a>
                        <a href="tel:{{ \App\Support\Phone::tel($seller->phone) }}" data-track-seller="{{ $seller->id }}" data-track-channel="phone" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Appeler</a>
                    </div>
                @endif
            </section>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($listings as $listing)
                    @php $photo = $listing->photos->first(); @endphp
                    <a href="{{ route('listings.show', $listing) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs hover:border-slate-300 hover:shadow-md transition">
                        <div class="aspect-[4/3] bg-slate-100">
                            @php $imgSrc = $photo ? Storage::url($photo->path) : $listing->category?->image_url; @endphp
                            @if ($imgSrc)
                                <img src="{{ $imgSrc }}" alt="{{ $listing->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-[11px] font-semibold uppercase text-[#7D5A50]">{{ $listing->category->name ?? '' }} · {{ $listing->type === 'offer' ? 'Offre' : 'Demande' }}</p>
                            <h2 class="mt-1 line-clamp-2 text-sm font-bold text-slate-950">{{ $listing->title }}</h2>
                            <p class="mt-2 text-sm font-bold text-slate-900">
                                {{ $listing->price ? number_format((float) $listing->price, 0, ',', ' ').' FCFA' : 'Prix à négocier' }}
                                @if ($listing->price && $listing->unit) <span class="font-medium text-slate-500">{{ \App\Support\PriceUnit::label($listing) }}</span> @endif
                            </p>
                            <p class="mt-1 text-xs text-slate-500">{{ $listing->location }} · {{ $listing->created_at?->diffForHumans() }}@if ((int) $listing->views_count > 10) · {{ number_format((int) $listing->views_count, 0, ',', ' ') }} vue{{ $listing->views_count > 1 ? 's' : '' }}@endif</p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-600">Ce vendeur n'a aucune annonce en ligne actuellement.</p>
                @endforelse
            </div>

            <div class="mt-6">{{ $listings->links() }}</div>
        </div>
    </div>
</x-app-layout>
