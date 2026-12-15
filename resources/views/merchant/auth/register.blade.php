<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Penjual | PANGANKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/merchant/auth.css') }}">
    </head>

    <body>

        <main class="auth-container">

            <section class="brand-panel">
                <div class="brand-content">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Logo PANGANKU" class="brand-logo">

                    <h1>
                    <span class="pangan">PANGAN</span><span class="ku">KU</span>
                    </h1>

                    <p>Too Good to Go to Waste</p>
                </div>

            </section>

            <section class="form-panel">
                <div class="auth-form">

                    <div class="form-heading">
                        <h2>Daftar sebagai Penjual</h2>
                        <p>Bergabunglah bersama PANGANKU dan mulai jual produk panganmu!</p>
                    </div>

                    <form action="{{ route('merchant.register.store') }}" method="POST">
                    @csrf

                        <div class="form-group">
                        <label for="nama_merchant" class="form-label">Nama Toko / Merchant</label>

                        <input
                            type="text"
                            id="nama_merchant"
                            name="nama_merchant"
                            class="form-control @error('nama_merchant') is-invalid @enderror"
                            placeholder="Masukkan nama toko"
                            value="{{ old('nama_merchant') }}"
                            required
                            autocomplete="organization"
                        >

                        @error('nama_merchant')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                        </div>

                        <div class="form-group">
                        <label for="email" class="form-label">Email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >

                        @error('email')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                        </div>

                        <div class="form-group">
                        <label for="no_hp" class="form-label">Nomor HP</label>

                        <input
                            type="tel"
                            id="no_hp"
                            name="no_hp"
                            class="form-control @error('no_hp') is-invalid @enderror"
                            placeholder="Contoh: 081234567890"
                            value="{{ old('no_hp') }}"
                            required
                            autocomplete="tel"
                        >

                        @error('no_hp')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                        </div>

                        <div class="form-group">
                        <label for="password" class="form-label">Password</label>

                            <div class="position-relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                                minlength="8"
                                pattern="(?=.*[A-Z])(?=.*[0-9]).{8,}"
                                title="Password minimal 8 karakter, mengandung 1 huruf kapital dan 1 angka."
                                autocomplete="new-password"
                            >

                            <i
                                class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('password', this)"
                                style="cursor: pointer; z-index: 5;"
                            ></i>
                            </div>

                            <div class="password-requirements">
                                <p>Password harus memenuhi:</p>
                                <ul>
                                    <li>Minimal 8 karakter</li>
                                    <li>Minimal 1 huruf kapital (A-Z)</li>
                                    <li>Minimal 1 angka (0-9)</li>
                                </ul>
                            </div>

                        @error('password')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                        </div>

                        <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>

                            <div class="position-relative">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Masukkan ulang password"
                                required
                                autocomplete="new-password"
                            >

                            <i
                                class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('password_confirmation', this)"
                                style="cursor: pointer; z-index: 5;"
                            ></i>
                            </div>
                        </div>

                    <button type="submit" class="btn-auth">
                        Daftar sebagai Penjual
                    </button>

                    </form>

                    <div class="auth-switch">
                        <p>
                        Sudah punya akun penjual?
                        <a href="{{ route('merchant.login') }}">Masuk di sini</a>
                        </p>

                    </div>

                </div>
            </section>

        </main>

    @vite('resources/js/merchant/auth.js')

    </body>
</html>
