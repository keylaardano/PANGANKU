@php
    $userLogin = auth()->user();
    $fotoProfil = $userLogin?->foto_profil;
@endphp

<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container-fluid navbar-container">

        <!-- LOGO -->
        <a class="navbar-brand logo-brand" href="{{ route('home') }}">
            <img
                src="{{ asset('assets/images/logo.webp') }}"
                alt="Logo PANGANKU"
            >

            <span class="logo-text">
                <span class="logo-pangan">PANGAN</span><span class="logo-ku">KU</span>
            </span>
        </a>

        <!-- TOGGLER MOBILE -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarPanganku"
            aria-controls="navbarPanganku"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarPanganku">

            <ul class="navbar-nav menu-navbar">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >
                        Beranda
                    </a>
                </li>

                <!-- JELAJAH -->
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('jelajah') ? 'active' : '' }}"
                        href="{{ route('jelajah') }}"
                    >
                        Jelajahi
                    </a>
                </li>

                <!-- DAMPAK -->
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('dampak') ? 'active' : '' }}"
                        href="{{ route('dampak') }}"
                    >
                        Dampak
                    </a>
                </li>

                <!-- GARIS BAWAH BERGERAK -->
                <li class="menu-indicator" aria-hidden="true"></li>

            </ul>

            <!-- BAGIAN KANAN -->
            <div class="navbar-right">

                <!-- KERANJANG -->
                <a
                    href="{{ url('/keranjang') }}"
                    class="cart-link"
                    aria-label="Keranjang"
                >
                    <i class="bi bi-cart3"></i>
                </a>

                <!-- PROFILE -->
                <a
                    href="{{ url('/profil') }}"
                    id="btnProfil"
                    class="profile-link"
                    aria-label="Buka profil"
                >
                    <div class="profile-placeholder">

                        @if ($fotoProfil)

                            <img
                                src="{{ $fotoProfil }}"
                                alt="Foto profil"
                                style="
                                    width:100%;
                                    height:100%;
                                    object-fit:cover;
                                    border-radius:50%;
                                    display:block;
                                "
                                onerror="
                                    this.onerror=null;
                                    const fallback=this.nextElementSibling;
                                    if (fallback) {
                                        fallback.hidden=false;
                                    }
                                    this.remove();
                                "
                            >

                        @endif

                        <i
                            class="bi bi-person-fill"
                            aria-hidden="true"
                            @if ($fotoProfil) hidden @endif
                        ></i>

                    </div>
                </a>

            </div>

        </div>

    </div>

</nav>


{{-- POPUP PROFIL --}}
{{-- Tidak dirender di dalam iframe embed agar tidak berulang --}}
@unless(request()->query('embed'))

<div
    id="profilPopup"
    class="profil-popup"
    aria-hidden="true"
>
    <iframe
        id="profilFrame"
        src="{{ route('profil') }}?embed=1"
        title="Profil Saya"
    ></iframe>
</div>

@endunless


<!-- SCRIPT NAVBAR -->
@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       1. ANIMASI MENU INDICATOR
    ===================================== */

    const menu = document.querySelector('.menu-navbar');

    const indicator = menu
        ? menu.querySelector('.menu-indicator')
        : null;

    if (menu && indicator) {

        function moveIndicator() {

            const activeLink = menu.querySelector('.nav-link.active');

            if (!activeLink || window.innerWidth < 992) {
                indicator.style.width = '0px';
                return;
            }

            const menuPosition = menu.getBoundingClientRect();
            const linkPosition = activeLink.getBoundingClientRect();

            indicator.style.left =
                (linkPosition.left - menuPosition.left) + 'px';

            indicator.style.width =
                linkPosition.width + 'px';
        }

        // Posisi awal sesuai halaman yang sedang dibuka
        moveIndicator();

        // Sesuaikan ketika ukuran layar berubah
        window.addEventListener('resize', moveIndicator);

        // Sesuaikan setelah navbar mobile dibuka
        const navbarCollapse = document.getElementById('navbarPanganku');

        if (navbarCollapse) {
            navbarCollapse.addEventListener(
                'shown.bs.collapse',
                moveIndicator
            );
        }
    }


    /* =====================================
       2. POPUP PROFIL
    ===================================== */

    const tombolProfil = document.getElementById('btnProfil');
    const popupProfil = document.getElementById('profilPopup');
    const frameProfil = document.getElementById('profilFrame');

    if (!tombolProfil || !popupProfil || !frameProfil) return;

    tombolProfil.addEventListener('click', function (event) {

        // Cegah pindah halaman, tampilkan popup saja
        event.preventDefault();

        popupProfil.classList.add('aktif');

        popupProfil.setAttribute('aria-hidden', 'false');

        // Tunggu sampai profil.blade.php siap menerima pesan
        if (frameProfil.dataset.siap === 'true') {

            frameProfil.contentWindow.postMessage(
                'profil-buka',
                window.location.origin
            );
        }
    });


    /* =====================================
       3. KOMUNIKASI DENGAN IFRAME PROFIL
    ===================================== */

    window.addEventListener('message', function (event) {

        if (event.origin !== window.location.origin) return;

        if (event.source !== frameProfil.contentWindow) return;


        // Profil sudah siap
        if (event.data === 'profil-siap') {

            frameProfil.dataset.siap = 'true';

            // Jika popup sudah dibuka, tampilkan panel profil
            if (popupProfil.classList.contains('aktif')) {

                frameProfil.contentWindow.postMessage(
                    'profil-buka',
                    window.location.origin
                );
            }
        }


        // Profil meminta popup ditutup
        if (event.data === 'profil-tutup') {

            popupProfil.classList.remove('aktif');

            popupProfil.setAttribute('aria-hidden', 'true');
        }

    });

});
</script>

@endpush
