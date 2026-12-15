
@extends('layouts.app')

@section('title', $product->nama_produk . ' - PANGANKU')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
@endpush

@section('content')

<main class="detail-page">
    <div class="detail-container">

        <nav class="detail-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('jelajah') }}">Katalog Produk</a>
            <i class="bi bi-chevron-right"></i>
            <span>{{ $product->nama_produk }}</span>
        </nav>

        <section class="detail-gallery-section">

            <div class="detail-main-image">

                @if ($product->images->isNotEmpty())
                    <img
                        id="mainProductImage"
                        src="{{ route('catalog.products.photo', $product->images->first()->id) }}"
                        alt="{{ $product->nama_produk }}"
                    >
                @else
                    <div class="detail-image-placeholder">
                        <i class="bi bi-image"></i>
                        <span>Foto produk belum tersedia</span>
                    </div>
                @endif

                @if ($product->grade)
                    <span class="detail-grade">
                        Grade {{ $product->grade }}
                    </span>
                @endif

            </div>

            @if ($product->images->count() > 1)
                <div class="detail-thumbnails">
                    @foreach ($product->images as $image)
                        <button
                            type="button"
                            class="detail-thumbnail {{ $loop->first ? 'active' : '' }}"
                            data-image="{{ route('catalog.products.photo', $image->id) }}"
                            aria-label="Lihat foto {{ $loop->iteration }}"
                        >
                            <img
                                src="{{ route('catalog.products.photo', $image->id) }}"
                                alt="Foto {{ $loop->iteration }} {{ $product->nama_produk }}"
                            >
                        </button>
                    @endforeach
                </div>
            @endif

        </section>

        <section class="detail-information">

            <div class="detail-heading">
                <span class="detail-category">
                    <i class="bi bi-tag"></i>
                    {{ $product->category?->nama_kategori ?? 'Lainnya' }}
                </span>

                <h1>{{ $product->nama_produk }}</h1>

                <div class="detail-merchant">
                    <span class="merchant-icon">
                        <i class="bi bi-shop"></i>
                    </span>

                    <span class="merchant-text">
                        <small>Produk dijual oleh</small>
                        <strong>
                            {{ $product->merchant?->nama_merchant ?? 'Merchant PANGANKU' }}
                        </strong>
                    </span>
                </div>
            </div>

            <div class="detail-price-area">
                <div class="detail-price">
                    <strong>
                        Rp{{ number_format((float) $product->harga_jual, 0, ',', '.') }}
                    </strong>

                    @if (
                        (float) $product->harga_normal > (float) $product->harga_jual
                        && (float) $product->harga_normal > 0
                    )
                        <del>
                            Rp{{ number_format((float) $product->harga_normal, 0, ',', '.') }}
                        </del>

                        @php
                            $discount = round(
                                (
                                    ((float) $product->harga_normal - (float) $product->harga_jual)
                                    / (float) $product->harga_normal
                                ) * 100
                            );
                        @endphp

                        <span class="detail-discount">
                            Hemat {{ $discount }}%
                        </span>
                    @endif
                </div>

                <div class="detail-stock">
                    <i class="bi bi-box-seam"></i>
                    <span>
                        Stok tersedia:
                        <strong>
                            {{ rtrim(rtrim(number_format((float) $product->stok, 2, ',', '.'), '0'), ',') }}
                            {{ $product->satuan }}
                        </strong>
                    </span>
                </div>
            </div>

            <div class="detail-description">
                <h2>
                    <i class="bi bi-card-text"></i>
                    Deskripsi Produk
                </h2>

                <p>
                    {{ $product->deskripsi ?: 'Belum ada deskripsi produk.' }}
                </p>
            </div>

            <div class="detail-specifications-section">
                <h2>
                    <i class="bi bi-clipboard2-check"></i>
                    Informasi dan Spesifikasi
                </h2>

                <div class="detail-specifications">

                    <div class="specification-item">
                        <span>Kategori</span>
                        <strong>{{ $product->category?->nama_kategori ?? '-' }}</strong>
                    </div>

                    <div class="specification-item">
                        <span>Grade Produk</span>
                        <strong>{{ $product->grade ?: '-' }}</strong>
                    </div>

                    <div class="specification-item">
                        <span>Skor Kualitas</span>
                        <strong>
                            {{ $product->skor_kualitas !== null
                                ? number_format((float) $product->skor_kualitas, 2, ',', '.')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Stok Tersedia</span>
                        <strong>
                            {{ rtrim(rtrim(number_format((float) $product->stok, 2, ',', '.'), '0'), ',') }}
                            {{ $product->satuan }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Satuan Produk</span>
                        <strong>{{ $product->satuan ?: '-' }}</strong>
                    </div>

                    <div class="specification-item">
                        <span>Kondisi Penyimpanan</span>
                        <strong>{{ $product->kondisi_penyimpanan ?: '-' }}</strong>
                    </div>

                    <div class="specification-item">
                        <span>Durasi Simpan</span>
                        <strong>
                            {{ $product->durasi_simpan_jam !== null
                                ? $product->durasi_simpan_jam . ' jam'
                                : '-' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Batas Konsumsi</span>
                        <strong>
                            {{ $product->batas_konsumsi
                                ? $product->batas_konsumsi->format('d M Y, H:i')
                                : '-' }}
                        </strong>
                    </div>

                    <div class="specification-item">
                        <span>Status Produk</span>
                        <strong class="status-available">
                            {{ ucfirst($product->status ?? '-') }}
                        </strong>
                    </div>

                </div>
            </div>

            @if ($product->catatan_ai)
                <div class="detail-ai-note">
                    <h2>
                        <i class="bi bi-stars"></i>
                        Catatan Kualitas Produk
                    </h2>

                    <p>{{ $product->catatan_ai }}</p>
                </div>
            @endif

            <div class="detail-purchase">

                <form
                    action="{{ route('keranjang.store', $product->id) }}"
                    method="POST"
                    id="cartForm"
                >
                    @csrf

                    <div class="detail-quantity">
                        <label for="productQuantity">Jumlah Pembelian</label>

                        <div class="quantity-control">
                            <button
                                type="button"
                                id="quantityMinus"
                                aria-label="Kurangi jumlah"
                            >
                                <i class="bi bi-dash"></i>
                            </button>

                            <input
                                type="number"
                                name="jumlah"
                                id="productQuantity"
                                value="1"
                                min="0.01"
                                max="{{ $product->stok }}"
                                step="0.01"
                                data-stock="{{ $product->stok }}"
                                required
                            >

                            <button
                                type="button"
                                id="quantityPlus"
                                aria-label="Tambah jumlah"
                            >
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>

                        <small>Satuan: {{ $product->satuan }}</small>
                    </div>

                    <div class="detail-actions">

                        <button
                            type="submit"
                            class="detail-cart-button"
                            id="addToCartButton"
                            aria-label="Tambahkan ke keranjang"
                            title="Tambahkan ke keranjang"
                        >
                            <i class="bi bi-cart-plus"></i>
                        </button>

                        <button
                            type="button"
                            class="detail-buy-button"
                            id="buyNowButton"
                            data-product-id="{{ $product->id }}"
                        >
                            <i class="bi bi-bag"></i>
                            <span>Beli Sekarang</span>
                        </button>

                    </div>

                </form>

                <p class="detail-purchase-note">
                    <i class="bi bi-shield-check"></i>
                    Pastikan jumlah pembelian sesuai dengan kebutuhanmu.
                </p>

            </div>

        </section>

        <div class="detail-back">
            <a href="{{ route('jelajah') }}">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Katalog
            </a>
        </div>

    </div>
</main>

@push('scripts')
    @vite('resources/js/product-detail.js')
@endpush

@endsection
