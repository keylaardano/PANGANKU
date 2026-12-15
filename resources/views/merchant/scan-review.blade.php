<link rel="stylesheet" href="{{ asset('css/merchant/scan-review.css') }}">
<section id="pkReview" class="pk-panel mt-4" hidden data-store="{{ $rescanProduct ? route('merchant.produk.rescan',$rescanProduct->id) : route('merchant.scan.store') }}" @if($rescanProduct) data-rescan="{{ $rescanProduct->id }}" data-old-grade="{{ $rescanProduct->grade }}" data-apply="{{ route('merchant.produk.rescan.apply',[$rescanProduct->id,'SCAN_ID']) }}" @endif data-base="{{ route('merchant.scan',[],false) }}" data-products="{{ route('merchant.produk') }}" data-token="{{ csrf_token() }}" data-gemini-logo="{{ asset('images/merchant/gemini-mark.svg') }}">
    <div class="market-review-layout">
        <div class="review-summary">
            <div>
                <h3 class="scan-section-title">Foto Produk</h3>
                <div id="pkPhotos" class="pk-photos">
                </div>
            </div>
            <div>
                <div class="ai-heading">
                    <h3 class="scan-section-title">Hasil Analisis AI</h3>
                </div>
                <div id="scanResultRoot">
                </div>
            </div>
        </div>
        <form id="pkForm">
            <h3 class="review-form-title">Detail Penjualan <span id="pkState" class="pk-pill" @unless($rescanProduct) hidden style="display:none" @endunless></span>
            </h3>
            <div class="pk-fields">
                <h4 class="pk-wide form-group-heading">Informasi Produk</h4>
<label>Nama Produk <span class="required-mark" aria-hidden="true">*</span><input name="nama_produk" required maxlength="150"></label>
<label>Kategori Produk <span class="required-mark" aria-hidden="true">*</span><select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>@endforeach</select></label>
<label class="pk-wide">Deskripsi Produk <span class="required-mark" aria-hidden="true">*</span><textarea name="deskripsi" required maxlength="10000" rows="6" placeholder="Jelaskan kondisi dan karakteristik produk yang sebenarnya"></textarea></label>
                <h4 class="pk-wide form-group-heading">Stok &amp; Harga</h4><label>Stok Tersedia <span class="required-mark" aria-hidden="true">*</span><span class="pk-stock-stepper"><button type="button" data-stock-step="-1" aria-label="Kurangi stok">−</button><input name="stok" type="number" inputmode="numeric" min="{{ $rescanProduct ? 0 : 1 }}" max="99999999" step="1" required><button type="button" data-stock-step="1" aria-label="Tambah stok">+</button></span></label><label>Satuan Produk <span class="required-mark" aria-hidden="true">*</span><input name="satuan" maxlength="30" required placeholder="kg, buah, paket"></label>
<label>Harga normal (Rp) <span class="required-mark" aria-hidden="true">*</span><span class="pk-rupiah"><span aria-hidden="true">Rp</span><input name="harga_normal" type="text" inputmode="numeric" pattern="[0-9.]+" maxlength="13" placeholder="0" required></span></label><label>Harga jual (Rp) <span class="required-mark" aria-hidden="true">*</span><span class="pk-rupiah"><span aria-hidden="true">Rp</span><input name="harga_jual" type="text" inputmode="numeric" pattern="[0-9.]+" maxlength="13" placeholder="0" required></span></label>
                <h4 class="pk-wide form-group-heading">Kondisi &amp; Penyimpanan</h4><label>Metode Penyimpanan <span class="required-mark" aria-hidden="true">*</span><select name="kondisi_penyimpanan" required><option value="">Pilih kondisi</option><option value="freezer">Freezer</option><option value="kulkas">Kulkas</option><option value="suhu_ruang">Suhu ruang</option></select></label>
<label>Kondisi Aktual Produk<input name="kondisi_penjual" maxlength="2000"></label><label class="pk-wide">Catatan Tambahan (Opsional)<textarea placeholder="Informasi tambahan untuk pembeli" name="catatan_penjual" maxlength="4000" rows="3"></textarea></label>
            </div>
            <p id="pkGradeWarning" class="grade-warning" role="status" hidden>
            </p><label class="review-confirm"><input type="checkbox" name="konfirmasi_kondisi" value="1" required> <span id="pkConfirmText">Saya telah memeriksa produk dan memastikan kelayakan konsumsi.</span></label>
            <div class="pk-actions review-primary-actions pk-rescan-equal-actions{{ $rescanProduct ? '' : ' pk-new-actions' }}">@if($rescanProduct)<a class="pk-quiet" href="{{ route('merchant.scan',['produk'=>$rescanProduct->id]) }}">Ambil Ulang Foto</a><a class="pk-quiet" href="{{ route('merchant.produk.show',$rescanProduct->id) }}">Batal</a>@else<a class="pk-quiet" id="pkCancel" href="{{ route('merchant.scan') }}">Batal</a>@endif<button type="submit" class="btn btn-primary"><i class="bi bi-shop"></i> {{ $rescanProduct ? "Simpan Perubahan" : "Publikasikan produk" }}</button>
            </div>
            <div id="pkMessage" role="status" aria-live="polite">
            </div>
        </form>
    </div>
<a id="pkPublished" class="btn btn-primary" hidden>Lihat detail produk</a>
</section>
