@php
    $toko = $toko ?? (object) array_fill_keys(['nama', 'pemilik', 'alamat', 'kategori', 'email', 'telepon', 'jam_buka', 'kota', 'deskripsi', 'aktif'], null);
    $jumlahProduk = $jumlahProduk ?? 0;
    $jumlahPesanan = $jumlahPesanan ?? 0;
    $rating = $rating ?? null;
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Penjual | PANGANKU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/profil.css') }}">
    </head>

    <body class="seller-app merchant-unified profile-redesign merchant-type">

    @include('partials.navbar-merchant')

        <div class="seller-content">

            <main class="app-view container-fluid" id="appView" tabindex="-1">
                <section class="store-hero">
                    <div class="store-banner">
                    <img id="coverPreview" alt="Foto sampul toko" @if(auth('merchant')->user()->profileImageDataUri('cover')) src="{{ auth('merchant')->user()->profileImageDataUri('cover') }}" @else hidden @endif>
                    <input type="hidden" name="hapus_sampul" id="hapusSampul" form="profilForm" value="0">
                        <div class="cover-actions">
                        <button class="btn btn-primary" id="coverChoose" type="button"><i class="bi bi-camera"></i> <span id="coverLabel">{{ !empty($toko->sampul) ? 'Ganti sampul' : 'Unggah sampul toko' }}</span></button>
                        <button class="btn btn-primary" id="coverRemove" type="button" @if(empty($toko->sampul)) hidden @endif><i class="bi bi-trash"></i> Hapus sampul</button>
                        <small id="coverNote" class="local-feedback" role="status" hidden></small>

@error("foto_sampul")<small class="local-feedback profile-feedback-error" role="alert">{{ $message }}</small>@enderror
<input id="tokoCover" name="foto_sampul" form="profilForm" type="file" accept="image/jpeg,image/png,image/webp" hidden>
                        </div>
                    </div>
                    <div class="store-hero-body">
                        <div class="store-avatar-wrap">
                        <span class="store-avatar">
                            @if(auth('merchant')->user()->profileImageDataUri('photo'))<img alt="Foto toko" src="{{ auth('merchant')->user()->profileImageDataUri('photo') }}" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">@else<i class="bi bi-person"></i>@endif
                        </span>
                        <button type="button" class="avatar-camera" id="photoToggle" aria-label="Kelola foto profil" aria-expanded="false" aria-controls="photoMenu"><i class="bi bi-camera" aria-hidden="true"></i></button>
                            <div id="photoMenu" class="avatar-menu" hidden>
                            <button class="avatar-menu-action" type="button" id="photoChoose"><i class="bi bi-pencil-square"></i> <span id="photoLabel">{{ empty($toko->foto) ? 'Unggah foto profil' : 'Edit foto profil' }}</span></button>
                        <button class="avatar-menu-action" type="button" id="photoRemove" @if(empty($toko->foto)) hidden @endif><i class="bi bi-trash"></i> Hapus foto</button>
                            </div>
                        <input accept="image/jpeg,image/png,image/webp" hidden id="tokoFoto" name="foto_toko" form="profilForm" type="file"/>
                        <input type="hidden" name="hapus_foto" id="hapusFoto" form="profilForm" value="0">
                        </div>
                        <div class="store-identity">
                            <h2 id="storeNamePreview">
                            {{ $toko->nama ?: 'Nama toko belum diisi' }}
                            </h2>
                            <p>
                            <i class="bi bi-geo-alt">
                            </i>
                            {{ $toko->alamat ?: 'Alamat belum diisi' }}
                            </p>
                            <p>
                            <i class="bi bi-calendar3">
                            </i>
                            {{ $toko->kategori ?: 'Kategori belum diisi' }}
                            </p>
                    <span class="store-state {{ $toko->aktif ? 'is-active' : '' }}"><i class="bi bi-circle-fill"></i> {{ $toko->aktif ? 'Toko aktif' : 'Toko nonaktif' }}</span>
                            <div class="avatar-feedback"><small id="photoNote" class="local-feedback" role="status" hidden></small>

@error("foto_toko")<small class="local-feedback profile-feedback-error" role="alert">{{ $message }}</small>@enderror
                            </div>
                        </div>

                        <section class="hero-status" aria-label="Status Toko">

                        <label class="switch-row">
                            <span>
                                <strong>
                                    Aktifkan toko
                                </strong>
                                <small>
                                    Atur visibilitas toko di marketplace.
                                </small>
                            </span>
                            <input id="tokoAktif" role="switch" type="checkbox" value="1" @checked($toko->aktif)/>
                            <span aria-hidden="true" class="switch-track">
                            </span>
                        </label>
                        <small id="statusNote" class="local-feedback" role="status" hidden></small>

                        </section>
                    </div>

                    <section class="store-stats compact-stats" aria-label="Statistik toko">
                        <div class="compact-stat">
                            <div class="kpi-body">
                                <div class="kpi-heading"><span class="kpi-label">Total produk</span><span class="kpi-icon tone-teal"><i class="bi bi-box-seam" aria-hidden="true"></i></span>
                                </div>
