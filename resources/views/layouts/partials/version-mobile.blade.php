{{-- Sur téléphone, chaque page publique s'ouvre dans l'application (dossier mobile/). Les moteurs de recherche, les ordinateurs, les administrateurs et les anciens navigateurs gardent le site. ?site=1 affiche le site, ?site=0 revient à l'application. --}}
@if (is_file(base_path('mobile/index.html')) && ! auth()->user()?->is_admin)
<script>
(function () {
    try {
        var ua = navigator.userAgent, choix = /[?&]site=([01])\b/.exec(location.search), cle = 'agkSite';
        if (choix) choix[1] === '1' ? sessionStorage.setItem(cle, '1') : sessionStorage.removeItem(cle);
        if (!/Mobi/i.test(ua) || Math.min(screen.width, screen.height) >= 600 || window.top !== window) return;
        if (/bot|crawl|spider|slurp|google|lighthouse|facebookexternalhit|AgrikoomApp/i.test(ua)) return;
        if (!Object.hasOwn || !window.indexedDB || !window.URLSearchParams) return;
        if (sessionStorage.getItem(cle)) {
            document.addEventListener('DOMContentLoaded', function () {
                var a = document.createElement('a');
                a.href = '/?site=0'; a.textContent = "Revenir à l'application";
                a.style.cssText = 'position:fixed;left:0;right:0;bottom:0;z-index:99999;padding:14px 16px;background:#4A332D;color:#fff;font:700 15px sans-serif;text-align:center;text-decoration:none';
                document.body.appendChild(a); document.body.style.paddingBottom = '50px';
            });
            return;
        }
        var p = location.pathname.replace(/\/+$/, '') || '/', q = new URLSearchParams(location.search), o = new URLSearchParams(), h = null, m;
        q.forEach(function (v, k) { if (/^(utm_|gclid|fbclid)/.test(k)) o.set(k, v); });
        if (p === '/') h = '';
        else if (p === '/annonces' || p === '/produits') {
            h = 'marche';
            var c = q.get('category') || '';
            if (c && !/^\d+$/.test(c)) o.set('cat', c.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''));
            [['search', 'q'], ['location', 'lieu'], ['price_min', 'min'], ['price_max', 'max'], ['type', 'type']].forEach(function (x) { if (q.get(x[0])) o.set(x[1], q.get(x[0])); });
        }
        else if ((m = /^\/annonces\/(\d+)$/.exec(p))) h = 'annonce-' + m[1];
        else if ((m = /^\/vendeurs\/(\d+)$/.exec(p))) h = 'vendeur-' + m[1];
        else if (p === '/emplois') h = 'emploi';
        else if ((m = /^\/emplois\/([^\/]+)$/.exec(p))) h = 'offre-' + m[1];
        else if (p === '/blog') h = 'conseils';
        else if ((m = /^\/blog\/([^\/]+)$/.exec(p))) h = 'article-' + m[1];
        else if (p === '/publier') h = 'publier';
        else if (p === '/mes-annonces') h = 'envois';
        else if (p === '/dashboard' || p === '/profile') h = 'compte';
@unless (preg_match('~/(admin|suppression-compte|mes-demandes)~', (string) session('url.intended')))
        else if (p === '/login' || p === '/register') h = @json(str_ends_with((string) session('url.intended'), '/publier') ? 'publier' : 'connexion');
@endunless
        if (h === null) return;
@auth
        o.set('moi', '1');
@endauth
        var s = o.toString();
        location.replace('/mobile/index.html' + (s ? '?' + s : '') + (h ? '#' + h : ''));
    } catch (e) { /* le site reste affiché */ }
})();
</script>
@endif
