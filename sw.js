// Service worker minimal : il rend le site installable comme application.
// Volontairement SANS gestionnaire « fetch » et SANS cache : les pages contiennent des
// messages privés et ne doivent jamais être servies depuis un cache, et un gestionnaire
// fetch vide ralentirait chaque requête.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));
