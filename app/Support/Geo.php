<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Category;
use App\Models\Listing;
use App\Models\MarketPrice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Contenus courts et vérifiables, faciles à citer par Google, ChatGPT, Perplexity, Gemini ou Claude.
 * Les données structurées reprennent toujours exactement le texte visible sur la page.
 */
class Geo
{
    /** Questions fréquentes de la page « Qui sommes-nous ». Chaque réponse se comprend seule. */
    public static function faq(): array
    {
        return [
            ["Qu'est-ce qu'Agrikoom ?", "Agrikoom (agrikoom.sn) est une marketplace agricole sénégalaise : un site de petites annonces où producteurs, éleveurs, pépiniéristes et commerçants vendent leurs produits directement aux acheteurs."],
            ['Comment vendre ses produits agricoles en ligne au Sénégal ?', "Sur Agrikoom, créez un compte, puis publiez une annonce avec une photo, un prix, une quantité et une localité. Les acheteurs vous contactent directement par WhatsApp ou par téléphone."],
            ['Combien coûte une annonce sur Agrikoom ?', 'Publier une annonce sur Agrikoom est gratuit et le site ne prend pas de commission sur les ventes.'],
            ['Que peut-on acheter et vendre sur Agrikoom ?', "Des céréales, des légumes, des fruits, des animaux d'élevage, du matériel agricole, des intrants, des plants de pépinière et des terrains agricoles. Le site publie aussi des offres d'emploi du secteur agricole et agroalimentaire."],
            ['Agrikoom gère-t-il le paiement et la livraison ?', "Non. L'acheteur et le vendeur s'entendent directement sur le paiement et la livraison. Voyez toujours la marchandise avant de payer et ne versez rien d'avance."],
            ['Combien de temps une annonce reste-t-elle en ligne ?', 'Une annonce reste visible '.Listing::MONTHS_ONLINE.' mois. Le vendeur peut ensuite la renouveler.'],
            ["D'où viennent les prix du marché affichés sur Agrikoom ?", 'Ce sont des fourchettes indicatives calculées à partir des prix publiés dans les annonces du site. Elles ne remplacent pas les relevés officiels.'],
        ];
    }

    /** Fichier /llms.txt (llmstxt.org) : résumé du site pour les assistants IA. Mêmes textes que les pages publiques. */
    public static function llms(): string
    {
        $line = fn (string $title, string $url, ?string $note = null) => '- ['.str_replace(['[', ']'], ['(', ')'], self::oneLine($title)).']('.$url.')'
            .(filled($note) ? ' : '.self::oneLine($note) : '');
        $prices = self::prices();

        $categories = Category::query()->where('is_active', true)
            ->whereHas('listings', fn ($q) => $q->active()->where('type', 'offer'))->orderBy('name')->get()
            ->map(fn (Category $c) => $line(config('seo.categories.'.$c->slug.'.h1') ?? $c->name, route('products.index', ['category' => $c->slug])));
        $articles = Article::query()->published()->limit(50)->get()
            ->map(fn (Article $a) => $line($a->title, route('blog.show', $a->slug), Str::limit(strip_tags((string) $a->excerpt), 160)));

        $sections = [
            '# Agrikoom',
            "> Agrikoom (agrikoom.sn) est une marketplace agricole sénégalaise : un site de petites annonces où producteurs, éleveurs, pépiniéristes et commerçants vendent leurs produits directement aux acheteurs. Publication gratuite, sans commission.",
            "Agrikoom n'encaisse pas d'argent et ne livre pas : l'acheteur contacte le vendeur par WhatsApp ou par téléphone. Le site est en français et les prix sont en FCFA (XOF).",
            "## Pages principales\n\n".implode("\n", array_filter([
                $line('Produits agricoles à vendre', route('products.index'), 'toutes les annonces en cours'),
                $prices->isNotEmpty() ? $line('Prix agricoles au Sénégal', route('prices.index'), 'fourchettes indicatives calculées à partir des annonces du site, mises à jour le '.self::pricesDate($prices)->locale('fr')->isoFormat('LL')) : null,
                $line("Offres d'emploi", route('jobs.index'), 'secteur agricole et agroalimentaire au Sénégal'),
                $line('Blog', route('blog.index'), 'guides pratiques et conseils agricoles'),
                $line('Qui sommes-nous ?', route('about'), 'présentation, questions fréquentes et contact'),
            ])),
            $categories->isNotEmpty() ? "## Catégories de produits\n\n".$categories->implode("\n") : null,
            $articles->isNotEmpty() ? "## Articles du blog\n\n".$articles->implode("\n") : null,
            "## Questions fréquentes\n\n".implode("\n\n", array_map(fn ($qa) => '**'.$qa[0].'** '.$qa[1], self::faq())),
            "## Contact\n\n- Éditeur : ".config('agrikoom_app.editeur').', '.config('agrikoom_app.adresse')."\n- E-mail : ".config('agrikoom_app.email')
                .collect(config('seo.social', []))->map(fn ($url, $name) => "\n- ".$name.' : '.$url)->implode(''),
            "## Optional\n\n".$line('Plan du site', route('sitemap'), 'toutes les adresses publiques, au format XML'),
        ];

        return implode("\n\n", array_filter($sections))."\n";
    }

