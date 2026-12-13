<!doctype html>
@php($site = App\Models\SiteSetting::current())
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="author" content="Amos Vhanda">
        <meta name="description" content="{{ Str::limit(strip_tags(trim(View::yieldContent('meta_description')) ?: ($site->meta_description ?: ($site->tagline ?: 'Book your stay at ' . $site->name))), 300) }}">
        @include('partials.seo')
        @if ($site->meta_keywords)<meta name="keywords" content="{{ $site->meta_keywords }}">@endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="dns-prefetch" href="https://fonts.gstatic.com">
        @if (request()->routeIs('home') || request()->is('/'))
            <link rel="preload" as="image" href="{{ $site->heroImageUrl() }}" fetchpriority="high">
        @endif

        {{-- Critical CSS first — everything else deferred --}}
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/boxicons.min.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/responsive.css') }}">
        <link rel="stylesheet" href="{{ asset('hms-tokens.css') }}?v=6">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/hms.css') }}?v=13">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/hms-premium.css') }}?v=20">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/hms-mobile.css') }}?v=3">
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT@0,9..144,300;0,9..144,400;0,9..144,500;1,9..144,300&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">

        {{-- Non-critical theme CSS — load without blocking first paint --}}
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/fonts/flaticon.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/magnific-popup.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.theme.default.min.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/nice-select.min.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/meanmenu.css') }}?v=2" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/jquery-ui.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/theme-dark.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/toastr.css') }}" media="print" onload="this.media='all'">
        {{-- Final chrome lock: must follow deferred theme sheets so the bar never flashes black --}}
        <link rel="stylesheet" href="{{ asset('frontend/assets/css/hms-mobile.css') }}?v=3" media="print" onload="this.media='all'">
        <noscript>
            <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}">
            <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
            <link rel="stylesheet" href="{{ asset('frontend/assets/css/jquery-ui.css') }}">
            <link rel="stylesheet" href="{{ asset('frontend/assets/css/theme-dark.css') }}">
            <link rel="stylesheet" href="{{ asset('frontend/assets/css/hms-mobile.css') }}?v=3">
        </noscript>

        @include('partials.theme-vars')
        <script>
            (function () {
                var saved = null;
                try { saved = localStorage.getItem('theme'); } catch (e) {}
                var dark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = saved === 'theme-dark' || saved === 'theme-light'
                    ? saved
                    : (dark ? 'theme-dark' : 'theme-light');
                document.documentElement.className = theme;
            })();
        </script>

        @include('partials.favicons', ['iconSite' => $site])

        <title>@hasSection('title')@yield('title') | @endif{{ $site->meta_title ?: $site->name }}</title>
        @if ($site->custom_css)<style>{!! $site->custom_css !!}</style>@endif
        <style>
            /* Never trap visitors behind a full-page spinner waiting for every image */
            .preloader{display:none!important}
        </style>
    </head>
    <body>

        <!-- Top Header Start -->
        @include('frontend.body.header')
        <!-- Top Header End -->

        @include('partials.demo-access')

        <!-- Start Navbar Area -->
        @include('frontend.body.navbar')
        <!-- End Navbar Area -->

        @yield('main')

        <!-- Footer Area -->
        @include('frontend.body.footer')
        <!-- Footer Area End -->

        <script src="{{ asset('frontend/assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/jquery.magnific-popup.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/jquery.nice-select.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/wow.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/jquery-ui.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/meanmenu.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/jquery.ajaxchimp.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/form-validator.min.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/contact-form-script.js') }}" defer></script>
        <script src="{{ asset('frontend/assets/js/custom.js') }}?v=10"></script>
        <script src="{{ asset('frontend/assets/js/hms-premium.js') }}?v=4" defer></script>
        <script src="{{ asset('frontend/assets/js/toastr.min.js') }}" defer></script>

<script>
    @if (Session::has('message'))
        (function () {
            function show() {
                var type = @json(Session::get('alert-type', 'info'));
                var msg = @json(Session::get('message'));
                if (window.toastr) (toastr[type] || toastr.info)(msg);
            }
            if (window.toastr) show(); else window.addEventListener('load', show);
        })();
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            (function () {
                var msg = @json($error);
                function show() { if (window.toastr) toastr.error(msg); }
                if (window.toastr) show(); else window.addEventListener('load', show);
            })();
        @endforeach
    @endif
</script>
@stack('scripts')

        @if ($site->whatsappDigits())
            <a class="hms-wa-float" href="{{ \App\Support\Phone::whatsappLink($site->whatsappDigits(), 'Hi ' . $site->name . ', I have a question about a stay.') }}"
               target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"><i class="bx bxl-whatsapp"></i><span>WhatsApp</span></a>
            <style>
                .hms-wa-float{position:fixed;right:18px;bottom:18px;z-index:999;display:flex;align-items:center;gap:8px;background:#1f3a2b;color:#f4f3ec!important;
                    border-radius:999px;padding:11px 16px 11px 13px;font:500 14px/1 "Hanken Grotesk",system-ui,sans-serif;letter-spacing:.01em;
                    box-shadow:0 10px 28px rgba(20,36,27,.22);text-decoration:none;border:1px solid rgba(244,243,236,.12)}
                .hms-wa-float i{font-size:22px;line-height:1;color:#c9b88a}
                .hms-wa-float:hover{background:#2f5d3f;color:#fff!important}
                @media (max-width:575px){.hms-wa-float span{display:none}.hms-wa-float{padding:13px}}
            </style>
        @endif
    </body>
</html>
