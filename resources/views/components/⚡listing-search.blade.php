<?php

use App\Models\Category;
use App\Models\Listing;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $type = '';
    public string $category = '';
    public string $location = '';
    public string $minPrice = '';
    public string $maxPrice = '';
    public string $sort = 'newest';
    public string $segment = 'for_you';
    public bool $availableNow = false;
    public int $perPage = 12;

    public function mount(): void
    {
        $this->search = (string) request('search', '');
        $this->type = in_array(request('type'), ['offer', 'request'], true) ? (string) request('type') : '';
        $this->location = (string) request('location', '');
        $this->availableNow = request('available_now') === '1';
        $requestedCategory = trim((string) request('category', ''));

        if ($requestedCategory !== '') {
            $cat = is_numeric($requestedCategory)
                ? Category::query()->find((int) $requestedCategory)
                : Category::query()->where('slug', $requestedCategory)->orWhere('name', 'like', "%{$requestedCategory}%")->first();

            if ($cat) {
                $this->category = (string) $cat->id;
            }
        }
    }

    public function updated(): void
    {
        $this->perPage = 12;
        $this->resetPage();
    }

    public function clearPrice(): void
    {
        $this->minPrice = '';
        $this->maxPrice = '';
        $this->perPage = 12;
        $this->resetPage();
    }

    public function browseCategory(string $categoryId): void
    {
        $this->resetFilters();
        $this->category = $categoryId;
    }

    public function loadMore(): void
    {
        $this->perPage += 12;
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'type', 'category', 'location', 'minPrice', 'maxPrice', 'sort', 'segment', 'availableNow']);
        $this->sort = 'newest';
        $this->segment = 'for_you';
        $this->perPage = 12;
        $this->resetPage();
    }

    public function chooseSegment(string $segment): void
    {
        $this->segment = $segment;
        $this->sort = $segment === 'trending' ? 'trending' : 'newest';
        $this->resetPage();
    }

    public function render()
    {
        $query = Listing::query()
            ->active()
            ->with(['category', 'photos', 'user'])
            ->withCount('contactRequests')
            ->latest();

        $query->when($this->search, function ($query) {
            $term = '%'.$this->search.'%';

            $query->where(function ($query) use ($term) {
                $query->where('title', 'like', $term)
                    ->orWhere('product', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        });

        $query->when($this->type, fn ($query) => $query->where('type', $this->type));
        $query->when($this->category, fn ($query) => $query->where('category_id', $this->category));
        $query->when($this->location, fn ($query) => $query->where('location', 'like', '%'.$this->location.'%'));
        $query->when($this->minPrice !== '', fn ($query) => $query->where('price', '>=', (float) $this->minPrice));
        $query->when($this->maxPrice !== '', fn ($query) => $query->where('price', '<=', (float) $this->maxPrice));
        $query->when($this->availableNow, function ($query) {
            $query->where(function ($query) {
                $query->whereNull('available_from')->orWhere('available_from', '<=', now()->toDateString());
            })->where(function ($query) {
                $query->whereNull('quantity')->orWhere('quantity', '>', 0);
            });
        });

        match ($this->sort) {
            'price_asc' => $query->reorder()->orderByRaw('price is null')->orderBy('price'),
            'price_desc' => $query->reorder()->orderByDesc('price'),
            'trending' => $query->reorder()->orderByDesc('contact_requests_count')->latest(),
            default => $query->reorder()->latest(),
        };

        return $this->view([
            'categories' => Category::query()
                ->where('is_active', true)
                ->withCount(['listings as active_listings_count' => fn ($query) => $query->active()])
                ->orderBy('name')
                ->get(),
            'listings' => $query->paginate($this->perPage),
        ]);
    }
};
?>

@php
    $catLabels = ['Cereales' => 'Céréales', 'Legumes' => 'Légumes', 'Elevage' => 'Élevage', 'Materiel agricole' => 'Matériel agricole', 'Legumineuses' => 'Légumineuses'];
    $catLabel = fn (?string $name) => $name ? ($catLabels[$name] ?? $name) : '';
    $visibleCategories = $categories->filter(fn ($c) => $c->active_listings_count > 0)->sortByDesc('active_listings_count')->values();
    $totalActive = $categories->sum('active_listings_count');
    $selectedCat = $category !== '' ? $categories->firstWhere('id', (int) $category) : null;
    $activeFilterCount = collect([$search, $type, $category, $location, $minPrice, $maxPrice])->filter(fn ($v) => $v !== '' && $v !== null)->count() + ($availableNow ? 1 : 0);
    $hasFilters = $activeFilterCount > 0;
    $fcfa = fn ($n) => number_format((float) $n, 0, ',', ' ');
    $chip = 'inline-flex h-8 items-center gap-0.5 rounded-full bg-[#F4ECE6] pl-3 pr-1 text-[13px] font-semibold text-[#5E4239]';
    $chipX = 'flex h-7 w-7 items-center justify-center rounded-full text-base hover:bg-[#E9DCD2]';
    $field = 'block h-11 w-full rounded-xl border-[#E1D7CF] text-[15px] focus:border-[#7D5A50] focus:ring-[#7D5A50] lg:h-10 lg:text-sm';
@endphp

<div class="text-[#2B211D]"
     x-data="{
        view: (() => { try { return localStorage.getItem('agk_products_view') || 'grid' } catch (e) { return 'grid' } })(),
        filtersOpen: false,
        allCats: false,
        setView(v) { this.view = v; try { localStorage.setItem('agk_products_view', v) } catch (e) {} }
     }"
     @keydown.escape.window="filtersOpen = false">

    {{-- ── En-tête de section ── --}}
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Marketplace</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Dernières annonces</h2>
        </div>
        <a href="{{ route('products.index') }}" class="hidden items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline sm:inline-flex">
            Tout le catalogue
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    {{-- ── Catégories en pastilles ── --}}
    <nav aria-label="Catégories d'annonces" class="-mx-4 mt-4 overflow-x-auto px-4 [scrollbar-width:none] sm:mx-0 sm:px-0 [&::-webkit-scrollbar]:hidden">
        <ul class="flex gap-2 sm:flex-wrap">
            <li class="shrink-0">
                <button type="button" wire:click="$set('category', '')"
                        @class(['inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-sm transition sm:h-10', 'bg-[#2B211D] font-bold text-white' => !$selectedCat, 'border border-[#E1D7CF] bg-white font-semibold hover:border-[#7D5A50]' => $selectedCat])
                        @if (!$selectedCat) aria-pressed="true" @endif>
                    Tout <span class="font-medium opacity-70">{{ $totalActive }}</span>
                </button>
            </li>
            @foreach ($visibleCategories as $cat)
                @php $active = $selectedCat && $selectedCat->id === $cat->id; @endphp
                <li class="shrink-0">
                    <button type="button" wire:click="$set('category', '{{ $cat->id }}')"
                            @class(['inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-sm transition sm:h-10', 'bg-[#2B211D] font-bold text-white' => $active, 'border border-[#E1D7CF] bg-white font-semibold hover:border-[#7D5A50]' => !$active])
                            @if ($active) aria-pressed="true" @endif>
                        {{ $catLabel($cat->name) }} <span @class(['font-medium', 'opacity-70' => $active, 'text-[#8A7A71]' => !$active])>{{ $cat->active_listings_count }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="mt-5 grid gap-6 lg:grid-cols-[248px_minmax(0,1fr)] lg:gap-7">

        {{-- ══════════ FILTRES : colonne (ordinateur) / panneau du bas (mobile) ══════════ --}}
        <aside :class="{ 'hidden lg:block': !filtersOpen, 'fixed inset-0 z-50 flex flex-col justify-end bg-black/50': filtersOpen }"
               @click.self="filtersOpen = false"
               class="hidden lg:block lg:sticky lg:top-28 lg:self-start">
            <div class="flex max-h-[88vh] flex-col overflow-hidden rounded-t-2xl bg-white lg:max-h-none lg:rounded-2xl lg:border lg:border-[#E8E0D9]">

                <div class="flex items-center gap-2 border-b border-[#EFE8E2] px-5 pb-3 pt-4 lg:hidden">
                    <h2 class="text-lg font-extrabold">Filtres</h2>
                    @if ($hasFilters)
                        <button type="button" wire:click="resetFilters" class="ml-auto text-sm font-bold text-[#7D5A50]">Tout effacer</button>
                    @endif
                    <button type="button" @click="filtersOpen = false" @class(['flex h-10 w-10 items-center justify-center rounded-full text-[#6B5E57] hover:text-[#2B211D]', 'ml-auto' => !$hasFilters]) aria-label="Fermer les filtres">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="flex-1 space-y-5 overflow-y-auto px-5 py-5">
                    {{-- Type d'annonce --}}
                    <fieldset>
                        <legend class="mb-2.5 text-sm font-extrabold">Type d'annonce</legend>
                        <div class="grid grid-cols-3 gap-1 rounded-xl bg-[#F4EFEA] p-1 text-[13px] font-semibold">
                            <button type="button" wire:click="$set('type', '')" @class(['h-9 rounded-lg transition', 'bg-white font-bold shadow-sm' => $type === '', 'text-[#6B5E57] hover:text-[#2B211D]' => $type !== ''])>Toutes</button>
                            <button type="button" wire:click="$set('type', 'offer')" @class(['h-9 rounded-lg transition', 'bg-white font-bold shadow-sm' => $type === 'offer', 'text-[#6B5E57] hover:text-[#2B211D]' => $type !== 'offer'])>Offres</button>
                            <button type="button" wire:click="$set('type', 'request')" @class(['h-9 rounded-lg transition', 'bg-white font-bold shadow-sm' => $type === 'request', 'text-[#6B5E57] hover:text-[#2B211D]' => $type !== 'request'])>Demandes</button>
                        </div>
                    </fieldset>

                    <div class="h-px bg-[#EFE8E2]"></div>

                    {{-- Catégorie --}}
                    <fieldset>
                        <legend class="mb-2.5 text-sm font-extrabold">Catégorie</legend>
                        <div class="space-y-1">
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1.5 text-sm hover:bg-[#FAF8F5]">
                                <input type="radio" value="" wire:model.live="category" class="h-4 w-4 border-[#C9B8AC] text-[#7D5A50] focus:ring-[#7D5A50]">
                                <span @class(['font-bold' => !$selectedCat])>Toutes</span>
                                <span class="ml-auto text-[#8A7A71]">{{ $totalActive }}</span>
                            </label>
                            @foreach ($visibleCategories as $cat)
                                @php $sel = $selectedCat && $selectedCat->id === $cat->id; @endphp
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1.5 text-sm hover:bg-[#FAF8F5]" wire:key="fcat-{{ $cat->id }}"
                                       @if ($loop->index >= 4 && !$sel) x-show="allCats" @endif>
                                    <input type="radio" value="{{ $cat->id }}" wire:model.live="category" class="h-4 w-4 border-[#C9B8AC] text-[#7D5A50] focus:ring-[#7D5A50]">
                                    <span @class(['font-bold' => $sel])>{{ $catLabel($cat->name) }}</span>
                                    <span class="ml-auto text-[#8A7A71]">{{ $cat->active_listings_count }}</span>
                                </label>
                            @endforeach
                        </div>
                        @if ($visibleCategories->count() > 4)
                            <button type="button" @click="allCats = !allCats" class="mt-1.5 px-1 text-sm font-bold text-[#7D5A50] hover:underline"
                                    x-text="allCats ? 'Voir moins' : 'Voir les {{ $visibleCategories->count() - 4 }} autres'">Voir les {{ $visibleCategories->count() - 4 }} autres</button>
                        @endif
                    </fieldset>

                    <div class="h-px bg-[#EFE8E2]"></div>

                    <div>
                        <label for="lsLocation" class="mb-2 block text-sm font-extrabold">Région ou localité</label>
                        <input id="lsLocation" type="text" wire:model.live.debounce.500ms="location" placeholder="Thiès, Saint-Louis…" class="{{ $field }}">
                    </div>

                    <div class="h-px bg-[#EFE8E2]"></div>

                    <fieldset>
                        <legend class="mb-2 text-sm font-extrabold">Prix (FCFA)</legend>
                        <div class="grid grid-cols-2 gap-2">
                            <input aria-label="Prix minimum en FCFA" type="number" min="0" inputmode="numeric" wire:model.live.debounce.400ms="minPrice" placeholder="Min" class="{{ $field }}">
                            <input aria-label="Prix maximum en FCFA" type="number" min="0" inputmode="numeric" wire:model.live.debounce.400ms="maxPrice" placeholder="Max" class="{{ $field }}">
                        </div>
                    </fieldset>

                    <label for="availableNow" class="flex cursor-pointer items-center gap-2.5 text-sm">
                        <input id="availableNow" type="checkbox" wire:model.live="availableNow" class="h-4 w-4 rounded border-[#C9B8AC] text-[#7D5A50] focus:ring-[#7D5A50]">
                        <span class="font-semibold">Disponible tout de suite</span>
                    </label>

                    @if ($hasFilters)
                        <button type="button" wire:click="resetFilters" class="hidden text-sm font-bold text-[#7D5A50] hover:underline lg:inline-block">Effacer tous les filtres</button>
                    @endif
                </div>

                <div class="border-t border-[#EFE8E2] px-5 pb-6 pt-3 lg:hidden">
                    <button type="button" @click="filtersOpen = false" class="h-12 w-full rounded-xl bg-[#7D5A50] text-base font-bold text-white transition hover:bg-[#6b4d44]">
                        Voir les {{ $listings->total() }} annonce{{ $listings->total() > 1 ? 's' : '' }}
                    </button>
                </div>
            </div>
        </aside>

        {{-- ══════════ RÉSULTATS ══════════ --}}
        <section id="liste-annonces" class="min-w-0" style="scroll-margin-top: 140px;" aria-labelledby="ls-results">
            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 id="ls-results" class="mr-1 text-sm sm:text-[15px]">
                        <strong>{{ $listings->total() }} annonce{{ $listings->total() > 1 ? 's' : '' }}</strong>
                        @if ($search !== '')
                            <span class="text-[#6B5E57]">pour « {{ $search }} »</span>
                        @endif
                    </h3>

                    <div class="ml-auto flex items-center gap-2">
                        <label for="lsSort" class="sr-only sm:not-sr-only sm:text-[13px] sm:text-[#6B5E57]">Trier</label>
                        <select id="lsSort" wire:model.live="sort"
                                class="h-9 rounded-lg border-[#E1D7CF] bg-white py-0 pl-3 pr-8 text-[13px] font-semibold focus:border-[#7D5A50] focus:ring-[#7D5A50] sm:h-10 sm:text-sm">
                            <option value="newest">Plus récentes</option>
                            <option value="price_asc">Prix croissant</option>
                            <option value="price_desc">Prix décroissant</option>
                            <option value="trending">Plus consultées</option>
                        </select>

                        <button type="button" @click="filtersOpen = true"
                                class="flex h-9 items-center gap-1.5 rounded-lg border border-[#E1D7CF] bg-white px-3 text-[13px] font-bold lg:hidden">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M7 12h10M10 18h4"/></svg>
                            Filtres
                            @if ($activeFilterCount)
                                <span class="flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-[#7D5A50] px-1.5 text-[11px] text-white">{{ $activeFilterCount }}</span>
                            @endif
                        </button>

                        <div class="hidden overflow-hidden rounded-lg border border-[#E1D7CF] sm:flex" role="group" aria-label="Affichage">
                            <button type="button" @click="setView('grid')" :aria-pressed="view === 'grid'"
                                    :class="view === 'grid' ? 'bg-[#2B211D] text-white' : 'bg-white text-[#3F3430] hover:bg-[#FAF8F5]'"
                                    class="flex h-10 w-10 items-center justify-center transition" aria-label="Vue grille">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" stroke-width="2"/><rect x="14" y="4" width="6" height="6" stroke-width="2"/><rect x="4" y="14" width="6" height="6" stroke-width="2"/><rect x="14" y="14" width="6" height="6" stroke-width="2"/></svg>
                            </button>
                            <button type="button" @click="setView('list')" :aria-pressed="view === 'list'"
                                    :class="view === 'list' ? 'bg-[#2B211D] text-white' : 'bg-white text-[#3F3430] hover:bg-[#FAF8F5]'"
                                    class="flex h-10 w-10 items-center justify-center transition" aria-label="Vue liste">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M9 6h11M9 12h11M9 18h11M4.5 6h.01M4.5 12h.01M4.5 18h.01"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Filtres actifs --}}
                @if ($hasFilters)
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($search !== '')
                            <span class="{{ $chip }}">« {{ $search }} »<button type="button" wire:click="$set('search', '')" class="{{ $chipX }}" aria-label="Retirer la recherche">×</button></span>
                        @endif
                        @if ($type !== '')
                            <span class="{{ $chip }}">{{ $type === 'offer' ? 'Offres de vente' : "Demandes d'achat" }}<button type="button" wire:click="$set('type', '')" class="{{ $chipX }}" aria-label="Retirer le type">×</button></span>
                        @endif
                        @if ($selectedCat)
                            <span class="{{ $chip }}">{{ $catLabel($selectedCat->name) }}<button type="button" wire:click="$set('category', '')" class="{{ $chipX }}" aria-label="Retirer la catégorie">×</button></span>
                        @endif
                        @if ($location !== '')
                            <span class="{{ $chip }}">{{ $location }}<button type="button" wire:click="$set('location', '')" class="{{ $chipX }}" aria-label="Retirer la localité">×</button></span>
                        @endif
                        @if ($minPrice !== '' || $maxPrice !== '')
                            <span class="{{ $chip }}">
                                @if ($minPrice !== '' && $maxPrice !== '') {{ $fcfa($minPrice) }} – {{ $fcfa($maxPrice) }} FCFA
                                @elseif ($minPrice !== '') ≥ {{ $fcfa($minPrice) }} FCFA
                                @else ≤ {{ $fcfa($maxPrice) }} FCFA @endif
                                <button type="button" wire:click="clearPrice" class="{{ $chipX }}" aria-label="Retirer le filtre de prix">×</button>
                            </span>
                        @endif
                        @if ($availableNow)
                            <span class="{{ $chip }}">Disponible tout de suite<button type="button" wire:click="$set('availableNow', false)" class="{{ $chipX }}" aria-label="Retirer le filtre de disponibilité">×</button></span>
                        @endif
                        <button type="button" wire:click="resetFilters" class="ml-1 text-[13px] font-bold text-[#7D5A50] hover:underline">Tout effacer</button>
                    </div>
                @endif

                <div class="h-[3px] overflow-hidden rounded" aria-hidden="true">
                    <div wire:loading.delay class="h-full w-1/2 animate-pulse rounded bg-[#7D5A50]"></div>
                </div>
            </div>

            @if ($listings->count())
                <div id="agrikoom-listings-container" data-view="grid" :data-view="view"
                     wire:loading.class.delay="pointer-events-none opacity-60"
                     class="group/results grid grid-cols-2 gap-3 transition-opacity sm:grid-cols-3 sm:gap-4 xl:grid-cols-4 sm:data-[view=list]:grid-cols-1">
                    @foreach ($listings as $listing)
                        @php
                            $sellerName = $listing->user?->name;
                            $sellerPhone = $listing->user->phone ?? '';
                            $phoneDigits = \App\Support\Phone::whatsapp($sellerPhone);
                            $telPhone = \App\Support\Phone::tel($sellerPhone);
                            $whatsAppMessage = urlencode('Bonjour, je vous contacte depuis Agrikoom pour votre annonce : '.$listing->title);
                            $firstPhoto = $listing->photos->first();
                            $photoCount = $listing->photos->count();
                            $imgSrc = $firstPhoto ? \Illuminate\Support\Facades\Storage::url($firstPhoto->path) : null;
                            $isRequest = $listing->type === 'request';
                        @endphp

                        <article data-vues="{{ (int) $listing->views_count }}" wire:key="listing-{{ $listing->id }}"
                                 class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white transition duration-200 hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:group-data-[view=list]/results:flex-row">

                            <div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-[#F1ECE7] sm:group-data-[view=list]/results:w-56 lg:group-data-[view=list]/results:w-64">
                                @if ($imgSrc)
                                    <img src="{{ $imgSrc }}" alt="{{ $listing->title }}" width="480" height="360"
                                         loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}" decoding="async"
                                         onerror="this.onerror=null;this.classList.add('hidden');this.nextElementSibling.classList.replace('hidden','flex');"
                                         class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04] motion-reduce:transition-none">
                                @endif
                                <div class="{{ $imgSrc ? 'hidden' : 'flex' }} absolute inset-0 flex-col items-center justify-center gap-1.5 text-[#8A7A71]">
                                    <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>
                                    <span class="text-xs font-semibold">Photo non disponible</span>
                                </div>
                                @if ($isRequest)
                                    <span class="absolute left-2 top-2 rounded-md bg-[#B45309] px-2 py-0.5 text-[11px] font-bold text-white">Demande d'achat</span>
                                @endif
                                @if ($photoCount > 1)
                                    <span class="absolute bottom-2 right-2 rounded-md bg-[#2B211D]/80 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $photoCount }} photos</span>
                                @endif
                            </div>

                            <div class="flex min-w-0 flex-1 flex-col gap-1 p-2.5 sm:gap-1.5 sm:p-3.5">
                                @if ($listing->category)
                                    <p class="hidden text-xs font-bold text-[#7D5A50] sm:block">{{ $catLabel($listing->category->name) }}</p>
                                @endif

                                <h3 class="line-clamp-2 min-h-[2.7em] text-[13px] font-bold leading-snug sm:text-[15px] sm:group-data-[view=list]/results:min-h-0">
                                    <a href="{{ route('listings.show', $listing) }}" class="after:absolute after:inset-0 after:content-[''] hover:text-[#7D5A50] focus:outline-none focus-visible:after:rounded-2xl focus-visible:after:ring-2 focus-visible:after:ring-[#7D5A50]">
                                        {{ $listing->title }}
                                    </a>
                                </h3>

                                <div class="flex flex-wrap items-baseline gap-x-1">
                                    @if ($listing->price)
                                        @if ($isRequest)<span class="w-full text-[11px] font-semibold text-[#6B5E57] sm:text-xs">Budget</span>@endif
                                        <span class="text-base font-extrabold tracking-tight sm:text-xl">{{ $fcfa($listing->price) }}</span>
                                        <span class="text-[11px] font-bold sm:text-[13px]">FCFA</span>
                                        @if ($listing->unit)
                                            <span class="w-full truncate text-[11px] text-[#6B5E57] min-[480px]:w-auto sm:text-[13px]">{{ \App\Support\PriceUnit::label($listing) }}</span>
                                        @endif
                                    @else
                                        <span class="text-sm font-bold sm:text-base">Prix sur demande</span>
                                    @endif
                                </div>

                                @if ($listing->is_negotiable)
                                    <span class="self-start rounded-md bg-[#F4ECE6] px-2 py-0.5 text-[11px] font-semibold text-[#7D5A50] sm:text-xs">Négociable</span>
                                @endif

                                <div class="mt-auto flex flex-col gap-1 border-t border-[#EFE8E2] pt-2 sm:pt-2.5">
                                    @if ($listing->location)
                                        <p class="flex items-center gap-1.5 text-[11px] text-[#3F3430] sm:text-[13px]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                            <span class="truncate">{{ $listing->location }}</span>
                                        </p>
                                    @endif
                                    @if ($sellerName)
                                        <p class="flex items-center gap-1.5 text-[11px] font-semibold text-[#2B211D] sm:text-[13px]">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0116 0"/></svg>
                                            <span class="truncate">{{ $sellerName }}</span>
                                        </p>
                                    @endif
                                    @if ($listing->created_at)
                                        <p class="flex items-center gap-1.5 text-[11px] text-[#6B5E57] sm:text-xs" title="Publiée le {{ $listing->created_at->translatedFormat('j F Y à H:i') }}">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                            <span class="truncate">Publiée le {{ $listing->created_at->translatedFormat('j M Y') }}</span>
                                        </p>
                                    @endif
                                    @if ((int) $listing->views_count > 10)
                                        <p class="flex items-center gap-1.5 text-[11px] text-[#6B5E57] sm:text-xs">
                                            <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <span class="truncate">{{ number_format((int) $listing->views_count, 0, ',', ' ') }} vue{{ $listing->views_count > 1 ? 's' : '' }}</span>
                                        </p>
                                    @endif
                                    @if ($phoneDigits)
                                        <div class="mt-1.5 flex items-center gap-2">
                                            <a href="https://wa.me/{{ $phoneDigits }}?text={{ $whatsAppMessage }}" target="_blank" rel="noopener"
                                           data-track-listing="{{ $listing->id }}" data-track-channel="whatsapp"
                                           class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#CFE6D7] bg-[#EEF7F1] text-[#1E7A45] transition hover:bg-[#DDF0E3] sm:h-10 sm:w-10"
                                           aria-label="Contacter {{ $sellerName ?: 'le vendeur' }} sur WhatsApp" title="WhatsApp">
                                            <svg class="h-[18px] w-[18px]" viewBox="0 0 175.216 175.552" fill="currentColor" aria-hidden="true"><path d="M87.44 0C38.986 0 .215 38.683.215 87.03c0 15.323 3.996 30.278 11.602 43.42L.001 175.552l46.3-12.14C59.126 170.68 73.14 174.19 87.44 174.19c48.455 0 87.776-38.683 87.776-87.03C175.216 38.683 135.895 0 87.44 0zm0 160.49c-13.457 0-26.636-3.62-38.07-10.46l-2.73-1.62-28.282 7.414 7.56-27.59-1.774-2.828C17.6 114.218 13.825 100.84 13.825 87.03c0-40.593 33.027-73.62 73.615-73.62 40.59 0 73.616 33.027 73.616 73.62 0 40.59-33.027 73.46-73.616 73.46z"/><path d="M129.08 104.918c-2.21-1.106-13.09-6.456-15.117-7.19-2.028-.737-3.504-1.106-4.98 1.106-1.476 2.21-5.718 7.19-7.011 8.666-1.292 1.476-2.584 1.66-4.797.554-2.21-1.106-9.335-3.44-17.78-10.975-6.572-5.868-11.013-13.113-12.305-15.323-1.292-2.21-.137-3.408.97-4.51.993-.993 2.21-2.585 3.317-3.878 1.106-1.292 1.476-2.21 2.21-3.686.737-1.476.37-2.769-.184-3.878-.554-1.106-4.98-12.027-6.826-16.46-1.797-4.325-3.624-3.737-4.98-3.804-1.292-.062-2.769-.075-4.244-.075-1.476 0-3.878.554-5.903 2.769-2.028 2.21-7.747 7.57-7.747 18.49s7.932 21.443 9.038 22.919c1.106 1.476 15.606 23.84 37.825 33.43 5.286 2.284 9.414 3.646 12.63 4.667 5.306 1.687 10.137 1.448 13.955.877 4.257-.636 13.09-5.351 14.937-10.516 1.845-5.165 1.845-9.593 1.291-10.516-.554-.922-2.028-1.476-4.24-2.582z"/></svg>
                                        </a>
                                            <a href="tel:{{ $telPhone }}" data-track-listing="{{ $listing->id }}" data-track-channel="phone"
                                           class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#E8E0D9] bg-white text-[#3F3430] transition hover:bg-[#FAF8F5] sm:h-10 sm:w-10"
                                           aria-label="Appeler {{ $sellerName ?: 'le vendeur' }}" title="Appeler">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/></svg>
                                        </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Mobile : chargement progressif --}}
                @if ($listings->hasMorePages())
                    <div class="mt-6 flex flex-col items-center gap-3 sm:hidden">
                        <p class="text-[13px] text-[#5C4F49]">{{ $listings->lastItem() }} annonces vues sur {{ $listings->total() }}</p>
                        <div class="h-1 w-44 overflow-hidden rounded bg-[#E8E0D9]" aria-hidden="true">
                            <div class="h-full rounded bg-[#7D5A50]" style="width: {{ round(($listings->lastItem() ?? 0) / max(1, $listings->total()) * 100) }}%"></div>
                        </div>
                        <button type="button" wire:click="loadMore" wire:loading.attr="disabled"
                                class="flex h-12 w-full items-center justify-center rounded-xl border border-[#D7C7BC] bg-white text-[15px] font-bold">
                            <span wire:loading.remove wire:target="loadMore">Afficher plus d'annonces</span>
                            <span wire:loading wire:target="loadMore">Chargement…</span>
                        </button>
                    </div>
                @endif

                {{-- Ordinateur et tablette : pagination --}}
                <div class="mt-8 hidden sm:block">
                    {{ $listings->links(data: ['scrollTo' => '#liste-annonces']) }}
                </div>
            @else
                <div class="mt-2 flex flex-col items-center gap-3 rounded-2xl border border-dashed border-[#D7C7BC] bg-white px-6 py-12 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#F4ECE6]">
                        <svg class="h-6 w-6 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4M8.5 11h5"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold">
                        Aucune annonce
                        @if ($search !== '') pour « {{ $search }} »@endif
                        @if ($location !== '') à {{ $location }}@endif
                    </h3>
                    <p class="max-w-md text-sm leading-relaxed text-[#5C4F49]">Élargissez la zone ou retirez un filtre. Vous pouvez aussi publier une demande : les vendeurs pourront vous contacter.</p>
                    <div class="mt-1 flex flex-wrap justify-center gap-2">
                        @if ($location !== '')
                            <button type="button" wire:click="$set('location', '')" class="flex h-11 items-center rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-bold hover:border-[#7D5A50]">Chercher dans tout le Sénégal</button>
                        @endif
                        <button type="button" wire:click="resetFilters" class="flex h-11 items-center rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-bold hover:border-[#7D5A50]">Voir toutes les annonces</button>
                        <a href="{{ route('listings.create') }}" class="flex h-11 items-center rounded-xl bg-[#7D5A50] px-4 text-sm font-bold text-white hover:bg-[#6b4d44]">Publier une annonce</a>
                    </div>
                </div>
            @endif

            {{-- Continuer avec une autre catégorie --}}
            @if ($selectedCat)
                <nav aria-labelledby="ls-other-cats" class="mt-10 rounded-2xl border border-[#E8E0D9] bg-white p-5 sm:p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Vous avez parcouru {{ $catLabel($selectedCat->name) }}</p>
                    <h3 id="ls-other-cats" class="mt-1 text-lg font-extrabold sm:text-xl">Continuer avec une autre catégorie</h3>
                    <ul class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3 xl:grid-cols-4">
                        @foreach ($visibleCategories as $cat)
                            @continue($cat->id === $selectedCat->id)
                            <li wire:key="other-{{ $cat->id }}">
                                <button type="button" wire:click="browseCategory('{{ $cat->id }}')" @click="document.getElementById('liste-annonces').scrollIntoView({ behavior: 'smooth' })"
                                        class="group flex w-full items-center gap-3 rounded-xl border border-[#E8E0D9] p-2 text-left transition hover:border-[#7D5A50] hover:bg-[#FAF8F5]">
                                    <img src="{{ $cat->image_url }}" alt="" loading="lazy" decoding="async" class="h-11 w-11 shrink-0 rounded-lg bg-[#F1ECE7] object-cover">
                                    <span class="min-w-0">
                                        <span class="block text-sm font-bold leading-tight group-hover:text-[#7D5A50]">{{ $catLabel($cat->name) }}</span>
                                        <span class="block text-xs text-[#6B5E57]">{{ $cat->active_listings_count }} annonce{{ $cat->active_listings_count > 1 ? 's' : '' }}</span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                    <button type="button" wire:click="resetFilters" @click="document.getElementById('liste-annonces').scrollIntoView({ behavior: 'smooth' })"
                            class="mt-4 inline-flex h-11 items-center gap-2 rounded-xl bg-[#7D5A50] px-5 text-sm font-bold text-white transition hover:bg-[#6b4d44]">
                        Voir toutes les annonces ({{ $totalActive }})
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </nav>
            @endif
        </section>
    </div>
</div>
