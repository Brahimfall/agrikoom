<x-app-layout
    :title="$job->title . ($job->company ? ' — ' . $job->company : '') . ' | Emploi Agrikoom'"
    :description="\Illuminate\Support\Str::limit(strip_tags((string) $job->summary), 155)"
    :canonical="route('jobs.show', $job)"
>
    <x-slot name="head">
        <script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::jobSchema($job)) !!}</script>
    </x-slot>
    @php
        $deadlineDays = $job->deadline ? (int) now()->startOfDay()->diffInDays($job->deadline->copy()->startOfDay(), false) : null;
        $initial = mb_strtoupper(mb_substr(trim((string) ($job->company ?: $job->title)), 0, 1));
        $mailto = $job->apply_email ? 'mailto:'.$job->apply_email.'?subject='.rawurlencode('Candidature - '.$job->title) : null;
        $shareText = rawurlencode($job->title.($job->company ? ' — '.$job->company : '').' : '.route('jobs.show', $job));
    @endphp

    <div id="agk-emplois" class="bg-[#FAF8F5] text-[#2B211D]">
    <style>@verbatim#agk-emplois .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}#agk-emplois .pointer-events-none{pointer-events:none}#agk-emplois .fixed{position:fixed}#agk-emplois .absolute{position:absolute}#agk-emplois .relative{position:relative}#agk-emplois .inset-x-0{left:0;right:0}#agk-emplois .bottom-0{bottom:0}#agk-emplois .left-3\.5{left:.875rem}#agk-emplois .top-1\/2{top:50%}#agk-emplois .z-10{z-index:10}#agk-emplois .z-40{z-index:40}#agk-emplois .mx-auto{margin-left:auto;margin-right:auto}#agk-emplois .-mb-px{margin-bottom:-1px}#agk-emplois .ml-1{margin-left:.25rem}#agk-emplois .mr-1{margin-right:.25rem}#agk-emplois .mt-0\.5{margin-top:.125rem}#agk-emplois .mt-1{margin-top:.25rem}#agk-emplois .mt-12{margin-top:3rem}#agk-emplois .mt-2{margin-top:.5rem}#agk-emplois .mt-3{margin-top:.75rem}#agk-emplois .mt-4{margin-top:1rem}#agk-emplois .mt-5{margin-top:1.25rem}#agk-emplois .mt-6{margin-top:1.5rem}#agk-emplois .mt-8{margin-top:2rem}#agk-emplois .mt-auto{margin-top:auto}#agk-emplois .line-clamp-2{-webkit-line-clamp:2}#agk-emplois .line-clamp-2,#agk-emplois .line-clamp-3{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical}#agk-emplois .line-clamp-3{-webkit-line-clamp:3}#agk-emplois .block{display:block}#agk-emplois .flex{display:flex}#agk-emplois .inline-flex{display:inline-flex}#agk-emplois .grid{display:grid}#agk-emplois .aspect-\[4\/3\]{aspect-ratio:4/3}#agk-emplois .h-10{height:2.5rem}#agk-emplois .h-11{height:2.75rem}#agk-emplois .h-12{height:3rem}#agk-emplois .h-14{height:3.5rem}#agk-emplois .h-3\.5{height:.875rem}#agk-emplois .h-4{height:1rem}#agk-emplois .h-6{height:1.5rem}#agk-emplois .h-7{height:1.75rem}#agk-emplois .h-8{height:2rem}#agk-emplois .h-9{height:2.25rem}#agk-emplois .h-\[18px\]{height:18px}#agk-emplois .h-full{height:100%}#agk-emplois .w-11{width:2.75rem}#agk-emplois .w-12{width:3rem}#agk-emplois .w-14{width:3.5rem}#agk-emplois .w-3\.5{width:.875rem}#agk-emplois .w-4{width:1rem}#agk-emplois .w-6{width:1.5rem}#agk-emplois .w-7{width:1.75rem}#agk-emplois .w-\[18px\]{width:18px}#agk-emplois .w-full{width:100%}#agk-emplois .min-w-0{min-width:0}#agk-emplois .max-w-2xl{max-width:42rem}#agk-emplois .max-w-6xl{max-width:72rem}#agk-emplois .max-w-7xl{max-width:80rem}#agk-emplois .max-w-full{max-width:100%}#agk-emplois .max-w-md{max-width:28rem}#agk-emplois .flex-1{flex:1 1 0%}#agk-emplois .shrink-0{flex-shrink:0}#agk-emplois .-translate-y-1\/2{--tw-translate-y:-50%;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-emplois .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-emplois .flex-col{flex-direction:column}#agk-emplois .flex-wrap{flex-wrap:wrap}#agk-emplois .items-start{align-items:flex-start}#agk-emplois .items-end{align-items:flex-end}#agk-emplois .items-center{align-items:center}#agk-emplois .justify-center{justify-content:center}#agk-emplois .justify-between{justify-content:space-between}#agk-emplois .gap-0\.5{gap:.125rem}#agk-emplois .gap-1{gap:.25rem}#agk-emplois .gap-1\.5{gap:.375rem}#agk-emplois .gap-2{gap:.5rem}#agk-emplois .gap-3{gap:.75rem}#agk-emplois .gap-4{gap:1rem}#agk-emplois .gap-6{gap:1.5rem}#agk-emplois :is(.space-y-2>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.5rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.5rem*var(--tw-space-y-reverse))}#agk-emplois :is(.space-y-7>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(1.75rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(1.75rem*var(--tw-space-y-reverse))}#agk-emplois .overflow-hidden{overflow:hidden}#agk-emplois .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#agk-emplois .whitespace-pre-line{white-space:pre-line}#agk-emplois .break-all{word-break:break-all}#agk-emplois .rounded-2xl{border-radius:1rem}#agk-emplois .rounded-full{border-radius:9999px}#agk-emplois .rounded-lg{border-radius:.5rem}#agk-emplois .rounded-md{border-radius:.375rem}#agk-emplois .rounded-xl{border-radius:.75rem}#agk-emplois .border{border-width:1px}#agk-emplois .border-b{border-bottom-width:1px}#agk-emplois .border-b-2{border-bottom-width:2px}#agk-emplois .border-t{border-top-width:1px}#agk-emplois .border-dashed{border-style:dashed}#agk-emplois .border-\[\#7D5A50\]{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-emplois .border-\[\#D7C7BC\]{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-emplois .border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-emplois .border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-emplois .border-\[\#EFE8E2\]{--tw-border-opacity:1;border-color:rgb(239 232 226/var(--tw-border-opacity,1))}#agk-emplois .border-transparent{border-color:transparent}#agk-emplois .bg-\[\#2B211D\]{--tw-bg-opacity:1;background-color:rgb(43 33 29/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#7D5A50\]{--tw-bg-opacity:1;background-color:rgb(125 90 80/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#EFE8E2\]{--tw-bg-opacity:1;background-color:rgb(239 232 226/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#F1ECE7\]{--tw-bg-opacity:1;background-color:rgb(241 236 231/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#F4ECE6\]{--tw-bg-opacity:1;background-color:rgb(244 236 230/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#F4EFEA\]{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#FAF8F5\]{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#FBEDEA\]{--tw-bg-opacity:1;background-color:rgb(251 237 234/var(--tw-bg-opacity,1))}#agk-emplois .bg-\[\#FEF3E2\]{--tw-bg-opacity:1;background-color:rgb(254 243 226/var(--tw-bg-opacity,1))}#agk-emplois .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-emplois .bg-white\/95{background-color:hsla(0,0%,100%,.95)}#agk-emplois .object-cover{-o-object-fit:cover;object-fit:cover}#agk-emplois .p-2{padding:.5rem}#agk-emplois .p-3{padding:.75rem}#agk-emplois .p-5{padding:1.25rem}#agk-emplois .px-2{padding-left:.5rem;padding-right:.5rem}#agk-emplois .px-2\.5{padding-left:.625rem;padding-right:.625rem}#agk-emplois .px-3{padding-left:.75rem;padding-right:.75rem}#agk-emplois .px-4{padding-left:1rem;padding-right:1rem}#agk-emplois .px-5{padding-left:1.25rem;padding-right:1.25rem}#agk-emplois .px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-emplois .py-0\.5{padding-top:.125rem;padding-bottom:.125rem}#agk-emplois .py-1{padding-top:.25rem;padding-bottom:.25rem}#agk-emplois .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}#agk-emplois .py-12{padding-top:3rem;padding-bottom:3rem}#agk-emplois .py-2\.5{padding-top:.625rem;padding-bottom:.625rem}#agk-emplois .py-3{padding-top:.75rem;padding-bottom:.75rem}#agk-emplois .pb-16{padding-bottom:4rem}#agk-emplois .pb-24{padding-bottom:6rem}#agk-emplois .pb-3{padding-bottom:.75rem}#agk-emplois .pl-11{padding-left:2.75rem}#agk-emplois .pl-3{padding-left:.75rem}#agk-emplois .pr-1{padding-right:.25rem}#agk-emplois .pt-1{padding-top:.25rem}#agk-emplois .pt-14{padding-top:3.5rem}#agk-emplois .pt-3{padding-top:.75rem}#agk-emplois .pt-4{padding-top:1rem}#agk-emplois .pt-6{padding-top:1.5rem}#agk-emplois .text-center{text-align:center}#agk-emplois .text-2xl{font-size:1.5rem;line-height:2rem}#agk-emplois .text-\[11px\]{font-size:11px}#agk-emplois .text-\[13px\]{font-size:13px}#agk-emplois .text-\[15px\]{font-size:15px}#agk-emplois .text-base{font-size:1rem;line-height:1.5rem}#agk-emplois .text-lg{font-size:1.125rem;line-height:1.75rem}#agk-emplois .text-sm{font-size:.875rem;line-height:1.25rem}#agk-emplois .text-xl{font-size:1.25rem;line-height:1.75rem}#agk-emplois .text-xs{font-size:.75rem;line-height:1rem}#agk-emplois .font-bold{font-weight:700}#agk-emplois .font-extrabold{font-weight:800}#agk-emplois .font-medium{font-weight:500}#agk-emplois .font-semibold{font-weight:600}#agk-emplois .uppercase{text-transform:uppercase}#agk-emplois .leading-7{line-height:1.75rem}#agk-emplois .leading-relaxed{line-height:1.625}#agk-emplois .leading-snug{line-height:1.375}#agk-emplois .leading-tight{line-height:1.25}#agk-emplois .tracking-tight{letter-spacing:-.025em}#agk-emplois .tracking-wider{letter-spacing:.05em}#agk-emplois .text-\[\#1E7A45\]{--tw-text-opacity:1;color:rgb(30 122 69/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#2B211D\]{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#3F3430\]{--tw-text-opacity:1;color:rgb(63 52 48/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#5C4F49\]{--tw-text-opacity:1;color:rgb(92 79 73/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#5E4239\]{--tw-text-opacity:1;color:rgb(94 66 57/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#6B5E57\]{--tw-text-opacity:1;color:rgb(107 94 87/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#7D5A50\]{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#A1361F\]{--tw-text-opacity:1;color:rgb(161 54 31/var(--tw-text-opacity,1))}#agk-emplois .text-\[\#B45309\]{--tw-text-opacity:1;color:rgb(180 83 9/var(--tw-text-opacity,1))}#agk-emplois .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-emplois .backdrop-blur{--tw-backdrop-blur:blur(8px);backdrop-filter:var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia)}#agk-emplois .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-emplois .duration-200{transition-duration:.2s}#agk-emplois .duration-300{transition-duration:.3s}#agk-emplois .placeholder\:text-\[\#8A7A71\]::-moz-placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-emplois .placeholder\:text-\[\#8A7A71\]::placeholder{--tw-text-opacity:1;color:rgb(138 122 113/var(--tw-text-opacity,1))}#agk-emplois .after\:absolute:after{content:var(--tw-content);position:absolute}#agk-emplois .after\:inset-0:after{content:var(--tw-content);inset:0}#agk-emplois .after\:content-\[\'\'\]:after{--tw-content:"";content:var(--tw-content)}#agk-emplois .hover\:-translate-y-0\.5:hover{--tw-translate-y:-0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-emplois .hover\:border-\[\#7D5A50\]:hover{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-emplois .hover\:border-\[\#D7C7BC\]:hover{--tw-border-opacity:1;border-color:rgb(215 199 188/var(--tw-border-opacity,1))}#agk-emplois .hover\:bg-\[\#3d2b26\]:hover{--tw-bg-opacity:1;background-color:rgb(61 43 38/var(--tw-bg-opacity,1))}#agk-emplois .hover\:bg-\[\#6b4d44\]:hover{--tw-bg-opacity:1;background-color:rgb(107 77 68/var(--tw-bg-opacity,1))}#agk-emplois .hover\:bg-\[\#E9DCD2\]:hover{--tw-bg-opacity:1;background-color:rgb(233 220 210/var(--tw-bg-opacity,1))}#agk-emplois .hover\:text-\[\#2B211D\]:hover{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-emplois .hover\:underline:hover{text-decoration-line:underline}#agk-emplois .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.10\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.1);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-emplois .hover\:shadow-\[0_10px_24px_rgba\(43\2c 33\2c 29\2c 0\.12\)\]:hover{--tw-shadow:0 10px 24px rgba(43,33,29,.12);--tw-shadow-colored:0 10px 24px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-emplois .focus\:border-\[\#7D5A50\]:focus{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-emplois .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}#agk-emplois .focus\:ring-\[\#7D5A50\]:focus{--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-emplois .focus-visible\:after\:rounded-2xl:focus-visible:after{content:var(--tw-content);border-radius:1rem}#agk-emplois .focus-visible\:after\:ring-2:focus-visible:after{content:var(--tw-content);--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-emplois .focus-visible\:after\:ring-\[\#7D5A50\]:focus-visible:after{content:var(--tw-content);--tw-ring-opacity:1;--tw-ring-color:rgb(125 90 80/var(--tw-ring-opacity,1))}#agk-emplois :is(.group:hover .group-hover\:scale-\[1\.04\]){--tw-scale-x:1.04;--tw-scale-y:1.04;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-emplois :is(.group:hover .group-hover\:text-\[\#7D5A50\]){--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}@media (prefers-reduced-motion:reduce){#agk-emplois .motion-reduce\:transition-none{transition-property:none}#agk-emplois .motion-reduce\:hover\:translate-y-0:hover{--tw-translate-y:0px;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}}@media (min-width:640px){#agk-emplois .sm\:grid-cols-\[minmax\(0\2c 2fr\)_minmax\(0\2c 1fr\)_auto\]{grid-template-columns:minmax(0,2fr) minmax(0,1fr) auto}#agk-emplois .sm\:gap-4{gap:1rem}#agk-emplois .sm\:p-3\.5{padding:.875rem}#agk-emplois .sm\:p-7{padding:1.75rem}#agk-emplois .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-emplois .sm\:pt-16{padding-top:4rem}#agk-emplois .sm\:pt-8{padding-top:2rem}#agk-emplois .sm\:text-2xl{font-size:1.5rem;line-height:2rem}#agk-emplois .sm\:text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-emplois .sm\:text-\[15px\]{font-size:15px}#agk-emplois .sm\:text-\[17px\]{font-size:17px}#agk-emplois .sm\:text-lg{font-size:1.125rem;line-height:1.75rem}#agk-emplois .sm\:text-xs{font-size:.75rem;line-height:1rem}}@media (min-width:768px){#agk-emplois .md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){#agk-emplois .lg\:sticky{position:sticky}#agk-emplois .lg\:top-28{top:7rem}#agk-emplois .lg\:hidden{display:none}#agk-emplois .lg\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-emplois .lg\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}#agk-emplois .lg\:grid-cols-\[minmax\(0\2c 1fr\)_320px\]{grid-template-columns:minmax(0,1fr) 320px}#agk-emplois .lg\:gap-8{gap:2rem}#agk-emplois .lg\:self-start{align-self:flex-start}#agk-emplois .lg\:px-8{padding-left:2rem;padding-right:2rem}#agk-emplois .lg\:pb-0{padding-bottom:0}}@media (min-width:1280px){#agk-emplois .xl\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}}@endverbatim</style>

    <div class="mx-auto max-w-6xl px-4 pb-24 pt-6 sm:px-6 sm:pt-8 lg:px-8 lg:pb-0">
        @include('jobs._tabs')

        <a href="{{ route('jobs.index') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-[#7D5A50] hover:underline">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Toutes les offres d'emploi
        </a>

        <div class="mt-4 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-8">
            <div class="min-w-0">
                {{-- En-tête de l'offre --}}
                <header class="rounded-2xl border border-[#E8E0D9] bg-white p-5 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F4ECE6] text-lg font-extrabold text-[#7D5A50]" aria-hidden="true">{{ $initial }}</span>
                        <p class="text-base font-semibold text-[#5C4F49]">{{ $job->company ?? 'Entreprise non renseignée' }}</p>
                    </div>
                    <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $job->title }}</h1>
                    <ul class="mt-4 flex flex-wrap gap-2 text-[13px] font-semibold text-[#3F3430]">
                        @if ($job->location)
                            <li class="inline-flex items-center gap-1.5 rounded-lg bg-[#F4EFEA] px-2.5 py-1.5">
                                <svg class="h-4 w-4 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>{{ $job->location }}
                            </li>
                        @endif
                        @if ($job->contract_type)
                            <li class="inline-flex items-center gap-1.5 rounded-lg bg-[#F4EFEA] px-2.5 py-1.5">
                                <svg class="h-4 w-4 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>{{ $job->contract_type }}
                            </li>
                        @endif
                        @if ($job->deadline)
                            <li class="inline-flex items-center gap-1.5 rounded-lg bg-[#F4EFEA] px-2.5 py-1.5 lg:hidden">
                                <svg class="h-4 w-4 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/></svg>Date limite : {{ $job->deadline->translatedFormat('j F Y') }}
                            </li>
                        @endif
                        @if ($job->created_at)
                            <li class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5" style="background:#E3F2E8;color:#14532D">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>Publiée le {{ $job->created_at->translatedFormat('j F Y') }}
                            </li>
                        @endif
                        @if ((int) $job->views_count > 10)
                            <li class="inline-flex items-center gap-1.5 rounded-lg bg-[#F4EFEA] px-2.5 py-1.5">
                                <svg class="h-4 w-4 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>{{ number_format((int) $job->views_count, 0, ',', ' ') }} vue{{ $job->views_count > 1 ? 's' : '' }}
                            </li>
                        @endif
                    </ul>
                </header>

                {{-- Contenu --}}
                <article class="mt-4 space-y-7 rounded-2xl border border-[#E8E0D9] bg-white p-5 sm:p-7">
                    @if ($job->summary)
                        <section>
                            <h2 class="text-lg font-extrabold">Résumé du poste</h2>
                            <p class="mt-2 whitespace-pre-line text-[15px] leading-7 text-[#3F3430]">{{ $job->summary }}</p>
                        </section>
                    @endif
                    @if ($job->details)
                        <section class="border-t border-[#EFE8E2] pt-6">
                            <h2 class="text-lg font-extrabold">Missions principales</h2>
                            <p class="mt-2 whitespace-pre-line text-[15px] leading-7 text-[#3F3430]">{{ $job->details }}</p>
                        </section>
                    @endif
                    @if ($job->profile)
                        <section class="border-t border-[#EFE8E2] pt-6">
                            <h2 class="text-lg font-extrabold">Profil recherché</h2>
                            <p class="mt-2 whitespace-pre-line text-[15px] leading-7 text-[#3F3430]">{{ $job->profile }}</p>
                        </section>
                    @endif
                </article>
            </div>

            {{-- Colonne : candidature --}}
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-2xl border border-[#E8E0D9] bg-white p-5">
                    <h2 class="text-base font-extrabold">Postuler à cette offre</h2>
                    @if (!is_null($deadlineDays))
                        <p @class([
                            'mt-3 flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold',
                            'bg-[#FBEDEA] text-[#A1361F]' => $deadlineDays < 0,
                            'bg-[#FEF3E2] text-[#B45309]' => $deadlineDays >= 0 && $deadlineDays <= 7,
                            'bg-[#F4EFEA] text-[#3F3430]' => $deadlineDays > 7,
                        ])>
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/></svg>
                            <span>
                                Date limite : {{ $job->deadline->translatedFormat('j F Y') }}
                                @if ($deadlineDays < 0) <span class="block text-xs font-medium">Les candidatures sont closes.</span>
                                @elseif ($deadlineDays === 0) <span class="block text-xs font-medium">Dernier jour pour postuler.</span>
                                @elseif ($deadlineDays <= 7) <span class="block text-xs font-medium">Plus que {{ $deadlineDays }} jour{{ $deadlineDays > 1 ? 's' : '' }}.</span>
                                @endif
                            </span>
                        </p>
                    @endif
                    <div class="mt-4 space-y-2">
                        @if ($mailto)
                            <a href="{{ $mailto }}" class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#7D5A50] px-4 text-[15px] font-bold text-white transition hover:bg-[#6b4d44]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                                Postuler par email
                            </a>
                            <p class="break-all text-center text-xs text-[#6B5E57]">{{ $job->apply_email }}</p>
                        @endif
                        @if ($job->apply_url)
                            <a href="{{ $job->apply_url }}" target="_blank" rel="noopener" @class([
                                'flex h-12 items-center justify-center gap-2 rounded-xl px-4 text-[15px] font-bold transition',
                                'border border-[#E1D7CF] bg-white hover:border-[#7D5A50]' => (bool) $mailto,
                                'bg-[#7D5A50] text-white hover:bg-[#6b4d44]' => !$mailto,
                            ])>
                                Postuler sur le site
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M10 5H5v14h14v-5"/></svg>
                            </a>
                        @endif
                        @if (!$mailto && !$job->apply_url)
                            <p class="text-sm text-[#5C4F49]">Les modalités de candidature sont précisées dans la description de l'offre.</p>
                        @endif
                    </div>
                    <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener" class="mt-4 flex items-center justify-center gap-2 border-t border-[#EFE8E2] pt-4 text-sm font-bold text-[#1E7A45] hover:underline">
                        <svg class="h-4 w-4" viewBox="0 0 175.216 175.552" fill="currentColor" aria-hidden="true"><path d="M87.44 0C38.986 0 .215 38.683.215 87.03c0 15.323 3.996 30.278 11.602 43.42L.001 175.552l46.3-12.14C59.126 170.68 73.14 174.19 87.44 174.19c48.455 0 87.776-38.683 87.776-87.03C175.216 38.683 135.895 0 87.44 0zm0 160.49c-13.457 0-26.636-3.62-38.07-10.46l-2.73-1.62-28.282 7.414 7.56-27.59-1.774-2.828C17.6 114.218 13.825 100.84 13.825 87.03c0-40.593 33.027-73.62 73.615-73.62 40.59 0 73.616 33.027 73.616 73.62 0 40.59-33.027 73.46-73.616 73.46z"/></svg>
                        Partager l'offre sur WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </div>

    {{-- Barre de candidature fixe (mobile) --}}
    @if ($mailto || $job->apply_url)
        <div class="fixed inset-x-0 bottom-0 z-40 border-t border-[#E8E0D9] bg-white/95 px-4 py-3 backdrop-blur lg:hidden">
            <a href="{{ $mailto ?: $job->apply_url }}" @if (!$mailto) target="_blank" rel="noopener" @endif
               class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#7D5A50] text-[15px] font-bold text-white">
                Postuler {{ $mailto ? 'par email' : 'sur le site' }}
            </a>
        </div>
    @endif

    @include('jobs._marketplace')

    <div class="mx-auto max-w-6xl px-4 pb-24 sm:px-6 lg:px-8">
        {{-- Offres similaires --}}
        @if ($relatedJobs->isNotEmpty())
            <section aria-labelledby="related-jobs">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 id="related-jobs" class="text-xl font-extrabold tracking-tight sm:text-2xl">Autres offres qui peuvent vous intéresser</h2>
                    <a href="{{ route('jobs.index') }}" class="text-sm font-bold text-[#7D5A50] hover:underline">Toutes les offres →</a>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedJobs as $relatedJob)
                        @include('jobs._card', ['job' => $relatedJob])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
    </div>
</x-app-layout>
