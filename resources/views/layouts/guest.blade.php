<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Laravel')</title>

    {{-- Theme CSS --}}
    <link rel="stylesheet" href="{{ asset('vendor/crud-theme/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/crud-theme/css/theme.css') }}">

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body class="theme-dark guest-layout">

    <div class="guest-wrapper d-flex align-items-center justify-content-center min-vh-100">
        <div class="guest-card">

            {{-- Logo --}}
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="guest-logo">
                    <span class="fw-bold fs-4">Laravel</span>
                </a>
            </div>

            {{-- Page Content --}}
            @yield('content')

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Theme JS --}}
    <script src="{{ asset('vendor/crud-theme/js/theme.js') }}"></script>

    @stack('scripts')
</body>
</html>
