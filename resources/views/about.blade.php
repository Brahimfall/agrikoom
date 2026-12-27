@php($c = config('agrikoom_app'))
<x-app-layout title="Qui sommes-nous ? Agrikoom, marketplace agricole du Sénégal"
    description="Agrikoom est une marketplace agricole sénégalaise : annonces gratuites, contact direct avec le vendeur, sans commission. Découvrez qui nous sommes et comment nous contacter."
    :canonical="route('about')">
    <x-slot name="head">
        <script type="application/ld+json">
        {!! \App\Support\Seo::json(['@type' => 'AboutPage', 'name' => 'Qui sommes-nous ?', 'url' => route('about'), 'inLanguage' => 'fr-SN', 'mainEntity' => ['@id' => url('/').'#organisation']]) !!}
        </script>
        <script type="application/ld+json">
        {!! \App\Support\Seo::json(\App\Support\Geo::faqSchema()) !!}
        </script>
    </x-slot>
    <style>
        #agk-apropos{background:#FAF8F5;color:#2B211D;padding:32px 16px 64px}
        #agk-apropos article{max-width:720px;margin:0 auto;font-size:16px;line-height:1.65}
        #agk-apropos h1{font-size:30px;line-height:1.2;font-weight:800;letter-spacing:-.02em;margin:0 0 14px}
        #agk-apropos h2{font-size:20px;line-height:1.3;font-weight:800;margin:32px 0 8px}
        #agk-apropos h3{font-size:17px;line-height:1.35;font-weight:700;margin:20px 0 4px}
        #agk-apropos p{margin:0 0 12px}
        #agk-apropos ul{list-style:disc;padding-left:22px;margin:0 0 12px}
        #agk-apropos li{margin:6px 0}
        #agk-apropos a{color:#7D5A50;font-weight:700;text-decoration:underline}
        #agk-apropos a.bouton{display:inline-block;margin-top:12px;padding:13px 22px;border-radius:12px;background:#7D5A50;color:#fff;text-decoration:none}
        @media (min-width:640px){#agk-apropos{padding-top:48px}#agk-apropos h1{font-size:38px}}
    </style>
    <div id="agk-apropos">
        <article>
            <h1>Agrikoom, la marketplace agricole du Sénégal</h1>
            <p>Agrikoom est une plateforme sénégalaise de petites annonces dédiée à l'agriculture. Producteurs, éleveurs, pépiniéristes et commerçants y présentent leurs produits, et les acheteurs les contactent directement.</p>

            <h2>Ce que vous trouvez sur Agrikoom</h2>
            <ul>
                <li><a href="{{ route('products.index') }}">Des annonces agricoles</a> : céréales, légumes, fruits, élevage, matériel, intrants, plants et terrains.</li>
                <li><a href="{{ route('jobs.index') }}">Des offres d'emploi</a> du secteur agricole et agroalimentaire.</li>
                <li><a href="{{ route('blog.index') }}">Des conseils pratiques</a> pour vos cultures et vos projets.</li>
                <li><a href="{{ route('prices.index') }}">Des prix indicatifs</a>, calculés à partir des annonces publiées sur le site.</li>
                <li><a href="{{ url('/application') }}">Une application</a> pour utiliser Agrikoom sur votre téléphone.</li>
            </ul>

            <h2>Comment ça marche</h2>
            <p>Publier une annonce est gratuit et Agrikoom ne prend pas de commission. L'acheteur contacte le vendeur par WhatsApp ou par téléphone, puis la vente se fait directement entre eux. Agrikoom n'encaisse pas d'argent et ne livre pas.</p>
            <p>Voyez toujours la marchandise avant de payer et ne versez rien d'avance.</p>

            <h2>Questions fréquentes</h2>
            @foreach (\App\Support\Geo::faq() as [$question, $reponse])
                <h3>{{ $question }}</h3>
                <p>{{ $reponse }}</p>
            @endforeach

            <h2>Qui édite Agrikoom</h2>
            <p>{{ $c['editeur'] }}, {{ $c['adresse'] }}.</p>

            <h2>Nous contacter</h2>
            <p>WhatsApp : <a href="https://wa.me/{{ $c['whatsapp_aide'] }}">+221 77 488 29 87</a>@if ($c['email'])<br>E-mail : <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a>@endif</p>
            <p>Suivez-nous : @foreach (config('seo.social', []) as $reseau => $lien)<a href="{{ $lien }}" target="_blank" rel="noopener">{{ $reseau }}</a>@if (! $loop->last) · @endif @endforeach</p>
            <a class="bouton" href="{{ route('listings.create') }}">Publier une annonce</a>
        </article>
    </div>
</x-app-layout>
