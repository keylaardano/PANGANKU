
@extends('layouts.app')

@section('title', 'Beranda - PANGANKU')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')

<main class="home-page">

    <section class="welcome-section">
        <div class="welcome-content">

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
                What's Good <br>
                <span>Shouldn't Go to Waste</span>
            </h1>

            <p>
                Jelajahi makanan surplus yang masih layak dinikmati,
                dan jadilah bagian dari langkah mengurangi makanan yang terbuang.
            </p>

            <a href="{{ route('dampak') }}" class="primary-button">
                Lihat Kontribusimu
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="welcome-decoration">
            <div class="welcome-circle welcome-circle-one"></div>
            <div class="welcome-circle welcome-circle-two"></div>

            <img
                src="{{ asset('assets/images/hero-keranjang.webp') }}"
                alt="Keranjang pangan PANGANKU"
                class="welcome-hero-image"
            >

            <span class="welcome-floating floating-one">
                <i class="bi bi-recycle"></i>
            </span>

            <span class="welcome-floating floating-two">
                <i class="bi bi-heart-fill"></i>
            </span>
        </div>
    </section>

    <section class="campaign-section">

        <div
            id="campaignCarousel"
            class="carousel slide"
            data-bs-ride="carousel"
            data-bs-interval="5000"
            data-bs-pause="hover"
        >

            <div class="carousel-indicators">
                <button
                    type="button"
                    data-bs-target="#campaignCarousel"
                    data-bs-slide-to="0"
                    class="active"
                    aria-current="true"
                    aria-label="Banner pertama"
                ></button>

                <button
                    type="button"
                    data-bs-target="#campaignCarousel"
                    data-bs-slide-to="1"
                    aria-label="Banner kedua"
                ></button>

                <button
                    type="button"
                    data-bs-target="#campaignCarousel"
                    data-bs-slide-to="2"
                    aria-label="Banner ketiga"
                ></button>
            </div>

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <img
                        src="{{ asset('assets/images/banner-desktop-2.webp') }}"
                        class="d-block w-100 campaign-photo"
                        alt="Banner PANGANKU pertama"
                    >
                </div>

                <div class="carousel-item">
                    <img
                        src="{{ asset('assets/images/banner-desktop-1.webp') }}"
                        class="d-block w-100 campaign-photo"
                        alt="Banner PANGANKU kedua"
                    >
                </div>

                <div class="carousel-item">
                    <img
                        src="{{ asset('assets/images/banner-desktop-3.webp') }}"
                        class="d-block w-100 campaign-photo"
                        alt="Banner PANGANKU ketiga"
                    >
                </div>

            </div>

            <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#campaignCarousel"
                data-bs-slide="prev"
                aria-label="Banner sebelumnya"
            >
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>

            <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#campaignCarousel"
                data-bs-slide="next"
                aria-label="Banner selanjutnya"
            >
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Selanjutnya</span>
            </button>

        </div>
    </section>

    <section class="category-section">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">PILIH SESUAI KEBUTUHAN</span>

                <h2>
                    Jelajahi <span>Kategori</span>
                </h2>

                <p>
                    Temukan berbagai pilihan pangan favoritmu.
                </p>
            </div>

            <a href="{{ route('jelajah') }}" class="text-link">
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="category-grid">

            <button type="button" class="category-card" data-category="sayuran">
                <div class="category-card__media">
                    <img
                        src="{{ asset('assets/images/kategori-sayur.webp') }}"
                        alt="Aneka sayuran hijau segar"
                        loading="lazy"
                    >
                </div>

                <div class="category-card__body">
                    <h3>Sayuran</h3>
                    <p>Segar dan sehat untuk kebutuhan harian.</p>
                </div>
            </button>

            <button type="button" class="category-card" data-category="buah-buahan">
                <div class="category-card__media">
                    <img
                        src="{{ asset('assets/images/kategori-buah.webp') }}"
                        alt="Aneka buah segar"
                        loading="lazy"
                    >
                </div>

                <div class="category-card__body">
                    <h3>Buah-buahan</h3>
                    <p>Buah pilihan dengan harga terjangkau.</p>
                </div>
            </button>

            <button type="button" class="category-card" data-category="roti-dan-pastri">
                <div class="category-card__media">
                    <img
                        src="{{ asset('assets/images/kategori-roti.webp') }}"
                        alt="Aneka roti dan produk bakery"
                        loading="lazy"
                    >
                </div>

                <div class="category-card__body">
                    <h3>Roti dan Pastri</h3>
                    <p>Produk bakery yang masih layak dinikmati.</p>
                </div>
            </button>

            <button type="button" class="category-card" data-category="makanan-siap-makan">
                <div class="category-card__media">
                    <img
                        src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=700"
                        alt="Makanan siap santap"
                        loading="lazy"
                    >
                </div>

                <div class="category-card__body">
                    <h3>Makanan Siap Makan</h3>
                    <p>Hidangan siap dinikmati tanpa perlu diolah.</p>
                </div>
            </button>

            <button type="button" class="category-card" data-category="lainnya">
                <div class="category-card__media">
                    <img
                        src="{{ asset('assets/images/kategori-lainnya.webp') }}"
                        alt="Berbagai bahan pangan lainnya"
                        loading="lazy"
                    >
                </div>

                <div class="category-card__body">
                    <h3>Lainnya</h3>
                    <p>Temukan berbagai produk pangan lainnya.</p>
                </div>
            </button>

        </div>
    </section>

    <section class="product-section" id="produk">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">PILIHAN UNTUKMU</span>

                <h2>
                    Rekomendasi <span>Pangan</span>
                </h2>

                <p>
                    Produk pilihan yang sayang untuk dilewatkan.
                </p>
            </div>

            <a href="{{ route('jelajah') }}" class="text-link">
                Jelajahi Semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="product-grid" id="productGrid">

            @forelse ($products as $product)

                <article
                    class="product-card"
                    data-category="{{ $product->category?->slug ?? 'lainnya' }}"
                    data-product-id="{{ $product->id }}"
                >

                    <a
                        href="{{ route('products.show', $product->id) }}"
                        class="product-detail-link"
                        aria-label="Lihat detail {{ $product->nama_produk }}"
                    >

                        <div class="product-card__image">

                            @if ($product->images->isNotEmpty())

                                <img
                                    src="{{ route('catalog.products.photo', $product->images->first()->id) }}"
                                    alt="{{ $product->nama_produk }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="product-image-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span>Foto belum tersedia</span>
                                </div>

                            @endif

                            @if ($product->grade)
                                <span class="product-grade grade-{{ strtolower($product->grade) }}">
                                    Grade {{ $product->grade }}
                                </span>
                            @endif

                        </div>

                        <div class="product-card__body">

                            <span class="product-category">
                                {{ $product->category?->nama_kategori ?? 'Lainnya' }}
                            </span>

                            <h3 class="product-name">
                                {{ $product->nama_produk }}
                            </h3>

                            <p class="product-merchant">
                                <i class="bi bi-shop"></i>
                                {{ $product->merchant?->nama_merchant ?? 'Merchant PANGANKU' }}
                            </p>

                            <div class="product-price">
                                <strong>
                                    Rp{{ number_format((float) $product->harga_jual, 0, ',', '.') }}
                                </strong>

                                @if ((float) $product->harga_normal > (float) $product->harga_jual)
                                    <del>
                                        Rp{{ number_format((float) $product->harga_normal, 0, ',', '.') }}
                                    </del>
                                @endif
                            </div>

                            <div class="product-stock">
                                <i class="bi bi-box-seam"></i>
                                Stok:
                                {{ rtrim(rtrim(number_format((float) $product->stok, 2, ',', '.'), '0'), ',') }}
                                {{ $product->satuan }}
                            </div>

                            @if ($product->deskripsi)
                                <p class="product-description">
                                    {{ \Illuminate\Support\Str::limit($product->deskripsi, 75) }}
                                </p>
                            @endif

                        </div>
                    </a>

                    <div class="product-card__actions">

                        <form
                            action="{{ route('keranjang.store', $product->id) }}"
                            method="POST"
                            class="add-cart-form"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="jumlah"
                                value="1"
                            >

                            <button
                                type="submit"
                                class="btn-add-cart"
                                aria-label="Tambahkan {{ $product->nama_produk }} ke keranjang"
                                title="Tambahkan ke keranjang"
                                {{ (float) $product->stok <= 0 ? 'disabled' : '' }}
                            >
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>

                        <form
                            action="{{ route('keranjang.store', $product->id) }}"
                            method="POST"
                            class="buy-now-form"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="jumlah"
                                value="1"
                            >

                            <input
                                type="hidden"
                                name="redirect_to"
                                value="keranjang"
                            >

                            <button
                                type="submit"
                                class="btn-buy-now"
                                {{ (float) $product->stok <= 0 ? 'disabled' : '' }}
                            >
                                Beli Sekarang
                            </button>
                        </form>

                    </div>

                </article>

            @empty

                <div class="product-empty">
                    <i class="bi bi-basket"></i>

                    <h3>Belum Ada Produk</h3>

                    <p>
                        Produk pangan yang tersedia akan ditampilkan di sini.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="empty-result" id="emptyResult" hidden>

            <i class="bi bi-search"></i>

            <h3>Produk tidak ditemukan</h3>

            <p>
                Coba gunakan kata kunci atau kategori yang berbeda.
            </p>

            <button
                type="button"
                id="resetSearch"
                class="primary-button"
            >
                Tampilkan Semua Produk
            </button>

        </div>

        <div class="product-more">
            <a href="{{ route('jelajah') }}" class="outline-button">
                Lihat Lebih Banyak
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </section>

</main>

@endsection

@push('scripts')
    @vite('resources/js/home.js')
@endpush
