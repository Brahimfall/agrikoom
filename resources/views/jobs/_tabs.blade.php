{{-- Onglets Emplois / Marketplace : les visiteurs venus pour un emploi découvrent aussi les annonces agricoles. --}}
<nav class="flex gap-1 border-b border-slate-200" aria-label="Rubriques">
    <a href="{{ route('jobs.index') }}" class="-mb-px border-b-2 border-[#7D5A50] px-4 py-2.5 text-sm font-extrabold text-[#5a3f38]">
        Offres d'emploi <span class="ml-1 rounded-full bg-[#7D5A50] px-2 py-0.5 text-[11px] font-bold text-white">{{ $jobCount }}</span>
    </a>
    <a href="{{ route('home') }}#categories" class="-mb-px border-b-2 border-transparent px-4 py-2.5 text-sm font-bold text-slate-600 hover:border-[#7D5A50] hover:text-slate-900">
        Marketplace agricole <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700">{{ $listingCount }}</span>
    </a>
</nav>
