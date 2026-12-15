@php
    $halamanSebelumnya = url()->previous();

    if (
        !str_starts_with($halamanSebelumnya, url('/')) ||
        str_starts_with($halamanSebelumnya, url('/profil')) ||
        str_starts_with($halamanSebelumnya, route('alamat.index'))
    ) {
        $halamanSebelumnya = url('/');
    }

    $user = auth()->user();
    $embed = request()->boolean('embed');
@endphp

<!DOCTYPE html>
<html lang="id" class="{{ $embed ? 'embed' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profil Saya | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css"
    >

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    <style>
        html.embed .embed-close {
            pointer-events: auto;
            cursor: pointer;
        }

        .pd-peta-osm {
            width: 100%;
            height: 100%;
            min-height: 300px;
            position: relative;
            z-index: 0;
        }
    </style>
</head>

<body>

    @if ($embed)
        <div class="embed-close" aria-hidden="true"></div>
    @else
        <div class="page-backdrop">
            <a
                href="{{ $halamanSebelumnya }}"
                class="backdrop-close"
                aria-label="Tutup profil"
            ></a>
        </div>
    @endif

    <aside class="profile-panel">

        <header class="panel-header">
            <a
                href="{{ $halamanSebelumnya }}"
                class="close-button"
                aria-label="Kembali"
            >
                <svg width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>

            <h1>Profil Saya</h1>
        </header>

        <div class="panel-body">

            <section class="profile-card">

                <div class="profile-photo">
                    <img
                        id="fotoProfil"
                        src="{{ $user?->foto_profil ?: asset('assets/images/avatar-default.png') }}"
                        alt="Foto profil"
                        onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22><rect width=%2224%22 height=%2224%22 fill=%22%23DBF1F1%22/><circle cx=%2212%22 cy=%229%22 r=%224%22 fill=%22%232EC4CD%22/><path d=%22M4 22c0-4.4 3.6-7 8-7s8 2.6 8 7z%22 fill=%22%232EC4CD%22/></svg>'"
                    >
                </div>

                <label for="inputFoto" class="change-photo">
                    Ubah Foto
                </label>

                <input
                    type="file"
                    id="inputFoto"
                    name="foto"
                    accept="image/*"
                    hidden
                >

                <h2 class="profile-name" id="tampilNama">
                    {{ $user->nama ?? $user->name ?? 'Nama Pengguna' }}
                </h2>

                <p class="profile-email" id="tampilEmailAtas">
                    {{ $user->email ?? 'email@example.com' }}
                </p>

                <span class="account-status">
                    Pengguna PANGANKU
                </span>

            </section>

            <section class="section-card">

                <h2>INFORMASI AKUN</h2>

                <div class="setting-item" data-edit="nama">
                    <div class="setting-info">
                        <h3>Nama Lengkap</h3>
                        <p id="infoNama">{{ $user->nama ?? $user->name ?? 'Nama Pengguna' }}</p>
                    </div>

                    <button type="button" class="btn-edit" aria-label="Ubah nama">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </button>
                </div>

                <div class="setting-item" data-edit="email">
                    <div class="setting-info">
                        <h3>Email</h3>
                        <p id="infoEmail">{{ $user->email ?? 'email@example.com' }}</p>
                    </div>

                    <button type="button" class="btn-edit" aria-label="Ubah email">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </button>
                </div>

                <div class="setting-item" data-edit="no_hp">
                    <div class="setting-info">
                        <h3>No. HP</h3>
                        <p id="infoNoHp">{{ $user->no_hp ?? 'Belum ditambahkan' }}</p>
                    </div>

                    <button type="button" class="btn-edit" aria-label="Ubah nomor HP">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </button>
                </div>

            </section>

            <section class="pd-alamat-section" id="bagianAlamat">

                <div class="pd-alamat-heading">
                    <h2>ALAMAT PENGIRIMAN</h2>

                    <button
                        type="button"
                        class="pd-alamat-add"
                        id="btnTambahAlamat"
                    >
                        <svg width="12" height="12" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Tambah Alamat
                    </button>
                </div>

                <div class="pd-alamat-list" id="listAlamat"></div>

                <div class="pd-alamat-form" id="formAlamat">

                    <h3 id="formAlamatJudul">Tambah Alamat</h3>

                    <div class="pd-alamat-form-grid">

                        <div class="pd-alamat-field">
                            <label for="a_label">Alamat</label>
                            <input
                                type="text"
                                id="a_label"
                                placeholder="Rumah, Kantor, ..."
                                maxlength="30"
                            >
                        </div>

                        <div class="pd-alamat-field">
                            <label for="a_provinsi">Provinsi</label>
                            <input
                                type="text"
                                id="a_provinsi"
                                placeholder="Contoh: Jawa Barat"
                            >
                        </div>

                        <div class="pd-alamat-field">
                            <label for="a_kota">Kota / Kabupaten</label>
                            <input
                                type="text"
                                id="a_kota"
                                placeholder="Contoh: Bandung"
                            >
                        </div>

                        <div class="pd-alamat-field">
                            <label for="a_kecamatan">Kecamatan</label>
                            <input
                                type="text"
                                id="a_kecamatan"
                                placeholder="Kecamatan"
                            >
                        </div>

                        <div class="pd-alamat-field">
                            <label for="a_kodePos">Kode Pos</label>
                            <input
                                type="text"
                                id="a_kodePos"
                                inputmode="numeric"
                                maxlength="5"
                                placeholder="5 digit"
                            >
                        </div>

                        <div class="pd-alamat-field full">
                            <label for="a_detail">Alamat Lengkap</label>
                            <textarea
                                id="a_detail"
                                placeholder="Nama jalan, nomor rumah, RT/RW, patokan"
                            ></textarea>
                        </div>

                    </div>

                    <div class="pd-alamat-toggle-group">

                        <label class="pd-alamat-switch">
                            <input type="checkbox" id="a_utama">
                            <span class="pd-switch-track"></span>

                            <span class="pd-switch-copy">
                                <strong>Alamat utama</strong>
                                <span
                                    class="pd-switch-state"
                                    data-on="Ya, alamat utama"
                                    data-off="Bukan alamat utama"
                                ></span>
                            </span>
                        </label>

                        <label class="pd-alamat-switch">
                            <input type="checkbox" id="a_aktif" checked>
                            <span class="pd-switch-track"></span>

                            <span class="pd-switch-copy">
                                <strong>Status alamat</strong>
                                <span
                                    class="pd-switch-state"
                                    data-on="Aktif"
                                    data-off="Nonaktif"
                                ></span>
                            </span>
                        </label>

                    </div>

                    <div class="pd-alamat-error" id="alamatErr"></div>

                    <div class="pd-alamat-form-actions">
                        <button
                            type="button"
                            class="pd-alamat-cancel"
                            id="btnBatalAlamat"
                        >
                            Batal
                        </button>

                        <button
                            type="button"
                            class="pd-alamat-save"
                            id="btnSimpanAlamat"
                        >
                            Simpan Alamat
                        </button>
                    </div>

                </div>

                <div class="pd-peta-wrap">

                    <div class="pd-peta-head">
                        <strong id="petaJudul">Lokasi alamat</strong>
                        <span class="pd-peta-status" id="petaStatus"></span>
                    </div>

                    <div
                        class="pd-peta"
                        id="pdPeta"
                        role="application"
                        aria-label="Peta OpenStreetMap"
                    ></div>

                    <p class="pd-peta-hint" id="petaHint">
                        Pilih alamat pada daftar untuk melihat lokasinya.
                        Klik Ubah untuk menggeser pin.
                    </p>

                </div>

            </section>

            <section class="section-card">

                <h2>KEAMANAN</h2>

                <div class="setting-item" data-edit="password">
                    <div class="setting-info">
                        <h3>Password</h3>
                        <p>••••••••</p>
                    </div>

                    <button type="button" class="btn-edit" aria-label="Ubah password">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </button>
                </div>

            </section>

            <div class="profile-actions">

                <form
                    action="{{ Route::has('logout') ? route('logout') : url('/logout') }}"
                    method="POST"
                    target="_top"
                >
                    @csrf

                    <button type="submit" class="btn-delete">
                        Keluar
                    </button>
                </form>

                <button
                    type="button"
                    class="btn-logout"
                    id="btnHapusAkun"
                >
                    Hapus Akun
                </button>

            </div>

        </div>
    </aside>

    <div id="overlay">
        <div id="sheet">
            <h2 id="sheetTitle">Ubah Data</h2>
            <div id="sheetFields"></div>
            <p id="sheetErr"></p>

            <div class="modal-actions">
                <button type="button" id="btnBatal">Batal</button>
                <button type="button" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>

    <div id="toast"></div>

    <script>
        window.profilConfig = {
            kembaliKe: @json($halamanSebelumnya),
            embed: @json($embed),
            csrf: @json(csrf_token()),
            urlSimpanData: @json(route('profil.simpan-data')),
            urlSimpanPassword: @json(route('profil.password')),
            urlSimpanFoto: @json(route('profil.simpan-foto')),
            urlAlamatIndex: @json(route('alamat.index')),
            urlAlamatStore: @json(route('alamat.store')),
            urlAlamatUpdate: @json(url('/alamat-pengiriman')),
            urlAlamatDestroy: @json(url('/alamat-pengiriman'))
        };
        </script>

        @vite('resources/js/profil.js')

</body>
</html>