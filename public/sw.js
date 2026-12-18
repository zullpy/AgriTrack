const CACHE_NAME = 'agritrack-v20';
const OFFLINE_FALLBACK_URL = '/offline.html';

// Aset ringan wajib saat install (tanpa '/' yang redirect agar install tidak pernah macet)
const CORE_SHELL_ASSETS = [
    OFFLINE_FALLBACK_URL,
    '/manifest.json',
    '/favicon.ico?v=2',
    '/images/icon.png?v=2',
    '/dashboard',
    'https://cdn.jsdelivr.net/npm/dexie@4.0.11/dist/dexie.min.js',
    'https://cdn.jsdelivr.net/npm/sweetalert2@11'
];

// Halaman inti yang di-cache bertahap di background setelah SW aktif (1 per 1 agar aman di shared hosting)
const WARM_PAGES = [
    '/dashboard',
    '/tanaman-aktif',
    '/kalender-hst',
    '/kalender-hss',
    '/tanaman-katalog',
    '/tanaman-katalog/create',
    '/data-obat',
    '/data-obat/tambah',
    '/stok-obat',
    '/steps',
    '/steps/fermentasi-pupuk',
    '/steps/pengolahan-tanah',
    '/steps/penanaman-bibit',
    '/steps/catatan',
    '/keuangan',
    '/config-fonnte'
];

function fetchWithTimeout(input, init = {}, timeoutMs = 6000) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), timeoutMs);

    return fetch(input, { ...init, signal: controller.signal }).finally(() => {
        clearTimeout(timer);
    });
}

async function isChallengeHtml(response) {
    const contentType = (response.headers.get('content-type') || '').toLowerCase();
    if (!contentType.includes('text/html')) {
        return false;
    }

    try {
        const snippet = await response.clone().text();
        return snippet.includes('/aes.js') || snippet.includes('slowAES') || snippet.includes('__test=');
    } catch (_) {
        return false;
    }
}

async function isCacheableResponse(response, { expectHtml = false, allowOpaque = false } = {}) {
    if (!response) {
        return false;
    }

    if (allowOpaque && response.type === 'opaque') {
        return true;
    }

    // Tolak response redirect (Chrome menolak navigation response yang redirected=true)
    if (!response.ok || response.status !== 200 || response.redirected) {
        return false;
    }

    const contentType = (response.headers.get('content-type') || '').toLowerCase();

    // Jangan simpan HTML challenge / error page ke cache aset JS/CSS/JSON/gambar
    if (!expectHtml && contentType.includes('text/html')) {
        return false;
    }

    if (expectHtml && await isChallengeHtml(response)) {
        return false;
    }

    return true;
}

async function safeCachePut(cache, requestOrUrl, response, options = {}) {
    if (await isCacheableResponse(response, options)) {
        await cache.put(requestOrUrl, response.clone());
        return true;
    }
    return false;
}

async function precacheViteAssets(cache) {
    try {
        const manifestRes = await fetchWithTimeout('/build/manifest.json', { cache: 'no-cache' }, 5000);
        if (!await isCacheableResponse(manifestRes)) {
            return;
        }
        await cache.put('/build/manifest.json', manifestRes.clone());

        const manifest = await manifestRes.json();
        const assetUrls = new Set();
        for (const key in manifest) {
            if (manifest[key].file) {
                assetUrls.add('/build/' + manifest[key].file);
            }
            if (Array.isArray(manifest[key].css)) {
                manifest[key].css.forEach((cssFile) => assetUrls.add('/build/' + cssFile));
            }
        }

        for (const assetUrl of assetUrls) {
            try {
                const res = await fetchWithTimeout(assetUrl, {}, 5000);
                await safeCachePut(cache, assetUrl, res);
            } catch (_) {
                // Abaikan error per aset agar install tetap selesai
            }
        }
    } catch (_) {
        // Abaikan jika manifest belum tersedia
    }
}

let isWarming = false;
async function warmCorePages() {
    if (isWarming) {
        return;
    }
    isWarming = true;

    try {
        const cache = await caches.open(CACHE_NAME);
        for (const pageUrl of WARM_PAGES) {
            try {
                const existing = await cache.match(pageUrl, { ignoreSearch: true });
                if (existing) {
                    continue;
                }
                const res = await fetchWithTimeout(pageUrl, { credentials: 'same-origin' }, 6000);
                await safeCachePut(cache, pageUrl, res, { expectHtml: true });
            } catch (_) {
                // Lanjut ke halaman berikutnya jika timeout/offline
            }
            await new Promise((r) => setTimeout(r, 200));
        }
    } finally {
        isWarming = false;
    }
}

