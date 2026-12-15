
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password | PANGANKU</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Auth -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

    <main class="auth-container">

        <!-- PANEL KIRI -->
        <section class="brand-panel">

            <div class="brand-content">

                <img
                    src="{{ asset('assets/images/logo.webp') }}"
                    alt="Logo PANGANKU"
                    class="brand-logo"
                >

                <h1>
                    <span class="pangan">PANGAN</span><span class="ku">KU</span>
                </h1>

                <p>
                    Too Good to Go to Waste
                </p>

            </div>

            <div class="brand-footer">
                <p>© 2026 PANGANKU. All rights reserved.</p>
            </div>

        </section>


        <!-- PANEL KANAN -->
        <section class="form-panel">

            <div class="auth-form">

                <!-- HEADING -->
                <div class="form-heading">

                    <h2>Lupa Password?</h2>

                    <p>
                        Jangan khawatir! Masukkan alamat email
                        yang terdaftar dan kami akan mengirimkan
                        tautan untuk mengatur ulang password-mu.
                    </p>

                </div>


                <!-- FORM EMAIL -->
                <form action="#" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="email" class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Masukkan email terdaftar"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >

                        @error('email')
                            <small class="input-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <!-- TOMBOL KIRIM -->
                    <button type="submit" class="btn-auth">
                        Kirim Link Reset Password
                    </button>

                </form>


                <!-- KEMBALI KE LOGIN -->
                <div class="auth-switch">

                    <p>
                        Ingat password-mu?
                        <a href="{{ url('/login') }}">
                            Kembali ke Login
                        </a>
                    </p>

                </div>

            </div>

        </section>

    </main>

</body>
</html>
