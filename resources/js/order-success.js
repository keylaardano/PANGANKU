
document.addEventListener('DOMContentLoaded', function () {
    const checkUrl = window.orderSuccessConfig?.checkUrl;

    if (!checkUrl) {
        return;
    }

    const paymentStatus = document.getElementById('paymentStatus');
    const paymentHeading = document.getElementById('paymentHeading');
    const paymentDescription = document.getElementById('paymentDescription');
    const paymentIcon = document.getElementById('paymentIcon');
    const paymentChecking = document.getElementById('paymentChecking');
    const orderStatus = document.getElementById('orderStatus');
    const paymentTotalStatus = document.getElementById('paymentTotalStatus');
    const pickupDescription = document.getElementById('pickupDescription');

    if (
        !paymentStatus ||
        !paymentHeading ||
        !paymentDescription ||
        !paymentIcon ||
        !paymentChecking ||
        !orderStatus ||
        !paymentTotalStatus ||
        !pickupDescription
    ) {
        return;
    }

    let checking = false;
    let stopped = false;
    let timer = null;

    function stopChecking() {
        stopped = true;

        if (timer) {
            clearInterval(timer);
        }

        paymentChecking.style.display = 'none';
    }

    function showPaid() {
        paymentStatus.innerHTML = '<span class="success-status">LUNAS</span>';
        paymentTotalStatus.innerHTML = '<span class="success-status">LUNAS</span>';

        paymentHeading.textContent = 'Pembayaran Berhasil!';
        paymentDescription.textContent =
            'Pembayaran kamu sudah lunas. Terima kasih sudah berbelanja di PANGANKU.';

        paymentIcon.innerHTML = '<i class="bi bi-check-lg"></i>';

        orderStatus.textContent = 'Diproses';

        pickupDescription.textContent =
            'Pembayaran kamu sudah lunas. Silakan datang ke lokasi toko sesuai jadwal pengambilan. Tunjukkan kode pesanan kepada penjual saat mengambil produk.';

        stopChecking();
    }

    function showExpired() {
        paymentStatus.innerHTML =
            '<span class="success-status waiting-status">EXPIRED</span>';

        paymentTotalStatus.innerHTML =
            '<span class="success-status waiting-status">EXPIRED</span>';

        paymentHeading.textContent = 'Sesi Pembayaran Kedaluwarsa';

        paymentDescription.textContent =
            'Sesi pembayaran pesanan kamu sudah berakhir. Silakan buat pesanan baru jika masih ingin berbelanja.';

        paymentIcon.innerHTML = '<i class="bi bi-x-lg"></i>';

        pickupDescription.textContent =
            'Sesi pembayaran sudah kedaluwarsa. Jangan melakukan pembayaran menggunakan sesi tersebut. Silakan buat pesanan baru.';

        stopChecking();
    }

    async function checkPayment() {
        if (checking || stopped) {
            return;
        }

        checking = true;

        try {
            const response = await fetch(checkUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Gagal memeriksa pembayaran.');
            }

            const result = await response.json();

            if (result.status === 'paid') {
                showPaid();
            } else if (result.status === 'expired') {
                showExpired();
            }

        } catch (error) {
            console.error('Pengecekan pembayaran:', error);
        } finally {
            checking = false;
        }
    }

    checkPayment();

    timer = setInterval(checkPayment, 5000);
});
