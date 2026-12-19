{{-- Carte d'article réutilisée sur la liste du blog et sous un article --}}
<article class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#E8E0D9] bg-white transition hover:-translate-y-0.5 hover:border-[#D9C9BE] hover:shadow-lg">
    <div class="relative aspect-[16/10] overflow-hidden bg-[#F4EFEA]">
        <img src="{{ $article->image_url }}" alt="" loading="lazy" decoding="async"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-bold uppercase tracking-wider text-[#7D5A50]">{{ $article->category }}</p>
        <h3 class="mt-2 text-lg font-extrabold leading-snug text-[#2B211D] group-hover:text-[#7D5A50]">
            <a href="{{ route('blog.show', $article->slug) }}" class="after:absolute after:inset-0">{{ $article->title }}</a>
        </h3>
        @if ($article->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-[#5C4A42]">{{ $article->excerpt }}</p>
        @endif
        <div class="mt-auto flex flex-wrap items-center gap-x-2 gap-y-1 pt-4 text-xs text-[#8A766C]">
            @if ($article->author_name)
                <span class="font-semibold text-[#4A342E]">{{ $article->author_name }}</span>
                <span aria-hidden="true">·</span>
            @endif
            @if ($article->published_at)
                <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->translatedFormat('j M Y') }}</time>
            @endif
            @if ($article->reading_time)
                <span aria-hidden="true">·</span>
                <span>{{ $article->reading_time }} min de lecture</span>
            @endif
        </div>
    </div>
</article>
