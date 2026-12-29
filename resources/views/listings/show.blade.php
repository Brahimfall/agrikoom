@php
    $firstSeoPhoto = $listing->photos->first();
    $seoImage = $firstSeoPhoto ? \Illuminate\Support\Facades\Storage::url($firstSeoPhoto->path) : asset('assets/brand/agrikoom-logo-cropped.png');
    $seoDesc = \App\Support\Seo::listingDescription($listing);
@endphp
<x-app-layout
    :title="\App\Support\Seo::listingTitle($listing)"
    :description="$seoDesc"
    :og-image="$seoImage"
    og-type="product"
    :canonical="route('listings.show', $listing)"
>
    <x-slot name="head">
        <script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::listingSchema($listing)) !!}</script>
    </x-slot>
    @php
        $phone = \App\Support\Phone::whatsapp($listing->user->phone ?? '');
        $telPhone = \App\Support\Phone::tel($listing->user->phone ?? '');
        $reportText = urlencode('Bonjour Agrikoom, je souhaite signaler l\'annonce n° '.$listing->id.' : '.route('listings.show', $listing).' — Motif : ');
        $whatsAppText = urlencode('Bonjour, je vous contacte depuis Agrikoom pour votre annonce: '.$listing->title);
    @endphp

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-[#7D5A50]/20 bg-[#7D5A50]/10 px-4 py-3 text-sm text-[#5a3f38]">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <nav aria-label="Fil d'Ariane" class="flex flex-wrap items-center gap-2 text-sm font-bold text-[#7D5A50]">
                        <a href="{{ url('/') }}" class="hover:underline">Accueil</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('products.index') }}" class="hover:underline">Produits agricoles</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('products.index', ['category' => $listing->category->slug]) }}" class="hover:underline">{{ $listing->category->name }}</a>
                    </nav>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="rounded-md px-2.5 py-1 text-xs font-bold text-white {{ $listing->type === 'offer' ? 'bg-[#7D5A50]' : 'bg-[#5d463c]' }}">{{ $listing->type === 'offer' ? 'Offre' : 'Demande' }}</span>
                        <a href="{{ route('products.index', ['category' => $listing->category->slug]) }}" class="rounded-md bg-white px-2.5 py-1 text-xs font-bold text-slate-700 shadow-sm">{{ $listing->category->name }}</a>
                        @if ($listing->is_negotiable)
                            <span class="rounded-md bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">Prix négociable</span>
                        @endif
                    </div>
                    <h1 class="mt-3 max-w-3xl text-3xl font-bold leading-tight text-slate-950">{{ $listing->title }}</h1>
                </div>

                @auth
                    @if (auth()->id() === $listing->user_id || auth()->user()?->is_admin)
                        <div class="flex items-center gap-2">
                            @if (auth()->user()?->is_admin && auth()->id() !== $listing->user_id)
                                <span class="rounded-full bg-[#7D5A50]/10 border border-[#7D5A50]/20 px-2.5 py-1 text-[11px] font-bold text-[#7D5A50]">
                                    Mode Admin (Vendeur : {{ $listing->user->name ?? 'Tierce' }})
                                </span>
                            @endif
                            <a href="{{ route('listings.edit', $listing) }}" class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 text-xs font-bold text-slate-800 hover:bg-slate-50 shadow-2xs">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                <span>Modifier l'annonce</span>
                            </a>
                        </div>
                    @endif
                @endauth
            </div>

            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
                <section class="space-y-6">
                    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-2xs">
                        @php
                            $categoryFallbacks = [
                                'Cereales' => 'riz.png',
                                'Legumes' => 'tomates.png',
                                'Elevage' => 'elevage.jpg',
                                'Materiel agricole' => 'materiel.jpg',
                                'Intrants' => 'intrants.png',
                                'Fruits' => 'mangues.png',
                                'Legumineuses' => 'agri-products.png',
                                'Produits horticoles' => 'mangues.png',
                                'Tubercules' => 'manioc.png',
                            ];
                            $fallbackShow = asset('storage/listings/demo/'.($categoryFallbacks[$listing->category->name ?? ''] ?? 'agri-products.png'));
                        @endphp
                        @if ($listing->photos->isNotEmpty())
                            <div class="grid gap-2 p-1.5 sm:p-2 sm:grid-cols-2">
                                @foreach ($listing->photos as $photo)
                                    <img src="{{ Storage::url($photo->path) }}" alt="{{ $listing->title }}"
                                        onerror="this.onerror=null;this.src='{{ $fallbackShow }}';"
                                        class="h-64 sm:h-80 w-full rounded object-cover">
                                @endforeach
                            </div>
                        @else
                            <img src="{{ $fallbackShow }}" alt="{{ $listing->title }}" class="h-64 sm:h-80 w-full object-cover">
                        @endif
                    </div>

                    <div class="rounded-md border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-950">Description du produit</h2>
                        <p class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $listing->description ?: 'Aucune description ajoutée pour cette annonce.' }}</p>
                    </div>
                </section>

                <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
                    <section class="rounded-md border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Prix</p>
                        <p class="mt-1 text-3xl font-extrabold text-slate-950">{{ $listing->price ? number_format((float) $listing->price, 0, ',', ' ').' FCFA' : 'À négocier' }}</p>

                        <dl class="mt-5 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Quantité</dt>
                                <dd class="mt-1 font-bold text-slate-900">{{ $listing->quantity ? rtrim(rtrim($listing->quantity, '0'), '.').' '.$listing->unit : 'À préciser' }}</dd>
                            </div>
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Localité</dt>
                                <dd class="mt-1 font-bold text-slate-900">{{ $listing->location }}</dd>
                            </div>
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Produit</dt>
                                <dd class="mt-1 font-bold text-slate-900">{{ $listing->product }}</dd>
                            </div>
                            <div class="rounded-md bg-slate-50 p-3">
                                <dt class="text-slate-500">Disponibilité</dt>
                                <dd class="mt-1">
                                    @if ($listing->is_available_immediately)
                                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Immédiate (En stock)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 font-bold text-amber-700">
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                            À partir du {{ $listing->available_from->format('d/m/Y') }}
                                        </span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                        <p class="mt-3 text-xs text-slate-500">
                            Publiée le {{ $listing->created_at?->translatedFormat('j F Y') }}
                            @if ($listing->expires_at) · visible jusqu'au {{ $listing->expires_at->translatedFormat('j F Y') }} @endif
                            @if ((int) $listing->views_count > 10) · {{ number_format((int) $listing->views_count, 0, ',', ' ') }} vue{{ $listing->views_count > 1 ? 's' : '' }} @endif
                        </p>
                    </section>

                    <section class="rounded-md border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-950">Vendeur</h2>
                        <div class="mt-4 rounded-md bg-slate-50 p-4">
                            <p class="font-bold text-slate-950">{{ $listing->user->name }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ $listing->user->location ?? 'Localisation non renseignée' }}</p>
                            <p class="mt-1 text-sm text-slate-500">
                                Membre depuis {{ $listing->user->created_at?->translatedFormat('F Y') }}
                            </p>
                            <a href="{{ route('sellers.show', $listing->user) }}" class="mt-2 inline-block text-sm font-semibold text-[#7D5A50] underline">Voir toutes ses annonces</a>
                        </div>

                        <div class="mt-4 grid gap-2">
                            @if ($phone)
                                <a href="https://wa.me/{{ $phone }}?text={{ $whatsAppText }}" target="_blank" rel="noopener"
                                   data-track-listing="{{ $listing->id }}" data-track-channel="whatsapp"
                                   class="inline-flex min-h-12 items-center justify-center gap-2 rounded-md px-4 text-sm font-bold text-white shadow-sm transition hover:opacity-90 active:scale-[0.98]"
                                   style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);">
                                    <svg class="h-4 w-4" viewBox="0 0 175.216 175.552" xmlns="http://www.w3.org/2000/svg" fill="white">
                                        <path d="M87.44 0C38.986 0 .215 38.683.215 87.03c0 15.323 3.996 30.278 11.602 43.42L.001 175.552l46.3-12.14C59.126 170.68 73.14 174.19 87.44 174.19c48.455 0 87.776-38.683 87.776-87.03C175.216 38.683 135.895 0 87.44 0zm0 160.49c-13.457 0-26.636-3.62-38.07-10.46l-2.73-1.62-28.282 7.414 7.56-27.59-1.774-2.828C17.6 114.218 13.825 100.84 13.825 87.03c0-40.593 33.027-73.62 73.615-73.62 40.59 0 73.616 33.027 73.616 73.62 0 40.59-33.027 73.46-73.616 73.46z"/>
                                        <path d="M129.08 104.918c-2.21-1.106-13.09-6.456-15.117-7.19-2.028-.737-3.504-1.106-4.98 1.106-1.476 2.21-5.718 7.19-7.011 8.666-1.292 1.476-2.584 1.66-4.797.554-2.21-1.106-9.335-3.44-17.78-10.975-6.572-5.868-11.013-13.113-12.305-15.323-1.292-2.21-.137-3.408 .97-4.51 .993-.993 2.21-2.585 3.317-3.878 1.106-1.292 1.476-2.21 2.21-3.686.737-1.476.37-2.769-.184-3.878-.554-1.106-4.98-12.027-6.826-16.46-1.797-4.325-3.624-3.737-4.98-3.804-1.292-.062-2.769-.075-4.244-.075-1.476 0-3.878.554-5.903 2.769-2.028 2.21-7.747 7.57-7.747 18.49s7.932 21.443 9.038 22.919c1.106 1.476 15.606 23.84 37.825 33.43 5.286 2.284 9.414 3.646 12.63 4.667 5.306 1.687 10.137 1.448 13.955.877 4.257-.636 13.09-5.351 14.937-10.516 1.845-5.165 1.845-9.593 1.291-10.516-.554-.922-2.028-1.476-4.24-2.582z"/>
                                    </svg>
                                    Contacter sur WhatsApp
                                </a>
                                <a href="tel:{{ $telPhone }}"
                                   data-track-listing="{{ $listing->id }}" data-track-channel="phone"
                                   class="inline-flex min-h-11 items-center justify-center rounded-md border border-slate-300 px-4 text-sm font-bold text-slate-800 hover:bg-slate-50">Appeler le vendeur</a>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-md border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-950">Envoyer une demande</h2>
                        @if (auth()->id() === $listing->user_id)
                            <p class="mt-3 text-sm text-slate-600">Ceci est votre annonce.</p>
                        @else
                            <p class="mt-1 text-sm text-slate-600">Pas de compte nécessaire : le vendeur reçoit votre demande et vous rappelle.</p>
                            <form method="POST" action="{{ route('listings.contact', $listing) }}" class="mt-4 space-y-4">
                                @csrf
                                <div class="hidden" aria-hidden="true">
                                    <label for="website">Ne pas remplir</label>
                                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                                </div>
                                @guest
                                    <div>
                                        <label for="buyer_name" class="block text-sm font-semibold text-slate-700">Votre nom</label>
                                        <input id="buyer_name" name="buyer_name" value="{{ old('buyer_name') }}" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                        <x-input-error :messages="$errors->get('buyer_name')" class="mt-2" />
                                    </div>
                                @endguest
                                <div>
                                    <label for="buyer_phone" class="block text-sm font-semibold text-slate-700">Votre téléphone</label>
                                    <input id="buyer_phone" name="buyer_phone" type="tel" value="{{ old('buyer_phone', auth()->user()?->phone) }}" placeholder="77 123 45 67" @guest required @endguest class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                    <x-input-error :messages="$errors->get('buyer_phone')" class="mt-2" />
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-semibold text-slate-700">Message</label>
                                    <textarea id="message" name="message" rows="4" placeholder="Quantité souhaitée, date, lieu de livraison..." class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">{{ old('message') }}</textarea>
                                    <x-input-error :messages="$errors->get('message')" class="mt-2" />
                                </div>
                                <button class="w-full min-h-11 rounded-md bg-slate-950 px-4 text-sm font-bold text-white hover:bg-slate-800">Envoyer la demande</button>
                            </form>
                        @endif
                        <p class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500">
                            Un problème avec cette annonce ?
                            <a href="https://wa.me/221774882987?text={{ $reportText }}" target="_blank" rel="noopener" class="font-semibold text-slate-700 underline">Signaler l'annonce</a>
                        </p>
                    </section>
                </aside>
            </div>

            {{-- Guides du blog sur le même produit --}}
            @if ($relatedArticles->isNotEmpty())
                <style>
                    #agk-guides { margin-top: 24px; display: grid; gap: 12px; }
                    #agk-guides h2 { font-size: 18px; font-weight: 800; color: #2B211D; }
                    #agk-guides a { display: flex; align-items: center; gap: 14px; padding: 12px; border: 1px solid #E8E0D9; border-radius: 14px; background: #fff; }
                    #agk-guides a:hover { border-color: #7D5A50; }
                    #agk-guides img { width: 96px; height: 72px; flex: none; border-radius: 10px; object-fit: cover; }
                    #agk-guides b { display: block; font-size: 15px; line-height: 1.35; color: #2B211D; }
                    #agk-guides small { font-size: 13px; color: #6B5E57; }
                </style>
                <section id="agk-guides" aria-labelledby="agk-guides-titre">
                    <h2 id="agk-guides-titre">Nos conseils sur ce produit</h2>
                    @foreach ($relatedArticles as $guide)
                        <a href="{{ route('blog.show', $guide->slug) }}">
                            <img src="{{ $guide->image_url }}" alt="" loading="lazy" decoding="async">
                            <span><b>{{ $guide->title }}</b><small>{{ $guide->category }}@if ($guide->reading_time) · {{ $guide->reading_time }} min de lecture @endif</small></span>
                        </a>
                    @endforeach
                </section>
            @endif

            @if ($relatedListings->isNotEmpty())
                <style>
                    #agk-autres { margin-top: 40px; color: #2B211D; }
                    #agk-autres .tete { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 8px 16px; }
                    #agk-autres h2 { font-size: 20px; font-weight: 800; }
                    #agk-autres .tete a { font-size: 14px; font-weight: 700; color: #7D5A50; }
                    #agk-autres .grille { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 16px; }
                    #agk-autres article { position: relative; overflow: hidden; border: 1px solid #E8E0D9; border-radius: 16px; background: #fff; }
                    #agk-autres .photo { aspect-ratio: 4 / 3; overflow: hidden; background: #F1ECE7; }
                    #agk-autres .photo img { width: 100%; height: 100%; object-fit: cover; }
                    #agk-autres .infos { display: grid; gap: 4px; padding: 12px; }
                    #agk-autres h3 { font-size: 14px; font-weight: 700; line-height: 1.35; }
                    #agk-autres h3 a::after { content: ''; position: absolute; inset: 0; }
                    #agk-autres a:hover { text-decoration: underline; }
                    #agk-autres .prix { font-size: 15px; font-weight: 800; }
                    #agk-autres .prix span { font-size: 12px; font-weight: 600; color: #6B5E57; }
                    #agk-autres .lieu { font-size: 13px; color: #6B5E57; }
                    @media (min-width: 1024px) { #agk-autres .grille { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; } }
                </style>
                <section id="agk-autres" aria-labelledby="agk-autres-titre">
                    <div class="tete">
                        <h2 id="agk-autres-titre">Autres annonces à découvrir</h2>
                        <a href="{{ route('products.index', ['category' => $listing->category->slug]) }}">Toute la catégorie →</a>
                    </div>
                    <div class="grille">
                        @foreach ($relatedListings as $related)
                            <article>
                                <div class="photo">
                                    @if ($related->photos->isNotEmpty())
                                        <img src="{{ Storage::url($related->photos->first()->path) }}" alt="{{ $related->title }}" width="480" height="360" loading="lazy" decoding="async" onerror="this.remove()">
                                    @endif
                                </div>
                                <div class="infos">
                                    <h3 class="line-clamp-2"><a href="{{ route('listings.show', $related) }}">{{ $related->title }}</a></h3>
                                    @if ($related->price > 0)
                                        <p class="prix">{{ number_format((float) $related->price, 0, ',', ' ') }} FCFA <span>{{ \App\Support\PriceUnit::label($related) }}</span></p>
                                    @else
                                        <p class="prix">Prix sur demande</p>
                                    @endif
                                    @if ($related->location)
                                        <p class="lieu truncate">{{ $related->location }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
