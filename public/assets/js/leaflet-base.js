function iniciarMapa(id) {
    if (!window.L) return null;
    const reduzir = document.documentElement.classList.contains('ac-movimento')
        || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mapa = L.map(id, {zoomAnimation: !reduzir, fadeAnimation: !reduzir})
        .setView([-8.4209, -37.0548], 14);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(mapa);
    return mapa;
}
