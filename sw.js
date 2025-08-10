/* Service Worker für NeelixberliN - PWA & Performance */
const CACHE_NAME = 'neelix-v2025.1';
const STATIC_CACHE = 'neelix-static-v1';
const DYNAMIC_CACHE = 'neelix-dynamic-v1';

// Critical Resources für sofortiges Caching
const CRITICAL_ASSETS = [
  '/',
  '/wp-content/themes/neelixberlin/style.css',
  '/wp-content/themes/neelixberlin/assets/js/enhanced-navigation.js',
  '/wp-content/themes/neelixberlin/assets/css/critical.css',
  '/manifest.json',
  '/offline.html'
];

// Crisis Resources für Offline-Verfügbarkeit
const CRISIS_RESOURCES = [
  '/akute-hilfe-bei-suchtdruck/',
  '/krisenintervention/',
  '/notfall-kontakte/',
  '/selbsthilfe-ubungen/'
];

// Install Event - Critical Assets cachen
self.addEventListener('install', event => {
  console.log('[SW] Installing Service Worker v2025.1');
  
  event.waitUntil(
    caches.open(STATIC_CACHE)
      .then(cache => {
        console.log('[SW] Caching critical assets');
        return cache.addAll([...CRITICAL_ASSETS, ...CRISIS_RESOURCES]);
      })
      .then(() => {
        console.log('[SW] Critical assets cached successfully');
        return self.skipWaiting();
      })
      .catch(err => {
        console.error('[SW] Failed to cache critical assets:', err);
      })
  );
});

// Activate Event - Alte Caches löschen
self.addEventListener('activate', event => {
  console.log('[SW] Activating Service Worker');
  
  event.waitUntil(
    caches.keys()
      .then(cacheNames => {
        return Promise.all(
          cacheNames
            .filter(name => name !== STATIC_CACHE && name !== DYNAMIC_CACHE)
            .map(name => {
              console.log('[SW] Deleting old cache:', name);
              return caches.delete(name);
            })
        );
      })
      .then(() => {
        console.log('[SW] Service Worker activated');
        return self.clients.claim();
      })
  );
});

// Fetch Event - Intelligente Caching-Strategie
self.addEventListener('fetch', event => {
  const request = event.request;
  const url = new URL(request.url);
  
  // Skip non-GET requests
  if (request.method !== 'GET') return;
  
  // Skip admin und wp-admin
  if (url.pathname.includes('/wp-admin/') || 
      url.pathname.includes('/wp-login.php')) {
    return;
  }

  event.respondWith(
    handleRequest(request)
  );
});

// Request Handler mit verschiedenen Strategien
async function handleRequest(request) {
  const url = new URL(request.url);
  const pathname = url.pathname;
  
  try {
    // 1. Crisis Resources - Cache First (Offline verfügbar)
    if (isCrisisResource(pathname)) {
      return await cacheFirstStrategy(request);
    }
    
    // 2. Static Assets - Cache First
    if (isStaticAsset(pathname)) {
      return await cacheFirstStrategy(request);
    }
    
    // 3. API Calls - Network First
    if (isApiCall(pathname)) {
      return await networkFirstStrategy(request);
    }
    
    // 4. Pages - Stale While Revalidate
    if (isPageRequest(pathname)) {
      return await staleWhileRevalidateStrategy(request);
    }
    
    // 5. Default - Network First
    return await networkFirstStrategy(request);
    
  } catch (error) {
    console.error('[SW] Request failed:', error);
    
    // Fallback für kritische Seiten
    if (isCrisisResource(pathname)) {
      const cache = await caches.open(STATIC_CACHE);
      const fallback = await cache.match('/offline.html');
      return fallback || new Response('Offline - Crisis resources temporarily unavailable', {
        status: 503,
        statusText: 'Service Unavailable'
      });
    }
    
    throw error;
  }
}

// Cache First Strategy - Für Critical Assets
async function cacheFirstStrategy(request) {
  const cache = await caches.open(STATIC_CACHE);
  const cached = await cache.match(request);
  
  if (cached) {
    // Background fetch für Updates
    fetch(request).then(response => {
      if (response.status === 200) {
        cache.put(request, response.clone());
      }
    }).catch(() => {}); // Silent fail für Background Updates
    
    return cached;
  }
  
  const response = await fetch(request);
  if (response.status === 200) {
    cache.put(request, response.clone());
  }
  
  return response;
}

// Network First Strategy - Für API Calls
async function networkFirstStrategy(request) {
  const cache = await caches.open(DYNAMIC_CACHE);
  
  try {
    const response = await fetch(request);
    if (response.status === 200) {
      cache.put(request, response.clone());
    }
    return response;
  } catch (error) {
    const cached = await cache.match(request);
    if (cached) {
      return cached;
    }
    throw error;
  }
}

