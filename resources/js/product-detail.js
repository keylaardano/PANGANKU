
document.addEventListener('DOMContentLoaded', function () {
    const mainImage = document.getElementById('mainProductImage');
    const thumbnails = document.querySelectorAll('.detail-thumbnail');

    thumbnails.forEach(button => {
        button.addEventListener('click', function () {
            if (!mainImage) return;

            const imageUrl = this.dataset.image;

            if (imageUrl) {
                mainImage.src = imageUrl;
            }

            thumbnails.forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');
        });
    });

    const quantityInput = document.getElementById('productQuantity');
    const minusButton = document.getElementById('quantityMinus');
    const plusButton = document.getElementById('quantityPlus');

    if (quantityInput) {
        const minimum = Number(quantityInput.min) || 0.01;
        const maximum = Number(quantityInput.max) ||
            Number(quantityInput.dataset.stock) || 0;
        const step = Number(quantityInput.step) || 0.01;

        function updateQuantity(value) {
            let quantity = Number(value);

            if (!Number.isFinite(quantity)) {
                quantity = minimum;
            }

            quantity = Math.max(minimum, Math.min(quantity, maximum));

            quantityInput.value = Number(quantity.toFixed(2));
        }

        minusButton?.addEventListener('click', function () {
            updateQuantity(Number(quantityInput.value) - step);
        });

        plusButton?.addEventListener('click', function () {
            updateQuantity(Number(quantityInput.value) + step);
        });

        quantityInput.addEventListener('change', function () {
            updateQuantity(quantityInput.value);
        });

        quantityInput.addEventListener('blur', function () {
            updateQuantity(quantityInput.value);
        });
    }
});
