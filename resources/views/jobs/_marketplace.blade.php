@if (($marketplaceListings ?? collect())->isNotEmpty())
    @php
        $mkLabels = ['Cereales' => 'Céréales', 'Legumes' => 'Légumes', 'Elevage' => 'Élevage', 'Materiel agricole' => 'Matériel agricole', 'Legumineuses' => 'Légumineuses'];
    @endphp
    <section class="mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 sm:pt-16 lg:px-8" aria-labelledby="jobs-marketplace">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Marketplace agricole</p>
                <h2 id="jobs-marketplace" class="mt-1 text-2xl font-extrabold tracking-tight">À vendre en ce moment</h2>
                <p class="mt-1 text-sm text-[#5C4F49]">Matériel, bétail, récoltes et intrants vendus directement par les producteurs du Sénégal.</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline">
                Voir les {{ $listingCount }} produits
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            @foreach ($marketplaceListings as $item)
                @php
                    $photo = $item->photos->first();
                    $img = $photo ? \Illuminate\Support\Facades\Storage::url($photo->path) : $item->category?->image_url;
                @endphp
                <a href="{{ route('listings.show', $item) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white transition hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.12)] motion-reduce:hover:translate-y-0">
                    <div class="aspect-[4/3] overflow-hidden bg-[#F1ECE7]">
                        @if ($img)
                            <img src="{{ $img }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04] motion-reduce:transition-none">
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col gap-1 p-3 sm:p-3.5">
                        @if ($item->category)
                            <p class="text-xs font-bold text-[#7D5A50]">{{ $mkLabels[$item->category->name] ?? $item->category->name }}</p>
                        @endif
                        <h3 class="line-clamp-2 text-[13px] font-bold leading-snug sm:text-[15px]">{{ $item->title }}</h3>
                        <p class="text-base font-extrabold sm:text-lg">{{ $item->price ? number_format((float) $item->price, 0, ',', ' ') : 'Prix sur demande' }} @if ($item->price)<span class="text-[11px] font-bold sm:text-xs">FCFA</span>@endif</p>
                        <p class="mt-auto truncate pt-1 text-[11px] text-[#6B5E57] sm:text-xs">{{ $item->location }}</p>
                        @if ($item->user?->name)
                            <p class="truncate text-[11px] font-semibold text-[#3F3430] sm:text-xs">{{ $item->user->name }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
