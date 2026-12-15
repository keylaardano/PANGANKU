<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scan Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/scan.css') }}">
    </head>

    <body class="seller-app merchant-unified scan-page-v9 merchant-type">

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

            <main class="app-view container-fluid scan-web scan-studio scan-market" id="appView" tabindex="-1">
                <section class="page-head scan-promo merchant-hero">
                    <div><span class="page-eyebrow"><i class="bi bi-camera"></i> AI Food Scanner</span>
                        <h1>{{ $rescanProduct ? "Scan Ulang Produk" : "Scan Mudah, Jual Lebih Cerdas." }}</h1>
                        <p>{{ $rescanProduct ? "Perbarui kualitas produk dengan tiga foto terbaru." : "Cukup tiga foto, kenali kualitas visual produk dengan bantuan AI." }}</p>
                    </div>
                <i class="bi bi-upc-scan promo-icon" aria-hidden="true"></i>
                </section>
            @if($rescanProduct)
                <section class="rescan-context" aria-label="Produk yang diperbarui">
                    <div class="rescan-symbol"><i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="rescan-info"><small>MEMPERBARUI PRODUK</small><strong>{{ $rescanProduct->nama_produk }}</strong><span>Grade sebelumnya: {{ $rescanProduct->grade ?? '—' }} · ID #{{ $rescanProduct->id }}</span>
                    </div>
                <a class="pk-quiet" href="{{ route('merchant.produk.show',$rescanProduct->id) }}">Batal</a>
                </section>
            @endif
                <nav class="scan-flow signature-flow" aria-label="Tahapan produk">
                <span id="stepPhoto" aria-current="step"><b class="flow-number" aria-hidden="true">01</b><span class="flow-label">Scan Produk</span></span>
                <span id="stepReview"><b class="flow-number" aria-hidden="true">02</b><span class="flow-label">Tinjau &amp; Lengkapi</span></span>
                <span id="stepPublish"><b class="flow-number" aria-hidden="true">03</b><span class="flow-label">{{ $rescanProduct ? "Simpan Perubahan" : "Publikasikan Produk" }}</span></span>
                </nav>
                <section class="card camera-card" id="scanCapture">
                    <div class="card-head">
                        <div>
                            <h2 class="card-title">Foto produk</h2>
                        </div>
                        <div class="scan-head-tools"><span id="scanPhotoCount" class="tag-soft">0 / 3 foto</span><details class="camera-settings"><summary aria-label="Pengaturan kamera"><i class="bi bi-sliders"></i></summary>
                            <div class="camera-settings-panel"><label for="cameraDevice">Perangkat kamera</label><select id="cameraDevice"><option value="">Otomatis</option></select><label><input type="checkbox" id="cameraMirror"> Mirror preview</label><label><input type="checkbox" id="cameraGrid"> Garis bantu</label>
                            </div>
</details>
                        </div>
                    </div>

                    <div class="scan-capture-layout">
                        <div class="studio-camera">
                            <div class="camera-stage" id="cameraStage">
                                <div class="scan-frame" aria-hidden="true">
                                </div>
                                <div class="camera-grid" hidden aria-hidden="true">
                                </div>
