
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#006D3B">

    <title>PANGANKU — Pangan Berlebih Bukan Berarti Harus Terbuang</title>

    <meta name="description" content="PANGANKU menghubungkan lapak pangan berlebih, masyarakat, dan pengepul dalam satu platform agar surplus makanan tidak berakhir menjadi sampah makanan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>

<body>

    <nav class="navbar-custom" id="navbar">
        <div class="navbar-container">

            <a class="logo-brand" href="#beranda" aria-label="PANGANKU beranda">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo PANGANKU">

                <span class="logo-text">
                    <span class="logo-pangan">PANGAN</span>
                    <span class="logo-ku">KU</span>
                </span>
            </a>

            <input
                type="checkbox"
                id="pkMenuToggle"
                class="nav-toggle-input"
                aria-controls="menuUtama"
                aria-label="Buka menu"
            >

            <label for="pkMenuToggle" class="navbar-toggler" aria-hidden="true">
                <i class="bi bi-list icon-open"></i>
                <i class="bi bi-x-lg icon-close"></i>
            </label>

            <div class="navbar-collapse" id="menuUtama">

                <ul class="menu-navbar">
                    <li class="nav-item">
                        <a href="#beranda" class="nav-link">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a href="#tentang" class="nav-link">Tentang Kami</a>
                    </li>

                    <li class="nav-item">
                        <a href="#kategori" class="nav-link">Kategori Pangan</a>
                    </li>

                    <li class="nav-item">
                        <a href="#grade" class="nav-link">Klasifikasi Grade</a>
                    </li>

                    <li class="nav-item">
                        <a href="#fitur" class="nav-link">Fitur</a>
                    </li>

                    <li class="nav-item">
                        <a href="#cara-kerja" class="nav-link">Cara Kerja</a>
                    </li>
                </ul>

                <div class="navbar-right">

                   

                    <a href="{{ url('/register?role=pembeli') }}" class="btn-auth btn-auth--outline">
                        Daftar Pembeli
                    </a>

                    a
                    <a href="{{ url('/register?role=penjual') }}" class="btn-auth">
                        Daftar Penjual
                    </a>

                </div>

            </div>
        </div>
    </nav>

    <main>

        <section class="hero" id="beranda">

            <div class="hero__decor" aria-hidden="true">

                <svg class="hero__leaf hero__leaf--a" viewBox="0 0 40 40" fill="none" focusable="false">
                    <path d="M34 4C18 5 6 15 6 28c0 3 .8 5.4 2 7 13-1 22.4-8 25.4-17C34.7 14 34.4 9 34 4Z" fill="currentColor"/>
                    <path d="M24 19c-4.6 3.4-8.2 7.4-10.6 12.4" stroke="#fafbf8" stroke-width="1.4" stroke-linecap="round"/>
                </svg>

                <svg class="hero__leaf hero__leaf--b" viewBox="0 0 40 40" fill="none" focusable="false">
                    <path d="M6 36C4 22 11 9 30 4c3 11 1 21-8 26-5 3-10 5-16 6Z" fill="currentColor"/>
                    <path d="M12 30c4-6 9-11 15-15" stroke="#fafbf8" stroke-width="1.4" stroke-linecap="round"/>
                </svg>

            </div>

            <div class="pk-shell hero__inner">

                <h1 class="hero__title reveal">
                    <span class="hero__line">Pangan Berlebih</span>
                    <span class="hero__line">Bukan Berarti</span>
                    <span class="hero__line hero__line--accent">Harus Terbuang!</span>
                </h1>

                <p class="hero__text reveal">
                    PANGANKU menghubungkan lapak pangan berlebih, masyarakat, dan pengepul
                    dalam satu platform agar surplus makanan tidak berakhir menjadi sampah makanan.
                </p>

                <div class="hero__stage">

                    <figure class="hero__photo reveal reveal--img">
                        <span class="hero__blob" aria-hidden="true"></span>

                        <img
                            src="{{ asset('assets/images/hero-keranjang.webp') }}"
                            alt="Keranjang kayu berisi aneka sayuran dan buah segar"
                            width="1184"
                            height="880"
                        >
                    </figure>

                    <article class="hero-card hero-card--waste">
                        <span class="hero-card__icon">
                            <i class="bi bi-recycle" aria-hidden="true"></i>
                        </span>

                        <div class="hero-card__copy">
                            <h2 class="hero-card__title">
                                Mengurangi<br>Food Waste
                            </h2>
                            <p class="hero-card__tag">Surplus terselamatkan</p>
                        </div>
                    </article>

                    <article class="hero-card hero-card--access">
                        <span class="hero-card__icon">
                            <i class="bi bi-basket" aria-hidden="true"></i>
                        </span>

                        <div class="hero-card__copy">
                            <h2 class="hero-card__title">Akses Pangan Terjangkau</h2>
                            <p class="hero-card__tag">Harga lebih rendah</p>
                        </div>
                    </article>

                    <article class="hero-card hero-card--dist">
                        <span class="hero-card__icon">
                            <i class="bi bi-truck" aria-hidden="true"></i>
                        </span>

                        <div class="hero-card__copy">
                            <h2 class="hero-card__title">Distribusi Pangan Berkelanjutan</h2>
                            <p class="hero-card__tag">Dari lapak hingga pengepul</p>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <section class="section" id="tentang">
            <div class="pk-shell">
                <div class="split">

                    <div class="split__media">
                        <figure class="photo about__photo reveal reveal--img">
                            <img
                                src="{{ asset('assets/images/petani.webp') }}"
                                alt="Lapak pangan tradisional dengan hasil panen segar"
                                width="1184"
                                height="880"
                                loading="lazy"
                            >
                        </figure>

                        <div class="float-card float-card--stat reveal">
                            <strong>4 kategori</strong>
                            <small>Sayur, buah, roti, dan bahan pangan lainnya</small>
                        </div>
                    </div>

                    <div class="split__copy">

                        <span class="eyebrow reveal">Tentang Kami</span>

                        <h2 class="section-title reveal">Apa Itu PANGANKU?</h2>

                        <p class="about-claim reveal">
                            Satu Masalah,<br>Dua Kondisi yang Berbeda.
                        </p>

                        <p class="copy reveal">
                            PANGANKU hadir untuk menjembatani dua kondisi yang sama-sama nyata di lapangan:
                            satu pihak kelebihan pangan, pihak lain kesulitan mengakses pangan layak.
                        </p>

                        <ul class="check-list reveal" id="masalah-pangan">
                            <li>
                                <span>
                                    <strong>Surplus Pangan</strong> —
                                    Penjual/pelaku usaha punya stok berlebih yang tidak terserap pasar
                                    dan berisiko menjadi sampah makanan.
                                </span>
                            </li>

                            <li>
                                <span>
                                    <strong>Akses Pangan</strong> —
                                    Masyarakat dan pengepul membutuhkan akses pangan lebih murah
                                    dan layak konsumsi.
                                </span>
                            </li>
                        </ul>

                        <p class="about-note reveal">
                            PANGANKU hadir untuk menjembatani keduanya.
                        </p>

                    </div>
                </div>
            </div>
        </section>

        <section class="section section--soft" id="kategori">
            <div class="pk-shell">

                <div class="section-head--center">
                    <span class="eyebrow reveal">Kategori Pangan</span>

                    <h2 class="section-title reveal">
                        Temukan Pangan Sesuai Kebutuhan Anda.
                    </h2>

                    <p class="section-lead reveal">
                        Dari kios pasar hingga kafe lokal, kami menyediakan kategori yang relevan.
                    </p>
                </div>

                <div class="category-grid">

                    <article class="category-card reveal">
                        <div class="category-card__media">
                            <img src="{{ asset('assets/images/kategori-sayur.webp') }}" alt="Aneka sayuran hijau segar" width="1024" height="1024" loading="lazy">
                        </div>
                        <div class="category-card__body">
                            <h3>Sayur</h3>
                            <p>Sayuran segar dengan kualitas yang layak dan terjangkau.</p>
                        </div>
                    </article>

                    <article class="category-card reveal">
                        <div class="category-card__media">
                            <img src="{{ asset('assets/images/kategori-buah.webp') }}" alt="Aneka buah segar berwarna cerah" width="1024" height="1024" loading="lazy">
                        </div>
                        <div class="category-card__body">
                            <h3>Buah</h3>
                            <p>Buah berkualitas dengan potongan harga yang menarik.</p>
                        </div>
                    </article>

                    <article class="category-card reveal">
                        <div class="category-card__media">
                            <img src="{{ asset('assets/images/kategori-roti.webp') }}" alt="Roti dan produk bakeri di atas meja" width="1024" height="1024" loading="lazy">
                        </div>
                        <div class="category-card__body">
                            <h3>Roti</h3>
                            <p>Roti dan produk bakery yang siap diselamatkan.</p>
                        </div>
                    </article>

                    <article class="category-card reveal">
                        <div class="category-card__media">
                            <img src="{{ asset('assets/images/kategori-lainnya.webp') }}" alt="Bahan pangan pokok seperti telur, beras, dan kacang-kacangan" width="1024" height="1024" loading="lazy">
                        </div>
                        <div class="category-card__body">
                            <h3>Bahan Pangan Lainnya</h3>
                            <p>Produk lain yang masih layak konsumsi.</p>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <section class="section grades" id="grade">
            <div class="pk-shell">

                <div class="grades__head">
                    <div>
                        <span class="eyebrow reveal">Grade Kelayakan</span>
                        <h2 class="section-title reveal">
                            Setiap Pangan Punya Kesempatan untuk Dimanfaatkan.
                        </h2>
                    </div>

                    <p class="section-lead reveal">
                        Skala A–E: dari yang layak dijual hingga yang tidak layak dikonsumsi.
                    </p>
                </div>

                <div class="grade-grid">

                    <article class="grade-card grade-card--a reveal">
                        <div class="grade-card__top">
                            <span class="grade-card__letter">A</span>
                            <span class="grade-card__badge">Sangat Baik</span>
                        </div>
                        <p>Layak dijual.</p>
                        <div class="grade-card__bar"><span style="--level: 100%"></span></div>
                    </article>

                    <article class="grade-card grade-card--b reveal">
                        <div class="grade-card__top">
                            <span class="grade-card__letter">B</span>
                            <span class="grade-card__badge">Baik</span>
                        </div>
                        <p>Masih layak.</p>
                        <div class="grade-card__bar"><span style="--level: 82%"></span></div>
                    </article>

                    <article class="grade-card grade-card--c reveal">
                        <div class="grade-card__top">
                            <span class="grade-card__letter">C</span>
                            <span class="grade-card__badge">Layak Terbatas</span>
                        </div>
                        <p>Cocok untuk olahan.</p>
                        <div class="grade-card__bar"><span style="--level: 62%"></span></div>
                    </article>

                    <article class="grade-card grade-card--d reveal">
                        <div class="grade-card__top">
                            <span class="grade-card__letter">D</span>
                            <span class="grade-card__badge">Hampir Lewat</span>
                        </div>
                        <p>Harga lebih rendah.</p>
                        <div class="grade-card__bar"><span style="--level: 42%"></span></div>
                    </article>

                    <article class="grade-card grade-card--e reveal">
                        <div class="grade-card__top">
                            <span class="grade-card__letter">E</span>
                            <span class="grade-card__badge">Tidak Layak</span>
                        </div>
                        <p>Tidak layak dikonsumsi.</p>
                        <div class="grade-card__bar"><span style="--level: 18%"></span></div>
                    </article>

                </div>

                <p class="grades__note reveal">
                    <i class="bi bi-info-circle"></i>
                    Grade dinilai dari kondisi visual produk, bukan dari jenis pangannya.
                </p>

            </div>
        </section>

        <section class="section" id="fitur">
            <div class="pk-shell">
                <div class="split">

                    <div class="split__copy">

                        <span class="eyebrow reveal">Teknologi</span>

                        <h2 class="section-title reveal">
                            Teknologi Cerdas untuk Menyelamatkan Pangan.
                        </h2>

                        <p class="ai__subtitle reveal">
                            <i class="bi bi-stars"></i> AI Food Quality Scanner
                        </p>

                        <p class="copy reveal">
                            Teknologi cerdas di balik setiap penyelamatan pangan.
                        </p>

                        <ul class="ai__list reveal">
                            <li>
                                <i class="bi bi-check2-circle"></i>
                                <span>
                                    <strong>AI Food Quality Scanner</strong> —
                                    Analisis visual cepat untuk menilai kelayakan produk.
                                </span>
                            </li>

                            <li>
                                <i class="bi bi-check2-circle"></i>
                                <span>
                                    <strong>Food Rescue Timer</strong> —
                                    Notifikasi waktu untuk mendorong penjualan sebelum kedaluwarsa.
                                </span>
                            </li>

                            <li>
                                <i class="bi bi-check2-circle"></i>
                                <span>
                                    <strong>Audit Jual Pangan</strong> —
                                    Pemantauan penjualan dan dampak penyelamatan pangan secara transparan.
                                </span>
                            </li>

                            <li>
                                <i class="bi bi-check2-circle"></i>
                                <span>
                                    <strong>Manajemen Checkout dan Ambil</strong> —
                                    Proses order, pembayaran, dan pengambilan yang mudah.
                                </span>
                            </li>
                        </ul>

                        <p class="ai__note reveal">
                            Setiap fitur mengikuti satu alur yang sama:
                            dari unggah produk sampai pangan diambil pembeli.
                        </p>

                    </div>

                    <div class="split__media ai__media reveal reveal--img">

                        <div class="phone">
                            <span class="phone__notch" aria-hidden="true"></span>

                            <div class="phone__screen">
                                <img
                                    src="{{ asset('assets/images/ai-scan-wortel.webp') }}"
                                    alt="Pratinjau pemindaian AI terhadap foto wortel segar"
                                    width="752"
                                    height="1392"
                                    loading="lazy"
                                >

                                <span class="scan-frame" aria-hidden="true">
                                    <b></b><b></b><b></b><b></b>
                                </span>

                                <span class="scan-line" aria-hidden="true"></span>

                                <div class="scan-result">
                                    <span class="scan-result__icon">
                                        <i class="bi bi-check-lg"></i>
                                    </span>
                                    <div>
                                        <strong>Grade A</strong>
                                        <small>Warna cerah, permukaan mulus</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span class="ai__chip ai__chip--gemini">
                            <i class="bi bi-stars"></i> AI Food Quality Scanner
                        </span>

                        <span class="ai__chip ai__chip--foto">
                            <i class="bi bi-camera"></i> Foto produk
                        </span>

                    </div>
                </div>
            </div>
        </section>

        <section class="section section--soft" id="cara-kerja">
            <div class="pk-shell">

                <div class="section-head--center">
                    <span class="eyebrow reveal">Cara Kerja</span>

                    <h2 class="section-title reveal">
                        Dari Surplus Menjadi Manfaat.
                    </h2>

                    <p class="section-lead reveal">
                        Dari surplus yang tak terjual hingga sampai ke piring —
                        ini alur <strong>PANGANKU</strong> menyelamatkan pangan.
                    </p>
                </div>

                <div class="steps">

                    <article class="step reveal">
                        <span class="step__no">1</span>
                        <span class="step__icon"><i class="bi bi-shop"></i></span>
                        <h3>Daftarkan Lapak</h3>
                        <p>Masuk ke PANGANKU, lengkapi profil lapak, dan mulai unggah produkmu.</p>
                    </article>

                    <article class="step reveal">
                        <span class="step__no">2</span>
                        <span class="step__icon"><i class="bi bi-cloud-arrow-up"></i></span>
                        <h3>Unggah Produk</h3>
                        <p>Tambah produk berlebih dengan foto, jumlah, harga, dan waktu kedaluwarsa.</p>
                    </article>

                    <article class="step reveal">
                        <span class="step__no">3</span>
                        <span class="step__icon"><i class="bi bi-patch-check"></i></span>
                        <h3>Verifikasi</h3>
                        <p>Sistem memverifikasi kelayakan produk sebelum ditampilkan ke publik.</p>
                    </article>

                    <article class="step reveal">
                        <span class="step__no">4</span>
                        <span class="step__icon"><i class="bi bi-grid"></i></span>
                        <h3>Tampil di Platform</h3>
                        <p>Produk muncul di halaman penemuan untuk dilihat pembeli.</p>
                    </article>

                    <article class="step reveal">
                        <span class="step__no">5</span>
                        <span class="step__icon"><i class="bi bi-bag-check"></i></span>
                        <h3>Pesan Produk</h3>
                        <p>Pembeli memesan langsung melalui platform, konfirmasi instan.</p>
                    </article>

                    <article class="step reveal">
                        <span class="step__no">6</span>
                        <span class="step__icon"><i class="bi bi-hand-thumbs-up"></i></span>
                        <h3>Bagikan / Ambil</h3>
                        <p>Pangan terselamatkan. Pembeli ambil di lapak atau atur pengiriman.</p>
                    </article>

                </div>
            </div>
        </section>

        <section class="cta" id="faq">
            <div class="pk-shell">

                <div class="cta-box reveal">

                    <div class="cta-box__copy">

                        <h2>Bersama Mewujudkan Pangan Berkelanjutan.</h2>

                        <p>
                            Kurangi pemborosan pangan dan ciptakan dampak nyata.
                        </p>

                        <div class="cta-box__actions">

                            <a
                                href="{{ url('/register?role=pembeli') }}"
                                class="btn-auth btn-auth--lg"
                            >
                                Daftar sebagai Pembeli
                            </a>

                            <a
                                href="{{ url('/register?role=penjual') }}"
                                class="btn-auth btn-auth--lg"
                            >
                                Daftar sebagai Penjual
                            </a>

                        </div>
                    </div>

                    <div class="cta-box__media">
                        <img
                            src="{{ asset('assets/images/hero-keranjang.webp') }}"
                            alt="Peti berisi tomat segar dan daun hijau"
                            width="1184"
                            height="880"
                            loading="lazy"
                        >
                    </div>

                </div>
            </div>
        </section>

    </main>

    <footer class="pk-footer">
        <div class="pk-shell">

            <div class="pk-footer__grid">

                <div class="pk-footer__brand reveal">

                    <a class="pk-brand" href="#beranda" aria-label="PANGANKU beranda">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo PANGANKU">

                        <span>
                            <span class="pangan">PANGAN</span>
                            <span class="ku">KU</span>
                        </span>
                    </a>

                    <p class="pk-footer__tagline">
                        Selamatkan Pangan, Jaga Keseimbangan Alam.
                    </p>

                    <p class="pk-footer__desc">
                        PANGANKU menghubungkan lapak pangan berlebih, masyarakat,
                        dan pengepul agar surplus makanan tidak berakhir menjadi sampah makanan.
                    </p>

                </div>

                <div class="pk-footer__col reveal">
                    <h4>Platform</h4>

                    <ul>
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                        <li><a href="#kategori">Kategori Pangan</a></li>
                        <li><a href="#grade">Klasifikasi Grade</a></li>
                        <li><a href="#fitur">Fitur</a></li>
                        <li><a href="#cara-kerja">Cara Kerja</a></li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <span>
                    © {{ date('Y') }} PANGANKU. Seluruh Hak Cipta.
                </span>
            </div>

        </div>
    </footer>

    <script src="{{ asset('js/landing.js') }}"></script>

</body>
</html>
