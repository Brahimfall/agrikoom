{{-- Onglets Emplois / Marketplace : les visiteurs venus pour un emploi découvrent aussi les annonces agricoles. --}}
<nav class="flex gap-6 border-b border-[#E8E0D9]" aria-label="Rubriques">
    <a href="{{ route('jobs.index') }}" aria-current="page" class="-mb-px inline-flex items-center gap-2 border-b-2 border-[#7D5A50] pb-3 text-sm font-extrabold text-[#2B211D]">
        Offres d'emploi <span class="rounded-full bg-[#2B211D] px-2 py-0.5 text-[11px] font-bold text-white">{{ $jobCount }}</span>
    </a>
    <a href="{{ route('home') }}#categories" class="-mb-px inline-flex items-center gap-2 border-b-2 border-transparent pb-3 text-sm font-bold text-[#6B5E57] transition hover:border-[#D7C7BC] hover:text-[#2B211D]">
        Marketplace agricole <span class="rounded-full bg-[#EFE8E2] px-2 py-0.5 text-[11px] font-bold text-[#5C4F49]">{{ $listingCount }}</span>
    </a>
</nav>
