
(function () {
    "use strict";

    var navbar = document.getElementById("navbar");
    var menu = document.getElementById("menuUtama");
    var menuToggle = document.getElementById("pkMenuToggle");

    var reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    // BREAKPOINT NAVBAR
    // Samakan dengan CSS: menu mobile berlaku di bawah 1200px.
    var mobileBreakpoint = 1200;

    // MENU NAVBAR
    function closeMenu() {
        if (!menuToggle || !menu) return;

        menuToggle.checked = false;
        menu.classList.remove("is-open");
        menuToggle.setAttribute("aria-expanded", "false");
    }

    function openMenu() {
        if (!menuToggle || !menu) return;

        menuToggle.checked = true;
        menu.classList.add("is-open");
        menuToggle.setAttribute("aria-expanded", "true");
    }

    function toggleMenu() {
        if (!menuToggle || !menu) return;

        if (menuToggle.checked) {
            openMenu();
        } else {
            closeMenu();
        }
    }

    if (menuToggle && menu) {
        menuToggle.setAttribute("aria-expanded", "false");

        menuToggle.addEventListener("change", toggleMenu);

        // Tutup menu setelah tautan diklik
        menu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeMenu);
        });

        // Tutup menu ketika pengguna mengeklik di luar navbar
        document.addEventListener("click", function (event) {
            if (!menuToggle.checked) return;
            if (navbar && navbar.contains(event.target)) return;

            closeMenu();
        });

        // Tutup menu menggunakan tombol Escape
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeMenu();
            }
        });

        // Tutup menu ketika kembali ke tampilan desktop
        window.addEventListener("resize", function () {
            if (window.innerWidth >= mobileBreakpoint) {
                closeMenu();
            }
        });
    }

    // EFEK NAVBAR SAAT SCROLL
    if (navbar) {
        function onScroll() {
            navbar.classList.toggle(
                "is-scrolled",
                window.scrollY > 24
            );
        }

        onScroll();

        window.addEventListener("scroll", onScroll, {
            passive: true
        });
    }

    // SMOOTH SCROLL
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        var hash = link.getAttribute("href");

        if (!hash || hash === "#") return;

        link.addEventListener("click", function (event) {
            var target;

            try {
                target = document.querySelector(hash);
            } catch (error) {
                return;
            }

            if (!target) return;

            event.preventDefault();

            closeMenu();

            var navOffset = 112;

            if (navbar) {
                navOffset =
                    navbar.getBoundingClientRect().height + 24;
            }

            var top =
                target.getBoundingClientRect().top +
                window.pageYOffset -
                navOffset;

            window.scrollTo({
                top: top > 0 ? top : 0,
                behavior: reduceMotion ? "auto" : "smooth"
            });

            if (
                window.history &&
                window.history.replaceState
            ) {
                window.history.replaceState(
                    null,
                    "",
                    hash
                );
            }
        });
    });

    // ANIMASI REVEAL
    var revealItems = document.querySelectorAll(".reveal");

    // ANIMASI BERTAHAP
    document.querySelectorAll("[data-stagger]").forEach(function (group) {
        var step = parseInt(
            group.getAttribute("data-stagger"),
            10
        );

        if (isNaN(step) || step < 0) {
            step = 90;
        }

        Array.prototype.forEach.call(
            group.children,
            function (child, index) {
                if (!child.classList.contains("reveal")) return;

                child.style.setProperty(
                    "--reveal-delay",
                    index * step + "ms"
                );
            }
        );
    });

    // NONAKTIFKAN ANIMASI JIKA PENGGUNA MEMILIH REDUCED MOTION
    if (
        reduceMotion ||
        !("IntersectionObserver" in window)
    ) {
        revealItems.forEach(function (item) {
            item.classList.add("active");
        });

        return;
    }

    document.documentElement.classList.add("js-reveal");

    var observer = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                } else {
                    entry.target.classList.remove("active");
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -8% 0px"
        }
    );

    revealItems.forEach(function (item) {
        observer.observe(item);
    });

})();
