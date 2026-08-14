const CACHE_NAME = 'dms-pwa-v3';
const STATIC_ASSETS = [
  '/',
  '/dashboard',
  '/login',
  '/clients',
  '/deliveries',
  '/routes',
  '/payments',
  '/reports',
  '/users',
  '/settings',
  '/pwa/driver',
  '/pwa/client',
  '/offline.html',
  '/manifest.json',
  '/dms-client.js',
  '/icons/icon-192.svg',
  '/icons/icon-512.svg'
];

// Install Event - Pre-cache core application shell & static assets
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(STATIC_ASSETS).catch((err) => {
        console.warn('PWA: Pre-caching partial assets warning:', err);
      });
    })
  );
  self.skipWaiting();
});

// Activate Event - Clean up stale cache versions
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cache) => {
          if (cache !== CACHE_NAME) {
            console.log('PWA: Removing old cache:', cache);
            return caches.delete(cache);
          }
        })
      );
    })
  );
  self.clients.claim();
});

// Fetch Event - Dynamic strategy based on request type
self.addEventListener('fetch', (event) => {
  const request = event.request;
  
  // Safely parse URL & check protocol
  let url;
  try {
    url = new URL(request.url);
  } catch (e) {
    return;
  }

  // Ignore non-HTTP/HTTPS schemes (such as chrome-extension://, moz-extension://)
  if (!url.protocol.startsWith('http')) return;

  // Ignore non-GET requests
  if (request.method !== 'GET') return;

  // Strategy 1: Network First for API routes
  if (url.pathname.startsWith('/api/')) {
    event.respondWith(
      fetch(request)
        .then((response) => {
          if (response && response.ok && response.type === 'basic') {
            const resClone = response.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(request, resClone)).catch(() => {});
          }
          return response;
        })
        .catch(() => caches.match(request))
    );
    return;
  }

  // Strategy 2: Network First for HTML navigation, with offline fallback page
  if (request.mode === 'navigate' || request.headers.get('accept')?.includes('text/html')) {
    event.respondWith(
      fetch(request)
        .then((response) => {
          if (response && response.ok && response.type === 'basic') {
            const resClone = response.clone();
            caches.open(CACHE_NAME).then((cache) => cache.put(request, resClone)).catch(() => {});
          }
          return response;
        })
        .catch(async () => {
          const cachedResponse = await caches.match(request);
          if (cachedResponse) return cachedResponse;
          return caches.match('/offline.html');
        })
    );
    return;
  }

  // Strategy 3: Cache First with Network Fallback for static assets (JS, CSS, SVGs, Fonts)
  event.respondWith(
    caches.match(request).then((cachedResponse) => {
      if (cachedResponse) return cachedResponse;
      return fetch(request).then((networkResponse) => {
        if (networkResponse && networkResponse.ok && networkResponse.type === 'basic') {
          const resClone = networkResponse.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(request, resClone)).catch(() => {});
        }
        return networkResponse;
      });
    })
  );
});

// Push notification listener placeholder
self.addEventListener('push', (event) => {
  if (event.data) {
    try {
      const data = event.data.json();
      self.registration.showNotification(data.title || 'DMS Notification', {
        body: data.body || 'You have new delivery updates.',
        icon: '/icons/icon-192.svg',
        badge: '/icons/icon-192.svg'
      });
    } catch (e) {}
  }
});
