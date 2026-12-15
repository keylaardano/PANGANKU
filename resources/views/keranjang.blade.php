
@extends('layouts.app')

@section('title', 'Keranjang - PANGANKU')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/keranjang.css') }}">
@endpush

@section('content')

<main class="keranjang-page">
    <div class="keranjang-container">

        <div class="keranjang-header">
            <div>
                <span class="keranjang-subtitle">PANGANKU</span>
                <h1>Keranjang Belanja</h1>
                <p>Periksa kembali produk pilihanmu sebelum checkout.</p>
            </div>

            <a href="{{ route('jelajah') }}" class="lanjut-belanja">
                ← Lanjut Belanja
            </a>
        </div>

        @if(session('success'))
            <div class="keranjang-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="keranjang-alert error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="keranjang-alert error">
                {{ $errors->first() }}
            </div>
        @endif

        @if(isset($cartItems) && $cartItems->count() > 0)

            <div class="keranjang-content">

                <section class="keranjang-list">

                    <div class="keranjang-list-header">
                        <label class="pilih-semua">
                            <input
                                type="checkbox"
                                id="pilihSemua"
                                checked
                            >
                            <span>Pilih Semua</span>
                        </label>

                        <span>{{ $cartItems->count() }} Produk</span>
                    </div>

                    @foreach($cartItems as $item)

                        @php
                            $produk = $item->product;
                        @endphp

                        @if($produk)

                            @php
                                $harga = (float) $produk->harga_jual;
                                $jumlah = (float) $item->jumlah;
                                $stok = (float) $produk->stok;
                                $foto = $produk->images->first();

                                $formatJumlah = rtrim(
                                    rtrim(number_format($jumlah, 2, '.', ''), '0'),
                                    '.'
                                );

                                $formatStok = rtrim(
                                    rtrim(number_format($stok, 2, '.', ''), '0'),
                                    '.'
                                );

                                $produkTersedia = $produk->status === 'aktif' && $stok > 0;
                            @endphp

                            <article
                                class="keranjang-item"
                                data-harga="{{ $harga }}"
                                data-stok="{{ $stok }}"
                                data-id="{{ $item->id }}"
                            >

                                <div class="item-checkbox">
                                    <input
                                        type="checkbox"
                                        class="pilih-produk"
                                        checked
                                        {{ !$produkTersedia ? 'disabled' : '' }}
                                    >
                                </div>

                                <div class="item-foto">
                                    @if($foto)
                                        <img
                                            src="{{ route('catalog.products.photo', $foto->id) }}"
                                            alt="{{ $produk->nama_produk }}"
                                        >
                                    @else
                                        <div class="foto-placeholder">
                                            <span>🍽️</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="item-detail">

                                    <h3>{{ $produk->nama_produk }}</h3>

                                    <p>
                                        {{ $produk->deskripsi ?? 'Produk pilihan PANGANKU' }}
                                    </p>

                                    <strong class="item-harga">
                                        Rp {{ number_format($harga, 0, ',', '.') }}
                                    </strong>

                                    <small>
                                        Stok tersedia:
                                        {{ $formatStok }}
                                        {{ $produk->satuan }}
                                    </small>

                                    @if(!$produkTersedia)
                                        <small class="produk-tidak-tersedia">
                                            Produk sedang tidak tersedia.
                                        </small>
                                    @endif

                                    <form
                                        action="{{ route('keranjang.destroy', $item->id) }}"
                                        method="POST"
                                        class="hapus-produk-form"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="hapus-produk"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                                <div class="item-quantity">
                                    <span>Jumlah</span>

                                    <form
                                        action="{{ route('keranjang.update', $item->id) }}"
                                        method="POST"
                                        class="quantity-update-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <div class="quantity-control">

                                            <button
                                                type="button"
                                                class="kurang"
                                                aria-label="Kurangi jumlah"
                                                {{ !$produkTersedia || $jumlah <= 0.01 ? 'disabled' : '' }}
                                            >
                                                −
                                            </button>

                                            <input
                                                type="number"
                                                name="jumlah"
                                                class="jumlah-produk"
                                                value="{{ $formatJumlah }}"
                                                min="0.01"
                                                max="{{ $stok }}"
                                                step="0.01"
                                                required
                                                {{ !$produkTersedia ? 'disabled' : '' }}
                                            >

                                            <button
                                                type="button"
                                                class="tambah"
                                                aria-label="Tambah jumlah"
                                                {{ !$produkTersedia || $jumlah >= $stok ? 'disabled' : '' }}
                                            >
                                                +
                                            </button>

                                        </div>
                                    </form>

                                    <small>{{ $produk->satuan }}</small>
                                </div>

                                <div class="item-subtotal">
                                    <span>Subtotal</span>

                                    <strong class="subtotal">
                                        Rp {{ number_format($harga * $jumlah, 0, ',', '.') }}
                                    </strong>
                                </div>

                            </article>

                        @endif

                    @endforeach

                </section>

                <aside class="ringkasan-keranjang">

                    <h2>Ringkasan Belanja</h2>

                    <div class="ringkasan-detail">
                        <span>Total Produk</span>
                        <strong id="totalProduk">0</strong>
                    </div>

                    <div class="ringkasan-detail">
                        <span>Total Harga</span>
                        <strong id="totalHarga">Rp 0</strong>
                    </div>

                    <div class="ringkasan-divider"></div>

                    <div class="ringkasan-total">
                        <span>Total Pembayaran</span>
                        <strong id="totalPembayaran">Rp 0</strong>
                    </div>

                    <button
                        type="button"
                        class="checkout-button"
                        id="checkoutButton"
                        disabled
                    >
                        Lanjut ke Checkout →
                    </button>

                    <p class="ringkasan-note">
                        Pastikan produk dan jumlah pesanan sudah sesuai.
                    </p>

                </aside>

            </div>

        @else

            <section class="keranjang-kosong">

                <div class="kosong-icon">
                    🛒
                </div>

                <h2>Keranjangmu Masih Kosong</h2>

                <p>
                    Sepertinya kamu belum menambahkan produk apa pun.
                    Yuk, temukan makanan favoritmu di PANGANKU!
                </p>

                <a href="{{ route('jelajah') }}" class="mulai-belanja">
                    Mulai Belanja
                </a>

            </section>

        @endif

    </div>
</main>

@endsection

@push('scripts')
    @vite('resources/js/keranjang.js')
@endpush
