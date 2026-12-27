@extends('app-legal.cadre')
@section('titre', 'Politique de confidentialité')
@section('texte')
<h1>Politique de confidentialité</h1>
<p class="d">Application et site Agrikoom. En vigueur depuis le {{ \Illuminate\Support\Carbon::parse('2026-12-23')->locale('fr')->isoFormat('D MMMM YYYY') }}.</p>
<p>Agrikoom met en relation des vendeurs et des acheteurs de produits agricoles au Sénégal. Cette page explique quelles informations nous utilisons et pourquoi.</p>
<h2>Consulter sans compte</h2>
<p>Vous pouvez voir les annonces, les offres d'emploi et les conseils sans créer de compte. Votre région, vos favoris et vos brouillons restent dans votre téléphone.</p>
<h2>Ce que nous enregistrons</h2>
<ul>
<li><b>Votre compte :</b> nom, numéro de téléphone, région ou localité, activité, mot de passe (sous forme chiffrée), et adresse e-mail si vous en donnez une.</li>
<li><b>Connexion avec Google :</b> votre nom, votre adresse e-mail, votre photo de profil et l'identifiant de votre compte Google. Nous n'avons jamais accès à votre mot de passe Google ni à vos messages.</li>
<li><b>Vos annonces :</b> titre, produit, quantité, prix, lieu, description et photos que vous choisissez.</li>
<li><b>Les prises de contact :</b> quand quelqu'un touche « WhatsApp » ou « Appeler », nous enregistrons l'annonce, la date, l'adresse IP et le type d'appareil, pour compter les contacts et repérer les abus.</li>
<li><b>Notifications :</b> si vous les activez, l'adresse technique fournie par votre navigateur pour vous les envoyer. Elle n'est pas reliée à votre compte. Vous pouvez les désactiver à tout moment dans « Mon compte » de l'application ou en bas du site : cette adresse est alors effacée.</li>
<li><b>Données techniques :</b> cookies de connexion, adresse IP et journaux du serveur, nécessaires à la sécurité.</li>
</ul>
<p>L'application ne lit ni vos contacts, ni votre position GPS, ni vos photos autres que celles que vous sélectionnez.</p>
<h2>Ce qui est public</h2>
<p>Quand vous publiez une annonce, tout le monde peut voir votre nom, votre lieu, votre annonce, sa date et votre numéro de téléphone, pour que les acheteurs puissent vous joindre.</p>
<h2>Avec qui nous partageons</h2>
<ul>
<li>Notre hébergeur, qui stocke les données du site.</li>
<li>Google, si vous choisissez la connexion avec Google. Le site, sur ordinateur comme dans le navigateur d'un téléphone, utilise aussi Google Analytics pour mesurer les visites. L'application installée ne l'utilise pas.</li>
<li>Le service de notification de votre navigateur (Google pour Chrome, Mozilla pour Firefox, Apple pour Safari, Microsoft pour Edge), si vous activez les notifications.</li>
<li>WhatsApp (Meta), qui reçoit votre numéro pour vous envoyer un code de vérification, et quand vous écrivez à un vendeur.</li>
</ul>
<p>Nous ne vendons pas vos données et l'application n'affiche pas de publicité.</p>
<h2>Durée de conservation</h2>
<p>Votre compte et vos annonces sont conservés tant que votre compte existe. Quand vous le supprimez, ils sont effacés tout de suite de notre base. Des copies peuvent rester un temps limité dans les sauvegardes et les journaux de sécurité.</p>
<h2>Vos droits</h2>
<p>Vous pouvez consulter et corriger vos informations dans « Mes informations », supprimer une annonce à tout moment et <a href="{{ url('/suppression-compte') }}">supprimer votre compte</a>. La loi sénégalaise n° 2008-12 sur la protection des données personnelles vous donne aussi un droit d'accès, de rectification et d'opposition. Vous pouvez saisir la Commission de protection des données personnelles (CDP).</p>
<h2>Enfants</h2>
<p>Agrikoom s'adresse aux personnes de 18 ans et plus.</p>
<h2>Sécurité</h2>
<p>Les échanges avec le site sont chiffrés. Si nous modifions cette politique, la nouvelle version sera publiée sur cette page.</p>
@endsection
