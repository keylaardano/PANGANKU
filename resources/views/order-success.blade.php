
@extends('layouts.app')
@section('title', 'Pesanan Berhasil - PANGANKU')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/order-success.css') }}">
@endpush

@section('content')

@php
    $lunas = $order->status_pembayaran === 'paid';
    $expired = $order->status_pembayaran === 'expired';
    $itemsByMerchant = $order->items->groupBy('merchant_id');
@endphp

<main class="success-page">
    <div class="success-container">

        {{-- BANNER STATUS PEMBAYARAN --}}
        <section class="success-banner">
            <div class="success-icon" id="paymentIcon">
                <i class="bi {{ $lunas ? 'bi-check-lg' : ($expired ? 'bi-x-lg' : 'bi-clock-history') }}"></i>
            </div>

            <h1 id="paymentHeading">
                @if($lunas)
                    Pembayaran Berhasil!
                @elseif($expired)
                    Sesi Pembayaran Kedaluwarsa
                @else
                    Pesanan Berhasil Dibuat!
                @endif
            </h1>

            <p id="paymentDescription">
                @if($lunas)
                    Pembayaran kamu sudah lunas. Terima kasih sudah berbelanja di PANGANKU.
                @elseif($expired)
                    Sesi pembayaran pesanan kamu sudah berakhir. Silakan buat pesanan baru jika masih ingin berbelanja.
                @else
                    Pesanan kamu sedang menunggu konfirmasi pembayaran dari Xendit.
                @endif
            </p>
        </section>

        {{-- PETA LOKASI TOKO --}}
        <section class="success-card">
            <h2>Lokasi Pengambilan Toko</h2>

            @foreach($itemsByMerchant as $items)
                @php
                    $merchant = $items->first();

                    $latitude = $merchant->latitude;
                    $longitude = $merchant->longitude;

                    $lokasiTersedia = is_numeric($latitude)
                        && is_numeric($longitude);
                @endphp

                <div class="merchant-map">

                    <div class="merchant-map-info">
                        <div class="merchant-map-icon">
                            <i class="bi bi-shop"></i>
                        </div>

                        <div class="merchant-map-detail">
                            <strong>{{ $merchant->nama_merchant ?? 'Toko' }}</strong>

                            <p>
                                <i class="bi bi-geo-alt"></i>
                                {{ $merchant->alamat_pickup ?? 'Alamat belum tersedia' }}

                                @if($merchant->kota_pickup)
                                    , {{ $merchant->kota_pickup }}
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($lokasiTersedia)
                        <div class="merchant-map-frame">
                            <iframe
                                src="https://maps.google.com/maps?q={{ $latitude }},{{ $longitude }}&z=16&output=embed"
                                width="100%"
                                height="280"
                                style="border:0;"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Lokasi {{ $merchant->nama_merchant }}">
                            </iframe>
                        </div>

                        <a
                            href="https://www.google.com/maps?q={{ $latitude }},{{ $longitude }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="merchant-map-link">
                            <i class="bi bi-map"></i>
                            Buka di Google Maps
                        </a>
                    @else
                        <div class="merchant-map-empty">
                            <i class="bi bi-geo-alt"></i>
                            <p>Lokasi toko belum tersedia.</p>
                        </div>
                    @endif

                </div>
            @endforeach
        </section>

        {{-- PENGECEKAN PEMBAYARAN --}}
        <div
            id="paymentChecking"
            class="payment-checking"
            style="{{ $lunas || $expired ? 'display:none;' : '' }}"
        >
            <i class="bi bi-arrow-repeat"></i>
            <span>Mengecek status pembayaran otomatis...</span>
        </div>

        {{-- DETAIL PEMESANAN --}}
        <section class="success-card">
            <h2>Detail Pemesanan</h2>

            <div class="success-row">
                <span>Kode Pesanan</span>
                <strong>{{ $order->kode_pesanan }}</strong>
            </div>

            <div class="success-row">
                <span>Status Pesanan</span>
                <strong id="orderStatus">
                    {{ ucwords(str_replace('_', ' ', $order->status_pesanan)) }}
                </strong>
            </div>

            <div class="success-row">
                <span>Status Pembayaran</span>

                <span id="paymentStatus">
                    @if($lunas)
                        <span class="success-status">LUNAS</span>
                    @elseif($expired)
                        <span class="success-status waiting-status">EXPIRED</span>
                    @else
                        <span class="success-status waiting-status">PENDING</span>
                    @endif
                </span>
            </div>

            <div class="success-row">
                <span>Metode Pembayaran</span>
                <strong>{{ ucfirst($order->metode_pembayaran ?? 'Xendit') }}</strong>
            </div>
        </section>

        {{-- JADWAL PENGAMBILAN --}}
        <section class="success-card">
            <h2>Jadwal Pengambilan</h2>

            <div class="pickup-info">
                <div class="pickup-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <strong>Tanggal Pengambilan</strong>
                    <span>
                        {{ $order->tanggal_pickup?->translatedFormat('l, d F Y') ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="pickup-info">
                <div class="pickup-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div>
                    <strong>Jam Pengambilan</strong>
                    <span>
                        {{ $order->jam_pickup ? substr((string) $order->jam_pickup, 0, 5) . ' WIB' : '-' }}
                    </span>
                </div>
            </div>
        </section>

        {{-- PRODUK YANG DIBELI --}}
        <section class="success-card">
            <h2>Produk yang Dibeli</h2>

            @foreach($order->items as $item)
                <div class="product-item">

                    <div class="product-detail">
                        <strong>{{ $item->nama_produk }}</strong>

                        <span>
                            {{ $item->jumlah }} {{ $item->satuan }}

                            @if($item->grade)
                                · Grade {{ $item->grade }}
                            @endif
                        </span>

                        <small>
                            Harga satuan:
                            Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </small>

                        <small>
                            Status pengambilan:
                            {{ ucwords(str_replace('_', ' ', $item->status_pengambilan ?? 'menunggu')) }}
                        </small>
                    </div>

                    <strong class="product-price">
                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                    </strong>

                </div>
            @endforeach
        </section>

        {{-- RINCIAN PEMBAYARAN --}}
        <section class="success-card">
            <h2>Rincian Pembayaran</h2>

            <div class="success-row">
                <span>Total Item</span>
                <strong>{{ $order->total_item }}</strong>
            </div>

            <div class="success-total">
                <div>
                    <span>Total Pembayaran</span>

                    <strong>
                        Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                    </strong>
                </div>

                <span id="paymentTotalStatus">
                    @if($lunas)
                        <span class="success-status">LUNAS</span>
                    @elseif($expired)
                        <span class="success-status waiting-status">EXPIRED</span>
                    @else
                        <span class="success-status waiting-status">MENUNGGU</span>
                    @endif
                </span>
            </div>
        </section>

        {{-- INFORMASI PENGAMBILAN --}}
        <section class="success-card">
            <div class="pickup-note">
                <i class="bi bi-info-circle"></i>

                <div>
                    <strong>Informasi Pengambilan</strong>

                    <p id="pickupDescription">
                        @if($lunas)
                            Pembayaran kamu sudah lunas. Silakan datang ke lokasi toko
                            sesuai jadwal pengambilan. Tunjukkan kode pesanan kepada
                            penjual saat mengambil produk.
                        @elseif($expired)
                            Sesi pembayaran sudah kedaluwarsa. Jangan melakukan pembayaran
                            menggunakan sesi tersebut. Silakan buat pesanan baru.
                        @else
                            Pesanan kamu sedang menunggu konfirmasi pembayaran.
                            Silakan tunggu sampai status pembayaran berubah menjadi lunas
                            sebelum mengambil produk.
                        @endif
                    </p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="success-button">
                <i class="bi bi-house-door"></i>
                Kembali ke Beranda
            </a>
        </section>

        {{-- KONTRIBUSI PESANAN --}}
        @if($lunas)
            @php
                $totalJumlahPangan = $order->items->sum('jumlah');

                $namaProdukKontribusi = $order->items
                    ->pluck('nama_produk')
                    ->filter()
                    ->unique()
                    ->values();

                $daftarProduk = $namaProdukKontribusi->implode(', ');

                $satuanKontribusi = $order->items->first()->satuan ?? 'pcs';
            @endphp

            <section class="success-card contribution-card">

                <div class="contribution-heading">
                    <div class="contribution-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>

                    <div>
                        <span class="contribution-caption">
                            Terima Kasih Sudah Berkontribusi
                        </span>

                        <h2>Kontribusi Anda Hari Ini</h2>
                    </div>
                </div>

                <div class="contribution-highlight">
                    <strong>
                        {{ number_format($totalJumlahPangan, 0, ',', '.') }}
                        {{ $satuanKontribusi }}
                    </strong>

                    <span>produk pangan berhasil dimanfaatkan.</span>
                </div>

                <div class="contribution-product">
                    <i class="bi bi-basket2-fill"></i>

                    <span>
                        Anda telah membantu menyelamatkan:
                        <strong>{{ $daftarProduk }}</strong>
                    </span>
                </div>

                <div class="contribution-message">
                    <i class="bi bi-leaf-fill"></i>

                    <p>
                        Setiap produk yang Anda beli membantu mengurangi potensi
                        food waste. Terima kasih telah menjadi bagian dari gerakan
                        menyelamatkan pangan bersama PANGANKU!
                    </p>
                </div>

            </section>
        @endif

    </div>
</main>

@endsection

@push('scripts')
@if(!$lunas && !$expired)
    <script>
        window.orderSuccessConfig = {
            checkUrl: @json(route('buyer.pesanan.cek-pembayaran', $order->id))
        };
    </script>
@endif
@endpush
