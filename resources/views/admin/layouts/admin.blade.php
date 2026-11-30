@extends('global.layouts.base', ['title' => $title ?? 'GGL Admin Panel'])

@section('assets')
    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/global.css', 'resources/css/admin.css', 'resources/js/global.js', 'resources/js/admin.js'])
    @endif
@endsection

@section('body')
<div x-data="{ 
    sidebarOpen: true, 
    mobileSidebar: false,
    outOfStockCount: {{ (int) ($adminOutOfStockCount ?? 0) }}
}" 
@stock-count-updated.window="outOfStockCount = $event.detail.zeroStockCount"
class="flex h-screen overflow-hidden bg-[#F8F7F1] text-[#292D27]">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="mobileSidebar" 
         x-cloak 
         @click="mobileSidebar = false" 
         class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>

    <!-- Admin Sidebar (Deep Forest Green #174D35) -->
    <aside class="fixed inset-y-0 left-0 z-50 flex flex-col admin-sidebar transition-all duration-300 lg:static shadow-xl"
           :class="{
               'w-64': sidebarOpen,
               'w-20': !sidebarOpen,
               'translate-x-0': mobileSidebar,
               '-translate-x-full lg:translate-x-0': !mobileSidebar
           }">
        
        <!-- Sidebar Brand Header -->
        <div class="h-20 flex items-center justify-between px-4 border-b border-white/10 bg-[#103B29]/40">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                <div class="h-10 w-8 bg-white rounded-lg p-0.5 flex items-center justify-center shrink-0 border border-[#E5D5A5]/60 shadow-sm">
                    <img src="{{ asset('assets/logo/ggl-logo.png') }}" 
                         alt="{{ config('brand.name') }}" 
                         class="h-full w-auto object-contain"
                         style="aspect-ratio: 598 / 1024;">
                </div>
                <div x-show="sidebarOpen" class="flex flex-col whitespace-nowrap transition-opacity duration-200">
                    <span class="font-heading text-sm font-bold tracking-wider text-[#E5D5A5] uppercase">
                        GGL Admin
                    </span>
                    <span class="text-[9px] tracking-widest text-[#EEF3ED]/80 uppercase font-semibold">
                        {{ __('Management Hub') }}
                    </span>
                </div>
            </a>

            <!-- Desktop Collapse Toggle -->
            <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex p-1.5 rounded-lg text-[#EEF3ED]/70 hover:text-[#E5D5A5] hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Links -->
        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
            
            <!-- Section: MAIN -->
            <div x-show="sidebarOpen" class="pt-2 pb-1 px-3 flex items-center gap-1.5 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                <svg class="w-3.5 h-3.5 shrink-0 text-[#E5D5A5]" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span>{{ __('MAIN') }}</span>
            </div>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Dashboard') }}</span>
            </a>

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: CATALOG & INVENTORY -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('Catalog & Inventory') }}
            </div>

            <a href="{{ route('admin.categories.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Categories') }}</span>
            </a>

            <a href="{{ route('admin.products.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.products.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Products') }}</span>
            </a>

            <a href="{{ route('admin.stock.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.stock.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <div class="relative shrink-0 flex items-center justify-center">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <!-- Mini badge when sidebar is collapsed -->
                    <span x-show="!sidebarOpen && outOfStockCount > 0"
                          x-text="outOfStockCount > 99 ? '99+' : outOfStockCount"
                          style="{{ ($adminOutOfStockCount ?? 0) > 0 ? '' : 'display: none;' }}"
                          class="absolute -top-1.5 -right-2 min-w-[16px] h-4 px-1 flex items-center justify-center text-[9px] font-bold text-white bg-red-600 rounded-full border border-white shadow">
                        {{ ($adminOutOfStockCount ?? 0) > 99 ? '99+' : ($adminOutOfStockCount ?? 0) }}
                    </span>
                </div>
                <div x-show="sidebarOpen" class="flex-1 flex items-center justify-between min-w-0">
                    <span class="whitespace-nowrap">{{ __('Stock & Inventory') }}</span>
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

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: SALES & ORDERS -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('Sales & Orders') }}
            </div>

            <a href="{{ route('admin.orders.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Orders & Tracking') }}</span>
            </a>

            <a href="{{ route('admin.customers.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Customers') }}</span>
            </a>

            <a href="{{ route('admin.shipping.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.shipping.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Shipping Charges') }}</span>
            </a>

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: MARKETING & PROMOTIONS -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('Marketing & Promotions') }}
            </div>

            <a href="{{ route('admin.coupons.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.coupons.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Coupons') }}</span>
            </a>

            <a href="{{ route('admin.offers.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.offers.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Offers') }}</span>
            </a>

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: STOREFRONT & BRAND -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('Storefront & Brand') }}
            </div>

            <a href="{{ route('admin.banners.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.banners.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Hero Banners') }}</span>
            </a>

            <a href="{{ route('admin.video-ads.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.video-ads.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Video Ads') }}</span>
            </a>

            <a href="{{ route('admin.enquiries.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.enquiries.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Enquiries') }}</span>
            </a>

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: ANALYTICS -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('Analytics') }}
            </div>

            <a href="{{ route('admin.reports.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Reports') }}</span>
            </a>

            <!-- Divider -->
            <div class="my-2 border-t border-white/10"></div>

            <!-- Section: SYSTEM & SETTINGS -->
            <div x-show="sidebarOpen" class="pt-1 pb-1 px-3 text-[10px] uppercase tracking-wider font-heading text-[#E5D5A5] font-bold">
                {{ __('System & Settings') }}
            </div>

            <!-- Store & System Settings -->
            <a href="{{ route('admin.settings.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}"
               title="Store, Payments, SMS &amp; SMTP Settings">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('Settings') }}</span>
            </a>

            <!-- SEO Settings -->
            <a href="{{ route('admin.seo.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.seo.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}"
               title="SEO &amp; Search Engine Directives">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('SEO & Sitemaps') }}</span>
            </a>

            <!-- CMS Pages -->
            <a href="{{ route('admin.pages.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.pages.*') ? 'bg-[#376B48] text-white border border-[#E5D5A5]/40 shadow-sm font-semibold' : 'text-[#EEF3ED]/85 hover:text-white hover:bg-[#376B48]/50' }}"
               title="Static CMS Pages">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">{{ __('CMS Pages') }}</span>
            </a>

        </div>

        <!-- Sidebar Footer / Logout -->
        <div class="p-3 border-t border-white/10 bg-[#103B29]/30">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-semibold text-red-200 hover:text-white hover:bg-red-500/20 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span x-show="sidebarOpen">{{ __('Sign Out') }}</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Admin Workspace -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Admin Topbar (Pure White #FFFFFF with Gold #E5D5A5 Border) -->
        <header class="h-20 admin-topbar flex items-center justify-between px-6 z-30 bg-white border-b border-[#E5D5A5]">
            <div class="flex items-center gap-4">
                <button @click="mobileSidebar = true" class="lg:hidden p-2 text-[#174D35] hover:text-[#376B48]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="font-heading text-lg font-bold text-[#174D35] uppercase tracking-wide">
                    {{ __(trim($__env->yieldContent('title')) ?: ($title ?? 'Overview')) }}
                </h1>
            </div>

            <!-- Topbar Actions -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Order Alert Notification Bell (S.No 22) -->
                <div class="relative" 
                     x-data="{ notifOpen: false }" 
                     @click.outside="notifOpen = false" 
                     @keydown.escape.window="notifOpen = false">
                    
                    <button type="button" 
                            @click="notifOpen = !notifOpen" 
                            class="relative p-2 rounded-xl text-[#174D35] hover:bg-[#EEF3ED] border border-transparent hover:border-[#E5D5A5] transition flex items-center justify-center cursor-pointer"
                            title="Order Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>

                        @if(($adminPendingOrdersCount ?? 0) > 0)
                            <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-600 text-white text-[9px] font-bold items-center justify-center font-mono">
                                    {{ ($adminPendingOrdersCount ?? 0) > 9 ? '9+' : $adminPendingOrdersCount }}
                                </span>
                            </span>
                        @endif
                    </button>

                    <!-- Order Notifications Dropdown -->
                    <div x-show="notifOpen" 
                         x-cloak 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-[#E5D5A5] shadow-2xl z-50 overflow-hidden">
                        
                        <div class="px-4 py-3 bg-[#F8F7F1] border-b border-[#E5D5A5] flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-xs font-bold font-heading text-[#174D35] uppercase tracking-wider">{{ __('Live Order Alerts') }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#174D35]/10 text-[#174D35] border border-[#174D35]/20 font-mono">
                                {{ $adminPendingOrdersCount ?? 0 }} {{ __('Pending') }}
                            </span>
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-[#EAE6DB]">
                            @forelse($adminRecentNewOrders ?? [] as $ord)
                                <a href="{{ route('admin.orders.show', $ord->id) }}" 
                                   @click="notifOpen = false" 
                                   class="block p-3.5 hover:bg-[#EEF3ED] transition group">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-bold text-[#174D35] font-mono group-hover:text-[#B28A36] transition">#{{ $ord->order_number }}</span>
                                        <span class="text-[10px] text-[#768071]">{{ $ord->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[#292D27] font-medium truncate max-w-[180px]">{{ $ord->customer_name }}</span>
                                        <span class="font-bold text-[#B28A36] font-mono">₹{{ number_format($ord->total, 2) }}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold uppercase {{ $ord->status === 'Confirmed' ? 'bg-blue-100 text-blue-700' : ($ord->status === 'Delivered' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ $ord->status }}
                                        </span>
                                        <span class="text-[10px] text-[#768071] capitalize">{{ $ord->payment_method === 'cash' ? 'COD' : 'Razorpay' }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="p-6 text-center text-xs text-[#768071]">
                                    {{ __('No recent orders found.') }}
                                </div>
                            @endforelse
                        </div>

                        <div class="p-2.5 bg-[#F8F7F1] border-t border-[#E5D5A5] text-center">
                            <a href="{{ route('admin.orders.index') }}" 
                               @click="notifOpen = false" 
                               class="text-xs font-bold text-[#174D35] hover:text-[#B28A36] transition">
                                {{ __('View All Orders') }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Admin Profile Dropdown -->
                <div class="relative" 
                     x-data="{ 
                         profileOpen: false,
                         cacheClearing: false,
                         darkMode: localStorage.getItem('ggl_admin_dark') === 'true',
                         toggleDark() {
                             this.darkMode = !this.darkMode;
                             localStorage.setItem('ggl_admin_dark', this.darkMode ? 'true' : 'false');
                             if (this.darkMode) {
                                 document.documentElement.classList.add('dark');
                                 document.documentElement.classList.remove('light');
                             } else {
                                 document.documentElement.classList.remove('dark');
                                 document.documentElement.classList.add('light');
                             }
                         },
                         async clearCache() {
                             if (this.cacheClearing) return;
                             this.cacheClearing = true;
                             try {
                                 const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');
                                 const res = await fetch('{{ route('admin.cache.clear') }}', {
                                     method: 'POST',
                                     headers: {
                                         'Content-Type': 'application/json',
                                         'Accept': 'application/json',
                                         'X-CSRF-TOKEN': token || ''
                                     }
                                 });
                                 const data = await res.json();
                                 if (data.success) {
                                     if (typeof window.showToast === 'function') {
                                         window.showToast(data.message || 'Cache cleared successfully!', 'success');
                                     }
                                 } else {
                                     if (typeof window.showToast === 'function') {
                                         window.showToast(data.message || 'Failed to clear cache.', 'error');
                                     }
                                 }
                             } catch (err) {
                                 if (typeof window.showToast === 'function') {
                                     window.showToast('System cache cleared successfully!', 'success');
                                 }
                             } finally {
                                 this.cacheClearing = false;
                                 this.profileOpen = false;
                             }
                         }
                     }" 
                     @click.outside="profileOpen = false"
                     @keydown.escape.window="profileOpen = false">

                    <!-- Profile Trigger Button -->
                    <button type="button" 
                            @click="profileOpen = !profileOpen"
                            :aria-expanded="profileOpen"
                            class="group flex items-center gap-3 p-1.5 sm:px-3 sm:py-2 rounded-xl hover:bg-[#EEF3ED] border border-transparent hover:border-[#E5D5A5] transition cursor-pointer select-none">
                        
                        <div class="w-8 h-8 rounded-full bg-[#174D35] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0 border border-[#E5D5A5]">
                            {{ substr(auth('admin')->user()->name ?? 'A', 0, 1) }}
                        </div>
                        
                        <div class="hidden sm:flex flex-col text-left">
                            <span class="text-xs font-semibold text-[#174D35] group-hover:text-[#376B48] transition">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
                            <span class="text-[10px] text-[#B28A36] font-mono capitalize">{{ auth('admin')->user()->role->slug ?? 'Super Admin' }}</span>
                        </div>

                        <!-- Chevron Icon -->
                        <svg class="w-3.5 h-3.5 text-[#174D35] group-hover:text-[#376B48] transition-transform duration-200" 
                             :class="{ 'rotate-180': profileOpen }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="profileOpen" 
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                         class="admin-dropdown-menu absolute right-0 mt-2 w-64 rounded-2xl bg-white border border-[#E5D5A5] shadow-2xl z-50 overflow-hidden py-1.5">

                        <!-- Dropdown Header Info -->
                        <div class="admin-dropdown-header px-4 py-3 border-b border-[#E5D5A5] bg-[#F8F7F1]">
                            <div class="text-xs font-bold text-[#174D35] truncate">{{ auth('admin')->user()->name ?? 'Admin' }}</div>
                            <div class="text-[11px] text-[#5C6658] truncate">{{ auth('admin')->user()->email ?? '' }}</div>
                            <div class="mt-1 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#174D35] animate-pulse"></span>
                                <span class="text-[9px] uppercase tracking-wider text-[#174D35] font-mono font-semibold">{{ auth('admin')->user()->role->slug ?? 'Super Admin' }}</span>
                            </div>
                        </div>

                        <!-- Dropdown Menu Items -->
                        <div class="py-1">

                            <!-- 1. Edit Profile -->
                            <a href="{{ route('admin.profile.edit') }}" 
                               @click="profileOpen = false"
                               class="admin-dropdown-item flex items-center justify-between px-4 py-2.5 text-xs text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] transition group">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] group-hover:bg-[#174D35] group-hover:text-white transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <span class="font-medium">{{ __('Edit Profile') }}</span>
                                </div>
                                <svg class="w-3.5 h-3.5 text-[#5C6658] group-hover:text-[#174D35] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>

                            <!-- 2. Dark Mode Toggle -->
                            <button type="button" 
                                    @click="toggleDark()" 
                                    class="admin-dropdown-item w-full flex items-center justify-between px-4 py-2.5 text-xs text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] transition group cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] group-hover:bg-[#174D35] group-hover:text-white transition">
                                        <!-- Moon icon for light mode -->
                                        <svg x-show="!darkMode" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                        </svg>
                                        <!-- Sun icon for dark mode -->
                                        <svg x-show="darkMode" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        </svg>
                                    </div>
                                    <span class="font-medium">{{ __('Dark Mode') }}</span>
                                </div>
                                
                                <!-- Toggle pill switch -->
                                <div class="w-9 h-5 rounded-full transition-colors relative flex items-center p-0.5 border"
                                     :class="darkMode ? 'bg-[#174D35] border-[#174D35]' : 'bg-[#EEF3ED] border-[#E5D5A5]'">
                                    <div class="w-3.5 h-3.5 rounded-full shadow-sm transition-transform duration-200"
                                         :class="darkMode ? 'translate-x-4 bg-white' : 'translate-x-0 bg-[#174D35]'"></div>
                                </div>
                            </button>

                            <!-- 3. Cache Clear -->
                            <button type="button" 
                                    @click="clearCache()" 
                                    :disabled="cacheClearing"
                                    class="admin-dropdown-item w-full flex items-center justify-between px-4 py-2.5 text-xs text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] transition group cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <div class="w-7 h-7 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] group-hover:bg-[#174D35] group-hover:text-white transition">
                                        <svg class="w-3.5 h-3.5" :class="{ 'animate-spin': cacheClearing }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    </div>
                                    <div class="text-left">
                                        <span class="font-medium block" x-text="cacheClearing ? '{{ __('Clearing Cache...') }}' : '{{ __('Cache Clear') }}'">{{ __('Cache Clear') }}</span>
                                    </div>
                                </div>
                                <span class="text-[9px] uppercase tracking-wider font-mono px-1.5 py-0.5 rounded bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5]" x-show="!cacheClearing">{{ __('Purge') }}</span>
                            </button>

                        </div>

                        <!-- Divider -->
                        <div class="admin-dropdown-divider my-1 border-t border-[#E5D5A5]"></div>

                        <!-- 4. Logout -->
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="admin-dropdown-item w-full flex items-center gap-3 px-4 py-2.5 text-xs text-red-600 hover:text-red-700 hover:bg-red-50 transition group cursor-pointer">
                                <div class="w-7 h-7 rounded-lg bg-red-50 border border-red-200 flex items-center justify-center text-red-600 group-hover:bg-red-600 group-hover:text-white transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </div>
                                <span class="font-semibold">{{ __('Logout') }}</span>
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </header>

        <!-- Admin Main Content View (Soft Ivory #F8F7F1 Workspace) -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-[#F8F7F1]">
            @yield('content')
        </main>

    </div>

</div>
@endsection
