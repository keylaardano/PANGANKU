@php
    $pendapatan7 = $pendapatan7 ?? 0;
    $perluDiproses = $perluDiproses ?? 0;
    $stokTipis = $stokTipis ?? 0;
    $ulasanBaru = $ulasanBaru ?? 0;
    $pesananMasuk = $pesananMasuk ?? 0;
    $produkAktif = $produkAktif ?? 0;
    $jumlahUlasan = $jumlahUlasan ?? 0;
    $berat = $berat ?? 0;
    $co2 = $co2 ?? 0;
    $selesai = $selesai ?? 0;
    $siapDiselamatkan = $siapDiselamatkan ?? 0;
    $periode = (int) request()->query('periode', 7);
    $periode = in_array($periode, [7, 30, 90], true) ? $periode : 7;
    $perubahan = $revenueCharts['periods'][$periode]['change'];
    $rating = $rating ?? null;
    $ratingProduk = $ratingProduk ?? null;
    $ratingKecepatan = $ratingKecepatan ?? null;
    $ratingPelayanan = $ratingPelayanan ?? null;
    $skor = $skor ?? null;
    $toko = $toko ?? (object) array_fill_keys(['nama', 'pemilik', 'alamat', 'kategori', 'email', 'telepon', 'jam_buka', 'kota', 'deskripsi', 'aktif'], null);
    $grafik = $grafik ?? ['ticks' => [], 'titik' => [], 'ada' => false, 'area' => '', 'garis' => ''];
    $terlaris = $terlaris ?? collect();

    $rp = fn ($n) => 'Rp'.number_format((float) $n, 0, ',', '.');
    $bintang = fn ($nilai) => (int) round((float) $nilai);
    $tugas = $perluDiproses + $stokTipis + $ulasanBaru;
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/beranda.css') }}">
    <link rel="stylesheet" href="{{ asset('css/merchant/revenue.css') }}">
    </head>

    <body class="seller-app merchant-unified overview-aligned merchant-type">

    @include('partials.navbar-merchant')

        <div class="seller-content">
        @if (session('status'))
            <div hidden data-merchant-flash="success">
                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                {{ session('status') }}
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div hidden data-merchant-flash="error">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                {{ $errors->first() }}
            </div>
        @endif

            <main class="app-view container-fluid" id="appView" tabindex="-1">
                <section class="page-head merchant-hero merchant-hero-home">
                    <div>
                    <span class="page-eyebrow">
                        <i class="bi bi-shop-window">
                        </i>
                        Dashboard Penjual
                    </span>
                        <h1>
                        Selamat datang, {{ $toko->pemilik ?: $toko->nama ?: 'Penjual' }}
                        </h1>
                        <p>
                        Ringkasan toko
                        <strong>
                            {{ $toko->nama ?: 'Anda' }}
                        </strong>
                        </p>
                    </div>
                    <div class="page-head-actions">
                    <a class="btn btn-ghost" href="{{ route('merchant.pesanan') }}">
                        <i class="bi bi-bag">
                        </i>
                        Pesanan
                    </a>
                    <a class="btn btn-primary" href="{{ route('merchant.scan') }}">
                        <i class="bi bi-camera">
                        </i>
                        Scan Produk
                    </a>
                    </div>
                </section>
                <section class="kpi-grid compact-stats">
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading">
                            <span class="kpi-label">
                            Pendapatan 7 hari
                        </span>
                            <span class="kpi-icon tone-green">
                        <i class="bi bi-wallet2">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $rp($revenueCharts['periods'][7]['total']) }}
                        </strong>
                        <span class="kpi-note">
                            {{ $perubahan === null ? 'Belum ada data pembanding' : ($perubahan >= 0 ? '+' : '').number_format($perubahan, 1, ',', '.').'% dari 7 hari sebelumnya' }}
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading">
                            <span class="kpi-label">
                            Pesanan masuk
                        </span>
                            <span class="kpi-icon tone-teal">
                        <i class="bi bi-bag-check">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $pesananMasuk }}
                        </strong>
                        <span class="kpi-note">
                            {{ $perluDiproses }} pesanan perlu diproses
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading">
                            <span class="kpi-label">
                            Produk aktif
                        </span>
                            <span class="kpi-icon tone-amber">
                        <i class="bi bi-box-seam">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $produkAktif }}
                        </strong>
                        <span class="kpi-note">
                            {{ $stokTipis }} produk stok menipis
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading">
                            <span class="kpi-label">
                            Rating toko
                        </span>
                            <span class="kpi-icon tone-coral">
                        <i class="bi bi-star">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $rating ?? '—' }}
                        </strong>
                        <span class="kpi-note">
                            {{ $jumlahUlasan > 0 ? $jumlahUlasan.' ulasan dari pembeli' : 'Belum ada ulasan' }}
                        </span>
                        </div>
                    </article>
                </section>
                <section class="card chart-card">
                    <div class="card-head">
                        <div>
                            <h2 class="card-title">
                            Ringkasan Penjualan
                            </h2>
                            <p class="card-sub">
                            Performa pendapatan tokomu
                            </p>
                        </div>
                        <div aria-label="Pilih periode grafik" class="segmented" role="group">
                            @foreach ([7, 30, 90] as $hari)
                                <button type="button" data-revenue-period="{{ $hari }}" aria-pressed="{{ $periode === $hari ? 'true' : 'false' }}" class="{{ $periode === $hari ? 'is-active' : '' }}">{{ $hari }} hari</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="chart-summary">
                        <div class="chart-total">
                        <span class="chart-value">
                            {{ $rp($revenueCharts['periods'][$periode]['total']) }}
                        </span>
                        <span class="chart-meta">
                            <span class="trend {{ $perubahan === null ? 'is-neutral' : ($perubahan >= 0 ? 'is-up' : 'is-down') }}">
                                <i class="bi {{ $perubahan === null ? 'bi-dash-lg' : ($perubahan >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right') }}">
                                </i>
                                {{ $perubahan === null ? 'Belum ada data' : number_format(abs($perubahan), 1, ',', '.').'%' }}
                            </span>
                            <span class="trend-note">
                                dibanding periode lalu
                            </span>
                        </span>
                        </div>
                        <div class="chart-legend">
                        <span class="legend-line">
                        </span>
                        Pendapatan
                        </div>
                    </div>
                    <div class="revenue-chart" id="salesChart" data-revenue="{{ json_encode($revenueCharts, JSON_THROW_ON_ERROR) }}">
                        <div class="revenue-canvas">
                            @include('merchant.partials.revenue-chart', ['series' => $revenueCharts['periods'][$periode], 'sales' => true])
                        </div>
                        <p class="revenue-empty" @if($revenueCharts['periods'][$periode]['total'] != 0) hidden @endif>Belum ada pendapatan pada periode ini.</p>
                        <div class="revenue-tooltip" hidden></div>
                    </div>
                </section>
                <section class="card action-card">
                    <div class="card-head">
                        <div>
                            <h2 class="card-title">
                            Perlu Tindakan
                            </h2>
                            <p class="card-sub">
                            Selesaikan tugas berikut
                            </p>
                        </div>
                    <span class="tag-soft">
                        {{ $tugas > 0 ? $tugas.' tugas menunggu' : 'Semua beres' }}
                    </span>
                    </div>
                    <div class="action-grid">
                    <a class="action-item {{ $perluDiproses === 0 ? 'is-zero' : '' }}" href="{{ route('merchant.pesanan') }}">
                        <span class="action-info">
                            <strong>
                                Pesanan perlu diproses
                            </strong>
                            <small>
                                Siap diambil hari ini
                            </small>
                        </span>
                        <span class="action-count">
                            {{ $perluDiproses }}
                        </span>
                    </a>
                    <a class="action-item {{ $stokTipis === 0 ? 'is-zero' : '' }}" href="{{ route('merchant.produk') }}">
                        <span class="action-info">
                            <strong>
                                Stok hampir habis
                            </strong>
                            <small>
                                Segera perbarui stok produk
                            </small>
                        </span>
                        <span class="action-count">
                            {{ $stokTipis }}
                        </span>
                    </a>
                    <a class="action-item {{ $ulasanBaru === 0 ? 'is-zero' : '' }}" href="{{ route('merchant.profil') }}">
                        <span class="action-info">
                            <strong>
                                Ulasan baru
                            </strong>
                            <small>
                                Balas ulasan pelanggan
                            </small>
                        </span>
                        <span class="action-count">
                            {{ $ulasanBaru }}
                        </span>
                    </a>
                    </div>
                </section>
                <div class="beranda-grid">
                    <section class="card">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">
                                Produk Terlaris
                                </h2>
                                <p class="card-sub">
                                Berdasarkan jumlah penjualan
                                </p>
                            </div>
                        <span class="tag-soft">
                            {{ $terlaris->count() > 0 ? $terlaris->count().' teratas' : '3 teratas' }}
                        </span>
                        </div>
                    @if ($terlaris->isNotEmpty())
                        <div class="rank-list">
                            @foreach ($terlaris as $i => $item)
                            <div class="rank-row">
                                    <span class="rank-no">
                                        {{ $i + 1 }}
                                    </span>
                                <div class="rank-body">
                                    <div class="rank-line">
                                            <strong>
                                                {{ $item->nama }}
                                            </strong>
                                            <span>
                                                {{ $item->terjual }} terjual
                                            </span>
                                    </div>
                                    <div class="rank-track">
                                            <span style="width: {{ max(6, (int) round(($item->terjual / max($terlaris->max('terjual'), 1)) * 100)) }}%">
                                            </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state pk-empty-state">
                            <span class="empty-icon pk-empty-icon">
                                <i class="bi bi-trophy">
                                </i>
                            </span>
                            <h3>
                                Belum ada penjualan
                            </h3>
                            <p>
                                Peringkat produk terlaris muncul otomatis setelah pesanan pertama masuk dari pembeli.
                            </p>
                            <div class="empty-actions pk-empty-actions">
                                <a class="pk-empty-action" href="{{ route('merchant.produk') }}">
                                    <i class="bi bi-box-seam">
                                    </i>
                                    Lihat Produk
                                </a>
                            </div>
                        </div>
                    @endif
                    </section>
                    <section class="card">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">
                                Performa Toko
                                </h2>
                                <p class="card-sub">
                                30 hari terakhir
                                </p>
                            </div>
                        <span class="tag-soft">
                            {{ $jumlahUlasan > 0 ? $jumlahUlasan.' ulasan' : 'Belum ada data' }}
                        </span>
                        </div>
                        <div class="rating-head">
                        <span class="rating-number">
                            {{ $rating ?? '—' }}
                        </span>
                            <div class="rating-meta">
                            <span class="stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $rating !== null && $i <= $bintang($rating) ? 'bi-star-fill' : 'bi-star' }}">
                                    </i>
                                @endfor
                            </span>
                            <span class="rating-count">
                                {{ $jumlahUlasan > 0 ? $jumlahUlasan.' ulasan pembeli' : 'Belum ada ulasan' }}
                            </span>
                            </div>
                        </div>
                        <div class="rating-bars">
                        @foreach ([['Kualitas produk', $ratingProduk], ['Kecepatan pelayanan', $ratingKecepatan], ['Pelayanan penjual', $ratingPelayanan]] as [$label, $nilai])
                            <div class="rating-row">
                                <span>
                                    {{ $label }}
                                </span>
                                <div class="rating-track">
                                    <span style="width:{{ $nilai !== null ? max(0, min(100, (int) round($nilai / 5 * 100))) : 0 }}%">
                                    </span>
                                </div>
                                <b>
                                    {{ $nilai ?? '—' }}
                                </b>
                            </div>
                        @endforeach
                        </div>
                        <div class="store-score">
                            <div class="store-score-head">
                            <span>
                                Skor toko
                            </span>
                            <strong>
                                {{ $skor ?? '—' }}
                            </strong>
                            </div>
                            <p>
                            {{ $skor !== null ? 'Skor dari rata-rata ulasan pembeli, skala 1 sampai 100.' : 'Skor toko muncul otomatis setelah pembeli memberi ulasan.' }}
                            </p>
                        </div>
                    </section>
                    <section class="card waste-card">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">
                                Kontribusi Food Waste
                                </h2>
                                <p class="card-sub">
                                Pangan surplus yang terselamatkan
                                </p>
                            </div>
                        </div>
                        <div class="waste-figure">
                        <span class="waste-value">
                            {{ number_format($berat, 1, ',', '.') }}
                            <small>
                                kg
                            </small>
                        </span>
                            <p>
                            {{ $berat > 0 ? 'Total berat pangan yang terselamatkan dari pesanan selesai di tokomu.' : 'Belum ada pangan terselamatkan. Angka terisi otomatis setelah pesanan pertama selesai.' }}
                            </p>
                        </div>
                        <div class="waste-stats">
                            <div>
                            <span>
                                Setara CO₂e dihindari
                            </span>
                            <b>
                                {{ number_format($co2, 1, ',', '.') }} kg
                            </b>
                            </div>
                            <div>
                            <span>
                                Pesanan diselamatkan
                            </span>
                            <b>
                                {{ $selesai }}
                            </b>
                            </div>
                            <div>
                            <span>
                                Produk siap diselamatkan
                            </span>
                            <b>
                                {{ $siapDiselamatkan }}
                            </b>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

{{-- Load the chart independently of the Vite bundle; the script guards against duplicate initialization. --}}
    
    @vite('resources/js/merchant/merchant.js')
    </body>
</html>
