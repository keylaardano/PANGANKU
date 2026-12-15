
const config = window.profilConfig || {};

document.addEventListener('DOMContentLoaded', () => {
    const $ = (selector) => document.querySelector(selector);
    const $$ = (selector) => document.querySelectorAll(selector);

    const panel = $('.profile-panel');
    const overlay = $('#overlay');
    const formAlamat = $('#formAlamat');
    const toast = $('#toast');

    const csrf = config.csrf || $('meta[name="csrf-token"]')?.content || '';
    const modeEmbed = Boolean(config.embed);
    const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let sedangMenutup = false;
    let timerToast = null;
    let jenisEdit = null;

    const esc = (teks) => String(teks ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[c]);

    const nilaiBoolean = (nilai, defaultValue = false) => {
        if (nilai === null || nilai === undefined || nilai === '') {
            return defaultValue;
        }

        return nilai === true || nilai === 1 || nilai === '1' || nilai === 'true';
    };

    function tampilToast(pesan) {
        if (!toast) return;

        clearTimeout(timerToast);
        toast.textContent = pesan;
        toast.classList.remove('hide');
        toast.classList.add('show');

        timerToast = setTimeout(() => {
            toast.classList.replace('show', 'hide');

            toast.addEventListener('animationend', () => {
                toast.classList.remove('hide');
            }, { once: true });
        }, 2500);
    }

    async function request(url, method = 'GET', data = null) {
        if (!url) {
            throw new Error('URL permintaan belum dikonfigurasi.');
        }

        const options = {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf
            }
        };

        if (data !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const teks = await response.text();

        let hasil = {};

        try {
            hasil = teks ? JSON.parse(teks) : {};
        } catch {
            throw new Error('Respons server tidak valid.');
        }

        if (!response.ok) {
            const pesanValidasi = hasil.errors
                ? Object.values(hasil.errors).flat()[0]
                : null;

            throw new Error(
                pesanValidasi ||
                hasil.message ||
                'Terjadi kesalahan pada server.'
            );
        }

        return hasil;
    }

    // PANEL PROFIL

    function bukaPanel() {
        if (!panel || panel.classList.contains('open')) return;

        sedangMenutup = false;
        panel.classList.remove('closing');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                panel.classList.add('open');

                setTimeout(() => {
                    window.petaOSM?.invalidateSize();
                }, 560);
            });
        });

        $('.close-button')?.focus({ preventScroll: true });
    }

    if (modeEmbed) {
        window.addEventListener('message', (e) => {
            if (e.origin !== location.origin || e.source !== parent) return;

            if (e.data === 'profil-buka') {
                bukaPanel();
            }
        });

        parent.postMessage('profil-siap', location.origin);
    } else {
        bukaPanel();
    }

    function tutupProfil() {
        if (!panel || sedangMenutup) return;

        sedangMenutup = true;

        const selesai = () => {
            if (modeEmbed) {
                parent.postMessage('profil-tutup', location.origin);
                sedangMenutup = false;
            } else {
                window.location.replace(config.kembaliKe || '/');
            }
        };

        panel.classList.remove('open');
        panel.classList.add('closing');

        if (kurangiGerak) {
            selesai();
            return;
        }

        const akhir = (e) => {
            if (e.target !== panel || e.propertyName !== 'transform') return;

            panel.removeEventListener('transitionend', akhir);
            selesai();
        };

        panel.addEventListener('transitionend', akhir);
        setTimeout(selesai, 600);
    }

    $$('.close-button, .backdrop-close, .embed-close').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            tutupProfil();
        });
    });

    // MODAL EDIT PROFIL

    const sheetTitle = $('#sheetTitle');
    const sheetFields = $('#sheetFields');
    const sheetErr = $('#sheetErr');

    const formEdit = {
        nama: {
            judul: 'Ubah Nama Lengkap',
            html: () => `
                <label>
                    Nama Lengkap
                    <input type="text" id="fNama"
                        value="${esc($('#infoNama')?.textContent.trim())}">
                </label>
            `
        },

        email: {
            judul: 'Ubah Email',
            html: () => `
                <label>
                    Email
                    <input type="email" id="fEmail"
                        value="${esc($('#infoEmail')?.textContent.trim())}">
                </label>
            `
        },

        no_hp: {
            judul: 'Ubah Nomor HP',
            html: () => `
                <label>
                    No. HP
                    <input type="tel" id="fNoHp"
                        placeholder="081234567890"
                        value="${esc($('#infoNoHp')?.textContent.trim().replace('Belum ditambahkan', ''))}">
                </label>
            `
        },

        password: {
            judul: 'Ubah Password',
            html: () => `
                <label>
                    Password Lama
                    <input type="password" id="fPassLama">
                </label>

                <label>
                    Password Baru
                    <input type="password" id="fPassBaru">
                </label>

                <label>
                    Konfirmasi Password Baru
                    <input type="password" id="fPassKonf">
                </label>
            `
        }
    };

    function bukaModal(jenis) {
        if (!formEdit[jenis] || !overlay || !sheetFields || !sheetTitle) return;

        jenisEdit = jenis;
        sheetTitle.textContent = formEdit[jenis].judul;
        sheetFields.innerHTML = formEdit[jenis].html();

        if (sheetErr) sheetErr.textContent = '';

        overlay.classList.remove('closing');
        overlay.classList.add('active');

        sheetFields.querySelector('input')?.focus();
    }

    function tutupModal() {
        if (!overlay?.classList.contains('active')) return;
        if (overlay.classList.contains('closing')) return;

        if (kurangiGerak) {
            overlay.classList.remove('active');
            jenisEdit = null;
            return;
        }

        overlay.classList.add('closing');

        setTimeout(() => {
            overlay.classList.remove('active', 'closing');
            jenisEdit = null;
        }, 300);
    }

    $$('.setting-item').forEach((item) => {
        item.querySelector('.btn-edit')?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            bukaModal(item.dataset.edit);
        });
    });

    $('#btnBatal')?.addEventListener('click', tutupModal);

    overlay?.addEventListener('click', (e) => {
        if (e.target === overlay) tutupModal();
    });

    $('#btnSimpan')?.addEventListener('click', async () => {
        if (!sheetErr) return;

        sheetErr.textContent = '';

        const tombol = $('#btnSimpan');
        tombol.disabled = true;

        try {
            if (jenisEdit === 'password') {
                const isi = (id) => $('#' + id)?.value || '';

                const lama = isi('fPassLama');
                const baru = isi('fPassBaru');
                const konfirmasi = isi('fPassKonf');

                if (!lama || !baru || !konfirmasi) {
                    throw new Error('Semua kolom password wajib diisi.');
                }

                if (baru.length < 8) {
                    throw new Error('Password baru minimal 8 karakter.');
                }

                if (baru !== konfirmasi) {
                    throw new Error('Konfirmasi password tidak sama.');
                }

                await request(config.urlSimpanPassword, 'POST', {
                    password_lama: lama,
                    password_baru: baru,
                    password_baru_confirmation: konfirmasi
                });

                tutupModal();
                tampilToast('Password berhasil diperbarui');
                return;
            }

            const inputId = {
                nama: 'fNama',
                email: 'fEmail',
                no_hp: 'fNoHp'
            }[jenisEdit];

            if (!inputId) return;

            const nilai = $('#' + inputId)?.value.trim();

            if (!nilai) {
                throw new Error('Data tidak boleh kosong.');
            }

            if (
                jenisEdit === 'email' &&
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nilai)
            ) {
                throw new Error('Format email tidak valid.');
            }

            const hasil = await request(
                config.urlSimpanData,
                'POST',
                { [jenisEdit]: nilai }
            );

            const target = {
                nama: ['infoNama', 'tampilNama'],
                email: ['infoEmail', 'tampilEmailAtas'],
                no_hp: ['infoNoHp']
            }[jenisEdit];

            target?.forEach((id) => {
                const elemen = $('#' + id);

                if (elemen && hasil[jenisEdit] !== undefined) {
                    elemen.textContent = hasil[jenisEdit];
                }
            });

            tutupModal();
            tampilToast('Data berhasil disimpan');

        } catch (error) {
            sheetErr.textContent = error.message;
        } finally {
            tombol.disabled = false;
        }
    });

    // FOTO PROFIL — SIMPAN KE SERVER DAN DATABASE

    $('#inputFoto')?.addEventListener('change', async (e) => {
        const input = e.target;
        const fileAsli = input.files?.[0];

        if (!fileAsli) return;

        if (!fileAsli.type.startsWith('image/')) {
            tampilToast('File harus berupa gambar.');
            input.value = '';
            return;
        }

        if (fileAsli.size > 5 * 1024 * 1024) {
            tampilToast('Ukuran foto maksimal 5 MB.');
            input.value = '';
            return;
        }

        const img = $('#fotoProfil');

        if (!img) {
            tampilToast('Elemen foto profil tidak ditemukan.');
            input.value = '';
            return;
        }

        if (!config.urlSimpanFoto) {
            tampilToast('URL penyimpanan foto belum dikonfigurasi.');
            input.value = '';
            return;
        }

        let fileUpload = fileAsli;
        let urlSementara = null;

        try {
            if (window.createImageBitmap) {
                const gambar = await createImageBitmap(fileAsli);

                const skala = Math.min(
                    1,
                    800 / Math.max(gambar.width, gambar.height)
                );

                const kanvas = document.createElement('canvas');
                kanvas.width = Math.round(gambar.width * skala);
                kanvas.height = Math.round(gambar.height * skala);

                const ctx = kanvas.getContext('2d');

                if (!ctx) {
                    gambar.close?.();
                    throw new Error('Gagal memproses gambar.');
                }

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, kanvas.width, kanvas.height);
                ctx.drawImage(
                    gambar,
                    0,
                    0,
                    kanvas.width,
                    kanvas.height
                );

                const blob = await new Promise((resolve) => {
                    kanvas.toBlob(resolve, 'image/jpeg', 0.85);
                });

                gambar.close?.();

                if (!blob) {
                    throw new Error('Gagal mengompres foto.');
                }

                fileUpload = new File([blob], 'foto-profil.jpg', {
                    type: 'image/jpeg'
                });
            }

            urlSementara = URL.createObjectURL(fileUpload);
            img.src = urlSementara;

            tampilToast('Sedang menyimpan foto profil...');

            const formData = new FormData();
            formData.append('foto', fileUpload);

            const response = await fetch(config.urlSimpanFoto, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const teks = await response.text();

            let hasil = {};

            try {
                hasil = teks ? JSON.parse(teks) : {};
            } catch {
                throw new Error('Respons server tidak valid.');
            }

            if (!response.ok) {
                throw new Error(
                    hasil.errors?.foto?.[0] ||
                    hasil.message ||
                    'Gagal menyimpan foto profil.'
                );
            }

            if (!hasil.foto) {
                throw new Error('Server tidak mengembalikan URL foto.');
            }

            const fotoServer = new Image();

            await new Promise((resolve, reject) => {
                fotoServer.onload = resolve;
                fotoServer.onerror = () => reject(
                    new Error('Foto dari server tidak dapat dibuka.')
                );

                fotoServer.src = hasil.foto +
                    (hasil.foto.includes('?') ? '&' : '?') +
                    't=' + Date.now();
            });

            img.src = fotoServer.src;

            tampilToast('Foto profil berhasil disimpan.');

        } catch (error) {
            console.error('Gagal menyimpan foto profil:', error);
            tampilToast(error.message || 'Gagal menyimpan foto profil.');

        } finally {
            if (urlSementara) {
                URL.revokeObjectURL(urlSementara);
            }

            input.value = '';
        }
    });

    // HAPUS AKUN

    $('#btnHapusAkun')?.addEventListener('click', () => {
        if (confirm('Yakin ingin menghapus akun? Tindakan ini tidak bisa dibatalkan.')) {
            tampilToast('Fitur hapus akun belum dihubungkan ke server.');
        }
    });

    // ALAMAT PENGIRIMAN

    const listAlamat = $('#listAlamat');
    const alamatErr = $('#alamatErr');
    const petaJudul = $('#petaJudul');
    const petaStatus = $('#petaStatus');
    const petaHint = $('#petaHint');
    const elPeta = $('#pdPeta');
    const btnSimpanAlamat = $('#btnSimpanAlamat');

    const kolomAlamat = [
        'label',
        'provinsi',
        'kota',
        'kecamatan',
        'kodePos',
        'detail'
    ];

    const kolom = (nama) => $('#a_' + nama);

    let daftarAlamat = [];
    let idTerpilih = null;
    let idEdit = null;
    let titikSementara = null;
    let nomorPencarian = 0;
    let petaOSM = null;
    let pinOSM = null;
    let sedangMenyimpanAlamat = false;

    const PUSAT_INDONESIA = [-2.5, 118];

    function ambilDetailAlamat(a) {
        if (!a) return '';

        if (a.alamat_lengkap) {
            try {
                const data = JSON.parse(a.alamat_lengkap);

                if (data && typeof data === 'object') {
                    return data.detail || '';
                }
            } catch {
                return a.alamat_lengkap;
            }
        }

        return a.detail || '';
    }

    function formatAlamatDatabase(a) {
        let detail = '';
        let provinsi = a.provinsi || '';
        let kota = a.kota || '';
        let kecamatan = a.kecamatan || '';
        let kodePos = a.kode_pos || a.kodePos || '';

        if (a.alamat_lengkap) {
            try {
                const data = JSON.parse(a.alamat_lengkap);

                if (data && typeof data === 'object') {
                    detail = data.detail || '';
                    provinsi = provinsi || data.provinsi || '';
                    kota = kota || data.kota || '';
                    kecamatan = kecamatan || data.kecamatan || '';
                    kodePos = kodePos || data.kode_pos || data.kodePos || '';
                } else {
                    detail = a.alamat_lengkap;
                }
            } catch {
                detail = a.alamat_lengkap;
            }
        }

        const latitude = a.latitude ?? a.lat;
        const longitude = a.longitude ?? a.lng;

        return {
            id: Number(a.id),
            label: a.label || '',
            provinsi,
            kota,
            kecamatan,
            kodePos,
            detail,
            utama: nilaiBoolean(a.is_primary ?? a.utama),
            aktif: nilaiBoolean(a.aktif, true),
            lat: latitude === null || latitude === undefined || latitude === ''
                ? null
                : Number(latitude),
            lng: longitude === null || longitude === undefined || longitude === ''
                ? null
                : Number(longitude)
        };
    }

    function cariAlamat(id) {
        return daftarAlamat.find((a) => Number(a.id) === Number(id));
    }

    function teksAlamat(a) {
        if (!a) return '';

        return [
            a.detail,
            a.kecamatan ? 'Kecamatan ' + a.kecamatan : '',
            a.kota,
            a.provinsi,
            a.kodePos ? 'Kode Pos ' + a.kodePos : ''
        ].filter(Boolean).join(', ');
    }

    function dataUntukDatabase(a) {
        const alamatLengkap = {
            detail: a.detail || '',
            kecamatan: a.kecamatan || '',
            kota: a.kota || '',
            provinsi: a.provinsi || '',
            kode_pos: a.kodePos || ''
        };

        return {
            label: a.label,
            alamat_lengkap: JSON.stringify(alamatLengkap),
            latitude: a.lat,
            longitude: a.lng,
            is_primary: Boolean(a.utama)
        };
    }

    function tampilErrAlamat(pesan) {
        if (!alamatErr) return;

        alamatErr.textContent = pesan;
        alamatErr.classList.add('show');
    }

    function bersihkanErrAlamat() {
        if (!alamatErr) return;

        alamatErr.textContent = '';
        alamatErr.classList.remove('show');
    }

    // OPENSTREETMAP DAN LEAFLET

    function mulaiPetaOSM() {
        if (petaOSM) return;

        if (!elPeta || !window.L) {
            if (petaStatus) {
                petaStatus.textContent =
                    'Leaflet gagal dimuat. Periksa koneksi internet.';
            }
            return;
        }

        petaOSM = L.map(elPeta, {
            zoomControl: true,
            scrollWheelZoom: false
        }).setView(PUSAT_INDONESIA, 5);

        window.petaOSM = petaOSM;

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(petaOSM);

        petaOSM.on('click', (event) => {
            if (!formAlamat?.classList.contains('active')) return;

            ubahTitikAlamat(event.latlng.lat, event.latlng.lng);
        });

        setTimeout(() => petaOSM?.invalidateSize(), 200);

        if (window.ResizeObserver) {
            new ResizeObserver(() => {
                petaOSM?.invalidateSize();
            }).observe(elPeta);
        }
    }

    function kunciPin() {
        if (!pinOSM || !formAlamat) return;

        const bolehGeser = formAlamat.classList.contains('active');

        if (bolehGeser) {
            pinOSM.dragging.enable();
        } else {
            pinOSM.dragging.disable();
        }

        if (petaHint) {
            petaHint.textContent = bolehGeser
                ? 'Geser pin atau klik peta untuk menentukan titik, lalu klik Simpan Alamat.'
                : 'Titik lokasi terkunci. Klik Ubah pada alamat untuk memindahkan pin.';
        }
    }

    function buatPin(lat, lng) {
        mulaiPetaOSM();

        if (!petaOSM) return;

        const posisi = [Number(lat), Number(lng)];

        if (!Number.isFinite(posisi[0]) || !Number.isFinite(posisi[1])) {
            return;
        }

        if (!pinOSM) {
            pinOSM = L.marker(posisi, {
                draggable: formAlamat?.classList.contains('active') || false
            }).addTo(petaOSM);

            pinOSM.on('dragend', () => {
                if (!formAlamat?.classList.contains('active')) return;

                const posisiBaru = pinOSM.getLatLng();
                ubahTitikAlamat(posisiBaru.lat, posisiBaru.lng);
            });
        } else {
            pinOSM.setLatLng(posisi);
        }

        kunciPin();
    }

    function tampilkanDiPeta(a, opsi = {}) {
        mulaiPetaOSM();

        if (!petaOSM) return;

        if (petaJudul) {
            petaJudul.textContent = a
                ? 'Lokasi: ' + a.label
                : 'Lokasi alamat';
        }

        if (!a || a.lat === null || a.lng === null) {
            if (petaStatus) {
                petaStatus.textContent = a
                    ? 'Titik lokasi belum ditemukan'
                    : 'Belum ada alamat';
            }

            if (pinOSM) {
                petaOSM.removeLayer(pinOSM);
                pinOSM = null;
            }

            if (!a) {
                petaOSM.setView(PUSAT_INDONESIA, 5);
            }

            kunciPin();
            return;
        }

        const posisi = [Number(a.lat), Number(a.lng)];

        buatPin(posisi[0], posisi[1]);

        if (opsi.zoom === false) {
            petaOSM.panTo(posisi);
        } else {
            petaOSM.setView(posisi, 16);
        }

        if (petaStatus) {
            petaStatus.textContent = a.aktif
                ? 'Lokasi tersimpan'
                : 'Alamat nonaktif';
        }

        kunciPin();
    }

    // REVERSE GEOCODING NOMINATIM

    async function alamatDariTitik(lat, lng) {
        const url =
            'https://nominatim.openstreetmap.org/reverse' +
            '?format=jsonv2' +
            '&addressdetails=1' +
            '&zoom=18' +
            '&accept-language=id' +
            '&lat=' + encodeURIComponent(lat) +
            '&lon=' + encodeURIComponent(lng);

        const response = await fetch(url, {
            headers: {
                Accept: 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil alamat dari OpenStreetMap.');
        }

        const hasil = await response.json();
        const a = hasil.address || {};

        const jalan = [
            a.road,
            a.house_number
        ].filter(Boolean).join(' No. ');

        const desa =
            a.village ||
            a.suburb ||
            a.neighbourhood ||
            a.hamlet ||
            a.residential ||
            '';

        const kecamatan =
            a.city_district ||
            a.district ||
            a.subdistrict ||
            a.municipality ||
            '';

        return {
            provinsi: a.state || a.region || '',
            kota: a.city || a.county || a.regency || a.town || '',
            kecamatan: kecamatan.replace(/^(Kecamatan|Kec\.)\s*/i, ''),
            kodePos: /^\d{5}$/.test(a.postcode || '')
                ? a.postcode
                : '',
            detail: [
                jalan,
                desa
            ].filter(Boolean).join(', ') || hasil.display_name || ''
        };
    }

    async function ubahTitikAlamat(lat, lng) {
        if (!formAlamat?.classList.contains('active')) return;

        titikSementara = {
            lat: Number(lat),
            lng: Number(lng)
        };

        buatPin(lat, lng);
        petaOSM?.panTo([lat, lng]);

        const nomor = ++nomorPencarian;
        const idForm = idEdit;

        if (petaStatus) {
            petaStatus.textContent = 'Mencari alamat titik…';
        }

        try {
            const hasil = await alamatDariTitik(lat, lng);

            if (
                nomor !== nomorPencarian ||
                idForm !== idEdit ||
                !formAlamat.classList.contains('active')
            ) {
                return;
            }

            if (hasil.provinsi && kolom('provinsi')) {
                kolom('provinsi').value = hasil.provinsi;
            }

            if (hasil.kota && kolom('kota')) {
                kolom('kota').value = hasil.kota;
            }

            if (hasil.kecamatan && kolom('kecamatan')) {
                kolom('kecamatan').value = hasil.kecamatan;
            }

            if (hasil.kodePos && kolom('kodePos')) {
                kolom('kodePos').value = hasil.kodePos;
            }

            if (hasil.detail && kolom('detail')) {
                kolom('detail').value = hasil.detail;
            }

            if (petaStatus) {
                petaStatus.textContent = 'Titik lokasi berhasil diperbarui.';
            }

        } catch (error) {
            console.warn('Reverse geocoding OpenStreetMap:', error);

            if (nomor === nomorPencarian && petaStatus) {
                petaStatus.textContent =
                    'Alamat tidak ditemukan. Silakan isi manual.';
            }
        }
    }

    // CARI KOORDINAT DARI ALAMAT

    async function cariLokasi(a) {
        const percobaan = [
            [
                a.detail,
                a.kecamatan,
                a.kota,
                a.provinsi,
                a.kodePos,
                'Indonesia'
            ],
            [
                a.kecamatan,
                a.kota,
                a.provinsi,
                'Indonesia'
            ],
            [
                a.kota,
                a.provinsi,
                'Indonesia'
            ]
        ]
            .map((bagian) => bagian.filter(Boolean).join(', '))
            .filter(Boolean);

        for (const query of percobaan) {
            const url =
                'https://nominatim.openstreetmap.org/search' +
                '?format=jsonv2' +
                '&limit=1' +
                '&countrycodes=id' +
                '&q=' + encodeURIComponent(query);

            try {
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json'
                    }
                });

                if (!response.ok) continue;

                const hasil = await response.json();

                if (hasil.length) {
                    return {
                        lat: Number(hasil[0].lat),
                        lng: Number(hasil[0].lon)
                    };
                }
            } catch (error) {
                console.warn('Pencarian lokasi OSM:', error);
            }

            await new Promise((resolve) => setTimeout(resolve, 1100));
        }

        return null;
    }

    // RENDER DAFTAR ALAMAT

    function renderAlamat() {
        if (!listAlamat) return;

        if (!daftarAlamat.length) {
            listAlamat.innerHTML = `
                <div class="pd-alamat-empty">
                    Belum ada alamat pengiriman.
                    <br>
                    Klik “Tambah Alamat” untuk menambahkan.
                </div>
            `;
            return;
        }

        listAlamat.innerHTML = daftarAlamat.map((a) => {
            const kelas = [
                'pd-alamat-card',
                a.utama ? 'is-main' : '',
                a.aktif ? '' : 'is-inactive',
                Number(a.id) === Number(idTerpilih) ? 'is-selected' : ''
            ].filter(Boolean).join(' ');

            const lencana =
                (a.utama
                    ? '<span class="pd-alamat-badge">Utama</span>'
                    : '') +
                (a.aktif
                    ? ''
                    : '<span class="pd-alamat-badge off">Nonaktif</span>');

            return `
                <article class="${kelas}" data-id="${esc(a.id)}">
                    <div class="pd-alamat-top">
                        <span class="pd-alamat-label">
                            ${esc(a.label)}
                        </span>

                        <div class="pd-alamat-badges">
                            ${lencana}
                        </div>
                    </div>

                    <div class="pd-alamat-detail">
                        ${esc(teksAlamat(a) || 'Alamat lengkap belum tersedia')}
                    </div>

                    <div class="pd-alamat-actions">
                        <button type="button"
                            class="pd-alamat-action"
                            data-aksi="peta">
                            Lihat di Peta
                        </button>

                        ${
                            !a.utama && a.aktif
                                ? `
                                    <button type="button"
                                        class="pd-alamat-action"
                                        data-aksi="utama">
                                        Jadikan Utama
                                    </button>
                                `
                                : ''
                        }

                        <button type="button"
                            class="pd-alamat-action"
                            data-aksi="aktif">
                            ${a.aktif ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>

                        <button type="button"
                            class="pd-alamat-action"
                            data-aksi="ubah">
                            Ubah
                        </button>

                        <button type="button"
                            class="pd-alamat-action delete"
                            data-aksi="hapus">
                            Hapus
                        </button>
                    </div>
                </article>
            `;
        }).join('');
    }

    // LOAD ALAMAT

    async function muatAlamatDatabase() {
        if (!listAlamat) return;

        try {
            const hasil = await request(config.urlAlamatIndex);

            const data = Array.isArray(hasil)
                ? hasil
                : (Array.isArray(hasil.data) ? hasil.data : []);

            daftarAlamat = data.map(formatAlamatDatabase);

            let alamatAwal = cariAlamat(idTerpilih);

            if (!alamatAwal) {
                alamatAwal =
                    daftarAlamat.find((a) => a.utama && a.aktif) ||
                    daftarAlamat.find((a) => a.aktif) ||
                    daftarAlamat[0] ||
                    null;
            }

            idTerpilih = alamatAwal ? alamatAwal.id : null;

            renderAlamat();
            tampilkanDiPeta(alamatAwal);

        } catch (error) {
            console.error('Gagal memuat alamat:', error);

            listAlamat.innerHTML = `
                <div class="pd-alamat-empty">
                    Alamat gagal dimuat: ${esc(error.message)}
                </div>
            `;

            tampilToast(error.message);
        }
    }

    function pilihAlamat(id) {
        if (formAlamat?.classList.contains('active')) return;

        idTerpilih = Number(id);
        renderAlamat();
        tampilkanDiPeta(cariAlamat(idTerpilih));
    }

    // FORM ALAMAT

    function sinkronSwitch() {
        if (!kolom('utama') || !kolom('aktif')) return;

        const utama = kolom('utama').checked;

        if (utama) {
            kolom('aktif').checked = true;
        }

        kolom('aktif').disabled = utama;
    }

    kolom('utama')?.addEventListener('change', sinkronSwitch);

    function bukaFormAlamat(a = null) {
        if (!formAlamat || formAlamat.classList.contains('active')) return;

        idEdit = a ? Number(a.id) : null;
        titikSementara = null;
        nomorPencarian++;

        $('#formAlamatJudul').textContent = a
            ? 'Ubah Alamat'
            : 'Tambah Alamat';

        kolomAlamat.forEach((nama) => {
            if (kolom(nama)) {
                kolom(nama).value = a ? (a[nama] ?? '') : '';
            }
        });

        kolom('utama').checked = a
            ? Boolean(a.utama)
            : daftarAlamat.length === 0;

        kolom('aktif').checked = a
            ? Boolean(a.aktif)
            : true;

        sinkronSwitch();
        bersihkanErrAlamat();

        formAlamat.classList.add('active');

        if (a) {
            idTerpilih = a.id;
            tampilkanDiPeta(a);
        } else {
            tampilkanDiPeta(null);
        }

        renderAlamat();

        formAlamat.scrollIntoView({
            behavior: kurangiGerak ? 'auto' : 'smooth',
            block: 'nearest'
        });

        setTimeout(() => {
            petaOSM?.invalidateSize();
            kolom('label')?.focus({ preventScroll: true });
            kunciPin();
        }, 250);

        if (a && a.lat !== null && a.lng !== null) {
            buatPin(a.lat, a.lng);
            kunciPin();
        }
    }

    function tutupFormAlamat() {
        if (!formAlamat) return;

        nomorPencarian++;
        titikSementara = null;
        formAlamat.classList.remove('active');
        bersihkanErrAlamat();
        idEdit = null;

        if (kolom('aktif')) {
            kolom('aktif').disabled = false;
        }

        const alamat = cariAlamat(idTerpilih);

        renderAlamat();
        tampilkanDiPeta(alamat);
    }

    $('#btnTambahAlamat')?.addEventListener('click', () => {
        bukaFormAlamat();
    });

    $('#btnBatalAlamat')?.addEventListener('click', tutupFormAlamat);

    // AKSI KARTU ALAMAT

    listAlamat?.addEventListener('click', async (e) => {
        if (formAlamat?.classList.contains('active')) return;

        const kartu = e.target.closest('.pd-alamat-card');
        if (!kartu) return;

        const a = cariAlamat(kartu.dataset.id);
        if (!a) return;

        const tombol = e.target.closest('[data-aksi]');
        const aksi = tombol?.dataset.aksi;

        if (!aksi || aksi === 'peta') {
            pilihAlamat(a.id);

            if (aksi && elPeta) {
                elPeta.scrollIntoView({
                    behavior: kurangiGerak ? 'auto' : 'smooth',
                    block: 'nearest'
                });
            }

            return;
        }

        if (aksi === 'ubah') {
            bukaFormAlamat(a);
            return;
        }

        if (aksi === 'utama') {
            try {
                await request(
                    config.urlAlamatUpdate + '/' + encodeURIComponent(a.id),
                    'PUT',
                    {
                        ...dataUntukDatabase(a),
                        is_primary: true
                    }
                );

                idTerpilih = a.id;
                await muatAlamatDatabase();
                tampilToast('Alamat utama berhasil diperbarui.');
            } catch (error) {
                tampilToast(error.message);
            }

            return;
        }

        if (aksi === 'aktif') {
            tampilToast('Status aktif belum tersedia di struktur database alamat.');
            return;
        }

        if (aksi === 'hapus') {
            if (!confirm('Hapus alamat "' + a.label + '"?')) return;

            try {
                const urlHapus = config.urlAlamatDestroy || config.urlAlamatUpdate;

                await request(
                    urlHapus + '/' + encodeURIComponent(a.id),
                    'DELETE'
                );

                if (Number(idTerpilih) === Number(a.id)) {
                    idTerpilih = null;
                }

                await muatAlamatDatabase();
                tampilToast('Alamat berhasil dihapus.');
            } catch (error) {
                tampilToast(error.message);
            }
        }
    });

    // SIMPAN ALAMAT

    btnSimpanAlamat?.addEventListener('click', async () => {
        if (sedangMenyimpanAlamat) return;

        bersihkanErrAlamat();

        const data = {};

        kolomAlamat.forEach((nama) => {
            data[nama] = kolom(nama)?.value.trim() || '';
        });

        if (!data.label) {
            tampilErrAlamat('Label alamat wajib diisi.');
            return;
        }

        if (!data.provinsi) {
            tampilErrAlamat('Provinsi wajib diisi.');
            return;
        }

        if (!data.kota) {
            tampilErrAlamat('Kota / kabupaten wajib diisi.');
            return;
        }

        if (!data.kecamatan) {
            tampilErrAlamat('Kecamatan wajib diisi.');
            return;
        }

        if (data.kodePos && !/^\d{5}$/.test(data.kodePos)) {
            tampilErrAlamat('Kode pos harus 5 digit angka.');
            return;
        }

        if (!data.detail) {
            tampilErrAlamat('Alamat lengkap wajib diisi.');
            return;
        }

        const lama = idEdit ? cariAlamat(idEdit) : null;

        const baru = {
            id: lama ? lama.id : null,
            ...data,
            utama: kolom('utama').checked,
            aktif: true,
            lat: titikSementara
                ? titikSementara.lat
                : (lama ? lama.lat : null),
            lng: titikSementara
                ? titikSementara.lng
                : (lama ? lama.lng : null)
        };

        const alamatBerubah = lama && (
            teksAlamat(lama) !== teksAlamat(baru)
        );

        const perluCari =
            !titikSementara &&
            (!lama || lama.lat === null || alamatBerubah);

        sedangMenyimpanAlamat = true;
        btnSimpanAlamat.disabled = true;
        btnSimpanAlamat.textContent = 'Menyimpan…';

        try {
            if (perluCari) {
                if (petaStatus) {
                    petaStatus.textContent = 'Mencari lokasi alamat…';
                }

                const lokasi = await cariLokasi(baru);

                if (lokasi) {
                    baru.lat = lokasi.lat;
                    baru.lng = lokasi.lng;
                }
            }

            if (
                baru.lat === null ||
                baru.lng === null ||
                !Number.isFinite(Number(baru.lat)) ||
                !Number.isFinite(Number(baru.lng))
            ) {
                throw new Error(
                    'Titik lokasi belum ditentukan. Klik lokasi pada peta atau pindahkan pin terlebih dahulu.'
                );
            }

            const hasil = await request(
                lama
                    ? config.urlAlamatUpdate + '/' + encodeURIComponent(lama.id)
                    : config.urlAlamatStore,
                lama ? 'PUT' : 'POST',
                dataUntukDatabase(baru)
            );

            if (!lama && hasil.alamat?.id) {
                idTerpilih = Number(hasil.alamat.id);
            } else if (lama) {
                idTerpilih = Number(lama.id);
            }

            titikSementara = null;
            nomorPencarian++;

            formAlamat.classList.remove('active');
            idEdit = null;

            if (kolom('aktif')) {
                kolom('aktif').disabled = false;
            }

            await muatAlamatDatabase();

            tampilToast(
                lama
                    ? 'Alamat berhasil diperbarui.'
                    : 'Alamat berhasil disimpan.'
            );

        } catch (error) {
            console.error('Gagal menyimpan alamat:', error);
            tampilErrAlamat(error.message);
        } finally {
            sedangMenyimpanAlamat = false;
            btnSimpanAlamat.disabled = false;
            btnSimpanAlamat.textContent = 'Simpan Alamat';
        }
    });

    // TOMBOL ESCAPE

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;

        if (overlay?.classList.contains('active')) {
            tutupModal();
        } else if (formAlamat?.classList.contains('active')) {
            tutupFormAlamat();
        } else {
            tutupProfil();
        }
    });

    // JALANKAN PETA DAN MUAT DATA ALAMAT

    mulaiPetaOSM();
    muatAlamatDatabase();
});
