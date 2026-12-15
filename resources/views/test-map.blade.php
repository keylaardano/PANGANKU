
@extends('layouts.app')

@section('title', 'Tes Pilih Lokasi - PANGANKU')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    .test-map-page {
        min-height: 100vh;
        padding: 35px 5%;
        background: #FAFBF8;
        color: #243D2E;
    }

    .test-map-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .test-map-container h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .test-map-container p {
        color: #66736A;
        margin-bottom: 20px;
    }

    #testMap {
        width: 100%;
        height: 480px;
        border-radius: 14px;
        border: 1px solid #DDE5DC;
        background: #E8EEE8;
        z-index: 1;
    }

    .map-status {
        margin-top: 12px;
        font-size: 13px;
        color: #66736A;
    }

    .location-info {
        margin-top: 18px;
        padding: 18px;
        background: white;
        border: 1px solid #DDE5DC;
        border-radius: 12px;
    }

    .location-info p {
        margin: 8px 0 0;
        color: #243D2E;
        word-break: break-word;
    }

    @media (max-width: 600px) {
        .test-map-page {
            padding: 24px 16px;
        }

        .test-map-container h1 {
            font-size: 23px;
        }

        #testMap {
            height: 400px;
        }
    }
</style>
@endpush

@section('content')
<main class="test-map-page">
    <div class="test-map-container">

        <h1>Pilih Lokasi</h1>

        <p>Klik titik pada peta untuk menentukan lokasi yang diinginkan.</p>

        <div id="testMap"></div>

        <div id="mapStatus" class="map-status">
            Memuat peta...
        </div>

        <div class="location-info">
            <strong>Lokasi yang dipilih</strong>

            <p id="latitude">Latitude: Belum dipilih</p>

            <p id="longitude">Longitude: Belum dipilih</p>
        </div>

    </div>
</main>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const status = document.getElementById('mapStatus');

    if (typeof L === 'undefined') {
        status.textContent = 'Leaflet gagal dimuat. Periksa koneksi internet.';
        return;
    }

    const map = L.map('testMap').setView([-7.4469, 112.7183], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    })
    .addTo(map)
    .on('tileload', function () {
        status.textContent = 'Peta berhasil dimuat.';
    })
    .on('tileerror', function () {
        status.textContent = 'Gagal memuat gambar peta. Periksa koneksi internet.';
    });

    let marker = null;

    map.on('click', function (event) {

        const latitude = event.latlng.lat;
        const longitude = event.latlng.lng;

        if (marker) {
            map.removeLayer(marker);
        }

        marker = L.marker([latitude, longitude])
            .addTo(map);

        marker.bindPopup('Lokasi dipilih').openPopup();

        document.getElementById('latitude').textContent =
            'Latitude: ' + latitude;

        document.getElementById('longitude').textContent =
            'Longitude: ' + longitude;
    });

    setTimeout(function () {
        map.invalidateSize();
    }, 500);

});
</script>
@endpush
