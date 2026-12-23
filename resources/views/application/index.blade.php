<x-app-layout title="Télécharger l'application Agrikoom pour Android" description="Téléchargez l'application Agrikoom pour Android : annonces agricoles, prix, emplois et contact direct avec les vendeurs au Sénégal." :canonical="route('app.page')">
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
    @if (is_file(public_path('assets/app/agrikoom.apk')))
        @include('application._bloc')
        <h2 class="t">Installer l'application</h2>
        <ol>
            <li><b class="n">1</b><div><strong>Téléchargez le fichier</strong><span>Touchez « Télécharger l'application » depuis votre téléphone Android.</span></div></li>
            <li><b class="n">2</b><div><strong>Ouvrez-le</strong><span>Touchez la notification de téléchargement, ou cherchez agrikoom.apk dans vos téléchargements.</span></div></li>
            <li><b class="n">3</b><div><strong>Autorisez l'installation</strong><span>Android demande votre accord, car l'application n'est pas encore sur le Play Store. Autorisez votre navigateur, puis revenez en arrière.</span></div></li>
            <li><b class="n">4</b><div><strong>Touchez « Installer »</strong><span>Agrikoom apparaît ensuite avec vos autres applications.</span></div></li>
        </ol>
        <h2 class="t">Avant d'installer</h2>
        <p class="p">Téléchargez Agrikoom uniquement sur agrikoom.sn. Une fois l'application installée, vous pouvez retirer l'autorisation donnée à votre navigateur dans les paramètres du téléphone.</p>
        <p class="p">Cette version ne se met pas à jour toute seule. Revenez sur cette page de temps en temps pour prendre la dernière.</p>
    @else
        <p class="p">L'application Android arrive bientôt. En attendant, toutes les annonces sont sur le <a href="{{ route('listings.index') }}">site Agrikoom</a>.</p>
    @endif
    <h2 class="t">Vous avez un iPhone ?</h2>
    <p class="p">L'application n'existe que sur Android pour le moment. Sur iPhone, utilisez le <a href="{{ route('listings.index') }}">site Agrikoom</a> dans Safari.</p>
    <h2 class="t">Besoin d'aide ?</h2>
    <p class="p">Écrivez-nous sur <a href="https://wa.me/221774882987?text={{ rawurlencode('Bonjour Agrikoom, j\'ai besoin d\'aide pour installer l\'application.') }}" target="_blank" rel="noopener">WhatsApp</a>. Consultez aussi notre <a href="{{ route('app.confidentialite') }}">politique de confidentialité</a>.</p>
</div></div>
</x-app-layout>
