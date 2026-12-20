/**
 * Loads the Leaflet map with a marker for the library location.
 * Coordinates come from data-* attributes of #map (set in PHP config).
 */
(function () {
    'use strict';

    var el = document.getElementById('map');
    if (!el || typeof L === 'undefined') {
        if (el) { el.textContent = 'Ο χάρτης δεν μπόρεσε να φορτωθεί.'; }
        return;
    }

    var lat = parseFloat(el.dataset.lat);
    var lng = parseFloat(el.dataset.lng);

    var map = L.map(el).setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map)
        .bindPopup('<strong>' + el.dataset.name + '</strong><br>' + el.dataset.address)
        .openPopup();
})();
