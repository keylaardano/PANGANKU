<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Produk | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/produk-detail.css') }}">
    </head>

    <body class="seller-app merchant-unified scan-page-v9 edit-product-page merchant-type">

    @include('partials.navbar-merchant')

        <div class="seller-content">

        @if (isset($errors) && $errors->any())
            <div hidden data-merchant-flash="error">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                {{ $errors->first() }}
            </div>
        @endif

            <main class="app-view container-fluid scan-web scan-studio scan-market" id="appView">
                <section class="page-head merchant-hero">
                    <div>
                    <span class="page-eyebrow">
                        <i class="bi bi-box-seam" aria-hidden="true"></i>
                        Kelola Produk
                    </span>
                        <h1>Edit Produk</h1>
                        <p>Kelola informasi produk yang sudah terdaftar.</p>
                    </div>
                </section>
                <section id="pkReview" class="pk-panel mt-4">
                    <div class="market-review-layout">
                        <div class="review-summary">
                            <div>
                                <h3 class="scan-section-title">Foto Produk</h3>
                                <div id="pkPhotos" class="pk-photos">
    @forelse ($produk->images as $image)
        @php
            $fotoPath = ltrim($image->foto_produk, '/');
            $fotoUrl = route('merchant.photo', $image->id);
            $fotoAda = \Illuminate\Support\Facades\Storage::disk('public')->exists($fotoPath) || \Illuminate\Support\Facades\Storage::disk('product_photos')->exists($fotoPath);
        @endphp
        <figure data-angle="{{ $image->sudut_foto }}">

            @if ($fotoAda)
                <a href="{{ $fotoUrl }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $fotoUrl }}" alt="{{ $produk->nama_produk }} - {{ $image->sudut_foto }}" loading="lazy" class="img-fluid">
                </a>
            @else
                                    <div class="pk-photo-empty"><i class="bi bi-image"></i><span>File foto tidak ditemukan</span>
                                    </div>
            @endif
            <figcaption>Foto {{ ucfirst($image->sudut_foto) }}</figcaption>
        </figure>
    @empty
        @foreach(['atas','kanan','kiri'] as $angle)<figure data-angle="{{ $angle }}">
                                    <div class="pk-photo-empty"><i class="bi bi-image"></i><span>Belum ada foto</span>
                                    </div>
<figcaption>Foto {{ ucfirst($angle) }}</figcaption></figure>@endforeach
    @endforelse
                                </div>
                            </div>
                            <div>
                                <div class="ai-heading">
                                    <h3 class="scan-section-title">Hasil Analisis AI Terakhir</h3>
                                </div>
                                <div id="scanResultRoot">@if($scan) @php $g=$scan->grade; $ai=$scan->hasil_analisis ?? []; $labels=['A'=>'Sangat Baik','B'=>'Baik','C'=>'Cukup Baik','D'=>'Perlu Perhatian','E'=>'Perlu Pemeriksaan']; @endphp
                                    <div class="scan-grade-card grade-{{ $g }}">
                                        <div class="scan-grade-mark"><small>GRADE</small><strong>{{ $g }}</strong>
                                        </div>
                                        <div class="scan-grade-detail"><small>HASIL ANALISIS AI</small><strong>{{ $labels[$g] ?? 'Belum dapat dinilai' }}</strong><small>Penilaian visual sebelumnya</small>
                                        </div>
                                        <div class="scan-grade-value"><strong>{{ rtrim(rtrim(number_format((float)$scan->skor_kualitas, 2, ',', '.'), '0'), ',') }}</strong><small>/ 100</small>
                                        </div>
                                    </div>
                                    <section class="ai-group ai-quality">
                                        <h4>Informasi Produk</h4>@foreach(['Nama Produk'=>$scan->nama_produk,'Kondisi Produk'=>$scan->kondisi_visual,'Catatan AI'=>$scan->catatan_ai,'Saran Penyimpanan'=>data_get($ai,'saran_penyimpanan')] as $label=>$value)<div class="ai-field"><small>{{ $label }}</small>
                                            <p>{{ $value ?: 'Belum tersedia.' }}</p>
                                        </div>@endforeach</section>
                                    <section class="ai-group ai-selling">
                                        <h4>Rekomendasi Penjualan</h4>
                                        <div class="ai-field"><small>Saran Penjualan</small>
                                            <p>{{ data_get($ai,'rekomendasi_penjualan') ?: ($scan->rekomendasi_ai ?: 'Belum tersedia.') }}</p>
                                        </div>
                                    </section>
                                    <p class="ai-limit">Hasil pemeriksaan sebelumnya, bukan jaminan keamanan pangan terkini.</p>
                                    <div class="ai-attribution"><span class="ai-attribution-icon"><img src="{{ asset('images/merchant/gemini-mark.svg') }}" alt=""></span>
                                        <div class="ai-attribution-meta"><strong>Powered by Google Gemini</strong><small>{{ $scan->model_ai }}</small>
                                        </div>
                                    </div>@else<p>Belum ada hasil analisis.</p>@endif</div>
                            </div>
                        </div>
                        <form id="pkForm" data-ajax="edit-product" method="POST" enctype="multipart/form-data" action="{{ route('merchant.produk.update',$produk->id) }}">@csrf<div class="edit-sales-header">
                                <h3 class="review-form-title">Detail Penjualan</h3>
                                <div class="edit-sales-tools"><span id="pkState" class="pk-pill">{{ ucfirst(str_replace('_', ' ', $produk->status)) }}</span>
                                </div>
                            </div>
                            <div class="pk-fields">
                                <h4 class="pk-wide form-group-heading">Informasi Produk</h4>
