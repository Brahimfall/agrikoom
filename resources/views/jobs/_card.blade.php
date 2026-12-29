{{-- Carte d'offre d'emploi (liste et offres similaires) --}}
@php
    $deadlineDays = $job->deadline ? (int) now()->startOfDay()->diffInDays($job->deadline->copy()->startOfDay(), false) : null;
    $initial = mb_strtoupper(mb_substr(trim((string) ($job->company ?: $job->title)), 0, 1));
    $shareText = rawurlencode($job->title.($job->company ? ' — '.$job->company : '').' : '.route('jobs.show', $job));
@endphp
<article data-vues="{{ (int) $job->views_count }}" class="group relative flex min-w-0 flex-col rounded-2xl border border-[#E8E0D9] bg-white p-5 transition duration-200 hover:-translate-y-0.5 hover:border-[#D7C7BC] hover:shadow-[0_10px_24px_rgba(43,33,29,0.10)] motion-reduce:transition-none motion-reduce:hover:translate-y-0">
    <div class="flex items-start gap-3">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#F4ECE6] text-base font-extrabold text-[#7D5A50]" aria-hidden="true">{{ $initial }}</span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-[#5C4F49]">{{ $job->company ?? 'Entreprise non renseignée' }}</p>
            <h3 class="mt-0.5 line-clamp-2 text-base font-bold leading-snug sm:text-[17px]">
                <a href="{{ route('jobs.show', $job) }}" class="after:absolute after:inset-0 after:content-[''] group-hover:text-[#7D5A50] focus:outline-none focus-visible:after:rounded-2xl focus-visible:after:ring-2 focus-visible:after:ring-[#7D5A50]">{{ $job->title }}</a>
            </h3>
        </div>
    </div>

    <ul class="mt-4 flex flex-wrap gap-1.5 text-xs font-semibold text-[#3F3430]">
        @if ($job->location)
            <li class="inline-flex max-w-full items-center gap-1 rounded-md bg-[#F4EFEA] px-2 py-1">
                <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                <span class="truncate">{{ $job->location }}</span>
            </li>
        @endif
        @if ($job->contract_type)
            <li class="inline-flex max-w-full items-center gap-1 rounded-md bg-[#F4EFEA] px-2 py-1">
                <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                <span class="truncate">{{ $job->contract_type }}</span>
            </li>
        @endif
    </ul>

    @if ($job->summary)
        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-[#5C4F49]">{{ $job->summary }}</p>
    @endif

    <div class="mt-auto flex items-end justify-between gap-3 border-t border-[#EFE8E2] pt-3 text-xs">
        <div class="flex min-w-0 flex-col gap-1">
            @if ($job->created_at)
                <span class="inline-flex items-center gap-1.5 self-start rounded-md px-2 py-1 font-semibold" style="background:#E3F2E8;color:#14532D">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                    Publiée le {{ $job->created_at->translatedFormat('j M Y') }}
                </span>
            @endif
            @if ((int) $job->views_count > 10)
                <span class="inline-flex items-center gap-1.5 text-[#6B5E57]">
                    <svg class="h-3.5 w-3.5 shrink-0 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    {{ number_format((int) $job->views_count, 0, ',', ' ') }} vue{{ $job->views_count > 1 ? 's' : '' }}
                </span>
            @endif
            @if (!is_null($deadlineDays))
                <span @class([
                    'inline-flex items-center gap-1.5 font-semibold',
                    'text-[#A1361F]' => $deadlineDays < 0,
                    'text-[#B45309]' => $deadlineDays >= 0 && $deadlineDays <= 7,
                    'text-[#3F3430]' => $deadlineDays > 7,
                ])>
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path stroke-linecap="round" d="M3 10h18M8 3v4M16 3v4"/></svg>
                    @if ($deadlineDays < 0)
                        Clôturée le {{ $job->deadline->translatedFormat('j M Y') }}
                    @elseif ($deadlineDays === 0)
                        Clôture aujourd'hui
                    @elseif ($deadlineDays <= 7)
                        Plus que {{ $deadlineDays }} jour{{ $deadlineDays > 1 ? 's' : '' }} pour postuler
                    @else
                        Candidature jusqu'au {{ $job->deadline->translatedFormat('j M Y') }}
                    @endif
                </span>
            @endif
        </div>
        @if ($job->apply_email)
            <a href="mailto:{{ $job->apply_email }}?subject=Candidature - {{ rawurlencode($job->title) }}" class="relative z-10 inline-flex h-9 shrink-0 items-center gap-1.5 rounded-lg bg-[#7D5A50] px-3 text-[13px] font-bold text-white transition hover:bg-[#6b4d44]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                Postuler
            </a>
        @elseif ($job->apply_url)
            <a href="{{ $job->apply_url }}" target="_blank" rel="noopener" class="relative z-10 inline-flex h-9 shrink-0 items-center gap-1.5 rounded-lg bg-[#7D5A50] px-3 text-[13px] font-bold text-white transition hover:bg-[#6b4d44]">
                Postuler
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M10 5H5v14h14v-5"/></svg>
            </a>
        @endif
    </div>
    @if (is_null($deadlineDays) || $deadlineDays >= 0)
        <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener" aria-label="Partager l'offre {{ $job->title }} sur WhatsApp" class="relative z-10 mt-3 flex h-10 w-full items-center justify-center gap-2 rounded-lg text-[13px] font-bold hover:underline" style="border:1px solid #CFE3D6;background:#F3FAF5;color:#1E7A45">
            <svg class="h-4 w-4" viewBox="0 0 175.216 175.552" fill="currentColor" aria-hidden="true"><path d="M87.44 0C38.986 0 .215 38.683.215 87.03c0 15.323 3.996 30.278 11.602 43.42L.001 175.552l46.3-12.14C59.126 170.68 73.14 174.19 87.44 174.19c48.455 0 87.776-38.683 87.776-87.03C175.216 38.683 135.895 0 87.44 0zm0 160.49c-13.457 0-26.636-3.62-38.07-10.46l-2.73-1.62-28.282 7.414 7.56-27.59-1.774-2.828C17.6 114.218 13.825 100.84 13.825 87.03c0-40.593 33.027-73.62 73.615-73.62 40.59 0 73.616 33.027 73.616 73.62 0 40.59-33.027 73.46-73.616 73.46z"/></svg>
            Partager sur WhatsApp
        </a>
    @endif
</article>
