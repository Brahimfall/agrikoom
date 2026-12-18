@php
    $photos = [
        ['Céréales', 'Marché aux grains de Dan Daura (Nigeria)', 'Friday musa', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Grains_market_at_Dan_Daura_village,_Kaduna_State_01.jpg', 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr'],
        ['Légumes', 'Marché de Case Ba, Parcelles Assainies (Sénégal)', 'Pacocreat', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:L%C3%A9gumes_March%C3%A9_Case_ba_Parcelle_(_S%C3%A9n%C3%A9gal_)_07.jpg', 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr'],
        ['Élevage', 'Moutons de Tabaski sur la plage de Ngor (Dakar)', 'Tbo47', 'CC0', 'https://commons.wikimedia.org/wiki/File:Moutons_pour_la_Tabaski_sur_la_plage_de_Ngor_%C3%A0_Dakar.jpg', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr'],
        ['Fruits', 'Vendeuses de mangues et de fruits (Sénégal)', 'Francis Tapon', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Senegalese_women_selling_mangoes_and_other_fruits.jpg', 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr'],
        ['Intrants', 'Sacs de fumier organique', 'Ini-Idara David', 'CC0', 'https://commons.wikimedia.org/wiki/File:Sacks_Of_Organic_Manure_Ready_for_Agricultural_Use.jpg', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr'],
        ['Tubercules', 'Manioc au marché du lundi, Kaduna (Nigeria)', 'Dorcas Atule', 'CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Cassava_at_monday_market_kaduna_state_Nigeria_01.jpg', 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr'],
        ['Pépinières', 'Jeunes plants en pépinière (Sénégal)', 'AmadouSall10', 'CC0', 'https://commons.wikimedia.org/wiki/File:P%C3%A9pini%C3%A8re.jpg', 'https://creativecommons.org/publicdomain/zero/1.0/deed.fr'],
    ];
@endphp
<x-app-layout title="Crédits photos — Agrikoom Sénégal" description="Auteurs et licences des photographies utilisées sur Agrikoom.">
    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-md border border-slate-200 bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-bold text-slate-950">Crédits photos</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Les photos des rubriques de la page d'accueil proviennent de Wikimedia Commons. Elles sont utilisées
                    selon leur licence. Les photos d'illustration des annonces sont créditées dans la description de chaque annonce.
                </p>
                <ul class="mt-5 space-y-2 text-sm text-slate-700">
                    @foreach ($photos as [$rubrique, $sujet, $auteur, $licence, $source, $lienLicence])
                        <li class="rounded-md bg-slate-50 p-3">
                            <span class="font-bold text-slate-900">{{ $rubrique }}</span> — {{ $sujet }}.
                            Photo : {{ $auteur }}, <a href="{{ $lienLicence }}" class="font-semibold text-[#7D5A50] underline" rel="license noopener" target="_blank">{{ $licence }}</a>,
                            <a href="{{ $source }}" class="font-semibold text-[#7D5A50] underline" rel="noopener" target="_blank">voir la source</a>.
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
