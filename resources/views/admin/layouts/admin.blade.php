@extends('global.layouts.base', ['title' => $title ?? 'GGL Admin Panel'])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/admin.css', 'resources/js/global.js', 'resources/js/admin.js'])
@endsection

@section('body')
<div x-data="{ 
    sidebarOpen: true, 
    mobileSidebar: false,
    outOfStockCount: {{ (int) ($adminOutOfStockCount ?? 0) }}
}" 
@stock-count-updated.window="outOfStockCount = $event.detail.zeroStockCount"
class="flex h-screen overflow-hidden bg-black text-dark-text">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebar" 
         x-cloak 
         @click="mobileSidebar = false" 
         class="fixed inset-0 z-40 bg-black/80 backdrop-blur-sm lg:hidden"></div>

    <!-- Admin Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 flex flex-col admin-sidebar transition-all duration-300 lg:static"
           :class="{
               'w-64': sidebarOpen,
               'w-20': !sidebarOpen,
               'translate-x-0': mobileSidebar,
               '-translate-x-full lg:translate-x-0': !mobileSidebar
           }">
        
        <!-- Sidebar Brand Header -->
        <div class="h-20 flex items-center justify-between px-4 border-b border-gold-500/20">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <img src="{{ asset(config('brand.logo_dark')) }}" 
                     alt="{{ config('brand.name') }}" 
                     class="h-10 w-auto shrink-0 object-contain"
                     style="aspect-ratio: 748 / 1280;">
                <div x-show="sidebarOpen" class="flex flex-col whitespace-nowrap transition-opacity duration-200">
                    <span class="font-heading text-sm font-bold tracking-wider gold-gradient-text uppercase">
                        GGL Admin
                    </span>
                    <span class="text-[9px] tracking-widest text-dark-muted uppercase font-semibold">
                        Management Hub
                    </span>
                </div>
            </a>

            <!-- Desktop Collapse Toggle -->
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex p-1.5 rounded-lg text-dark-muted hover:text-gold-400 hover:bg-gold-500/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links -->
        <div class="flex-1 overflow-y-auto px-3 py-6 space-y-1.5">
            
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
            </a>

            <!-- Section: Catalog -->
            <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-gold-500/70 font-semibold">
                Catalog & Inventory
            </div>

            <a href="{{ route('admin.products.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Products</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Categories</span>
            </a>

            <a href="{{ route('admin.stock.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.stock.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <div class="relative shrink-0 flex items-center justify-center">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <!-- Mini badge when sidebar is collapsed -->
                    <span x-show="!sidebarOpen && outOfStockCount > 0"
                          x-text="outOfStockCount > 99 ? '99+' : outOfStockCount"
                          style="{{ ($adminOutOfStockCount ?? 0) > 0 ? '' : 'display: none;' }}"
                          class="absolute -top-1.5 -right-2 min-w-[16px] h-4 px-1 flex items-center justify-center text-[9px] font-bold text-white bg-red-600 rounded-full border border-dark-bg shadow">
                        {{ ($adminOutOfStockCount ?? 0) > 99 ? '99+' : ($adminOutOfStockCount ?? 0) }}
                    </span>
                </div>
                <div x-show="sidebarOpen" class="flex-1 flex items-center justify-between min-w-0">
                    <span class="whitespace-nowrap">Stock &amp; Inventory</span>
                    <!-- Out of stock red count badge -->
                    <span x-show="outOfStockCount > 0" 
                          x-text="outOfStockCount"
                          style="{{ ($adminOutOfStockCount ?? 0) > 0 ? '' : 'display: none;' }}"
                          title="Out of stock items count"
                          class="ml-2 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-bold leading-none text-white bg-red-600 rounded-full shadow-sm">
                        {{ ($adminOutOfStockCount ?? 0) }}
                    </span>
                </div>
            </a>

            <!-- Section: Sales -->
            <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-gold-500/70 font-semibold">
                Sales & Orders
            </div>

            <a href="{{ route('admin.orders.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Orders & Tracking</span>
            </a>

            <a href="{{ route('admin.shipping.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.shipping.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Shipping Charges</span>
            </a>

            <a href="{{ route('admin.customers.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.customers.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Customers</span>
            </a>

            <a href="{{ route('admin.coupons.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.coupons.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Coupons</span>
            </a>

            <a href="{{ route('admin.offers.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.offers.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div x-show="sidebarOpen" class="flex-1 flex items-center justify-between min-w-0">
                    <span class="whitespace-nowrap">Offers</span>
                    <span class="px-1.5 py-0.5 text-[9px] font-bold rounded bg-amber-500/20 text-amber-300 border border-amber-500/30 uppercase tracking-wider">Deals</span>
                </div>
            </a>

            <a href="{{ route('admin.reports.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Reports</span>
            </a>

            <!-- Section: Marketing & Content -->
            <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-gold-500/70 font-semibold">
                Storefront & Brand
            </div>

            <a href="{{ route('admin.banners.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.banners.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Hero Banners</span>
            </a>

            <a href="{{ route('admin.video-ads.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.video-ads.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Video Ads</span>
            </a>

            <a href="{{ route('admin.promo-sections.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.promo-sections.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Promo Sections</span>
            </a>

            <a href="{{ route('admin.pages.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.pages.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Pages & CMS</span>
            </a>

            <a href="{{ route('admin.enquiries.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.enquiries.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Enquiries</span>
            </a>

            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : 'text-dark-muted hover:text-gold-300 hover:bg-gold-500/5' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Settings</span>
            </a>

        </div>

        <!-- Sidebar Footer / Logout -->
        <div class="p-3 border-t border-gold-500/20">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold text-red-400 hover:bg-red-500/10 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span x-show="sidebarOpen">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Workspace -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Admin Topbar -->
        <header class="h-20 admin-topbar flex items-center justify-between px-6 z-30">
            <div class="flex items-center gap-4">
                <button @click="mobileSidebar = true" class="lg:hidden p-2 text-dark-muted hover:text-gold-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="font-heading text-lg font-semibold gold-gradient-text uppercase tracking-wide">
                    @yield('title', 'Overview')
                </h1>
            </div>

            <!-- Topbar Actions -->
            <div class="flex items-center gap-5">
                <!-- View Storefront Link -->
                <a href="{{ route('site.home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gold-500/30 text-xs text-gold-300 hover:bg-gold-500/10 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    <span>View Storefront</span>
                </a>

                <!-- Admin Profile Pill -->
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-gold-gradient text-black flex items-center justify-center font-bold text-xs">
                        {{ substr(auth('admin')->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="hidden sm:flex flex-col text-left">
                        <span class="text-xs font-semibold text-white">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
                        <span class="text-[10px] text-leaf-400 font-mono capitalize">{{ auth('admin')->user()->role->slug ?? 'Super Admin' }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Admin Main Content View -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-black">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs flex items-center justify-between" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-400/70 hover:text-emerald-300 font-bold">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs flex items-center justify-between" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-red-400/70 hover:text-red-300 font-bold">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

</div>
@endsection
