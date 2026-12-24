<!doctype html>
<html>
    <head lang="{{ app()->getLocale() }}">
        <meta charset="utf-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="robots" content="noindex, nofollow">

        <meta name="no-files-found" content="@lang('a.nofilesfound')">


        <title>@yield('title') {{ env('APP_NAME') }}</title>

        @yield('css_before')
        <link rel="shortcut icon" href="{{ asset('media/favicons/favicon.png') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400italic,600,700%7COpen+Sans:300,400,400italic,600,700">
        <link rel="stylesheet" id="css-main" href="{{ mix('/css/oneui.css') }}">
        <link rel="stylesheet" href="{{ asset('js/plugins/cropperjs/cropper.min.css') }}">
        @yield('css_after')

        @if(Auth::user()->theme !== '' && Auth::user()->theme !== NULL)
        <link rel="stylesheet" id="css-theme" href="{{ asset('css/themes/' . Auth::user()->theme . '.css') }}">
        @endif
        
        <script>window.Laravel = {!! json_encode(['csrfToken' => csrf_token(),]) !!};</script>
    </head>
    <body>
        <div id="page-container" class="sidebar-o enable-page-overlay sidebar-dark side-scroll page-header-fixed sidebar-mini">
            @include('layouts.components.overlay')
            @include('layouts.components.sidebar')
            @include('layouts.components.header')

            <main id="main-container">
                @yield('content')
            </main>

            @include('layouts.components.footer')
        </div>
        
        <script src="{{ mix('js/oneui.app.js') }}"></script>
        <script src="{{ mix('js/laravel.app.js') }}"></script>
        <script src="{{ asset('js/plugins/dragula.js') }}"></script>
        <script src="{{ asset('js/plugins/cropperjs/cropper.min.js') }}"></script>
        @yield('js_after')
        <script src="{{ asset('js/app.js') }}"></script>
        @include('layouts.components.media')
        @yield('js_afterall')
    </body>
</html>
