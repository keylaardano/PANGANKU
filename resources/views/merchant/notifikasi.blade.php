@php
    $tipe = $tipe ?? request('tipe', 'semua');
    $hitung = $hitung ?? [];
    $daftar = $daftar ?? collect();
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/notifikasi.css') }}">
    </head>

    <body class="seller-app merchant-unified">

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
                <section class="page-head">
                    <div>
                    <span class="page-eyebrow">
                        <i class="bi bi-bell">
                        </i>
                        Pusat notifikasi
                    </span>
                        <h1>
                        Notifikasi
                        </h1>
                        <p>
                        Pesanan baru, perubahan status, dan peringatan stok tokomu.
                        </p>
                    </div>
                    <div class="page-head-actions">
                        <form method="post" @if (!\Illuminate\Support\Facades\Route::has('merchant.notifikasi.baca')) onsubmit="event.preventDefault(); window.merchantFeedback?.(event.submitter,'Belum ada notifikasi untuk ditandai.',true);" @endif action="{{ (\Illuminate\Support\Facades\Route::has('merchant.notifikasi.baca') ? route('merchant.notifikasi.baca') : '#') }}">
                        @csrf
                        <button class="btn btn-ghost" type="submit">
                            <i class="bi bi-check2-all">
                            </i>
                            Tandai semua dibaca
                        </button>
                        </form>
                    </div>
                </section>
                <section class="card">
                    <div class="filter-tabs">
                    @foreach (['semua' => 'Semua', 'pesanan' => 'Pesanan', 'stok' => 'Stok'] as $kunci => $label)
                        <form class="tab-form" method="get" action="{{ route('merchant.notifikasi') }}">
                            <button type="submit" name="tipe" value="{{ $kunci }}" class="{{ $tipe === $kunci ? 'is-active' : '' }}">
                                {{ $label }}
                                <span class="tab-count">
                                    {{ $hitung[$kunci] ?? 0 }}
                                </span>
                            </button>
                        </form>
                    @endforeach
                    </div>
                    <div id="notifListRoot">
                    @forelse ($daftar as $n)
                        <div class="notif-item {{ $n->dibaca ? '' : 'is-unread' }}">
                            <span class="notif-icon">
                                <i class="bi {{ $n->ikon }}">
                                </i>
                            </span>
                            <div class="notif-body">
                                <strong>
                                    {{ $n->judul }}
                                </strong>
                                <p>
                                    {{ $n->pesan }}
                                </p>
                                <span class="notif-time">
                                    {{ $n->created_at?->locale('id')->diffForHumans() }}
                                </span>
                            </div>
                            @unless ($n->dibaca)
                                <span class="notif-dot" aria-label="Belum dibaca">
                                </span>
                            @endunless
                        </div>
                    @empty
                        <div class="empty-state">
                            <span class="empty-icon">
                                <i class="bi bi-bell-slash">
                                </i>
                            </span>
                            <h3>
                                Belum ada notifikasi
                            </h3>
                            <p>
                                Notifikasi pesanan baru dan peringatan stok akan muncul di sini secara otomatis.
                            </p>
                            <div class="empty-actions">
                                <a class="btn btn-ghost btn-sm" href="{{ route('merchant.pesanan') }}">
                                    <i class="bi bi-bag">
                                    </i>
                                    Lihat Pesanan
                                </a>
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
    </body>
</html>
