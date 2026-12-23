<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('titre') · Agrikoom</title>
<style>
body{margin:0;background:#FAF8F5;color:#2B211D;font:17px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
main{max-width:680px;margin:0 auto;padding:28px 20px 64px}
h1{font-size:28px;line-height:1.2;margin:18px 0 6px}h2{font-size:19px;margin:30px 0 6px}
a{color:#7D5A50}.d{color:#6B5E57;margin:0}li{margin:5px 0}
form{display:grid;gap:14px;margin-top:22px;padding:20px;background:#fff;border:1px solid #E8E0D9;border-radius:14px}
input[type=password]{width:100%;box-sizing:border-box;height:50px;padding:0 14px;font:inherit;border:1.5px solid #D7C7BC;border-radius:12px;margin-top:6px}
button,.b{display:block;text-align:center;border:0;border-radius:14px;padding:15px;font:700 17px system-ui;background:#B3261E;color:#fff;text-decoration:none;cursor:pointer}
.b{background:#7D5A50;margin-top:14px}.e{color:#B3261E;font-weight:700}.o{background:#E7F3EA;padding:14px 16px;border-radius:12px}
</style>
</head>
<body><main><a href="{{ url('/') }}">Agrikoom</a>@yield('texte')
@php($c = config('agrikoom_app'))
<h2>Nous contacter</h2>
<p>{{ $c['editeur'] }}, {{ $c['adresse'] }}.<br>WhatsApp : <a href="https://wa.me/{{ $c['whatsapp_aide'] }}">+221 77 488 29 87</a>@if ($c['email'])<br>E-mail : <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a>@endif</p>
<p class="d"><a href="{{ url('/confidentialite') }}">Confidentialité</a> · <a href="{{ url('/conditions') }}">Conditions</a> · <a href="{{ url('/suppression-compte') }}">Supprimer mon compte</a></p>
</main></body></html>
