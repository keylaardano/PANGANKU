
@extends('layouts.app')

@section('title', 'Checkout - PANGANKU')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('content')

@php
    $groupedItems = $cartItems->groupBy(function ($item) {
        return $item->product->merchant->id;
    });
@endphp

<main class="checkout-page">
    <div class="checkout-container">

        <a href="{{ route('keranjang.index') }}" class="checkout-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Keranjang
        </a>

        <div class="checkout-heading">
            <h1>Checkout</h1>
            <p>Periksa pesanan dan tentukan jadwal pengambilan produkmu.</p>
        </div>

        @if(session('error'))
            <div class="checkout-alert checkout-alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="checkout-alert checkout-alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
            @csrf

            <section class="checkout-section">
                <div class="checkout-section-title">
                    <i class="bi bi-geo-alt-fill"></i>
                    Lokasi Pengambilan
                </div>

                <div id="checkoutMap" class="checkout-map"></div>

                <p class="checkout-map-note">
                    Peta menampilkan lokasi toko tempat produk pesananmu akan diambil.
                </p>

                <div class="pickup-location-list">
                    @foreach($groupedItems as $merchantItems)
                        @php
                            $merchant = $merchantItems->first()->product->merchant;
                        @endphp

                        <div class="pickup-location">
                            <i class="bi bi-shop"></i>
                            <div>
                                <strong>{{ $merchant->nama_merchant }}</strong>
                                <span>
                                    {{ $merchant->alamat_lengkap ?: 'Alamat toko belum tersedia' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="checkout-section">
                <div class="checkout-section-title">
                    <i class="bi bi-calendar2-check"></i>
                    Jadwal Pickup
                </div>

                <p class="checkout-description">
                    Satu tanggal dan jam pengambilan berlaku untuk seluruh toko dalam pesanan ini.
                </p>

                <div class="pickup-form-grid">
                    <div class="checkout-field">
                        <label for="tanggal_pickup">Tanggal Pengambilan</label>
                        <input
                            type="date"
                            id="tanggal_pickup"
                            name="tanggal_pickup"
                            min="{{ now()->toDateString() }}"
                            value="{{ old('tanggal_pickup') }}"
                            required
                        >
                    </div>

                    <div class="checkout-field">
                        <label for="jam_pickup">Jam Pengambilan</label>
                        <select id="jam_pickup" name="jam_pickup" required>
                            <option value="">Pilih jam pickup</option>

                            @foreach([
                                '08:00', '08:30',
                                '09:00', '09:30',
                                '10:00', '10:30',
                                '11:00', '11:30',
                                '12:00', '12:30',
                                '13:00', '13:30',
                                '14:00', '14:30',
                                '15:00', '15:30',
                                '16:00', '16:30',
                                '17:00'
                            ] as $jam)
                                <option
                                    value="{{ $jam }}"
                                    {{ old('jam_pickup') === $jam ? 'selected' : '' }}
                                >
                                    {{ $jam }} WIB
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <p class="checkout-hint">
                    Pastikan kamu dapat mengambil seluruh produk di toko-toko yang tertera.
                </p>
            </section>

            <section class="checkout-section">
                <div class="checkout-section-title">
                    <i class="bi bi-bag-check-fill"></i>
                    Detail Produk
                </div>

                @foreach($groupedItems as $merchantItems)
                    @php
                        $merchant = $merchantItems->first()->product->merchant;
                    @endphp

                    <div class="checkout-merchant">
                        <div class="checkout-merchant-heading">
                            <i class="bi bi-shop"></i>
                            {{ $merchant->nama_merchant }}
                        </div>

                        @foreach($merchantItems as $item)
                            @php
                                $product = $item->product;
                                $subtotal = $item->jumlah * $product->harga_jual;
                                $image = $product->images->first();
                            @endphp

                            <div class="checkout-product">
                                <div class="checkout-product-image">
                                    @if($image)
                                        <img
                                            src="{{ route('catalog.products.photo', $image->id) }}"
                                            alt="{{ $product->nama_produk }}"
                                        >
                                    @else
                                        <i class="bi bi-basket2"></i>
                                    @endif
                                </div>

                                <div class="checkout-product-info">
                                    <strong>{{ $product->nama_produk }}</strong>
                                    <span>
                                        @if($product->grade)
                                            Grade {{ $product->grade }} ·
                                        @endif
                                        {{ $item->jumlah }} {{ $product->satuan }}
                                    </span>
                                </div>

                                <div class="checkout-product-price">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                    <small>
                                        Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                                        / {{ $product->satuan }}
                                    </small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>

            <section class="checkout-section">
                <div class="checkout-section-title">
                    <i class="bi bi-credit-card-2-front-fill"></i>
                    Metode Pembayaran
                </div>

                <label class="checkout-payment-option">
                    <input
                        type="radio"
                        name="metode_pembayaran"
                        value="xendit"
                        checked
                        required
                    >

                    <div class="checkout-payment-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div class="checkout-payment-info">
                        <strong>Pembayaran Digital</strong>
                        <span>Transfer bank, e-wallet, dan QRIS melalui Xendit.</span>
                    </div>
                </label>

                <p class="checkout-hint">
                    Kamu akan diarahkan ke halaman pembayaran Xendit setelah membuat pesanan.
                </p>
            </section>

            <section class="checkout-section">
                <div class="checkout-section-title">
                    <i class="bi bi-receipt"></i>
                    Rincian Pembayaran
                </div>

                <div class="checkout-summary-row">
                    <span>Total produk ({{ $cartItems->count() }} jenis)</span>
                    <strong>Rp{{ number_format($totalHarga, 0, ',', '.') }}</strong>
                </div>

                <div class="checkout-summary-row">
                    <span>Biaya pengambilan</span>
                    <strong>Gratis</strong>
                </div>

                <div class="checkout-summary-total">
                    <span>Total Pembayaran</span>
                    <strong>Rp{{ number_format($totalHarga, 0, ',', '.') }}</strong>
                </div>

                <button type="submit" class="checkout-submit" id="checkoutSubmit">
                    Buat Pesanan
                </button>
            </section>
        </form>
    </div>
</main>

@endsection

@push('scripts')
<script>
    window.checkoutPickupLocations = {{ Illuminate\Support\Js::from($pickupLocations) }};
</script>
@endpush