// Install: cepat & non-blocking terhadap rute berat agar tidak nyangkut di "trying to install"
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(async (cache) => {
            await Promise.allSettled(
                CORE_SHELL_ASSETS.map(async (url) => {
                    const isHtmlPage = url === OFFLINE_FALLBACK_URL || url === '/dashboard';
                    const isCdn = url.startsWith('http');
                    try {
                        const res = await fetchWithTimeout(
                            url,
                            isCdn ? { mode: 'cors' } : { credentials: 'same-origin' },
                            6000
                        );
                        await safeCachePut(cache, url, res, { expectHtml: isHtmlPage });
                    } catch (_) {
                        // Jangan gagalkan install jika salah satu resource gagal
                    }
                })
            );

            await precacheViteAssets(cache);
        }).then(() => self.skipWaiting())
    );
});

// Activate: bersihkan cache lama dan klaim semua tab aktif
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'WARM_CACHE') {
        event.waitUntil(warmCorePages());
    }
});

async function resolveOfflineNavigation(request) {
    const reqUrl = new URL(request.url);
    const cache = await caches.open(CACHE_NAME);

    // 1. Cocokkan persis termasuk query string terlebih dahulu
    let match = await cache.match(request, { ignoreSearch: false });
    if (match && !match.redirected) {
        return match;
    }

    // 2. Cocokkan pathname persis (tanpa menimpa varian query string)
    match = await cache.match(reqUrl.pathname, { ignoreSearch: false });
    if (match && !match.redirected) {
        return match;
    }

    // 3. Fallback longgar abaikan query string jika hanya varian query yang tersimpan
    match = await cache.match(request, { ignoreSearch: true });
    if (match && !match.redirected) {
        return match;
    }

    // 4. Root '/' diarahkan ke '/dashboard'
    if (reqUrl.pathname === '/' || reqUrl.pathname === '') {
        const dash = await cache.match('/dashboard');
        if (dash && !dash.redirected) {
            return dash;
        }
    }

    // 5. Fallback sub-halaman ke halaman induk section
    const sectionPrefixes = [
        ['/kalender-hst', '/kalender-hst'],
        ['/kalender-hss', '/kalender-hss'],
        ['/tanaman-katalog', '/tanaman-katalog'],
        ['/data-obat', '/data-obat'],
        ['/stok-obat', '/data-obat'],
        ['/steps', '/steps']
    ];
    for (const [prefix, target] of sectionPrefixes) {
        if (reqUrl.pathname.startsWith(prefix)) {
            const sectionMatch = await cache.match(target);
            if (sectionMatch && !sectionMatch.redirected) {
                return sectionMatch;
            }
        }
    }

    // 6. Fallback ke offline.html terlebih dahulu, lalu halaman inti yang tersedia
    return (await cache.match(OFFLINE_FALLBACK_URL))
        || (await cache.match('/dashboard'))
        || (await cache.match('/tanaman-aktif'))
        || (await cache.match('/kalender-hst'))
        || (await cache.match('/data-obat'))
        || (await cache.match('/keuangan'))
        || new Response(
            '<!DOCTYPE html><html lang="id"><meta charset="utf-8"><title>Offline</title><body><h1>Mode Offline</h1><p>Halaman belum tersimpan di cache. Silakan muat ulang saat online.</p></body></html>',
            { status: 200, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
        );
}

// Fetch: Network-first untuk HTML (dengan cache + offline.html fallback), Cache-first untuk aset statis
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== 'GET' || !url.protocol.startsWith('http')) {
        return;
    }

    // Lewati API sync & internal boost logs agar offline-store menangani antrean
    if (url.pathname.startsWith('/api/') || url.pathname.startsWith('/_boost/')) {
        return;
    }

    const acceptHeader = request.headers.get('Accept') || '';
    const xhrHeader = request.headers.get('X-Requested-With') || '';
    if (acceptHeader.includes('application/json') || xhrHeader === 'XMLHttpRequest') {
        return;
    }

    // Navigation requests (HTML pages)
    if (request.mode === 'navigate') {
        event.respondWith(
            fetchWithTimeout(request, {}, 8000)
                .then(async (response) => {
                    if (await isCacheableResponse(response, { expectHtml: true })) {
                        const cache = await caches.open(CACHE_NAME);
                        await cache.put(request, response.clone());
                        if (url.origin === self.location.origin) {
                            const existingPath = await cache.match(url.pathname, { ignoreSearch: false });
                            if (!url.search || !existingPath) {
                                await cache.put(url.pathname, response.clone());
                            }
                        }
                    }
                    return response;
                })
                .catch(() => resolveOfflineNavigation(request))
        );
        return;
    }

    // Static assets & Images
    event.respondWith(
        caches.match(request, { ignoreSearch: false }).then((cachedResponse) => {
            if (cachedResponse) {
                return cachedResponse;
            }

            return fetch(request)
                .then(async (networkResponse) => {
                    const isOpaque = networkResponse && networkResponse.type === 'opaque';
                    if (await isCacheableResponse(networkResponse, { expectHtml: false, allowOpaque: isOpaque })) {
                        const cache = await caches.open(CACHE_NAME);
                        await cache.put(request, networkResponse.clone());
                    }
                    return networkResponse;
                })
                .catch(() => {
                    return cachedResponse || new Response('', { status: 408, statusText: 'Offline' });
                });
        })
    );
});
