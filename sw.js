// DukaSmart Pro — Service Worker
// Minimal version: enables "Add to Home Screen" install prompt.
// Caching can be expanded later for offline support.

self.addEventListener('install', (event) => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (event) => {
  // Pass-through for now — always fetch from network.
  // Future: cache static assets (style.css, icons) for offline use.
  event.respondWith(fetch(event.request).catch(() => caches.match(event.request)));
});
