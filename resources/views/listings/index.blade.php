<x-app-layout :canonical="route('home')">
    {{-- ══════════════════════════════════════════════════════════════
         PAGE D'ACCUEIL — refonte UX/UI
         Mêmes données, mêmes liens et mêmes paramètres de recherche qu'avant.
    ══════════════════════════════════════════════════════════════ --}}
    @php
        $catLabels = ['Cereales' => 'Céréales', 'Legumes' => 'Légumes', 'Elevage' => 'Élevage', 'Materiel agricole' => 'Matériel agricole', 'Legumineuses' => 'Légumineuses'];
        $catLabel = fn (?string $name) => $name ? ($catLabels[$name] ?? $name) : '';
        $heroField = 'h-12 w-full rounded-xl border-[#E1D7CF] bg-white text-[15px] text-[#2B211D] focus:border-[#7D5A50] focus:ring-[#7D5A50]';
    @endphp

    <div id="agk-accueil" class="bg-[#FAF8F5] text-[#2B211D]">
    {{-- Styles de la page, générés par Tailwind et limités à #agk-accueil (aucune recompilation nécessaire) --}}
    <style>@verbatim#agk-accueil .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}#agk-accueil .pointer-events-none{pointer-events:none}#agk-accueil .fixed{position:fixed}#agk-accueil .absolute{position:absolute}#agk-accueil .relative{position:relative}#agk-accueil .inset-0{inset:0}#agk-accueil .inset-x-0{left:0;right:0}#agk-accueil .bottom-0{bottom:0}#agk-accueil .bottom-2{bottom:.5rem}#agk-accueil .left-2{left:.5rem}#agk-accueil .left-3\.5{left:.875rem}#agk-accueil .right-2{right:.5rem}#agk-accueil .top-1\/2{top:50%}#agk-accueil .top-2{top:.5rem}#agk-accueil .z-10{z-index:10}#agk-accueil .z-50{z-index:50}#agk-accueil .-mx-4{margin-left:-1rem;margin-right:-1rem}#agk-accueil .mx-auto{margin-left:auto;margin-right:auto}#agk-accueil .mb-2{margin-bottom:.5rem}#agk-accueil .mb-2\.5{margin-bottom:.625rem}#agk-accueil .mb-5{margin-bottom:1.25rem}#agk-accueil .ml-1{margin-left:.25rem}#agk-accueil .ml-auto{margin-left:auto}#agk-accueil .mr-1{margin-right:.25rem}#agk-accueil .mt-0\.5{margin-top:.125rem}#agk-accueil .mt-1{margin-top:.25rem}#agk-accueil .mt-1\.5{margin-top:.375rem}#agk-accueil .mt-10{margin-top:2.5rem}#agk-accueil .mt-2{margin-top:.5rem}#agk-accueil .mt-3{margin-top:.75rem}#agk-accueil .mt-4{margin-top:1rem}#agk-accueil .mt-5{margin-top:1.25rem}#agk-accueil .mt-6{margin-top:1.5rem}#agk-accueil .mt-7{margin-top:1.75rem}#agk-accueil .mt-8{margin-top:2rem}#agk-accueil .mt-auto{margin-top:auto}#agk-accueil .line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2}#agk-accueil .block{display:block}#agk-accueil .flex{display:flex}#agk-accueil .inline-flex{display:inline-flex}#agk-accueil .table{display:table}#agk-accueil .grid{display:grid}#agk-accueil .hidden{display:none}#agk-accueil .aspect-\[16\/9\]{aspect-ratio:16/9}#agk-accueil .aspect-\[4\/3\]{aspect-ratio:4/3}#agk-accueil .h-1{height:.25rem}#agk-accueil .h-10{height:2.5rem}#agk-accueil .h-11{height:2.75rem}#agk-accueil .h-12{height:3rem}#agk-accueil .h-14{height:3.5rem}#agk-accueil .h-2{height:.5rem}#agk-accueil .h-3\.5{height:.875rem}#agk-accueil .h-4{height:1rem}#agk-accueil .h-5{height:1.25rem}#agk-accueil .h-6{height:1.5rem}#agk-accueil .h-7{height:1.75rem}#agk-accueil .h-8{height:2rem}#agk-accueil .h-9{height:2.25rem}#agk-accueil .h-\[18px\]{height:18px}#agk-accueil .h-\[3px\]{height:3px}#agk-accueil .h-full{height:100%}#agk-accueil .h-px{height:1px}#agk-accueil .max-h-\[88vh\]{max-height:88vh}#agk-accueil .min-h-\[2\.75em\]{min-height:2.75em}#agk-accueil .min-h-\[2\.7em\]{min-height:2.7em}#agk-accueil .w-1\/2{width:50%}#agk-accueil .w-10{width:2.5rem}#agk-accueil .w-11{width:2.75rem}#agk-accueil .w-14{width:3.5rem}#agk-accueil .w-2{width:.5rem}#agk-accueil .w-3\.5{width:.875rem}#agk-accueil .w-4{width:1rem}#agk-accueil .w-44{width:11rem}#agk-accueil .w-5{width:1.25rem}#agk-accueil .w-6{width:1.5rem}#agk-accueil .w-7{width:1.75rem}#agk-accueil .w-8{width:2rem}#agk-accueil .w-9{width:2.25rem}#agk-accueil .w-\[18px\]{width:18px}#agk-accueil .w-\[270px\]{width:270px}#agk-accueil .w-full{width:100%}#agk-accueil .min-w-0{min-width:0}#agk-accueil .min-w-\[1\.25rem\]{min-width:1.25rem}#agk-accueil .max-w-2xl{max-width:42rem}#agk-accueil .max-w-3xl{max-width:48rem}#agk-accueil .max-w-7xl{max-width:80rem}#agk-accueil .max-w-md{max-width:28rem}#agk-accueil .flex-1{flex:1 1 0%}#agk-accueil .shrink-0{flex-shrink:0}#agk-accueil .-translate-y-1\/2{--tw-translate-y:-50%;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}@keyframes pulse{50%{opacity:.5}}#agk-accueil .animate-pulse{animation:pulse 2s cubic-bezier(.4,0,.6,1) infinite}#agk-accueil .cursor-pointer{cursor:pointer}#agk-accueil .snap-x{scroll-snap-type:x var(--tw-scroll-snap-strictness)}#agk-accueil .snap-mandatory{--tw-scroll-snap-strictness:mandatory}#agk-accueil .snap-start{scroll-snap-align:start}#agk-accueil .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-accueil .grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-accueil .flex-col{flex-direction:column}#agk-accueil .flex-wrap{flex-wrap:wrap}#agk-accueil .items-start{align-items:flex-start}#agk-accueil .items-end{align-items:flex-end}#agk-accueil .items-center{align-items:center}#agk-accueil .items-baseline{align-items:baseline}#agk-accueil .justify-end{justify-content:flex-end}#agk-accueil .justify-center{justify-content:center}#agk-accueil .justify-between{justify-content:space-between}#agk-accueil .gap-0\.5{gap:.125rem}#agk-accueil .gap-1{gap:.25rem}#agk-accueil .gap-1\.5{gap:.375rem}#agk-accueil .gap-2{gap:.5rem}#agk-accueil .gap-2\.5{gap:.625rem}#agk-accueil .gap-3{gap:.75rem}#agk-accueil .gap-4{gap:1rem}#agk-accueil .gap-5{gap:1.25rem}#agk-accueil .gap-6{gap:1.5rem}#agk-accueil .gap-x-1{-moz-column-gap:.25rem;column-gap:.25rem}#agk-accueil .gap-x-6{-moz-column-gap:1.5rem;column-gap:1.5rem}#agk-accueil .gap-y-3{row-gap:.75rem}#agk-accueil :is(.space-y-1>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.25rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.25rem*var(--tw-space-y-reverse))}#agk-accueil :is(.space-y-5>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(1.25rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(1.25rem*var(--tw-space-y-reverse))}#agk-accueil .self-start{align-self:flex-start}#agk-accueil .overflow-hidden{overflow:hidden}#agk-accueil .overflow-x-auto{overflow-x:auto}#agk-accueil .overflow-y-auto{overflow-y:auto}#agk-accueil .truncate{overflow:hidden;text-overflow:ellipsis}#agk-accueil .truncate,#agk-accueil .whitespace-nowrap{white-space:nowrap}#agk-accueil .rounded{border-radius:.25rem}#agk-accueil .rounded-2xl{border-radius:1rem}#agk-accueil .rounded-3xl{border-radius:1.5rem}#agk-accueil .rounded-full{border-radius:9999px}#agk-accueil .rounded-lg{border-radius:.5rem}#agk-accueil .rounded-md{border-radius:.375rem}#agk-accueil .rounded-xl{border-radius:.75rem}#agk-accueil .rounded-t-2xl{border-top-left-radius:1rem;border-top-right-radius:1rem}#agk-accueil .border{border-width:1px}#agk-accueil .border-b{border-bottom-width:1px}#agk-accueil .border-t{border-top-width:1px}#agk-accueil .border-dashed{border-style:dashed}#agk-accueil .border-\[\#7D5A50\]\/20{border-color:rgba(125,90,80,.2)}#agk-accueil .border-\[\#C9B8AC\]{--tw-border-opacity:1;border-color:rgb(201 184 172/var(--tw-border-opacity,1))}#agk-accueil .border-\[\#CFE6D7\]{--tw-border-opacity:1;border-color:rgb(207 230 215/var(--tw-border-opacity,1))}#agk-accueil .border-\[\#D7C7BC\]{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-accueil .border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-accueil .border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-accueil .border-\[\#EFE8E2\]{--tw-border-opacity:1;border-color:rgb(239 232 226/var(--tw-border-opacity,1))}#agk-accueil .border-emerald-300{--tw-border-opacity:1;border-color:rgb(110 231 183/var(--tw-border-opacity,1))}#agk-accueil .border-emerald-500\/30{border-color:rgba(16,185,129,.3)}#agk-accueil .border-rose-300{--tw-border-opacity:1;border-color:rgb(253 164 175/var(--tw-border-opacity,1))}#agk-accueil .border-rose-500\/30{border-color:rgba(244,63,94,.3)}#agk-accueil .border-slate-300{--tw-border-opacity:1;border-color:rgb(203 213 225/var(--tw-border-opacity,1))}#agk-accueil .border-slate-700{--tw-border-opacity:1;border-color:rgb(51 65 85/var(--tw-border-opacity,1))}#agk-accueil .border-transparent{border-color:transparent}#agk-accueil .border-white\/15{border-color:hsla(0,0%,100%,.15)}#agk-accueil .border-white\/25{border-color:hsla(0,0%,100%,.25)}#agk-accueil .bg-\[\#2B211D\]{--tw-bg-opacity:1;background-color:rgb(43 33 29/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#2B211D\]\/80{background-color:rgba(43,33,29,.8)}#agk-accueil .bg-\[\#2E9457\]{--tw-bg-opacity:1;background-color:rgb(46 148 87/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#7D5A50\]{--tw-bg-opacity:1;background-color:rgb(125 90 80/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#8A7A71\]{--tw-bg-opacity:1;background-color:rgb(138 122 113/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#B45309\]{--tw-bg-opacity:1;background-color:rgb(180 83 9/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#C8472B\]{--tw-bg-opacity:1;background-color:rgb(200 71 43/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#E8E0D9\]{--tw-bg-opacity:1;background-color:rgb(232 224 217/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#EAF5EE\]{--tw-bg-opacity:1;background-color:rgb(234 245 238/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#EEF7F1\]{--tw-bg-opacity:1;background-color:rgb(238 247 241/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#EFE8E2\]{--tw-bg-opacity:1;background-color:rgb(239 232 226/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#EFEAE6\]{--tw-bg-opacity:1;background-color:rgb(239 234 230/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#F1ECE7\]{--tw-bg-opacity:1;background-color:rgb(241 236 231/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#F4ECE6\]{--tw-bg-opacity:1;background-color:rgb(244 236 230/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#F4EFEA\]{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#FAF8F5\]{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-accueil .bg-\[\#FBEDEA\]{--tw-bg-opacity:1;background-color:rgb(251 237 234/var(--tw-bg-opacity,1))}#agk-accueil .bg-black\/50{background-color:rgba(0,0,0,.5)}#agk-accueil .bg-emerald-50{--tw-bg-opacity:1;background-color:rgb(236 253 245/var(--tw-bg-opacity,1))}#agk-accueil .bg-emerald-500{--tw-bg-opacity:1;background-color:rgb(16 185 129/var(--tw-bg-opacity,1))}#agk-accueil .bg-emerald-950\/70{background-color:rgba(2,44,34,.7)}#agk-accueil .bg-rose-50{--tw-bg-opacity:1;background-color:rgb(255 241 242/var(--tw-bg-opacity,1))}#agk-accueil .bg-rose-500{--tw-bg-opacity:1;background-color:rgb(244 63 94/var(--tw-bg-opacity,1))}#agk-accueil .bg-rose-950\/70{background-color:rgba(76,5,25,.7)}#agk-accueil .bg-slate-100{--tw-bg-opacity:1;background-color:rgb(241 245 249/var(--tw-bg-opacity,1))}#agk-accueil .bg-slate-300{--tw-bg-opacity:1;background-color:rgb(203 213 225/var(--tw-bg-opacity,1))}#agk-accueil .bg-slate-800\/80{background-color:rgba(30,41,59,.8)}#agk-accueil .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-accueil .bg-white\/10{background-color:hsla(0,0%,100%,.1)}#agk-accueil .bg-gradient-to-b{background-image:linear-gradient(to bottom,var(--tw-gradient-stops))}#agk-accueil .bg-gradient-to-t{background-image:linear-gradient(to top,var(--tw-gradient-stops))}#agk-accueil .from-\[\#2B211D\]\/60{--tw-gradient-from:rgba(43,33,29,.6) var(--tw-gradient-from-position);--tw-gradient-to:rgba(43,33,29,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#agk-accueil .from-\[\#2B211D\]\/85{--tw-gradient-from:rgba(43,33,29,.85) var(--tw-gradient-from-position);--tw-gradient-to:rgba(43,33,29,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)}#agk-accueil .via-\[\#2B211D\]\/25{--tw-gradient-to:rgba(43,33,29,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),rgba(43,33,29,.25) var(--tw-gradient-via-position),var(--tw-gradient-to)}#agk-accueil .via-\[\#3d2b26\]\/50{--tw-gradient-to:rgba(61,43,38,0) var(--tw-gradient-to-position);--tw-gradient-stops:var(--tw-gradient-from),rgba(61,43,38,.5) var(--tw-gradient-via-position),var(--tw-gradient-to)}#agk-accueil .to-\[\#2B211D\]\/90{--tw-gradient-to:rgba(43,33,29,.9) var(--tw-gradient-to-position)}#agk-accueil .to-transparent{--tw-gradient-to:transparent var(--tw-gradient-to-position)}#agk-accueil .object-cover{-o-object-fit:cover;object-fit:cover}#agk-accueil .object-center{-o-object-position:center;object-position:center}#agk-accueil .p-1{padding:.25rem}#agk-accueil .p-2{padding:.5rem}#agk-accueil .p-2\.5{padding:.625rem}#agk-accueil .p-3{padding:.75rem}#agk-accueil .p-4{padding:1rem}#agk-accueil .p-5{padding:1.25rem}#agk-accueil .p-6{padding:1.5rem}#agk-accueil .px-1{padding-left:.25rem;padding-right:.25rem}#agk-accueil .px-1\.5{padding-left:.375rem;padding-right:.375rem}#agk-accueil .px-2{padding-left:.5rem;padding-right:.5rem}#agk-accueil .px-3{padding-left:.75rem;padding-right:.75rem}#agk-accueil .px-4{padding-left:1rem;padding-right:1rem}#agk-accueil .px-5{padding-left:1.25rem;padding-right:1.25rem}#agk-accueil .px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-accueil .py-0{padding-top:0;padding-bottom:0}#agk-accueil .py-0\.5{padding-top:.125rem;padding-bottom:.125rem}#agk-accueil .py-1{padding-top:.25rem;padding-bottom:.25rem}#agk-accueil .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}#agk-accueil .py-12{padding-top:3rem;padding-bottom:3rem}#agk-accueil .py-3{padding-top:.75rem;padding-bottom:.75rem}#agk-accueil .py-5{padding-top:1.25rem;padding-bottom:1.25rem}#agk-accueil .py-8{padding-top:2rem;padding-bottom:2rem}#agk-accueil .pb-16{padding-bottom:4rem}#agk-accueil .pb-2{padding-bottom:.5rem}#agk-accueil .pb-3{padding-bottom:.75rem}#agk-accueil .pb-6{padding-bottom:1.5rem}#agk-accueil .pb-8{padding-bottom:2rem}#agk-accueil .pl-11{padding-left:2.75rem}#agk-accueil .pl-3{padding-left:.75rem}#agk-accueil .pr-1{padding-right:.25rem}#agk-accueil .pr-8{padding-right:2rem}#agk-accueil .pt-10{padding-top:2.5rem}#agk-accueil .pt-12{padding-top:3rem}#agk-accueil .pt-14{padding-top:3.5rem}#agk-accueil .pt-2{padding-top:.5rem}#agk-accueil .pt-3{padding-top:.75rem}#agk-accueil .pt-4{padding-top:1rem}#agk-accueil .pt-5{padding-top:1.25rem}#agk-accueil .text-left{text-align:left}#agk-accueil .text-center{text-align:center}#agk-accueil .text-2xl{font-size:1.5rem;line-height:2rem}#agk-accueil .text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-accueil .text-\[11px\]{font-size:11px}#agk-accueil .text-\[13px\]{font-size:13px}#agk-accueil .text-\[15px\]{font-size:15px}#agk-accueil .text-base{font-size:1rem;line-height:1.5rem}#agk-accueil .text-lg{font-size:1.125rem;line-height:1.75rem}#agk-accueil .text-sm{font-size:.875rem;line-height:1.25rem}#agk-accueil .text-xl{font-size:1.25rem;line-height:1.75rem}#agk-accueil .text-xs{font-size:.75rem;line-height:1rem}#agk-accueil .font-bold{font-weight:700}#agk-accueil .font-extrabold{font-weight:800}#agk-accueil .font-medium{font-weight:500}#agk-accueil .font-semibold{font-weight:600}#agk-accueil .uppercase{text-transform:uppercase}#agk-accueil .leading-relaxed{line-height:1.625}#agk-accueil .leading-snug{line-height:1.375}#agk-accueil .leading-tight{line-height:1.25}#agk-accueil .tracking-\[0\.12em\]{letter-spacing:.12em}#agk-accueil .tracking-tight{letter-spacing:-.025em}#agk-accueil .tracking-wider{letter-spacing:.05em}#agk-accueil .text-\[\#1E6B3E\]{--tw-text-opacity:1;color:rgb(30 107 62/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#1E7A45\]{--tw-text-opacity:1;color:rgb(30 122 69/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#2B211D\]{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#3F3430\]{--tw-text-opacity:1;color:rgb(63 52 48/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#5C4F49\]{--tw-text-opacity:1;color:rgb(92 79 73/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#5E4239\]{--tw-text-opacity:1;color:rgb(94 66 57/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#5a3f38\]{--tw-text-opacity:1;color:rgb(90 63 56/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#6B5E57\]{--tw-text-opacity:1;color:rgb(107 94 87/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#7D5A50\]{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#8A7A71\]{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#A1361F\]{--tw-text-opacity:1;color:rgb(161 54 31/var(--tw-text-opacity,1))}#agk-accueil .text-\[\#E8D5C8\]{--tw-text-opacity:1;color:rgb(232 213 200/var(--tw-text-opacity,1))}#agk-accueil .text-emerald-400{--tw-text-opacity:1;color:rgb(52 211 153/var(--tw-text-opacity,1))}#agk-accueil .text-emerald-600{--tw-text-opacity:1;color:rgb(5 150 105/var(--tw-text-opacity,1))}#agk-accueil .text-emerald-700{--tw-text-opacity:1;color:rgb(4 120 87/var(--tw-text-opacity,1))}#agk-accueil .text-rose-400{--tw-text-opacity:1;color:rgb(251 113 133/var(--tw-text-opacity,1))}#agk-accueil .text-rose-600{--tw-text-opacity:1;color:rgb(225 29 72/var(--tw-text-opacity,1))}#agk-accueil .text-rose-700{--tw-text-opacity:1;color:rgb(190 18 60/var(--tw-text-opacity,1))}#agk-accueil .text-slate-300{--tw-text-opacity:1;color:rgb(203 213 225/var(--tw-text-opacity,1))}#agk-accueil .text-slate-500{--tw-text-opacity:1;color:rgb(100 116 139/var(--tw-text-opacity,1))}#agk-accueil .text-slate-700{--tw-text-opacity:1;color:rgb(51 65 85/var(--tw-text-opacity,1))}#agk-accueil .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-accueil .text-white\/70{color:hsla(0,0%,100%,.7)}#agk-accueil .text-white\/80{color:hsla(0,0%,100%,.8)}#agk-accueil .text-white\/85{color:hsla(0,0%,100%,.85)}#agk-accueil .underline{text-decoration-line:underline}#agk-accueil .line-through{text-decoration-line:line-through}#agk-accueil .opacity-40{opacity:.4}#agk-accueil .opacity-60{opacity:.6}#agk-accueil .opacity-70{opacity:.7}#agk-accueil .shadow-\[0_20px_50px_rgba\(0\2c 0\2c 0\2c 0\.25\)\]{--tw-shadow:0 20px 50px rgba(0,0,0,.25);--tw-shadow-colored:0 20px 50px var(--tw-shadow-color)}#agk-accueil .shadow-\[0_20px_50px_rgba\(0\2c 0\2c 0\2c 0\.25\)\],#agk-accueil .shadow-sm{box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-accueil .shadow-sm{--tw-shadow:0 1px 2px 0 rgba(0,0,0,.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color)}#agk-accueil .ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-accueil .ring-emerald-500\/20{--tw-ring-color:rgba(16,185,129,.2)}#agk-accueil .ring-rose-500\/20{--tw-ring-color:rgba(244,63,94,.2)}#agk-accueil .filter{filter:var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)}#agk-accueil .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-accueil .transition-opacity{transition-property:opacity;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-accueil .duration-200{transition-duration:.2s}#agk-accueil .duration-300{transition-duration:.3s}#agk-accueil .\[scrollbar-width\:none\]{scrollbar-width:none}#agk-accueil .placeholder\:text-\[\#8A7A71\]::-moz-placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-accueil .placeholder\:text-\[\#8A7A71\]::placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-accueil .after\:absolute:after{content:var(--tw-content);position:absolute}#agk-accueil .after\:inset-0:after{content:var(--tw-content);inset:0}#agk-accueil .after\:content-\[\'\'\]:after{--tw-content:"";content:var(--tw-content)}#agk-accueil .hover\:-translate-y-0\.5:hover{--tw-translate-y:-0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-accueil .hover\:border-\[\#7D5A50\]:hover{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-accueil .hover\:border-\[\#D7C7BC\]:hover{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-accueil .hover\:bg-\[\#3d2b26\]:hover{--tw-bg-opacity:1;background-color:rgb(61 43 38/var(--tw-bg-opacity,1))}#agk-accueil .hover\:bg-\[\#6b4d44\]:hover{--tw-bg-opacity:1;background-color:rgb(107 77 68/var(--tw-bg-opacity,1))}#agk-accueil .hover\:bg-\[\#DDF0E3\]:hover{--tw-bg-opacity:1;background-color:rgb(221 240 227/var(--tw-bg-opacity,1))}#agk-accueil .hover\:bg-\[\#E9DCD2\]:hover{--tw-bg-opacity:1;background-color:rgb(233 220 210/var(--tw-bg-opacity,1))}#agk-accueil .hover\:bg-\[\#FAF8F5\]:hover{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-accueil .hover\:bg-white:hover{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-accueil .hover\:text-\[\#2B211D\]:hover{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-accueil .hover\:text-\[\#7D5A50\]:hover{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-accueil .hover\:underline:hover{text-decoration-line:underline}#agk-accueil .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.10\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.1);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-accueil .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.12\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.12);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-accueil .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.15\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.15);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-accueil .focus\:border-\[\#7D5A50\]:focus{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-accueil .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}#agk-accueil .focus\:ring-\[\#7D5A50\]:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-accueil .focus-visible\:after\:rounded-2xl:focus-visible:after{content:var(--tw-content);border-radius:1rem}#agk-accueil .focus-visible\:after\:ring-2:focus-visible:after{content:var(--tw-content);--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-accueil .focus-visible\:after\:ring-\[\#7D5A50\]:focus-visible:after{content:var(--tw-content);--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-accueil :is(.group:hover .group-hover\:scale-\[1\.04\]){--tw-scale-x:1.04;--tw-scale-y:1.04;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-accueil :is(.group:hover .group-hover\:text-\[\#7D5A50\]){--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}@media (prefers-reduced-motion:reduce){#agk-accueil .motion-reduce\:transition-none{transition-property:none}#agk-accueil .motion-reduce\:hover\:translate-y-0:hover{--tw-translate-y:0px;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}}@media (min-width:480px){#agk-accueil .min-\[480px\]\:w-auto{width:auto}}@media (min-width:640px){#agk-accueil .sm\:not-sr-only{position:static;width:auto;height:auto;padding:0;margin:0;overflow:visible;clip:auto;white-space:normal}#agk-accueil .sm\:mx-0{margin-left:0;margin-right:0}#agk-accueil .sm\:block{display:block}#agk-accueil .sm\:flex{display:flex}#agk-accueil .sm\:inline-flex{display:inline-flex}#agk-accueil .sm\:grid{display:grid}#agk-accueil .sm\:hidden{display:none}#agk-accueil .sm\:h-10{height:2.5rem}#agk-accueil .sm\:w-10{width:2.5rem}#agk-accueil .sm\:w-auto{width:auto}#agk-accueil .sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-accueil .sm\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-accueil .sm\:grid-cols-\[minmax\(0\2c 1fr\)_auto\]{grid-template-columns:minmax(0,1fr) auto}#agk-accueil .sm\:flex-row{flex-direction:row}#agk-accueil .sm\:flex-wrap{flex-wrap:wrap}#agk-accueil .sm\:items-center{align-items:center}#agk-accueil .sm\:justify-between{justify-content:space-between}#agk-accueil .sm\:gap-1\.5{gap:.375rem}#agk-accueil .sm\:gap-3{gap:.75rem}#agk-accueil .sm\:gap-4{gap:1rem}#agk-accueil .sm\:gap-5{gap:1.25rem}#agk-accueil .sm\:gap-x-8{-moz-column-gap:2rem;column-gap:2rem}#agk-accueil .sm\:overflow-visible{overflow:visible}#agk-accueil .sm\:p-10{padding:2.5rem}#agk-accueil .sm\:p-3\.5{padding:.875rem}#agk-accueil .sm\:p-4{padding:1rem}#agk-accueil .sm\:p-5{padding:1.25rem}#agk-accueil .sm\:p-6{padding:1.5rem}#agk-accueil .sm\:px-0{padding-left:0;padding-right:0}#agk-accueil .sm\:px-10{padding-left:2.5rem;padding-right:2.5rem}#agk-accueil .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-accueil .sm\:py-10{padding-top:2.5rem}#agk-accueil .sm\:pb-10,#agk-accueil .sm\:py-10{padding-bottom:2.5rem}#agk-accueil .sm\:pb-20{padding-bottom:5rem}#agk-accueil .sm\:pt-14{padding-top:3.5rem}#agk-accueil .sm\:pt-16{padding-top:4rem}#agk-accueil .sm\:pt-2\.5{padding-top:.625rem}#agk-accueil .sm\:pt-20{padding-top:5rem}#agk-accueil .sm\:text-2xl{font-size:1.5rem;line-height:2rem}#agk-accueil .sm\:text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-accueil .sm\:text-5xl{font-size:3rem;line-height:1}#agk-accueil .sm\:text-\[13px\]{font-size:13px}#agk-accueil .sm\:text-\[15px\]{font-size:15px}#agk-accueil .sm\:text-base{font-size:1rem;line-height:1.5rem}#agk-accueil .sm\:text-lg{font-size:1.125rem;line-height:1.75rem}#agk-accueil .sm\:text-sm{font-size:.875rem;line-height:1.25rem}#agk-accueil .sm\:text-xl{font-size:1.25rem;line-height:1.75rem}#agk-accueil .sm\:text-xs{font-size:.75rem;line-height:1rem}#agk-accueil .sm\:text-\[\#6B5E57\]{--tw-text-opacity:1;color:rgb(107 94 87/var(--tw-text-opacity,1))}#agk-accueil .sm\:data-\[view\=list\]\:grid-cols-1[data-view=list]{grid-template-columns:repeat(1,minmax(0,1fr))}#agk-accueil :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:min-h-0){min-height:0}#agk-accueil :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:w-56){width:14rem}#agk-accueil :is(.group\/results[data-view=list] .sm\:group-data-\[view\=list\]\/results\:flex-row){flex-direction:row}}@media (min-width:768px){#agk-accueil .md\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-accueil .md\:flex-row{flex-direction:row}#agk-accueil .md\:items-center{align-items:center}#agk-accueil .md\:justify-between{justify-content:space-between}#agk-accueil .md\:gap-8{gap:2rem}}@media (min-width:1024px){#agk-accueil .lg\:sticky{position:sticky}#agk-accueil .lg\:top-28{top:7rem}#agk-accueil .lg\:block{display:block}#agk-accueil .lg\:inline-block{display:inline-block}#agk-accueil .lg\:hidden{display:none}#agk-accueil .lg\:h-10{height:2.5rem}#agk-accueil .lg\:max-h-none{max-height:none}#agk-accueil .lg\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-accueil .lg\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}#agk-accueil .lg\:grid-cols-\[248px_minmax\(0\2c 1fr\)\]{grid-template-columns:248px minmax(0,1fr)}#agk-accueil .lg\:grid-cols-\[minmax\(0\2c 2fr\)_minmax\(0\2c 1\.1fr\)_minmax\(0\2c 1fr\)_minmax\(0\2c 1fr\)_auto\]{grid-template-columns:minmax(0,2fr) minmax(0,1.1fr) minmax(0,1fr) minmax(0,1fr) auto}#agk-accueil .lg\:gap-7{gap:1.75rem}#agk-accueil .lg\:self-start{align-self:flex-start}#agk-accueil .lg\:rounded-2xl{border-radius:1rem}#agk-accueil .lg\:border{border-width:1px}#agk-accueil .lg\:border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-accueil .lg\:border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-accueil .lg\:px-8{padding-left:2rem;padding-right:2rem}#agk-accueil .lg\:text-sm{font-size:.875rem;line-height:1.25rem}#agk-accueil :is(.group\/results[data-view=list] .lg\:group-data-\[view\=list\]\/results\:w-64){width:16rem}}@media (min-width:1280px){#agk-accueil .xl\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}#agk-accueil .xl\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}}#agk-accueil .\[\&\:\:-webkit-scrollbar\]\:hidden::-webkit-scrollbar{display:none}@endverbatim</style>

    {{-- ── 1. Bandeau de recherche ── --}}
    <section class="relative overflow-hidden bg-[#2B211D]">
        <img src="{{ asset('assets/home/agri_tracteur.jpg') }}" alt="" aria-hidden="true" fetchpriority="high"
             class="absolute inset-0 h-full w-full object-cover object-center opacity-40">
        <div class="absolute inset-0 bg-gradient-to-b from-[#2B211D]/60 via-[#3d2b26]/50 to-[#2B211D]/90"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-10 sm:px-6 sm:pb-10 sm:pt-14 lg:px-8">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#E8D5C8]">Annonces gratuites, sans commission</p>
            <h1 class="mt-2 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl">
                Agrikoom, la marketplace agricole du Sénégal
            </h1>
            <p class="mt-3 max-w-2xl text-[15px] leading-relaxed text-white/85 sm:text-lg">
                Achetez et vendez directement : matériel, bétail, céréales, légumes et intrants.
            </p>

            <form method="GET" action="{{ route('listings.index') }}#categories"
                  class="mt-6 grid gap-2 rounded-2xl bg-white p-2 shadow-[0_20px_50px_rgba(0,0,0,0.25)] sm:grid-cols-[minmax(0,1fr)_auto] lg:grid-cols-[minmax(0,2fr)_minmax(0,1.1fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
                <div class="relative">
                    <label for="search-input" class="sr-only">Mot-clé ou produit</label>
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input id="search-input" name="search" type="search" value="{{ request('search') }}"
                           placeholder="Tracteur, motopompe, riz, mouton, oignons…"
                           class="{{ $heroField }} border-transparent pl-11 placeholder:text-[#8A7A71] lg:border-[#E1D7CF]">
                </div>
                <div class="hidden lg:block">
                    <label for="search-category" class="sr-only">Catégorie</label>
                    <select id="search-category" name="category" class="{{ $heroField }}">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categoryTiles as $cat)
                            <option value="{{ $cat->id }}" @selected((string) request('category') === (string) $cat->id)>{{ $catLabel($cat->name) }} ({{ $cat->active_listings_count }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="hidden lg:block">
                    <label for="search-location" class="sr-only">Région ou ville</label>
                    <input id="search-location" name="location" type="text" value="{{ request('location') }}" placeholder="Région ou ville"
                           class="{{ $heroField }} placeholder:text-[#8A7A71]">
                </div>
                <div class="hidden lg:block">
                    <label for="search-type" class="sr-only">Type d'annonce</label>
                    <select id="search-type" name="type" class="{{ $heroField }}">
                        <option value="">Offres et demandes</option>
                        <option value="offer" @selected(request('type') === 'offer')>Offres de vente</option>
                        <option value="request" @selected(request('type') === 'request')>Demandes d'achat</option>
                    </select>
                </div>
                <button type="submit" class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#7D5A50] px-6 text-[15px] font-bold text-white transition hover:bg-[#6b4d44]">
                    Rechercher
                </button>
            </form>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-[13px]">
                <span class="font-semibold text-white/70">Recherches fréquentes :</span>
                @foreach (['Tracteur' => 'Tracteurs', 'Motopompe' => 'Motopompes', 'Riz' => 'Riz de la vallée', 'Mouton' => 'Moutons', 'Oignons' => 'Oignons', 'Engrais' => 'Engrais'] as $q => $label)
                    <a href="{{ route('listings.index', ['search' => $q]) }}#categories"
                       class="rounded-full border border-white/25 bg-white/10 px-3 py-1 font-semibold text-white transition hover:bg-white hover:text-[#2B211D]">{{ $label }}</a>
                @endforeach
            </div>

            <ul class="mt-8 grid grid-cols-2 gap-x-6 gap-y-3 border-t border-white/15 pt-5 text-[13px] text-white/85 sm:flex sm:flex-wrap sm:gap-x-8">
                <li class="flex items-center gap-2"><strong class="text-base font-extrabold text-white">{{ number_format($stats['active'] ?? 0, 0, ',', ' ') }}</strong> annonces actives</li>
                <li class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0 text-[#E8D5C8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Vente directe, sans commission</li>
                <li class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0 text-[#E8D5C8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Contact WhatsApp et téléphone</li>
                <li class="flex items-center gap-2"><svg class="h-4 w-4 shrink-0 text-[#E8D5C8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Publication gratuite</li>
            </ul>
        </div>
    </section>

    {{-- ── 2. Catégories ── --}}
    @if ($categoryTiles->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 sm:pt-14 lg:px-8" aria-labelledby="home-cats">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Catégories</p>
                    <h2 id="home-cats" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Parcourir par catégorie</h2>
                </div>
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline">
                    Tous les produits
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                @foreach ($categoryTiles as $categoryTile)
                    <a href="{{ route('products.index', ['category' => $categoryTile->slug ?: $categoryTile->id]) }}"
                       class="group relative block aspect-[4/3] overflow-hidden rounded-2xl bg-[#E8E0D9] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_10px_24px_rgba(43,33,29,0.15)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                        <img loading="lazy" decoding="async" src="{{ $categoryTile->image_url }}" alt=""
                             onerror="this.onerror=null;this.src='{{ asset('assets/home/prod_legumes.jpg') }}';"
                             class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-[1.04] motion-reduce:transition-none">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#2B211D]/85 via-[#2B211D]/25 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-3 sm:p-4">
                            <h3 class="text-[15px] font-extrabold leading-tight text-white sm:text-base">{{ $catLabel($categoryTile->name) }}</h3>
                            <p class="mt-0.5 text-xs font-semibold text-white/80">{{ $categoryTile->active_listings_count }} annonce{{ $categoryTile->active_listings_count > 1 ? 's' : '' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── 2 bis. Les moins chers du marché (calculés par App\Support\BestDeals) ── --}}
    @if ($bestDeals->isNotEmpty())
        <style>
            #agk-deals .agk-rail{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x proximity;scrollbar-width:none;padding:4px 2px 8px}
            #agk-deals .agk-rail::-webkit-scrollbar{display:none}
            #agk-deals .agk-rail>li{flex:0 0 200px;scroll-snap-align:start;display:flex}
            #agk-deals .agk-deal{width:100%;color:inherit;text-decoration:none}
            #agk-deals .agk-deal:hover,#agk-deals .agk-deal:focus-visible{border-color:#7D5A50}
            #agk-deals .agk-arrows{display:none;gap:8px}
            #agk-deals .agk-arrows button{display:grid;place-items:center;width:44px;height:44px;border:1px solid #E1D7CF;border-radius:999px;background:#fff;color:#7D5A50}
            #agk-deals .agk-arrows button:hover{border-color:#7D5A50}
            #agk-deals .agk-arrows button:disabled{opacity:.35;cursor:default}
            @media (min-width:640px){#agk-deals .agk-rail{gap:16px}#agk-deals .agk-rail>li{flex-basis:248px}#agk-deals .agk-arrows.on{display:flex}}
        </style>
        <section id="agk-deals" class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 sm:pt-16 lg:px-8" aria-labelledby="home-deals">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Bons prix</p>
                    <h2 id="home-deals" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Les moins chers du marché</h2>
                    <p class="mt-2 max-w-2xl text-[15px] leading-relaxed text-[#5C4F49]">Pour chaque produit, l'offre la moins chère comparée à la moyenne des autres annonces Agrikoom.</p>
                </div>
                <div class="agk-arrows">
                    <button type="button" class="agk-stop" aria-label="Arrêter le défilement"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 5v14M16 5v14"/></svg></button>
                    <button type="button" data-sens="-1" aria-label="Offres précédentes"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg></button>
                    <button type="button" data-sens="1" aria-label="Offres suivantes"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>
                </div>
            </div>
            <ul class="agk-rail mt-5">
                @foreach ($bestDeals as $deal)
                    @php $dealPhoto = $deal->listing->photos->first(); @endphp
                    <li>
                        <a href="{{ route('listings.show', $deal->listing) }}" class="agk-deal flex flex-col overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white">
                            <div class="relative aspect-[4/3] shrink-0 overflow-hidden bg-[#E8E0D9]">
                                @if ($dealPhoto)
                                    <img loading="lazy" decoding="async" src="{{ \Illuminate\Support\Facades\Storage::url($dealPhoto->path) }}" alt="" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">
                                @endif
                                <span class="absolute left-2 top-2 rounded-md bg-[#EAF5EE] px-2 py-0.5 text-xs font-bold text-[#1E6B3E]">−{{ $deal->percent }} %</span>
                            </div>
                            <div class="flex flex-1 flex-col p-4">
                                <p class="text-lg font-extrabold tracking-tight">{{ number_format((float) $deal->listing->price, 0, ',', ' ') }} FCFA <span class="text-xs font-semibold text-[#6B5E57]">/ {{ $deal->listing->unit }}</span></p>
                                <p class="text-xs text-[#6B5E57]">Moyenne des autres : {{ number_format($deal->average, 0, ',', ' ') }} F/{{ $deal->unit }}</p>
                                <h3 class="mt-2 line-clamp-2 text-sm font-bold">{{ $deal->listing->title }}</h3>
                                @if ($deal->listing->location)<p class="mt-1 truncate text-xs text-[#6B5E57]">{{ $deal->listing->location }}</p>@endif
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <script>
                (function () {
                    var bloc = document.getElementById('agk-deals'), rail = bloc.querySelector('.agk-rail'), zone = bloc.querySelector('.agk-arrows'), b = zone.querySelectorAll('[data-sens]'), stop = zone.querySelector('.agk-stop');
                    var calme = matchMedia('(prefers-reduced-motion: reduce)').matches, n = rail.children.length, tour = 0, pos = 0, avant = 0, attente = 0, survol = false, arret = false, visible = true;
                    // Défilement lent et sans fin : la rangée est doublée, puis on revient au début sans que cela se voie.
                    if (!calme) [].slice.call(rail.children).forEach(function (li) {
                        var c = li.cloneNode(true);
                        c.setAttribute('aria-hidden', 'true');
                        c.querySelector('a').tabIndex = -1;
                        rail.appendChild(c);
                    });
                    function mesure() {
                        if (!calme) {
                            for (var i = n; i < 2 * n; i++) rail.children[i].style.display = '';
                            tour = rail.children[n].offsetLeft - rail.children[0].offsetLeft;
                            if (tour < rail.clientWidth) { tour = 0; for (i = n; i < 2 * n; i++) rail.children[i].style.display = 'none'; }
                        }
                        rail.style.scrollSnapType = tour ? 'none' : '';
                        stop.style.display = tour ? '' : 'none';
                        etat();
                    }
                    function etat() {
                        var max = rail.scrollWidth - rail.clientWidth;
                        zone.classList.toggle('on', max > 8);
                        b[0].disabled = !tour && rail.scrollLeft < 8;
                        b[1].disabled = !tour && rail.scrollLeft > max - 8;
                    }
                    function pause() { attente = performance.now() + 3000; }
                    function avance(t) {
                        var dt = Math.min(t - avant, 50); avant = t;
                        if (tour && visible && !survol && !arret && t > attente && !rail.contains(document.activeElement)) {
                            if (Math.abs(rail.scrollLeft - pos) > 2) pos = rail.scrollLeft;
                            pos += dt * 0.025;
                            if (pos >= tour) pos -= tour;
                            rail.scrollLeft = pos;
                        }
                        requestAnimationFrame(avance);
                    }
                    b.forEach(function (x) {
                        x.addEventListener('click', function () {
                            var pas = x.dataset.sens * rail.clientWidth * 0.8;
                            pause();
                            if (tour && pas < 0 && rail.scrollLeft < -pas) rail.scrollLeft += tour;
                            if (tour && pas > 0 && rail.scrollLeft >= tour) rail.scrollLeft -= tour;
                            rail.scrollBy({ left: pas, behavior: calme ? 'auto' : 'smooth' });
                        });
                    });
                    stop.addEventListener('click', function () {
                        arret = !arret;
                        stop.setAttribute('aria-label', arret ? 'Reprendre le défilement' : 'Arrêter le défilement');
                        stop.querySelector('path').setAttribute('d', arret ? 'M8 5l11 7-11 7z' : 'M8 5v14M16 5v14');
                    });
                    rail.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') survol = true; });
                    rail.addEventListener('pointerleave', function () { survol = false; });
                    ['touchstart', 'touchmove', 'touchend', 'wheel'].forEach(function (k) { rail.addEventListener(k, pause, { passive: true }); });
                    rail.addEventListener('scroll', etat, { passive: true });
                    addEventListener('resize', mesure);
                    if (window.IntersectionObserver) new IntersectionObserver(function (e) { visible = e[e.length - 1].isIntersecting; }).observe(rail);
                    mesure();
                    if (!calme) requestAnimationFrame(avance);
                })();
            </script>
        </section>
    @endif

    {{-- ── 2 ter. Blog et conseils ── --}}
    @if (($latestArticles ?? collect())->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 sm:pt-16 lg:px-8" aria-labelledby="home-blog">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Blog et conseils</p>
                    <h2 id="home-blog" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Guides pour réussir vos productions</h2>
                </div>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline">
                    Tout le blog
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="-mx-4 mt-5 flex gap-4 overflow-x-auto px-4 pb-2 [scrollbar-width:none] sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 lg:grid-cols-3">
                @foreach ($latestArticles as $art)
                    <a href="{{ route('blog.show', $art->slug) }}" class="group flex w-[270px] shrink-0 flex-col overflow-hidden rounded-2xl sm:w-auto border border-[#E8E0D9] bg-white transition hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.12)] motion-reduce:hover:translate-y-0">
                        <div class="aspect-[16/9] overflow-hidden bg-[#F1ECE7]">
                            <img loading="lazy" decoding="async" src="{{ $art->image_url }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04] motion-reduce:transition-none">
                        </div>
                        <div class="flex flex-1 flex-col p-4 sm:p-5">
                            <p class="text-xs font-bold text-[#7D5A50]">{{ $art->category }}</p>
                            <h3 class="mt-1 line-clamp-2 text-base font-bold leading-snug group-hover:text-[#7D5A50]">{{ $art->title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#5C4F49]">{{ $art->excerpt }}</p>
                            <p class="mt-auto pt-3 text-xs text-[#6B5E57]">{{ $art->reading_time }} min de lecture @if ($art->published_at)· {{ $art->published_at->translatedFormat('j M Y') }}@endif</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── 3. Annonces (Livewire) ── --}}
    <section id="categories" class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 sm:pt-16 lg:px-8" style="scroll-margin-top: 110px;">
        @if (session('status'))
            <div class="mb-5 rounded-xl border border-[#7D5A50]/20 bg-[#F4ECE6] px-4 py-3 text-sm font-semibold text-[#5a3f38]">
                {{ session('status') }}
            </div>
        @endif

        <livewire:listing-search />
    </section>

    {{-- ── 4. Comment ça marche ── --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 sm:pt-20 lg:px-8" aria-labelledby="home-how">
        <div class="rounded-3xl border border-[#E8E0D9] bg-white p-6 sm:p-10">
            <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Comment ça marche</p>
            <h2 id="home-how" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Acheteurs et vendeurs en direct</h2>
            <p class="mt-2 max-w-2xl text-[15px] leading-relaxed text-[#5C4F49]">Agrikoom est une plateforme agricole sénégalaise. Producteurs, éleveurs et commerçants y publient gratuitement leurs annonces, et les acheteurs les contactent directement, sans commission. <a href="{{ route('about') }}" class="font-bold text-[#7D5A50] underline">Qui sommes-nous ?</a></p>
            <ol class="mt-7 grid gap-6 md:grid-cols-3 md:gap-8">
                <li class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2B211D] text-base font-extrabold text-white">1</span>
                    <div><h3 class="text-base font-bold">Cherchez un produit</h3><p class="mt-1 text-sm leading-relaxed text-[#5C4F49]">Par mot-clé, catégorie ou région : céréales, légumes, bétail, intrants, matériel.</p></div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2B211D] text-base font-extrabold text-white">2</span>
                    <div><h3 class="text-base font-bold">Contactez le vendeur</h3><p class="mt-1 text-sm leading-relaxed text-[#5C4F49]">Directement sur WhatsApp ou par téléphone, depuis la fiche de l'annonce.</p></div>
                </li>
                <li class="flex gap-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2B211D] text-base font-extrabold text-white">3</span>
                    <div><h3 class="text-base font-bold">Concluez en direct</h3><p class="mt-1 text-sm leading-relaxed text-[#5C4F49]">Vérifiez la marchandise sur place avant de payer. Vous vendez ? <a href="{{ route('listings.create') }}" class="font-bold text-[#7D5A50] underline">Publiez gratuitement</a>.</p></div>
                </li>
            </ol>
        </div>
    </section>

    {{-- ── Application mobile ── --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 sm:pt-20 lg:px-8">@include('application._bloc')</section>

    {{-- ── 5. Prix du marché ── --}}
    @php
        $pricesList = ($marketPrices ?? collect())->isNotEmpty() ? $marketPrices : collect([
            (object) [
                'id' => 1,
                'product_name' => 'Riz paddy / blanc',
                'ticker_display' => 'SEN-RIZ',
                'category' => 'Céréales',
                'price_range' => '17 500 – 19 000 FCFA',
                'previous_price' => '18 200 – 19 800 FCFA',
                'change_percent' => -3.50,
                'formatted_change' => '-3,5%',
                'bourse_percent_display' => '-3.50 %',
                'bourse_percent_text_color' => 'text-emerald-600 font-extrabold',
                'bourse_stripe_color' => 'bg-emerald-500',
                'bourse_square_color' => '#1e3a8a',
                'bourse_badge_classes' => 'bg-emerald-50 text-emerald-700 border-emerald-300 ring-1 ring-emerald-500/20',
                'bourse_dark_classes' => 'text-emerald-400 bg-emerald-950/70 border border-emerald-500/30',
                'bourse_arrow' => '▼',
                'is_cheaper' => true,
                'is_more_expensive' => false,
                'icon_emoji' => '🌾',
                'unit' => 'Sac de 50 kg',
                'location' => 'Vallée du fleuve (Saint-Louis)',
                'notes' => 'Riz blanc brisé et paddy bord-champ',
                'trend_label' => 'Moins cher',
            ],
            (object) [
                'id' => 2,
                'product_name' => 'Oignon local',
                'ticker_display' => 'SEN-OIGN',
                'category' => 'Légumes & Maraîchage',
                'price_range' => '12 000 – 13 500 FCFA',
                'previous_price' => '11 000 – 12 200 FCFA',
                'change_percent' => 8.20,
                'formatted_change' => '+8,2%',
                'bourse_percent_display' => '+8.20 %',
                'bourse_percent_text_color' => 'text-rose-600 font-extrabold',
                'bourse_stripe_color' => 'bg-rose-500',
                'bourse_square_color' => '#d97706',
                'bourse_badge_classes' => 'bg-rose-50 text-rose-700 border-rose-300 ring-1 ring-rose-500/20',
                'bourse_dark_classes' => 'text-rose-400 bg-rose-950/70 border border-rose-500/30',
                'bourse_arrow' => '▲',
                'is_cheaper' => false,
                'is_more_expensive' => true,
                'icon_emoji' => '🧅',
                'unit' => 'Sac de 25 kg',
                'location' => 'Zone des Niayes (Thiès, Potou)',
                'notes' => 'Oignon violet et jaune séché',
                'trend_label' => 'Plus cher',
            ],
            (object) [
                'id' => 3,
                'product_name' => 'Prestation de labour',
                'ticker_display' => 'SEN-LABR',
                'category' => 'Matériel & Services',
                'price_range' => '25 000 – 30 000 FCFA',
                'previous_price' => '25 000 – 30 000 FCFA',
                'change_percent' => 0.00,
                'formatted_change' => '0,0%',
                'bourse_percent_display' => '0.00 %',
                'bourse_percent_text_color' => 'text-slate-500 font-semibold',
                'bourse_stripe_color' => 'bg-slate-300',
                'bourse_square_color' => '#0d9488',
                'bourse_badge_classes' => 'bg-slate-100 text-slate-700 border-slate-300',
                'bourse_dark_classes' => 'text-slate-300 bg-slate-800/80 border border-slate-700',
                'bourse_arrow' => '=',
                'is_cheaper' => false,
                'is_more_expensive' => false,
                'icon_emoji' => '🚜',
                'unit' => 'Tarif par hectare',
                'location' => 'Toutes zones agricoles',
                'notes' => 'Tracteur + chauffeur + carburant',
                'trend_label' => 'Stable',
            ],
            (object) [
                'id' => 4,
                'product_name' => 'Bélier de race',
                'ticker_display' => 'SEN-BLIR',
                'category' => 'Élevage & Bétail',
                'price_range' => '160 000 – 780 000 FCFA',
                'previous_price' => '150 000 – 740 000 FCFA',
                'change_percent' => 5.40,
                'formatted_change' => '+5,4%',
                'bourse_percent_display' => '+5.40 %',
                'bourse_percent_text_color' => 'text-rose-600 font-extrabold',
                'bourse_stripe_color' => 'bg-rose-500',
                'bourse_square_color' => '#dc2626',
                'bourse_badge_classes' => 'bg-rose-50 text-rose-700 border-rose-300 ring-1 ring-rose-500/20',
                'bourse_dark_classes' => 'text-rose-400 bg-rose-950/70 border border-rose-500/30',
                'bourse_arrow' => '▲',
                'is_cheaper' => false,
                'is_more_expensive' => true,
                'icon_emoji' => '🐑',
                'unit' => 'Par tête',
                'location' => 'Dakar, Thiès, Louga, Kaolack',
                'notes' => 'Ladoum / Touabire selon gabarit',
                'trend_label' => 'Plus cher',
            ],
            (object) [
                'id' => 5,
                'product_name' => 'Maïs local grain',
                'ticker_display' => 'SEN-MAIS',
                'category' => 'Céréales',
                'price_range' => '13 500 – 15 500 FCFA',
                'previous_price' => '13 500 – 15 500 FCFA',
                'change_percent' => 0.00,
                'formatted_change' => '0,0%',
                'bourse_percent_display' => '0.00 %',
                'bourse_percent_text_color' => 'text-slate-500 font-semibold',
                'bourse_stripe_color' => 'bg-slate-300',
                'bourse_square_color' => '#6366f1',
                'bourse_badge_classes' => 'bg-slate-100 text-slate-700 border-slate-300',
                'bourse_dark_classes' => 'text-slate-300 bg-slate-800/80 border border-slate-700',
                'bourse_arrow' => '=',
                'is_cheaper' => false,
                'is_more_expensive' => false,
                'icon_emoji' => '🌽',
                'unit' => 'Sac de 50 kg',
                'location' => 'Kaolack & Nioro',
                'notes' => 'Maïs jaune de qualité supérieure',
                'trend_label' => 'Stable',
            ],
            (object) [
                'id' => 6,
                'product_name' => 'Pomme de terre locale',
                'ticker_display' => 'SEN-PDTR',
                'category' => 'Légumes & Maraîchage',
                'price_range' => '11 500 – 13 000 FCFA',
                'previous_price' => '12 500 – 14 000 FCFA',
                'change_percent' => -6.50,
                'formatted_change' => '-6,5%',
                'bourse_percent_display' => '-6.50 %',
                'bourse_percent_text_color' => 'text-emerald-600 font-extrabold',
                'bourse_stripe_color' => 'bg-emerald-500',
                'bourse_square_color' => '#0284c7',
                'bourse_badge_classes' => 'bg-emerald-50 text-emerald-700 border-emerald-300 ring-1 ring-emerald-500/20',
                'bourse_dark_classes' => 'text-emerald-400 bg-emerald-950/70 border border-emerald-500/30',
                'bourse_arrow' => '▼',
                'is_cheaper' => true,
                'is_more_expensive' => false,
                'icon_emoji' => '🥔',
                'unit' => 'Sac de 25 kg',
                'location' => 'Zone des Niayes (Mboro, Kayar)',
                'notes' => 'Calibre moyen et gros',
                'trend_label' => 'Moins cher',
            ],
            (object) [
                'id' => 7,
                'product_name' => 'Arachide décortiquée',
                'ticker_display' => 'SEN-ARAC',
                'category' => 'Céréales & Oléagineux',
                'price_range' => '27 500 – 30 000 FCFA',
                'previous_price' => '28 800 – 31 500 FCFA',
                'change_percent' => -4.20,
                'formatted_change' => '-4,2%',
                'bourse_percent_display' => '-4.20 %',
                'bourse_percent_text_color' => 'text-emerald-600 font-extrabold',
                'bourse_stripe_color' => 'bg-emerald-500',
                'bourse_square_color' => '#64748b',
                'bourse_badge_classes' => 'bg-emerald-50 text-emerald-700 border-emerald-300 ring-1 ring-emerald-500/20',
                'bourse_dark_classes' => 'text-emerald-400 bg-emerald-950/70 border border-emerald-500/30',
                'bourse_arrow' => '▼',
                'is_cheaper' => true,
                'is_more_expensive' => false,
                'icon_emoji' => '🥜',
                'unit' => 'Sac de 50 kg',
                'location' => 'Bassin arachidier (Kaolack)',
                'notes' => 'Graines saines et triées',
                'trend_label' => 'Moins cher',
            ],
            (object) [
                'id' => 8,
                'product_name' => 'Tomate fraîche de table',
                'ticker_display' => 'SEN-TOMA',
                'category' => 'Légumes & Maraîchage',
                'price_range' => '8 500 – 10 500 FCFA',
                'previous_price' => '7 500 – 9 200 FCFA',
                'change_percent' => 12.50,
                'formatted_change' => '+12,5%',
                'bourse_percent_display' => '+12.50 %',
                'bourse_percent_text_color' => 'text-rose-600 font-extrabold',
                'bourse_stripe_color' => 'bg-rose-500',
                'bourse_square_color' => '#334155',
                'bourse_badge_classes' => 'bg-rose-50 text-rose-700 border-rose-300 ring-1 ring-rose-500/20',
                'bourse_dark_classes' => 'text-rose-400 bg-rose-950/70 border border-rose-500/30',
                'bourse_arrow' => '▲',
                'is_cheaper' => false,
                'is_more_expensive' => true,
                'icon_emoji' => '🍅',
                'unit' => 'Caisse de 20 kg',
                'location' => 'Niayes & Vallée du fleuve',
                'notes' => 'Forte demande marché urbain',
                'trend_label' => 'Plus cher',
            ],
        ]);
        $distinctCategories = $pricesList->pluck('category')->filter()->unique()->values();
        $cheaperCount = $pricesList->where('is_cheaper', true)->count();
        $expensiveCount = $pricesList->where('is_more_expensive', true)->count();
        $stableCount = max(0, $pricesList->count() - $cheaperCount - $expensiveCount);
    @endphp

    @if ($pricesList->isNotEmpty())
        <section id="mercuriale" class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 sm:pt-20 lg:px-8" x-data="{ activeCategory: 'all' }" aria-labelledby="home-prices">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Prix du marché</p>
                    <h2 id="home-prices" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Cours indicatifs des marchés locaux</h2>
                    <p class="mt-2 max-w-2xl text-[15px] leading-relaxed text-[#5C4F49]">
                        Fourchettes calculées à partir des prix publiés dans les annonces Agrikoom.
                        @if (!empty($marketPricesLastUpdated))
                            <span class="whitespace-nowrap text-[#6B5E57]">Actualisé {{ \Carbon\Carbon::parse($marketPricesLastUpdated)->diffForHumans() }}.</span>
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[13px] font-semibold">
                    @if ($cheaperCount)<span class="inline-flex items-center gap-1.5 rounded-full bg-[#EAF5EE] px-3 py-1 text-[#1E6B3E]"><span class="h-2 w-2 rounded-full bg-[#2E9457]"></span>{{ $cheaperCount }} en baisse</span>@endif
                    @if ($expensiveCount)<span class="inline-flex items-center gap-1.5 rounded-full bg-[#FBEDEA] px-3 py-1 text-[#A1361F]"><span class="h-2 w-2 rounded-full bg-[#C8472B]"></span>{{ $expensiveCount }} en hausse</span>@endif
                    @if ($stableCount)<span class="inline-flex items-center gap-1.5 rounded-full bg-[#EFEAE6] px-3 py-1 text-[#5C4F49]"><span class="h-2 w-2 rounded-full bg-[#8A7A71]"></span>{{ $stableCount }} stable{{ $stableCount > 1 ? 's' : '' }}</span>@endif
                    @auth
                        @if (Auth::user()->is_admin)
                            <a href="{{ route('admin.mercuriale.index') }}" class="inline-flex h-9 items-center rounded-lg bg-[#2B211D] px-3 text-[13px] font-bold text-white hover:bg-[#3d2b26]">Gérer les prix</a>
                        @endif
                    @endauth
                </div>
            </div>

            @if ($distinctCategories->count() > 1)
                <div class="-mx-4 mt-5 flex gap-2 overflow-x-auto px-4 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0">
                    <button type="button" @click="activeCategory = 'all'"
                            :class="activeCategory === 'all' ? 'bg-[#2B211D] text-white font-bold' : 'bg-white border border-[#E1D7CF] font-semibold hover:border-[#7D5A50]'"
                            class="h-9 shrink-0 rounded-full px-4 text-sm transition">Tous ({{ $pricesList->count() }})</button>
                    @foreach ($distinctCategories as $catName)
                        <button type="button" @click="activeCategory = @js($catName)"
                                :class="activeCategory === @js($catName) ? 'bg-[#2B211D] text-white font-bold' : 'bg-white border border-[#E1D7CF] font-semibold hover:border-[#7D5A50]'"
                                class="h-9 shrink-0 rounded-full px-4 text-sm transition">{{ $catName }}</button>
                    @endforeach
                </div>
            @endif

            <div class="-mx-4 mt-5 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-2 [scrollbar-width:none] sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-4 sm:overflow-visible sm:px-0 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($pricesList as $priceItem)
                    @php
                        $down = (bool) $priceItem->is_cheaper;
                        $up = (bool) $priceItem->is_more_expensive;
                        $searchWord = explode(' ', $priceItem->product_name)[0];
                    @endphp
                    <article x-show="activeCategory === 'all' || activeCategory === @js($priceItem->category)"
                             class="flex w-[270px] shrink-0 snap-start flex-col rounded-2xl border border-[#E8E0D9] bg-white p-4 sm:w-auto">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-bold">{{ $priceItem->product_name }}</h3>
                                <p class="truncate text-xs text-[#6B5E57]">{{ $priceItem->category }}@if ($priceItem->location) · {{ $priceItem->location }}@endif</p>
                            </div>
                            <span @class([
                                'relative inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-0.5 text-xs font-bold',
                                'bg-[#EAF5EE] text-[#1E6B3E]' => $down,
                                'bg-[#FBEDEA] text-[#A1361F]' => $up,
                                'bg-[#EFEAE6] text-[#5C4F49]' => !$down && !$up,
                            ])>
                                <span aria-hidden="true">{{ $down ? '↓' : ($up ? '↑' : '=') }}</span>{{ $priceItem->bourse_percent_display }}
                                <span class="sr-only">{{ $down ? 'en baisse' : ($up ? 'en hausse' : 'stable') }}</span>
                            </span>
                        </div>
                        <p class="mt-4 text-lg font-extrabold tracking-tight">{{ $priceItem->price_range }}</p>
                        <p class="text-xs text-[#6B5E57]">
                            @if ($priceItem->unit){{ $priceItem->unit }}@endif
                            @if ($priceItem->previous_price)<span class="block">Avant : <span class="line-through">{{ $priceItem->previous_price }}</span></span>@endif
                        </p>
                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#EFE8E2] pt-3">
                            <a href="{{ route('listings.index', ['search' => $searchWord]) }}#categories" class="text-sm font-bold text-[#7D5A50] hover:underline">Voir les offres →</a>
                            @auth
                                @if (Auth::user()->is_admin && isset($priceItem->id))
                                    <a href="{{ route('admin.mercuriale.edit', $priceItem->id) }}" class="text-xs font-semibold text-[#6B5E57] hover:text-[#7D5A50]">Modifier</a>
                                @endif
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4 flex flex-col gap-2 rounded-2xl bg-[#F4EFEA] px-4 py-3 text-[13px] leading-relaxed text-[#5C4F49] sm:flex-row sm:items-center sm:justify-between">
                <p>Cours indicatifs : les transactions se concluent de gré à gré entre producteurs et acheteurs. <a href="{{ route('prices.index') }}" class="font-bold text-[#7D5A50] hover:underline">Tous les prix et la méthode</a></p>
                <a href="{{ route('listings.create') }}" class="shrink-0 font-bold text-[#7D5A50] hover:underline">Publier une offre à ce cours →</a>
            </div>
        </section>
    @endif

    {{-- ── 6. Emplois agricoles ── --}}
    @if (($jobOffers ?? collect())->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 sm:pt-20 lg:px-8" aria-labelledby="home-jobs">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">Emploi agricole</p>
                    <h2 id="home-jobs" class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Offres d'emploi et recrutements</h2>
                    <p class="mt-1 text-sm text-[#5C4F49]">{{ number_format($jobOfferCount ?? 0, 0, ',', ' ') }} poste{{ ($jobOfferCount ?? 0) > 1 ? 's' : '' }} actuellement ouvert{{ ($jobOfferCount ?? 0) > 1 ? 's' : '' }}</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline">
                    Toutes les offres
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-4">
                @foreach ($jobOffers as $job)
                    <a href="{{ route('jobs.show', $job) }}" class="group flex flex-col rounded-2xl border border-[#E8E0D9] bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.10)] motion-reduce:hover:translate-y-0">
                        <h3 class="line-clamp-2 min-h-[2.75em] text-[15px] font-bold leading-snug group-hover:text-[#7D5A50]">{{ $job->title }}</h3>
                        <p class="mt-2 truncate text-sm text-[#3F3430]">{{ $job->company ?? 'Exploitation agricole' }}</p>
                        <div class="mt-3 flex items-center justify-between gap-2 border-t border-[#EFE8E2] pt-3 text-xs text-[#6B5E57]">
                            <span class="truncate">{{ $job->location ?? 'Sénégal' }}@if ((int) $job->views_count > 10) · {{ number_format((int) $job->views_count, 0, ',', ' ') }} vue{{ $job->views_count > 1 ? 's' : '' }}@endif</span>
                            @if ($job->deadline)
                                <span class="shrink-0 rounded-md bg-[#F4ECE6] px-2 py-0.5 font-semibold text-[#7D5A50]">Jusqu'au {{ $job->deadline->format('d/m') }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── 7. Appel à publier ── --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 sm:pt-20 lg:px-8">
        <div class="flex flex-col gap-5 rounded-3xl bg-[#7D5A50] px-6 py-8 text-white sm:px-10 sm:py-10 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-white sm:text-2xl">Vous vendez du matériel, du bétail ou une récolte ?</h2>
                <p class="mt-2 max-w-2xl text-[15px] leading-relaxed text-white/85">Publiez gratuitement votre annonce et entrez en relation directe avec les acheteurs et professionnels du Sénégal.</p>
            </div>
            <a href="{{ route('listings.create') }}" class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-6 text-[15px] font-bold text-[#7D5A50] transition hover:bg-[#FAF8F5]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Publier une annonce gratuite
            </a>
        </div>
    </section>

    <div class="pb-16 sm:pb-20"></div>

    </div>
</x-app-layout>
