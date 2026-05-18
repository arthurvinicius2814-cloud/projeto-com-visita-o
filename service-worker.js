/* Achados & Perdidos - PWA offline (cache simples) */

const CACHE_NAME = 'achados-perdidos-v1';

const CORE_ASSETS = [
  './',
  'index.html',
  'login.html',
  'report.html',
  'style.css',
  'app.js',
  'data/items.json'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS))
      .catch(() => {
        // Ignora falhas de cache durante o install
      })
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => Promise.all(
      keys.map((k) => (k !== CACHE_NAME ? caches.delete(k) : null))
    ))
  );
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  const url = new URL(req.url);

  // Cache-first para arquivos locais do próprio app
  if (url.origin === location.origin) {
    event.respondWith(
      caches.match(req).then((cached) => {
        if (cached) return cached;

        return fetch(req).then((res) => {
          // Cacheia apenas GET
          if (req.method === 'GET' && res && res.status === 200) {
            const clone = res.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
          }
          return res;
        }).catch(() => {
          // Se falhar, tenta fallback para index
          if (req.mode === 'navigate') return caches.match('index.html');
          return new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain' } });
        });
      })
    );
    return;
  }

  // Para requests externos: só tenta rede
  event.respondWith(fetch(req).catch(() => new Response('Sem conexão', { status: 503 })));
});

