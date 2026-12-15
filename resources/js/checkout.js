document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('checkoutMap');
    const checkoutForm = document.getElementById('checkoutForm');
    const checkoutSubmit = document.getElementById('checkoutSubmit');

    if (checkoutForm && checkoutSubmit) {
        checkoutForm.addEventListener('submit', function () {
            checkoutSubmit.disabled = true;
            checkoutSubmit.textContent = 'Memproses Pesanan...';
        });
    }

    if (!mapElement) {
        return;
    }

    mapElement.style.width = '100%';
    mapElement.style.minHeight = '350px';

    if (typeof L === 'undefined') {
        console.error('Leaflet belum berhasil dimuat.');

        mapElement.innerHTML =
            '<div style="padding:20px;text-align:center;color:#dc3545;">Peta gagal dimuat. Periksa koneksi internet dan refresh halaman.</div>';

        return;
    }

    const locations = Array.isArray(window.checkoutPickupLocations)
        ? window.checkoutPickupLocations
        : [];

    console.log('Data lokasi pickup:', locations);

    const map = L.map(mapElement, {
        zoomControl: true,
        scrollWheelZoom: true
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markers = [];

    locations.forEach(function (location) {
        const latitude = Number(location.latitude);
        const longitude = Number(location.longitude);

        if (
            location.latitude === null ||
            location.latitude === '' ||
            location.longitude === null ||
            location.longitude === '' ||
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude) ||
            latitude < -90 ||
            latitude > 90 ||
            longitude < -180 ||
            longitude > 180
        ) {
            console.warn('Koordinat merchant tidak valid:', location);
            return;
        }

        const marker = L.marker([latitude, longitude]).addTo(map);

        const popup = document.createElement('div');

        const name = document.createElement('strong');
        name.textContent = location.name || 'Lokasi Merchant';

        const address = document.createElement('p');
        address.textContent = location.address || 'Alamat toko belum tersedia';
        address.style.margin = '6px 0 0';
        address.style.fontSize = '12px';

        popup.appendChild(name);
        popup.appendChild(address);

        marker.bindPopup(popup);

        markers.push(marker);
    });

    if (markers.length > 0) {
        const markerGroup = L.featureGroup(markers);

        map.fitBounds(markerGroup.getBounds().pad(0.2));

        if (markers.length === 1) {
            map.setView(markers[0].getLatLng(), 16);
        }

        markers[0].openPopup();

        console.log('Berhasil menampilkan', markers.length, 'lokasi merchant.');
    } else {
        map.setView([-7.313248, 112.728332], 15);

        const message = document.createElement('div');
        message.style.cssText =
            'position:absolute;z-index:1000;top:10px;left:50%;transform:translateX(-50%);background:white;padding:10px 15px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,.2);font-size:12px;max-width:90%;text-align:center;';

        message.textContent =
            'Belum ada koordinat lokasi toko yang dapat ditampilkan.';

        mapElement.appendChild(message);

        console.warn('Tidak ada lokasi merchant dengan koordinat valid.');
    }

    setTimeout(function () {
        map.invalidateSize(true);
    }, 300);

    setTimeout(function () {
        map.invalidateSize(true);
    }, 1000);

    window.addEventListener('resize', function () {
        map.invalidateSize();
    });
});