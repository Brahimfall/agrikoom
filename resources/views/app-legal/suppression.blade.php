@extends('app-legal.cadre')
@section('titre', 'Supprimer mon compte')
@section('texte')
<h1>Supprimer mon compte Agrikoom</h1>
@if (session('fait'))
<p class="o"><b>Votre compte est supprimé.</b> Vos annonces ne sont plus en ligne.</p>
@else
<p>Cette page concerne les comptes ouverts dans l'application ou sur le site Agrikoom.</p>
<h2>Ce qui est effacé</h2>
<p>Votre nom, votre téléphone, votre e-mail, votre mot de passe, toutes vos annonces, leurs photos et les contacts reçus. La suppression est immédiate et définitive.</p>
<h2>Ce qui peut rester un temps limité</h2>
<p>Des copies dans les sauvegardes et les journaux de sécurité du serveur.</p>
@if ($user)
<form method="POST" action="{{ url('/suppression-compte') }}">
@csrf
<div>Compte : <b>{{ $user->name }}</b></div>
@if (filled($user->password))<label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>@endif
<label><input type="checkbox" name="confirmer" value="1" required> Je veux supprimer mon compte et mes annonces</label>
@foreach ($errors->all() as $e)<div class="e">{{ $e }}</div>@endforeach
<button>Supprimer définitivement</button>
</form>
@else
<h2>Comment faire</h2>
<p>Dans l'application : <b>Compte</b>, puis <b>Supprimer mon compte</b>. Ici : connectez-vous, puis confirmez.</p>
<a class="b" href="{{ url('/login') }}">Me connecter</a>
<p>Vous n'arrivez plus à vous connecter ? <a href="https://wa.me/{{ config('agrikoom_app.whatsapp_aide') }}?text={{ rawurlencode('Bonjour, je souhaite supprimer mon compte Agrikoom.') }}">Demandez la suppression sur WhatsApp</a>, depuis le numéro du compte.</p>
@endif
@endif
@endsection
