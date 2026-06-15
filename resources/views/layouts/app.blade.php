<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'The Mist Hotel')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/glightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/daterangepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stylesheet.css') }}">
    @stack('styles')
</head>
<body>

    {{-- Preloader --}}
    <div class="preloader">
        <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
    </div>

    <div id="main-wrapper">
        {{-- Conditionally include header --}}
        @if(!request()->routeIs('coming-soon', 'admin.*') && !view()->shared('hideHeader', false))
            @include('components.header')
        @endif

        @yield('content')

        {{-- Conditionally include footer --}}
        @if(!request()->routeIs('coming-soon', 'admin.*') && !view()->shared('hideFooter', false))
            @include('components.footer')
        @endif
    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('js/glightbox.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
    @stack('scripts')
</body>
</html>
