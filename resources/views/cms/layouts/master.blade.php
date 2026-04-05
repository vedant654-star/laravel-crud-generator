<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'A Laravel CMS')">

    <title>@yield('title', 'Laravel')</title>

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- CMS CSS --}}
    <link rel="stylesheet" href="{{ asset('vendor/cms/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/cms/css/style.css') }}">

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
</head>
<body class="@yield('body_class', 'page')">

    {{-- Header --}}
    @include('cms.layouts.partials.header')

    {{-- Navigation --}}
    @include('cms.layouts.partials.navigation')

    {{-- Main --}}
    <main id="main-content" class="cms-main">
        <div class="container">
            <div class="row">

                {{-- Content Area --}}
                <div class="{{ config('cms.sidebar_enabled', true) ? 'col-lg-8' : 'col-12' }}">
                    @yield('content')
                </div>

                {{-- Sidebar --}}
                @if(config('cms.sidebar_enabled', true))
                <div class="col-lg-4">
                    @include('cms.layouts.partials.sidebar')
                </div>
                @endif

            </div>
        </div>
    </main>

    {{-- Footer --}}
    @include('cms.layouts.partials.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- CMS JS --}}
    <script src="{{ asset('vendor/cms/js/theme.js') }}"></script>

    @stack('scripts')
</body>
</html>
