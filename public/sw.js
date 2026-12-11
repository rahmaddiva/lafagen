/*
 * Service Worker — PWA Lafagen.
 *
 * Prinsip aman:
 * - HANYA menangani GET. POST/PATCH/DELETE (termasuk submit Inertia) tidak
 *   pernah disentuh, jadi tidak ada risiko respons mutasi ter-cache.
 * - Hanya aset statis & build Vite (/build, /icons, /images, ekstensi aset)
 *   yang di-cache. HTML/respons Inertia & JSON TIDAK di-cache.
 * - Navigasi dokumen: network-first, fallback ke halaman statis /offline.html
 *   saat offline (BUKAN "/" agar tidak menyimpan HTML terautentikasi).
 *
 * SW hanya aktif di secure context (HTTPS / localhost). Membuka lewat
 * http://<IP-LAN>:8000 tidak akan meregistrasi SW — uji nyata butuh HTTPS
 * (mis. cloudflared/ngrok) atau localhost.
 */
const VERSION = 'lafagen-v2';
const PRECACHE = `${VERSION}-precache`;
const RUNTIME = `${VERSION}-runtime`;

// Shell minimal agar aplikasi tetap bisa dibuka saat offline. Sengaja halaman
// statis /offline.html (bukan "/") supaya TIDAK menyimpan HTML terautentikasi
// milik user/komunitas tertentu ke cache.
const PRECACHE_URLS = ['/offline.html', '/favicon.png', '/icons/apple-touch-icon.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(PRECACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(keys.filter((k) => !k.startsWith(VERSION)).map((k) => caches.delete(k))),
            )
            .then(() => self.clients.claim()),
    );
});

function isCacheableAsset(url) {
    if (url.origin !== self.location.origin) return false;
    if (url.pathname.startsWith('/build/')) return true;
    if (url.pathname.startsWith('/icons/')) return true;
    if (url.pathname.startsWith('/images/')) return true;
    return /\.(?:css|js|mjs|png|jpe?g|webp|svg|ico|woff2?|ttf)$/i.test(url.pathname);
}

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);

    // Navigasi dokumen: network-first + fallback halaman offline statis.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match('/offline.html')),
        );
        return;
    }

    // Aset statis: cache-first, isi cache saat pertama dimuat.
    if (isCacheableAsset(url)) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request)
                    .then((res) => {
                        if (res && res.ok && res.type === 'basic') {
                            const copy = res.clone();
                            caches.open(RUNTIME).then((cache) => cache.put(request, copy));
                        }
                        return res;
                    })
                    .catch(() => cached);
            }),
        );
        return;
    }

    // Sisanya (XHR/JSON Inertia dll.): langsung ke jaringan, tanpa cache.
});
