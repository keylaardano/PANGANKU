@php
    $status = $status ?? request('status', 'semua');
    $cari = $cari ?? request('cari', '');
    $hitung = $hitung ?? [];
    $pesanan = $pesanan ?? collect();

    $rp = fn ($n) => 'Rp'.number_format((float) $n, 0, ',', '.');
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/pesanan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/merchant/order-detail.css') }}">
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
                <section class="page-head merchant-hero">
                    <div>
                    <span class="page-eyebrow">
                        <i class="bi bi-bag">
                        </i>
                        Manajemen pesanan
                    </span>
                        <h1>
                        Pesanan
                        </h1>
                        <p>
                        Kelola pesanan masuk dan siapkan untuk diambil pembeli langsung di toko.
                        </p>
                    </div>
                    <div class="page-head-actions">
                    <a class="btn btn-ghost" aria-label="Segarkan pesanan" href="{{ route('merchant.pesanan') }}">
                        <i class="bi bi-arrow-clockwise">
                        </i>
                        Segarkan
                    </a>
                    </div>
                </section>
                <section class="card">
                    <form id="filterPesanan" method="get" action="{{ route('merchant.pesanan') }}">
                    </form>
                    <div class="filter-tabs pk-filter-tabs" role="tablist">
                    @foreach (['semua' => 'Semua'] + ['pending' => 'Menunggu', 'diproses' => 'Diproses', 'siap_diambil' => 'Siap Diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $kunci => $label)
                        <button type="submit" form="filterPesanan" name="status" value="{{ $kunci }}" role="tab" aria-selected="{{ $status === $kunci ? 'true' : 'false' }}" class="{{ $status === $kunci ? 'is-active' : '' }}">
                            {{ $label }}
                            <span class="tab-count">
                                {{ $hitung[$kunci] ?? 0 }}
                            </span>
                        </button>
                    @endforeach
                    </div>
                    <div class="toolbar">
                    <label class="search-field">
                        <i class="bi bi-search">
                        </i>
                        <input id="orderSearch" form="filterPesanan" name="cari" placeholder="Cari kode pesanan atau pembeli" type="search" value="{{ $cari }}"/>
                    </label>
                    <span class="toolbar-note">
                        {{ $pesanan->count() }} pesanan ditampilkan
                    </span>
                    </div>
                    <div id="orderListBody">
                    @forelse ($pesanan as $p)
                        <article class="pk-order">
                            <header class="pk-order-head">
                                <div><strong>{{ $p->kode }}</strong><small>{{ $p->created_at?->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}</small></div>
                                <span class="order-status status-{{ $p->status }}">{{ $p->label_status }}</span>
                            </header>
                            <div class="pk-order-content">
                                <div class="pk-order-buyer"><i class="bi bi-person-circle"></i><div><strong>{{ $p->pembeli }}</strong><small>{{ $p->telepon ?: 'Nomor belum diisi' }}</small></div><span class="pk-pickup"><i class="bi bi-shop"></i> Ambil di toko</span></div>
                                @foreach ($p->item as $it)
                                    @include('merchant.partials.order-item', ['it' => $it])
                                @endforeach
                                <div class="pk-order-payment"><span><i class="bi bi-wallet2"></i> Pembayaran</span><strong>{{ $p->paid ? 'Lunas' : 'Belum dibayar' }}</strong></div>
                            </div>
                            <footer class="pk-order-foot"><div><small>Total Pesanan</small><strong>{{ $rp($p->total) }}</strong></div><button type="button" class="btn btn-ghost" data-order-open="order-{{ $p->id }}" aria-expanded="false" aria-controls="order-{{ $p->id }}"><span>Detail Pesanan</span> <i class="bi bi-chevron-down"></i></button></footer>
                            <section class="pk-order-detail" id="order-{{ $p->id }}" hidden aria-label="Detail Pesanan {{ $p->kode }}">
                                <div class="pk-order-content">
                                    <div class="pk-order-steps">@foreach (['Dibayar' => $p->paid, 'Diproses' => $p->paid && in_array($p->status, ['diproses','siap_diambil','selesai'], true), 'Siap diambil' => in_array($p->status, ['siap_diambil','selesai']), 'Selesai' => $p->status === 'selesai'] as $step => $done)<span class="{{ $done ? 'done' : '' }}"><i class="bi {{ $done ? 'bi-check-circle-fill' : 'bi-circle' }}"></i>{{ $step }}</span>@endforeach</div>
                                    <div class="pk-detail-info">
                                        <div><h6>Jadwal pengambilan</h6><span>{{ $p->tanggal_pickup?->format('d/m/Y') ?: 'Tanggal belum tercatat' }} {{ $p->jam_pickup }}</span></div>
                                        <div><h6>Metode pembayaran</h6><span>{{ $p->metode_bayar ?: 'Metode belum tercatat' }}</span></div>
                                    </div>
                                    @foreach ($p->item as $it)
                                        @if ($p->paid && in_array($it->status, ['menunggu','siap_diambil'], true))
                                            <form class="pk-order-action" method="post" action="{{ route('merchant.pesanan.update', $it->id) }}">@csrf<span>{{ $it->nama_produk }}</span><input type="hidden" name="status_pengambilan" value="{{ $it->status === 'menunggu' ? 'siap_diambil' : 'selesai' }}"><button class="btn btn-primary btn-sm" type="submit">{{ $it->status === 'menunggu' ? 'Siap Diambil' : 'Selesaikan Pesanan' }}</button></form>
                                        @endif
                                    @endforeach
                                </div>
                            </section>
                        </article>
                    @empty
                        <div class="empty-state pk-empty-state">
                            <span class="empty-icon pk-empty-icon">
                                <i class="bi bi-inbox">
                                </i>
                            </span>
                            <h3>
                                {{ $cari !== '' || $status !== 'semua' ? 'Pesanan Tidak Ditemukan' : 'Belum Ada Pesanan' }}
                            </h3>
                            <p>
                                {{ $cari !== '' || $status !== 'semua' ? 'Ubah kata kunci atau pilih tab lain untuk melihat pesanan lain.' : 'Pesanan dari pembeli PANGANKU akan muncul di sini secara otomatis.' }}
                            </p>
                            <div class="empty-actions pk-empty-actions">
   @if($cari !== '' || $status !== 'semua')
   <a class="pk-empty-action" href="{{ route('merchant.pesanan') }}"><i class="bi bi-arrow-counterclockwise"></i> Atur Ulang Filter</a>
   @else
   <a class="pk-empty-action" href="{{ route('merchant.produk') }}"><i class="bi bi-box-seam"></i> Cek Produk</a>
   @endif
                            </div>
                        </div>
                    @endforelse
                    </div>
                </section>
            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/merchant.js')
@vite('resources/js/merchant/order-detail.js')
    </body>
</html>
