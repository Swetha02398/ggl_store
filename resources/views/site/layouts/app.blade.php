@extends('global.layouts.base')

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js', 'resources/js/site.js'])
@endsection

@section('body')
<div x-data="{ mobileMenu: false, searchOpen: false, cartDrawer: false }" class="flex flex-col min-h-screen">

    <!-- Sticky Glass Header -->
    <header class="sticky top-0 z-40 w-full glass-header transition-all duration-300">
        <!-- Top bar notice / contact marquee -->
        <div class="bg-black/80 border-b border-gold-500/10 text-xs py-1.5 px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-full flex items-center justify-between text-dark-muted">
                <div class="flex items-center gap-4 text-[11px] tracking-wider uppercase font-heading">
                    <span class="flex items-center gap-1.5 text-gold-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-leaf-500 animate-ping"></span>
                        Pure Nature & Tradition
                    </span>
                    <span class="hidden md:inline">|</span>
                    <span class="hidden md:inline">Pudukkottai, Tamil Nadu</span>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span class="hidden sm:inline">Support: <a href="tel:{{ config('brand.phones.primary') }}" class="text-gold-300 hover:underline">{{ config('brand.phones.primary') }}</a></span>
                    <!-- Theme Toggle Button -->
                    <button @click="toggle()" class="flex items-center gap-1.5 text-gold-400 hover:text-gold-300 transition px-2 py-0.5 rounded border border-gold-500/20 text-[10px] uppercase tracking-wider">
                        <span x-show="darkMode">☀ Light</span>
                        <span x-show="!darkMode">🌙 Dark</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand Logo (Compact height 48-56px, preserved aspect ratio 748x1280) -->
                <a href="{{ route('site.home') }}" class="flex items-center gap-3 group py-1">
                    <img src="{{ asset($brandLogoDark ?? config('brand.logo_dark')) }}" 
                         alt="{{ config('brand.name') }}" 
                         class="h-12 md:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                         style="aspect-ratio: 748 / 1280;">
                    <div class="flex flex-col">
                        <span class="font-heading text-lg md:text-xl font-bold tracking-wider gold-gradient-text uppercase">
                            {{ config('brand.name') }}
                        </span>
                        <span class="text-[9px] tracking-widest text-leaf-400 uppercase -mt-1 font-semibold">
                            Natural • Heritage • Purity
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('site.home') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.home') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        Home
                    </a>
                    <a href="{{ route('site.pages.about') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.pages.about') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        About
                    </a>
                    <a href="{{ route('site.categories.index') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.categories.*') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        Categories
                    </a>
                    <a href="{{ route('site.products.index') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.products.*') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        Shop
                    </a>
                    <a href="{{ route('site.contact') }}" class="transition hover:text-gold-400 {{ request()->routeIs('site.contact') ? 'text-gold-400 font-semibold' : 'text-dark-text' }}">
                        Contact
                    </a>
                </nav>

                <!-- Actions: Search, Cart, Account, Mobile Hamburger -->
                <div class="flex items-center gap-4">
                    
                    <!-- Search Icon -->
                    <a href="{{ route('site.search') }}" class="p-2 text-dark-muted hover:text-gold-400 transition" title="Search catalog">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </a>

                    <!-- Wishlist Icon with Live Badge Counter -->
                    <a href="{{ route('site.wishlist.index') }}" class="relative p-2 text-dark-muted hover:text-red-400 transition" title="My Wishlist">
                        <svg class="w-5 h-5 {{ ($wishlistCount ?? 0) > 0 ? 'text-red-400' : '' }}" fill="{{ ($wishlistCount ?? 0) > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span id="global-wishlist-count" class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm transition-all"
                              style="{{ ($wishlistCount ?? 0) > 0 ? '' : 'display: none;' }}">
                            {{ $wishlistCount ?? 0 }}
                        </span>
                    </a>

                    <!-- Cart with Animated Badge & Mini-Cart Drawer Trigger -->
                    <button type="button" @click="cartDrawer = true" class="relative p-2 text-dark-muted hover:text-gold-400 transition" title="Open Shopping Bag">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-leaf-500 text-[10px] font-bold text-white shadow-green-glow">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </button>

                    <!-- Customer Account Dropdown / Auth Link -->
                    @auth('web')
                        <div x-data="{ userMenu: false }" class="relative">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-2 p-1.5 rounded-lg border border-gold-500/30 text-xs font-medium text-gold-300 hover:border-gold-400 transition">
                                <span class="w-6 h-6 rounded-full bg-gold-gradient text-black flex items-center justify-center font-bold text-[11px]">
                                    {{ substr(auth('web')->user()->name, 0, 1) }}
                                </span>
                                <span class="hidden md:inline">{{ auth('web')->user()->name }}</span>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="userMenu" @click.outside="userMenu = false" x-cloak
                                 class="absolute right-0 mt-2 w-48 rounded-xl glass-card border border-gold-500/30 p-2 shadow-2xl z-50">
                                <a href="{{ route('site.account.profile') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">My Profile</a>
                                <a href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">
                                    <span>My Wishlist</span>
                                    <span class="px-1.5 py-0.2 rounded-full bg-red-500/20 text-red-400 text-[10px] font-bold">{{ $wishlistCount ?? 0 }}</span>
                                </a>
                                <a href="{{ route('site.orders.history') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-gold-500/10 text-dark-text transition">Order History</a>
                                <form method="POST" action="{{ route('site.logout') }}" class="mt-1 pt-1 border-t border-gold-500/10">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs rounded-lg hover:bg-red-500/10 text-red-400 transition">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('site.login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-1.5 rounded-lg border border-gold-500/40 text-gold-400 hover:text-black hover:bg-gold-gradient text-xs uppercase tracking-wider font-semibold transition duration-200">
                            Sign In
                        </a>
                    @endauth

                    <!-- Mobile Menu Hamburger Button -->
                    <button @click="mobileMenu = true" class="lg:hidden p-2 text-dark-muted hover:text-gold-400 transition" aria-label="Open navigation menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Slide-in Menu Drawer -->
        <div x-show="mobileMenu" 
             x-cloak
             class="fixed inset-0 z-50 lg:hidden" 
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/80 backdrop-blur-md transition-opacity" 
                 @click="mobileMenu = false"></div>

            <!-- Drawer Panel -->
            <div class="fixed inset-y-0 right-0 w-full max-w-xs bg-dark-elevated border-l border-gold-500/30 p-6 shadow-2xl flex flex-col justify-between overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between pb-6 border-b border-gold-500/20">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset(config('brand.logo_dark')) }}" alt="Logo" class="h-10 w-auto" style="aspect-ratio: 748/1280;">
                            <span class="font-heading text-sm font-bold gold-gradient-text uppercase">GGL™</span>
                        </div>
                        <button @click="mobileMenu = false" class="text-dark-muted hover:text-white text-2xl leading-none">&times;</button>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="flex flex-col gap-4 mt-8 text-sm">
                        <a @click="mobileMenu = false" href="{{ route('site.home') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">Home</a>
                        <a @click="mobileMenu = false" href="{{ route('site.pages.about') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">About</a>
                        <a @click="mobileMenu = false" href="{{ route('site.categories.index') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">Categories</a>
                        <a @click="mobileMenu = false" href="{{ route('site.products.index') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">Shop</a>
                        <a @click="mobileMenu = false" href="{{ route('site.contact') }}" class="px-3 py-2 rounded-lg text-dark-text hover:text-gold-400 hover:bg-gold-500/10 font-medium">Contact</a>
                        <a @click="mobileMenu = false" href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-dark-text hover:text-red-400 hover:bg-red-500/10 font-medium">
                            <span>My Wishlist</span>
                            <span class="px-2 py-0.5 rounded-full bg-red-500/20 text-red-400 text-xs font-bold">{{ $wishlistCount ?? 0 }}</span>
                        </a>
                    </nav>
                </div>

                <!-- Drawer Footer Actions -->
                <div class="pt-6 border-t border-gold-500/20 flex flex-col gap-3">
                    @auth('web')
                        <a href="{{ route('site.account.profile') }}" class="w-full py-2.5 text-center rounded-lg border border-gold-500/30 text-xs text-gold-300 font-semibold">Account Profile</a>
                        <form method="POST" action="{{ route('site.logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-2.5 text-center rounded-lg bg-red-900/40 text-red-300 text-xs font-semibold">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('site.login') }}" class="w-full py-2.5 text-center btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">Sign In</a>
                        <a href="{{ route('site.register') }}" class="w-full py-2.5 text-center btn-outline-gold rounded-lg text-xs font-semibold uppercase tracking-wider">Create Account</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mini-Cart Slide-In Drawer -->
        <div x-show="cartDrawer" 
             x-cloak
             class="fixed inset-0 z-50 overflow-hidden" 
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/80 backdrop-blur-md transition-opacity" 
                 @click="cartDrawer = false"></div>

            <!-- Drawer Container -->
            <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
                <div class="w-screen max-w-md bg-dark-elevated border-l border-gold-500/30 p-6 shadow-2xl flex flex-col justify-between"
                     @click.outside="cartDrawer = false">
                    
                    <!-- Drawer Header -->
                    <div>
                        <div class="flex items-center justify-between pb-4 border-b border-gold-500/20">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                <h3 class="font-heading text-sm font-bold gold-gradient-text uppercase">Your Shopping Bag</h3>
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
                                                <button type="submit" class="text-[10px] text-red-400/80 hover:text-red-400 underline">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="py-12 text-center text-xs text-dark-muted space-y-2">
                                    <p>Your shopping bag is currently empty.</p>
                                    <a href="{{ route('site.products.index') }}" @click="cartDrawer = false" class="text-gold-400 hover:underline font-semibold block">Explore our products &rarr;</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Drawer Footer -->
                    @if(isset($miniCart) && $miniCart->items->isNotEmpty())
                        <div class="pt-5 border-t border-gold-500/20 space-y-3">
                            <div class="flex justify-between text-xs">
                                <span class="text-dark-muted">Subtotal:</span>
                                <span class="font-mono text-white font-bold">&#8377;{{ number_format($miniCart->subtotal, 2) }}</span>
                            </div>
                            @if($miniCart->discount > 0)
                                <div class="flex justify-between text-xs text-leaf-400">
                                    <span>Discount:</span>
                                    <span class="font-mono font-bold">-&#8377;{{ number_format($miniCart->discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-sm font-bold border-t border-white/5 pt-2">
                                <span class="font-heading text-white uppercase">Total:</span>
                                <span class="gold-gradient-text text-lg">&#8377;{{ number_format($miniCart->total, 2) }}</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2">
                                <a href="{{ route('site.cart.index') }}" @click="cartDrawer = false" class="py-2.5 text-center rounded-lg border border-gold-500/40 text-gold-300 text-xs font-semibold uppercase tracking-wider hover:bg-gold-500/10">
                                    View Bag
                                </a>
                                <a href="{{ route('site.checkout.index') }}" class="py-2.5 text-center btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                                    Checkout
                                </a>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </header>

    <!-- Main Storefront Body Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Storefront Luxury Footer -->
    <footer class="bg-black border-t border-gold-500/20 text-dark-muted pt-16 pb-8 relative overflow-hidden">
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
                            <span class="text-xs text-gold-300/80 font-medium">By {{ config('brand.company') }}</span>
                        </div>
                    </div>
                    
                    <p class="text-xs leading-relaxed max-w-sm text-dark-muted/80">
                        Pure and authentic traditional goodness directly from Tamil Nadu. Premium wood-pressed oils, rich mountain teas, filter coffees, natural forest honey, and wholesome grains.
                    </p>

                    <!-- Statutory Compliance -->
                    <div class="pt-2 text-[11px] space-y-1 text-gold-400/90 font-mono">
                        <div>GSTIN: <span class="text-dark-text font-semibold">{{ \App\Models\Shared\Setting::get('gstin', config('brand.gstin')) }}</span></div>
                        <div>FSSAI Lic No: <span class="text-dark-text font-semibold">{{ \App\Models\Shared\Setting::get('fssai_licence', config('brand.fssai')) }}</span></div>
                        <div>Trademark: <span class="text-dark-text font-semibold">{{ config('brand.trademark') }}</span></div>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('site.home') }}" class="hover:text-gold-300 transition">Home</a></li>
                        <li><a href="{{ route('site.pages.about') }}" class="hover:text-gold-300 transition">About</a></li>
                        <li><a href="{{ route('site.categories.index') }}" class="hover:text-gold-300 transition">Categories</a></li>
                        <li><a href="{{ route('site.products.index') }}" class="hover:text-gold-300 transition">Shop</a></li>
                        <li><a href="{{ route('site.contact') }}" class="hover:text-gold-300 transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care & Policies -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">Policies & Care</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('site.pages.privacy') }}" class="hover:text-gold-300 transition">Privacy Policy</a></li>
                        <li><a href="{{ route('site.pages.terms') }}" class="hover:text-gold-300 transition">Terms and Conditions</a></li>
                        <li><a href="{{ route('site.pages.refund') }}" class="hover:text-gold-300 transition">Refund</a></li>
                        <li><a href="{{ route('site.orders.track') }}" class="hover:text-gold-300 transition">Order Track</a></li>
                        <li><a href="{{ route('site.pages.shipping') }}" class="hover:text-gold-300 transition">Shipping</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact Information -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-gold-400 font-semibold mb-4">Get In Touch</h4>
                    <div class="space-y-3 text-xs leading-relaxed">
                        <p class="text-dark-muted/90">{{ config('brand.address') }}</p>
                        <p>
                            <span class="text-gold-400 block font-medium">Orders & Helpline:</span>
                            <a href="tel:{{ config('brand.phones.primary') }}" class="hover:text-gold-300 block">{{ config('brand.phones.primary') }}</a>
                            <a href="tel:{{ config('brand.phones.secondary') }}" class="hover:text-gold-300 block">{{ config('brand.phones.secondary') }}</a>
                        </p>
                        <p>
                            <span class="text-gold-400 block font-medium">Email:</span>
                            <a href="mailto:{{ config('brand.emails.support') }}" class="hover:text-gold-300 block">{{ config('brand.emails.support') }}</a>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Bottom: Copyright & Notice -->
            <div class="mt-8 flex flex-col md:flex-row items-center justify-between text-xs text-dark-muted gap-4">
                <p>&copy; {{ date('Y') }} {{ config('brand.name') }} ({{ config('brand.trademark') }}). All rights reserved. Sree Karkuvel Agencies.</p>
                <p class="text-[11px] text-dark-muted/60">Crafted with precision & purity • MRP Only Storefront</p>
            </div>
        </div>
    </footer>

</div>
@endsection
