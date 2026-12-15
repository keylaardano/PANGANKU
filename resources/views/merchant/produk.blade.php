@php
    $labels = [
        'aktif' => 'Aktif',
        'perlu_cek' => 'Perlu Dicek',
        'habis' => 'Habis',
        'nonaktif' => 'Nonaktif',
    ];
    $rp = fn ($n) => 'Rp '.number_format((float) $n, 0, ',', '.');
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produk Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/produk.css') }}">
    </head>
    <body class="seller-app merchant-unified simple-products merchant-type">@include('partials.navbar-merchant')
        <div class="seller-content">
            <main class="sp-shell">
@if(session('status'))<div hidden data-merchant-flash="success">{{ session('status') }}</div>@endif
@if($errors->any())<div hidden data-merchant-flash="error">{{ $errors->first() }}</div>@endif

                <header class="sp-hero merchant-hero">
                    <div><span class="sp-kicker"><i class="bi bi-box-seam" aria-hidden="true"></i> Kelola Produk</span>
                        <h1>Produk Saya</h1>
                        <p>Kelola stok, kualitas, dan harga pangan dalam satu tempat.</p>
                    </div>
<a class="sp-primary" href="{{ route('merchant.scan') }}"><i class="bi bi-upc-scan"></i> Scan Produk Baru</a>
                </header>
                <section class="sp-summary compact-stats" aria-label="Ringkasan produk">
                    <div class="compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">Total produk</span><span class="kpi-icon tone-teal"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                            </div>
<strong class="kpi-value">{{ $totalProduk }}</strong>
                        </div>
                    </div>
                    <div class="compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">Produk aktif</span><span class="kpi-icon tone-green"><i class="bi bi-check-circle" aria-hidden="true"></i></span>
                            </div>
<strong class="kpi-value">{{ $counts['aktif']??0 }}</strong>
                        </div>
                    </div>
                    <div class="compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">Perlu dicek</span><span class="kpi-icon tone-amber"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                            </div>
<strong class="kpi-value">{{ $counts['perlu_cek']??0 }}</strong>
                        </div>
                    </div>
                    <div class="compact-stat">
                        <div class="kpi-body">
                            <div class="kpi-heading"><span class="kpi-label">Stok habis</span><span class="kpi-icon tone-coral"><i class="bi bi-archive" aria-hidden="true"></i></span>
                            </div>
<strong class="kpi-value">{{ $counts['habis']??0 }}</strong>
                        </div>
                    </div>
                </section>
                <section class="sp-panel">
                    <form id="sp-filter" class="sp-filter sp-filter-pills" method="get" action="{{ route('merchant.produk') }}">
                        <div class="mobile-filter-bar"><button type="button" class="mobile-filter-toggle" aria-expanded="false" aria-controls="mobileFilterPanel"><i class="bi bi-sliders"></i> Filter</button></div>
                        <div class="mobile-filter-backdrop" hidden></div>
                        <div id="mobileFilterPanel" class="mobile-filter-panel">
                        <header class="sf-head">
                            <div>
                                <h2>Filter Produk</h2>
                            </div>
<a class="sf-reset" href="{{ route('merchant.produk') }}"><i class="bi bi-arrow-counterclockwise"></i> Atur Ulang</a>
                        </header>
                        <div class="sf-row" role="group" aria-labelledby="sf-grade-label">
                            <div class="sf-label" id="sf-grade-label"><i class="bi bi-shield-check"></i> Grade</div>
                            <div class="sf-options">
@foreach([''=>'Semua','A'=>'A','B'=>'B','C'=>'C','D'=>'D','E'=>'E'] as $key=>$label)
<label class="sf-pill sf-grade-{{ $key ?: 'all' }}"><input type="radio" name="grade" value="{{ $key }}" @checked((string)request('grade','')===(string)$key)><span>{{ $label }}</span></label>
@endforeach
                            </div>
                        </div>
                        <div class="sf-row" role="group" aria-labelledby="sf-category-label">
                            <div class="sf-label" id="sf-category-label"><i class="bi bi-grid"></i> Kategori</div>
                            <div class="sf-options">
@foreach([''=>['Semua',''],'sayuran'=>['Sayuran','flower1'],'buah'=>['Buah-buahan','apple'],'roti'=>['Roti & Kue','cake2'],'siap'=>['Makanan Siap Saji','egg-fried'],'lainnya'=>['Lainnya','grid-3x3-gap']] as $key=>$option)
<label class="sf-pill"><input type="radio" name="kategori" value="{{ $key }}" @checked((string)request('kategori','')===(string)$key)><span>@if($key==='buah')<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="13" r="9"/><circle cx="12" cy="13" r="6"/><path d="M12 7v12M6 13h12M8 9l8 8M16 9l-8 8"/></svg>@elseif($option[1])<i class="bi bi-{{ $option[1] }}" aria-hidden="true"></i>@endif{{ $option[0] }}</span></label>
@endforeach
                            </div>
                        </div>
                        <div class="sf-bottom"><label class="sp-search"><i class="bi bi-search"></i><input type="search" name="cari" aria-label="Cari produk" placeholder="Cari nama produk..." value="{{ request('cari') }}"></label>
