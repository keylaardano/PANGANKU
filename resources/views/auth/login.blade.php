
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | PANGANKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

    <main class="auth-container">

        <section class="brand-panel">
            <div class="brand-content">

                <img
                    src="{{ asset('assets/images/logo.webp') }}"
                    alt="Logo PANGANKU"
                    class="brand-logo"
                >

                <h1><span class="pangan">PANGAN</span><span class="ku">KU</span></h1>
                <p>Too Good to Go to Waste</p>

            </div>

            <div class="brand-footer">
                <p>© 2026 PANGANKU.</p>
            </div>
        </section>



        <section class="form-panel">

            <div class="auth-form">
                <div class="form-heading">
                    <h2>Selamat Datang!</h2>
                    <p>Masuk ke akunmu untuk melanjutkan bersama PANGANKU.</p>
                </div>

                
                <form action="{{ route('login.store') }}" method="POST">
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
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >

                        @error('email')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                    </div>


                    <div class="form-group">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="position-relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >

                            <i
                                class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                                onclick="togglePassword('password', this)"
                                style="cursor: pointer; z-index: 5;"
                            ></i>
                        </div>

                        @error('password')
                            <small class="input-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-options">
                        <a href="{{ url('/forgot-password') }}">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-auth">Masuk</button>
                </form>
                <div class="auth-switch">
                    <p>Belum punya akun? 
                        <a href="{{ url('/register') }}">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </section>

    </main>

    <script>
        function togglePassword(id, icon) {
            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>
</html>
