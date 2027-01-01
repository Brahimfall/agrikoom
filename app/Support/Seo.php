<?php

namespace App\Support;

use App\Models\Category;
use App\Models\JobOffer;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Titres, descriptions, adresses canoniques et données structurées (schema.org) des pages publiques.
 */
class Seo
{
    /** JSON-LD sûr dans une balise <script>, même avec du texte saisi par un utilisateur. */
    public static function json(array $data): string
    {
        return json_encode(
            ['@context' => 'https://schema.org'] + $data,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    public static function absolute(?string $url): string
    {
        $url = (string) $url;

        return Str::startsWith($url, ['http://', 'https://']) ? $url : url($url);
    }

    /** Page /produits : une vraie page par catégorie ; recherches, filtres et tris non indexés. */
    public static function products(Request $request, ?Category $category, int $page): array
    {
        $filtered = collect(['search', 'location', 'price_min', 'price_max', 'sort'])->contains(fn ($k) => $request->filled($k));
        $unknown = $request->filled('category') && ! $category;
        $empty = $category && (int) $category->active_count === 0;
        $text = $category ? config('seo.categories.'.$category->slug, []) : [];

        $title = $text['title'] ?? ($category ? $category->name.' à vendre au Sénégal' : 'Produits agricoles à vendre au Sénégal');
        $intro = $text['intro'] ?? null;

        return [
            'title' => $title.($page > 1 ? ' (page '.$page.')' : '').' | Agrikoom',
            'h1' => $text['h1'] ?? ($category ? $category->name.' à vendre au Sénégal' : 'Produits agricoles au Sénégal'),
            'intro' => $intro,
            'description' => Str::limit($intro ?? 'Comparez les annonces de céréales, légumes, fruits, bétail, matériel et intrants au Sénégal. Contact direct avec le vendeur, sans commission.', 152),
            'canonical' => route('products.index', array_filter([
                'category' => $category?->slug,
                'page' => $page > 1 ? $page : null,
            ])),
            'robots' => ($filtered || $unknown || $empty) ? 'noindex, follow' : null,
        ];
    }

    /** Page /emplois : chaque page de la liste a sa propre adresse ; recherches et pages vides non indexées. */
    public static function jobs(Request $request, int $page, bool $empty): array
    {
        $filtered = $request->filled('search') || $request->filled('location');

        return [
            'title' => "Offres d'emploi agricole au Sénégal".($page > 1 ? ' (page '.$page.')' : '').' — Agrikoom',
            'canonical' => route('jobs.index', $page > 1 ? ['page' => $page] : []),
            'robots' => ($filtered || ($empty && $page > 1)) ? 'noindex, follow' : null,
        ];
    }

    public static function listingTitle(Listing $listing): string
    {
        $title = Str::limit(trim(preg_replace('/\s+/u', ' ', $listing->title)), 70);
        $town = self::town($listing->location);
        $extras = array_filter([
            // Pas de répétition si le vendeur a déjà mis le prix ou la ville (Thiès = Thies) dans son titre.
            $listing->price > 0 && ! Str::contains($title, 'FCFA', true) ? number_format((float) $listing->price, 0, ',', ' ').' FCFA' : null,
            $town && ! Str::contains(Str::ascii($title), Str::ascii($town), true) ? $town : null,
        ]);
        foreach ($extras as $extra) {
            if (mb_strlen($title.' – '.$extra) <= 55) {
                $title .= ' – '.$extra;
            }
        }

        return $title.' | Agrikoom';
    }

    public static function listingDescription(Listing $listing): string
    {
        $text = self::cleanDescription($listing);

        if (mb_strlen($text) < 70) {
            $text = implode(' ', array_filter([
                rtrim($listing->title, ' .').($listing->location ? ' ('.$listing->location.').' : '.'),
                $listing->price > 0 ? 'Prix : '.number_format((float) $listing->price, 0, ',', ' ').' FCFA.' : null,
                $text !== '' ? rtrim($text, ' .').'.' : null,
                'Contactez directement le vendeur sur Agrikoom.',
            ]));
        }

        return Str::limit($text, 152);
    }

    public static function listingSchema(Listing $listing): array
    {
        $url = route('listings.show', $listing);
        $graph = [self::breadcrumb([
            ['Accueil', url('/')],
            ['Produits agricoles', route('products.index')],
            ...($listing->category ? [[config('seo.categories.'.$listing->category->slug.'.h1') ?? $listing->category->name, route('products.index', ['category' => $listing->category->slug])]] : []),
            [$listing->title, $url],
        ])];

        // Google demande un prix réel : pas de fiche produit pour « À négocier » ni pour les demandes d'achat.
        if ($listing->type === 'offer' && $listing->price > 0) {
            $graph[] = array_filter([
                '@type' => 'Product',
                'name' => $listing->title,
                'description' => self::listingDescription($listing),
                'image' => $listing->photos->map(fn ($p) => self::absolute(Storage::url($p->path)))->all(),
                'category' => $listing->category?->name,
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $url,
                    'price' => (string) (float) $listing->price,
                    'priceCurrency' => 'XOF',
                    'availability' => 'https://schema.org/'.($listing->is_available_immediately ? 'InStock' : 'PreOrder'),
                    'seller' => ['@type' => 'Organization', 'name' => $listing->user?->name ?: 'Vendeur Agrikoom'],
                ],
            ]);
        }

        return ['@graph' => $graph];
    }

    public static function jobSchema(JobOffer $job): array
    {
        $url = route('jobs.show', $job);
        $graph = [self::breadcrumb([
            ['Accueil', url('/')],
            ["Offres d'emploi", route('jobs.index')],
            [$job->title, $url],
        ])];

        $expired = $job->deadline && $job->deadline->copy()->endOfDay()->isPast();

        // Seulement si l'offre est ouverte et si les champs exigés par Google sont vraiment renseignés.
        if (! $expired && filled($job->company) && filled($job->location) && (filled($job->apply_email) || filled($job->apply_url))) {
            $body = collect([$job->summary, $job->details, $job->profile])->filter()
                ->map(fn ($t) => '<p>'.nl2br(e(trim($t)), false).'</p>')->implode('');
            $graph[] = array_filter([
                '@type' => 'JobPosting',
                'title' => $job->title,
                'description' => $body,
                'datePosted' => $job->created_at?->toDateString(),
                'validThrough' => $job->deadline?->copy()->endOfDay()->toAtomString(),
                'employmentType' => self::employmentType($job->contract_type),
                'hiringOrganization' => ['@type' => 'Organization', 'name' => $job->company],
                'jobLocation' => self::jobPlaces($job->location),
                'baseSalary' => self::monthlySalary($job->summary."\n".$job->details),
                'url' => $url,
            ]);
        }

        return ['@graph' => $graph];
    }

    /** Type de contrat au format Google, seulement s'il est écrit dans l'offre. « CDD ou CDI » donne les deux. */
    private static function employmentType(?string $contract): string|array|null
    {
        $contract = Str::lower(Str::ascii((string) $contract));
        $types = array_keys(array_filter([
            'INTERN' => preg_match('/\bstage|\bstagiaire/', $contract),
            'FULL_TIME' => preg_match('/\bcdi\b|duree indeterminee/', $contract),
            'TEMPORARY' => preg_match('/\bcdd\b|duree determinee/', $contract),
            'CONTRACTOR' => preg_match('/freelance|independant|prestation|prestataire|consultan|contrat de services?/', $contract),
        ]));

        return count($types) > 1 ? $types : ($types[0] ?? null);
    }

    /** Un lieu par ville citée, avec sa région. Rien n'est deviné si la ville est inconnue. */
    private static function jobPlaces(string $location): array
    {
        $places = SenegalPlaces::find($location) ?: [['town' => $location, 'region' => null]];
        $places = array_map(fn ($p) => ['@type' => 'Place', 'address' => array_filter([
            '@type' => 'PostalAddress',
            'addressLocality' => $p['town'],
            'addressRegion' => $p['region'],
            'addressCountry' => 'SN',
        ])], $places);

        return count($places) === 1 ? $places[0] : $places;
    }

    /** Salaire mensuel, seulement s'il est écrit clairement dans l'offre (« Salaire : 250 000 FCFA par mois »). */
    private static function monthlySalary(string $text): ?array
    {
        $amount = '(\d{2,3}(?:[\s.\x{00A0}\x{202F}]\d{3})+|\d{5,7})';
        if (! preg_match('/(?:salaire|rémunération)[^:\n.]{0,20}:\s*'.$amount.'(?:\s*(?:à|-|–)\s*'.$amount.')?\s*F\s?CFA[^.\n]{0,15}mois/iu', $text, $m)) {
            return null;
        }
        $number = fn ($v) => (int) preg_replace('/\D/', '', $v);
        $value = ['@type' => 'QuantitativeValue', 'unitText' => 'MONTH'];
        $value += filled($m[2] ?? null) ? ['minValue' => $number($m[1]), 'maxValue' => $number($m[2])] : ['value' => $number($m[1])];

        return ['@type' => 'MonetaryAmount', 'currency' => 'XOF', 'value' => $value];
    }

    public static function breadcrumb(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($i, $n) => [
                '@type' => 'ListItem', 'position' => $n + 1, 'name' => $i[0], 'item' => $i[1],
            ])->all(),
        ];
    }

    /** Retire les mentions d'import (« Source import: VEN-0014 ») et le crédit photo du texte montré par Google (le crédit reste sur la fiche). */
    private static function cleanDescription(Listing $listing): string
    {
        $text = preg_replace('/Source import\s*:\s*\S+/iu', '', strip_tags((string) $listing->description));
        $text = preg_replace("/Photo d['’]illustration\s*:[^\n]*?(?:Wikimedia Commons\.?|$)/imu", '', $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function town(?string $location): ?string
    {
        return collect(explode(',', (string) $location))->map(fn ($p) => trim($p))
            ->reject(fn ($p) => $p === '' || in_array(Str::lower($p), ['sénégal', 'senegal'], true))->last();
    }
}
