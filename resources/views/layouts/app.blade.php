
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'PANGANKU')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite('resources/js/app.js')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

    <style>

        /* =========================================
           FOOTER PANGANKU
        ========================================= */

        .panganku-footer {
            --footer-green: #44AD4C;
            --footer-cyan: #2EC5CE;
            --footer-border: rgba(255, 255, 255, 0.30);

            background: #009393;

            color: #ffffff;
            padding: 60px 7% 22px;
            margin-top: 80px;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .panganku-footer-container {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 0.8fr 1.1fr 1.3fr;
            gap: 35px;
            max-width: 1400px;
            margin: 0 auto;
            padding-bottom: 45px;
        }

        .panganku-footer-brand {
            max-width: 250px;
        }

        /* =========================================
           LOGO DAN NAMA BRAND
        ========================================= */

        /* LOGO DAN NAMA BRAND */

        .panganku-footer-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #ffffff;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .panganku-footer-logo:hover {
            color: #ffffff;
        }

        /* PANGAN - HIJAU */
        .panganku-footer-logo > span {
            color: #44AD4C;
            -webkit-text-stroke: 1.5px #ffffff;
            paint-order: stroke fill;
        }

        /* KU - CYAN */
        .panganku-footer-logo > span > span {
            color: #2EC5CE;
            -webkit-text-stroke: 1.5px #ffffff;
            paint-order: stroke fill;
        }

        .panganku-footer-logo img {
            width: 45px;
            height: 45px;
            object-fit: contain;
            flex-shrink: 0;
        }
        /* =========================================
           DESKRIPSI BRAND
        ========================================= */

        .panganku-footer-brand p {
            color: #ffffff;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 17px;
        }

        /* =========================================
           KOLOM FOOTER
        ========================================= */

        .panganku-footer-column,
        .panganku-footer-sdgs,
        .panganku-footer-about {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .panganku-footer h3 {
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
        }

        .panganku-footer h3::after {
            content: "";
            display: block;
            width: 28px;
            height: 3px;
            margin-top: 9px;
            border-radius: 10px;
            background: linear-gradient(
                90deg,
                #ffffff,
                #D9FFFF
            );
        }

        /* =========================================
           LINK
        ========================================= */

        .panganku-footer-column a {
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 13px;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .panganku-footer-column a:hover {
            color: #D9FFFF;
            transform: translateX(4px);
        }

        /* =========================================
           SDGS
        ========================================= */

        .panganku-footer-sdgs-images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .panganku-footer-sdgs-images img {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
        }

        .panganku-footer-sdgs-images img:hover {
            box-shadow: none;
        }

        /* =========================================
           TENTANG PANGANKU
        ========================================= */

        .panganku-footer-about p {
            color: #ffffff;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
        }

        /* =========================================
           FOOTER BOTTOM
        ========================================= */

        .panganku-footer-bottom {
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 22px;
            border-top: 1px solid var(--footer-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .panganku-footer-bottom p,
        .panganku-footer-bottom span {
            color: #ffffff;
            font-size: 12px;
            margin: 0;
        }

        .panganku-footer-bottom span {
            color: #ffffff;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 1100px) {
            .panganku-footer-container {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .panganku-footer {
                padding: 45px 6% 20px;
            }

            .panganku-footer-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 35px 22px;
            }

            .panganku-footer-brand {
                grid-column: 1 / -1;
                max-width: 100%;
            }

            .panganku-footer-bottom {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 420px) {
            .panganku-footer-container {
                grid-template-columns: 1fr 1fr;
                gap: 30px 15px;
            }

            .panganku-footer-sdgs,
            .panganku-footer-about {
                grid-column: 1 / -1;
            }

            .panganku-footer-sdgs-images img {
                width: 48px;
                height: 48px;
            }
        }

    </style>

    @stack('styles')
</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="panganku-footer">
        <div class="panganku-footer-container">

            <!-- BRAND -->
            <div class="panganku-footer-brand">
                <a href="{{ route('home') }}" class="panganku-footer-logo">
                    <img
                        src="{{ asset('assets/images/logo.webp') }}"
                        onerror="this.hidden=true"
                        alt="Logo PANGANKU"
                    >
                    <span>PANGAN<span>KU</span></span>
                </a>

                <p>Selamatkan pangan, ciptakan perubahan.</p>
            </div>

            <!-- JELAJAHI -->
            <div class="panganku-footer-column">
                <h3>Jelajahi</h3>
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('jelajah') }}">Jelajahi Produk</a>
                <a href="{{ route('dampak') }}">Dampak</a>
            </div>

            <!-- SOCIAL -->
            <div class="panganku-footer-column">
                <h3>Social</h3>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer">Instagram</a>
                <a href="https://www.tiktok.com/" target="_blank" rel="noopener noreferrer">TikTok</a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">Facebook</a>
            </div>

            <!-- SDGS -->
            <div class="panganku-footer-sdgs">
                <h3>Supporting SDGs</h3>

                <div class="panganku-footer-sdgs-images">
                    <img
                        src="{{ asset('assets/images/goal-02.webp') }}"
                        alt="SDG 2 - Zero Hunger"
                        width="64"
                        height="64"
                        loading="lazy"
                    >

                    <img
                        src="{{ asset('assets/images/goal-12.webp') }}"
                        alt="SDG 12 - Responsible Consumption and Production"
                        width="64"
                        height="64"
                        loading="lazy"
                    >

                    <img
                        src="{{ asset('assets/images/goal-17.webp') }}"
                        alt="SDG 17 - Partnerships for the Goals"
                        width="64"
                        height="64"
                        loading="lazy"
                    >
                </div>
            </div>

            <!-- TENTANG -->
            <div class="panganku-footer-about">
                <h3>Tentang PANGANKU</h3>

                <p>
                    Platform pangan surplus untuk mendukung konsumsi
                    yang lebih bertanggung jawab dan mengurangi
                    food waste.
                </p>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="panganku-footer-bottom">
            <p>© {{ date('Y') }} PANGANKU. All Rights Reserved.</p>
            <span>Selamatkan pangan, ciptakan perubahan.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
