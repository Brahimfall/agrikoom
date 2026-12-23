@extends('app-legal.cadre')
@section('titre', 'Conditions d\'utilisation')
@section('texte')
<h1>Conditions d'utilisation</h1>
<p class="d">Application et site Agrikoom. En vigueur depuis le {{ \Illuminate\Support\Carbon::parse('2026-12-23')->locale('fr')->isoFormat('D MMMM YYYY') }}.</p>
<h2>Le service</h2>
<p>Agrikoom publie des annonces agricoles. La vente se fait directement entre le vendeur et l'acheteur. Agrikoom n'encaisse pas d'argent, ne livre pas et n'est pas partie à la vente.</p>
<h2>Votre compte</h2>
<p>Vous devez avoir au moins 18 ans et donner un nom et un numéro exacts. Vous êtes responsable de ce qui est publié depuis votre compte.</p>
<h2>Ce que vous publiez</h2>
<p>Vos annonces doivent être vraies : produit réel, prix réel, photos qui correspondent. Vous gardez vos droits sur vos textes et vos photos, et vous nous autorisez à les afficher sur Agrikoom.</p>
<h2>Ce qui est interdit</h2>
<ul>
<li>Les arnaques, les fausses annonces et les demandes d'argent avant livraison.</li>
<li>Les produits illégaux, volés, contrefaits ou dangereux, dont les pesticides non homologués, les armes, les drogues et les espèces protégées.</li>
<li>Les insultes, les menaces, le harcèlement et les propos haineux ou discriminatoires.</li>
<li>Les contenus sexuels, violents ou choquants. Tout contenu qui exploite ou met en danger un enfant est retiré et signalé aux autorités.</li>
<li>Les informations personnelles d'une autre personne sans son accord.</li>
</ul>
<h2>Signaler et bloquer</h2>
<p>Chaque annonce et chaque vendeur peut être signalé dans l'application. Vous pouvez aussi bloquer un vendeur : ses annonces ne s'affichent plus pour vous. Nous examinons les signalements et pouvons retirer une annonce ou fermer un compte.</p>
<h2>Prudence</h2>
<p>Voyez la marchandise avant de payer et ne versez rien d'avance.</p>
<h2>Fin d'utilisation</h2>
<p>Vous pouvez <a href="{{ url('/suppression-compte') }}">supprimer votre compte</a> à tout moment. Le droit sénégalais s'applique.</p>
@endsection
