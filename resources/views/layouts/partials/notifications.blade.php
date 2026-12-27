{{-- Notifications : proposées à chaque visite tant que la personne n'a pas choisi. Le navigateur ne demande l'autorisation qu'après un clic sur « Activer ». --}}
@if (is_file(base_path('mobile/push.js')))
<div id="agk-notif" role="region" aria-label="Notifications" hidden style="position:fixed;right:16px;bottom:16px;z-index:60;width:min(360px,calc(100vw - 32px));padding:18px;border:1px solid #E5D9D1;border-radius:14px;background:#fff;color:#2B211D;box-shadow:0 10px 30px rgba(74,52,46,.18)">
    <p style="font-size:16px;font-weight:800">Recevoir les nouveautés ?</p>
    <p id="agk-notif-txt" role="status" style="margin-top:4px;font-size:14px;line-height:1.5;color:#5F524C">Nouvelles annonces, emplois et conseils : une notification par jour au maximum.</p>
    <div style="display:flex;gap:10px;margin-top:14px">
        <button type="button" data-agk-notif="oui" style="flex:1;min-height:44px;border-radius:10px;background:#7D5A50;color:#fff;font-size:14px;font-weight:700">Activer</button>
        <button type="button" data-agk-notif="tard" style="flex:1;min-height:44px;border-radius:10px;border:1px solid #D7C7BC;background:#fff;font-size:14px;font-weight:700">Plus tard</button>
    </div>
</div>
<script src="/mobile/push.js?v={{ filemtime(base_path('mobile/push.js')) }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var P = window.AgkPush, boite = document.getElementById('agk-notif'), lien = document.getElementById('agk-notif-lien');
    if (!P || !P.possible()) return;
    var txt = document.getElementById('agk-notif-txt');
    var maj = function () { if (lien) { lien.hidden = false; lien.textContent = P.actif() ? 'Désactiver les notifications' : 'Activer les notifications'; } };
    var activer = function () {
        return P.activer().then(function (r) {
            maj();
            if (r === 'oui') { boite.hidden = true; return; }
            boite.hidden = false;
            txt.textContent = r === 'erreur' ? "L'activation n'a pas marché. Vérifiez votre connexion, puis réessayez."
                : P.bloque() ? 'Votre navigateur bloque les notifications. Autorisez-les dans les réglages du site, à gauche de l\'adresse.'
                : "D'accord, rien n'est activé.";
        });
    };
    boite.addEventListener('click', function (e) {
        var b = e.target.closest('[data-agk-notif]');
        if (!b) return;
        if (b.dataset.agkNotif === 'tard') { P.plusTard(); boite.hidden = true; return; }
        activer();
    });
    if (lien) lien.addEventListener('click', function () { P.actif() ? P.couper().then(maj) : activer(); });
    maj();
    P.verifier();
    if (P.aProposer()) setTimeout(function () { if (P.aProposer()) boite.hidden = false; }, 4000);
});
</script>
@endif
