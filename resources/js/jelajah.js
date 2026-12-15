
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchProduct');
    const clearSearch = document.getElementById('clearSearch');

    const gradeFilters = document.getElementById('gradeFilters');
    const categoryFilters = document.getElementById('categoryFilters');

    const locationFilter = document.getElementById('locationFilter');
    const sortFilter = document.getElementById('sortFilter');

    const resetFilters = document.getElementById('resetFilters');
    const emptyReset = document.getElementById('emptyReset');

    const productGrid = document.getElementById('productGrid');
    const productCount = document.getElementById('productCount');
    const emptyResult = document.getElementById('emptyResult');

    if (!productGrid) return;

    const products = Array.from(
        productGrid.querySelectorAll('.jelajah-product-card')
    );

    let selectedGrade = 'all';
    let selectedCategory = 'all';

    function normalizeText(value) {
        return (value || '')
            .toString()
            .toLowerCase()
            .trim();
    }

    function updateClearButton() {
        if (!searchInput || !clearSearch) return;

        clearSearch.classList.toggle(
            'show',
            searchInput.value.trim().length > 0
        );
    }

    function sortProducts(visibleProducts) {
        const sortValue = sortFilter?.value || 'urgent';

        visibleProducts.sort(function (a, b) {
            const urgencyA = Number(a.dataset.urgency || 999999);
            const urgencyB = Number(b.dataset.urgency || 999999);

            const dateA = Number(a.dataset.date || 0);
            const dateB = Number(b.dataset.date || 0);

            const gradeA = Number(a.dataset.gradeRank || 99);
            const gradeB = Number(b.dataset.gradeRank || 99);

            if (sortValue === 'urgent') {
                return urgencyA - urgencyB;
            }

            if (sortValue === 'newest') {
                return dateB - dateA;
            }

            if (sortValue === 'grade') {
                return gradeA - gradeB;
            }

            return 0;
        });

        visibleProducts.forEach(function (product) {
            productGrid.appendChild(product);
        });
    }

    function filterProducts() {
        const keyword = normalizeText(searchInput?.value);
        const selectedLocation = normalizeText(locationFilter?.value || 'all');

        const visibleProducts = [];

        products.forEach(function (product) {
            const name = normalizeText(product.dataset.name);
            const merchant = normalizeText(product.dataset.merchant);

            const grade = normalizeText(product.dataset.grade);
            const category = normalizeText(product.dataset.category);
            const location = normalizeText(product.dataset.location);

            const matchSearch =
                !keyword ||
                name.includes(keyword) ||
                merchant.includes(keyword);

            const matchGrade =
                selectedGrade === 'all' ||
                grade === normalizeText(selectedGrade);

            let matchCategory = selectedCategory === 'all';

            if (selectedCategory === 'lainnya') {
                const knownCategories = [
                    'sayuran',
                    'buah-buahan',
                    'roti-dan-pastri',
                    'makanan-siap-makan'
                ];

                matchCategory = !knownCategories.includes(category);
            } else if (selectedCategory !== 'all') {
                matchCategory = category === selectedCategory;
            }

            const matchLocation =
                selectedLocation === 'all' ||
                location === selectedLocation;

            const isVisible =
                matchSearch &&
                matchGrade &&
                matchCategory &&
                matchLocation;

            if (isVisible) {
                visibleProducts.push(product);
            } else {
                product.style.display = 'none';
            }
        });

        sortProducts(visibleProducts);

        visibleProducts.forEach(function (product) {
            product.style.display = '';
        });

        if (productCount) {
            productCount.textContent = visibleProducts.length;
        }

        if (emptyResult) {
            emptyResult.style.display =
                visibleProducts.length === 0 ? 'block' : 'none';
        }

        updateClearButton();
    }

    if (gradeFilters) {
        gradeFilters.addEventListener('click', function (event) {
            const button = event.target.closest('[data-grade]');

            if (!button) return;

            selectedGrade = button.dataset.grade;

            gradeFilters.querySelectorAll('[data-grade]')
                .forEach(function (item) {
                    item.classList.toggle(
                        'active',
                        item === button
                    );
                });

            filterProducts();
        });
    }

    if (categoryFilters) {
        categoryFilters.addEventListener('click', function (event) {
            const button = event.target.closest('[data-category]');

            if (!button) return;

            selectedCategory = button.dataset.category;

            categoryFilters.querySelectorAll('[data-category]')
                .forEach(function (item) {
                    item.classList.toggle(
                        'active',
                        item === button
                    );
                });

            filterProducts();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }

    if (clearSearch) {
        clearSearch.addEventListener('click', function () {
            if (!searchInput) return;

            searchInput.value = '';

            filterProducts();
            searchInput.focus();
        });
    }

    if (locationFilter) {
        locationFilter.addEventListener('change', filterProducts);
    }

    if (sortFilter) {
        sortFilter.addEventListener('change', filterProducts);
    }

    function resetAllFilters() {
        if (searchInput) {
            searchInput.value = '';
        }

        selectedGrade = 'all';
        selectedCategory = 'all';

        if (locationFilter) {
            locationFilter.value = 'all';
        }

        if (sortFilter) {
            sortFilter.value = 'urgent';
        }

        if (gradeFilters) {
            gradeFilters.querySelectorAll('[data-grade]')
                .forEach(function (button) {
                    button.classList.toggle(
                        'active',
                        button.dataset.grade === 'all'
                    );
                });
        }

        if (categoryFilters) {
            categoryFilters.querySelectorAll('[data-category]')
                .forEach(function (button) {
                    button.classList.toggle(
                        'active',
                        button.dataset.category === 'all'
                    );
                });
        }

        filterProducts();
    }

    if (resetFilters) {
        resetFilters.addEventListener('click', resetAllFilters);
    }

    if (emptyReset) {
        emptyReset.addEventListener('click', resetAllFilters);
    }

    filterProducts();
});