// Stale While Revalidate - Für Pages
async function staleWhileRevalidateStrategy(request) {
  const cache = await caches.open(DYNAMIC_CACHE);
  const cached = await cache.match(request);
  
  // Background fetch
  const fetchPromise = fetch(request).then(response => {
    if (response.status === 200) {
      cache.put(request, response.clone());
    }
    return response;
  });
  
  // Return cached version immediately if available
  if (cached) {
    return cached;
  }
  
  // Wait for network if no cache
  return await fetchPromise;
}

// Helper Functions
function isCrisisResource(pathname) {
  return CRISIS_RESOURCES.some(resource => pathname.includes(resource)) ||
         pathname.includes('/notfall/') ||
         pathname.includes('/krise/') ||
         pathname.includes('/hilfe/');
}

function isStaticAsset(pathname) {
  return pathname.includes('/assets/') ||
         pathname.includes('/wp-content/') ||
         pathname.match(/\.(css|js|png|jpg|jpeg|gif|svg|woff|woff2|ttf|ico)$/);
}

function isApiCall(pathname) {
  return pathname.includes('/wp-json/') ||
         pathname.includes('/api/') ||
         pathname.includes('/ajax/');
}

function isPageRequest(pathname) {
  return !isStaticAsset(pathname) && !isApiCall(pathname);
}

// Message Handling für Client Communication
self.addEventListener('message', event => {
  const { type, payload } = event.data;
  
  switch (type) {
    case 'SKIP_WAITING':
      self.skipWaiting();
      break;
      
    case 'GET_VERSION':
      event.ports[0].postMessage({ version: CACHE_NAME });
      break;
      
    case 'CLEAR_CACHE':
      clearAllCaches().then(() => {
        event.ports[0].postMessage({ success: true });
      });
      break;
      
    case 'CACHE_CRISIS_RESOURCE':
      cacheCrisisResource(payload.url).then(() => {
        event.ports[0].postMessage({ success: true });
      });
      break;
      
    default:
      console.log('[SW] Unknown message type:', type);
  }
});

// Crisis Resource Caching
async function cacheCrisisResource(url) {
  const cache = await caches.open(STATIC_CACHE);
  try {
    const response = await fetch(url);
    if (response.status === 200) {
      await cache.put(url, response);
      console.log('[SW] Crisis resource cached:', url);
    }
  } catch (error) {
    console.error('[SW] Failed to cache crisis resource:', error);
  }
}

// Clear All Caches
async function clearAllCaches() {
  const cacheNames = await caches.keys();
  await Promise.all(
    cacheNames.map(name => caches.delete(name))
  );
  console.log('[SW] All caches cleared');
}

// Background Sync für Offline Actions
self.addEventListener('sync', event => {
  if (event.tag === 'crisis-message') {
    event.waitUntil(syncCrisisMessages());
  }
});

// Sync Crisis Messages
async function syncCrisisMessages() {
  // Implementation für Offline Crisis Messages
  console.log('[SW] Syncing crisis messages...');
  
  // Hier würden gespeicherte Crisis Messages versendet werden
  // wenn die Verbindung wieder da ist
}

// Push Notifications für Crisis Alerts
self.addEventListener('push', event => {
  if (!event.data) return;
  
  try {
    const data = event.data.json();
    
    if (data.type === 'crisis-alert') {
      event.waitUntil(
        self.registration.showNotification('NeelixberliN - Akute Hilfe', {
          body: data.message,
          icon: '/assets/icons/icon-192x192.png',
          badge: '/assets/icons/badge-72x72.png',
          tag: 'crisis-alert',
          requireInteraction: true,
          actions: [
            {
              action: 'open-help',
              title: 'Sofort Hilfe'
            },
            {
              action: 'call-hotline',
              title: 'Hotline anrufen'
            }
          ]
        })
      );
    }
  } catch (error) {
    console.error('[SW] Push notification error:', error);
  }
});

// Notification Click Handler
self.addEventListener('notificationclick', event => {
  event.notification.close();
  
  if (event.action === 'open-help') {
    event.waitUntil(
      clients.openWindow('/akute-hilfe-bei-suchtdruck/')
    );
  } else if (event.action === 'call-hotline') {
    event.waitUntil(
      clients.openWindow('tel:08001110111')
    );
  } else {
    event.waitUntil(
      clients.openWindow('/')
    );
  }
});

console.log('[SW] Service Worker v2025.1 loaded successfully');