<strong class="kpi-value">{{ $jumlahProduk }}</strong>
                            </div>
                        </div>
                        <div class="compact-stat">
                            <div class="kpi-body">
                                <div class="kpi-heading"><span class="kpi-label">Total pesanan</span><span class="kpi-icon tone-amber"><i class="bi bi-bag-check" aria-hidden="true"></i></span>
                                </div>
<strong class="kpi-value">{{ $jumlahPesanan }}</strong>
                            </div>
                        </div>
                        <div class="compact-stat">
                            <div class="kpi-body">
                                <div class="kpi-heading"><span class="kpi-label">Rating toko</span><span class="kpi-icon tone-coral"><i class="bi bi-star" aria-hidden="true"></i></span>
                                </div>
<strong class="kpi-value">{{ $rating ?? '—' }}</strong>
                            </div>
                        </div>
                    </section>
                </section>
                <div class="profile-workspace">

                    <section class="card information-panel">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">
                                <i class="bi bi-shop"></i><span>Informasi Toko</span>
                                </h2>
                                <p class="card-sub">
                                Data yang dilihat pembeli di marketplace
                                </p>
                            </div>
                        </div>
                        <form action="{{ (\Illuminate\Support\Facades\Route::has('merchant.profil.update') ? route('merchant.profil.update') : '#') }}" autocomplete="off" class="form-grid" id="profilForm" method="post" enctype="multipart/form-data" @if (!\Illuminate\Support\Facades\Route::has('merchant.profil.update')) data-unavailable="true" @endif>
                        @csrf

                        <label class="field field-full">
                            <span>
                                Nama toko
                            </span>
                            <input class="profile-data-input" maxlength="150" name="nama" required="" type="text" value="{{ $toko->nama }}"/><span class="profile-display" data-value-for="nama">{{ filled($toko->nama) ? $toko->nama : 'Belum diisi' }}</span>
                        </label>
                        <label class="field">
                            <span>
                                Nama pemilik
                            </span>
                            <input class="profile-data-input" maxlength="60" name="pemilik" type="text" value="{{ $toko->pemilik }}"/><span class="profile-display" data-value-for="pemilik">{{ filled($toko->pemilik) ? $toko->pemilik : 'Belum diisi' }}</span>
                        </label>
                        <label class="field">
                            <span>
                                Kategori toko
                            </span>
                            <input class="profile-data-input" maxlength="50" name="kategori" type="text" value="{{ $toko->kategori }}"/><span class="profile-display" data-value-for="kategori">{{ filled($toko->kategori) ? $toko->kategori : 'Belum diisi' }}</span>
                        </label>
                        <label class="field">
                            <span>
                                Email
                            </span>
                            <input class="profile-data-input" name="email" type="email" value="{{ $toko->email }}"/><span class="profile-display" data-value-for="email">{{ filled($toko->email) ? $toko->email : 'Belum diisi' }}</span>
                        </label>
                        <label class="field">
                            <span>
                                Nomor WhatsApp
                            </span>
                            <input class="profile-data-input" name="telepon" type="tel" value="{{ $toko->telepon }}"/><span class="profile-display" data-value-for="telepon">{{ filled($toko->telepon) ? $toko->telepon : 'Belum diisi' }}</span>
                        </label>

                        <label class="field field-full description-field">
                            <span>
                                Deskripsi toko
                            </span>
                            <textarea class="profile-data-input" name="deskripsi" rows="3">{{ $toko->deskripsi }}</textarea><span class="profile-display" data-value-for="deskripsi">{{ filled($toko->deskripsi) ? $toko->deskripsi : 'Belum diisi' }}</span>
                        </label>
                        </form>
                        <div class="form-foot">
                        <button class="btn btn-primary" form="profilForm" type="submit">
                            <i class="bi bi-check2">
                            </i>
                            Simpan Perubahan
                        </button>
                            <div class="profile-feedback" id="profileFeedback">
                            @if ($errors->getBag('default')->any())
                                <div class="profile-feedback-error" role="alert">
                                    @foreach ($errors->getBag('default')->except(['foto_toko','foto_sampul']) as $message)
                                    <div>{{ $message }}</div>
                                    @endforeach
                                </div>
                            @elseif (session('status'))
                                <span class="profile-feedback-success" role="status" data-dismiss-success><i class="bi bi-check2-circle" aria-hidden="true"></i> {{ session('status') }}</span>
                            @endif

                            <span id="demoNotice" class="profile-feedback-error" role="alert" hidden></span>
                            </div>

                        </div>
                    </section>

                    <section class="card location-panel">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">
                                    <i class="bi bi-geo-alt"></i><span>Lokasi Pengambilan</span>
                                </h2>
                                <p class="card-sub">
                                    Titik temu dengan pembeli
                                </p>
                            </div>
                        </div>
                        <div class="pickup-search field"><label for="pickupQuery">Cari lokasi</label><input id="pickupQuery" type="search" placeholder="Cari alamat atau nama tempat"><button type="button" class="btn btn-primary" id="pickupLookup">Cari lokasi</button><small class="address-hint">Cari alamat, lalu pilih titik pada peta dan simpan lokasi.</small>
                        </div>
                        <div id="pickupMap" hidden style="height:260px; width:100%; margin-bottom:12px" aria-label="Peta lokasi pengambilan"></div>
                        <input type="hidden" form="profilForm" name="latitude" value="{{ auth('merchant')->user()->latitude }}">
                        <input type="hidden" form="profilForm" name="longitude" value="{{ auth('merchant')->user()->longitude }}">
                        <div class="pickup-fields">
                            <label class="field"><span>Alamat lengkap</span><textarea class="profile-data-input" form="profilForm" name="alamat" rows="3" placeholder="Jalan, nomor rumah, desa, kecamatan, kota/kabupaten">{{ $toko->alamat }}</textarea><span class="profile-display" data-value-for="alamat">{{ filled($toko->alamat) ? $toko->alamat : 'Belum diisi' }}</span><small class="address-hint">Sertakan kota atau kabupaten dalam alamat lengkap.</small></label>
                            <label class="field"><span>Kota / Kabupaten</span><input class="profile-data-input" type="text" form="profilForm" name="kota" maxlength="100" value="{{ $toko->kota }}"><span class="profile-display" data-value-for="kota">{{ filled($toko->kota) ? $toko->kota : 'Belum diisi' }}</span></label>
                        </div>

                        <div class="mini-note">
                            <i class="bi bi-clock">
                            </i>
                            {{ $toko->jam_buka ? 'Buka '.$toko->jam_buka : 'Jam buka belum diisi.' }}
                        </div>
                        <div class="mini-note">
                            <i class="bi bi-bag-check">
                            </i>
                            Tidak ada pengiriman. Pembeli mengambil pesanan langsung di toko.
                        </div>
                        <div class="pickup-actions"><small id="pickupFeedback" class="local-feedback" role="status" hidden></small><button class="btn btn-primary" form="profilForm" type="submit"><i class="bi bi-check2"></i> Simpan Lokasi</button>
                        </div>
                    </section>
                    <section class="card hours-panel">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title"><i class="bi bi-clock"></i><span>Jam Operasional</span>
                                </h2>
                                <p class="card-sub">Waktu pelayanan toko</p>
                            </div>
                        </div>
