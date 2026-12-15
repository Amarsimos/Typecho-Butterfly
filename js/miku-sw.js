/* Butterfly-Miku service worker (served from the site root as ?miku_sw=1 by Miku_Pwa_Handle, so it covers the whole site).
 * Pages: network first; a copy of each page you open is kept (last 40) and used only when the network fails,
 * otherwise the 「圏外」 offline page. Theme / plugin / upload assets: served from cache, refreshed in the background.
 * Never touches POST, the admin, other sites, or the theme's own endpoints. Pages for logged-in users / remembered
 * commenters are sent with Cache-Control: no-store by the theme, so they are never kept. */
const VER = '__VER__';
const OFFLINE = '__OFFLINE__';
const ADMIN = '__ADMIN__';
const MAX_PAGE_BYTES = 2 * 1024 * 1024;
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
  if (url.pathname.startsWith(ADMIN) || /\/action\/|\/feed\b/.test(url.pathname) || /[?&]miku_[a-z]+=/.test(url.search)) return;
  if (req.mode === 'navigate') {
    e.respondWith(page(req, e));
  } else if (/\/usr\/(themes|plugins|uploads)\//.test(url.pathname) && /\.(css|js|woff2?|ttf|png|jpe?g|webp|gif|svg|ico)$/i.test(url.pathname)) {
    e.respondWith(asset(req, e));
  }
});

async function page(req, e) {
  try {
    const res = await fetch(req);
    const type = res.headers.get('Content-Type') || '';
    const size = Number(res.headers.get('Content-Length') || 0);
    if (res.ok && res.type === 'basic' && /^text\/html/i.test(type) && size <= MAX_PAGE_BYTES
      && !/no-store|private/i.test(res.headers.get('Cache-Control') || '')) {
      e.waitUntil(queue(() => remember(req, res.clone())));
    }
    return res;
  } catch (err) {
    const cache = await caches.open(PAGES);
    return (await cache.match(req, { ignoreVary: true })) || (await cache.match(OFFLINE)) || Response.error();
  }
}

/* One page at a time, so two pages finishing together cannot overwrite each other's index entry. */
let chain = Promise.resolve();
function queue(job) {
  chain = chain.then(job).catch(() => {});
  return chain;
}

const decode = (t) => t.replace(/&(#x[0-9a-f]+|#\d+|amp|lt|gt|quot|apos|#039);/gi, (all, c) => {
  const k = c.toLowerCase();
  if (k[0] === '#') {
    const n = k[1] === 'x' ? parseInt(k.slice(2), 16) : parseInt(k.slice(1), 10);
    return n > 0 && n < 0x110000 ? String.fromCodePoint(n) : all;
  }
  return { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'" }[k] || all;
});

/* Keep the page, and its title in a small index the offline page lists. */
async function remember(req, res) {
  const cache = await caches.open(PAGES);
  const html = await res.clone().text();
  if (html.length > MAX_PAGE_BYTES) return;
  const m = /<title>([^<]*)<\/title>/i.exec(html);
  await cache.put(req, res);
  const hit = await cache.match(INDEX);
  const list = (hit ? await hit.json() : []).filter((p) => p.url !== req.url);
  list.unshift({ url: req.url, title: m ? decode(m[1].trim()) : req.url, time: Date.now() });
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
