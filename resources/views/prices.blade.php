@php
    use App\Support\Geo;
    $date = Geo::pricesDate($prices);
    $titre = Geo::pricesTitle($prices);
@endphp
<x-app-layout :title="$titre.(mb_strlen($titre) <= 55 ? ' | Agrikoom' : '')"
    description="Prix indicatifs des produits agricoles au Sénégal en FCFA, par sac ou par kilo, calculés à partir des annonces publiées sur Agrikoom. Date de mise à jour et méthode."
    :canonical="route('prices.index')"
    :robots="$prices->isEmpty() ? 'noindex, follow' : null">
    <x-slot name="head">
        <script type="application/ld+json">
        {!! \App\Support\Seo::json(Geo::pricesSchema($prices)) !!}
        </script>
    </x-slot>
    <style>
        #agk-prix{background:#FAF8F5;color:#2B211D;padding:32px 16px 64px}
        #agk-prix article{max-width:820px;margin:0 auto;font-size:16px;line-height:1.65}
        #agk-prix h1{font-size:30px;line-height:1.2;font-weight:800;letter-spacing:-.02em;margin:0 0 14px}
        #agk-prix h2{font-size:20px;line-height:1.3;font-weight:800;margin:32px 0 8px}
        #agk-prix p{margin:0 0 12px}
        #agk-prix ul{list-style:disc;padding-left:22px;margin:0 0 12px}
        #agk-prix li{margin:6px 0}
        #agk-prix a{color:#7D5A50;font-weight:700;text-decoration:underline}
        #agk-prix .cadre{overflow-x:auto;border:1px solid #E8E0D9;border-radius:14px;background:#fff;margin:20px 0}
        #agk-prix table{width:100%;border-collapse:collapse;font-size:15px}
        #agk-prix th,#agk-prix td{padding:12px 14px;text-align:left;vertical-align:top}
        #agk-prix th{background:#F4EFEA;font-weight:700}
        #agk-prix td{border-top:1px solid #E8E0D9}
        #agk-prix td.montant{font-weight:800;white-space:nowrap}
        @media (min-width:640px){#agk-prix{padding-top:48px}#agk-prix h1{font-size:38px}}
        @media (max-width:639px){#agk-prix th,#agk-prix td{padding:10px;font-size:14px}#agk-prix td.montant{white-space:normal}}
    </style>
    <div id="agk-prix">
        <article>
            <h1>Prix des produits agricoles au Sénégal</h1>
            @if ($prices->isEmpty())
                <p>Aucun prix n'est disponible pour le moment. <a href="{{ route('products.index') }}">Voir les annonces en cours</a>.</p>
            @else
                <p>Fourchettes de prix en FCFA calculées à partir des annonces publiées sur Agrikoom. Dernière mise à jour : <time datetime="{{ $date->toDateString() }}">{{ $date->locale('fr')->isoFormat('LL') }}</time>.</p>
                <div class="cadre">
                    <table>
                        <thead><tr><th scope="col">Produit</th><th scope="col">Prix indicatif</th><th scope="col">Unité</th></tr></thead>
                        <tbody>
                            @foreach ($prices as $prix)
                                <tr><td>{{ $prix->product_name }}</td><td class="montant">{{ $prix->price_range }}</td><td>{{ $prix->unit ?: '—' }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h2>Les prix en une phrase</h2>
                <ul>
                    @foreach ($prices as $prix)
                        <li>{{ Geo::priceSentence($prix) }}</li>
                    @endforeach
                </ul>

                <h2>Comment ces prix sont calculés</h2>
                <p>Les fourchettes sont établies à partir des prix publiés dans les annonces du site, pour une même unité de vente. Ce sont des prix demandés par les vendeurs, pas des prix de vente constatés ni des relevés officiels. Ils varient selon la localité, la qualité, la quantité et la saison.</p>
                <p>Vous pouvez citer ces prix en indiquant « Source : Agrikoom » et la date de mise à jour.</p>
            @endif

            <h2>Voir les offres</h2>
            <ul>
                @foreach ($categories as $categorie)
                    <li><a href="{{ route('products.index', ['category' => $categorie->slug]) }}">{{ config('seo.categories.'.$categorie->slug.'.h1') ?? $categorie->name }}</a> ({{ $categorie->active_count }} {{ $categorie->active_count > 1 ? 'annonces' : 'annonce' }})</li>
                @endforeach
            </ul>
        </article>
    </div>
</x-app-layout>
