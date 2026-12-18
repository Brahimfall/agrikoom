@if (($marketplaceListings ?? collect())->isNotEmpty())
    <section class="border-t border-slate-200 bg-white py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wide text-[#7D5A50]">Marketplace agricole</p>
                    <h2 class="mt-1 text-lg font-black text-slate-950">Jetez un coup d'œil aux dernières annonces</h2>
                    <p class="mt-1 text-sm text-slate-600">Matériel, bétail, récoltes et intrants vendus directement par les producteurs du Sénégal.</p>
                </div>
                <a href="{{ route('home') }}#categories" class="hidden shrink-0 text-sm font-bold text-[#7D5A50] hover:underline sm:block">Voir les {{ $listingCount }} annonces &rarr;</a>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($marketplaceListings as $item)
                    @php
                        $photo = $item->photos->first();
                        $img = $photo ? Storage::url($photo->path) : $item->category?->image_url;
                    @endphp
                    <a href="{{ route('listings.show', $item) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:border-slate-300 hover:shadow-md">
                        <div class="aspect-[4/3] bg-slate-100">
                            @if ($img)
                                <img src="{{ $img }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                            @endif
                        </div>
                        <div class="p-3.5">
                            <p class="text-[11px] font-semibold uppercase text-[#7D5A50]">{{ $item->category->name ?? '' }}</p>
                            <h3 class="mt-1 line-clamp-2 text-sm font-bold text-slate-950">{{ $item->title }}</h3>
                            <p class="mt-1.5 text-sm font-bold text-slate-900">{{ $item->price ? number_format((float) $item->price, 0, ',', ' ').' FCFA' : 'Prix à négocier' }}</p>
                            <p class="mt-1 text-[11px] text-slate-500">{{ $item->location }} · Publiée {{ $item->created_at?->diffForHumans() }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
            <a href="{{ route('home') }}#categories" class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-lg border border-[#7D5A50]/30 text-sm font-bold text-[#5a3f38] hover:bg-slate-50 sm:hidden">Voir les {{ $listingCount }} annonces</a>
        </div>
    </section>
@endif
