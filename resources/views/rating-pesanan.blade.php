@foreach ($pesanan as $p)

    @php
        $statusPembayaran = strtolower($p['status_pembayaran'] ?? '');

        $belumDibayar = !in_array($statusPembayaran, ['paid', 'lunas', 'berhasil']);

        $adaFormUlasan = !$belumDibayar && collect($p['merchants'])->contains(
            fn ($merchant) =>
                $merchant['bisa_ulasan'] && !$merchant['sudah_diulas']
        );

        $pesananSelesai = $p['status'] === 'selesai';

        $urlBerhasil = route('buyer.pesanan.berhasil', $p['id']);

        $jumlahFormUlasan = collect($p['merchants'])->filter(
            fn ($merchant) =>
                $merchant['bisa_ulasan'] && !$merchant['sudah_diulas']
        )->count();
    @endphp

    <section
        class="order-detail-page"
        id="detail-pesanan-{{ $p['id'] }}"
        data-order-page="{{ $p['id'] }}"
        hidden>

        <div class="detail-page-container">

            {{-- NAVIGASI --}}
            <button type="button" class="detail-back" data-back>
                <i class="bi bi-arrow-left"></i>
                Kembali ke Riwayat Pesanan
            </button>

            {{-- HEADER --}}
            <div class="detail-heading">
                <div>
                    <span class="detail-eyebrow">DETAIL TRANSAKSI</span>
                    <h1>Detail Pesanan</h1>
                    <p>Informasi lengkap pesanan dan status pengambilan produk.</p>
                </div>

                <span class="badge badge-{{ $p['status'] }}">
                    {{ $p['status_label'] }}
                </span>
            </div>

            {{-- INFORMASI PESANAN --}}
            <div class="detail-order-info">

                <div>
                    <span>Kode Pesanan</span>
                    <strong>{{ $p['kode'] }}</strong>
                </div>

                <div>
                    <span>Tanggal Pesanan</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($p['tanggal'])->translatedFormat('d F Y, H:i') }}
                    </strong>
                </div>

                <div>
                    <span>Status Pembayaran</span>
                    <strong class="{{ $belumDibayar ? 'payment-unpaid' : 'payment-paid' }}">
                        @if ($belumDibayar)
                            <i class="bi bi-clock-history"></i>
                            Belum Dibayar
                        @else
                            <i class="bi bi-check-circle-fill"></i>
                            Sudah Dibayar
                        @endif
                    </strong>
                </div>

            </div>

            {{-- PESANAN BELUM DIBAYAR --}}
            @if ($belumDibayar)
                <div class="payment-notice">
                    <div class="payment-notice-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div>
                        <strong>Menunggu Pembayaran</strong>
                        <p>
                            Pesanan ini belum dibayar. Silakan selesaikan pembayaran
                            terlebih dahulu agar pesanan dapat diproses.
                        </p>
                    </div>
                </div>
            @endif

            {{-- DAFTAR PRODUK --}}
            <div class="detail-panel">

                <div class="detail-panel-heading">
                    <div>
                        <span class="detail-eyebrow">RINGKASAN</span>
                        <h2>Produk Pesanan</h2>
                    </div>

                    <span class="detail-count">
                        {{ count($p['items']) }} produk
                    </span>
                </div>

                <div class="detail-item-list">

                    @foreach ($p['items'] as $item)

                        @php
                            $gambarItem = $item['gambar'] ?? null;
                        @endphp

                        <div class="detail-item-row">

                            <div class="detail-item-icon">

                                @if ($gambarItem)
                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($gambarItem, ['http://', 'https://']) ? $gambarItem : asset('storage/' . ltrim($gambarItem, '/')) }}"
                                        alt="{{ $item['nama'] }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <span class="detail-image-fallback" style="display:none;">
                                        <i class="bi bi-bag-heart"></i>
                                    </span>
                                @else
                                    <i class="bi bi-bag-heart"></i>
                                @endif

                            </div>

                            <div class="detail-item-info">

                                <strong>{{ $item['nama'] }}</strong>

                                <span>
                                    {{ $item['jumlah'] }} {{ $item['satuan'] }}
                                    × Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                </span>

                                <small>
                                    <i class="bi bi-box-seam"></i>
                                    Pengambilan:
                                    {{ ucfirst(str_replace('_', ' ', $item['status_pengambilan'])) }}
                                </small>

                            </div>

                            <strong class="detail-item-price">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </strong>

                        </div>

                    @endforeach

                </div>

                <div class="detail-total">
                    <span>Total Pesanan</span>
                    <strong>
                        Rp {{ number_format($p['total'], 0, ',', '.') }}
                    </strong>
                </div>

            </div>

            {{-- PENGANTAR ULASAN --}}
            @if ($adaFormUlasan)

                <div class="review-intro">

                    <div class="review-intro-icon">
                        <i class="bi bi-chat-heart-fill"></i>
                    </div>

                    <div>
                        <span class="detail-eyebrow">BAGIKAN PENGALAMANMU</span>

                        <h2>Bagaimana pengalaman belanjamu?</h2>

                        <p>
                            Pesananmu sudah selesai! Yuk, bantu pembeli lain
                            dengan memberikan ulasan tentang produk yang diterima.
                        </p>

                        <small>
                            {{ $jumlahFormUlasan }} merchant menunggu ulasanmu.
                        </small>
                    </div>

                </div>

            @endif

            {{-- DAFTAR MERCHANT --}}
            @foreach ($p['merchants'] as $merchant)

                @php
                    $merchantPerluUlasan =
                        !$belumDibayar &&
                        $merchant['bisa_ulasan'] &&
                        !$merchant['sudah_diulas'];
                @endphp

                <div
                    class="detail-panel merchant-review-section"
                    @if ($merchantPerluUlasan)
                        data-review-section
                        hidden
                    @endif>

                    {{-- HEADER MERCHANT --}}
                    <div class="detail-panel-heading">

                        <div>
                            <span class="detail-eyebrow">MERCHANT</span>

                            <h2>
                                <i class="bi bi-shop"></i>
                                {{ $merchant['nama'] }}
                            </h2>
                        </div>

                        @if ($belumDibayar)
                            <span class="review-status-pending">
                                Menunggu pembayaran
                            </span>

                        @elseif ($merchant['sudah_diulas'])
                            <span class="review-status-done">
                                <i class="bi bi-check-circle-fill"></i>
                                Sudah diulas
                            </span>

                        @elseif ($merchantPerluUlasan)
                            <span class="review-status-pending">
                                Menunggu ulasan
                            </span>
                        @endif

                    </div>

                    {{-- PRODUK MILIK MERCHANT --}}
                    <div class="detail-item-list merchant-item-list">

                        @foreach ($merchant['items'] as $merchantItem)

                            @php
                                $gambarMerchantItem = $merchantItem['gambar'] ?? null;
                            @endphp

                            <div class="detail-item-row">

                                <div class="detail-item-icon">

                                    @if ($gambarMerchantItem)
                                        <img
                                            src="{{ \Illuminate\Support\Str::startsWith($gambarMerchantItem, ['http://', 'https://']) ? $gambarMerchantItem : asset('storage/' . ltrim($gambarMerchantItem, '/')) }}"
                                            alt="{{ $merchantItem['nama'] }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                        <span class="detail-image-fallback" style="display:none;">
                                            <i class="bi bi-basket-heart"></i>
                                        </span>
                                    @else
                                        <i class="bi bi-basket-heart"></i>
                                    @endif

                                </div>

                                <div class="detail-item-info">

                                    <strong>{{ $merchantItem['nama'] }}</strong>

                                    <span>
                                        {{ $merchantItem['jumlah'] }}
                                        {{ $merchantItem['satuan'] }}
                                        × Rp {{ number_format($merchantItem['harga'], 0, ',', '.') }}
                                    </span>

                                </div>

                                <strong class="detail-item-price">
                                    Rp {{ number_format($merchantItem['subtotal'], 0, ',', '.') }}
                                </strong>

                            </div>

                        @endforeach

                    </div>

                    {{-- BELUM DIBAYAR --}}
                    @if ($belumDibayar)

                        <div class="review-notice">
                            <i class="bi bi-info-circle"></i>
                            Ulasan belum dapat diberikan karena pesanan ini
                            belum menyelesaikan pembayaran.
                        </div>

                    {{-- SUDAH DIULAS --}}
                    @elseif ($merchant['sudah_diulas'])

                        <div class="review-notice review-notice-success">
                            <i class="bi bi-check-circle-fill"></i>
                            Kamu sudah memberikan ulasan untuk merchant ini.
                        </div>

                    {{-- FORM ULASAN --}}
                    @elseif ($merchantPerluUlasan)

                        <form
                            class="review-form"
                            action="{{ route('dampak.ulasan.store') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            data-success-url="{{ $urlBerhasil }}"
                            novalidate>

                            @csrf

                            <input type="hidden" name="order_id" value="{{ $p['id'] }}">
                            <input type="hidden" name="merchant_id" value="{{ $merchant['id'] }}">
                            <input type="hidden" name="rating" value="0" class="rating-input">

                            {{-- RATING --}}
                            <div class="review-block">

                                <h3>Bagaimana pengalaman Anda?</h3>

                                <p class="review-description">
                                    Pilih bintang sesuai pengalaman belanjamu.
                                </p>

                                <div class="star-picker" role="radiogroup" aria-label="Rating">

                                    @for ($i = 1; $i <= 5; $i++)
                                        <button
                                            type="button"
                                            class="star-btn"
                                            data-value="{{ $i }}"
                                            aria-label="{{ $i }} bintang"
                                            aria-pressed="false">
                                            ☆
                                        </button>
                                    @endfor

                                </div>

                                <span class="ulasan-ket">Beri penilaian</span>

                            </div>

                            {{-- TAG --}}
                            <div class="review-block">

                                <h3>Bagaimana kondisi pangan yang Anda terima?</h3>

                                <p class="review-description">
                                    Pilih hal yang sesuai dengan produk yang diterima.
                                </p>

                                <div class="tag-list">

                                    @foreach ($tagUlasan as $tag)
                                        <label class="tag-chip">
                                            <input type="checkbox" name="tags[]" value="{{ $tag }}">
                                            <span>{{ $tag }}</span>
                                        </label>
                                    @endforeach

                                </div>

                            </div>

                            {{-- KOMENTAR --}}
                            <div class="review-block">

                                <h3>Bagikan pengalaman Anda</h3>

                                <p class="review-description">
                                    Ceritakan kondisi produk, pengemasan,
                                    atau layanan penjual.
                                </p>

                                <div class="ulasan-kotak">

                                    <textarea
                                        name="komentar"
                                        class="review-text"
                                        rows="5"
                                        maxlength="500"
                                        placeholder="Tulis pengalamanmu di sini..."></textarea>

                                    <div class="ulasan-hitung">
                                        <span class="hitung">0</span>/500
                                    </div>

                                </div>

                            </div>

                            {{-- FOTO ULASAN --}}
                            <div class="review-block">

                                <h3>Tambahkan foto</h3>

                                <p class="review-description">
                                    Foto membantu pembeli lain melihat kondisi produk.
                                </p>

                                <label class="ulasan-foto">

                                    <i class="bi bi-camera"></i>

                                    <span>
                                        <strong>Pilih Foto</strong>
                                        <small>Maksimal 3 foto, 5 MB per foto</small>
                                    </span>

                                    <input
                                        type="file"
                                        name="fotos[]"
                                        class="foto-input"
                                        accept="image/jpeg,image/png,image/webp"
                                        multiple>

                                </label>

                                <div class="ulasan-preview"></div>

                            </div>

                            {{-- PESAN VALIDASI --}}
                            <div
                                class="ulasan-pesan"
                                role="status"
                                aria-live="polite">
                            </div>

                            {{-- TOMBOL --}}
                            <div class="review-actions">

                                <button
                                    type="button"
                                    class="btn-lewati"
                                    data-skip-review>
                                    Lewati Ulasan
                                </button>

                                <button type="submit" class="btn-kirim">
                                    <i class="bi bi-send"></i>
                                    Kirim Ulasan
                                </button>

                            </div>

                        </form>

                    {{-- BELUM MEMENUHI SYARAT --}}
                    @else

                        <div class="review-notice">
                            <i class="bi bi-info-circle"></i>
                            Ulasan dapat diberikan setelah seluruh produk
                            dari merchant ini selesai diambil dan pembayaran
                            berhasil.
                        </div>

                    @endif

                </div>

            @endforeach

            {{-- TOMBOL ORDER SUCCESS --}}
            @if ($pesananSelesai && !$adaFormUlasan && !$belumDibayar)

                <div class="detail-finish">

                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Pesanan ini telah selesai.</span>
                    </div>

                    <a href="{{ $urlBerhasil }}" class="btn-order-success">
                        Lihat Order Success
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            @elseif (!$adaFormUlasan)

                <button
                    type="button"
                    class="detail-back-bottom"
                    data-back>
                    Kembali ke Riwayat Pesanan
                </button>

            @endif

        </div>

    </section>

@endforeach