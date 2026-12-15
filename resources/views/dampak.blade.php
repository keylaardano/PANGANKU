
@extends('layouts.app')

@section('title', 'PANGANKU | Kontribusi')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/dampak.css') }}?v=15">
<link rel="stylesheet" href="{{ asset('css/rating-pesanan.css') }}?v=2">

<main class="dampak-content">

    <section class="dampak-section">

        <header class="dampak-hero">

            <div class="hero-kiri">
                <h1>
                    Small Orders,<br>
                    <span>Big Impact.</span>
                </h1>

                <p class="hero-subjudul">
                    Setiap pesanan membantu menyelamatkan pangan
                    agar tidak terbuang.
                    Lihat dampak positif yang telah Anda berikan!
                </p>

                <a href="{{ Route::has('jelajah') ? route('jelajah') : url('/jelajah') }}"
                   class="hero-cta">
                    Belanja lagi
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="stat-grid">

                <div class="stat-card">
                    <span class="stat-icon">
                        <i class="bi bi-basket2-fill"></i>
                    </span>

                    <div class="stat-teks">
                        <span class="stat-value">
                            {{ number_format($totalPcs, 0, ',', '.') }}
                            <span class="stat-unit">pcs</span>
                        </span>

                        <span class="stat-label">
                            Produk pangan terselamatkan
                        </span>

                        <span class="stat-hint">
                            dari {{ $aktif->count() }} pesanan berkontribusi
                        </span>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-icon">
                        <i class="bi bi-cash-coin"></i>
                    </span>

                    <div class="stat-teks">
                        <span class="stat-value">
                            Rp {{ number_format($totalNilai, 0, ',', '.') }}
                        </span>

                        <span class="stat-label">
                            Estimasi nilai pangan terselamatkan
                        </span>

                        <span class="stat-hint">
                            Produk yang sudah selesai diambil
                        </span>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </span>

                    <div class="stat-teks">
                        <span class="stat-value">
                            {{ $totalSelesai }}
                        </span>

                        <span class="stat-label">
                            Pesanan selesai
                        </span>

                        <span class="stat-hint">
                            dari {{ $pesanan->count() }} total pesanan
                        </span>
                    </div>
                </div>

            </div>

        </header>

        <section class="level-card">

            <div class="level-icon">
                <img
                    src="{{ asset('assets/images/icon-sahabat-pangan.webp') }}"
                    alt="Sahabat Pangan"
                    class="level-icon-image"
                >
            </div>

            <div class="level-info">

                <span class="level-caption">
                    <i class="bi bi-award-fill"></i>
                    Level kontribusi Anda
                </span>

                <h3>{{ $levelNow['nama'] }}</h3>

                <div class="level-progress">
                    <div
                        class="level-progress-fill"
                        style="width: {{ $progress }}%">
                    </div>
                </div>

                <p>
                    @if ($levelNext)
                        {{ number_format($totalPcs, 0, ',', '.') }}
                        dari {{ $levelNext['batas'] }} pcs menuju
                        {{ $levelNext['nama'] }}
                    @else
                        Selamat! Kamu sudah mencapai level tertinggi.
                    @endif
                </p>

                <p class="level-invitation">
                    Terus dukung gerakan menyelamatkan pangan dan kurangi
                    food waste bersama PANGANKU!
                </p>

            </div>

            <strong class="level-percent">
                {{ $progress }}%
            </strong>

        </section>

        <section id="riwayat">

            <div class="riwayat-header">

                <div>
                    <h2 class="section-title">
                        <span class="judul-riwayat">Riwayat</span>
                        <span class="judul-pesanan">Pesanan</span>
                    </h2>

                    <p class="section-sub">
                        Ketuk pesanan untuk melihat detail dan memberi ulasan.
                    </p>
                </div>

                @if ($pesanan->count() > 4)
                    <button
                        type="button"
                        class="view-all"
                        id="toggleRiwayat"
                        aria-expanded="false">

                        <span id="toggleLabel">Lihat semua</span>
                        <i class="bi bi-chevron-down"></i>

                    </button>
                @endif

            </div>

            <div class="riwayat-list" id="riwayatList">

                @forelse ($pesanan as $p)

                    @php
                        $namaPertama = $p['items'][0]['nama'] ?? '-';
                        $sisa = count($p['items']) - 1;
                    @endphp

                    <button
                        type="button"
                        class="order-card {{ $loop->index >= 4 ? 'is-extra' : '' }}"
                        data-detail="{{ $p['id'] }}">

                        <div class="order-left">

                            <span class="kode">
                                {{ $p['kode'] }}
                            </span>

                            <div class="order-produk">

                                <span class="produk-nama">
                                    {{ $namaPertama }}
                                </span>

                                @if ($sisa > 0)
                                    <span class="produk-lain">
                                        +{{ $sisa }} lainnya
                                    </span>
                                @endif

                            </div>

                            <div class="order-meta">
                                {{ \Carbon\Carbon::parse($p['tanggal'])->translatedFormat('j M Y') }}
                                • {{ number_format($p['pcs'], 0, ',', '.') }} pcs
                            </div>

                        </div>

                        <div class="order-right">

                            <div class="order-summary">

                                <span class="order-total">
                                    Rp {{ number_format($p['total'], 0, ',', '.') }}
                                </span>

                                <span class="badge badge-{{ $p['status'] }}">
                                    {{ $p['status_label'] }}
                                </span>

                            </div>

                            <i class="bi bi-chevron-right order-chevron"></i>

                        </div>

                    </button>

                @empty

                    <div class="kosong">
                        <i class="bi bi-basket"></i>

                        <h3>Riwayat pemesananmu masih kosong</h3>

                        <p>
                            Pesanan yang kamu buat akan muncul di sini.
                            Yuk, mulai selamatkan pangan pertamamu!
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    </section>

    {{-- HALAMAN DETAIL PESANAN --}}
    @include('rating-pesanan')

</main>

@endsection

@push('scripts')
<script src="{{ asset('js/dampak.js') }}?v=2"></script>
@endpush