@php
$hoursRaw = (string) $toko->jam_buka;
preg_match_all('/(?:[01]?[0-9]|2[0-3])[:.][0-5][0-9]/', $hoursRaw, $hoursMatches);
$hoursParts = array_map(fn($v) => str_pad(str_replace('.', ':', $v), 5, '0', STR_PAD_LEFT), $hoursMatches[0]);
@endphp
<input type="hidden" form="profilForm" name="jam_buka" value="{{ $hoursRaw }}">
                        <div class="hours-fields">
@foreach(['open'=>'Jam buka','close'=>'Jam tutup'] as $key=>$label)
<label class="field"><span>{{ $label }}</span><input class="profile-data-input" type="time" id="hours-{{ $key }}" value="{{ $hoursParts[$loop->index] ?? '' }}" required><span class="profile-display" data-hour="{{ $key }}"><i class="bi bi-clock"></i> <span>{{ $hoursParts[$loop->index] ?? 'Belum diisi' }}</span></span></label>
@endforeach
                        </div>
                        <div class="hours-actions form-foot"><small id="hoursFeedback" role="status" hidden></small><button class="btn btn-primary" form="profilForm" type="submit">Simpan Perubahan</button>
                        </div>
                    </section>
                    <section class="card account-settings">
                        <div class="card-head">
                            <div>
                                <h2 class="card-title"><i class="bi bi-shield-check"></i><span>Pengaturan Akun</span>
                                </h2>
                                <p class="card-sub">Keamanan dan akses akun</p>
                            </div>
                        </div>
