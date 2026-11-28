<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark theme-gold" x-data="themeManager()" :class="{ 'dark': darkMode, 'light': !darkMode, 'theme-gold': themeColor === 'gold', 'theme-green': themeColor === 'green', 'theme-ivory': themeColor === 'ivory', 'theme-navy': themeColor === 'navy' }" :data-theme-color="themeColor">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        (function() {
            try {
                var savedDark = localStorage.getItem('ggl_theme');
                if (savedDark === 'light') {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                } else {
                    document.documentElement.classList.remove('light');
                    document.documentElement.classList.add('dark');
                }

                var validThemes = ['gold', 'green', 'ivory', 'navy'];
                var savedColor = localStorage.getItem('ggl_theme_color');
                var activeColor = validThemes.indexOf(savedColor) !== -1 ? savedColor : 'gold';

                validThemes.forEach(function(t) {
                    document.documentElement.classList.remove('theme-' + t);
                });
                document.documentElement.classList.add('theme-' + activeColor);
                document.documentElement.setAttribute('data-theme-color', activeColor);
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
    <link rel="icon" type="image/png" href="{{ asset(config('brand.favicon')) }}">
    <link rel="apple-touch-icon" href="{{ asset(config('brand.apple_touch_icon')) }}">

    <!-- Assets defined by child layouts -->
    @yield('assets')

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-black text-dark-text antialiased selection:bg-gold-500 selection:text-black min-h-screen flex flex-col overflow-x-hidden w-full max-w-full">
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
