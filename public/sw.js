const CACHE = 'lenbee-v1';
const OFFLINE = '/offline';

self.addEventListener('install', e => {
    e.waitUntil(
        caches.open(CACHE)
            .then(c => c.addAll([OFFLINE]))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', e => {
    e.waitUntil(
        caches.keys()
            .then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', e => {
    const url = new URL(e.request.url);

    if (e.request.method !== 'GET') return;
    if (url.origin !== location.origin && !url.hostname.includes('bunny.net')) return;

    // Cache-first: static assets
    const isAsset = url.pathname.startsWith('/build/') ||
                    url.pathname.startsWith('/icons/') ||
                    url.pathname.match(/\.(css|js|woff2?|ttf|eot|png|jpg|svg|ico)$/) ||
                    url.hostname.includes('bunny.net');

    if (isAsset) {
        e.respondWith(
            caches.match(e.request).then(cached => {
                if (cached) return cached;
                return fetch(e.request).then(res => {
                    if (res.ok) {
                        const clone = res.clone();
                        caches.open(CACHE).then(c => c.put(e.request, clone));
                    }
                    return res;
                });
            })
        );
        return;
    }

    // Network-first: HTML pages
    e.respondWith(
        fetch(e.request)
            .then(res => {
                if (res.ok) {
                    const clone = res.clone();
                    caches.open(CACHE).then(c => c.put(e.request, clone));
                }
                return res;
            })
            .catch(() =>
                caches.match(e.request)
                    .then(cached => cached || caches.match(OFFLINE))
            )
    );
});
