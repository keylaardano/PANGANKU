
@extends('layouts.app')

@section('title', 'Jelajah Produk - PANGANKU')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/jelajah.css') }}">
@endpush

@section('content')

<main class="jelajah-page">

    <section class="jelajah-heading">
        <div class="jelajah-heading-content">

            <div class="jelajah-heading-text">

                <span class="section-eyebrow">
                    <img
                        src="{{ asset('assets/images/logo.webp') }}"
                        alt="Logo PANGANKU"
                        class="welcome-logo"
                    >
                    SELAMAT DATANG DI
                    <span class="logo-pangan">PANGAN</span><span class="logo-ku">KU</span>
                </span>

                <h1>
                    Explore Goodness
                    <span>Around You!</span>
                </h1>

                <p>
                    Temukan pilihan pangan berkualitas dengan harga lebih hemat dan bantu wujudkan konsumsi yang lebih bijak.
                </p>

            </div>

            <div class="jelajah-heading-image">
                <img
                    src="{{ asset('assets/images/search-keranjang.png') }}"
                    alt="Ilustrasi keranjang belanja PANGANKU"
                >
            </div>

        </div>
    </section>

    <section class="jelajah-search-section">
        <div class="jelajah-search-box">
            <i class="bi bi-search"></i>

            <input
                type="text"
                id="searchProduct"
                placeholder="Cari nama produk yang kamu inginkan..."
                autocomplete="off"
            >

            <button type="button" id="clearSearch" aria-label="Hapus pencarian">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </section>

    <section class="jelajah-filter-section">

        <div class="jelajah-section-heading">
            <div>
                <span class="filter-eyebrow">FILTER PRODUK</span>
                <h2>Temukan yang kamu cari</h2>
            </div>

            <button type="button" id="resetFilters" class="reset-filter">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset filter
            </button>
        </div>

        <div class="filter-group">
            <span class="filter-label">Grade produk</span>

            <div class="filter-options" id="gradeFilters">
                <button type="button" class="filter-chip active" data-grade="all">
                    Semua
                </button>

                @foreach (['A', 'B', 'C', 'D', 'E'] as $grade)
                    <button type="button" class="filter-chip" data-grade="{{ $grade }}">
                        <span class="grade-dot grade-{{ strtolower($grade) }}"></span>
                        Grade {{ $grade }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="filter-group">
            <span class="filter-label">Kategori</span>

            <div class="filter-options" id="categoryFilters">
                <button type="button" class="filter-chip active" data-category="all">
                    Semua kategori
                </button>

                @foreach ([
                    'sayuran' => 'Sayuran',
                    'buah-buahan' => 'Buah-buahan',
                    'roti-dan-pastri' => 'Roti dan Pastri',
                    'makanan-siap-makan' => 'Makanan Siap Makan',
                    'lainnya' => 'Lainnya'
                ] as $slug => $label)
                    <button type="button" class="filter-chip" data-category="{{ $slug }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="filter-group">
            <span class="filter-label">Wilayah / Kecamatan</span>

            <div class="filter-options filter-select-options">
                <div class="filter-select-wrap">
                    <i class="bi bi-geo-alt"></i>

                    <select id="locationFilter">
                        <option value="all">Semua kecamatan</option>

                        @foreach ($kecamatans as $kecamatan)
                            <option value="{{ \Illuminate\Support\Str::slug($kecamatan) }}">
                                {{ $kecamatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="filter-group">
            <span class="filter-label">Urutkan produk</span>

            <div class="filter-options filter-select-options">
                <div class="filter-select-wrap">
                    <i class="bi bi-sort-down"></i>

                    <select id="sortFilter">
                        <option value="urgent">Paling mendesak</option>
                        <option value="newest">Terbaru</option>
                        <option value="grade">Grade terbaik</option>
                    </select>
                </div>
            </div>
        </div>

    </section>

    <section class="jelajah-products-section">

        <div class="products-heading">
            <div>
                <span class="products-eyebrow">PILIHAN UNTUKMU</span>
                <h2>Produk yang tersedia</h2>
            </div>

            <span class="products-count">
                <strong id="productCount">{{ $products->count() }}</strong>
                produk ditemukan
            </span>
        </div>

        <div class="jelajah-product-grid" id="productGrid">

            @forelse ($products as $product)

                @php
                    $categorySlug = \Illuminate\Support\Str::slug(
                        $product->category->nama_kategori ?? 'lainnya'
                    );

                    $merchantCity = $product->merchant->kota ?? '';
                    $merchantDistrict = $product->merchant->kecamatan ?? '';

                    $remainingHours = $product->batas_konsumsi
                        ? now()->diffInHours($product->batas_konsumsi, false)
                        : 999999;

                    $gradeRank = [
                        'A' => 1,
                        'B' => 2,
                        'C' => 3,
                        'D' => 4,
                        'E' => 5,
                    ][$product->grade] ?? 99;
                @endphp

                <article
                    class="jelajah-product-card"
                    data-name="{{ strtolower($product->nama_produk) }}"
                    data-merchant="{{ strtolower($product->merchant->nama_merchant ?? '') }}"
                    data-category="{{ $categorySlug }}"
                    data-grade="{{ strtoupper($product->grade ?? '') }}"
                    data-location="{{ \Illuminate\Support\Str::slug($merchantDistrict) }}"
                    data-urgency="{{ $remainingHours }}"
                    data-date="{{ $product->created_at?->timestamp ?? 0 }}"
                    data-grade-rank="{{ $gradeRank }}"
                >

                    <div class="product-image-wrapper">

                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="product-image-link"
                        >
                            <div class="product-image">

                                @if ($product->images->first())
                                    <img
                                        src="{{ route('catalog.products.photo', $product->images->first()->id) }}"
                                        alt="{{ $product->nama_produk }}"
                                    >
                                @else
                                    <div class="no-product-image">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif

                            </div>
                        </a>

                        <span class="product-grade grade-{{ strtolower($product->grade ?? 'c') }}">
                            Grade {{ $product->grade ?? '-' }}
                        </span>

                    </div>

                    <div class="product-card-content">

                        <span class="product-category">
                            {{ $product->category->nama_kategori ?? 'Lainnya' }}
                        </span>

                        <h3>
                            <a href="{{ route('products.show', $product->id) }}">
                                {{ $product->nama_produk }}
                            </a>
                        </h3>

                        <div class="product-merchant">
                            <i class="bi bi-shop"></i>
                            {{ $product->merchant->nama_merchant ?? 'Penjual' }}
                        </div>

                        <div class="product-location">
                            <i class="bi bi-geo-alt"></i>

                            @if ($merchantDistrict)
                                {{ $merchantDistrict }}{{ $merchantCity ? ', ' . $merchantCity : '' }}
                            @elseif ($merchantCity)
                                {{ $merchantCity }}
                            @else
                                Lokasi tidak tersedia
                            @endif
                        </div>

                        <p class="product-description">
                            {{ \Illuminate\Support\Str::limit($product->deskripsi, 65) }}
                        </p>

                        <div class="product-card-bottom">
                            <div class="product-price">
                                <strong>
                                    Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                                </strong>

                                <span>/ {{ $product->satuan }}</span>
                            </div>

                            <span class="product-stock">
                                Stok: {{ $product->stok }}
                            </span>
                        </div>

                        <div class="product-card-actions">

                            <form
                                action="{{ route('keranjang.store', $product->id) }}"
                                method="POST"
                                class="cart-form"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="jumlah"
                                    value="1"
                                >

                                <button
                                    type="submit"
                                    class="cart-icon-button"
                                    aria-label="Tambah ke keranjang"
                                    title="Tambah ke keranjang"
                                    {{ (float) $product->stok <= 0 ? 'disabled' : '' }}
                                >
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </form>

                            <a
                                href="{{ route('products.show', $product->id) }}"
                                class="buy-now-button"
                            >
                                Beli Sekarang
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>

                    </div>
                </article>

            @empty

                <div class="jelajah-no-products">
                    <i class="bi bi-basket"></i>
                    <h3>Belum ada produk tersedia</h3>
                    <p>Silakan kembali lagi nanti untuk melihat produk terbaru.</p>
                </div>

            @endforelse

        </div>

        <div class="jelajah-empty" id="emptyResult" style="display: none;">
            <i class="bi bi-search"></i>
            <h3>Produk tidak ditemukan</h3>
            <p>Coba ubah kata kunci atau filter pencarianmu.</p>

            <button type="button" id="emptyReset">
                Reset pencarian
            </button>
        </div>

    </section>

    <section class="jelajah-cta">
        <div>
            <span>BERSAMA KURANGI LIMBAH PANGAN</span>

            <h2>
                Setiap pangan punya kesempatan untuk diselamatkan.
            </h2>

            <p>
                Kenali lebih jauh dampak positif dari setiap pilihanmu.
            </p>
        </div>

        <a href="{{ route('dampak') }}">
            Pelajari Dampaknya
            <i class="bi bi-arrow-right"></i>
        </a>
    </section>

</main>

@endsection

@push('scripts')
    @vite('resources/js/jelajah.js')
@endpush
