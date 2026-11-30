<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if(request()->isSecure())
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function() {
            try {
                // Clear any stored dark/alternate theme preference to ensure pristine signature brand theme
                localStorage.removeItem('ggl_theme');
                localStorage.removeItem('ggl_theme_color');
                document.documentElement.classList.remove('theme-gold', 'theme-green', 'theme-ivory', 'theme-navy');
                if (window.location.pathname.indexOf('/admin') !== -1 && localStorage.getItem('ggl_admin_dark') === 'true') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.classList.remove('light');
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                }
            } catch (e) {}
        })();
        window.APP_URL = "{{ rtrim(url('/'), '/') }}";
        window.GGL_ROUTES = {
            wishlistToggle: "{{ route('site.wishlist.toggle') }}",
            wishlistData: "{{ route('site.wishlist.data') }}",
            cartAdd: "{{ route('site.cart.add') }}",
            cartData: "{{ route('site.cart.data') }}",
            checkout: "{{ route('site.checkout.index') }}",
            cartIndex: "{{ route('site.cart.index') }}"
        };
    </script>

    <!-- SEO Meta Partial -->
    @include('global.partials.seo', [
        'title' => $title ?? null,
        'description' => $description ?? 'Golden Green Leaf (GGL™) - Luxury Natural Products.',
        'image' => $image ?? null,
    ])

    <!-- Favicon & Icons -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo/favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/logo/favicon-16x16.png') }}?v=2">
    <link rel="icon" type="image/png" href="{{ asset('assets/logo/favicon.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/logo/apple-touch-icon.png') }}?v=2">

    <!-- Assets defined by child layouts -->
    @yield('assets')

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-white text-[#292D27] antialiased selection:bg-[#174D35] selection:text-white min-h-screen flex flex-col overflow-x-clip w-full max-w-full">
    <!-- Branded Loading Screen -->
    @include('global.partials.loading-screen')

    <!-- Flash Notifications & Toast System -->
    @include('global.partials.flash')
    @include('global.components.toast')

    <!-- Main Content Yield -->
    @yield('body')

    @stack('scripts')
</body>
</html>
