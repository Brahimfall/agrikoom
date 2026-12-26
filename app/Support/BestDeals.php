<?php

namespace App\Support;

use App\Models\Listing;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * « Les moins chers du marché » : pour chaque produit comparable, l'offre active la moins chère
 * par rapport à la moyenne des autres annonces. Rien n'est saisi à la main.
 *
 * Une annonce n'est comparée que si son prix se ramène à une même unité : le kilo (kg, tonne ou sac
 * dont le poids est écrit), la pièce pour les poulets, le plateau pour les œufs.
 */
class BestDeals
{
    /** Écart minimal, en %, sous la moyenne des autres annonces. */
    private const MIN_GAP = 5;

    /** Produit => [mots recherchés, mots exclus, unité de comparaison]. */
    private const PRODUCTS = [
        'Riz local' => ['riz', 'thai|importe|parfume|son de riz|paddy', 'kg'],
        'Oignon' => ['oignons?', '', 'kg'],
        'Pomme de terre' => ['pommes? de terre', '', 'kg'],
        'Piment' => ['piments?', '', 'kg'],
        'Tomate' => ['tomates?', 'concentre', 'kg'],
        'Gombo' => ['gombos?', '', 'kg'],
        'Carotte' => ['carottes?', '', 'kg'],
        'Chou' => ['choux?', '', 'kg'],
        'Aubergine' => ['aubergines?', '', 'kg'],
        'Poivron' => ['poivrons?', '', 'kg'],
        'Niébé' => ['niebe', '', 'kg'],
        'Arachide' => ['arachides?', 'cajou|huile|pate', 'kg'],
        'Mil' => ['mil', '', 'kg'],
        'Maïs' => ['mais', 'pop ?corn', 'kg'],
        'Citron' => ['citrons?', '', 'kg'],
        'Mangue' => ['mangues?', '', 'kg'],
        'Papaye' => ['papayes?', '', 'kg'],
        'Pastèque' => ['pasteques?', '', 'kg'],
        'Poulet de chair' => ['poulets?', 'pondeuse|poussin|aliment', 'pièce'],
        'Œufs' => ['oeufs?', 'caille|couveuse|feconde', 'plateau'],
    ];

    /** @return Collection<int, object{listing: Listing, product: string, percent: int, unit_price: int, average: int, unit: string, offers: int}> indexée par identifiant d'annonce */
    public static function get(int $limit = 10): Collection
    {
        $listings = Listing::query()
            ->active()
            ->where('type', 'offer')
            ->where('price', '>', 0)
            ->whereHas('category', fn ($query) => $query->whereIn('slug', ['cereales', 'legumes', 'fruits', 'tubercules', 'elevage']))
            ->with(['photos', 'user:id,name,location'])
            ->get();

        $deals = collect();

        foreach (self::PRODUCTS as $product => [$words, $excluded, $unit]) {
            $offers = $listings
                ->filter(fn (Listing $listing) => self::matches($listing, $words, $excluded))
                ->map(fn (Listing $listing) => ['listing' => $listing, 'price' => self::unitPrice($listing, $unit)])
                ->filter(fn (array $offer) => $offer['price'] !== null);

            // Un prix très loin des autres est presque toujours une erreur de saisie.
            $median = (float) $offers->median('price');
            $offers = $offers
                ->filter(fn (array $offer) => $offer['price'] >= $median / 3 && $offer['price'] <= $median * 3)
                ->sortBy([['price', 'asc'], [fn ($a, $b) => $b['listing']->id <=> $a['listing']->id]])
                ->values();

            if ($offers->isEmpty()) {
                continue;
            }

            $best = $offers->first();
            $others = $offers->filter(fn (array $offer) => $offer['listing']->user_id !== $best['listing']->user_id);
            if ($others->isEmpty()) {
                continue;
            }

            $average = (float) $others->avg('price');
            $percent = (int) round((1 - $best['price'] / $average) * 100);
            if ($percent < self::MIN_GAP || $deals->has($best['listing']->id)) {
                continue;
            }

            $deals->put($best['listing']->id, (object) [
                'listing' => $best['listing'],
                'product' => $product,
                'percent' => $percent,
                'unit_price' => (int) round($best['price']),
                'average' => (int) round($average),
                'unit' => $unit,
                'offers' => $others->count() + 1,
            ]);
        }

        return $deals->sortByDesc('percent')->take($limit);
    }

    private static function matches(Listing $listing, string $words, string $excluded): bool
    {
        $text = self::plain($listing->product.' '.$listing->title);
        $never = 'semences?|semis|plants?|pepinieres?|sacs? vides?|machine|decorti\w*'.($excluded !== '' ? '|'.$excluded : '');

        return preg_match('/\b(?:'.$words.')\b/', $text) === 1
            && preg_match('/\b(?:'.$never.')\b/', $text) !== 1;
    }

    /** Prix ramené à l'unité de comparaison, ou null si l'annonce ne permet pas de le savoir. */
    private static function unitPrice(Listing $listing, string $unit): ?float
    {
        $price = (float) $listing->price;
        $own = self::plain((string) $listing->unit);

        if ($unit !== 'kg') {
            $accepted = $unit === 'plateau' ? ['plateau', 'plateaux'] : ['piece', 'unite', 'tete'];

            return in_array($own, $accepted, true) ? $price : null;
        }

        $weight = match (true) {
            in_array($own, ['kg', 'kilo', 'kilogramme'], true) => 1,
            in_array($own, ['tonne', 'tonnes'], true) => 1000,
            str_starts_with($own, 'sac') => self::bagWeight($listing),
            default => null,
        };

        // Sous 20 FCFA le kilo, l'unité de l'annonce est fausse (ex. prix au kilo saisi « à la tonne »).
        return $weight && $price / $weight >= 20 ? $price / $weight : null;
    }

    private static function bagWeight(Listing $listing): ?int
    {
        foreach ([$listing->unit, $listing->title, $listing->description] as $text) {
            if (preg_match('/\bsacs?(?: de)? (\d{1,3}) ?(?:kg|kilos?)\b/', self::plain((string) $text), $found)) {
                return (int) $found[1] ?: null;
            }
        }

        return null;
    }

    private static function plain(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', Str::lower(Str::ascii($text))));
    }
}