<details name="merchant-account-settings" class="account-inline" @if($errors->getBag("password")->any() || session("profile_password")) open @endif>
<summary class="account-row account-action "><i class="bi bi-shield-lock"></i>
                        <div><strong>Ganti password</strong><small>Perbarui keamanan akun</small>
                        </div>
<i class="bi bi-chevron-right"></i></summary>
                        <form class="inline-account-form" data-ajax="password" novalidate method="post" action="{{ route('merchant.profil.password') }}">@csrf

                            <div class="account-info"><i class="bi bi-shield-check" aria-hidden="true"></i>
                                <div><strong>Perbarui password</strong>
                                    <p>Gunakan password yang kuat untuk melindungi akun toko.</p>
                                </div>
                            </div>
                            <div class="field">
    <label for="merchant-current_password">Password saat ini</label>
                                <div class="password-input-wrap">
        <input id="merchant-current_password" type="password" name="current_password" autocomplete="current-password" required>
        <button type="button" class="password-toggle" data-password-toggle aria-controls="merchant-current_password" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                </div>
                            </div>
                            <div class="field">
    <label for="merchant-password">Password baru</label>
                                <div class="password-input-wrap">
        <input id="merchant-password" type="password" name="password" autocomplete="new-password" minlength="8" required>
        <button type="button" class="password-toggle" data-password-toggle aria-controls="merchant-password" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                </div>
                            </div>
<small>Minimal 8 karakter, satu huruf kapital dan satu angka.</small>
                            <div class="field">
    <label for="merchant-password_confirmation">Konfirmasi password baru</label>
                                <div class="password-input-wrap">
        <input id="merchant-password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        <button type="button" class="password-toggle" data-password-toggle aria-controls="merchant-password_confirmation" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                </div>
                            </div>
@foreach($errors->getBag('password')->all() as $message)<p class="text-danger" role="alert">{{ $message }}</p>@endforeach
@if(session("profile_password"))<small class="local-feedback profile-feedback-success" role="status" data-dismiss-success>{{ session("profile_password") }}</small>@endif
                            <div class="inline-actions"><button type="button" class="btn btn-primary account-cancel" data-close-inline>Batal</button><button type="submit" class="btn btn-primary">Simpan password</button>
                            </div>
                        </form></details>
<details name="merchant-account-settings" class="account-inline" >
<summary class="account-row account-action "><i class="bi bi-box-arrow-right"></i>
                        <div><strong>Keluar akun</strong><small>Akhiri sesi saat ini</small>
                        </div>
<i class="bi bi-chevron-right"></i></summary>
                        <form class="inline-account-form" method="post" action="{{ route('merchant.logout') }}">@csrf

                            <div class="account-info"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                <div><strong>Keluar dari sesi ini?</strong>
                                    <p>Pastikan perubahan profil sudah disimpan sebelum keluar. Kamu dapat masuk kembali kapan saja.</p>
                                </div>
                            </div>
@foreach($errors->getBag('logout')->all() as $message)<p class="text-danger" role="alert">{{ $message }}</p>@endforeach
                            <div class="inline-actions"><button type="button" class="btn btn-primary account-cancel" data-close-inline>Batal</button><button type="submit" class="btn btn-primary">Keluar</button>
                            </div>
                        </form></details>
<details name="merchant-account-settings" class="account-inline" @if($errors->getBag("delete")->any()) open @endif>
<summary class="account-row account-action danger-row"><i class="bi bi-trash"></i>
                        <div><strong>Hapus akun</strong><small>Penghapusan akun secara permanen</small>
                        </div>
<i class="bi bi-chevron-right"></i></summary>
                        <form class="inline-account-form" data-ajax="delete" method="post" action="{{ route('merchant.profil.destroy') }}">@csrf

@method('DELETE')<div class="account-warning"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                <div><strong>Penghapusan akun bersifat permanen</strong>
                                    <p>Akun dengan riwayat transaksi atau ulasan tidak dapat langsung dihapus.</p>
                                </div>
                            </div>
@foreach($errors->getBag('delete')->all() as $message)<p class="text-danger" role="alert">{{ $message }}</p>@endforeach
                            <div class="inline-actions"><button type="button" class="btn btn-primary account-cancel" data-close-inline>Batal</button><button type="submit" class="btn btn-primary account-delete">Hapus</button>
                            </div>
                        </form></details>
                    </section>
                </div>
            </main>
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/profil.js')
@vite('resources/js/merchant/merchant.js')

    </body>
</html>
