<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PANGANKU')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/merchant/navbar.css') }}">

    <link rel="stylesheet" href="{{ asset('css/merchant/layout/'.str_replace('merchant.', '', request()->route()->getName()).'.css') }}">
    @stack('styles')
<link rel="stylesheet" href="{{ asset('css/merchant/local-feedback.css') }}?v=4">
<link rel="stylesheet" href="{{ asset('css/merchant/button-motion.css') }}?v=1">
    </head>

    <body class="seller-app">

    @include('partials.navbar-merchant')

        <div class="seller-content">
        @if (session('status'))
            <div hidden data-merchant-flash="success">
                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                {{ session('status') }}
            </div>
        @endif

        @if (isset($errors) && $errors->any())
            <div hidden data-merchant-flash="error">
                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
        </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

@vite('resources/js/merchant/merchant.js')
    </body>
</html>
