/* À chaque mise à jour des fichiers de l'application, augmentez ce numéro. */
const V = 'agrikoom-12';
const PHOTOS = 'agrikoom-photos', MAX = 150;
const SHELL = ['index.html', 'app.css', 'data.js', 'app.js', 'manifest.webmanifest', 'font/jakarta-latin.woff2', 'icons/icon-192.png', 'img/logo.png',
  ...['arachide', 'boeuf', 'champ', 'citron', 'gombo', 'mil', 'niebe', 'oeufs', 'oignon', 'papaye', 'pasteque', 'pdt', 'piment', 'plants', 'rizbrise', 'semence', 'tracteur'].map(n => `img/${n}.jpg`)];

self.addEventListener('install', e => e.waitUntil(caches.open(V).then(c => c.addAll(SHELL.map(u => new Request(u, { cache: 'reload' }))))));
self.addEventListener('message', e => { if (e.data === 'maj') self.skipWaiting(); });
self.addEventListener('activate', e => e.waitUntil((async () => {
  for (const k of await caches.keys()) if (k.startsWith('agrikoom-') && k !== V && k !== PHOTOS) await caches.delete(k);
  await self.clients.claim();
})()));

async function photo(req) {
  const c = await caches.open(PHOTOS), hit = await c.match(req.url);
  if (hit) return hit;
  const r = await fetch(req);
  if (r.ok) {
    await c.put(req.url, r.clone()).catch(() => {});
    const k = await c.keys();
    for (const x of k.slice(0, Math.max(0, k.length - MAX))) await c.delete(x);
  }
  return r;
}
self.addEventListener('fetch', e => {
  const { request: q } = e, u = new URL(q.url);
  if (q.method !== 'GET' || u.origin !== location.origin) return;
  const base = new URL(self.registration.scope).pathname;
  if (u.pathname.startsWith('/storage/') && q.destination === 'image') return e.respondWith(photo(q));
  if (!u.pathname.startsWith(base)) return; /* le site lui-même n'est jamais mis en cache */
  if (q.mode === 'navigate') return e.respondWith(caches.match(new URL('index.html', self.registration.scope).href).then(r => r || fetch(q)));
  e.respondWith(caches.match(q, { ignoreSearch: true }).then(r => r || fetch(q)));
});
