@php
    // Mise en forme du contenu (Markdown simple, comme indiqué dans le formulaire d'administration) :
    // ## et ### titres, - et 1. listes, > citation, **gras**, *italique*, [lien](https://…),
    // ![description](adresse "légende") images, | a | b | tableaux.
    $agkInline = function (string $text): string {
        $html = e($text);
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html);
        $html = preg_replace('/(?<![\*\w])\*(?!\s)(.+?)(?<!\s)\*(?![\*\w])/u', '<em>$1</em>', $html);
        $html = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^\s\)]+)\)/u', '<a href="$2" target="_blank" rel="noopener">$1</a>', $html);
        return $html;
    };

    // Image seule sur sa ligne : adresse https:// ou fichier du site (/storage/…, /assets/…).
    $agkImage = function (string $line) use ($agkInline): ?string {
        if (! preg_match('~^!\[([^\]]*)\]\(((?:https?://|/(?:storage|assets)/)[^\s()]+)(?:\s+"([^"]*)")?\)$~u', $line, $m)) {
            return null;
        }
        $caption = trim($m[3] ?? '');

        return '<figure><img src="' . e($m[2]) . '" alt="' . e(trim($m[1])) . '" loading="lazy" decoding="async">'
            . ($caption !== '' ? '<figcaption>' . $agkInline($caption) . '</figcaption>' : '')
            . '</figure>';
    };

    // Tableau : une ligne d'en-têtes, une ligne de tirets, puis les lignes de données.
    $agkCells = fn (string $row): array => array_map('trim', explode('|', preg_replace('/^\||\|$/', '', trim($row))));
    $agkIsSeparator = fn (string $row): bool => (bool) preg_match('/^\|(\s*:?-+:?\s*\|)+$/', trim($row));
    $agkTable = function (array $rows) use ($agkInline, $agkCells): string {
        $head = $agkCells($rows[0]);
        $columns = count($head);
        $html = '<div class="agk-table"><table><thead><tr>';
        foreach ($head as $cell) {
            $html .= '<th scope="col">' . $agkInline($cell) . '</th>';
        }
        $html .= '</tr></thead><tbody>';
        foreach (array_slice($rows, 2) as $row) {
            $cells = array_slice(array_pad($agkCells($row), $columns, ''), 0, $columns);
            $html .= '<tr>' . implode('', array_map(fn ($cell) => '<td>' . $agkInline($cell) . '</td>', $cells)) . '</tr>';
        }

        return $html . '</tbody></table></div>';
    };

    $blocks = [];
    $toc = [];
    $usedIds = [];
    $para = [];
    $list = null;
    $quote = [];

    $flushPara = function () use (&$para, &$blocks, $agkInline) {
        if ($para) {
            $blocks[] = '<p>' . implode('<br>', array_map($agkInline, $para)) . '</p>';
            $para = [];
        }
    };
    $flushList = function () use (&$list, &$blocks, $agkInline) {
        if ($list) {
            $tag = $list['type'];
            $items = array_map(fn ($i) => '<li>' . $agkInline($i) . '</li>', $list['items']);
            $blocks[] = "<{$tag}>" . implode('', $items) . "</{$tag}>";
            $list = null;
        }
    };
    $flushQuote = function () use (&$quote, &$blocks, $agkInline) {
        if ($quote) {
            $blocks[] = '<blockquote><p>' . implode('<br>', array_map($agkInline, $quote)) . '</p></blockquote>';
            $quote = [];
        }
    };
    $flushAll = function () use ($flushPara, $flushList, $flushQuote) {
        $flushPara(); $flushList(); $flushQuote();
    };

    $lines = array_map('trim', preg_split('/\r\n|\r|\n/', (string) $article->content));
    for ($i = 0, $total = count($lines); $i < $total; $i++) {
        $line = $lines[$i];
        if ($line === '') { $flushAll(); continue; }

        if (($image = $agkImage($line)) !== null) {
            $flushAll();
            $blocks[] = $image;
            continue;
        }
        if (str_starts_with($line, '|') && $agkIsSeparator($lines[$i + 1] ?? '')) {
            $flushAll();
            $rows = [];
            while ($i < $total && str_starts_with($lines[$i], '|')) { $rows[] = $lines[$i++]; }
            $i--;
            $blocks[] = $agkTable($rows);
            continue;
        }

        if (preg_match('/^(#{2,4})\s+(.+)$/u', $line, $m)) {
            $flushAll();
            $level = strlen($m[1]) === 2 ? 2 : 3;
            $text = trim($m[2]);
            $base = \Illuminate\Support\Str::slug($text) ?: 'section';
            $id = $base; $n = 2;
            while (in_array($id, $usedIds, true)) { $id = $base . '-' . $n++; }
            $usedIds[] = $id;
            $toc[] = ['id' => $id, 'text' => html_entity_decode(strip_tags($agkInline($text)), ENT_QUOTES), 'level' => $level];
            $blocks[] = "<h{$level} id=\"{$id}\">" . $agkInline($text) . "</h{$level}>";
            continue;
        }
        if (preg_match('/^>\s?(.*)$/u', $line, $m)) {
            $flushPara(); $flushList();
            $quote[] = $m[1];
            continue;
        }
        if (preg_match('/^[-*•]\s+(.+)$/u', $line, $m)) {
            $flushPara(); $flushQuote();
            if (! $list || $list['type'] !== 'ul') { $flushList(); $list = ['type' => 'ul', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        if (preg_match('/^\d+[\.\)]\s+(.+)$/u', $line, $m)) {
            $flushPara(); $flushQuote();
            if (! $list || $list['type'] !== 'ol') { $flushList(); $list = ['type' => 'ol', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        $flushList(); $flushQuote();
        $para[] = $line;
    }
    $flushAll();

    $articleUrl = route('blog.show', $article->slug);
    $shareText = urlencode($article->title . ' — à lire sur Agrikoom : ' . $articleUrl);
    $metaDescription = \Illuminate\Support\Str::limit(trim((string) ($article->excerpt ?: strip_tags($article->content))), 160);
@endphp

<x-app-layout
    :title="$article->title . (mb_strlen($article->title) <= 55 ? ' | Agrikoom' : '')"
    :description="$metaDescription"
    :og-image="$article->image_url"
    og-type="article"
    :canonical="$articleUrl"
>
    <x-slot name="head">
        <script type="application/ld+json">
        {!! \App\Support\Seo::json(array_filter([
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => $metaDescription,
            'image' => [\App\Support\Seo::absolute($article->image_url)],
            'datePublished' => optional($article->published_at)->toAtomString(),
            'dateModified' => optional($article->updated_at)->toAtomString(),
            'author' => $article->author_name ? ['@type' => 'Person', 'name' => $article->author_name] + ($article->author_name === 'Alioune Fall' ? ['@id' => url('/').'#alioune-fall', 'url' => route('about')] : []) : null,
            'publisher' => ['@type' => 'Organization', '@id' => url('/').'#organisation', 'name' => 'Agrikoom', 'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/brand/agrikoom-logo-cropped.png')]],
            'mainEntityOfPage' => $articleUrl,
            'articleSection' => $article->category,
        ])) !!}
        </script>
    </x-slot>

<div id="agk-blog" class="bg-[#FAF8F5] text-[#2B211D]">
<style>@verbatim#agk-blog .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}#agk-blog .pointer-events-none{pointer-events:none}#agk-blog .absolute{position:absolute}#agk-blog .relative{position:relative}#agk-blog .sticky{position:sticky}#agk-blog .inset-0{inset:0}#agk-blog .left-3\.5{left:.875rem}#agk-blog .left-4{left:1rem}#agk-blog .top-1\/2{top:50%}#agk-blog .top-32{top:8rem}#agk-blog .top-4{top:1rem}#agk-blog .-mx-4{margin-left:-1rem;margin-right:-1rem}#agk-blog .mx-auto{margin-left:auto;margin-right:auto}#agk-blog .mb-5{margin-bottom:1.25rem}#agk-blog .mb-8{margin-bottom:2rem}#agk-blog .ml-3{margin-left:.75rem}#agk-blog .mt-1{margin-top:.25rem}#agk-blog .mt-10{margin-top:2.5rem}#agk-blog .mt-2{margin-top:.5rem}#agk-blog .mt-3{margin-top:.75rem}#agk-blog .mt-4{margin-top:1rem}#agk-blog .mt-5{margin-top:1.25rem}#agk-blog .mt-6{margin-top:1.5rem}#agk-blog .mt-8{margin-top:2rem}#agk-blog .mt-auto{margin-top:auto}#agk-blog .line-clamp-3{-webkit-line-clamp:3}#agk-blog .line-clamp-3,#agk-blog .line-clamp-4{overflow:hidden;display:-webkit-box;-webkit-box-orient:vertical}#agk-blog .line-clamp-4{-webkit-line-clamp:4}#agk-blog .block{display:block}#agk-blog .flex{display:flex}#agk-blog .inline-flex{display:inline-flex}#agk-blog .grid{display:grid}#agk-blog .hidden{display:none}#agk-blog .aspect-\[16\/10\]{aspect-ratio:16/10}#agk-blog .aspect-\[16\/9\]{aspect-ratio:16/9}#agk-blog .h-10{height:2.5rem}#agk-blog .h-11{height:2.75rem}#agk-blog .h-12{height:3rem}#agk-blog .h-4{height:1rem}#agk-blog .h-8{height:2rem}#agk-blog .h-9{height:2.25rem}#agk-blog .h-full{height:100%}#agk-blog .w-10{width:2.5rem}#agk-blog .w-4{width:1rem}#agk-blog .w-8{width:2rem}#agk-blog .w-full{width:100%}#agk-blog .min-w-0{min-width:0}#agk-blog .min-w-max{min-width:-moz-max-content;min-width:max-content}#agk-blog .max-w-2xl{max-width:42rem}#agk-blog .max-w-3xl{max-width:48rem}#agk-blog .max-w-6xl{max-width:72rem}#agk-blog .max-w-7xl{max-width:80rem}#agk-blog .max-w-\[700px\]{max-width:700px}#agk-blog .max-w-xl{max-width:36rem}#agk-blog .flex-1{flex:1 1 0%}#agk-blog .shrink-0{flex-shrink:0}#agk-blog .-translate-y-1\/2{--tw-translate-y:-50%;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-blog .cursor-pointer{cursor:pointer}#agk-blog .flex-col{flex-direction:column}#agk-blog .flex-wrap{flex-wrap:wrap}#agk-blog .items-end{align-items:flex-end}#agk-blog .items-center{align-items:center}#agk-blog .justify-center{justify-content:center}#agk-blog .justify-between{justify-content:space-between}#agk-blog .gap-1{gap:.25rem}#agk-blog .gap-1\.5{gap:.375rem}#agk-blog .gap-12{gap:3rem}#agk-blog .gap-2{gap:.5rem}#agk-blog .gap-3{gap:.75rem}#agk-blog .gap-4{gap:1rem}#agk-blog .gap-5{gap:1.25rem}#agk-blog .gap-x-2{-moz-column-gap:.5rem;column-gap:.5rem}#agk-blog .gap-x-3{-moz-column-gap:.75rem;column-gap:.75rem}#agk-blog .gap-y-1{row-gap:.25rem}#agk-blog .gap-y-2{row-gap:.5rem}#agk-blog :is(.space-y-1>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.25rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.25rem*var(--tw-space-y-reverse))}#agk-blog :is(.space-y-10>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(2.5rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(2.5rem*var(--tw-space-y-reverse))}#agk-blog :is(.space-y-2>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(.5rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(.5rem*var(--tw-space-y-reverse))}#agk-blog :is(.space-y-4>:not([hidden])~:not([hidden])){--tw-space-y-reverse:0;margin-top:calc(1rem*(1 - var(--tw-space-y-reverse)));margin-bottom:calc(1rem*var(--tw-space-y-reverse))}#agk-blog .overflow-hidden{overflow:hidden}#agk-blog .overflow-x-auto{overflow-x:auto}#agk-blog .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}#agk-blog .rounded-2xl{border-radius:1rem}#agk-blog .rounded-3xl{border-radius:1.5rem}#agk-blog .rounded-full{border-radius:9999px}#agk-blog .rounded-lg{border-radius:.5rem}#agk-blog .rounded-xl{border-radius:.75rem}#agk-blog .border{border-width:1px}#agk-blog .border-b{border-bottom-width:1px}#agk-blog .border-l-2{border-left-width:2px}#agk-blog .border-t{border-top-width:1px}#agk-blog .border-dashed{border-style:dashed}#agk-blog .border-\[\#2B211D\]{--tw-border-opacity:1;border-color:rgb(43 33 29/var(--tw-border-opacity,1))}#agk-blog .border-\[\#E1D7CF\]{--tw-border-opacity:1;border-color:rgb(225 215 207/var(--tw-border-opacity,1))}#agk-blog .border-\[\#E8E0D9\]{--tw-border-opacity:1;border-color:rgb(232 224 217/var(--tw-border-opacity,1))}#agk-blog .border-transparent{border-color:transparent}#agk-blog .border-white\/30{border-color:hsla(0,0%,100%,.3)}#agk-blog .bg-\[\#1E7A45\]{--tw-bg-opacity:1;background-color:rgb(30 122 69/var(--tw-bg-opacity,1))}#agk-blog .bg-\[\#2B211D\]{--tw-bg-opacity:1;background-color:rgb(43 33 29/var(--tw-bg-opacity,1))}#agk-blog .bg-\[\#4A342E\]{--tw-bg-opacity:1;background-color:rgb(74 52 46/var(--tw-bg-opacity,1))}#agk-blog .bg-\[\#7D5A50\]{--tw-bg-opacity:1;background-color:rgb(125 90 80/var(--tw-bg-opacity,1))}#agk-blog .bg-\[\#F4EFEA\]{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-blog .bg-\[\#FAF8F5\]{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-blog .bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-blog .bg-white\/95{background-color:hsla(0,0%,100%,.95)}#agk-blog .object-cover{-o-object-fit:cover;object-fit:cover}#agk-blog .p-4{padding:1rem}#agk-blog .p-5{padding:1.25rem}#agk-blog .p-6{padding:1.5rem}#agk-blog .px-3{padding-left:.75rem;padding-right:.75rem}#agk-blog .px-3\.5{padding-left:.875rem;padding-right:.875rem}#agk-blog .px-4{padding-left:1rem;padding-right:1rem}#agk-blog .px-5{padding-left:1.25rem;padding-right:1.25rem}#agk-blog .px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-blog .py-1{padding-top:.25rem;padding-bottom:.25rem}#agk-blog .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}#agk-blog .py-10{padding-top:2.5rem;padding-bottom:2.5rem}#agk-blog .py-14{padding-top:3.5rem;padding-bottom:3.5rem}#agk-blog .py-8{padding-top:2rem;padding-bottom:2rem}#agk-blog .pb-4{padding-bottom:1rem}#agk-blog .pb-6{padding-bottom:1.5rem}#agk-blog .pl-10{padding-left:2.5rem}#agk-blog .pl-3{padding-left:.75rem}#agk-blog .pl-4{padding-left:1rem}#agk-blog .pr-2{padding-right:.5rem}#agk-blog .pr-4{padding-right:1rem}#agk-blog .pt-4{padding-top:1rem}#agk-blog .pt-6{padding-top:1.5rem}#agk-blog .pt-8{padding-top:2rem}#agk-blog .text-center{text-align:center}#agk-blog .text-2xl{font-size:1.5rem;line-height:2rem}#agk-blog .text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-blog .text-base{font-size:1rem;line-height:1.5rem}#agk-blog .text-lg{font-size:1.125rem;line-height:1.75rem}#agk-blog .text-sm{font-size:.875rem;line-height:1.25rem}#agk-blog .text-xl{font-size:1.25rem;line-height:1.75rem}#agk-blog .text-xs{font-size:.75rem;line-height:1rem}#agk-blog .font-bold{font-weight:700}#agk-blog .font-extrabold{font-weight:800}#agk-blog .font-semibold{font-weight:600}#agk-blog .uppercase{text-transform:uppercase}#agk-blog .leading-relaxed{line-height:1.625}#agk-blog .leading-snug{line-height:1.375}#agk-blog .leading-tight{line-height:1.25}#agk-blog .tracking-\[0\.14em\]{letter-spacing:.14em}#agk-blog .tracking-tight{letter-spacing:-.025em}#agk-blog .tracking-wider{letter-spacing:.05em}#agk-blog .text-\[\#1877F2\]{--tw-text-opacity:1;color:rgb(24 119 242/var(--tw-text-opacity,1))}#agk-blog .text-\[\#2B211D\]{--tw-text-opacity:1;color:rgb(43 33 29/var(--tw-text-opacity,1))}#agk-blog .text-\[\#4A342E\]{--tw-text-opacity:1;color:rgb(74 52 46/var(--tw-text-opacity,1))}#agk-blog .text-\[\#5C4A42\]{--tw-text-opacity:1;color:rgb(92 74 66/var(--tw-text-opacity,1))}#agk-blog .text-\[\#7D5A50\]{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-blog .text-\[\#8A766C\]{--tw-text-opacity:1;color:rgb(138 118 108/var(--tw-text-opacity,1))}#agk-blog .text-\[\#9A857A\]{--tw-text-opacity:1;color:rgb(154 133 122/var(--tw-text-opacity,1))}#agk-blog .text-\[\#C9B8AC\]{--tw-text-opacity:1;color:rgb(201 184 172/var(--tw-text-opacity,1))}#agk-blog .text-\[\#D9C2B6\]{--tw-text-opacity:1;color:rgb(217 194 182/var(--tw-text-opacity,1))}#agk-blog .text-white{--tw-text-opacity:1;color:rgb(255 255 255/var(--tw-text-opacity,1))}#agk-blog .text-white\/70{color:hsla(0,0%,100%,.7)}#agk-blog .text-white\/75{color:hsla(0,0%,100%,.75)}#agk-blog .text-white\/80{color:hsla(0,0%,100%,.8)}#agk-blog .placeholder-\[\#9A857A\]::-moz-placeholder{--tw-placeholder-opacity:1;color:rgb(154 133 122/var(--tw-placeholder-opacity,1))}#agk-blog .placeholder-\[\#9A857A\]::placeholder{--tw-placeholder-opacity:1;color:rgb(154 133 122/var(--tw-placeholder-opacity,1))}#agk-blog .shadow-sm{--tw-shadow:0 1px 2px 0 rgba(0,0,0,.05);--tw-shadow-colored:0 1px 2px 0 var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-blog .transition{transition-property:color,background-color,border-color,text-decoration-color,fill,stroke,opacity,box-shadow,transform,filter,backdrop-filter;transition-timing-function:cubic-bezier(.4,0,.2,1);transition-duration:.15s}#agk-blog .duration-500{transition-duration:.5s}#agk-blog .after\:absolute:after{content:var(--tw-content);position:absolute}#agk-blog .after\:inset-0:after{content:var(--tw-content);inset:0}#agk-blog .hover\:-translate-y-0\.5:hover{--tw-translate-y:-0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-blog .hover\:border-\[\#7D5A50\]:hover{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-blog .hover\:border-\[\#D9C9BE\]:hover{--tw-border-opacity:1;border-color:rgb(217 201 190/var(--tw-border-opacity,1))}#agk-blog .hover\:bg-\[\#17633a\]:hover{--tw-bg-opacity:1;background-color:rgb(23 99 58/var(--tw-bg-opacity,1))}#agk-blog .hover\:bg-\[\#6b4d44\]:hover{--tw-bg-opacity:1;background-color:rgb(107 77 68/var(--tw-bg-opacity,1))}#agk-blog .hover\:bg-\[\#F4EFEA\]:hover{--tw-bg-opacity:1;background-color:rgb(244 239 234/var(--tw-bg-opacity,1))}#agk-blog .hover\:bg-\[\#FAF8F5\]:hover{--tw-bg-opacity:1;background-color:rgb(250 248 245/var(--tw-bg-opacity,1))}#agk-blog .hover\:bg-black:hover{--tw-bg-opacity:1;background-color:rgb(0 0 0/var(--tw-bg-opacity,1))}#agk-blog .hover\:bg-white\/10:hover{background-color:hsla(0,0%,100%,.1)}#agk-blog .hover\:text-\[\#7D5A50\]:hover{--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}#agk-blog .hover\:underline:hover{text-decoration-line:underline}#agk-blog .hover\:shadow-lg:hover{--tw-shadow:0 10px 15px -3px rgba(0,0,0,.1),0 4px 6px -4px rgba(0,0,0,.1);--tw-shadow-colored:0 10px 15px -3px var(--tw-shadow-color),0 4px 6px -4px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow,0 0 #0000),var(--tw-ring-shadow,0 0 #0000),var(--tw-shadow)}#agk-blog .focus\:border-\[\#7D5A50\]:focus{--tw-border-opacity:1;border-color:rgb(125 90 80/var(--tw-border-opacity,1))}#agk-blog .focus\:bg-white:focus{--tw-bg-opacity:1;background-color:rgb(255 255 255/var(--tw-bg-opacity,1))}#agk-blog .focus\:outline-none:focus{outline:2px solid transparent;outline-offset:2px}#agk-blog .focus\:ring-2:focus{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow,0 0 #0000)}#agk-blog .focus\:ring-\[\#7D5A50\]\/20:focus{--tw-ring-color:rgba(125,90,80,.2)}#agk-blog :is(.group:hover .group-hover\:translate-x-0\.5){--tw-translate-x:0.125rem;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-blog :is(.group:hover .group-hover\:scale-105){--tw-scale-x:1.05;--tw-scale-y:1.05;transform:translate(var(--tw-translate-x),var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}#agk-blog :is(.group:hover .group-hover\:text-\[\#7D5A50\]){--tw-text-opacity:1;color:rgb(125 90 80/var(--tw-text-opacity,1))}@media (min-width:640px){#agk-blog .sm\:mx-0{margin-left:0;margin-right:0}#agk-blog .sm\:mx-auto{margin-left:auto;margin-right:auto}#agk-blog .sm\:inline-flex{display:inline-flex}#agk-blog .sm\:aspect-\[2\/1\]{aspect-ratio:2/1}#agk-blog .sm\:min-w-0{min-width:0}#agk-blog .sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}#agk-blog .sm\:flex-wrap{flex-wrap:wrap}#agk-blog .sm\:justify-center{justify-content:center}#agk-blog .sm\:p-6{padding:1.5rem}#agk-blog .sm\:p-8{padding:2rem}#agk-blog .sm\:px-0{padding-left:0;padding-right:0}#agk-blog .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}#agk-blog .sm\:text-center{text-align:center}#agk-blog .sm\:text-2xl{font-size:1.5rem;line-height:2rem}#agk-blog .sm\:text-3xl{font-size:1.875rem;line-height:2.25rem}#agk-blog .sm\:text-4xl{font-size:2.25rem;line-height:2.5rem}#agk-blog .sm\:text-sm{font-size:.875rem;line-height:1.25rem}}@media (min-width:768px){#agk-blog .md\:flex-row{flex-direction:row}#agk-blog .md\:items-center{align-items:center}#agk-blog .md\:justify-between{justify-content:space-between}}@media (min-width:1024px){#agk-blog .lg\:mt-12{margin-top:3rem}#agk-blog .lg\:block{display:block}#agk-blog .lg\:grid{display:grid}#agk-blog .lg\:hidden{display:none}#agk-blog .lg\:aspect-auto{aspect-ratio:auto}#agk-blog .lg\:min-h-\[380px\]{min-height:380px}#agk-blog .lg\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}#agk-blog .lg\:grid-cols-\[1\.25fr_1fr\]{grid-template-columns:1.25fr 1fr}#agk-blog .lg\:grid-cols-\[minmax\(0\2c 1fr\)_280px\]{grid-template-columns:minmax(0,1fr) 280px}#agk-blog .lg\:flex-row{flex-direction:row}#agk-blog .lg\:items-end{align-items:flex-end}#agk-blog .lg\:justify-between{justify-content:space-between}#agk-blog .lg\:p-10{padding:2.5rem}#agk-blog .lg\:px-8{padding-left:2rem;padding-right:2rem}#agk-blog .lg\:py-10{padding-bottom:2.5rem}#agk-blog .lg\:pt-10,#agk-blog .lg\:py-10{padding-top:2.5rem}#agk-blog .lg\:pt-8{padding-top:2rem}#agk-blog .lg\:text-\[2\.75rem\]{font-size:2.75rem}#agk-blog .lg\:leading-\[1\.15\]{line-height:1.15}}
#agk-blog .agk-prose{font-size:17px;line-height:1.8;color:#3B2E29}
#agk-blog .agk-prose>*+*{margin-top:1.15em}
#agk-blog .agk-prose h2{margin-top:1.8em;font-size:1.6rem;line-height:1.25;font-weight:800;color:#2B211D;letter-spacing:-.01em;scroll-margin-top:130px}
#agk-blog .agk-prose h3{margin-top:1.7em;font-size:1.3rem;line-height:1.3;font-weight:800;color:#2B211D;scroll-margin-top:130px}
#agk-blog .agk-prose h2+*,#agk-blog .agk-prose h3+*{margin-top:.6em}
#agk-blog .agk-prose strong{font-weight:700;color:#2B211D}
#agk-blog .agk-prose a{color:#7D5A50;font-weight:600;text-decoration:underline;text-underline-offset:3px}
#agk-blog .agk-prose ul,#agk-blog .agk-prose ol{padding-left:1.4em}
#agk-blog .agk-prose ul{list-style:disc}
#agk-blog .agk-prose ol{list-style:decimal}
#agk-blog .agk-prose li{padding-left:.3em}
#agk-blog .agk-prose li+li{margin-top:.45em}
#agk-blog .agk-prose li::marker{color:#7D5A50;font-weight:700}
#agk-blog .agk-prose blockquote{border-left:4px solid #7D5A50;background:#F4EFEA;border-radius:0 14px 14px 0;padding:1em 1.25em;color:#3B2E29}
#agk-blog .agk-prose figure{margin-left:0;margin-right:0}
#agk-blog .agk-prose figure img{display:block;max-width:100%;max-height:560px;width:auto;height:auto;margin:0 auto;border-radius:14px}
#agk-blog .agk-prose figcaption{margin-top:.6em;font-size:.85em;line-height:1.5;text-align:center;color:#5C4A42}
#agk-blog .agk-prose .agk-table{overflow-x:auto;border:1px solid #E8E0D9;border-radius:14px;background:#fff}
#agk-blog .agk-prose table{width:100%;border-collapse:collapse;font-size:.9em;line-height:1.5}
#agk-blog .agk-prose th,#agk-blog .agk-prose td{padding:.7em .9em;text-align:left;vertical-align:top;min-width:120px}
#agk-blog .agk-prose th{background:#F4EFEA;color:#2B211D;font-weight:700}
#agk-blog .agk-prose td{border-top:1px solid #E8E0D9}
@media (max-width:640px){#agk-blog .agk-prose{font-size:16px}#agk-blog .agk-prose h2{font-size:1.4rem}#agk-blog .agk-prose h3{font-size:1.18rem}}
@endverbatim</style>

    <article class="mx-auto max-w-6xl px-4 pb-6 pt-6 sm:px-6 lg:px-8 lg:pt-8">
        {{-- Fil d'Ariane et actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Fil d'Ariane" class="flex min-w-0 items-center gap-1.5 text-sm text-[#8A766C]">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1 font-semibold text-[#7D5A50] hover:underline">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Blog
                </a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index', ['category' => $article->category]) }}" class="truncate hover:text-[#7D5A50]">{{ $article->category }}</a>
            </nav>
            @auth
                @if (Auth::user()->is_admin)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-[#E1D7CF] bg-white px-3 text-sm font-semibold text-[#2B211D] hover:bg-[#F4EFEA]">
                        <svg class="h-4 w-4 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.2 5.2l3.6 3.6M4 20h4L19 9a2.5 2.5 0 00-3.6-3.6L4 16.4V20z"/></svg>
                        Modifier l'article
                    </a>
                @endif
            @endauth
        </div>

        {{-- En-tête de l'article --}}
        <header class="mx-auto mt-6 max-w-3xl sm:text-center">
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#7D5A50]">{{ $article->category }}</p>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl lg:text-[2.75rem] lg:leading-[1.15]">{{ $article->title }}</h1>
            @if ($article->excerpt)
                <p class="mt-4 max-w-2xl text-lg leading-relaxed text-[#5C4A42] sm:mx-auto">{{ $article->excerpt }}</p>
            @endif
            <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm text-[#8A766C] sm:justify-center">
                @if ($article->author_name)
                    <span class="inline-flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F4EFEA] text-xs font-bold text-[#7D5A50]">{{ mb_strtoupper(mb_substr($article->author_name, 0, 1)) }}</span>
                        <span class="font-semibold text-[#2B211D]">{{ $article->author_name }}</span>
                    </span>
                    <span aria-hidden="true">·</span>
                @endif
                @if ($article->published_at)
                    <time datetime="{{ $article->published_at->toDateString() }}">Publié le {{ $article->published_at->translatedFormat('j F Y') }}</time>
                @endif
                @if ($article->reading_time)
                    <span aria-hidden="true">·</span>
                    <span>{{ $article->reading_time }} min de lecture</span>
                @endif
            </div>
        </header>

        {{-- Image de couverture --}}
        <figure class="mt-8 overflow-hidden rounded-3xl bg-[#F4EFEA]">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" decoding="async" fetchpriority="high"
                 class="aspect-[16/9] w-full object-cover sm:aspect-[2/1]">
        </figure>

        {{-- Corps + colonne latérale --}}
        <div class="mt-8 gap-12 lg:mt-12 lg:grid lg:grid-cols-[minmax(0,1fr)_280px]">
            <div class="mx-auto w-full max-w-[700px]">
                @if (count($toc) >= 2)
                    <details class="mb-8 rounded-2xl border border-[#E8E0D9] bg-white p-4 lg:hidden">
                        <summary class="cursor-pointer text-sm font-bold text-[#2B211D]">Sommaire de l'article</summary>
                        <ol class="mt-3 space-y-2 text-sm">
                            @foreach ($toc as $item)
                                <li class="{{ $item['level'] === 3 && collect($toc)->contains('level', 2) ? 'pl-4' : '' }}"><a href="#{{ $item['id'] }}" class="text-[#5C4A42] hover:text-[#7D5A50]">{{ $item['text'] }}</a></li>
                            @endforeach
                        </ol>
                    </details>
                @endif

                <div class="agk-prose">
                    {!! implode("\n", $blocks) !!}
                </div>

                {{-- Partage --}}
                <div class="mt-10 rounded-2xl border border-[#E8E0D9] bg-white p-5 sm:p-6">
                    <p class="font-bold text-[#2B211D]">Cet article peut aider un autre producteur ?</p>
                    <p class="mt-1 text-sm text-[#8A766C]">Partagez-le avec vos contacts.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="https://wa.me/?text={{ $shareText }}" target="_blank" rel="noopener"
                           class="inline-flex h-10 items-center gap-2 rounded-xl bg-[#1E7A45] px-4 text-sm font-semibold text-white hover:bg-[#17633a]">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                            WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($articleUrl) }}" target="_blank" rel="noopener"
                           class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-semibold text-[#2B211D] hover:bg-[#FAF8F5]">
                            <svg class="h-4 w-4 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4a20 20 0 00-2.2-.1c-2.2 0-3.7 1.3-3.7 3.8v2.4H8v3h2.6V21h2.9z"/></svg>
                            Facebook
                        </a>
                        <button type="button" data-copy-link="{{ $articleUrl }}"
                                class="inline-flex h-10 items-center gap-2 rounded-xl border border-[#E1D7CF] bg-white px-4 text-sm font-semibold text-[#2B211D] hover:bg-[#FAF8F5]">
                            <svg class="h-4 w-4 text-[#7D5A50]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1"/></svg>
                            <span>Copier le lien</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Colonne latérale (ordinateur) --}}
            <aside class="hidden lg:block">
                <div class="sticky top-32 space-y-4">
                    @if (count($toc) >= 2)
                        <nav aria-label="Sommaire" class="rounded-2xl border border-[#E8E0D9] bg-white p-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#9A857A]">Sommaire</p>
                            <ol class="mt-3 space-y-1" style="max-height:calc(100vh - 380px);min-height:120px;overflow-y:auto">
                                @foreach ($toc as $item)
                                    <li><a href="#{{ $item['id'] }}" data-toc-link="{{ $item['id'] }}"
                                           class="block rounded-lg border-l-2 border-transparent py-1.5 pl-3 pr-2 text-sm leading-snug text-[#5C4A42] transition hover:text-[#7D5A50] {{ $item['level'] === 3 && collect($toc)->contains('level', 2) ? 'ml-3' : '' }}">{{ $item['text'] }}</a></li>
                                @endforeach
                            </ol>
                        </nav>
                    @endif
                    <div class="rounded-2xl bg-[#4A342E] p-5 text-white">
                        <p class="font-bold">Besoin de matériel, d'intrants ou de récoltes ?</p>
                        <p class="mt-1 text-sm leading-relaxed text-white/75">Contactez directement les vendeurs sur la marketplace Agrikoom.</p>
                        <a href="{{ route('products.index') }}" class="mt-4 inline-flex h-10 w-full items-center justify-center rounded-xl bg-white text-sm font-semibold text-[#4A342E] hover:bg-[#FAF8F5]">Voir les produits</a>
                    </div>
                </div>
            </aside>
        </div>
    </article>

    {{-- Articles similaires --}}
    @if ($relatedArticles->isNotEmpty())
        <section class="mt-6 border-t border-[#E8E0D9] bg-white">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <h2 class="text-xl font-extrabold sm:text-2xl">À lire aussi</h2>
                    <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-[#7D5A50] hover:underline">Tous les articles</a>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedArticles as $related)
                        @include('blog._card', ['article' => $related])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Lien vers la marketplace (mobile et tablette) --}}
    <div class="mx-auto max-w-6xl px-4 pb-4 pt-8 sm:px-6 lg:hidden">
        <div class="rounded-2xl bg-[#4A342E] p-5 text-white">
            <p class="font-bold">Besoin de matériel, d'intrants ou de récoltes ?</p>
            <p class="mt-1 text-sm text-white/75">Contactez directement les vendeurs sur la marketplace Agrikoom.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-flex h-11 w-full items-center justify-center rounded-xl bg-white text-sm font-semibold text-[#4A342E]">Voir les produits</a>
        </div>
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('#agk-blog [data-copy-link]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = btn.getAttribute('data-copy-link');
                var label = btn.querySelector('span');
                var done = function () { if (label) { label.textContent = 'Lien copié'; setTimeout(function () { label.textContent = 'Copier le lien'; }, 2000); } };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(done, function () { window.prompt('Copiez ce lien :', url); });
                } else {
                    window.prompt('Copiez ce lien :', url);
                }
            });
        });

        var links = document.querySelectorAll('#agk-blog [data-toc-link]');
        if (!links.length || !('IntersectionObserver' in window)) return;
        var setActive = function (id) {
            links.forEach(function (a) {
                var on = a.getAttribute('data-toc-link') === id;
                a.style.borderLeftColor = on ? '#7D5A50' : 'transparent';
                a.style.color = on ? '#7D5A50' : '';
                a.style.fontWeight = on ? '600' : '';
                a.style.background = on ? '#FAF8F5' : '';
            });
        };
        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) setActive(e.target.id); });
        }, { rootMargin: '-140px 0px -65% 0px' });
        links.forEach(function (a) {
            var t = document.getElementById(a.getAttribute('data-toc-link'));
            if (t) obs.observe(t);
        });
    })();
</script>
</x-app-layout>
