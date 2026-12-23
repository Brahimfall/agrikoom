<x-app-layout title="Installer l'application Agrikoom" description="Installez l'application Agrikoom sur Android ou iPhone : annonces agricoles, prix, emplois et contact direct avec les vendeurs au Sénégal." :canonical="route('app.page')">
<style>@verbatim
.agk-ap{background:#FAF8F5;color:#2B211D;padding:28px 16px 64px}.agk-ap>div{max-width:920px;margin:0 auto}
.agk-ap h1{font-size:32px;line-height:1.15;font-weight:800;letter-spacing:-.02em;margin:0 0 20px}
.agk-ap .t{font-size:22px;font-weight:800;letter-spacing:-.01em;margin:44px 0 14px}
.agk-ap ol{list-style:none;margin:0;padding:0;border:1px solid #E8E0D9;border-radius:18px;background:#fff}
.agk-ap ol li{display:flex;gap:16px;padding:18px 20px;border-top:1px solid #EFE8E2;line-height:1.5}.agk-ap ol li:first-child{border-top:0}
.agk-ap ol b.n{flex:none;width:32px;height:32px;border-radius:16px;background:#2B211D;color:#fff;display:grid;place-items:center;font-size:15px}
.agk-ap ol strong{display:block;font-size:16px}.agk-ap ol span{color:#5C4F49;font-size:15px}
.agk-ap .p{color:#5C4F49;font-size:16px;line-height:1.6;max-width:64ch;margin:0 0 10px}.agk-ap .p a{color:#7D5A50;font-weight:700;text-decoration:underline}
@endverbatim</style>
<div class="agk-ap"><div>
    <h1>L'application Agrikoom</h1>
    @include('application._bloc')
        <h2 class="t" id="installer" style="scroll-margin-top:120px">Sur Android</h2>
        <ol>
            <li><b class="n">1</b><div><strong>Touchez « Installer l'application »</strong><span>Utilisez Chrome, puis acceptez l'installation.</span></div></li>
            <li><b class="n">2</b><div><strong>Rien ne s'affiche ?</strong><span>Ouvrez le menu ⋮ de Chrome, puis « Installer l'application » ou « Ajouter à l'écran d'accueil ».</span></div></li>
        </ol>
        <h2 class="t">Sur iPhone</h2>
        <ol>
            <li><b class="n">1</b><div><strong>Ouvrez cette page dans Safari</strong><span>L'installation ne marche pas depuis WhatsApp ou Facebook.</span></div></li>
            <li><b class="n">2</b><div><strong>Touchez Partager</strong><span>C'est le carré avec une flèche vers le haut.</span></div></li>
            <li><b class="n">3</b><div><strong>Choisissez «&nbsp;Sur l'écran d'accueil&nbsp;»</strong><span>Puis touchez « Ajouter ».</span></div></li>
        </ol>
        <h2 class="t">Bon à savoir</h2>
        <p class="p">L'application prend très peu de place et se met à jour toute seule. {{ is_file(base_path('mobile/index.html')) ? 'Les dernières annonces restent visibles sans réseau.' : 'Une connexion Internet est nécessaire.' }}</p>
        @if (is_file(public_path('assets/app/agrikoom.apk')))
            <h2 class="t">Avec le fichier APK (Android)</h2>
            <p class="p"><a href="{{ route('app.apk') }}">Téléchargez agrikoom.apk</a>, ouvrez-le, puis autorisez votre navigateur à installer l'application quand Android le demande. Cette version ne se met pas à jour toute seule. Téléchargez-la uniquement sur agrikoom.sn.</p>
        @endif
    <h2 class="t">Besoin d'aide ?</h2>
    <p class="p">Écrivez-nous sur <a href="https://wa.me/221774882987?text={{ rawurlencode('Bonjour Agrikoom, j\'ai besoin d\'aide pour installer l\'application.') }}" target="_blank" rel="noopener">WhatsApp</a>. Consultez aussi notre <a href="{{ route('app.confidentialite') }}">politique de confidentialité</a>.</p>
</div></div>
</x-app-layout>
