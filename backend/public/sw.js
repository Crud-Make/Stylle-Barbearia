/*
 * Service worker do app instalado no celular (PWA dos Barbeiros).
 * Só rede: nada de dado da barbearia fica guardado no celular, para o faturado nunca aparecer velho.
 * Sem internet, a navegação cai na página offline.html, a única coisa guardada em cache.
 */
const CACHE = 'stallys-offline-v1';
const OFFLINE = '/offline.html';

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE).then((cache) => cache.addAll([OFFLINE, '/icone-app-192.png'])),
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((chaves) => Promise.all(chaves.filter((chave) => chave !== CACHE).map((chave) => caches.delete(chave))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') {
        return;
    }

    event.respondWith(fetch(event.request).catch(() => caches.match(OFFLINE)));
});