<label class="sf-select"><i class="bi bi-box-seam"></i><span>Status</span><select name="status" aria-label="Status produk"><option value="">Semua status</option>@foreach($labels as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></label>
<label class="sf-select"><i class="bi bi-sort-down"></i><span>Urutkan</span><select name="urut" aria-label="Urutkan produk">@foreach([''=>'Terbaru','grade'=>'Grade Terbaik','stok'=>'Stok terendah','harga'=>'Harga tertinggi','nama'=>'Nama A–Z'] as $key=>$label)<option value="{{ $key }}" @selected((string)request('urut','')===(string)$key)>{{ $label }}</option>@endforeach</select></label>
                        </div>
<button type="button" class="mobile-filter-apply">Tampilkan Produk</button>
                        </div>
<noscript><button type="submit" class="sp-primary">Terapkan filter</button></noscript>
                    </form>
                    <header class="sp-heading">
                        <div>
                            <h2>Daftar Produk</h2><span>Menampilkan {{ $produk->count() }} produk</span>
                        </div>
                        <div class="sp-view" role="group" aria-label="Tampilan produk"><button type="button" data-view="cards" aria-pressed="true"><i class="bi bi-grid"></i> Kartu</button><button type="button" data-view="list" aria-pressed="false"><i class="bi bi-list-ul"></i> Daftar</button>
                        </div>
                    </header>
                    <div class="sp-list-head" aria-hidden="true"><span>Produk</span><span>Grade</span><span>Harga jual</span><span>Stok</span><span>Status</span><span>Aksi</span>
                    </div>
                    <div class="sp-grid" id="sp-results">@forelse($produk as $item)
                        <article class="sp-card">
                            <div class="sp-photo"><i class="bi bi-image"></i>@if($item->foto_url)<img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" loading="lazy" onerror="this.hidden=true">@endif</div>
                            <div class="sp-info"><span class="sp-status s-{{ $item->status }}">{{ $labels[$item->status]??$item->status }}</span>
                                <div class="sp-name">
                                    <div><small>{{ $item->kategori ?? 'Tanpa kategori' }}</small>
                                        <h3>{{ $item->nama }}</h3>
                                    </div>
<span class="sp-grade g-{{ $item->grade }}">{{ $item->grade?'Grade '.$item->grade:'Belum dinilai' }}</span>
                                </div>@if($item->grade==='E')<p class="sp-warning">Khusus nonkonsumsi manusia</p>@endif<div class="sp-values">
                                    <div><small>Harga jual</small><strong>{{ $rp($item->harga) }}</strong>
                                    </div>
                                    <div><small>Stok tersedia</small><b>{{ rtrim(rtrim(number_format((float)$item->stok,2,',','.'),'0'),',') }} {{ $item->satuan }}</b>
                                    </div>
                                </div>
                                <div class="sp-actions"><a class="sp-manage" href="{{ route('merchant.produk.show',$item->id) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Kelola</a>
                                    <form method="post" action="{{ route('merchant.produk.destroy',$item->id) }}" class="sp-delete-form">@csrf<input type="hidden" name="delete_product" value="1"><button type="submit" class="sp-delete"><i class="bi bi-trash" aria-hidden="true"></i> Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </article>
@empty<div class="sp-empty pk-empty-state"><span class="pk-empty-icon"><i class="bi bi-box-seam"></i></span>@if($totalProduk == 0)<h3>Belum Ada Produk</h3>
                            <p>Mulai tambahkan produk pangan melalui AI Food Scanner.</p>
                            <div class="pk-empty-actions"><a class="pk-empty-action" href="{{ route('merchant.scan') }}"><i class="bi bi-upc-scan"></i> Scan Produk Baru</a>
                            </div>@else<h3>Produk Tidak Ditemukan</h3>
                            <p>Coba kata kunci atau filter lainnya.</p>
                            <div class="pk-empty-actions"><a class="sf-reset pk-empty-action" href="{{ route('merchant.produk') }}"><i class="bi bi-arrow-counterclockwise"></i> Atur Ulang Filter</a>
                            </div>@endif</div>@endforelse</div>
                </section>
            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/produk.js')
@vite('resources/js/merchant/merchant.js')

    </body>
</html>
