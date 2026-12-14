@extends('global.layouts.base')

@section('assets')
    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js', 'resources/js/site.js'])
    @endif
@endsection

@php
    $initialCartItems = isset($miniCart) && $miniCart->items ? $miniCart->items->map(function($mItem) {
        return [
            'id' => $mItem->id,
            'name' => $mItem->product?->name ?? '',
            'variant' => $mItem->variant?->label ?? '',
            'price' => number_format($mItem->variant?->price ?? 0, 2),
            'quantity' => $mItem->quantity,
            'subtotal' => number_format($mItem->subtotal, 2),
            'thumbnail' => $mItem->product?->primaryImage?->url ?? asset('images/products/placeholder.svg'),
        ];
    })->values() : [];
@endphp

@section('body')
<div x-data="{ 
    mobileMenu: false, 
    searchOpen: false, 
    cartDrawer: false,
    cartCount: {{ $cartCount ?? 0 }},
    cartSubtotal: '{{ isset($miniCart) ? number_format($miniCart->subtotal, 2) : '0.00' }}',
    cartDiscount: '{{ isset($miniCart) ? number_format($miniCart->discount, 2) : '0.00' }}',
    cartTotal: '{{ isset($miniCart) ? number_format($miniCart->total, 2) : '0.00' }}',
    cartItems: {{ Js::from($initialCartItems) }},
    async fetchCartData() {
        try {
            const res = await fetch(window.GGL_ROUTES?.cartData || '/cart/data', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data) {
                this.cartCount = data.count || 0;
                this.cartSubtotal = data.subtotal || '0.00';
                this.cartDiscount = data.discount || '0.00';
                this.cartTotal = data.total || '0.00';
                this.cartItems = data.items || [];
            }
        } catch (e) {
            console.error('Failed to fetch cart data:', e);
        }
    },
    async removeCartItem(itemId) {
        try {
            const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');
            const res = await fetch('{{ route('site.cart.remove') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ item_id: itemId })
            });
            const data = await res.json();
            if (data && data.success) {
                await this.fetchCartData();
                window.showToast(data.message || 'Item removed from cart.', 'info');
                document.querySelectorAll('.cart-count-badge, #global-cart-count').forEach(b => {
                    b.textContent = this.cartCount;
                    b.style.display = this.cartCount > 0 ? 'flex' : 'none';
                });
            }
        } catch (e) {
            console.error('Failed to remove cart item:', e);
        }
    }
}" 
@cart-updated.window="fetchCartData()"
class="flex flex-col min-h-screen">

    <!-- Sticky Glass Header (Fixed on scroll without content clipping) -->
    <header class="sticky top-0 z-50 w-full bg-white border-b border-[#E5D5A5] transition-all duration-300 shadow-sm">
        <!-- Top bar notice / contact marquee (Deep Forest Green #174D35) -->
        <div class="bg-[#174D35] border-b border-[#E5D5A5]/20 text-xs py-1.5 px-3 sm:px-6 lg:px-8 text-center text-white">
            <div class="w-full flex items-center justify-between text-white/90 gap-2">
                <div class="flex items-center gap-2 sm:gap-4 text-[10px] sm:text-[11px] tracking-wider uppercase font-heading truncate">
                    <span class="flex items-center gap-1.5 text-[#E5D5A5] whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#A4C639] animate-ping"></span>
                        {{ __('Pure Nature & Tradition') }}
                    </span>
                    <span class="hidden md:inline text-[#E5D5A5]/40">|</span>
                    <span class="hidden md:inline">{{ __('Pudukkottai, Tamil Nadu') }}</span>
                </div>
                <div class="flex items-center gap-2 sm:gap-4 text-[11px] shrink-0">
                    <span class="hidden sm:inline">{{ __('Support:') }} <a href="tel:{{ config('brand.phones.primary') }}" class="text-[#E5D5A5] hover:underline font-semibold">{{ config('brand.phones.primary') }}</a></span>

                    <!-- Language Switcher (Visible across mobile & desktop) -->
                    <div>
                        @include('site.components.language-switcher')
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="w-full px-3 sm:px-6 lg:px-8 bg-white">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2">
                
                <!-- Brand Logo (Transparent PNG) -->
                <a href="{{ route('site.home') }}" class="flex items-center gap-1.5 sm:gap-3 group py-1 min-w-0">
                    <img src="{{ asset('assets/logo/ggl-logo.png') }}" 
                         alt="{{ config('brand.name') }}" 
                         class="h-9 sm:h-12 md:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-105 shrink-0"
                         style="aspect-ratio: 382 / 654;">
                    <div class="flex flex-col min-w-0">
                        <span class="font-heading text-xs sm:text-lg md:text-xl font-bold tracking-tight sm:tracking-wider text-[#174D35] uppercase truncate">
                            {{ config('brand.name') }}
                        </span>
                        <span class="text-[8px] sm:text-[9px] tracking-widest text-[#376B48] uppercase -mt-0.5 sm:-mt-1 font-semibold truncate">
                            {{ __('Natural • Heritage • Purity') }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links (Forest Green #174D35, Hover Champagne Gold #C5A04A) -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">
                    <a href="{{ route('site.home') }}" class="transition hover:text-[#C5A04A] {{ request()->routeIs('site.home') ? 'text-[#174D35] font-bold border-b-2 border-[#174D35] pb-0.5' : 'text-[#174D35]' }}">
                        {{ __('Home') }}
                    </a>
                    <a href="{{ route('site.pages.about') }}" class="transition hover:text-[#C5A04A] {{ request()->routeIs('site.pages.about') ? 'text-[#174D35] font-bold border-b-2 border-[#174D35] pb-0.5' : 'text-[#174D35]' }}">
                        {{ __('About') }}
                    </a>
                    <a href="{{ route('site.categories.index') }}" class="transition hover:text-[#C5A04A] {{ request()->routeIs('site.categories.*') ? 'text-[#174D35] font-bold border-b-2 border-[#174D35] pb-0.5' : 'text-[#174D35]' }}">
                        {{ __('Categories') }}
                    </a>
                    <a href="{{ route('site.products.index') }}" class="transition hover:text-[#C5A04A] {{ request()->routeIs('site.products.*') ? 'text-[#174D35] font-bold border-b-2 border-[#174D35] pb-0.5' : 'text-[#174D35]' }}">
                        {{ __('Shop') }}
                    </a>
                    <a href="{{ route('site.offers') }}" class="relative transition hover:text-[#C5A04A] {{ request()->routeIs('site.offers') ? 'text-[#174D35] font-bold' : 'text-[#174D35]' }}">
                        <span class="flex items-center gap-1.5">
                            <span>{{ __('Offers') }}</span>
                            <span class="px-1.5 py-0.2 rounded-full text-[9px] font-bold uppercase tracking-wider bg-[#D5A52B] text-white shadow-xs">Hot</span>
                        </span>
                    </a>
                    <a href="{{ route('site.contact') }}" class="transition hover:text-[#C5A04A] {{ request()->routeIs('site.contact') ? 'text-[#174D35] font-bold border-b-2 border-[#174D35] pb-0.5' : 'text-[#174D35]' }}">
                        {{ __('Contact') }}
                    </a>
                </nav>

                <!-- Actions: Search, Cart, Account, Mobile Hamburger -->
                <div class="flex items-center gap-0.5 sm:gap-3 shrink-0">
                    
                    <!-- Search Icon -->
                    <a href="{{ route('site.search') }}" class="p-1 sm:p-2 text-[#174D35] hover:text-[#C5A04A] transition" title="{{ __('Search catalog') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </a>

                    <!-- Wishlist Icon with Live Badge Counter -->
                    <a href="{{ route('site.wishlist.index') }}" class="relative p-1.5 sm:p-2 text-[#174D35] hover:text-red-500 transition" title="{{ __('My Wishlist') }}">
                        <svg class="w-5 h-5 {{ ($wishlistCount ?? 0) > 0 ? 'text-red-500' : '' }}" fill="{{ ($wishlistCount ?? 0) > 0 ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span id="global-wishlist-count" class="absolute top-0 right-0 sm:top-0.5 sm:right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-sm transition-all"
                              style="{{ ($wishlistCount ?? 0) > 0 ? '' : 'display: none;' }}">
                            {{ $wishlistCount ?? 0 }}
                        </span>
                    </a>

                    <!-- Cart with Animated Badge & Mini-Cart Drawer Trigger -->
                    <button type="button" @click="cartDrawer = true; fetchCartData()" class="relative p-1.5 sm:p-2 text-[#174D35] hover:text-[#C5A04A] transition cursor-pointer" title="{{ __('Open Shopping Bag') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span id="global-cart-count" 
                              class="cart-count-badge absolute top-0 right-0 sm:top-0.5 sm:right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#174D35] text-[10px] font-bold text-white shadow-sm transition-all"
                              :style="cartCount > 0 ? '' : 'display: none;'"
                              style="{{ ($cartCount ?? 0) > 0 ? '' : 'display: none;' }}"
                              x-text="cartCount">
                            {{ $cartCount ?? 0 }}
                        </span>
                    </button>

                    <!-- Customer Account Dropdown / Auth Link -->
                    @auth('web')
                        <div x-data="{ userMenu: false }" class="relative">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-1.5 p-1 sm:p-1.5 rounded-lg border border-[#E5D5A5] text-xs font-medium text-[#174D35] hover:border-[#174D35] transition">
                                <span class="w-6 h-6 rounded-full bg-[#174D35] text-white flex items-center justify-center font-bold text-[11px]">
                                    {{ substr(auth('web')->user()->name, 0, 1) }}
                                </span>
                                <span class="hidden md:inline">{{ auth('web')->user()->name }}</span>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="userMenu" @click.outside="userMenu = false" x-cloak
                                 class="absolute right-0 mt-2 w-48 rounded-xl bg-white border border-[#E5D5A5] p-2 shadow-2xl z-50">
                                <a href="{{ route('site.account.profile') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-[#EEF3ED] text-[#292D27] transition">{{ __('My Profile') }}</a>
                                <a href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 text-xs rounded-lg hover:bg-[#EEF3ED] text-[#292D27] transition">
                                    <span>{{ __('My Wishlist') }}</span>
                                    <span class="px-1.5 py-0.2 rounded-full bg-red-500/20 text-red-500 text-[10px] font-bold">{{ $wishlistCount ?? 0 }}</span>
                                </a>
                                <a href="{{ route('site.orders.history') }}" class="block px-3 py-2 text-xs rounded-lg hover:bg-[#EEF3ED] text-[#292D27] transition">{{ __('Order History') }}</a>
                                <form method="POST" action="{{ route('site.logout') }}" class="mt-1 pt-1 border-t border-[#E5D5A5]">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-xs rounded-lg hover:bg-red-50 text-red-600 transition">
                                        {{ __('Sign Out') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('site.login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 sm:px-4 py-1.5 rounded-lg border border-[#174D35] text-[#174D35] hover:text-white hover:bg-[#174D35] text-xs uppercase tracking-wider font-semibold transition duration-200">
                            {{ __('Sign In') }}
                        </a>
                    @endauth

                    <!-- Mobile Menu Hamburger Button -->
                    <button @click="mobileMenu = true" class="lg:hidden p-1.5 sm:p-2 text-[#174D35] hover:text-[#C5A04A] transition cursor-pointer" aria-label="Open navigation menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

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
             class="fixed inset-y-0 right-0 w-full max-w-xs bg-white border-l border-[#E5D5A5] p-6 shadow-2xl flex flex-col justify-between overflow-y-auto text-[#292D27] z-10">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#E5D5A5]">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/logo/ggl-logo.png') }}" 
                             alt="Logo" class="h-10 w-auto object-contain" style="aspect-ratio: 382 / 654;">
                        <span class="font-heading text-sm font-bold text-[#174D35] uppercase">GGL™</span>
                    </div>
                    <div class="flex items-center gap-3">
                        @include('site.components.language-switcher')
                        <button @click="mobileMenu = false" class="text-[#292D27] hover:text-[#174D35] text-2xl leading-none">&times;</button>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex flex-col gap-2 mt-6 text-sm">
                    <a @click="mobileMenu = false" href="{{ route('site.home') }}" class="px-3 py-2 rounded-lg text-[#174D35] hover:text-[#C5A04A] hover:bg-[#EEF3ED] font-semibold">{{ __('Home') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.pages.about') }}" class="px-3 py-2 rounded-lg text-[#174D35] hover:text-[#C5A04A] hover:bg-[#EEF3ED] font-semibold">{{ __('About') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.categories.index') }}" class="px-3 py-2 rounded-lg text-[#174D35] hover:text-[#C5A04A] hover:bg-[#EEF3ED] font-semibold">{{ __('Categories') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.products.index') }}" class="px-3 py-2 rounded-lg text-[#174D35] hover:text-[#C5A04A] hover:bg-[#EEF3ED] font-semibold">{{ __('Shop') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.offers') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-[#174D35] hover:bg-[#EEF3ED] font-semibold">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#D5A52B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('Offers & Deals') }}</span>
                        </span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#D5A52B] text-white font-bold uppercase">Hot</span>
                    </a>
                    <a @click="mobileMenu = false" href="{{ route('site.contact') }}" class="px-3 py-2 rounded-lg text-[#174D35] hover:text-[#C5A04A] hover:bg-[#EEF3ED] font-semibold">{{ __('Contact') }}</a>
                    <a @click="mobileMenu = false" href="{{ route('site.wishlist.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-[#174D35] hover:text-red-500 hover:bg-[#EEF3ED] font-semibold">
                        <span>{{ __('My Wishlist') }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-600 text-xs font-bold">{{ $wishlistCount ?? 0 }}</span>
                    </a>
                </nav>
            </div>

            <!-- Drawer Footer Actions -->
            <div class="pt-6 border-t border-[#E5D5A5] flex flex-col gap-3">
                @auth('web')
                    <a href="{{ route('site.account.profile') }}" class="w-full py-2.5 text-center rounded-lg border border-[#174D35] text-xs text-[#174D35] font-semibold">{{ __('Account Profile') }}</a>
                    <form method="POST" action="{{ route('site.logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2.5 text-center rounded-lg bg-red-50 text-red-600 border border-red-200 text-xs font-semibold">{{ __('Sign Out') }}</button>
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
             class="fixed inset-0 bg-black/60 backdrop-blur-sm" 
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
                 class="w-[calc(100vw-2rem)] sm:w-96 max-w-md bg-white border-l border-[#E5D5A5] p-5 sm:p-6 shadow-2xl flex flex-col justify-between text-[#292D27]"
                 @click.outside="cartDrawer = false">
                
                <!-- Drawer Header -->
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-[#E5D5A5]">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#174D35]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <h3 class="font-heading text-sm font-bold text-[#174D35] uppercase">{{ __('Your Shopping Bag') }}</h3>
                        </div>
                        <button @click="cartDrawer = false" class="text-[#292D27] hover:text-[#174D35] text-2xl leading-none">&times;</button>
                    </div>

                    <!-- Items List -->
                    <template x-if="cartItems && cartItems.length > 0">
                        <div class="mt-4 overflow-y-auto max-h-[60vh] divide-y divide-[#E5D5A5]/40 space-y-3">
                            <template x-for="item in cartItems" :key="item.id">
                                <div class="pt-3 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] overflow-hidden shrink-0 flex items-center justify-center p-1">
                                            <img :src="item.thumbnail" 
                                                 :alt="item.name" 
                                                 class="w-full h-full object-contain">
                                        </div>
                                        <div>
                                            <div class="text-xs font-semibold text-[#292D27] line-clamp-1" x-text="item.name"></div>
                                            <div class="text-[10px] text-[#B28A36] font-mono font-semibold" x-text="`${item.variant} • ${item.quantity}x ₹${item.price}`"></div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-xs font-bold text-[#174D35] block" x-text="'₹' + item.subtotal"></span>
                                        <button type="button" @click="removeCartItem(item.id)" class="text-[10px] text-red-500 hover:text-red-700 underline cursor-pointer">{{ __('Remove') }}</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                    <template x-if="!cartItems || cartItems.length === 0">
                        <div class="py-12 text-center text-xs text-[#5C6658] space-y-2">
                            <p>{{ __('Your shopping bag is currently empty.') }}</p>
                            <a href="{{ route('site.products.index') }}" @click="cartDrawer = false" class="text-[#174D35] hover:underline font-bold block">{!! __('Explore our products &rarr;') !!}</a>
                        </div>
                    </template>
                </div>

                <!-- Drawer Footer -->
                <template x-if="cartItems && cartItems.length > 0">
                    <div class="pt-5 border-t border-[#E5D5A5] space-y-3">
                        <div class="flex justify-between text-xs">
                            <span class="text-[#5C6658]">{{ __('Subtotal:') }}</span>
                            <span class="font-mono text-[#292D27] font-bold" x-text="'₹' + cartSubtotal"></span>
                        </div>
                        <template x-if="parseFloat(cartDiscount) > 0">
                            <div class="flex justify-between text-xs text-[#376B48]">
                                <span>{{ __('Discount:') }}</span>
                                <span class="font-mono font-bold" x-text="'-₹' + cartDiscount"></span>
                            </div>
                        </template>
                        <div class="flex justify-between text-sm font-bold border-t border-[#E5D5A5] pt-2">
                            <span class="font-heading text-[#174D35] uppercase">{{ __('Total:') }}</span>
                            <span class="text-[#B28A36] text-lg font-bold" x-text="'₹' + cartTotal"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2">
                            <a href="{{ route('site.cart.index') }}" @click="cartDrawer = false" class="py-2.5 text-center rounded-lg border border-[#174D35] text-[#174D35] hover:bg-[#EEF3ED] text-xs font-semibold uppercase tracking-wider">
                                {{ __('View Bag') }}
                            </a>
                            <a href="{{ route('site.checkout.index') }}" class="py-2.5 text-center btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider text-white">
                                {{ __('Checkout') }}
                            </a>
                        </div>
                    </div>
                </template>

            </div>
        </div>
    </div>

    <!-- Main Storefront Body Content -->
    <main class="flex-grow pb-2 lg:pb-3 bg-white">
        @yield('content')
    </main>

    <!-- Storefront Luxury Footer (Deep Forest Green #174D35) -->
    <footer class="bg-[#174D35] border-t border-[#E5D5A5]/30 text-white pt-12 pb-16 lg:pb-0 relative overflow-hidden">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10 pb-9 border-b border-[#E5D5A5]/25">
                
                <!-- Col 1: Brand Info & Larger Logo -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('assets/logo/ggl-logo.png') }}" 
                             alt="{{ config('brand.name') }}" 
                             class="h-20 w-auto object-contain shrink-0"
                             style="aspect-ratio: 382 / 654;">
                        <div>
                            <span class="font-heading text-xl font-bold text-white tracking-wider uppercase block">
                                {{ config('brand.name') }}
                            </span>
                            <span class="text-xs text-[#E5D5A5] font-medium">{{ __('By :company', ['company' => config('brand.company')]) }}</span>
                        </div>
                    </div>
                    
                    <p class="text-xs leading-relaxed max-w-sm text-white/85">
                        {{ __('Pure and authentic traditional goodness directly from Tamil Nadu. Premium wood-pressed oils, rich mountain teas, filter coffees, natural forest honey, and wholesome grains.') }}
                    </p>

                    <!-- Statutory Compliance -->
                    <div class="pt-2 text-xs space-y-1 text-[#E5D5A5] font-mono">
                        <div>{{ __('GSTIN:') }} <span class="text-white font-semibold">{{ \App\Models\Shared\Setting::get('gstin', config('brand.gstin')) }}</span></div>
                        <div>{{ __('FSSAI Lic No:') }} <span class="text-white font-semibold">{{ \App\Models\Shared\Setting::get('fssai_licence', config('brand.fssai')) }}</span></div>
                        <div>{{ __('Trademark:') }} <span class="text-white font-semibold">{{ config('brand.trademark') }}</span></div>
                    </div>

                </div>

                @php
                    $footerQuickLinks = [
                        ['label' => __('Home'), 'url' => route('site.home'), 'active' => request()->routeIs('site.home')],
                        ['label' => __('About'), 'url' => route('site.pages.about'), 'active' => request()->routeIs('site.pages.about')],
                        ['label' => __('Categories'), 'url' => route('site.categories.index'), 'active' => request()->routeIs('site.categories.*', 'site.category.*')],
                        ['label' => __('Shop'), 'url' => route('site.products.index'), 'active' => request()->routeIs('site.products.*', 'site.product.*')],
                        ['label' => __('Offers'), 'url' => route('site.offers'), 'active' => request()->routeIs('site.offers')],
                        ['label' => __('Contact'), 'url' => route('site.contact'), 'active' => request()->routeIs('site.contact')],
                    ];

                    $footerPolicyLinks = [
                        ['label' => __('Privacy Policy'), 'url' => route('site.pages.privacy'), 'active' => request()->routeIs('site.pages.privacy')],
                        ['label' => __('Terms and Conditions'), 'url' => route('site.pages.terms'), 'active' => request()->routeIs('site.pages.terms')],
                        ['label' => __('Refund and Return Policy'), 'url' => route('site.pages.refund'), 'active' => request()->routeIs('site.pages.refund')],
                        ['label' => __('Order Track'), 'url' => route('site.orders.track'), 'active' => request()->routeIs('site.orders.*')],
                        ['label' => __('Shipping and Delivery'), 'url' => route('site.pages.shipping'), 'active' => request()->routeIs('site.pages.shipping', 'site.pages.shipping-return')],
                    ];
                @endphp

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-[#E5D5A5] font-semibold mb-4">{{ __('Quick Links') }}</h4>
                    <ul class="space-y-2 text-xs text-white/85">
                        @foreach($footerQuickLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}"
                                   class="{{ $link['active'] ? 'inline-flex items-center gap-1.5 text-[#F8E7B9] font-bold bg-white/10 px-2.5 py-1 rounded-md border border-[#E5D5A5]/45 shadow-2xs' : 'hover:text-[#E5D5A5] transition inline-flex items-center gap-1.5 py-0.5' }}">
                                    @if($link['active'])
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#F8E7B9] shrink-0"></span>
                                    @endif
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Col 3: Customer Care & Policies -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-[#E5D5A5] font-semibold mb-4">{{ __('Policies & Care') }}</h4>
                    <ul class="space-y-2 text-xs text-white/85">
                        @foreach($footerPolicyLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}"
                                   class="{{ $link['active'] ? 'inline-flex items-center gap-1.5 text-[#F8E7B9] font-bold bg-white/10 px-2.5 py-1 rounded-md border border-[#E5D5A5]/45 shadow-2xs' : 'hover:text-[#E5D5A5] transition inline-flex items-center gap-1.5 py-0.5' }}">
                                    @if($link['active'])
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#F8E7B9] shrink-0"></span>
                                    @endif
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Col 4: Contact Information -->
                <div>
                    <h4 class="font-heading text-xs uppercase tracking-widest text-[#E5D5A5] font-semibold mb-4">{{ __('Get In Touch') }}</h4>
                    <div class="space-y-3 text-xs leading-relaxed text-white/85">
                        <p>{{ app()->getLocale() === 'ta' ? (config('brand.address_ta') ?? __(config('brand.address'))) : config('brand.address') }}</p>
                        <p>
                            <span class="text-[#E5D5A5] block font-medium">{{ __('Orders & Helpline:') }}</span>
                            <a href="tel:{{ config('brand.phones.primary') }}" class="hover:text-[#E5D5A5] block">{{ config('brand.phones.primary') }}</a>
                            <a href="tel:{{ config('brand.phones.secondary') }}" class="hover:text-[#E5D5A5] block">{{ config('brand.phones.secondary') }}</a>
                        </p>
                        <p>
                            <span class="text-[#E5D5A5] block font-medium">{{ __('Email:') }}</span>
                            <a href="mailto:{{ config('brand.emails.support') }}" class="hover:text-[#E5D5A5] block">{{ config('brand.emails.support') }}</a>
                        </p>
                    </div>

                    <!-- Social Media & WhatsApp Links -->
                    @php
                        $waPhone = preg_replace('/\D+/', '', \App\Models\Shared\Setting::get('whatsapp_number', config('brand.phones.primary', '8089881225')));
                        if (strlen($waPhone) === 10) {
                            $waPhone = '91' . $waPhone;
                        }
                        $waChannelUrl = \App\Models\Shared\Setting::get('social_whatsapp_channel', config('brand.social.whatsapp_channel', 'https://whatsapp.com/channel/0029VbDBjPU6GcG8kgL0753h'));
                        $fbUrl = \App\Models\Shared\Setting::get('facebook_url') ?: \App\Models\Shared\Setting::get('social_facebook', config('brand.social.facebook'));
                        $igUrl = \App\Models\Shared\Setting::get('instagram_url') ?: \App\Models\Shared\Setting::get('social_instagram', config('brand.social.instagram'));
                        $ytUrl = \App\Models\Shared\Setting::get('youtube_url') ?: \App\Models\Shared\Setting::get('social_youtube', config('brand.social.youtube'));
                    @endphp
                    <div class="pt-4 flex items-center gap-2.5">
                        <a href="{{ $waChannelUrl }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Channel" title="Follow our WhatsApp Channel"
                           class="w-8 h-8 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#174D35] border border-white/30 flex items-center justify-center shadow-sm hover:shadow-md transition-all duration-200 hover:scale-110 active:scale-95">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391s.406 0 .578.016c.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.141-.313.297-.141.609.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.359 2.438 1.516.313.156.5.125.688-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
                        </a>
                        <a href="{{ $fbUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"
                           class="w-8 h-8 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#174D35] border border-white/30 flex items-center justify-center shadow-sm hover:shadow-md transition-all duration-200 hover:scale-110 active:scale-95">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                        </a>
                        <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"
                           class="w-8 h-8 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#174D35] border border-white/30 flex items-center justify-center shadow-sm hover:shadow-md transition-all duration-200 hover:scale-110 active:scale-95">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"
                           class="w-8 h-8 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#174D35] border border-white/30 flex items-center justify-center shadow-sm hover:shadow-md transition-all duration-200 hover:scale-110 active:scale-95">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Bottom: Dark Green #103B29, Text Pure White #FFFFFF -->
        <div class="bg-[#103B29] py-3.5 border-t border-white/10 mt-5">
            <div class="w-full px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between text-xs text-white gap-4">
                <p class="text-white">&copy; {{ date('Y') }} {{ config('brand.name') }} ({{ config('brand.trademark') }}). {{ __('All rights reserved.') }} Sree Karkuvel Agencies.</p>
                <div class="flex items-center gap-4">
                    @include('site.components.language-switcher')
                    <p class="text-[11px] text-[#E5D5A5]">{{ __('Crafted with precision & purity • Pure Nature & Tradition') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Right-Side Action Buttons (WhatsApp Icon + Back to Top) -->
    <div class="fixed bottom-20 right-4 sm:bottom-8 sm:right-8 z-40 flex flex-col items-center gap-3">
        <!-- Floating WhatsApp Icon-Only Button -->
        <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Hello Golden Green Leaf, I would like to know more about your products.') }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="{{ __('Chat on WhatsApp') }}"
           title="{{ __('Chat on WhatsApp') }}"
           class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center rounded-full bg-[#25D366] hover:bg-[#1ebe5d] text-white shadow-xl border-2 border-white transition-all duration-300 hover:scale-110 active:scale-95">
            <svg class="w-6 h-6 sm:w-7 sm:h-7 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.328-1.766-.656-3.094-1.344-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.313.609-.391.813-.391s.406 0 .578.016c.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.141-.313.297-.141.609.172.313.781 1.281 1.672 2.078 1.156 1.031 2.125 1.359 2.438 1.516.313.156.5.125.688-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
        </a>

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
            class="w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center rounded-full bg-[#174D35] hover:bg-[#376B48] border border-[#E5D5A5] text-white shadow-lg backdrop-blur-md transition-all duration-300 group cursor-pointer focus:outline-none"
            aria-label="{{ __('Scroll to top') }}"
            title="{{ __('Scroll to top') }}"
            style="display: none;"
        >
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-y-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
            </svg>
        </button>
    </div>

    <!-- Mobile Fixed Bottom Navigation Bar (Native App Style: White with Forest Green Icons) -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#E5D5A5] backdrop-blur-xl px-1 sm:px-2 py-1.5 shadow-[0_-4px_24px_rgba(23,77,53,0.08)]">
        <div class="grid grid-cols-5 items-center justify-around text-center">
            
            <!-- 1. Home -->
            <a href="{{ route('site.home') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.home') ? 'text-[#174D35] font-bold' : 'text-[#5C6658] hover:text-[#174D35]' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.home') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Home') }}</span>
            </a>

            <!-- 2. Categories -->
            <a href="{{ route('site.categories.index') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.categories.*') ? 'text-[#174D35] font-bold' : 'text-[#5C6658] hover:text-[#174D35]' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.categories.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Categories') }}</span>
            </a>

            <!-- 3. Shop / Catalog -->
            <a href="{{ route('site.products.index') }}" class="flex flex-col items-center justify-center py-1 transition min-w-0 {{ request()->routeIs('site.products.*') ? 'text-[#174D35] font-bold' : 'text-[#5C6658] hover:text-[#174D35]' }}">
                <svg class="w-5 h-5 shrink-0" fill="{{ request()->routeIs('site.products.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Shop') }}</span>
            </a>

            <!-- 4. Wishlist with Live Counter -->
            <a href="{{ route('site.wishlist.index') }}" class="flex flex-col items-center justify-center py-1 transition relative min-w-0 {{ request()->routeIs('site.wishlist.*') ? 'text-red-600 font-bold' : 'text-[#5C6658] hover:text-red-600' }}">
                <div class="relative inline-block shrink-0">
                    <svg class="w-5 h-5 {{ ($wishlistCount ?? 0) > 0 ? 'text-red-500' : '' }}" fill="{{ ($wishlistCount ?? 0) > 0 || request()->routeIs('site.wishlist.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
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
            <button type="button" @click="cartDrawer = true; fetchCartData()" class="flex flex-col items-center justify-center py-1 transition text-[#5C6658] hover:text-[#174D35] cursor-pointer min-w-0">
                <div class="relative inline-block shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="cart-count-badge absolute -top-1 -right-2 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-[#174D35] text-[9px] font-bold text-white transition-all"
                          :style="cartCount > 0 ? '' : 'display: none;'"
                          style="{{ ($cartCount ?? 0) > 0 ? '' : 'display: none;' }}"
                          x-text="cartCount">
                        {{ $cartCount ?? 0 }}
                    </span>
                </div>
                <span class="text-[10px] mt-0.5 truncate max-w-full px-0.5 leading-tight">{{ __('Cart') }}</span>
            </button>

        </div>
    </nav>

    @include('site.components.floating-ad-widget')

</div>

@push('scripts')
<script>
window.gglBuyNow = async function (variantId, quantity = 1) {
    try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const url = window.GGL_ROUTES?.cartAdd || ((window.APP_URL || '') + '/cart/add');
        const checkoutUrl = window.GGL_ROUTES?.checkout || ((window.APP_URL || '') + '/checkout');
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({ variant_id: variantId, quantity: quantity, buy_now: true })
        });
        const data = await response.json();
        if (data.success) {
            window.location.href = data.checkout_url || (checkoutUrl + '?buy_now=1');
            return data;
        } else {
            if (window.showToast) window.showToast(data.message || 'Error processing request.', 'error');
            return null;
        }
    } catch (err) {
        console.error('Buy Now error:', err);
        if (window.showToast) window.showToast('Unable to proceed to checkout.', 'error');
        return null;
    }
};
window.gglMatchImgBg = function (img) {
    try {
        if (!img || !img.complete || !img.naturalWidth) return;
        const box = img.parentElement;
        if (!box) return;
        const c = document.createElement('canvas');
        c.width = 16;
        c.height = 16;
        const ctx = c.getContext('2d', { willReadFrequently: true });
        if (!ctx) return;
        ctx.drawImage(img, 0, 0, 16, 16);
        const avg = (coords) => {
            let r = 0, g = 0, b = 0;
            for (const [x, y] of coords) {
                const d = ctx.getImageData(x, y, 1, 1).data;
                r += d[0]; g += d[1]; b += d[2];
            }
            const n = coords.length;
            return 'rgb(' + Math.round(r / n) + ', ' + Math.round(g / n) + ', ' + Math.round(b / n) + ')';
        };
        const left = avg([[1, 3], [1, 8], [1, 12]]);
        const right = avg([[14, 3], [14, 8], [14, 12]]);
        box.style.background = 'linear-gradient(90deg, ' + left + ' 0%, ' + right + ' 100%)';
    } catch (e) {}
};
window.buyNowAjax = window.gglBuyNow;
window.addEventListener('DOMContentLoaded', function () {
    window.buyNowAjax = window.gglBuyNow;
    document.querySelectorAll('img[data-match-bg]').forEach(function (img) {
        if (img.complete && img.naturalWidth) window.gglMatchImgBg(img);
    });
});
window.addEventListener('load', function () {
    window.buyNowAjax = window.gglBuyNow;
});
</script>
@endpush
@endsection
