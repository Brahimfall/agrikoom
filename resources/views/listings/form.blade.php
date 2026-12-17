@php
    $isEdit = (bool) $listing?->exists;
    $currentType = old('type', $listing->type ?? 'offer');
    $currentCategoryId = (string) old('category_id', $listing->category_id ?? '');
    $currentTitle = old('title', $listing->title ?? '');
    $currentProduct = old('product', $listing->product ?? '');
    $currentQuantity = old('quantity', $listing->quantity ?? '');
    $currentUnit = old('unit', $listing->unit ?? 'kg');
    $currentPrice = old('price', $listing->price ?? '');
    $currentLocation = old('location', $listing->location ?? (Auth::user()->location ?? ''));
    $currentDescription = old('description', $listing->description ?? '');
    $currentNegotiable = old('_token') !== null ? (bool) old('is_negotiable') : (bool) ($listing->is_negotiable ?? true);

    $defaultAvailability = ($listing?->available_from && $listing->available_from->gt(today())) ? 'later' : 'immediate';
    $currentAvailability = old('availability_type', $defaultAvailability);
    $currentAvailableFrom = old('available_from', $listing?->available_from?->format('Y-m-d') ?? '');

    $currentUserId = (string) old('user_id', $listing->user_id ?? ($vendorMode === 'new' ? '' : Auth::id()));
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold text-slate-950">{{ $isEdit ? 'Modifier l\'annonce' : 'Publier une annonce' }}</h1>
            <p class="mt-1 text-sm text-slate-600">Ajoutez les informations utiles pour que les acheteurs trouvent vite le bon produit.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-[#7D5A50]/20 bg-[#7D5A50]/10 px-4 py-3 text-sm text-[#5a3f38]">
                    {{ session('status') }}
                </div>
            @endif

            {{-- ===== PHOTOS ACTUELLES (hors du formulaire principal : chaque bouton a son propre formulaire) ===== --}}
            @if ($isEdit && $listing->photos->isNotEmpty())
                <div class="mb-6 bg-white border border-slate-200 shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-sm font-bold text-slate-950">Photos actuelles ({{ $listing->photos->count() }}/5)</h2>
                    <p class="mt-1 text-xs text-slate-500">La photo principale s'affiche dans la liste des annonces. Enregistrez vos autres modifications avant d'utiliser ces boutons.</p>
                    <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-3">
                        @foreach ($listing->photos as $photo)
                            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                                <img src="{{ Storage::url($photo->path) }}" alt="Photo {{ $loop->iteration }}" class="h-44 w-full object-cover">
                                <div class="space-y-2 p-3">
                                    @if ($loop->first)
                                        <p class="py-2 text-center text-xs font-bold text-emerald-700">✓ Photo principale</p>
                                    @else
                                        <form method="POST" action="{{ route('listings.photos.main', [$listing, $photo]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Définir comme principale</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('listings.photos.destroy', [$listing, $photo]) }}"
                                          onsubmit="return confirm('Supprimer définitivement cette photo ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="bg-white border border-slate-200 shadow-sm sm:rounded-lg">
                <form id="listing-publish-form"
                      method="POST"
                      action="{{ $isEdit ? route('listings.update', $listing) : route('listings.store') }}"
                      enctype="multipart/form-data"
                      novalidate
                      class="space-y-6 p-6">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    {{-- Bannière d'erreurs récapitulative --}}
                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 shadow-sm">
                            <div class="flex items-center gap-2 font-bold mb-1.5 text-red-900">
                                <svg class="h-5 w-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <span>Veuillez corriger les points suivants avant d'enregistrer :</span>
                            </div>
                            <ul class="list-disc list-inside space-y-1 text-xs text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- ===== SECTION SUPER ADMIN : ATTRIBUTION DE L'ANNONCE ===== --}}
                    @if (Auth::user()?->is_admin)
                        <div class="rounded-2xl border-2 border-dashed border-[#7D5A50]/40 bg-[#7D5A50]/5 p-5">
                            <input type="hidden" name="vendor_mode" id="vendor_mode_input" value="{{ $vendorMode }}">

                            <div class="flex items-center justify-between gap-3 mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#7D5A50] text-white text-xs font-bold">★</span>
                                    <h3 class="text-sm font-bold text-[#7D5A50]">Options Super Admin : Attribution de l'annonce</h3>
                                </div>
                                <span class="rounded-full bg-[#7D5A50] px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-white">Super Admin</span>
                            </div>
                            <p class="text-xs text-slate-600 mb-4">Vous pouvez publier ce produit au nom d'un vendeur ou producteur tiers.</p>

                            <!-- Boutons bascule : Vendeur existant vs Nouveau client -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mb-4">
                                <button type="button"
                                        id="btn-mode-existing"
                                        onclick="setVendorMode('existing')"
                                        class="flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer {{ $vendorMode === 'existing' ? 'bg-[#7D5A50] text-white border-[#7D5A50] shadow-sm' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                                    <span>👤 Vendeur existant</span>
                                    <span class="text-[10px] opacity-80">(Choisir dans la liste)</span>
                                </button>
                                <button type="button"
                                        id="btn-mode-new"
                                        onclick="setVendorMode('new')"
                                        class="flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer {{ $vendorMode === 'new' ? 'bg-emerald-700 text-white border-emerald-700 shadow-sm' : 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' }}">
                                    <span>✨ Nouveau client</span>
                                    <span class="text-[10px] font-semibold opacity-90">(Qui n'existe pas encore)</span>
                                </button>
                            </div>

                            <!-- Bloc Vendeur Existant -->
                            <div id="vendor-existing-block"
                                 class="{{ $vendorMode === 'existing' ? 'grid' : 'hidden' }} grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                                <div>
                                    <label for="user_id_select" class="block text-xs font-semibold text-slate-700 mb-1">Sélectionnez le vendeur propriétaire :</label>
                                    <select id="user_id_select"
                                            name="user_id"
                                            onchange="handleVendorSelectChange(this)"
                                            class="w-full rounded-lg border-slate-300 text-xs focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                        <option value="{{ Auth::id() }}" @selected($currentUserId == (string) Auth::id())>★ Moi-même (Super Admin - {{ Auth::user()->name }})</option>
                                        <option value="-1">➕ Créer un nouveau client...</option>
                                        <optgroup label="── Vendeurs enregistrés ──">
                                            @foreach ($vendors as $v)
                                                @if ($v->id !== Auth::id())
                                                    <option value="{{ $v->id }}" @selected($currentUserId == (string) $v->id)>
                                                        {{ $v->name }} — {{ $v->phone ?: $v->email }} ({{ $v->location ?: 'Sénégal' }})
                                                    </option>
                                                @endif
                                            @endforeach
                                        </optgroup>
                                    </select>
                                </div>
                            </div>

                            <!-- Bloc Nouveau Client / Vendeur -->
                            <div id="vendor-new-block"
                                 class="{{ $vendorMode === 'new' ? '' : 'hidden' }} rounded-xl bg-white p-4 border-2 border-emerald-500/30 space-y-3 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div class="text-xs font-extrabold text-emerald-950 flex items-center gap-1.5">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        <span>Coordonnées du nouveau client / vendeur :</span>
                                    </div>
                                    <span class="text-[10px] text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                        Compte client créé automatiquement
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <div>
                                        <label for="vendor_new_name" class="block text-[11px] font-semibold text-slate-700 mb-1">Nom complet du client *</label>
                                        <input id="vendor_new_name"
                                               type="text"
                                               name="vendor_new_name"
                                               value="{{ old('vendor_new_name') }}"
                                               placeholder="Ex: Samba Diallo"
                                               class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                        @error('vendor_new_name') <span class="text-[10px] text-red-600 font-bold">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label for="vendor_new_phone" class="block text-[11px] font-semibold text-slate-700 mb-1">Téléphone / WhatsApp *</label>
                                        <input id="vendor_new_phone"
                                               type="tel"
                                               name="vendor_new_phone"
                                               value="{{ old('vendor_new_phone') }}"
                                               placeholder="Ex: +221 77 123 45 67"
                                               class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                        @error('vendor_new_phone') <span class="text-[10px] text-red-600 font-bold">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label for="vendor_new_location" class="block text-[11px] font-semibold text-slate-700 mb-1">Localisation / Région</label>
                                        <input id="vendor_new_location"
                                               type="text"
                                               name="vendor_new_location"
                                               value="{{ old('vendor_new_location') }}"
                                               placeholder="Ex: Thiès, Niayes"
                                               class="w-full rounded-lg border-slate-300 text-xs focus:border-emerald-600 focus:ring-emerald-600">
                                    </div>
                                </div>
                                <p class="text-[11px] text-slate-500 italic">
                                    💡 Dès validation, ce client sera créé sur la plateforme et les acheteurs pourront le contacter directement sur son numéro WhatsApp / Téléphone.
                                </p>
                            </div>
                        </div>
                    @endif

                    {{-- ===== CHAMPS PRINCIPAUX DU PRODUIT / ANNONCE ===== --}}
                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="type" class="block text-sm font-medium text-slate-700">Type d'annonce</label>
                            <select id="type" name="type"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                <option value="offer" @selected($currentType === 'offer')>Je vends</option>
                                <option value="request" @selected($currentType === 'request')>Je recherche</option>
                            </select>
                            @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-slate-700">Catégorie</label>
                            <select id="category_id" name="category_id"
                                    class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                <option value="">Choisir une catégorie</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($currentCategoryId == (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-medium text-slate-700">Titre</label>
                            <input id="title" type="text" name="title" value="{{ $currentTitle }}"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="product" class="block text-sm font-medium text-slate-700">Produit</label>
                            <input id="product" type="text" name="product" value="{{ $currentProduct }}"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('product') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="quantity" class="block text-sm font-medium text-slate-700">Quantité</label>
                            <input id="quantity" type="number" min="0" step="0.01" name="quantity" value="{{ $currentQuantity }}"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="unit" class="block text-sm font-medium text-slate-700">Unité</label>
                            <input id="unit" type="text" name="unit" value="{{ $currentUnit }}" placeholder="kg, tonne, sac, caisse"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('unit') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-slate-700">Prix</label>
                            <input id="price" type="number" min="0" step="1" name="price" value="{{ $currentPrice }}"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Disponibilité</label>
                            <input type="hidden" name="availability_type" id="availability_type_input" value="{{ $currentAvailability }}">
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button"
                                        id="btn-avail-immediate"
                                        onclick="setAvailability('immediate')"
                                        class="px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer {{ $currentAvailability === 'immediate' ? 'border-emerald-600 bg-emerald-50 text-emerald-800 ring-2 ring-emerald-500/20' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Immédiat</span>
                                </button>
                                <button type="button"
                                        id="btn-avail-later"
                                        onclick="setAvailability('later')"
                                        class="px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer {{ $currentAvailability === 'later' ? 'border-[#7D5A50] bg-[#7D5A50]/10 text-[#7D5A50] ring-2 ring-[#7D5A50]/20' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Date ultérieure</span>
                                </button>
                            </div>
                            <div id="available-from-block" class="{{ $currentAvailability === 'later' ? '' : 'hidden' }} mt-2">
                                <label for="available_from" class="block text-xs text-slate-600 mb-1">Date prévue :</label>
                                <input id="available_from" type="date" name="available_from" value="{{ $currentAvailableFrom }}"
                                       min="{{ now()->toDateString() }}"
                                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                                @error('available_from') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <p id="available-immediate-hint" class="{{ $currentAvailability === 'later' ? 'hidden' : 'flex' }} mt-1.5 text-[11px] text-emerald-700 items-center gap-1">
                                ✓ En stock / disponible dès aujourd'hui
                            </p>
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-slate-700">Localisation</label>
                            <input id="location" type="text" name="location" value="{{ $currentLocation }}"
                                   class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">
                            @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-3 pt-6">
                            <input id="is_negotiable" type="checkbox" name="is_negotiable" value="1" @checked($currentNegotiable)
                                   class="rounded border-slate-300 text-[#7D5A50] focus:ring-[#7D5A50]">
                            <label for="is_negotiable" class="text-sm font-medium text-slate-700">Prix négociable</label>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" rows="5" name="description"
                                  class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-[#7D5A50] focus:ring-[#7D5A50]">{{ $currentDescription }}</textarea>
                        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="photos" class="block text-sm font-medium text-slate-700">Photos</label>
                        <input id="photos" type="file" name="photos[]" multiple accept="image/*"
                               class="mt-1 block w-full text-sm text-slate-700
                                      file:mr-4 file:rounded-md file:border-0 file:bg-[#7D5A50]/10
                                      file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#7D5A50]
                                      hover:file:bg-[#7D5A50]/20">
                        <p class="mt-1 text-xs text-slate-500">Jusqu'à 5 images, 5 Mo par image.</p>
                        @error('photos')   <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        @error('photos.*') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- ===== BOUTON DE SOUMISSION ===== --}}
                    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                        <a href="{{ route('listings.mine') }}"
                           class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Annuler
                        </a>
                        <button type="submit"
                                id="btn-submit-listing"
                                class="inline-flex items-center justify-center gap-2 rounded-md bg-[#7D5A50] px-5 py-2 text-sm font-semibold text-white hover:bg-[#6b4d44] disabled:opacity-50 transition cursor-pointer">
                            <span id="submit-label">Enregistrer l'annonce</span>
                            <span id="submit-spinner" class="hidden items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>Enregistrement en cours...</span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function setVendorMode(mode) {
            var input = document.getElementById('vendor_mode_input');
            var existingBlock = document.getElementById('vendor-existing-block');
            var newBlock = document.getElementById('vendor-new-block');
            var btnExisting = document.getElementById('btn-mode-existing');
            var btnNew = document.getElementById('btn-mode-new');
            if (!input || !existingBlock || !newBlock) return;

            input.value = mode;
            if (mode === 'new') {
                existingBlock.classList.add('hidden');
                existingBlock.classList.remove('grid');
                newBlock.classList.remove('hidden');
                btnExisting.className = 'flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer bg-white text-slate-700 border-slate-300 hover:bg-slate-50';
                btnNew.className = 'flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer bg-emerald-700 text-white border-emerald-700 shadow-sm';
            } else {
                newBlock.classList.add('hidden');
                existingBlock.classList.remove('hidden');
                existingBlock.classList.add('grid');
                btnExisting.className = 'flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer bg-[#7D5A50] text-white border-[#7D5A50] shadow-sm';
                btnNew.className = 'flex items-center justify-center gap-2 rounded-xl p-3 text-xs font-bold border transition cursor-pointer bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100';
            }
        }

        function handleVendorSelectChange(select) {
            if (select.value === '-1') {
                setVendorMode('new');
            }
        }

        function setAvailability(type) {
            var input = document.getElementById('availability_type_input');
            var dateBlock = document.getElementById('available-from-block');
            var hint = document.getElementById('available-immediate-hint');
            var btnImm = document.getElementById('btn-avail-immediate');
            var btnLater = document.getElementById('btn-avail-later');
            if (!input || !dateBlock || !hint) return;

            input.value = type;
            if (type === 'later') {
                dateBlock.classList.remove('hidden');
                hint.classList.add('hidden');
                hint.classList.remove('flex');
                btnImm.className = 'px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer border-slate-300 bg-white text-slate-700 hover:bg-slate-50';
                btnLater.className = 'px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer border-[#7D5A50] bg-[#7D5A50]/10 text-[#7D5A50] ring-2 ring-[#7D5A50]/20';
            } else {
                dateBlock.classList.add('hidden');
                hint.classList.remove('hidden');
                hint.classList.add('flex');
                btnImm.className = 'px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer border-emerald-600 bg-emerald-50 text-emerald-800 ring-2 ring-emerald-500/20';
                btnLater.className = 'px-3 py-2 rounded-lg border text-sm font-medium flex items-center justify-center gap-1.5 transition cursor-pointer border-slate-300 bg-white text-slate-700 hover:bg-slate-50';
            }
        }

        document.getElementById('listing-publish-form')?.addEventListener('submit', function () {
            var btn = document.getElementById('btn-submit-listing');
            var label = document.getElementById('submit-label');
            var spinner = document.getElementById('submit-spinner');
            if (btn) btn.disabled = true;
            if (label) label.classList.add('hidden');
            if (spinner) {
                spinner.classList.remove('hidden');
                spinner.classList.add('inline-flex');
            }
        });
    </script>
</x-app-layout>