<video autoplay muted playsinline hidden id="cameraVideo"></video>
                                <div class="camera-off" id="cameraOff"><i class="bi bi-camera-video"></i><button class="btn btn-primary" type="button">Aktifkan kamera</button>
                                </div>
                            </div>
                            <div class="studio-controls"><button id="cameraUpload" class="camera-tool" type="button"><i class="bi bi-images"></i><span>Galeri</span></button><button id="cameraShutter" class="camera-tool shutter-tool" type="button" disabled><span class="shutter-ring" aria-hidden="true"></span><span>Ambil foto</span></button><button id="cameraFlip" class="camera-tool" type="button" disabled><i class="bi bi-arrow-repeat"></i><span>Balik kamera</span></button>
                            </div>
                            <div class="studio-camera-meta"><span id="cameraMode">Kamera belum aktif</span><button id="cameraStop" class="pk-quiet" type="button" hidden>Matikan kamera</button>
                            </div>
                            <div id="cameraNotice" role="status" aria-live="polite">
                            </div>
                        </div>
                        <div class="studio-side">
                            <div id="scanInputs" class="scan-inputs">
                                <h3 class="scan-section-title">Foto dari tiga sudut <small id="activeAngle">· Atas dipilih</small>
                                </h3>
                                <div class="scan-photo-list">
                @foreach(['tengah'=>'Atas','kanan'=>'Kanan','kiri'=>'Kiri'] as $angle=>$label)
                                    <div class="scan-photo-row" data-slot="{{ $angle }}"><button type="button" class="angle-select" data-select="{{ $angle }}" aria-pressed="false"><span class="angle-thumb"><i class="bi bi-image"></i><img data-thumb="{{ $angle }}" alt="Foto {{ $label }}" hidden></span><span>{{ $label }}</span></button><button type="button" class="pk-quiet pk-delete" aria-label="Hapus foto {{ $label }}" data-remove="{{ $angle }}" hidden><i class="bi bi-x-lg"></i></button>
                                    </div>
                @endforeach
                                </div>
                <input accept="image/jpeg,image/png,image/webp" hidden id="scanAngleInput" type="file"/>
                <label class="field scan-name"><span>{{ $rescanProduct ? "Nama produk" : "Nama produk (opsional)" }}</span><input id="scanNama" @if($rescanProduct) value="{{ $rescanProduct->nama_produk }}" readonly @endif maxlength="70" placeholder="Nama produk"></label>
                @if($rescanProduct)<label class="rescan-batch-confirm" for="rescanBatch"><input type="checkbox" id="rescanBatch"><span>Foto berasal dari produk dan batch yang sama.</span></label>@endif<aside class="studio-tip"><strong><i class="bi bi-lightbulb"></i> Panduan foto</strong>
                                    <p>Gunakan cahaya cukup dan pastikan seluruh produk terlihat.</p>
                                </aside>
                                <div class="scan-main-action"><button class="btn btn-primary" id="scanAnalyze" type="button" disabled>Analisis produk <i class="bi bi-arrow-right"></i></button>
                                </div>
                                <p class="scan-visual-note">AI hanya menilai kondisi visual produk.</p>
                            </div>
                            <section id="scanProgress" class="ai-studio-loader" hidden aria-labelledby="aiLoadingTitle">
                                <div class="ai-loader-card">
                                    <div class="inline-scan-heading"><i class="bi bi-upc-scan" aria-hidden="true"></i><span>Analisis sedang berjalan</span>
                                    </div>
<span class="ai-loader-kicker">PANGANKU AI</span>
                                    <h2 id="aiLoadingTitle">Menganalisis produk</h2>
                                    <p id="aiLoadingStatus" role="status" aria-live="polite">Mengirim foto dan menunggu hasil analisis AI…</p>
                                    <div class="ai-loader-photos" aria-hidden="true">@foreach(['tengah'=>'Atas','kanan'=>'Kanan','kiri'=>'Kiri'] as $angle=>$label)<figure>
                                        <div class="ai-photo-frame"><img data-ai-preview="{{ $angle }}" alt=""><span class="ai-sweep"></span>
                                        </div>
<figcaption>{{ $label }}</figcaption></figure>@endforeach</div>
                                    <div class="ai-loader-track" role="progressbar" aria-label="Analisis sedang berlangsung"><span></span>
                                    </div>
                                    <p class="ai-loader-note">Mohon tunggu. Hasil akan terbuka otomatis setelah analisis selesai.</p>
                                </div>
                            </section>
                            <div id="scanNotice" role="status" aria-live="polite">
                            </div>
                        </div>
                    </div>
                </section>
            @include('merchant.scan-review')

            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
    @vite('resources/js/merchant/scan.js')

@vite('resources/js/merchant/merchant.js')
    </body>
</html>
