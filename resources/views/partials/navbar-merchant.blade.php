<link rel="stylesheet" href="{{ asset('css/merchant/navbar.css') }}?v=reference-v4">
<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container-fluid navbar-container">

        <a class="navbar-brand logo-brand" href="{{ route('merchant.beranda') }}">
            <img
                src="{{ asset('assets/images/logo.webp') }}"
                alt="Logo PANGANKU"
            >

            <span class="logo-text">
                <span class="logo-pangan">PANGAN</span><span class="logo-ku">KU</span>
            </span>
        </a>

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

        <div class="collapse navbar-collapse" id="navbarPanganku">

            <ul class="navbar-nav menu-navbar">

                @foreach (['beranda'=>'Beranda', 'pesanan'=>'Pesanan', 'produk'=>'Produk', 'keuangan'=>'Keuangan', 'scan'=>'Scan'] as $page => $label)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('merchant.'.$page, 'merchant.'.$page.'.*') ? 'active' : '' }}" href="{{ route('merchant.'.$page) }}">{{ $label }}</a>
                </li>
                @endforeach

                <li class="menu-indicator" aria-hidden="true">
                </li>

            </ul>

            <div class="navbar-right">

                <a href="{{ route('merchant.profil') }}" class="profile-link" aria-label="Profil">
                <div class="profile-placeholder d-flex align-items-center justify-content-center" data-merchant-avatar style="overflow:hidden">
                        @if(auth('merchant')->user()?->profileImageDataUri('photo'))
                            <img src="{{ auth('merchant')->user()->profileImageDataUri('photo') }}" alt="Foto profil" style="width:100%;height:100%;object-fit:cover;border-radius:inherit" onerror="this.hidden=true;this.nextElementSibling.hidden=false">
                            <i class="bi bi-person" aria-hidden="true" hidden></i>
                        @else
                            <i class="bi bi-person" aria-hidden="true"></i>
                        @endif
                </div>
                </a>

            </div>

        </div>

    </div>

</nav>

<style>
.navbar-custom .menu-indicator{visibility:hidden;transition:none!important;}
.navbar-custom .menu-navbar.indicator-ready .menu-indicator{visibility:visible;}
.navbar-custom .menu-navbar.indicator-moving .menu-indicator{transition:left .35s ease,width .35s ease!important;}
@media(prefers-reduced-motion:reduce){.navbar-custom .menu-navbar.indicator-moving .menu-indicator{transition:none!important;}}
</style>
<script>
(() => {
    const menu = document.querySelector('.navbar-custom .menu-navbar');
    if (!menu)
        return;
    const indicator = menu.querySelector('.menu-indicator');
    const links = [...menu.querySelectorAll('.nav-link')];
    const active = menu.querySelector('.nav-link.active');
    const desktop = matchMedia('(min-width:992px)');
    let target = active;
    function align(link = active, animate = false) {
        menu.classList.toggle('indicator-moving', animate);
        if (!link || !desktop.matches || !link.offsetWidth) {
            menu.classList.remove('indicator-ready');
            return;
        }
        const a = link.getBoundingClientRect(), b = menu.getBoundingClientRect();
        indicator.style.left = (a.left - b.left) + 'px';
        indicator.style.width = a.width + 'px';
        menu.classList.add('indicator-ready');
    }
    align();
    requestAnimationFrame(() => align(target));
    if (document.fonts)
        document.fonts.ready.then(() => align(target));
    window.addEventListener('resize', () => align(target), { passive: true });
    if (window.ResizeObserver) {
        const observer = new ResizeObserver(() => align(target));
        observer.observe(menu);
        links.forEach(el => observer.observe(el));
    }
    links.forEach(link => {
        link.addEventListener('pointerenter', () => {
            target = link;
            align(link, true);
        });
        link.addEventListener('focus', () => {
            target = link;
            align(link, true);
        });
        link.addEventListener('click', () => {
            target = link;
            align(link, true);
        });
    });
    menu.addEventListener('pointerleave', () => {
        target = active;
        align(active, true);
    });
    menu.addEventListener('focusout', e => {
        if (!menu.contains(e.relatedTarget)) {
            target = active;
            align(active, true);
        }
    });
    window.addEventListener('pageshow', () => {
        target = active;
        align();
    });
})();
</script>