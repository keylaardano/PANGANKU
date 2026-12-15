
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // 1. CATEGORY FILTER
    // =========================================

    const categoryButtons = document.querySelectorAll('.category-card');
    const productCards = document.querySelectorAll('.product-card');
    const emptyResult = document.getElementById('emptyResult');
    const resetButton = document.getElementById('resetSearch');

    let activeCategory = 'all';

    function filterProducts() {
        let visibleCount = 0;

        productCards.forEach(function (card) {
            const productCategory = card.dataset.category || '';

            const matchesCategory =
                activeCategory === 'all' ||
                productCategory === activeCategory;

            card.style.display = matchesCategory ? '' : 'none';

            if (matchesCategory) {
                visibleCount++;
            }
        });

        if (emptyResult) {
            emptyResult.hidden = visibleCount !== 0;
        }
    }

    // Klik kategori
    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            categoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            activeCategory = button.dataset.category || 'all';

            filterProducts();

            // Scroll menuju daftar produk
            const productSection = document.getElementById('produk');

            if (productSection) {
                productSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Tombol reset kategori
    if (resetButton) {
        resetButton.addEventListener('click', function () {

            activeCategory = 'all';

            categoryButtons.forEach(function (button) {
                button.classList.remove('active');
            });

            filterProducts();
        });
    }


    // =========================================
    // 2. WISHLIST BUTTON
    // =========================================

    const wishlistButtons = document.querySelectorAll('.wishlist-button');

    wishlistButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            button.classList.toggle('liked');

            const icon = button.querySelector('i');

            if (!icon) return;

            if (button.classList.contains('liked')) {

                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');

                button.setAttribute(
                    'aria-label',
                    'Hapus dari favorit'
                );

            } else {

                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');

                button.setAttribute(
                    'aria-label',
                    'Tambahkan ke favorit'
                );
            }
        });
    });

});
