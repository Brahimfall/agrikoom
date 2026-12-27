/* Notifications : partagé par le site et l'application. Un seul abonnement par navigateur. */
window.AgkPush = (() => {
  const SW = '/mobile/sw.js', CLE = 'agkNotif';
  const appli = () => !!window.AgrikoomApp || /AgrikoomApp/.test(navigator.userAgent);
  const possible = () => !appli() && 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
  const lire = k => { try { return localStorage.getItem(k); } catch { return null; } };
  const ecrire = (k, v) => { try { localStorage.setItem(k, v); } catch {} };
  const poster = (u, endpoint) => fetch(u, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify({ endpoint }) })
    .then(r => { if (!r.ok) throw new Error('serveur'); });
  const pret = async () => {
    const reg = await navigator.serviceWorker.register(SW);
    if (reg.active) return reg;
    const w = reg.installing || reg.waiting;
    await new Promise((ok, non) => {
      const voir = () => w.state === 'activated' ? ok() : w.state === 'redundant' && non(new Error('installation'));
      w.addEventListener('statechange', voir); voir();
    });
    return reg;
  };
  const abonner = async () => {
    const reg = await pret();
    if (reg.waiting && !location.pathname.startsWith('/mobile/')) reg.waiting.postMessage('maj');
    let s = await reg.pushManager.getSubscription();
    if (!s) {
      const r = await fetch('/notifications/cle', { headers: { Accept: 'application/json' } });
      if (!r.ok) throw new Error('serveur');
      const b = atob((await r.json()).cle.replace(/-/g, '+').replace(/_/g, '/'));
      s = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: Uint8Array.from(b, c => c.charCodeAt(0)) });
    }
    await poster('/notifications/abonnement', s.endpoint);
    ecrire(CLE, 'oui');
  };
  return {
    possible,
    actif: () => possible() && Notification.permission === 'granted' && lire(CLE) === 'oui',
    bloque: () => possible() && Notification.permission === 'denied',
    /* Proposé à chaque nouvelle visite, tant que la personne n'a pas choisi. */
    aProposer() {
      if (!possible() || this.actif() || this.bloque() || lire(CLE) === 'non') return false;
      try { return !sessionStorage.getItem(CLE); } catch { return false; }
    },
    plusTard() { try { sessionStorage.setItem(CLE, '1'); } catch {} },
    /* À appeler depuis un clic : le navigateur affiche alors sa propre demande. Rend « oui », « non » ou « erreur ». */
    async activer() {
      try {
        if (await Notification.requestPermission() !== 'granted') { this.plusTard(); return 'non'; }
        await abonner();
        return 'oui';
      } catch { return 'erreur'; }
    },
    async couper() {
      ecrire(CLE, 'non');
      try {
        const s = await (await navigator.serviceWorker.getRegistration('/mobile/'))?.pushManager.getSubscription();
        if (s) { await poster('/notifications/desabonnement', s.endpoint).catch(() => {}); await s.unsubscribe(); }
      } catch {}
    },
    /* Une fois par visite : rétablit un abonnement que le navigateur aurait renouvelé. */
    async verifier() {
      if (!this.actif()) return;
      try { if (sessionStorage.getItem(CLE + 'Ok')) return; sessionStorage.setItem(CLE + 'Ok', '1'); } catch { return; }
      await abonner().catch(() => {});
    },
  };
})();
