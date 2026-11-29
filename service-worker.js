const CACHE_NAME = 'ims-site-shell-v1';
const RUNTIME = 'ims-runtime-v1';

const PRECACHE_URLS = [
  '/', 
  '/index.html',
  '/manifest.json',
  '/offline.html',
  // tambahkan CSS/JS utama dan ikon yang ingin Anda cache
  '/styles/main.css',
  '/scripts/main.js',
  '/icons/android-chrome-192x192.png',
  '/icons/android-chrome-512x512.png'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => cache.addAll(PRECACHE_URLS))
  );
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  const currentCaches = [CACHE_NAME, RUNTIME];
  event.waitUntil(
    caches.keys().then(keys => Promise.all(
      keys.map(key => {
        if (!currentCaches.includes(key)) return caches.delete(key);
      })
    ))
  );
  self.clients.claim();
});

self.addEventListener('fetch', event => {
  const request = event.request;
  const url = new URL(request.url);

  // Bypass cross-origin requests (fonts/images from CDN adjust if needed)
  if (url.origin !== self.location.origin) {
    // Example: cache images from CDN with cache-first (optional)
    if (request.destination === 'image') {
      event.respondWith(cacheFirst(request));
      return;
    }
    return;
  }

  // API requests - network first
  if (url.pathname.startsWith('/api/') || url.pathname.includes('/v1/')) {
    event.respondWith(networkFirst(request));
    return;
  }

  // HTML navigation requests - network first to get updates
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).then(resp => {
        // put copy in cache
        const copy = resp.clone();
        caches.open(RUNTIME).then(cache => cache.put(request, copy));
        return resp;
      }).catch(() => caches.match('/offline.html'))
    );
    return;
  }

  // Static assets - cache first
  event.respondWith(cacheFirst(request));
});

// helpers
async function cacheFirst(request) {
  const cached = await caches.match(request);
  return cached || fetch(request).then(response => {
    const rclone = response.clone();
    // only cache GET
    if (request.method === 'GET') {
      caches.open(RUNTIME).then(cache => cache.put(request, rclone));
    }
    return response;
  }).catch(() => {
    // for images fallback to a placeholder if desired
    if (request.destination === 'image') return caches.match('/icons/android-chrome-192x192.png');
  });
}

async function networkFirst(request) {
  try {
    const response = await fetch(request);
    const copy = response.clone();
    if (request.method === 'GET') {
      const cache = await caches.open(RUNTIME);
      cache.put(request, copy);
    }
    return response;
  } catch (err) {
    const cached = await caches.match(request);
    if (cached) return cached;
    // fallback for navigations handled earlier
    throw err;
  }
}
