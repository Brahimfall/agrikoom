<x-app-layout
    :title="$seo['title']"
    :description="$seo['description']"
    :canonical="$seo['canonical']"
    :robots="$seo['robots']"
>
    {{-- ══════════════════════════════════════════════════════════════
         MARKETPLACE — catalogue des produits (refonte UX/UI)
         - Grille par défaut (2 / 3 / 4 colonnes), vue liste en option (mémorisée)
         - Une seule recherche, catégories en pastilles, filtres appliqués aussitôt
         - Mobile : filtres en panneau du bas, chargement progressif
         Aucune donnée ni requête modifiée : mêmes paramètres GET qu'avant.
    ══════════════════════════════════════════════════════════════ --}}

    @php
        // Libellés accentués pour l'affichage (les noms en base ne changent pas)
        $catLabels = [
            'Cereales'          => 'Céréales',
            'Legumes'           => 'Légumes',
            'Elevage'           => 'Élevage',
            'Materiel agricole' => 'Matériel agricole',
            'Legumineuses'      => 'Légumineuses',
        ];
        $catLabel = fn (?string $name) => $name ? ($catLabels[$name] ?? $name) : '';

        // Catégories non vides, des plus fournies aux moins fournies
        $visibleCategories = $categories->filter(fn ($c) => $c->active_count > 0)->sortByDesc('active_count')->values();

        $filterKeys = ['search', 'category', 'location', 'price_min', 'price_max'];
        $activeFilterCount = collect($filterKeys)->filter(fn ($k) => request()->filled($k))->count();
        $hasFilters = $activeFilterCount > 0;

        $isSelected = fn ($cat) => request('category') == $cat->slug || request('category') == (string) $cat->id
            || (!empty($selectedCategory) && $selectedCategory->id === $cat->id);

        $categoryUrl = fn ($slug) => route('products.index', array_filter(
            array_merge(request()->except(['category', 'page']), ['category' => $slug]),
            fn ($v) => $v !== null && $v !== ''
        ));

        $fcfa = fn ($n) => number_format((float) $n, 0, ',', ' ');
    @endphp

    <div id="agk-produits">
    {{-- Styles de la page, générés par Tailwind et limités à #agk-produits (aucune recompilation nécessaire) --}}
    <style>@verbatim#agk-produits .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}#agk-produits .pointer-events-none{pointer-events:none}#agk-produits .fixed{position:fixed}#agk-produits .absolute{position:absolute}#agk-produits .relative{position:relative}#agk-produits .inset-0{inset:0}#agk-produits .bottom-2{bottom:.5rem}#agk-produits .right-2{right:.5rem}#agk-produits .z-10{z-index:10}#agk-produits .z-50{z-index:50}#agk-produits .m-5{margin:1.25rem}#agk-produits .-mx-4{margin-left:-1rem;margin-right:-1rem}#agk-produits .mx-auto{margin-left:auto;margin-right:auto}#agk-produits .mb-2{margin-bottom:.5rem}#agk-produits .mb-2\.5{margin-bottom:.625rem}#agk-produits .ml-1{margin-left:.25rem}#agk-produits .ml-auto{margin-left:auto}#agk-produits .mr-1{margin-right:.25rem}#agk-produits .mt-1{margin-top:.25rem}#agk-produits .mt-1\.5{margin-top:.375rem}#agk-produits .mt-10{margin-top:2.5rem}#agk-produits .mt-2{margin-top:.5rem}#agk-produits .mt-3{margin-top:.75rem}#agk-produits .mt-4{margin-top:1rem}#agk-produits .mt-5{margin-top:1.25rem}#agk-produits .mt-6{margin-top:1.5rem}#agk-produits .mt-8{margin-top:2rem}#agk-produits .mt-auto{margin-top:auto}#agk-produits .line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}#agk-produits .block{display:block}#agk-produits .flex{display:flex}#agk-produits .inline-flex{display:inline-flex}#agk-produits .grid{display:grid}#agk-produits .hidden{display:none}#agk-produits .aspect-\[4\/3\]{aspect-ratio:4/3}#agk-produits .h-1{height:.25rem}#agk-produits .h-10{height:2.5rem}#agk-produits .h-11{height:2.75rem}#agk-produits .h-12{height:3rem}#agk-produits .h-14{height:3.5rem}#agk-produits .h-3{height:.75rem}#agk-produits .h-3\.5{height:.875rem}#agk-produits .h-4{height:1rem}#agk-produits .h-5{height:1.25rem}#agk-produits .h-6{height:1.5rem}#agk-produits .h-7{height:1.75rem}#agk-produits .h-8{height:2rem}#agk-produits .h-9{height:2.25rem}#agk-produits .h-\[18px\]{height:18px}#agk-produits .h-\[3px\]{height:3px}#agk-produits .h-full{height:100%}#agk-produits .h-px{height:1px}#agk-produits .max-h-\[88vh\]{max-height:88vh}#agk-produits .min-h-\[2\.7em\]{min-height:2.7em}#agk-produits .w-1\/2{width:50%}#agk-produits .w-10{width:2.5rem}#agk-produits .w-11{width:2.75rem}#agk-produits .w-11\/12{width:91.666667%}#agk-produits .w-14{width:3.5rem}#agk-produits .w-2\/3{width:66.666667%}#agk-produits .w-3\.5{width:.875rem}#agk-produits .w-4{width:1rem}#agk-produits .w-44{width:11rem}#agk-produits .w-5{width:1.25rem}#agk-produits .w-6{width:1.5rem}#agk-produits .w-7{width:1.75rem}#agk-produits .w-8{width:2rem}#agk-produits .w-9{width:2.25rem}#agk-produits .w-\[18px\]{width:18px}#agk-produits .w-full{width:100%}#agk-produits .min-w-0{min-width:0}#agk-produits .min-w-\[1\.25rem\]{min-width:1.25rem}#agk-produits .max-w-2xl{max-width:42rem}#agk-produits .max-w-7xl{max-width:80rem}#agk-produits .max-w-md{max-width:28rem}#agk-produits .flex-1{flex:1 1 0%}#agk-produits .shrink-0{flex-shrink:0}@keyframes pulse{50%{opacity:.5}}#agk-produits .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}#agk-produits .cursor-pointer{cursor:pointer}#agk-produits .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-produits .flex-col{flex-direction:column}#agk-produits .flex-wrap{flex-wrap:wrap}#agk-produits .items-center{align-items:center}#agk-produits .items-baseline{align-items:baseline}#agk-produits .justify-end{justify-content:flex-end}#agk-produits .justify-center{justify-content:center}#agk-produits .gap-0\.5{gap:.125rem}#agk-produits .gap-1{gap:.25rem}#agk-produits .gap-1\.5{gap:.375rem}#agk-produits .gap-2{gap:.5rem}#agk-produits .gap-2\.5{gap:.625rem}#agk-produits .gap-3{gap:.75rem}#agk-produits .gap-5{gap:1.25rem}#agk-produits .gap-6{gap:1.5rem}#agk-produits .gap-x-1{-moz-column-gap:.25rem;column-gap:.25rem}#agk-produits .gap-x-3{-moz-column-gap:.75rem;column-gap:.75rem}#agk-produits .gap-y-1{row-gap:.25rem}#agk-produits :is(.space-y-1>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.25rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.25rem*var(--tw-space-y-reverse))}#agk-produits :is(.space-y-2>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.5rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.5rem*var(--tw-space-y-reverse))}#agk-produits :is(.space-y-5>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(1.25rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(1.25rem*var(--tw-space-y-reverse))}#agk-produits .self-start{align-self:flex-start}#agk-produits .overflow-hidden{overflow:hidden}#agk-produits .overflow-x-auto{overflow-x:auto}#agk-produits .overflow-y-auto{overflow-y:auto}#agk-produits .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#agk-produits .rounded{border-radius:.25rem}#agk-produits .rounded-2xl{border-radius:1rem}#agk-produits .rounded-full{border-radius:9999px}#agk-produits .rounded-lg{border-radius:.5rem}#agk-produits .rounded-md{border-radius:.375rem}#agk-produits .rounded-xl{border-radius:.75rem}#agk-produits .rounded-t-2xl{border-top-left-radius:1rem;border-top-right-radius:1rem}#agk-produits .border{border-width:1px}#agk-produits .border-0{border-width:0}#agk-produits .border-b{border-bottom-width:1px}#agk-produits .border-t{border-top-width:1px}#agk-produits .border-dashed{border-style:dashed}#agk-produits .border-\[\#5a3f38\]{--tw-border-opacity:1;border-color:rgb(90 63 56/var(--tw-border-opacity,1))}#agk-produits .border-\[\#C9B8AC\]{--tw-border-opacity:1;border-color:rgb(201 184 172/var(--tw-border-opacity,1))}#agk-produits .border-\[\#CFE6D7\]{--tw-border-opacity:1;border-color:rgb(207 230 215/var(--tw-border-opacity,1))}#agk-produits .border-\[\#D7C7BC\]{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-produits .border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-produits .border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-produits .border-\[\#EFE8E2\]{--tw-border-opacity:1;border-color:rgb(239 232 226/var(--tw-border-opacity,1))}#agk-produits .bg-\[\#2B211D\]{--tw-bg-opacity:1;background-color:rgb(43 33 29/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#2B211D\]\/80{background-color:rgba(43,33,29,.8)}#agk-produits .bg-\[\#7D5A50\]{--tw-bg-opacity:1;background-color:rgb(125 90 80/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#E8DFD8\]{--tw-bg-opacity:1;background-color:rgb(232 223 216/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#E8E0D9\]{--tw-bg-opacity:1;background-color:rgb(232 224 217/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#EEF7F1\]{--tw-bg-opacity:1;background-color:rgb(238 247 241/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#EFE8E2\]{--tw-bg-opacity:1;background-color:rgb(239 232 226/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#F1ECE7\]{--tw-bg-opacity:1;background-color:rgb(241 236 231/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#F4ECE6\]{--tw-bg-opacity:1;background-color:rgb(244 236 230/var(--tw-bg-opacity,1))}#agk-produits .bg-\[\#FAF8F5\]{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-produits .bg-black\/50{background-color:rgba(0,0,0,.5)}#agk-produits .bg-transparent{background-color:transparent}#agk-produits .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-produits .object-cover{-o-object-fit:cover;object-fit:cover}#agk-produits .p-0{padding:0}#agk-produits .p-2{padding:.5rem}#agk-produits .p-2\.5{padding:.625rem}#agk-produits .p-5{padding:1.25rem}#agk-produits .px-1{padding-left:.25rem;padding-right:.25rem}#agk-produits .px-1\.5{padding-left:.375rem;padding-right:.375rem}#agk-produits .px-2{padding-left:.5rem;padding-right:.5rem}#agk-produits .px-3{padding-left:.75rem;padding-right:.75rem}#agk-produits .px-4{padding-left:1rem;padding-right:1rem}#agk-produits .px-5{padding-left:1.25rem;padding-right:1.25rem}#agk-produits .px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-produits .py-0{padding-top:0;padding-bottom:0}#agk-produits .py-0\.5{padding-top:.125rem;padding-bottom:.125rem}#agk-produits .py-1{padding-top:.25rem;padding-bottom:.25rem}#agk-produits .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}#agk-produits .py-12{padding-top:3rem;padding-bottom:3rem}#agk-produits .py-2{padding-top:.5rem;padding-bottom:.5rem}#agk-produits .py-3{padding-top:.75rem;padding-bottom:.75rem}#agk-produits .py-5{padding-top:1.25rem;padding-bottom:1.25rem}#agk-produits .py-8{padding-top:2rem;padding-bottom:2rem}#agk-produits .pb-12{padding-bottom:3rem}#agk-produits .pb-3{padding-bottom:.75rem}#agk-produits .pb-6{padding-bottom:1.5rem}#agk-produits .pl-3{padding-left:.75rem}#agk-produits .pl-3\.5{padding-left:.875rem}#agk-produits .pr-1{padding-right:.25rem}#agk-produits .pr-8{padding-right:2rem}#agk-produits .pt-2{padding-top:.5rem}#agk-produits .pt-3{padding-top:.75rem}#agk-produits .pt-5{padding-top:1.25rem}#agk-produits .text-center{text-align:center}#agk-produits .text-2xl{font-size:1.5rem;line-height:2rem}#agk-produits .text-\[11px\]{font-size:11px}#agk-produits .text-\[13px\]{font-size:13px}#agk-produits .text-\[15px\]{font-size:15px}#agk-produits .text-base{font-size:1rem;line-height:1.5rem}#agk-produits .text-lg{font-size:1.125rem;line-height:1.75rem}#agk-produits .text-sm{font-size:.875rem;line-height:1.25rem}#agk-produits .text-xs{font-size:.75rem;line-height:1rem}#agk-produits .font-bold{font-weight:700}#agk-produits .font-extrabold{font-weight:800}#agk-produits .font-medium{font-weight:500}#agk-produits .font-semibold{font-weight:600}#agk-produits .uppercase{text-transform:uppercase}#agk-produits .leading-relaxed{line-height:1.625}#agk-produits .leading-snug{line-height:1.375}#agk-produits .leading-tight{line-height:1.25}#agk-produits .tracking-tight{letter-spacing:-.025em}#agk-produits .tracking-wide{letter-spacing:.025em}#agk-produits .tracking-wider{letter-spacing:.05em}#agk-produits .text-\[\#1E7A45\]{--tw-text-opacity:1;color:rgb(30 122 69/var(--tw-text-opacity,1))}#agk-produits .text-\[\#2B211D\]{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-produits .text-\[\#3F3430\]{--tw-text-opacity:1;color:rgb(63 52 48/var(--tw-text-opacity,1))}#agk-produits .text-\[\#5C4F49\]{--tw-text-opacity:1;color:rgb(92 79 73/var(--tw-text-opacity,1))}#agk-produits .text-\[\#5E4239\]{--tw-text-opacity:1;color:rgb(94 66 57/var(--tw-text-opacity,1))}#agk-produits .text-\[\#6B5E57\]{--tw-text-opacity:1;color:rgb(107 94 87/var(--tw-text-opacity,1))}#agk-produits .text-\[\#7D5A50\]{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-produits .text-\[\#8A7A71\]{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-produits .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-produits .text-white\/80{color:hsla(0,0%,100%,.8)}#agk-produits .opacity-60{opacity:.6}#agk-produits .opacity-70{opacity:.7}#agk-produits .shadow{--tw-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px -1px rgba(0,0,0,.1);--tw-shadow-colored:0 1px 3px 0 var(--tw-shadow-color),0 1px 2px -1px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-produits .filter{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#agk-produits .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-produits .transition-opacity{transition-property:opacity;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-produits .duration-200{transition-duration:.2s}#agk-produits .duration-300{transition-duration:.3s}#agk-produits .\[scrollbar-width\:none\]{scrollbar-width:none}#agk-produits .placeholder\:text-\[\#8A7A71\]::-moz-placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-produits .placeholder\:text-\[\#8A7A71\]::placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-produits .after\:absolute:after{content:var(--tw-content);position:absolute}#agk-produits .after\:inset-0:after{content:var(--tw-content);inset:0}#agk-produits .after\:content-\[\'\'\]:after{--tw-content:"";content:var(--tw-content)}#agk-produits .focus-within\:border-\[\#7D5A50\]:focus-within{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-produits .focus-within\:ring-1:focus-within{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-produits .focus-within\:ring-\[\#7D5A50\]:focus-within{--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-produits .hover\:-translate-y-0\.5:hover{--tw-translate-y:-0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-produits .hover\:border-\[\#7D5A50\]:hover{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-produits .hover\:border-\[\#D7C7BC\]:hover{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-produits .hover\:bg-\[\#6b4d44\]:hover{--tw-bg-opacity:1;background-color:rgb(107 77 68/var(--tw-bg-opacity,1))}#agk-produits .hover\:bg-\[\#DDF0E3\]:hover{--tw-bg-opacity:1;background-color:rgb(221 240 227/var(--tw-bg-opacity,1))}#agk-produits .hover\:bg-\[\#E9DCD2\]:hover{--tw-bg-opacity:1;background-color:rgb(233 220 210/var(--tw-bg-opacity,1))}#agk-produits .hover\:bg-\[\#FAF8F5\]:hover{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-produits .hover\:bg-slate-50:hover{--tw-bg-opacity:1;background-color:rgb(248 250 252/var(--tw-bg-opacity,1))}#agk-produits .hover\:text-\[\#2B211D\]:hover{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-produits .hover\:text-\[\#7D5A50\]:hover{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-produits .hover\:underline:hover{text-decoration-line:underline}#agk-produits .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.12\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.12);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-produits .focus\:border-\[\#7D5A50\]:focus{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-produits .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}#agk-produits .focus\:ring-0:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-produits .focus\:ring-\[\#7D5A50\]:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-produits .focus-visible\:after\:rounded-2xl:focus-visible:after{content:var(--tw-content);border-radius:1rem}#agk-produits .focus-visible\:after\:ring-2:focus-visible:after{content:var(--tw-content);--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-produits .focus-visible\:after\:ring-\[\#7D5A50\]:focus-visible:after{content:var(--tw-content);--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-produits :is(.group:hover .group-hover\:scale-\[1\.04\]){--tw-scale-x:1.04;--tw-scale-y:1.04;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-produits :is(.group:hover .group-hover\:text-\[\#7D5A50\]){--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}@media (prefers-reduced-motion:reduce){#agk-produits .motion-reduce\:transition-none{transition-property:none}#agk-produits .motion-reduce\:hover\:translate-y-0:hover{--tw-translate-y:0px;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}}@media (min-width:480px){#agk-produits .min-\[480px\]\:w-auto{width:auto}}@media (min-width:640px){#agk-produits .sm\:not-sr-only{position:static;width:auto;height:auto;padding:0;margin:0;overflow:visible;clip:auto;white-space:normal}#agk-produits .sm\:mx-0{margin-left:0;margin-right:0}#agk-produits .sm\:block{display:block}#agk-produits .sm\:inline{display:inline}#agk-produits .sm\:flex{display:flex}#agk-produits .sm\:hidden{display:none}#agk-produits .sm\:h-10{height:2.5rem}#agk-produits .sm\:w-10{width:2.5rem}#agk-produits .sm\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-produits .sm\:flex-wrap{flex-wrap:wrap}#agk-produits .sm\:gap-1\.5{gap:.375rem}#agk-produits .sm\:gap-3{gap:.75rem}#agk-produits .sm\:gap-4{gap:1rem}#agk-produits .sm\:p-3\.5{padding:.875rem}#agk-produits .sm\:p-6{padding:1.5rem}#agk-produits .sm\:px-0{padding-left:0;padding-right:0}#agk-produits .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-produits .sm\:pt-2\.5{padding-top:.625rem}#agk-produits .sm\:pt-7{padding-top:1.75rem}#agk-produits .sm\:text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-produits .sm\:text-\[13px\]{font-size:13px}#agk-produits .sm\:text-\[15px\]{font-size:15px}#agk-produits .sm\:text-base{font-size:1rem;line-height:1.5rem}#agk-produits .sm\:text-sm{font-size:.875rem;line-height:1.25rem}#agk-produits .sm\:text-xl{font-size:1.25rem;line-height:1.75rem}#agk-produits .sm\:text-xs{font-size:.75rem;line-height:1rem}#agk-produits .sm\:text-\[\#6B5E57\]{--tw-text-opacity:1;color:rgb(107 94 87/var(--tw-text-opacity,1))}#agk-produits .sm\:data-\[view\=list\]\:grid-cols-1[data-view=list]{grid-template-columns:repeat(1,minmax(0,1fr))}#agk-produits :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:min-h-0){min-height:0}#agk-produits :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:w-56){width:14rem}#agk-produits :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:flex-row){flex-direction:row}}@media (min-width:768px){#agk-produits .md\:flex-row{flex-direction:row}#agk-produits .md\:items-center{align-items:center}#agk-produits .md\:justify-between{justify-content:space-between}}@media (min-width:1024px){#agk-produits .lg\:sticky{position:sticky}#agk-produits .lg\:top-28{top:7rem}#agk-produits .lg\:block{display:block}#agk-produits .lg\:inline-block{display:inline-block}#agk-produits .lg\:hidden{display:none}#agk-produits .lg\:h-10{height:2.5rem}#agk-produits .lg\:max-h-none{max-height:none}#agk-produits .lg\:grid-cols-\[248px_minmax\(0\2c 1fr\)\]{grid-template-columns:248px minmax(0,1fr)}#agk-produits .lg\:gap-7{gap:1.75rem}#agk-produits .lg\:self-start{align-self:flex-start}#agk-produits .lg\:rounded-2xl{border-radius:1rem}#agk-produits .lg\:border{border-width:1px}#agk-produits .lg\:border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-produits .lg\:px-8{padding-left:2rem;padding-right:2rem}#agk-produits .lg\:text-sm{font-size:.875rem;line-height:1.25rem}#agk-produits :is(.group\/results[data-view=list] .lg\:group-data-\[view\=list\]\/results\:w-64){width:16rem}}@media (min-width:1280px){#agk-produits .xl\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}}#agk-produits .\[\&\:\:-webkit-scrollbar\]\:hidden::-webkit-scrollbar{display:none}@endverbatim</style>

    <div class="bg-[#FAF8F5] text-[#2B211D]"
         x-data="{
            view: (() => { try { return localStorage.getItem('agk_products_view') || 'grid' } catch (e) { return 'grid' } })(),
            filtersOpen: false,
            allCats: false,
            loading: false,
            loadingMore: false,
            nextUrl: @js($products->nextPageUrl()),
            shown: {{ (int) ($products->lastItem() ?? 0) }},
            setView(v) { this.view = v; try { localStorage.setItem('agk_products_view', v) } catch (e) {} },
            isDesktop() { return window.matchMedia('(min-width: 1024px)').matches },
            autoApply() { if (this.isDesktop()) { this.$refs.filters.requestSubmit() } },
            clean(e) {
                [...e.target.elements].forEach(el => { if (el.name && el.value === '' && el.type !== 'submit') el.disabled = true });
                this.loading = true;
            },
            async loadMore() {
                if (!this.nextUrl || this.loadingMore) return;
                this.loadingMore = true;
                try {
                    const res = await fetch(this.nextUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                    const cards = doc.querySelectorAll('#product-grid > [data-product]');
                    cards.forEach(n => this.$refs.grid.appendChild(document.importNode(n, true)));
                    this.shown += cards.length;
                    const next = doc.querySelector('[data-next-url]');
                    this.nextUrl = next && next.dataset.nextUrl ? next.dataset.nextUrl : null;
                } catch (e) {
                    window.location.href = this.nextUrl;
                } finally {
                    this.loadingMore = false;
                }
            }
         }"
         @pageshow.window="loading = false; [...$refs.filters.elements].forEach(el => el.disabled = false)">

        <div class="mx-auto max-w-7xl px-4 pb-12 pt-5 sm:px-6 sm:pt-7 lg:px-8">

            {{-- ── En-tête compact ── --}}
            <div class="flex flex-col gap-1">
                <nav aria-label="Fil d'Ariane" class="hidden items-center gap-1.5 text-xs text-[#6B5E57] sm:flex">
                    <a href="{{ route('home') }}" class="hover:text-[#7D5A50]">Accueil</a>
                    <span aria-hidden="true">›</span>
                    @if ($selectedCategory)
                        <a href="{{ route('products.index') }}" class="hover:text-[#7D5A50]">Produits agricoles</a>
                        <span aria-hidden="true">›</span>
                        <span class="font-semibold text-[#2B211D]">{{ $catLabel($selectedCategory->name) }}</span>
                    @else
                        <span class="font-semibold text-[#2B211D]">Produits agricoles</span>
                    @endif
                </nav>
                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $seo['h1'] }}</h1>
                    <p class="text-sm text-[#5C4F49]">
                        <strong class="text-[#2B211D]">{{ $fcfa($selectedCategory ? $selectedCategory->active_count : $totalProducts) }} offres actives</strong>
                        <span class="hidden sm:inline">de producteurs et vendeurs du Sénégal</span>
                    </p>
                </div>
            </div>

            @if ($seo['intro'] && $products->currentPage() === 1)
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[#5C4F49]">{{ $seo['intro'] }}</p>
            @endif

            {{-- ── Catégories en pastilles ── --}}
            <nav aria-label="Catégories" class="-mx-4 mt-4 overflow-x-auto px-4 [scrollbar-width:none] sm:mx-0 sm:px-0 [&::-webkit-scrollbar]:hidden">
                <ul class="flex gap-2 sm:flex-wrap">
                    <li class="shrink-0">
                        <a href="{{ $categoryUrl(null) }}"
                           @class([
                               'inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-sm transition sm:h-10',
                               'bg-[#2B211D] font-bold text-white' => empty($selectedCategory),
                               'border border-[#E1D7CF] bg-white font-semibold hover:border-[#7D5A50]' => !empty($selectedCategory),
                           ])
                           @if (empty($selectedCategory)) aria-current="page" @endif>
                            Tout <span class="font-medium opacity-70">{{ $totalProducts }}</span>
                        </a>
                    </li>
                    @foreach ($visibleCategories as $cat)
                        @php $active = !empty($selectedCategory) && $selectedCategory->id === $cat->id; @endphp
                        <li class="shrink-0">
                            <a href="{{ $categoryUrl($cat->slug) }}"
                               @class([
                                   'inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-sm transition sm:h-10',
                                   'bg-[#2B211D] font-bold text-white' => $active,
                                   'border border-[#E1D7CF] bg-white font-semibold hover:border-[#7D5A50]' => !$active,
                               ])
                               @if ($active) aria-current="page" @endif>
                                {{ $catLabel($cat->name) }} <span @class(['font-medium', 'opacity-70' => $active, 'text-[#8A7A71]' => !$active])>{{ $cat->active_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="mt-5 grid gap-6 lg:grid-cols-[248px_minmax(0,1fr)] lg:gap-7">

                {{-- ══════════ FILTRES : colonne (ordinateur) / panneau du bas (mobile) ══════════ --}}
                <aside :class="{ 'hidden lg:block': !filtersOpen, 'fixed inset-0 z-50 flex flex-col justify-end bg-black/50': filtersOpen }"
                       @click.self="filtersOpen = false"
                       @keydown.escape.window="filtersOpen = false"
                       class="hidden lg:block lg:sticky lg:top-28 lg:self-start">
                    <form method="GET" action="{{ route('products.index') }}" id="filter-form" x-ref="filters" @submit="clean($event)"
                          class="flex max-h-[88vh] flex-col overflow-hidden rounded-t-2xl bg-white lg:max-h-none lg:rounded-2xl lg:border lg:border-[#E8E0D9]">

                        {{-- En-tête du panneau mobile --}}
                        <div class="flex items-center gap-2 border-b border-[#EFE8E2] px-5 pb-3 pt-2 lg:hidden">
                            <h2 class="pt-2 text-lg font-extrabold">Filtres</h2>
                            @if ($hasFilters)
                                <a href="{{ route('products.index') }}" class="ml-auto pt-2 text-sm font-bold text-[#7D5A50]">Tout effacer</a>
                            @endif
                            <button type="button" @click="filtersOpen = false" @class(['flex h-10 w-10 items-center justify-center rounded-full pt-2 text-[#6B5E57] hover:text-[#2B211D]', 'ml-auto' => !$hasFilters]) aria-label="Fermer les filtres">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="flex-1 space-y-5 overflow-y-auto px-5 py-5">
                            {{-- Catégorie --}}
                            <fieldset>
                                <legend class="mb-2.5 text-sm font-extrabold">Catégorie</legend>
                                <div class="space-y-1">
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1.5 text-sm hover:bg-[#FAF8F5]">
                                        <input type="radio" name="category" value="" @checked(empty($selectedCategory)) @change="autoApply()"
                                               class="h-4 w-4 border-[#C9B8AC] text-[#7D5A50] focus:ring-[#7D5A50]">
                                        <span @class(['font-bold' => empty($selectedCategory)])>Toutes</span>
                                        <span class="ml-auto text-[#8A7A71]">{{ $totalProducts }}</span>
                                    </label>
                                    @foreach ($visibleCategories as $cat)
                                        @php $sel = $isSelected($cat); @endphp
                                        <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-1 py-1.5 text-sm hover:bg-[#FAF8F5]"
                                               @if ($loop->index >= 4 && !$sel) x-show="allCats" @endif>
                                            <input type="radio" name="category" value="{{ $cat->slug }}" @checked($sel) @change="autoApply()"
                                                   class="h-4 w-4 border-[#C9B8AC] text-[#7D5A50] focus:ring-[#7D5A50]">
                                            <span @class(['font-bold' => $sel])>{{ $catLabel($cat->name) }}</span>
                                            <span class="ml-auto text-[#8A7A71]">{{ $cat->active_count }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @if ($visibleCategories->count() > 4)
                                    <button type="button" @click="allCats = !allCats" class="mt-1.5 px-1 text-sm font-bold text-[#7D5A50] hover:underline"
                                            x-text="allCats ? 'Voir moins' : 'Voir les {{ $visibleCategories->count() - 4 }} autres'">
                                        Voir les {{ $visibleCategories->count() - 4 }} autres
                                    </button>
                                @endif
                            </fieldset>

                            <div class="h-px bg-[#EFE8E2]"></div>

                            {{-- Localisation --}}
                            <div>
                                <label for="filterLocation" class="mb-2 block text-sm font-extrabold">Région ou localité</label>
                                <input id="filterLocation" type="text" name="location" value="{{ request('location') }}" placeholder="Thiès, Saint-Louis…" @change="autoApply()"
                                       class="block h-11 w-full rounded-xl border-[#E1D7CF] text-[15px] focus:border-[#7D5A50] focus:ring-[#7D5A50] lg:h-10 lg:text-sm">
                            </div>

                            <div class="h-px bg-[#EFE8E2]"></div>

                            {{-- Prix --}}
                            <fieldset>
                                <legend class="mb-2 text-sm font-extrabold">Prix (FCFA)</legend>
                                <div class="grid grid-cols-2 gap-2">
                                    <input aria-label="Prix minimum en FCFA" type="number" min="0" inputmode="numeric" name="price_min" value="{{ request('price_min') }}" placeholder="Min" @change="autoApply()"
                                           class="block h-11 w-full rounded-xl border-[#E1D7CF] text-[15px] focus:border-[#7D5A50] focus:ring-[#7D5A50] lg:h-10 lg:text-sm">
                                    <input aria-label="Prix maximum en FCFA" type="number" min="0" inputmode="numeric" name="price_max" value="{{ request('price_max') }}" placeholder="Max" @change="autoApply()"
                                           class="block h-11 w-full rounded-xl border-[#E1D7CF] text-[15px] focus:border-[#7D5A50] focus:ring-[#7D5A50] lg:h-10 lg:text-sm">
                                </div>
                            </fieldset>

                            <p class="hidden text-xs leading-relaxed text-[#6B5E57] lg:block">Les filtres s'appliquent dès qu'ils changent.</p>

                            @if ($hasFilters)
                                <a href="{{ route('products.index') }}" class="hidden text-sm font-bold text-[#7D5A50] hover:underline lg:inline-block">Effacer tous les filtres</a>
                            @endif
                        </div>

                        {{-- Bouton du panneau mobile --}}
                        <div class="border-t border-[#EFE8E2] px-5 pb-6 pt-3 lg:hidden">
                            <button type="submit" class="h-12 w-full rounded-xl bg-[#7D5A50] text-base font-bold text-white transition hover:bg-[#6b4d44]">
                                Voir les résultats
                            </button>
                        </div>
                        <noscript><button type="submit" class="m-5 hidden rounded-xl bg-[#7D5A50] px-4 py-2 text-sm font-bold text-white lg:block">Filtrer</button></noscript>
                    </form>
                </aside>

                {{-- ══════════ RÉSULTATS ══════════ --}}
                <section class="min-w-0" aria-labelledby="results-title">

                    {{-- Barre de résultats : recherche, nombre, tri, affichage --}}
                    <div class="flex flex-col gap-3">
                        <div role="search" class="flex items-center gap-2 rounded-xl border border-[#E1D7CF] bg-white py-1 pl-3.5 pr-1 focus-within:border-[#7D5A50] focus-within:ring-1 focus-within:ring-[#7D5A50]">
                            <svg class="h-[18px] w-[18px] shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                            <label for="search-input" class="sr-only">Rechercher un produit</label>
                            <input id="search-input" type="search" name="search" form="filter-form" value="{{ request('search') }}"
                                   placeholder="Tracteur, riz, bélier, oignons…"
                                   class="h-10 min-w-0 flex-1 border-0 bg-transparent p-0 text-[15px] placeholder:text-[#8A7A71] focus:ring-0">
                            <button type="submit" form="filter-form" class="h-10 shrink-0 rounded-lg bg-[#7D5A50] px-4 text-sm font-bold text-white transition hover:bg-[#6b4d44]">
                                Rechercher
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <h2 id="results-title" class="mr-1 text-sm sm:text-[15px]">
                                <strong>{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}</strong>
                                @if (request()->filled('search'))
                                    <span class="text-[#6B5E57]">pour « {{ request('search') }} »</span>
                                @elseif ($products->lastPage() > 1)
                                    <span class="hidden text-[#6B5E57] sm:inline">· page {{ $products->currentPage() }} sur {{ $products->lastPage() }}</span>
                                @endif
                            </h2>

                            <div class="ml-auto flex items-center gap-2">
                                <label for="sort" class="sr-only sm:not-sr-only sm:text-[13px] sm:text-[#6B5E57]">Trier</label>
                                <select id="sort" name="sort" form="filter-form" @change="$refs.filters.requestSubmit()"
                                        class="h-9 rounded-lg border-[#E1D7CF] bg-white py-0 pl-3 pr-8 text-[13px] font-semibold focus:border-[#7D5A50] focus:ring-[#7D5A50] sm:h-10 sm:text-sm">
                                    <option value="recent" @selected(request('sort', 'recent') === 'recent')>Plus récentes</option>
                                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Prix croissant</option>
                                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Prix décroissant</option>
                                    <option value="alpha" @selected(request('sort') === 'alpha')>A → Z</option>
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
                                @php $chip = 'inline-flex h-8 items-center gap-0.5 rounded-full bg-[#F4ECE6] pl-3 pr-1 text-[13px] font-semibold text-[#5E4239]'; @endphp
                                @php $chipX = 'flex h-7 w-7 items-center justify-center rounded-full text-base hover:bg-[#E9DCD2]'; @endphp
                                @if (request()->filled('search'))
                                    <span class="{{ $chip }}">« {{ request('search') }} »<a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="{{ $chipX }}" aria-label="Retirer la recherche">×</a></span>
                                @endif
                                @if (!empty($selectedCategory))
                                    <span class="{{ $chip }}">{{ $catLabel($selectedCategory->name) }}<a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" class="{{ $chipX }}" aria-label="Retirer la catégorie">×</a></span>
                                @endif
                                @if (request()->filled('location'))
                                    <span class="{{ $chip }}">{{ request('location') }}<a href="{{ request()->fullUrlWithQuery(['location' => null, 'page' => null]) }}" class="{{ $chipX }}" aria-label="Retirer la localité">×</a></span>
                                @endif
                                @if (request()->filled('price_min') || request()->filled('price_max'))
                                    <span class="{{ $chip }}">
                                        @if (request()->filled('price_min') && request()->filled('price_max'))
                                            {{ $fcfa(request('price_min')) }} – {{ $fcfa(request('price_max')) }} FCFA
                                        @elseif (request()->filled('price_min'))
                                            ≥ {{ $fcfa(request('price_min')) }} FCFA
                                        @else
                                            ≤ {{ $fcfa(request('price_max')) }} FCFA
                                        @endif
                                        <a href="{{ request()->fullUrlWithQuery(['price_min' => null, 'price_max' => null, 'page' => null]) }}" class="{{ $chipX }}" aria-label="Retirer le filtre de prix">×</a>
                                    </span>
                                @endif
                                <a href="{{ route('products.index') }}" class="ml-1 text-[13px] font-bold text-[#7D5A50] hover:underline">Tout effacer</a>
                            </div>
                        @endif

                        {{-- Retour visuel pendant le chargement --}}
                        <div class="h-[3px] overflow-hidden rounded bg-transparent" aria-hidden="true">
                            <div x-show="loading" x-cloak class="h-full w-1/2 animate-pulse rounded bg-[#7D5A50]"></div>
                        </div>
                    </div>

                    {{-- ── Grille des produits ── --}}
                    @if ($products->count())
                        <div id="product-grid" x-ref="grid" data-view="grid" :data-view="view"
                             :class="loading && 'pointer-events-none opacity-60'"
                             class="group/results grid grid-cols-2 gap-3 transition-opacity sm:grid-cols-3 sm:gap-4 xl:grid-cols-4 sm:data-[view=list]:grid-cols-1">
                            @foreach ($products as $product)
                                @php
                                    $sellerName = $product->user?->name;
                                    $sellerPhone = $product->user->phone ?? '';
                                    $phoneDigits = \App\Support\Phone::whatsapp($sellerPhone);
                                    $telPhone = \App\Support\Phone::tel($sellerPhone);
                                    $whatsAppMessage = urlencode('Bonjour, je vous contacte depuis Agrikoom pour votre annonce : '.$product->title);
                                    $firstPhoto = $product->photos->first();
                                    $photoCount = $product->photos->count();
                                    $imgSrc = $firstPhoto ? \Illuminate\Support\Facades\Storage::url($firstPhoto->path) : null;
                                    $detailUrl = route('listings.show', $product);
                                @endphp

                                <article data-vues="{{ (int) $product->views_count }}" data-product
                                         class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white transition duration-200 hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.12)] motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:group-data-[view=list]/results:flex-row">

                                    {{-- Image 4:3 --}}
                                    <div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-[#F1ECE7] sm:group-data-[view=list]/results:w-56 lg:group-data-[view=list]/results:w-64">
                                        @if ($imgSrc)
                                            <img src="{{ $imgSrc }}" alt="{{ $product->title }}" width="480" height="360"
                                                 loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}" decoding="async"
                                                 @if ($loop->first) fetchpriority="high" @endif
                                                 onerror="this.onerror=null;this.classList.add('hidden');this.nextElementSibling.classList.replace('hidden','flex');"
                                                 class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04] motion-reduce:transition-none">
                                        @endif
                                        <div class="{{ $imgSrc ? 'hidden' : 'flex' }} absolute inset-0 flex-col items-center justify-center gap-1.5 text-[#8A7A71]">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>
                                            <span class="text-xs font-semibold">Photo non disponible</span>
                                        </div>
                                        @if ($photoCount > 1)
                                            <span class="absolute bottom-2 right-2 rounded-md bg-[#2B211D]/80 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $photoCount }} photos</span>
                                        @endif
                                    </div>

                                    {{-- Informations --}}
                                    <div class="flex min-w-0 flex-1 flex-col gap-1 p-2.5 sm:gap-1.5 sm:p-3.5">
                                        @if ($product->category)
                                            <p class="hidden text-xs font-bold text-[#7D5A50] sm:block">{{ $catLabel($product->category->name) }}</p>
                                        @endif

                                        <h3 class="line-clamp-2 min-h-[2.7em] text-[13px] font-bold leading-snug sm:text-[15px] sm:group-data-[view=list]/results:min-h-0">
                                            <a href="{{ $detailUrl }}" class="after:absolute after:inset-0 after:content-[''] hover:text-[#7D5A50] focus:outline-none focus-visible:after:rounded-2xl focus-visible:after:ring-2 focus-visible:after:ring-[#7D5A50]">
                                                {{ $product->title }}
                                            </a>
                                        </h3>

                                        <div class="flex flex-wrap items-baseline gap-x-1">
                                            @if ($product->price)
                                                <span class="text-base font-extrabold tracking-tight sm:text-xl">{{ $fcfa($product->price) }}</span>
                                                <span class="text-[11px] font-bold sm:text-[13px]">FCFA</span>
                                                @if ($product->unit)
                                                    <span class="w-full truncate text-[11px] text-[#6B5E57] min-[480px]:w-auto sm:text-[13px]">{{ \App\Support\PriceUnit::label($product) }}</span>
                                                @endif
                                            @else
                                                <span class="text-sm font-bold sm:text-base">Prix sur demande</span>
                                            @endif
                                        </div>

                                        @if ($product->is_negotiable)
                                            <span class="self-start rounded-md bg-[#F4ECE6] px-2 py-0.5 text-[11px] font-semibold text-[#7D5A50] sm:text-xs">Négociable</span>
                                        @endif

                                        <div class="mt-auto flex flex-col gap-1 border-t border-[#EFE8E2] pt-2 sm:pt-2.5">
                                            @if ($product->location)
                                                <p class="flex items-center gap-1.5 text-[11px] text-[#3F3430] sm:text-[13px]">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                                    <span class="truncate">{{ $product->location }}</span>
                                                </p>
                                            @endif
                                            @if ($sellerName)
                                                <p class="flex items-center gap-1.5 text-[11px] font-semibold text-[#2B211D] sm:text-[13px]">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 21a8 8 0 0116 0"/></svg>
                                                    <span class="truncate">{{ $sellerName }}</span>
                                                </p>
                                            @endif
                                            @if ($product->created_at)
                                                <p class="flex items-center gap-1.5 text-[11px] text-[#6B5E57] sm:text-xs" title="Publiée le {{ $product->created_at->translatedFormat('j F Y à H:i') }}">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                                    <span class="truncate">Publiée le {{ $product->created_at->translatedFormat('j M Y') }}</span>
                                                </p>
                                            @endif
                                            @if ((int) $product->views_count > 10)
                                                <p class="flex items-center gap-1.5 text-[11px] text-[#6B5E57] sm:text-xs">
                                                    <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                                    <span class="truncate">{{ number_format((int) $product->views_count, 0, ',', ' ') }} vue{{ $product->views_count > 1 ? 's' : '' }}</span>
                                                </p>
                                            @endif
                                            @if ($phoneDigits)
                                                <div class="mt-1.5 flex items-center gap-2">
                                                    <a href="https://wa.me/{{ $phoneDigits }}?text={{ $whatsAppMessage }}" target="_blank" rel="noopener"
                                                   data-track-listing="{{ $product->id }}" data-track-channel="whatsapp"
                                                   class="relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-[#CFE6D7] bg-[#EEF7F1] text-[#1E7A45] transition hover:bg-[#DDF0E3] sm:h-10 sm:w-10"
                                                   aria-label="Contacter {{ $sellerName ?: 'le vendeur' }} sur WhatsApp" title="WhatsApp">
                                                    <svg class="h-[18px] w-[18px]" viewBox="0 0 175.216 175.552" fill="currentColor" aria-hidden="true">
                                                        <path d="M87.44 0C38.986 0 .215 38.683.215 87.03c0 15.323 3.996 30.278 11.602 43.42L.001 175.552l46.3-12.14C59.126 170.68 73.14 174.19 87.44 174.19c48.455 0 87.776-38.683 87.776-87.03C175.216 38.683 135.895 0 87.44 0zm0 160.49c-13.457 0-26.636-3.62-38.07-10.46l-2.73-1.62-28.282 7.414 7.56-27.59-1.774-2.828C17.6 114.218 13.825 100.84 13.825 87.03c0-40.593 33.027-73.62 73.615-73.62 40.59 0 73.616 33.027 73.616 73.62 0 40.59-33.027 73.46-73.616 73.46z"/>
                                                        <path d="M129.08 104.918c-2.21-1.106-13.09-6.456-15.117-7.19-2.028-.737-3.504-1.106-4.98 1.106-1.476 2.21-5.718 7.19-7.011 8.666-1.292 1.476-2.584 1.66-4.797.554-2.21-1.106-9.335-3.44-17.78-10.975-6.572-5.868-11.013-13.113-12.305-15.323-1.292-2.21-.137-3.408.97-4.51.993-.993 2.21-2.585 3.317-3.878 1.106-1.292 1.476-2.21 2.21-3.686.737-1.476.37-2.769-.184-3.878-.554-1.106-4.98-12.027-6.826-16.46-1.797-4.325-3.624-3.737-4.98-3.804-1.292-.062-2.769-.075-4.244-.075-1.476 0-3.878.554-5.903 2.769-2.028 2.21-7.747 7.57-7.747 18.49s7.932 21.443 9.038 22.919c1.106 1.476 15.606 23.84 37.825 33.43 5.286 2.284 9.414 3.646 12.63 4.667 5.306 1.687 10.137 1.448 13.955.877 4.257-.636 13.09-5.351 14.937-10.516 1.845-5.165 1.845-9.593 1.291-10.516-.554-.922-2.028-1.476-4.24-2.582z"/>
                                                    </svg>
                                                </a>
                                                    <a href="tel:{{ $telPhone }}" data-track-listing="{{ $product->id }}" data-track-channel="phone"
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

                        {{-- Squelettes pendant le chargement progressif (mobile) --}}
                        <div x-show="loadingMore" x-cloak class="mt-3 grid grid-cols-2 gap-3 sm:hidden" aria-hidden="true">
                            @for ($i = 0; $i < 2; $i++)
                                <div class="overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white">
                                    <div class="aspect-[4/3] animate-pulse bg-[#EFE8E2]"></div>
                                    <div class="space-y-2 p-2.5">
                                        <div class="h-3 w-11/12 animate-pulse rounded bg-[#EFE8E2]"></div>
                                        <div class="h-3 w-2/3 animate-pulse rounded bg-[#EFE8E2]"></div>
                                        <div class="h-4 w-1/2 animate-pulse rounded bg-[#E8DFD8]"></div>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <div data-next-url="{{ $products->nextPageUrl() }}" hidden></div>

                        {{-- Mobile : chargement progressif (lien de secours sans JavaScript) --}}
                        @if ($products->hasMorePages())
                            <div class="mt-6 flex flex-col items-center gap-3 sm:hidden">
                                <p class="text-[13px] text-[#5C4F49]"><span x-text="shown">{{ $products->lastItem() }}</span> annonces vues sur {{ $products->total() }}</p>
                                <div class="h-1 w-44 overflow-hidden rounded bg-[#E8E0D9]" aria-hidden="true">
                                    <div class="h-full rounded bg-[#7D5A50]" :style="`width: ${Math.min(100, shown / {{ max(1, $products->total()) }} * 100)}%`"
                                         style="width: {{ round(($products->lastItem() ?? 0) / max(1, $products->total()) * 100) }}%"></div>
                                </div>
                                <a href="{{ $products->nextPageUrl() }}" x-show="nextUrl" @click.prevent="loadMore()"
                                   class="flex h-12 w-full items-center justify-center rounded-xl border border-[#D7C7BC] bg-white text-[15px] font-bold">
                                    <span x-show="!loadingMore">Afficher plus d'annonces</span>
                                    <span x-show="loadingMore" x-cloak>Chargement…</span>
                                </a>
                            </div>
                        @endif

                        {{-- Ordinateur et tablette : pagination --}}
                        <div class="mt-8 hidden sm:block">
                            {{ $products->links() }}
                        </div>
                    @else
                        {{-- Aucun résultat --}}
                        <div class="mt-2 flex flex-col items-center gap-3 rounded-2xl border border-dashed border-[#D7C7BC] bg-white px-6 py-12 text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#F4ECE6]">
                                <svg class="h-6 w-6 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4M8.5 11h5"/></svg>
                            </div>
                            <h3 class="text-lg font-extrabold">
                                Aucune annonce
                                @if (request()->filled('search')) pour « {{ request('search') }} »@endif
                                @if (request()->filled('location')) à {{ request('location') }}@endif
                            </h3>
                            <p class="max-w-md text-sm leading-relaxed text-[#5C4F49]">Élargissez la zone ou parcourez toute la catégorie. Vous pouvez aussi publier une annonce : les vendeurs pourront vous contacter.</p>
                            <div class="mt-1 flex flex-wrap justify-center gap-2">
                                @if (request()->filled('location'))
                                    <a href="{{ request()->fullUrlWithQuery(['location' => null, 'page' => null]) }}" class="flex h-11 items-center rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-bold hover:border-[#7D5A50]">Chercher dans tout le Sénégal</a>
                                @endif
                                @if (!empty($selectedCategory) && $activeFilterCount > 1)
                                    <a href="{{ route('products.index', ['category' => $selectedCategory->slug]) }}" class="flex h-11 items-center rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-bold hover:border-[#7D5A50]">Voir {{ $catLabel($selectedCategory->name) }} ({{ $selectedCategory->active_count }})</a>
                                @elseif ($hasFilters)
                                    <a href="{{ route('products.index') }}" class="flex h-11 items-center rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-bold hover:border-[#7D5A50]">Voir tous les produits</a>
                                @endif
                                <a href="{{ route('listings.create') }}" class="flex h-11 items-center rounded-xl bg-[#7D5A50] px-4 text-sm font-bold text-white hover:bg-[#6b4d44]">Publier une annonce</a>
                            </div>
                        </div>
                    @endif

                    {{-- Continuer avec une autre catégorie --}}
                    @if (!empty($selectedCategory))
                        @php $otherCategories = $visibleCategories->reject(fn ($c) => $c->id === $selectedCategory->id); @endphp
                        <nav aria-labelledby="other-cats" class="mt-10 rounded-2xl border border-[#E8E0D9] bg-white p-5 sm:p-6">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Vous avez parcouru {{ $catLabel($selectedCategory->name) }}</p>
                            <h2 id="other-cats" class="mt-1 text-lg font-extrabold sm:text-xl">Continuer avec une autre catégorie</h2>
                            @if ($otherCategories->isNotEmpty())
                                <ul class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3 xl:grid-cols-4">
                                    @foreach ($otherCategories as $cat)
                                        <li>
                                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="group flex items-center gap-3 rounded-xl border border-[#E8E0D9] p-2 transition hover:border-[#7D5A50] hover:bg-[#FAF8F5]">
                                                <img src="{{ $cat->image_url }}" alt="" loading="lazy" decoding="async" class="h-11 w-11 shrink-0 rounded-lg bg-[#F1ECE7] object-cover">
                                                <span class="min-w-0">
                                                    <span class="block text-sm font-bold leading-tight group-hover:text-[#7D5A50]">{{ $catLabel($cat->name) }}</span>
                                                    <span class="block text-xs text-[#6B5E57]">{{ $cat->active_count }} annonce{{ $cat->active_count > 1 ? 's' : '' }}</span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ route('products.index') }}" class="mt-4 inline-flex h-11 items-center gap-2 rounded-xl bg-[#7D5A50] px-5 text-sm font-bold text-white transition hover:bg-[#6b4d44]">
                                Voir tous les produits ({{ $totalProducts }})
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </nav>
                    @endif
                </section>
            </div>
        </div>
    </div>

    {{-- CTA bas de page --}}
    <section class="border-t border-[#5a3f38] bg-[#7D5A50] py-8 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div>
                <h2 class="text-lg font-bold text-white sm:text-xl">Vous souhaitez vendre du matériel, du bétail ou une récolte ?</h2>
                <p class="mt-1 max-w-2xl text-xs text-white/80 sm:text-sm">Publiez gratuitement votre annonce sur Agrikoom et entrez en relation directe avec les acheteurs et professionnels du Sénégal.</p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-bold uppercase tracking-wide text-[#7D5A50] shadow transition hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Publier une annonce gratuite
                </a>
            </div>
        </div>
    </section>
    </div>

</x-app-layout>