<label>Nama Produk <span class="required-mark" aria-hidden="true">*</span><input name="nama_produk" value="{{ old('nama_produk',$produk->nama_produk) }}" required maxlength="150"></label>
<label>Kategori Produk <span class="required-mark" aria-hidden="true">*</span><select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$produk->category_id)==$category->id)>{{ $category->nama_kategori }}</option>@endforeach</select></label>
<label class="pk-wide">Deskripsi Produk <span class="required-mark" aria-hidden="true">*</span><textarea name="deskripsi" required maxlength="10000" rows="6" placeholder="Jelaskan kondisi dan karakteristik produk yang sebenarnya">{{ old('deskripsi',$produk->deskripsi) }}</textarea></label>
                                <h4 class="pk-wide form-group-heading">Stok &amp; Harga</h4><label>Stok Tersedia <span class="required-mark" aria-hidden="true">*</span><span class="pk-stock-stepper"><button type="button" data-stock-step="-1" aria-label="Kurangi stok">−</button><input name="stok" value="{{ old('stok',(int)$produk->stok) }}" type="number" inputmode="numeric" min="0" max="99999999" step="1" required><button type="button" data-stock-step="1" aria-label="Tambah stok">+</button></span></label><label>Satuan Produk <span class="required-mark" aria-hidden="true">*</span><input name="satuan" value="{{ old('satuan',$produk->satuan) }}" maxlength="30" required placeholder="kg, buah, paket"></label>
<label>Harga normal (Rp) <span class="required-mark" aria-hidden="true">*</span><span class="pk-rupiah"><span aria-hidden="true">Rp</span><input name="harga_normal" value="{{ old('harga_normal',(int)$produk->harga_normal) }}" type="text" inputmode="numeric" pattern="[0-9.]+" maxlength="13" placeholder="0" required></span></label><label>Harga jual (Rp) <span class="required-mark" aria-hidden="true">*</span><span class="pk-rupiah"><span aria-hidden="true">Rp</span><input name="harga_jual" value="{{ old('harga_jual',(int)$produk->harga_jual) }}" type="text" inputmode="numeric" pattern="[0-9.]+" maxlength="13" placeholder="0" required></span></label>
                                <h4 class="pk-wide form-group-heading">Kondisi &amp; Penyimpanan</h4><label>Metode Penyimpanan <span class="required-mark" aria-hidden="true">*</span><select name="kondisi_penyimpanan" required><option value="">Pilih kondisi</option><option value="freezer" @selected(old('kondisi_penyimpanan',$produk->kondisi_penyimpanan)==='freezer')>Freezer</option><option value="kulkas" @selected(old('kondisi_penyimpanan',$produk->kondisi_penyimpanan)==='kulkas')>Kulkas</option><option value="suhu_ruang" @selected(old('kondisi_penyimpanan',$produk->kondisi_penyimpanan)==='suhu_ruang')>Suhu ruang</option></select></label>
<label>Kondisi Aktual Produk<input name="kondisi_penjual" maxlength="2000" value="{{ old('kondisi_penjual',data_get($scan?->data_penjual,'kondisi_penjual')) }}" @disabled(!$scan)></label><label class="pk-wide">Catatan Tambahan (Opsional)<textarea placeholder="Informasi tambahan untuk pembeli" name="catatan_penjual" maxlength="4000" rows="3" @disabled(!$scan)>{{ old('catatan_penjual',data_get($scan?->data_penjual,'catatan_penjual')) }}</textarea></label>
@if(!$scan)<p class="pk-wide">Lakukan Scan Ulang untuk mengisi kondisi aktual dan catatan tambahan.</p>@endif
                            </div>
                            <div class="edit-publication-row"><label for="editPublicationToggle">Status Publikasi</label><input type="hidden" name="publication_present" value="1"><input type="checkbox" role="switch" id="editPublicationToggle" class="edit-publication-toggle" name="publication_active" value="1" @checked(old('publication_present') ? old('publication_active') : $produk->status === 'aktif')>
                            </div>
                            <div class="pk-actions review-primary-actions"><a class="edit-quality-link" href="{{ route('merchant.scan',['produk'=>$produk->id]) }}"><i class="bi bi-upc-scan"></i> Scan Ulang</a>
                                <div class="edit-save-actions">        @if (session('status'))
                                    <div hidden data-merchant-flash="success" id="productSavedToast" class="product-saved-toast" role="status" aria-live="polite">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>{{ session('status') }}</span>
                                    </div>
        @endif<a class="pk-quiet" href="{{ route('merchant.produk') }}">Batal</a><button type="submit" class="btn btn-primary">Simpan Perubahan</button>@if($errors->any())<small class="merchant-local-feedback is-error" role="alert">{{ $errors->first() }}</small>@endif</div>
                            </div>
                        </form>
                    </div>
                </section>
            </main>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/produk-detail.js')
@vite('resources/js/merchant/merchant.js')

    </body>
</html>
