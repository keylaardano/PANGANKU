
(function () {
    'use strict';

    function initDampak() {
        const halamanRiwayat = document.querySelector('.dampak-section');
        const halamanDetail = document.querySelectorAll('[data-order-page]');

        // =========================================
        // TOGGLE RIWAYAT
        // =========================================

        const toggle = document.getElementById('toggleRiwayat');
        const list = document.getElementById('riwayatList');

        if (toggle && list) {
            toggle.addEventListener('click', function () {
                const open = list.classList.toggle('is-open');

                toggle.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', String(open));

                const label = document.getElementById('toggleLabel');

                if (label) {
                    label.textContent = open
                        ? 'Lebih sedikit'
                        : 'Lihat semua';
                }
            });
        }

        // =========================================
        // BUKA DETAIL PESANAN
        // =========================================

        function bukaDetail(id, tambahHistory = true) {
            const detail = document.getElementById(
                'detail-pesanan-' + id
            );

            if (!detail || !halamanRiwayat) return;

            halamanRiwayat.hidden = true;

            halamanDetail.forEach(function (halaman) {
                halaman.hidden = halaman !== detail;
            });

            if (tambahHistory) {
                history.pushState(
                    { halaman: 'detail', id: id },
                    '',
                    '#pesanan-' + id
                );
            }

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        function kembaliRiwayat(perbaruiHistory = true) {
            halamanDetail.forEach(function (halaman) {
                halaman.hidden = true;
            });

            if (halamanRiwayat) {
                halamanRiwayat.hidden = false;
            }

            if (
                perbaruiHistory &&
                location.hash.startsWith('#pesanan-')
            ) {
                history.replaceState(
                    { halaman: 'riwayat' },
                    '',
                    location.pathname + location.search
                );
            }

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        document.querySelectorAll('.order-card[data-detail]')
            .forEach(function (card) {
                card.addEventListener('click', function () {
                    bukaDetail(card.dataset.detail);
                });
            });

        document.querySelectorAll('[data-back]')
            .forEach(function (button) {
                button.addEventListener('click', function () {
                    kembaliRiwayat();
                });
            });

        window.addEventListener('popstate', function () {
            if (location.hash.startsWith('#pesanan-')) {
                const id = location.hash.replace('#pesanan-', '');
                bukaDetail(id, false);
            } else {
                kembaliRiwayat(false);
            }
        });

        if (location.hash.startsWith('#pesanan-')) {
            const id = location.hash.replace('#pesanan-', '');
            bukaDetail(id, false);
        }

        // =========================================
        // ALUR ULASAN PER MERCHANT
        // =========================================

        document.querySelectorAll('[data-order-page]')
            .forEach(function (page) {

                const forms = Array.from(
                    page.querySelectorAll('.review-form')
                );

                if (!forms.length) return;

                // Ambil section merchant yang memiliki formulir.
                const sections = forms.map(function (form) {
                    return form.closest('[data-review-section]');
                });

                // Tampilkan satu formulir dalam satu waktu.
                sections.forEach(function (section, index) {
                    if (section) {
                        section.hidden = index !== 0;
                    }
                });

                async function lanjutMerchant(form, status) {
                    const index = forms.indexOf(form);
                    const section = sections[index];

                    if (section) {
                        form.hidden = true;

                        const notice = document.createElement('div');
                        notice.className = status === 'berhasil'
                            ? 'review-notice review-notice-success'
                            : 'review-notice';

                        const icon = document.createElement('i');
                        icon.className = status === 'berhasil'
                            ? 'bi bi-check-circle-fill'
                            : 'bi bi-skip-forward-circle';

                        const text = document.createElement('span');
                        text.textContent = status === 'berhasil'
                            ? 'Ulasan berhasil dikirim. Terima kasih atas kontribusimu!'
                            : 'Ulasan merchant ini dilewati.';

                        notice.appendChild(icon);
                        notice.appendChild(text);

                        section.appendChild(notice);
                    }

                    // Cari merchant berikutnya yang belum diproses.
                    const berikutnya = forms[index + 1];

                    if (berikutnya) {
                        const nextSection = sections[index + 1];

                        if (nextSection) {
                            nextSection.hidden = false;

                            window.scrollTo({
                                top: nextSection.getBoundingClientRect().top +
                                    window.scrollY - 100,
                                behavior: 'smooth'
                            });
                        }

                        return;
                    }

                    // Semua merchant selesai atau dilewati.
                    const successUrl = form.dataset.successUrl;

                    if (successUrl) {
                        window.location.href = successUrl;
                    }
                }

                // =================================
                // SETIAP FORMULIR MERCHANT
                // =================================

                forms.forEach(function (form) {
                    const ratingInput = form.querySelector('.rating-input');
                    const stars = form.querySelectorAll('.star-btn');
                    const pesan = form.querySelector('.ulasan-pesan');
                    const fotoInput = form.querySelector('.foto-input');
                    const preview = form.querySelector('.ulasan-preview');
                    const tombol = form.querySelector('.btn-kirim');
                    const textarea = form.querySelector('.review-text');
                    const hitung = form.querySelector('.hitung');
                    const skipButton = form.querySelector('[data-skip-review]');

                    let objectUrls = [];

                    function tampilPesan(teks, sukses = false) {
                        if (!pesan) return;

                        pesan.textContent = teks;
                        pesan.classList.toggle('sukses', sukses);
                        pesan.classList.toggle('error', !sukses);
                    }

                    // RATING BINTANG
                    stars.forEach(function (button) {
                        button.addEventListener('click', function () {
                            const nilai = Number(button.dataset.value);

                            if (nilai < 1 || nilai > 5) return;

                            ratingInput.value = nilai;

                            stars.forEach(function (star) {
                                const aktif =
                                    Number(star.dataset.value) <= nilai;

                                star.classList.toggle('aktif', aktif);
                                star.textContent = aktif ? '★' : '☆';

                                star.setAttribute(
                                    'aria-pressed',
                                    String(
                                        Number(star.dataset.value) === nilai
                                    )
                                );
                            });

                            tampilPesan('');
                        });
                    });

                    // HITUNG KARAKTER
                    if (textarea && hitung) {
                        hitung.textContent = textarea.value.length;

                        textarea.addEventListener('input', function () {
                            hitung.textContent = textarea.value.length;
                        });
                    }

                    // PREVIEW FOTO
                    if (fotoInput && preview) {
                        fotoInput.addEventListener('change', function () {
                            objectUrls.forEach(function (url) {
                                URL.revokeObjectURL(url);
                            });

                            objectUrls = [];
                            preview.innerHTML = '';

                            tampilPesan('');

                            const files = Array.from(fotoInput.files);

                            if (files.length > 3) {
                                fotoInput.value = '';
                                tampilPesan('Maksimal 3 foto.');
                                return;
                            }

                            for (const file of files) {
                                if (!file.type.startsWith('image/')) {
                                    fotoInput.value = '';
                                    preview.innerHTML = '';
                                    tampilPesan(
                                        'File harus berupa gambar.'
                                    );
                                    return;
                                }

                                if (file.size > 5 * 1024 * 1024) {
                                    fotoInput.value = '';
                                    preview.innerHTML = '';
                                    tampilPesan(
                                        'Ukuran setiap foto maksimal 5 MB.'
                                    );
                                    return;
                                }

                                const url = URL.createObjectURL(file);
                                objectUrls.push(url);

                                const gambar = document.createElement('img');
                                gambar.src = url;
                                gambar.alt = 'Preview foto ulasan';

                                preview.appendChild(gambar);
                            }
                        });
                    }

                    // LEWATI ULASAN
                    if (skipButton) {
                        skipButton.addEventListener('click', function () {
                            lanjutMerchant(form, 'dilewati');
                        });
                    }

                    // KIRIM ULASAN
                    form.addEventListener('submit', async function (event) {
                        event.preventDefault();

                        const rating = Number(ratingInput.value);

                        if (
                            !Number.isInteger(rating) ||
                            rating < 1 ||
                            rating > 5
                        ) {
                            tampilPesan(
                                'Beri penilaian bintang terlebih dahulu.'
                            );
                            return;
                        }

                        if (!tombol || tombol.disabled) return;

                        if (fotoInput && fotoInput.files.length > 3) {
                            tampilPesan('Maksimal 3 foto.');
                            return;
                        }

                        tombol.disabled = true;
                        tombol.textContent = 'Mengirim...';

                        if (skipButton) {
                            skipButton.disabled = true;
                        }

                        tampilPesan('');

                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                body: new FormData(form),
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            });

                            let result;

                            try {
                                result = await response.json();
                            } catch (error) {
                                throw new Error(
                                    'Respons server tidak valid.'
                                );
                            }

                            if (!response.ok) {
                                let error = result.message ||
                                    'Ulasan gagal dikirim.';

                                if (result.errors) {
                                    const firstError =
                                        Object.values(result.errors)[0];

                                    if (firstError && firstError.length) {
                                        error = firstError[0];
                                    }
                                }

                                throw new Error(error);
                            }

                            await lanjutMerchant(form, 'berhasil');

                        } catch (error) {
                            tampilPesan(
                                error.message ||
                                'Terjadi kesalahan. Silakan coba lagi.'
                            );

                            tombol.disabled = false;
                            tombol.innerHTML =
                                '<i class="bi bi-send"></i> Kirim Ulasan';

                            if (skipButton) {
                                skipButton.disabled = false;
                            }
                        }
                    });
                });
            });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDampak);
    } else {
        initDampak();
    }

})();
