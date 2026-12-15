/* Butterfly-Miku service worker (served from the site root as ?miku_sw=1 by Miku_Pwa_Handle, so it covers the whole site).
 * Pages: network first; a copy of each page you open is kept (last 40) and used only when the network fails,
 * otherwise the 「圏外」 offline page. Theme / plugin / upload assets: served from cache, refreshed in the background.
 * Never touches POST, the admin, other sites, or the theme's own endpoints. */
const VER = '__VER__';
const OFFLINE = '__OFFLINE__';
const INDEX = OFFLINE + '&index=1';
const PAGES = 'miku-pages-' + VER;
const STATIC = 'miku-static-' + VER;
const MAX_PAGES = 40;
const MAX_STATIC = 150;

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(PAGES).then((c) => c.add(new Request(OFFLINE, { cache: 'reload' }))).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
  e.waitUntil(caches.keys()
    .then((keys) => Promise.all(keys.filter((k) => k.startsWith('miku-') && k !== PAGES && k !== STATIC).map((k) => caches.delete(k))))
    .then(() => self.clients.claim()));
});

self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;
  if (/\/admin\/|\/action\/|\/feed\b/.test(url.pathname) || /[?&]miku_[a-z]+=/.test(url.search)) return;
  if (req.mode === 'navigate') {
    e.respondWith(page(req, e));
  } else if (/\/usr\/(themes|plugins|uploads)\//.test(url.pathname) && /\.(css|js|woff2?|ttf|png|jpe?g|webp|gif|svg|ico)$/i.test(url.pathname)) {
    e.respondWith(asset(req, e));
  }
});

async function page(req, e) {
  try {
    const res = await fetch(req);
    if (res.ok && res.type === 'basic' && !/no-store/i.test(res.headers.get('Cache-Control') || '')) {
      e.waitUntil(remember(req, res.clone()).catch(() => {}));
    }
    return res;
  } catch (err) {
    const cache = await caches.open(PAGES);
    return (await cache.match(req, { ignoreVary: true })) || (await cache.match(OFFLINE)) || Response.error();
  }
}

/* Keep the page, and its title in a small index the offline page lists. */
async function remember(req, res) {
  const cache = await caches.open(PAGES);
  const html = await res.clone().text();
  const m = /<title>([^<]*)<\/title>/i.exec(html);
  await cache.put(req, res);
  const hit = await cache.match(INDEX);
  const list = (hit ? await hit.json() : []).filter((p) => p.url !== req.url);
  list.unshift({ url: req.url, title: m ? m[1].trim() : req.url, time: Date.now() });
  for (const old of list.splice(MAX_PAGES)) await cache.delete(old.url);
  await cache.put(INDEX, new Response(JSON.stringify(list), { headers: { 'Content-Type': 'application/json' } }));
}

async function asset(req, e) {
  const cache = await caches.open(STATIC);
  const hit = await cache.match(req);
  const net = fetch(req).then((res) => {
    if (res.ok && res.type === 'basic') {
      e.waitUntil(cache.put(req, res.clone()).then(() => trim(cache)).catch(() => {}));
    }
    return res;
  }).catch(() => hit || Response.error());
  if (hit) {
    e.waitUntil(net.catch(() => {}));
    return hit;
  }
  return net;
}

async function trim(cache) {
  const keys = await cache.keys();
  for (let i = 0; i < keys.length - MAX_STATIC; i++) await cache.delete(keys[i]);
}
