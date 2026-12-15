
document.addEventListener('DOMContentLoaded', function () {
    const pilihSemua = document.getElementById('pilihSemua');
    const daftarItem = document.querySelectorAll('.keranjang-item');

    const totalProdukElement = document.getElementById('totalProduk');
    const totalHargaElement = document.getElementById('totalHarga');
    const totalPembayaranElement = document.getElementById('totalPembayaran');
    const checkoutButton = document.getElementById('checkoutButton');

    daftarItem.forEach(item => {
        const checkbox = item.querySelector('.pilih-produk');

        if (checkbox && !checkbox.disabled) {
            checkbox.checked = false;
        }
    });

    if (pilihSemua) {
        pilihSemua.checked = false;
        pilihSemua.indeterminate = false;
    }

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    function hitungTotal() {
        let totalHarga = 0;
        let totalProduk = 0;

        const daftarCheckbox = document.querySelectorAll('.pilih-produk');

        daftarItem.forEach(item => {
            const checkbox = item.querySelector('.pilih-produk');
            const input = item.querySelector('.jumlah-produk');
            const subtotalElement = item.querySelector('.subtotal');

            if (!checkbox || !input || !subtotalElement) return;

            const harga = Number(item.dataset.harga);
            const jumlah = Number(input.value);
            const subtotal = harga * jumlah;

            subtotalElement.textContent = formatRupiah(subtotal);

            if (checkbox.checked && !checkbox.disabled) {
                totalHarga += subtotal;
                totalProduk += jumlah;
            }
        });

        if (totalProdukElement) {
            totalProdukElement.textContent =
                Number(totalProduk.toFixed(2)).toLocaleString('id-ID');
        }

        if (totalHargaElement) {
            totalHargaElement.textContent = formatRupiah(totalHarga);
        }

        if (totalPembayaranElement) {
            totalPembayaranElement.textContent = formatRupiah(totalHarga);
        }

        if (pilihSemua) {
            const checkboxAktif = [...daftarCheckbox].filter(
                checkbox => !checkbox.disabled
            );

            pilihSemua.checked =
                checkboxAktif.length > 0 &&
                checkboxAktif.every(checkbox => checkbox.checked);

            pilihSemua.indeterminate =
                checkboxAktif.some(checkbox => checkbox.checked) &&
                !pilihSemua.checked;

            pilihSemua.disabled = checkboxAktif.length === 0;
        }

        if (checkoutButton) {
            checkoutButton.disabled = totalProduk <= 0;
        }
    }

    function simpanJumlah(form) {
        if (!form) return;

        const input = form.querySelector('.jumlah-produk');
        const item = form.closest('.keranjang-item');

        if (!input || !item) return;

        const jumlah = Number(input.value);
        const stok = Number(item.dataset.stok);

        if (!Number.isFinite(jumlah) || jumlah < 0.01) {
            alert('Jumlah minimal pembelian adalah 0,01.');
            return false;
        }

        if (jumlah > stok) {
            alert('Jumlah melebihi stok yang tersedia.');
            input.value = stok;
            hitungTotal();
            return false;
        }

        form.requestSubmit();
        return true;
    }

    daftarItem.forEach(item => {
        const tombolKurang = item.querySelector('.kurang');
        const tombolTambah = item.querySelector('.tambah');
        const jumlahInput = item.querySelector('.jumlah-produk');
        const checkbox = item.querySelector('.pilih-produk');
        const form = item.querySelector('.quantity-update-form');

        if (!jumlahInput || !form) return;

        const minimum = Number(jumlahInput.min) || 0.01;
        const maksimum = Number(jumlahInput.max) || Number(item.dataset.stok);
        const step = Number(jumlahInput.step) || 0.01;

        tombolKurang?.addEventListener('click', function () {
            const jumlah = Number(jumlahInput.value);
            const jumlahBaru = Math.max(minimum, jumlah - step);

            if (jumlahBaru < jumlah) {
                jumlahInput.value = jumlahBaru.toFixed(2);
                simpanJumlah(form);
            }
        });

        tombolTambah?.addEventListener('click', function () {
            const jumlah = Number(jumlahInput.value);
            const jumlahBaru = Math.min(maksimum, jumlah + step);

            if (jumlahBaru > jumlah) {
                jumlahInput.value = jumlahBaru.toFixed(2);
                simpanJumlah(form);
            }
        });

        jumlahInput.addEventListener('change', function () {
            simpanJumlah(form);
        });

        checkbox?.addEventListener('change', hitungTotal);
    });

    if (pilihSemua) {
        pilihSemua.addEventListener('change', function () {
            document.querySelectorAll('.pilih-produk').forEach(checkbox => {
                if (!checkbox.disabled) {
                    checkbox.checked = pilihSemua.checked;
                }
            });

            hitungTotal();
        });
    }

    document.querySelectorAll('.hapus-produk-form').forEach(form => {
        form.addEventListener('submit', function (event) {
            const konfirmasi = confirm(
                'Yakin ingin menghapus produk ini dari keranjang?'
            );

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });

    if (checkoutButton) {
        checkoutButton.addEventListener('click', function () {
            const selectedItems = document.querySelectorAll(
                '.pilih-produk:checked:not(:disabled)'
            );

            if (selectedItems.length === 0) {
                alert('Pilih minimal satu produk untuk checkout.');
                return;
            }

            const csrf = document.querySelector(
                'meta[name="csrf-token"]'
            );

            if (!csrf) {
                alert('Token keamanan tidak ditemukan. Silakan muat ulang halaman.');
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/checkout';

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = csrf.content;

            form.appendChild(token);

            selectedItems.forEach(function (checkbox) {
                const item = checkbox.closest('.keranjang-item');
                const itemId = checkbox.dataset.id || item?.dataset.id;

                if (!itemId) return;

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'items[]';
                input.value = itemId;

                form.appendChild(input);
            });

            if (form.querySelectorAll('input[name="items[]"]').length === 0) {
                alert('ID produk keranjang tidak ditemukan.');
                return;
            }

            document.body.appendChild(form);
            form.submit();
        });
    }

    hitungTotal();
});
