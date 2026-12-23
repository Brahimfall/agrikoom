@php
    // Catégories du menu : uniquement celles qui ont des produits en ligne, les plus fournies d'abord.
    $agkNavCategories = \Illuminate\Support\Facades\Cache::remember('agk_nav_categories_v1', 600, function () {
        return \App\Models\Category::query()
            ->where('is_active', true)
            ->withCount(['listings as active_count' => fn ($q) => $q->active()->where('type', 'offer')])
            ->get()
            ->filter(fn ($c) => $c->active_count > 0)
            ->sortByDesc('active_count')
            ->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'count' => (int) $c->active_count])
            ->values()
            ->all();
    });
    $agkNavLabels = [
        'Cereales' => 'Céréales', 'Legumes' => 'Légumes', 'Elevage' => 'Élevage',
        'Materiel agricole' => 'Matériel agricole', 'Legumineuses' => 'Légumineuses',
    ];
    $agkCurrentCat = (string) request('category', '');
    $agkIsProducts = request()->routeIs('products.*');
    $agkSections = [
        [
            'label' => 'Annonces',
            'href' => route('listings.index'),
            'active' => request()->routeIs('home') || request()->routeIs('listings.index'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>',
        ],
        [
            'label' => 'Produits',
            'href' => route('products.index'),
            'active' => $agkIsProducts && $agkCurrentCat === '',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.4 11.2a1 1 0 001 .8h9.2a1 1 0 001-.8L20 8H6.2"/><circle cx="9" cy="20" r="1.3"/><circle cx="17" cy="20" r="1.3"/>',
        ],
        [
            'label' => 'Emplois',
            'href' => route('jobs.index'),
            'active' => request()->routeIs('jobs.*'),
            'icon' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path stroke-linecap="round" d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2M3 13h18"/>',
        ],
        [
            'label' => 'Prix du marché',
            'href' => route('home') . '#mercuriale',
            'active' => false,
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 15l4-4 3 3 5-6"/>',
        ],
        [
            'label' => 'Blog & conseils',
            'href' => route('blog.index'),
            'active' => request()->routeIs('blog.*'),
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 4h11l3 3v13H5zM9 10h6M9 14h6M9 18h3"/>',
        ],
        [
            'label' => 'Application',
            'href' => route('app.page'),
            'active' => request()->routeIs('app.page'),
            'icon' => '<rect x="7" y="2.500" width="10" height="19" rx="2.500"/><path stroke-linecap="round" d="M11 18.500h2"/>',
        ],
    ];
@endphp

<div id="agk-nav">
<style>@verbatim#agk-nav .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}#agk-nav .pointer-events-none{pointer-events:none}#agk-nav .fixed{position:fixed}#agk-nav .absolute{position:absolute}#agk-nav .relative{position:relative}#agk-nav .inset-y-0{top:0;bottom:0}#agk-nav .left-0{left:0}#agk-nav .left-3\.5{left:.875rem}#agk-nav .right-0{right:0}#agk-nav .right-1\.5{right:.375rem}#agk-nav .top-0{top:0}#agk-nav .top-1\/2{top:50%}#agk-nav .top-10{top:2.5rem}#agk-nav .z-50{z-index:50}#agk-nav .mx-2{margin-left:.5rem;margin-right:.5rem}#agk-nav .mx-auto{margin-left:auto;margin-right:auto}#agk-nav .my-3{margin-top:.75rem;margin-bottom:.75rem}#agk-nav .ml-auto{margin-left:auto}#agk-nav .mr-1{margin-right:.25rem}#agk-nav .mt-1{margin-top:.25rem}#agk-nav .mt-3{margin-top:.75rem}#agk-nav .block{display:block}#agk-nav .flex{display:flex}#agk-nav .inline-flex{display:inline-flex}#agk-nav .grid{display:grid}#agk-nav .hidden{display:none}#agk-nav .h-10{height:2.5rem}#agk-nav .h-11{height:2.75rem}#agk-nav .h-12{height:3rem}#agk-nav .h-14{height:3.5rem}#agk-nav .h-3{height:.75rem}#agk-nav .h-3\.5{height:.875rem}#agk-nav .h-4{height:1rem}#agk-nav .h-5{height:1.25rem}#agk-nav .h-6{height:1.5rem}#agk-nav .h-7{height:1.75rem}#agk-nav .h-8{height:2rem}#agk-nav .h-9{height:2.25rem}#agk-nav .max-h-\[calc\(100vh-6\.5rem\)\]{max-height:calc(100vh - 6.5rem)}#agk-nav .min-h-\[44px\]{min-height:44px}#agk-nav .w-10{width:2.5rem}#agk-nav .w-3\.5{width:.875rem}#agk-nav .w-4{width:1rem}#agk-nav .w-5{width:1.25rem}#agk-nav .w-6{width:1.5rem}#agk-nav .w-7{width:1.75rem}#agk-nav .w-72{width:18rem}#agk-nav .w-auto{width:auto}#agk-nav .w-full{width:100%}#agk-nav .w-px{width:1px}#agk-nav .min-w-0{min-width:0}#agk-nav .min-w-max{min-width:-moz-max-content;min-width:max-content}#agk-nav .max-w-7xl{max-width:80rem}#agk-nav .max-w-\[110px\]{max-width:110px}#agk-nav .flex-1{flex:1 1 0%}#agk-nav .shrink-0{flex-shrink:0}#agk-nav .-translate-y-1\/2{--tw-translate-y:-50%}#agk-nav .-translate-y-1\/2,#agk-nav .rotate-180{transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-nav .rotate-180{--tw-rotate:180deg}#agk-nav .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-nav .items-center{align-items:center}#agk-nav .justify-center{justify-content:center}#agk-nav .justify-between{justify-content:space-between}#agk-nav .gap-1{gap:.25rem}#agk-nav .gap-1\.5{gap:.375rem}#agk-nav .gap-2{gap:.5rem}#agk-nav .gap-3{gap:.75rem}#agk-nav .gap-4{gap:1rem}#agk-nav .overflow-hidden{overflow:hidden}#agk-nav .overflow-x-auto{overflow-x:auto}#agk-nav .overflow-y-auto{overflow-y:auto}#agk-nav .truncate{overflow:hidden;text-overflow:ellipsis}#agk-nav .truncate,#agk-nav .whitespace-nowrap{white-space:nowrap}#agk-nav .rounded-2xl{border-radius:1rem}#agk-nav .rounded-full{border-radius:9999px}#agk-nav .rounded-lg{border-radius:.5rem}#agk-nav .rounded-xl{border-radius:.75rem}#agk-nav .border{border-width:1px}#agk-nav .border-b{border-bottom-width:1px}#agk-nav .border-t{border-top-width:1px}#agk-nav .border-\[\#7D5A50\]{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-nav .border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-nav .border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-nav .border-\[\#EFE8E2\]{--tw-border-opacity:1;border-color:rgb(239 232 226/var(--tw-border-opacity,1))}#agk-nav .border-slate-100{--tw-border-opacity:1;border-color:rgb(241 245 249/var(--tw-border-opacity,1))}#agk-nav .bg-\[\#4A342E\]{--tw-bg-opacity:1;background-color:rgb(74 52 46/var(--tw-bg-opacity,1))}#agk-nav .bg-\[\#7D5A50\]{--tw-bg-opacity:1;background-color:rgb(125 90 80/var(--tw-bg-opacity,1))}#agk-nav .bg-\[\#E1D7CF\]{--tw-bg-opacity:1;background-color:rgb(225 215 207/var(--tw-bg-opacity,1))}#agk-nav .bg-\[\#EEF7F1\]{--tw-bg-opacity:1;background-color:rgb(238 247 241/var(--tw-bg-opacity,1))}#agk-nav .bg-\[\#F4EFEA\]{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-nav .bg-\[\#FAF8F5\]{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-nav .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-nav .bg-white\/20{background-color:hsla(0,0%,100%,.2)}#agk-nav .bg-white\/95{background-color:hsla(0,0%,100%,.95)}#agk-nav .bg-gradient-to-l{background-image:linear-gradient(to left,var(--tw-gradient-stops))}#agk-nav .from-white{--tw-gradient-from:#fff var(--tw-gradient-from-position);--tw-gradient-to:hsla(0,0%,100%,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#agk-nav .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}#agk-nav .object-contain{-o-object-fit:contain;object-fit:contain}#agk-nav .p-2{padding:.5rem}#agk-nav .p-4{padding:1rem}#agk-nav .px-2{padding-left:.5rem;padding-right:.5rem}#agk-nav .px-2\.5{padding-left:.625rem;padding-right:.625rem}#agk-nav .px-3{padding-left:.75rem;padding-right:.75rem}#agk-nav .px-3\.5{padding-left:.875rem;padding-right:.875rem}#agk-nav .px-4{padding-left:1rem;padding-right:1rem}#agk-nav .py-2{padding-top:.5rem;padding-bottom:.5rem}#agk-nav .py-3{padding-top:.75rem;padding-bottom:.75rem}#agk-nav .pb-1{padding-bottom:.25rem}#agk-nav .pb-2{padding-bottom:.5rem}#agk-nav .pl-1\.5{padding-left:.375rem}#agk-nav .pl-10{padding-left:2.5rem}#agk-nav .pr-2\.5{padding-right:.625rem}#agk-nav .pr-24{padding-right:6rem}#agk-nav .pr-28{padding-right:7rem}#agk-nav .text-left{text-align:left}#agk-nav .text-\[11px\]{font-size:11px}#agk-nav .text-\[13px\]{font-size:13px}#agk-nav .text-\[15px\]{font-size:15px}#agk-nav .text-base{font-size:1rem;line-height:1.5rem}#agk-nav .text-sm{font-size:.875rem;line-height:1.25rem}#agk-nav .text-xs{font-size:.75rem;line-height:1rem}#agk-nav .font-bold{font-weight:700}#agk-nav .font-extrabold{font-weight:800}#agk-nav .font-medium{font-weight:500}#agk-nav .font-semibold{font-weight:600}#agk-nav .uppercase{text-transform:uppercase}#agk-nav .leading-tight{line-height:1.25}#agk-nav .tracking-tight{letter-spacing:-.025em}#agk-nav .tracking-wider{letter-spacing:.05em}#agk-nav .text-\[\#1E7A45\]{--tw-text-opacity:1;color:rgb(30 122 69/var(--tw-text-opacity,1))}#agk-nav .text-\[\#2B211D\]{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-nav .text-\[\#4A342E\]{--tw-text-opacity:1;color:rgb(74 52 46/var(--tw-text-opacity,1))}#agk-nav .text-\[\#7D5A50\]{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-nav .text-\[\#7FD3A0\]{--tw-text-opacity:1;color:rgb(127 211 160/var(--tw-text-opacity,1))}#agk-nav .text-\[\#9A857A\]{--tw-text-opacity:1;color:rgb(154 133 122/var(--tw-text-opacity,1))}#agk-nav .text-\[\#D9C2B6\]{--tw-text-opacity:1;color:rgb(217 194 182/var(--tw-text-opacity,1))}#agk-nav .text-red-600{--tw-text-opacity:1;color:rgb(220 38 38/var(--tw-text-opacity,1))}#agk-nav .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139/var(--tw-text-opacity,1))}#agk-nav .text-slate-800{--tw-text-opacity:1;color:rgb(30 41 59/var(--tw-text-opacity,1))}#agk-nav .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-nav .text-white\/50{color:hsla(0,0%,100%,.5)}#agk-nav .text-white\/80{color:hsla(0,0%,100%,.8)}#agk-nav .placeholder-\[\#9A857A\]::-moz-placeholder{--tw-placeholder-opacity:1;color:rgb(154 133 122/var(--tw-placeholder-opacity,1))}#agk-nav .placeholder-\[\#9A857A\]::placeholder{--tw-placeholder-opacity:1;color:rgb(154 133 122/var(--tw-placeholder-opacity,1))}#agk-nav .shadow-lg{--tw-shadow:0 10px 15px -3px rgba(0,0,0,.1),0 4px 6px -4px rgba(0,0,0,.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color),0 4px 6px -4px var(--tw-shadow-color)}#agk-nav .shadow-lg,#agk-nav .shadow-sm{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-nav .shadow-sm{--tw-shadow:0 1px 2px 0 rgba(0,0,0,.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color)}#agk-nav .shadow-xl{--tw-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1);--tw-shadow-colored:0 20px 25px -5px var(--tw-shadow-color),0 8px 10px -6px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-nav .filter{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#agk-nav .backdrop-blur{--tw-backdrop-blur:blur(8px);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}#agk-nav .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-nav .transition-all{transition-property:all;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-nav .transition-shadow{transition-property:box-shadow;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-nav .duration-200{transition-duration:.2s}#agk-nav .hover\:border-\[\#7D5A50\]:hover{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-nav .hover\:bg-\[\#6b4d44\]:hover{--tw-bg-opacity:1;background-color:rgb(107 77 68/var(--tw-bg-opacity,1))}#agk-nav .hover\:bg-\[\#F4EFEA\]:hover{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-nav .hover\:bg-\[\#FAF8F5\]:hover{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-nav .hover\:bg-red-50:hover{--tw-bg-opacity:1;background-color:rgb(254 242 242/var(--tw-bg-opacity,1))}#agk-nav .hover\:text-\[\#7D5A50\]:hover{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-nav .hover\:text-\[\#D9C2B6\]:hover{--tw-text-opacity:1;color:rgb(217 194 182/var(--tw-text-opacity,1))}#agk-nav .hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-nav .focus\:border-\[\#7D5A50\]:focus{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-nav .focus\:bg-white:focus{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-nav .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}#agk-nav .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-nav .focus\:ring-\[\#7D5A50\]\/20:focus{--tw-ring-color:rgba(125,90,80,.2)}@media (min-width:640px){#agk-nav .sm\:block{display:block}#agk-nav .sm\:hidden{display:none}#agk-nav .sm\:h-16{height:4rem}#agk-nav .sm\:h-9{height:2.25rem}#agk-nav .sm\:gap-2{gap:.5rem}#agk-nav .sm\:px-4{padding-left:1rem;padding-right:1rem}#agk-nav .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-nav .sm\:text-lg{font-size:1.125rem;line-height:1.75rem}}@media (min-width:768px){#agk-nav .md\:inline{display:inline}#agk-nav .md\:max-w-xl{max-width:36rem}}@media (min-width:1024px){#agk-nav .lg\:not-sr-only{position:static;width:auto;height:auto;padding:0;margin:0;overflow:visible;clip:auto;white-space:normal}#agk-nav .lg\:block{display:block}#agk-nav .lg\:inline{display:inline}#agk-nav .lg\:hidden{display:none}#agk-nav .lg\:gap-6{gap:1.5rem}#agk-nav .lg\:overflow-visible{overflow:visible}#agk-nav .lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (min-width:1280px){#agk-nav .xl\:inline-flex{display:inline-flex}}@endverbatim</style>
<nav id="agk-nav-bar" class="fixed left-0 right-0 top-0 z-50 w-full border-b border-[#E8E0D9] bg-white/95 backdrop-blur transition-shadow duration-200">
    {{-- Barre d'information (ordinateur et tablette) : se replie quand on fait défiler la page --}}
    <div id="agk-nav-util" class="hidden overflow-hidden bg-[#4A342E] text-white/80 transition-all duration-200 sm:block" style="max-height:32px">
        <div class="mx-auto flex h-8 max-w-7xl items-center justify-between gap-4 px-4 text-xs sm:px-6 lg:px-8">
            <p class="flex min-w-0 items-center gap-1.5 truncate">
                <svg class="h-3.5 w-3.5 shrink-0 text-[#D9C2B6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11a7 7 0 1114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <span class="truncate">Marketplace agricole du Sénégal et de la sous-région <span class="hidden text-white/50 md:inline">· Prix en FCFA</span></span>
            </p>
            <div class="flex shrink-0 items-center gap-4">
                <a href="https://wa.me/221774882987" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-medium text-white hover:text-[#D9C2B6]">
                    <svg class="h-3.5 w-3.5 text-[#7FD3A0]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span><span class="hidden lg:inline">Assistance WhatsApp : </span>+221 77 488 29 87</span>
                </a>
                <span class="h-3 w-px bg-white/20" aria-hidden="true"></span>
                @auth
                    <a href="{{ route('listings.mine') }}" class="hover:text-white">Mes annonces</a>
                    @if (Auth::user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white hover:text-[#D9C2B6]">Administration</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:text-white">Connexion</a>
                    <a href="{{ route('register') }}" class="font-semibold text-white hover:text-[#D9C2B6]">Inscription</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Barre principale : logo, recherche, actions --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center gap-3 sm:h-16 lg:gap-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2" aria-label="Agrikoom, accueil">
                <img src="{{ asset('assets/brand/agrikoom-logo-cropped.png') }}" alt="" class="h-8 w-auto object-contain sm:h-9">
                <span class="text-base font-extrabold tracking-tight text-[#7D5A50] sm:text-lg">Agrikoom</span>
            </a>

            <form method="GET" action="{{ route('listings.index') }}#categories" role="search" class="relative hidden min-w-0 flex-1 sm:block md:max-w-xl">
                <label for="agk-nav-search" class="sr-only">Rechercher sur Agrikoom</label>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A857A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                <input id="agk-nav-search" type="search" name="search" value="{{ request('search') }}" placeholder="Tracteur, motopompe, semences, oignons…"
                    class="h-11 w-full rounded-xl border border-[#E1D7CF] bg-[#FAF8F5] pl-10 pr-28 text-sm text-[#2B211D] placeholder-[#9A857A] transition focus:border-[#7D5A50] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#7D5A50]/20">
                <button type="submit" class="absolute right-1.5 top-1/2 h-8 -translate-y-1/2 rounded-lg bg-[#7D5A50] px-4 text-xs font-semibold text-white transition hover:bg-[#6b4d44]">
                    Rechercher
                </button>
            </form>

            <div class="ml-auto flex shrink-0 items-center gap-1.5 sm:gap-2">
                {{-- Recherche (mobile) : ouvre le menu sur le champ de recherche --}}
                <button type="button" onclick="toggleAgrikoomMobileMenu(true)" aria-label="Rechercher"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-[#4A342E] hover:bg-[#F4EFEA] sm:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                </button>

                <a href="{{ route('listings.create') }}" class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-[#7D5A50] px-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#6b4d44] sm:px-4">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                    <span class="lg:hidden">Publier</span>
                    <span class="hidden lg:inline">Publier une annonce</span>
                </a>

                <div class="hidden sm:block">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#E1D7CF] bg-white pl-1.5 pr-2.5 text-sm font-semibold text-[#2B211D] transition hover:bg-[#FAF8F5]">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#F4EFEA] text-xs font-bold text-[#7D5A50]">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                    <span class="hidden max-w-[110px] truncate lg:inline">{{ Auth::user()->name }}</span>
                                    <svg class="h-3.5 w-3.5 text-[#9A857A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-slate-100 px-4 py-2 text-xs text-slate-500">
                                    Connecté : <strong class="text-slate-800">{{ Auth::user()->name }}</strong>
                                </div>
                                <x-dropdown-link :href="route('listings.mine')">{{ Auth::user()->is_admin ? 'Gestion des annonces' : 'Mes annonces' }}</x-dropdown-link>
                                <x-dropdown-link :href="route('profile.edit')">Paramètres</x-dropdown-link>
                                @if (Auth::user()->is_admin)
                                    <div class="border-t border-slate-100"></div>
                                    <x-dropdown-link :href="route('admin.dashboard')" class="font-bold text-[#7D5A50]">Administration</x-dropdown-link>
                                    <x-dropdown-link :href="Route::has('admin.categories.index') ? route('admin.categories.index') : url('/admin/categories')">Catégories de produits</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.mercuriale.index')">Prix du marché</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.articles.index')">Articles de blog</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.jobs.index')">Offres d'emploi</x-dropdown-link>
                                @endif
                                <div class="border-t border-slate-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                        Déconnexion
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-[#E1D7CF] bg-white px-3 text-sm font-semibold text-[#2B211D] transition hover:bg-[#FAF8F5]">
                            <svg class="h-4 w-4 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0116 0"/></svg>
                            <span class="sr-only lg:not-sr-only">Mon compte</span>
                        </a>
                    @endauth
                </div>

                <button type="button" id="mobile-menu-toggle" onclick="toggleAgrikoomMobileMenu()" aria-label="Menu" aria-expanded="false" aria-controls="mobile-drawer-menu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-[#4A342E] hover:bg-[#F4EFEA] sm:hidden">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path id="mobile-menu-icon-open" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path id="mobile-menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Barre de navigation : rubriques du site, puis catégories de produits --}}
    <div class="relative border-t border-[#EFE8E2] bg-white">
        <div class="agk-nav-scroll overflow-x-auto lg:overflow-visible" style="scrollbar-width:none">
            <div class="mx-auto flex h-11 min-w-max max-w-7xl items-center gap-1 whitespace-nowrap px-4 sm:px-6 lg:px-8">
                @foreach ($agkSections as $s)
                    <a href="{{ $s['href'] }}" @if ($s['active']) aria-current="page" @endif
                       class="inline-flex h-8 items-center gap-1.5 rounded-lg px-2.5 text-[13px] font-semibold transition {{ $s['active'] ? 'bg-[#7D5A50] text-white' : 'text-[#4A342E] hover:bg-[#F4EFEA] hover:text-[#7D5A50]' }}">
                        <svg class="h-4 w-4 {{ $s['active'] ? 'text-white' : 'text-[#9A857A]' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">{!! $s['icon'] !!}</svg>
                        {{ $s['label'] }}
                    </a>
                @endforeach

                @if (count($agkNavCategories))
                    <span class="mx-2 h-5 w-px bg-[#E1D7CF]" aria-hidden="true"></span>
                    <span class="mr-1 text-[11px] font-bold uppercase tracking-wider text-[#9A857A] lg:hidden">Catégories</span>
                    @foreach ($agkNavCategories as $i => $c)
                        @php $catActive = $agkIsProducts && $agkCurrentCat === $c['slug']; @endphp
                        <a href="{{ route('products.index', ['category' => $c['slug']]) }}" @if ($catActive) aria-current="page" @endif
                           class="{{ $i >= 3 ? 'lg:hidden' : 'lg:hidden xl:inline-flex' }} inline-flex h-8 items-center gap-1.5 rounded-full border px-3 text-[13px] font-medium transition {{ $catActive ? 'border-[#7D5A50] bg-[#F4EFEA] text-[#7D5A50]' : 'border-[#E8E0D9] text-[#4A342E] hover:border-[#7D5A50] hover:text-[#7D5A50]' }}">
                            {{ $agkNavLabels[$c['name']] ?? $c['name'] }}
                            <span class="text-[11px] font-semibold text-[#9A857A]">{{ $c['count'] }}</span>
                        </a>
                    @endforeach

                    {{-- Ordinateur : toutes les catégories dans un menu déroulant --}}
                    <div class="relative hidden lg:block" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                class="inline-flex h-8 items-center gap-1.5 rounded-full border border-[#E8E0D9] px-3 text-[13px] font-semibold text-[#4A342E] transition hover:border-[#7D5A50] hover:text-[#7D5A50]">
                            Toutes les catégories
                            <svg class="h-3.5 w-3.5 transition" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition.opacity class="absolute right-0 top-10 z-50 w-72 rounded-2xl border border-[#E8E0D9] bg-white p-2 shadow-xl">
                            @foreach ($agkNavCategories as $c)
                                @php $catActive = $agkIsProducts && $agkCurrentCat === $c['slug']; @endphp
                                <a href="{{ route('products.index', ['category' => $c['slug']]) }}" class="flex h-10 items-center justify-between rounded-xl px-3 text-sm {{ $catActive ? 'bg-[#F4EFEA] font-semibold text-[#7D5A50]' : 'text-[#2B211D] hover:bg-[#FAF8F5]' }}">
                                    {{ $agkNavLabels[$c['name']] ?? $c['name'] }}
                                    <span class="text-xs font-semibold text-[#9A857A]">{{ $c['count'] }} {{ $c['count'] > 1 ? 'offres' : 'offre' }}</span>
                                </a>
                            @endforeach
                            <a href="{{ route('products.index') }}" class="mt-1 flex h-10 items-center justify-center rounded-xl bg-[#7D5A50] text-sm font-semibold text-white hover:bg-[#6b4d44]">Voir tous les produits</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <span class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-white to-transparent lg:hidden" aria-hidden="true"></span>
    </div>

    {{-- Menu mobile --}}
    <div id="mobile-drawer-menu" class="hidden max-h-[calc(100vh-6.5rem)] overflow-y-auto border-t border-[#E8E0D9] bg-white shadow-lg sm:hidden">
        <div class="border-b border-[#EFE8E2] bg-[#FAF8F5] p-4">
            <form method="GET" action="{{ route('products.index') }}" role="search" class="relative">
                <label for="agk-nav-search-mobile" class="sr-only">Rechercher un produit</label>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9A857A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                <input id="agk-nav-search-mobile" type="search" name="search" value="{{ request('search') }}" placeholder="Tracteur, bétail, récolte…"
                    class="h-12 w-full rounded-xl border border-[#E1D7CF] bg-white pl-10 pr-24 text-base text-[#2B211D] placeholder-[#9A857A] focus:border-[#7D5A50] focus:outline-none focus:ring-2 focus:ring-[#7D5A50]/20">
                <button type="submit" class="absolute right-1.5 top-1/2 h-9 -translate-y-1/2 rounded-lg bg-[#7D5A50] px-3.5 text-sm font-semibold text-white">Chercher</button>
            </form>
        </div>

        <div class="px-4 py-3">
            <p class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-[#9A857A]">Navigation</p>
            @foreach ($agkSections as $s)
                <a href="{{ $s['href'] }}" class="flex h-11 items-center gap-3 rounded-xl px-2 text-[15px] font-semibold {{ $s['active'] ? 'bg-[#F4EFEA] text-[#7D5A50]' : 'text-[#2B211D] hover:bg-[#FAF8F5]' }}">
                    <svg class="h-5 w-5 text-[#9A857A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">{!! $s['icon'] !!}</svg>
                    {{ $s['label'] }}
                </a>
            @endforeach

            @if (count($agkNavCategories))
                <p class="mt-3 px-2 pb-2 text-[11px] font-bold uppercase tracking-wider text-[#9A857A]">Catégories</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($agkNavCategories as $c)
                        <a href="{{ route('products.index', ['category' => $c['slug']]) }}" class="flex min-h-[44px] items-center justify-between gap-2 rounded-xl border border-[#E8E0D9] px-3 py-2 text-sm font-medium text-[#2B211D] hover:border-[#7D5A50]">
                            <span class="leading-tight">{{ $agkNavLabels[$c['name']] ?? $c['name'] }}</span>
                            <span class="text-xs font-semibold text-[#9A857A]">{{ $c['count'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="my-3 border-t border-[#EFE8E2]"></div>
            @auth
                <p class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-[#9A857A]">Compte : {{ Auth::user()->name }}</p>
                <a href="{{ route('listings.mine') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] font-semibold text-[#7D5A50] hover:bg-[#FAF8F5]">{{ Auth::user()->is_admin ? 'Gestion des annonces' : 'Mes annonces' }}</a>
                <a href="{{ route('profile.edit') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] text-[#2B211D] hover:bg-[#FAF8F5]">Profil</a>
                @if (Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] font-semibold text-[#7D5A50] hover:bg-[#FAF8F5]">Administration</a>
                    <a href="{{ Route::has('admin.categories.index') ? route('admin.categories.index') : url('/admin/categories') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] text-[#2B211D] hover:bg-[#FAF8F5]">Catégories de produits</a>
                    <a href="{{ route('admin.mercuriale.index') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] text-[#2B211D] hover:bg-[#FAF8F5]">Prix du marché</a>
                    <a href="{{ route('admin.articles.index') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] text-[#2B211D] hover:bg-[#FAF8F5]">Gestion Blog</a>
                    <a href="{{ route('admin.jobs.index') }}" class="flex h-11 items-center rounded-xl px-2 text-[15px] text-[#2B211D] hover:bg-[#FAF8F5]">Offres d'emploi</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-11 w-full items-center rounded-xl px-2 text-left text-[15px] text-red-600 hover:bg-red-50">Déconnexion</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" class="flex h-11 items-center justify-center rounded-xl border border-[#E1D7CF] text-sm font-semibold text-[#2B211D]">Connexion</a>
                    <a href="{{ route('register') }}" class="flex h-11 items-center justify-center rounded-xl bg-[#7D5A50] text-sm font-semibold text-white">S'inscrire</a>
                </div>
            @endauth

            <a href="https://wa.me/221774882987" target="_blank" rel="noopener" class="mt-3 flex h-11 items-center justify-center gap-2 rounded-xl bg-[#EEF7F1] text-sm font-semibold text-[#1E7A45]">
                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                Assistance : +221 77 488 29 87
            </a>
        </div>
    </div>
</nav>
</div>

<script>
    function toggleAgrikoomMobileMenu(focusSearch) {
        var drawer = document.getElementById('mobile-drawer-menu');
        var btn = document.getElementById('mobile-menu-toggle');
        var iconOpen = document.getElementById('mobile-menu-icon-open');
        var iconClose = document.getElementById('mobile-menu-icon-close');
        if (!drawer) return;

        var isHidden = drawer.classList.contains('hidden');
        if (focusSearch === true && !isHidden) {
            var f = document.getElementById('agk-nav-search-mobile');
            if (f) f.focus();
            return;
        }
        drawer.classList.toggle('hidden', !isHidden);
        drawer.classList.toggle('block', isHidden);
        if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
        if (iconOpen) {
            iconOpen.classList.toggle('hidden', isHidden);
            iconOpen.classList.toggle('inline-flex', !isHidden);
        }
        if (iconClose) {
            iconClose.classList.toggle('hidden', !isHidden);
            iconClose.classList.toggle('inline-flex', isHidden);
        }
        if (isHidden && focusSearch === true) {
            var input = document.getElementById('agk-nav-search-mobile');
            if (input) setTimeout(function () { input.focus(); }, 50);
        }
    }

    (function () {
        var bar = document.getElementById('agk-nav-bar');
        var util = document.getElementById('agk-nav-util');
        if (!bar) return;
        var compact = null;
        function onScroll() {
            var c = window.scrollY > 40;
            if (c === compact) return;
            compact = c;
            if (util) util.style.maxHeight = c ? '0px' : '32px';
            bar.style.boxShadow = c ? '0 4px 16px rgba(43,33,29,.08)' : 'none';
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    })();
</script>
