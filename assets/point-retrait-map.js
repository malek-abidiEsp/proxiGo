document.addEventListener('DOMContentLoaded', function () {
    if (typeof L === 'undefined') return;

    const tunisCenter = [36.8065, 10.1815];
    const tiles = function (map) {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
    };

    const picker = document.getElementById('point-picker-map');

    if (picker) {
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const latLabel = document.getElementById('selected-latitude');
        const lngLabel = document.getElementById('selected-longitude');

        const savedLat = parseFloat(picker.dataset.latitude || latInput.value);
        const savedLng = parseFloat(picker.dataset.longitude || lngInput.value);
        const hasSaved = Number.isFinite(savedLat) && Number.isFinite(savedLng);

        const map = L.map(picker).setView(
            hasSaved ? [savedLat, savedLng] : tunisCenter,
            hasSaved ? 16 : 12
        );

        tiles(map);

        let marker = null;

        function selectLocation(lat, lng) {
            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);
            latLabel.textContent = lat.toFixed(7);
            lngLabel.textContent = lng.toFixed(7);

            if (marker) marker.setLatLng([lat, lng]);
            else marker = L.marker([lat, lng]).addTo(map);
        }

        if (hasSaved) {
            selectLocation(savedLat, savedLng);
        }

        map.on('click', function (event) {
            const lat = event.latlng.lat;
            const lng = event.latlng.lng;

            if (lat < 30 || lat > 38 || lng < 7 || lng > 12) {
                return;
            }

            selectLocation(lat, lng);
        });

        setTimeout(function () { map.invalidateSize(); }, 200);
    }

    const display = document.getElementById('pickup-map');

    if (display) {
        let points = [];

        try {
            points = JSON.parse(display.dataset.points || '[]');
        } catch (error) {
            points = [];
        }

        const map = L.map(display).setView(tunisCenter, 7);
        tiles(map);

        const bounds = [];

        points.forEach(function (point) {
            const lat = Number(point.latitude);
            const lng = Number(point.longitude);

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
            if (lat < 30 || lat > 38 || lng < 7 || lng > 12) return;

            const marker = L.marker([lat, lng]).addTo(map);
            const popup = document.createElement('div');
            const name = document.createElement('strong');
            const address = document.createElement('div');

            name.textContent = point.nom || 'Pickup Point';
            address.textContent = point.adresse || '';

            popup.appendChild(name);
            popup.appendChild(address);
            marker.bindPopup(popup);

            bounds.push([lat, lng]);
        });

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
        }

        setTimeout(function () { map.invalidateSize(); }, 200);
    }
});
