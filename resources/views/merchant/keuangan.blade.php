@php
    $saldo = $saldo ?? 0;
    $pendapatan30 = $pendapatan30 ?? 0;
    $selesai = $selesai ?? 0;
    $totalPesanan = $totalPesanan ?? 0;
    $rata = $rata ?? 0;
    $totalBulanIni = $totalBulanIni ?? 0;
    $grafik = $grafik ?? ['ticks' => [], 'titik' => [], 'ada' => false, 'area' => '', 'garis' => ''];
    $jenis = $jenis ?? request('jenis', 'semua');
    $ledger = $ledger ?? collect();

    $rp = fn ($n) => 'Rp'.number_format((float) $n, 0, ',', '.');
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keuangan Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/keuangan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/merchant/revenue.css') }}">
    <link rel="stylesheet" href="{{ asset('css/merchant/withdrawal.css') }}">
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
                        <i class="bi bi-wallet2">
                        </i>
                        Keuangan toko
                    </span>
                        <h1>
                        Keuangan
                        </h1>
                        <p>
                        Pantau pendapatan, saldo, dan riwayat pencairan dana tokomu.
                        </p>
                    </div>
                    <div class="page-head-actions">
                    <button class="btn btn-primary" type="button" id="demoWithdrawToggle" aria-controls="withdrawPanel" aria-expanded="false">
                        <i class="bi bi-bank">
                        </i>
                        Tarik Dana
                    </button>
                    </div>
                </section>
                <section class="card withdrawal-card">
                    <div class="withdraw-summary">
                        <div class="withdraw-balance">
                            <span><i class="bi bi-wallet2"></i> Saldo tersedia</span>
                            <strong id="withdrawBalance">{{ $rp($saldo) }}</strong>
                            
                        </div>
                        <div class="withdraw-total">
                            <span class="withdraw-icon"><i class="bi bi-arrow-up-right"></i></span>
                            <div><span>Total dana keluar</span><strong id="withdrawOut">{{ $rp($danaKeluar ?? 0) }}</strong></div>
                        </div>
                    </div>
                    <div id="withdrawPanel" hidden>
                        <div class="withdraw-form-head"><h2>Penarikan Dana</h2></div>
                        <form id="withdrawForm" data-balance="{{ $saldo }}" data-ajax="true" action="{{ route('merchant.keuangan.withdraw') }}" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="withdrawBank">Bank tujuan</label>
                                    <select id="withdrawBank" name="bank" class="form-select" required>
                                        <option value="">Pilih bank</option>
                                        @foreach(['BCA','BRI','BNI','Mandiri','BSI'] as $bank)
                                            <option>{{ $bank }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4"><label for="withdrawAccount">Nomor rekening</label><input id="withdrawAccount" name="rekening" class="form-control" placeholder="Masukkan nomor rekening" inputmode="numeric" pattern="[0-9]{6,24}" required></div>
                                <div class="col-md-4"><label for="withdrawOwner">Nama pemilik rekening</label><input id="withdrawOwner" name="pemilik" class="form-control" placeholder="Nama pemilik rekening" maxlength="100" required></div>
                            </div>
                            <div class="withdraw-confirm">
                                <div class="withdraw-nominal">
                                    <label for="withdrawAmount">Nominal penarikan</label>
                                    <div class="withdraw-input"><span>Rp</span><input id="withdrawAmount" name="nominal" type="number" inputmode="numeric" min="1" max="{{ $saldo }}" step="1" placeholder="0" required><button type="button" id="withdrawMax" @disabled($saldo <= 0)>Maksimal</button></div>
                                </div>
                                <button type="submit" class="btn btn-primary" disabled>Tarik Dana <i class="bi bi-arrow-right"></i></button>
                            </div>
                            <p class="withdraw-note">Pencatatan manual, tanpa transfer otomatis.</p>
                        </form>
                    </div>
                    <div id="withdrawMessage" role="status" aria-live="polite"></div>
                    <details class="withdraw-history"><summary><i class="bi bi-clock-history"></i> Riwayat Penarikan <i class="bi bi-chevron-down"></i></summary>
                        <div id="withdrawHistory">
                            @forelse($pencairan as $entry)
                                <div class="withdraw-entry"><span class="withdraw-icon"><i class="bi bi-arrow-up-right"></i></span><div class="withdraw-entry-main"><strong>{{ $entry->bank }} • ****{{ $entry->account_last4 }}</strong><small>{{ \Illuminate\Support\Carbon::parse($entry->created_at)->format('d/m/Y H:i') }} · Tercatat</small></div><strong>−{{ $rp($entry->amount) }}</strong></div>
                            @empty
                                <p class="withdraw-note" id="withdrawEmpty">Belum ada penarikan dana.</p>
                            @endforelse
                        </div>
                    </details>
                </section>
                <section class="kpi-grid compact-stats">
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">
                            Pendapatan selesai
                        </span><span class="kpi-icon tone-green">
                        <i class="bi bi-wallet">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $rp($pendapatanSelesai ?? 0) }}
                        </strong>
                        <span class="kpi-note">
                            Dana tertahan: {{ $rp($danaTertahan ?? 0) }}
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">
                            Pendapatan 30 hari
                        </span><span class="kpi-icon tone-teal">
                        <i class="bi bi-graph-up">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $rp($pendapatan30) }}
                        </strong>
                        <span class="kpi-note">
                            Dari pesanan yang tidak dibatalkan
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">
                            Pesanan selesai
                        </span><span class="kpi-icon tone-amber">
                        <i class="bi bi-check2-circle">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $selesai }}
                        </strong>
                        <span class="kpi-note">
                            Total {{ $totalPesanan }} pesanan masuk
                        </span>
                        </div>
                    </article>
                    <article class="kpi-card compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">
                            Rata-rata pesanan
                        </span><span class="kpi-icon tone-coral">
                        <i class="bi bi-cash-coin">
                        </i>
                    </span>
                            </div>
                        <strong class="kpi-value">
                            {{ $rp($rata) }}
                        </strong>
                        <span class="kpi-note">
                            {{ $selesai > 0 ? 'Dari '.$selesai.' pesanan selesai' : 'Belum ada pesanan' }}
                        </span>
                        </div>
                    </article>
                </section>
                <section class="card">
                    <div class="card-head">
                        <div>
                            <h2 class="card-title">
                            Arus Pendapatan
                            </h2>
                            <p class="card-sub">
                            6 bulan terakhir
                            </p>
                        </div>
                    <span class="tag-soft">
                        {{ $rp($revenueCharts['monthly']['total']) }}
                    </span>
                    </div>
                    <div class="revenue-chart" id="financeChart" data-revenue='@json($revenueCharts)'>
                        <div class="revenue-canvas">
                            @include('merchant.partials.revenue-chart', ['series' => $revenueCharts['monthly'], 'sales' => false])
                        </div>
                        <p class="revenue-empty" @if($revenueCharts['monthly']['total'] != 0) hidden @endif>Belum ada pendapatan pada periode ini.</p>
                        <div class="revenue-tooltip" hidden></div>
                    </div>
                </section>
                <section class="card">
                    <div class="card-head card-head-wrap">
                        <div>
                            <h2 class="card-title">
                            Riwayat Transaksi
                            </h2>
                            <p class="card-sub">
                            Pendapatan masuk dan penarikan dana
                            </p>
                        </div>
                        <div class="mini-tabs pk-filter-tabs">
                        @foreach (['semua' => 'Semua', 'masuk' => 'Masuk', 'keluar' => 'Keluar'] as $kunci => $label)
                            <form class="mini-tabs-form" method="get" action="{{ route('merchant.keuangan') }}">
                                <button type="submit" name="jenis" value="{{ $kunci }}" class="{{ $jenis === $kunci ? 'is-active' : '' }}">
                                    {{ $label }}
                                </button>
                            </form>
                        @endforeach
                        </div>
                    </div>
                    <div id="ledgerRoot" data-jenis="{{ $jenis }}">
                    @forelse ($ledger as $t)
                        <div class="ledger-row">
                            <span class="ledger-icon {{ $t->jenis === 'masuk' ? 'is-in' : 'is-out' }}">
                                <i class="bi {{ $t->jenis === 'masuk' ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}">
                                </i>
                            </span>
                            <div class="ledger-main">
                                <strong>
                                    {{ $t->keterangan }}
                                </strong>
                                <span>
                                    {{ $t->tanggal?->locale('id')->isoFormat('D MMM YYYY') }}
                                </span>
                            </div>
                            <span class="ledger-amount {{ $t->jenis === 'masuk' ? 'is-in' : 'is-out' }}">
                                {{ $t->jenis === 'masuk' ? '+' : '-' }}{{ $rp($t->jumlah) }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state pk-empty-state">
                            <span class="empty-icon pk-empty-icon">
                                <i class="bi bi-receipt">
                                </i>
                            </span>
                            <h3>
                                Belum Ada Transaksi
                            </h3>
                            <p>
                                Pendapatan dari pesanan selesai dan riwayat penarikan dana akan tercatat di sini.
                            </p>
                            <div class="empty-actions pk-empty-actions"><a class="pk-empty-action" href="{{ route('merchant.pesanan') }}"><i class="bi bi-bag"></i> Lihat Pesanan</a>
                            </div>
                        </div>
                    @endforelse
                    </div>
                </section>
            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/keuangan.js')
@vite('resources/js/merchant/merchant.js')
    </body>
</html>
