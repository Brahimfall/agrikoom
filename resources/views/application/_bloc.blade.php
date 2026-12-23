{{-- Téléchargement de l'application Android. Ne s'affiche que si le fichier public/assets/app/agrikoom.apk existe. --}}
@php($agkApk = public_path('assets/app/agrikoom.apk'))
@if (is_file($agkApk))
<style>@verbatim
.agk-app{display:grid;gap:26px;align-items:center;padding:28px 24px;border-radius:24px;background:#4A342E;color:#fff}
.agk-app h2{margin:0;font-size:25px;line-height:1.2;font-weight:800;letter-spacing:-.02em}
.agk-app p{margin:10px 0 0;font-size:16px;line-height:1.55;color:#EADBD3;max-width:56ch}
.agk-app-act{display:flex;flex-wrap:wrap;align-items:center;gap:10px 20px;margin-top:22px}
.agk-app-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 22px;border-radius:14px;background:#fff;color:#2B211D;font-size:16px;font-weight:800}
.agk-app-btn:hover{background:#F4ECE6}
.agk-app-lien{color:#fff;font-size:15px;font-weight:700;text-decoration:underline;text-underline-offset:4px}
.agk-app .agk-app-note{font-size:14px}
.agk-app-qr{display:none}
.agk-app a:focus-visible{outline:3px solid #E8D5C8;outline-offset:3px}
@media (max-width:639px){.agk-app-btn{width:100%}}
@media (min-width:900px){.agk-app{grid-template-columns:1fr auto;padding:40px 44px}.agk-app h2{font-size:31px}
.agk-app-qr{display:block;width:172px;padding:14px;border-radius:18px;background:#fff;color:#2B211D;text-align:center;font-size:13px;font-weight:700;line-height:1.35}.agk-app-qr svg{display:block;width:100%;height:auto;margin-bottom:10px}}
@endverbatim</style>
<div class="agk-app">
    <div>
        <h2>Agrikoom sur votre téléphone Android</h2>
        <p>Consultez les annonces même sans réseau, publiez en 5 étapes et contactez les vendeurs sur WhatsApp.</p>
        <div class="agk-app-act">
            <a class="agk-app-btn" href="{{ route('app.apk') }}">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4.500-4.500M12 15l4.500-4.500M5 20h14"/></svg>
                Télécharger l'application
            </a>
            @unless (request()->routeIs('app.page'))
                <a class="agk-app-lien" href="{{ route('app.page') }}">Comment l'installer</a>
            @endunless
        </div>
        <p class="agk-app-note">Gratuit, {{ number_format(filesize($agkApk) / 1048576, 1, ',', ' ') }} Mo. Android 6 ou plus récent.</p>
    </div>
    <div class="agk-app-qr"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29 29" role="img" aria-label="QR code vers agrikoom.sn/application"><path stroke="#2b211d" d="M0 0.5h7m1 0h2m2 0h3m4 0h1m2 0h7m-29 1h1m5 0h1m1 0h4m2 0h1m4 0h2m1 0h1m5 0h1m-29 1h1m1 0h3m1 0h1m1 0h2m1 0h1m1 0h1m1 0h2m1 0h1m1 0h1m1 0h1m1 0h3m1 0h1m-29 1h1m1 0h3m1 0h1m1 0h2m5 0h2m1 0h3m1 0h1m1 0h3m1 0h1m-29 1h1m1 0h3m1 0h1m1 0h2m1 0h4m1 0h1m1 0h2m2 0h1m1 0h3m1 0h1m-29 1h1m5 0h1m2 0h4m1 0h2m1 0h4m1 0h1m5 0h1m-29 1h7m1 0h1m1 0h1m1 0h1m1 0h1m1 0h1m1 0h1m1 0h1m1 0h7m-21 1h2m5 0h1m1 0h1m2 0h1m-20 1h2m1 0h1m1 0h2m1 0h1m3 0h1m1 0h1m1 0h1m2 0h1m1 0h1m1 0h5m-28 1h4m2 0h3m1 0h1m1 0h1m2 0h1m3 0h1m1 0h1m2 0h1m2 0h1m-29 1h1m1 0h1m3 0h2m3 0h1m1 0h2m3 0h1m5 0h2m1 0h2m-29 1h5m3 0h1m2 0h1m1 0h2m2 0h2m2 0h3m3 0h1m-27 1h1m1 0h1m1 0h2m3 0h3m1 0h2m1 0h1m2 0h1m1 0h2m-23 1h1m2 0h1m2 0h2m1 0h1m1 0h2m2 0h1m3 0h4m4 0h1m-23 1h2m4 0h1m3 0h1m1 0h1m3 0h2m2 0h3m-29 1h1m2 0h1m5 0h1m2 0h3m1 0h4m1 0h1m1 0h1m3 0h2m-29 1h3m2 0h2m3 0h2m1 0h5m2 0h4m1 0h1m1 0h1m-27 1h1m3 0h1m3 0h1m4 0h2m4 0h3m3 0h3m-29 1h1m3 0h1m1 0h2m1 0h1m2 0h1m1 0h1m1 0h3m2 0h1m1 0h2m2 0h2m-28 1h2m5 0h1m1 0h4m1 0h1m1 0h3m2 0h2m1 0h1m2 0h1m-29 1h1m2 0h6m2 0h3m2 0h2m1 0h6m2 0h1m-20 1h3m2 0h2m1 0h1m2 0h2m3 0h1m2 0h2m-29 1h7m1 0h1m1 0h2m1 0h2m2 0h1m1 0h2m1 0h1m1 0h1m1 0h1m1 0h1m-29 1h1m5 0h1m3 0h1m2 0h2m1 0h3m1 0h1m3 0h1m-25 1h1m1 0h3m1 0h1m1 0h2m2 0h1m2 0h3m2 0h6m1 0h1m-28 1h1m1 0h3m1 0h1m2 0h5m1 0h1m4 0h2m2 0h1m1 0h1m-27 1h1m1 0h3m1 0h1m1 0h2m2 0h1m1 0h1m1 0h2m1 0h1m3 0h3m2 0h1m-29 1h1m5 0h1m1 0h5m3 0h5m1 0h2m3 0h1m-28 1h7m8 0h3m1 0h2m1 0h1m1 0h1m2 0h2"/></svg>
Scannez avec votre téléphone</div>
</div>
@endif
