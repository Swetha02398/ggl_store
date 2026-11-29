@extends('global.layouts.base')

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js', 'resources/js/site.js'])
@endsection

@section('body')
<div x-data="{ mobileMenu: false, searchOpen: false, cartDrawer: false }" class="flex flex-col min-h-screen">

    <!-- Fixed Glass Header -->
    <header class="fixed top-0 inset-x-0 z-40 w-full glass-header transition-all duration-300 shadow-md">
        <!-- Top bar notice / contact marquee -->
        <div class="bg-black/90 border-b border-gold-500/10 text-xs py-1.5 px-3 sm:px-6 lg:px-8 text-center">
            <div class="w-full flex items-center justify-between text-dark-muted gap-2">
                <div class="flex items-center gap-2 sm:gap-4 text-[10px] sm:text-[11px] tracking-wider uppercase font-heading truncate">
                    <span class="flex items-center gap-1.5 text-gold-400 whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-leaf-500 animate-ping"></span>
                        {{ __('Pure Nature & Tradition') }}
                    </span>
                    <span class="hidden md:inline text-gold-500/30">|</span>
                    <span class="hidden md:inline">{{ __('Pudukkottai, Tamil Nadu') }}</span>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 text-[11px] shrink-0">
                    <span class="hidden sm:inline">{{ __('Support:') }} <a href="tel:{{ config('brand.phones.primary') }}" class="text-gold-300 hover:underline">{{ config('brand.phones.primary') }}</a></span>
                    <!-- Theme Color Palette Switcher (Desktop only - Mobile has full theme grid in menu drawer) -->
                    <div class="hidden sm:inline-block">
                        @include('site.components.theme-switcher')
                    </div>

                    <!-- Language Switcher (Visible across mobile & desktop) -->
                    <div>
                        @include('site.components.language-switcher')
                    </div>
                    <!-- Theme Toggle Button -->
                    <button @click="toggle()" class="flex items-center gap-1 text-gold-400 hover:text-gold-300 transition px-1.5 sm:px-2 py-0.5 rounded border border-gold-500/20 text-[10px] uppercase tracking-wider" title="Toggle Light/Dark">
                        <span x-show="darkMode">☀ <span class="hidden xs:inline">Light</span></span>
                        <span x-show="!darkMode">🌙 <span class="hidden xs:inline">Dark</span></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="w-full px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2">
                
                <!-- Brand Logo (Compact height on mobile, preserved aspect ratio 748x1280) -->
                <a href="{{ route('site.home') }}" class="flex items-center gap-2 sm:gap-3 group py-1 min-w-0">
                    <img src="{{ asset($brandLogoDark ?? config('brand.logo_dark')) }}" 
                         alt="{{ config('brand.name') }}" 
                         class="h-10 sm:h-12 md:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-105 shrink-0"
                         style="aspect-ratio: 748 / 1280;">
                    <div class="flex flex-col min-w-0">
                        <span class="font-heading text-sm sm:text-lg md:text-xl font-bold tracking-wider gold-gradient-text uppercase truncate">
                            {{ config('brand.name') }}
                        </span>
                        <span class="text-[8px] sm:text-[9px] tracking-widest text-leaf-400 uppercase -mt-0.5 sm:-mt-1 font-semibold truncate">
                            {{ __('Natural • Heritage • Purity') }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('site.home') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.home') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        {{ __('Home') }}
                    </a>
                    <a href="{{ route('site.pages.about') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.pages.about') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        {{ __('About') }}
                    </a>
                    <a href="{{ route('site.categories.index') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.categories.*') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        {{ __('Categories') }}
                    </a>
                    <a href="{{ route('site.products.index') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.products.*') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        {{ __('Shop') }}
                    </a>
                    <a href="{{ route('site.offers') }}" class="relative transition hover:text-amber-300 {{ request()->routeIs('site.offers') ? 'text-amber-400 font-bold' : 'text-dark-text' }}">
                        <span class="flex items-center gap-1.5">
                            <span>{{ __('Offers') }}</span>
                            <span class="px-1.5 py-0.2 rounded-full text-[9px] font-bold uppercase tracking-wider bg-gradient-to-r from-amber-500 to-amber-600 text-black shadow-xs animate-pulse">Hot</span>
                        </span>
                    </a>
                    <a href="{{ route('site.contact') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.contact') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        {{ __('Contact') }}
                    </a>
                </nav>

                <!-- Actions: Search, Cart, Account, Mobile Hamburger -->
                <div class="flex items-center gap-1 sm:gap-3 shrink-0">
                    
                    <!-- Search Icon -->
                    <a href="{{ route('site.search') }}" class="p-1.5 sm:p-2 text-dark-muted hover:text-gold-400 transition" title="{{ __('Search catalog') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </a>

                    <!-- Wishlist Icon with Live Badge Counter -->
                    <a href="{{ route('site.wishlist.index') }}" class="relative p-1.5 sm:p-2 text-dark-muted hover:text-red-400 transition" title="{{ __('My Wishlist') }}">
                        <svg class="w-5 h-5 {{ ($wishlistCount ?? 0) > 0 ? 'text-red-400' : '' }}" fill="{{ ($wishlistCount ?? 0) > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span id="global-wishlist-count" class="absolute top-0 right-0 sm:top-0.5 sm:right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm transition-all"
                              style="{{ ($wishlistCount ?? 0) > 0 ? '' : 'display: none;' }}">
                            {{ $wishlistCount ?? 0 }}
                        </span>
                    </a>

                    <!-- Cart with Animated Badge & Mini-Cart Drawer Trigger -->
                    <button type="button" @click="cartDrawer = true" class="relative p-1.5 sm:p-2 text-dark-muted hover:text-gold-400 transition cursor-pointer" title="{{ __('Open Shopping Bag') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="absolute top-0 right-0 sm:top-0.5 sm:right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-leaf-500 text-[10px] font-bold text-white shadow-green-glow">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </button>

                    <!-- Customer Account Dropdown / Auth Link -->
                    @auth('web')
                        <div x-data="{ userMenu: false }" class="relative">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-1.5 p-1 sm:p-1.5 rounded-lg border border-gold-500/30 text-xs font-medium text-gold-300 hover:border-gold-400 transition">
                                <span class="w-6 h-6 rounded-full bg-gold-gradient text-black flex items-center justify-center font-bold text-[11px]">
                                    {{ substr(auth('web')->user()->name, 0, 1) }}
                                </span>
                                <span class="hidden md:inline">{{ auth('web')->user()->name }}</span>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="userMenu" @click.outside="userMenu = false" x-cloak
                                 class="absolute right-0 mt-2 w-48 rounded-xl glass-card border border-gold-500/30 p-2 shadow-2xl z-50">
                                <a href="{{ route('site.account.profile') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">{{ __('My Profile') }}</a>
                                <a href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">
                                    <span>{{ __('My Wishlist') }}</span>
                                    <span class="px-1.5 py-0.2 rounded-full bg-red-500/20 text-red-400 text-[10px] font-bold">{{ $wishlistCount ?? 0 }}</span>
                                </a>
                                <a href="{{ route('site.orders.history') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">{{ __('Order History') }}</a>
                                <form method="POST" action="{{ route('site.logout') }}" class="mt-1 pt-1 border-t border-gold-500/10">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs rounded-lg hover:bg-red-500/10 text-red-400 transition">
                                        {{ __('Sign Out') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('site.login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 rounded-lg border border-gold-500/40 text-gold-400 hover:text-black hover:bg-gold-gradient text-xs uppercase tracking-wider font-semibold transition duration-200">
                            {{ __('Sign In') }}
                        </a>
                    @endauth

                    <!-- Mobile Menu Hamburger Button -->
                    <button @click="mobileMenu = true" class="lg:hidden p-1.5 sm:p-2 text-dark-muted hover:text-gold-400 transition cursor-pointer" aria-label="Open navigation menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Header Spacer to prevent content overlapping fixed header -->
    <div class="h-[92px] sm:h-[110px] w-full shrink-0" aria-hidden="true"></div>

    <!-- Mobile Slide-in Menu Drawer (Root level overlay, z-[100]) -->
    <div x-show="mobileMenu" 
         x-cloak
         class="fixed inset-0 z-[100] lg:hidden" 
         style="display: none;">
        <!-- Backdrop -->
        <div x-show="mobileMenu"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/85 backdrop-blur-md" 
             @click="mobileMenu = false"></div>

        <!-- Drawer Panel with Smooth Slide Transition -->
        <div x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed inset-y-0 right-0 w-full max-w-xs bg-[#0c0c0c] border-l border-gold-500/30 p-6 shadow-2xl flex flex-col justify-between overflow-y-auto text-white z-10">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-gold-500/20">
                    <div class="flex items-center gap-2">
                        <img :src="darkMode ? '{{ asset(config('brand.logo_dark')) }}' : '{{ asset(config('brand.logo_light')) }}'" 
                             src="{{ asset(config('brand.logo_dark')) }}" 
                             alt="Logo" class="h-10 w-auto" style="aspect-ratio: 748/1280;">
                        <span class="font-heading text-sm font-bold gold-gradient-text uppercase">GGL™</span>
                    </div>
                    <div class="flex items-center gap-3">
                        @include('site.components.language-switcher')
                        <button @click="mobileMenu = false" class="text-dark-muted hover:text-white text-2xl leading-none">&times;</button>
                    </div>
                </div>

                <!-- Theme & Appearance Controls for Mobile -->
                <div class="mt-4 p-3 rounded-xl bg-dark-surface/60 border border-gold-500/20 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-semibold text-dark-muted uppercase tracking-wider">{{ __('Brand Theme') }}</span>
                        <span class="text-[10px] text-gold-400 font-bold uppercase" x-text="currentThemeName"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-1.5 pt-1">
                        <button type="button" 
                                @click="setThemeColor('gold')" 
                                :class="themeColor === 'gold' ? 'border-amber-400 bg-amber-500/20 font-bold text-white shadow-sm' : 'border-white/10 hover:border-gold-500/30 text-dark-muted'"
                                class="flex items-center gap-2 p-2 rounded-lg border text-left text-[11px] transition">
                            <span class="w-3 h-3 rounded-full bg-gradient-to-br from-yellow-300 via-amber-400 to-amber-600 shrink-0"></span>
                            <span class="truncate">Royal Gold</span>
                        </button>
                        <button type="button" 
                                @click="setThemeColor('green')" 
                                :class="themeColor === 'green' ? 'border-emerald-400 bg-emerald-500/20 font-bold text-white shadow-sm' : 'border-white/10 hover:border-leaf-500/30 text-dark-muted'"
                                class="flex items-center gap-2 p-2 rounded-lg border text-left text-[11px] transition">
                            <span class="w-3 h-3 rounded-full bg-gradient-to-br from-lime-300 via-emerald-400 to-green-600 shrink-0"></span>
                            <span class="truncate">Golden Green</span>
                        </button>
                        <button type="button" 
                                @click="setThemeColor('ivory')" 
                                :class="themeColor === 'ivory' ? 'border-lime-400 bg-lime-500/20 font-bold text-white shadow-sm' : 'border-white/10 hover:border-lime-500/30 text-dark-muted'"
                                class="flex items-center gap-2 p-2 rounded-lg border text-left text-[11px] transition">
                            <span class="w-3 h-3 rounded-full bg-gradient-to-br from-amber-200 via-lime-600 to-emerald-800 shrink-0"></span>
                            <span class="truncate">Warm Ivory</span>
                        </button>
                        <button type="button" 
                                @click="setThemeColor('navy')" 
                                :class="themeColor === 'navy' ? 'border-blue-400 bg-blue-500/20 font-bold text-white shadow-sm' : 'border-white/10 hover:border-blue-500/30 text-dark-muted'"
                                class="flex items-center gap-2 p-2 rounded-lg border text-left text-[11px] transition">
                            <span class="w-3 h-3 rounded-full bg-gradient-to-br from-amber-300 via-blue-500 to-indigo-900 shrink-0"></span>
                            <span class="truncate">Midnight Navy</span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-gold-500/10">
                        <span class="text-[11px] font-semibold text-dark-muted uppercase tracking-wider">{{ __('Appearance') }}</span>
                        <button @click="toggle()" class="flex items-center gap-1.5 text-gold-400 hover:text-gold-300 transition px-2.5 py-1 rounded-full border border-gold-500/20 text-[10px] uppercase tracking-wider">
                            <span x-show="darkMode">☀ Light Mode</span>
                            <span x-show="!darkMode">🌙 Dark Mode</span>
                        </button>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex flex-col gap-4 mt-8 text-sm">
                    <a @click="mobileMenu = false" href="{{ route('site.home') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">{{ __('Home') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.pages.about') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">{{ __('About') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.categories.index') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">{{ __('Categories') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.products.index') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">{{ __('Shop') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.offers') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-amber-300 hover:bg-amber-500/10 font-medium">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('Offers & Deals') }}</span>
                        </span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-gradient-to-r from-amber-500 to-amber-600 text-black font-bold uppercase">Hot</span>
                    </a>
                    <a @click="mobileMenu = false" href="{{ route('site.contact') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">{{ __('Contact') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-dark-text hover:text-red-400 hover:bg-red-500/10 font-medium">
                        <span>{{ __('My Wishlist') }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-500/20 text-red-400 text-xs font-bold">{{ $wishlistCount ?? 0 }}</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Footer Actions -->
            <div class="pt-6 border-t border-gold-500/20 flex flex-col gap-3">
                @auth('web')
                    <a href="{{ route('site.account.profile') }}" class="w-full py-2.5 text-center rounded-lg border border-gold-500/30 text-xs text-gold-300 font-semibold">{{ __('Account Profile') }}</a>
                    <form method="POST" action="{{ route('site.logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 text-center rounded-lg bg-red-900/40 text-red-300 text-xs font-semibold">{{ __('Sign Out') }}</button>
                    </form>
                @else
                    <a href="{{ route('site.login') }}" class="w-full py-2.5 text-center btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">{{ __('Sign In') }}</a>
                    <a href="{{ route('site.register') }}" class="w-full py-2.5 text-center btn-outline-gold rounded-lg text-xs font-semibold uppercase tracking-wider">{{ __('Create Account') }}</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mini-Cart Slide-In Drawer (Root level overlay, z-[100]) -->
    <div x-show="cartDrawer" 
         x-cloak
         class="fixed inset-0 z-[100] overflow-hidden" 
         style="display: none;">
        <!-- Backdrop -->
        <div x-show="cartDrawer"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/85 backdrop-blur-md" 
             @click="cartDrawer = false"></div>

        <!-- Drawer Container -->
        <div class="fixed inset-y-0 right-0 max-w-full flex pl-6 sm:pl-10">
            <div x-show="cartDrawer"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full"
                 class="w-[calc(100vw-2rem)] sm:w-96 max-w-md bg-[#0c0c0c] border-l border-gold-500/30 p-5 sm:p-6 shadow-2xl flex flex-col justify-between text-white"
                 @click.outside="cartDrawer = false">
                
                <!-- Drawer Header -->
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-gold-500/20">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <h3 class="font-heading text-sm font-bold gold-gradient-text uppercase">{{ __('Your Shopping Bag') }}</h3>
                        </div>
                        <button @click="cartDrawer = false" class="text-dark-muted hover:text-white text-2xl leading-none">&times;</button>
                    </div>

                    <!-- Items List -->
                    <div class="mt-4 overflow-y-auto max-h-[60vh] divide-y divide-white/5 space-y-3">
                        @if(isset($miniCart) && $miniCart->items->isNotEmpty())
                            @foreach($miniCart->items as $mItem)
                                <div class="pt-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center p-1">
                                            <img src="{{ $mItem->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                                 alt="{{ $mItem->product?->name }}" 
                                                 class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <div class="text-xs font-semibold text-white line-clamp-1">{{ $mItem->product?->name }}</div>
                                            <div class="text-[10px] text-gold-400 font-mono">{{ $mItem->variant?->label }} &bull; {{ $mItem->quantity }}x &#8377;{{ number_format($mItem->variant?->price ?? 0, 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-xs font-bold text-white block">&#8377;{{ number_format($mItem->subtotal, 2) }}</span>
                                        <form method="POST" action="{{ route('site.cart.remove') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $mItem->id }}">
                                            <button type="submit" class="text-[10px] text-red-400/80 hover:text-red-400 underline">{{ __('Remove') }}</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="py-12 text-center text-xs text-dark-muted space-y-2">
                                <p>{{ __('Your shopping bag is currently empty.') }}</p>
                                <a href="{{ route('site.products.index') }}" @click="cartDrawer = false" class="text-gold-400 hover:underline font-semibold block">{!! __('Explore our products &rarr;') !!}</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Drawer Footer -->
                @if(isset($miniCart) && $miniCart->items->isNotEmpty())
                    <div class="pt-5 border-t border-gold-500/20 space-y-3">
                        <div class="flex justify-between text-xs">
                            <span class="text-dark-muted">{{ __('Subtotal:') }}</span>
                            <span class="font-mono text-white font-bold">&#8377;{{ number_format($miniCart->subtotal, 2) }}</span>
                        </div>
                        @if($miniCart->discount > 0)
                            <div class="flex justify-between text-xs text-leaf-400">
                                <span>{{ __('Discount:') }}</span>
                                <span class="font-mono font-bold">-&#8377;{{ number_format($miniCart->discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-sm font-bold border-t border-white/5 pt-2">
                            <span class="font-heading text-white uppercase">{{ __('Total:') }}</span>
                            <span class="gold-gradient-text text-lg">&#8377;{{ number_format($miniCart->total, 2) }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2">
                            <a href="{{ route('site.cart.index') }}" @click="cartDrawer = false" class="py-2.5 text-center rounded-lg border border-gold-500/40 text-gold-300 text-xs font-semibold uppercase tracking-wider hover:bg-gold-500/10">
                                {{ __('View Bag') }}
                            </a>
                            <a href="{{ route('site.checkout.index') }}" class="py-2.5 text-center btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                                {{ __('Checkout') }}
                            </a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- Main Storefront Body Content -->
    <main class="flex-grow pb-16 lg:pb-0">
        @yield('content')
    </main>

    <!-- Storefront Luxury Footer -->
    <footer class="bg-black border-t border-gold-500/20 text-dark-muted pt-16 pb-20 lg:pb-8 relative overflow-hidden">
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-gold-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-gold-500/15">
                
                <!-- Col 1: Brand Info & Larger Logo -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($brandLogoDark ?? config('brand.logo_dark')) }}" 
                             alt="{{ config('brand.name') }}" 
                             class="h-20 w-auto object-contain"
                             style="aspect-ratio: 748 / 1280;">
                        <div>
                            <span class="font-heading text-xl font-bold gold-gradient-text tracking-wider uppercase block">
                                {{ config('brand.name') }}
                            </span>
                            <span class="text-xs text-gold-300/80 font-medium">{{ __('By :company', ['company' => config('brand.company')]) }}</span>
                        </div>
                    </div>
                    
                    <p class="text-xs leading-relaxed max-w-sm text-dark-muted/80">
                        {{ __('Pure and authentic traditional goodness directly from Tamil Nadu. Premium wood-pressed oils, rich mountain teas, filter coffees, natural forest honey, and wholesome grains.') }}
                    </p>

                    <!-- Statutory Compliance -->
                    <div class="pt-2 text-[11px] space-y-1 text-gold-400/90 font-mono">
                        <div>{{ __('GSTIN:') }} <span class="text-dark-text font-semibold">{{ \App\Models\Shared\Setting::get('gstin', config('brand.gstin')) }}</span></div>
                        <div>{{ __('FSSAI Lic No:') }} <span class="text-dark-text font-semibold">{{ \App\Models\Shared\Setting::get('fssai_licence', config('brand.fssai')) }}</span></div>
                        <div>{{ __('Trademark:') }} <span class="text-dark-text font-semibold">{{ config('brand.trademark') }}</span></div>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">{{ __('Quick Links') }}</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('site.home') }}" class="hover:text-gold-300 transition">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('site.pages.about') }}" class="hover:text-gold-300 transition">{{ __('About') }}</a></li>
                        <li><a href="{{ route('site.categories.index') }}" class="hover:text-gold-300 transition">{{ __('Categories') }}</a></li>
                        <li><a href="{{ route('site.products.index') }}" class="hover:text-gold-300 transition">{{ __('Shop') }}</a></li>
                        <li><a href="{{ route('site.contact') }}" class="hover:text-gold-300 transition">{{ __('Contact') }}</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care & Policies -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">{{ __('Policies & Care') }}</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('site.pages.privacy') }}" class="hover:text-gold-300 transition">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="{{ route('site.pages.terms') }}" class="hover:text-gold-300 transition">{{ __('Terms and Conditions') }}</a></li>
                        <li><a href="{{ route('site.pages.refund') }}" class="hover:text-gold-300 transition">{{ __('Refund') }}</a></li>
                        <li><a href="{{ route('site.orders.track') }}" class="hover:text-gold-300 transition">{{ __('Order Track') }}</a></li>
                        <li><a href="{{ route('site.pages.shipping') }}" class="hover:text-gold-300 transition">{{ __('Shipping') }}</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact Information -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">{{ __('Get In Touch') }}</h4>
                    <div class="space-y-3 text-xs leading-relaxed">
                        <p class="text-dark-muted/90">{{ app()->getLocale() === 'ta' ? (config('brand.address_ta') ?? __(config('brand.address'))) : config('brand.address') }}</p>
                        <p>
                            <span class="text-gold-400 block font-medium">{{ __('Orders & Helpline:') }}</span>
                            <a href="tel:{{ config('brand.phones.primary') }}" class="hover:text-gold-300 block">{{ config('brand.phones.primary') }}</a>
                            <a href="tel:{{ config('brand.phones.secondary') }}" class="hover:text-gold-300 block">{{ config('brand.phones.secondary') }}</a>
                        </p>
                        <p>
                            <span class="text-gold-400 block font-medium">{{ __('Email:') }}</span>
                            <a href="mailto:{{ config('brand.emails.support') }}" class="hover:text-gold-300 block">{{ config('brand.emails.support') }}</a>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Bottom: Copyright & Notice -->
            <div class="mt-8 flex flex-col md:flex-row items-center justify-between text-xs text-dark-muted gap-4">
                <p>&copy; {{ date('Y') }} {{ config('brand.name') }} ({{ config('brand.trademark') }}). {{ __('All rights reserved.') }} Sree Karkuvel Agencies.</p>
                <div class="flex items-center gap-4">
                    @include('site.components.language-switcher')
                    <p class="text-[11px] text-dark-muted/60">{{ __('Crafted with precision & purity • MRP Only Storefront') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top (Bottom to Top) Floating Button -->
    <button 
        type="button" 
        id="btn-back-to-top"
        x-data="{ visible: false }"
        x-init="window.addEventListener('scroll', () => { visible = window.pageYOffset > 250; }, { passive: true }); visible = window.pageYOffset > 250;"
        x-show="visible"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-6 scale-75"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-6 scale-75"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-20 right-4 sm:bottom-8 sm:right-8 z-40 w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center rounded-full bg-black/85 dark:bg-black/85 light:bg-white/90 border border-gold-500/40 hover:border-gold-300 text-gold-400 light:text-gold-700 hover:text-black dark:hover:text-black hover:bg-gold-gradient shadow-[0_4px_20px_rgba(0,0,0,0.5)] hover:shadow-[0_0_24px_rgba(200,168,88,0.45)] backdrop-blur-md transition-all duration-300 group cursor-pointer focus:outline-none focus:ring-2 focus:ring-gold-400"
        aria-label="{{ __('Scroll to top') }}"
        title="{{ __('Scroll to top') }}"
        style="display: none;"
    >
        <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-y-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <!-- Mobile Fixed Bottom Navigation Bar (Native App Style) -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-black/95 dark:bg-black/95 light:bg-white/95 border-t border-gold-500/25 backdrop-blur-xl px-1 sm:px-2 py-1.5 shadow-[0_-4px_24px_rgba(0,0,0,0.5)]">
        <div class="grid grid-cols-5 items-center justify-around text-center">
            
            <!-- 1. Home -->
            <a href="{{ route('site.home') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.home') ? 'text-gold-400 font-bold' : 'text-dark-muted hover:text-gold-300' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.home') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Home') }}</span>
            </a>

            <!-- 2. Categories -->
            <a href="{{ route('site.categories.index') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.categories.*') ? 'text-gold-400 font-bold' : 'text-dark-muted hover:text-gold-300' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.categories.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Categories') }}</span>
            </a>

            <!-- 3. Shop / Catalog -->
            <a href="{{ route('site.products.index') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.products.*') ? 'text-gold-400 font-bold' : 'text-dark-muted hover:text-gold-300' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.products.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Shop') }}</span>
            </a>

            <!-- 4. Wishlist with Live Counter -->
            <a href="{{ route('site.wishlist.index') }}" class="flex flex-col items-center justify-center py-1 transition relative min-w-0 {{ request()->routeIs('site.wishlist.*') ? 'text-red-400 font-bold' : 'text-dark-muted hover:text-red-400' }}">
                <div class="relative inline-block shrink-0">
                    <svg class="w-5 h-5 {{ ($wishlistCount ?? 0) > 0 ? 'text-red-400' : '' }}" fill="{{ ($wishlistCount ?? 0) > 0 || request()->routeIs('site.wishlist.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    @if(($wishlistCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-2 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-red-500 text-[9px] font-bold text-white">
                            {{ $wishlistCount }}
                        </span>
                    @endif
                </div>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Wishlist') }}</span>
            </a>

            <!-- 5. Cart / Bag Drawer Trigger -->
            <button type="button" @click="cartDrawer = true" class="flex flex-col items-center justify-center py-1 transition text-dark-muted hover:text-gold-400 cursor-pointer min-w-0">
                <div class="relative inline-block shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="absolute -top-1 -right-2 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-leaf-500 text-[9px] font-bold text-white shadow-green-glow">
                        {{ $cartCount ?? 0 }}
                    </span>
                </div>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Cart') }}</span>
            </button>

        </div>
    </nav>

</div>
@endsection