    private static function oneLine(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5)));
    }

    public static function faqSchema(): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($qa) => [
                '@type' => 'Question',
                'name' => $qa[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
            ], self::faq()),
        ];
    }

    /** @return Collection<int, MarketPrice> */
    public static function prices(): Collection
    {
        return MarketPrice::query()->active()->get();
    }

    public static function pricesDate(Collection $prices): ?Carbon
    {
        return $prices->max('updated_at');
    }

    /** « Oignon : 10 000 – 15 000 FCFA (sac de 25 kg). » Une phrase complète, avec sa source et sa date. */
    public static function priceSentence(MarketPrice $price): string
    {
        return $price->product_name.' : '.$price->price_range
            .(filled($price->unit) ? ' ('.Str::lcfirst($price->unit).')' : '')
            .', selon les annonces publiées sur Agrikoom, au '.$price->updated_at->locale('fr')->isoFormat('LL').'.';
    }

    public static function pricesTitle(Collection $prices): string
    {
        $names = $prices->pluck('product_name')->map(fn ($n) => Str::lower(trim(explode('/', $n)[0])))->unique()->take(3)->implode(', ');

        return 'Prix agricoles au Sénégal'.($names !== '' ? ' : '.$names : '');
    }

    public static function pricesSchema(Collection $prices): array
    {
        $url = route('prices.index');
        $graph = [Seo::breadcrumb([['Accueil', url('/')], ['Prix agricoles au Sénégal', $url]])];

        if ($prices->isNotEmpty()) {
            $graph[] = [
                '@type' => 'Dataset',
                'name' => 'Prix indicatifs des produits agricoles au Sénégal',
                'description' => 'Fourchettes de prix en FCFA calculées à partir des prix publiés dans les annonces Agrikoom, par produit et par unité de vente.',
                'url' => $url,
                'inLanguage' => 'fr-SN',
                'isAccessibleForFree' => true,
                'dateModified' => self::pricesDate($prices)->toAtomString(),
                'spatialCoverage' => ['@type' => 'Place', 'name' => 'Sénégal'],
                'creator' => ['@id' => url('/').'#organisation'],
                'variableMeasured' => $prices->map(fn (MarketPrice $p) => array_filter([
                    '@type' => 'PropertyValue',
                    'name' => 'Prix : '.$p->product_name,
                    'value' => $p->price_range,
                    'unitText' => $p->unit,
                ]))->values()->all(),
            ];
        }

        return ['@graph' => $graph];
    }
}
