@extends('site.layouts.app', [
    'title' => \App\Models\Shared\Setting::get('seo_home_title', 'Golden Green Leaf (GGL™) | Pure Farm Harvests & Oils of Tamil Nadu')
])

@section('content')
<div class="relative overflow-hidden space-y-20 pb-20">
    
    <!-- Hero Ambient Gradients with 3D Depth Parallax -->
    <div data-parallax-speed="0.12" class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-gold-500/10 rounded-full blur-[160px] pointer-events-none will-change-transform"></div>
    <div data-parallax-speed="-0.15" class="absolute top-1/3 right-10 w-[450px] h-[450px] bg-leaf-500/10 rounded-full blur-[140px] pointer-events-none will-change-transform"></div>

    <!-- 1. Hero Banner Slider (Automatic Auto-Scroll, Animated Progress, Dot Navigation) -->
    <section class="relative" x-data="{
        activeSlide: 0,
        totalSlides: {{ $banners->count() > 0 ? $banners->count() : 1 }},
        progress: 0,
        intervalTime: 5000,
        stepTime: 50,
        timer: null,
        isPaused: false,
        touchStartX: 0,
        touchEndX: 0,
        start() {
            if (this.timer) clearInterval(this.timer);
            this.timer = setInterval(() => {
                if (!this.isPaused && this.totalSlides > 1) {
                    this.progress += (this.stepTime / this.intervalTime) * 100;
                    if (this.progress >= 100) {
                        this.next();
                    }
                }
            }, this.stepTime);
        },
        pause() {
            this.isPaused = true;
        },
        resume() {
            this.isPaused = false;
        },
        next() {
            this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
            this.progress = 0;
        },
        prev() {
            this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
            this.progress = 0;
        },
        goTo(index) {
            this.activeSlide = index;
            this.progress = 0;
        },
        handleTouchStart(e) {
            this.touchStartX = e.touches[0].clientX;
        },
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].clientX;
            const diff = this.touchStartX - this.touchEndX;
            if (diff > 40) {
                this.next();
            } else if (diff < -40) {
                this.prev();
            }
        }
    }" 
    x-init="start()" 
    @mouseenter="pause()" 
    @mouseleave="resume()"
    @touchstart.passive="handleTouchStart($event)"
    @touchend.passive="handleTouchEnd($event)">
        
        <!-- Main Slide Viewport -->
        <div class="relative min-h-[460px] sm:min-h-[500px] md:min-h-[540px] lg:min-h-[580px] flex items-center overflow-hidden border-b border-gold-500/20 bg-dark-bg">
            
            @forelse($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" 
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-[0.98] translate-x-12"
                     x-transition:enter-end="opacity-100 scale-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100 translate-x-0"
                     x-transition:leave-end="opacity-0 scale-[1.02] -translate-x-12"
                     class="absolute inset-0 flex items-center px-4 sm:px-8 md:px-12 lg:px-16 xl:px-20 py-8 sm:py-12"
                     style="{{ $banner->image_url ? 'background-image: linear-gradient(to right, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.82) 42%, rgba(0,0,0,0.40) 75%, rgba(0,0,0,0.55) 100%), url(' . $banner->image_url . '); background-size: cover; background-position: center right;' : '' }}">
                    
                    <div class="max-w-3xl space-y-3 sm:space-y-4 md:space-y-5 text-left z-10">
                        
                        <!-- Badge Chip with live pulsating glow -->
                        @if($banner->badge_text)
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gold-500/40 bg-gold-500/15 backdrop-blur-md shadow-gold-sm">
                                <span class="relative flex h-2 w-2">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-leaf-400 opacity-75"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2 bg-leaf-500"></span>
                                </span>
                                <span class="text-[10px] sm:text-[11px] uppercase tracking-widest text-gold-300 font-heading font-bold font-mono">{{ $banner->badge_text }}</span>
                            </div>
                        @endif

                        <!-- Slide Main Headline -->
                        <h1 class="font-heading text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black tracking-tight text-white leading-[1.18] drop-shadow-md">
                            {{ $banner->title }}
                        </h1>

                        <!-- Subtitle Description -->
                        @if($banner->subtitle)
                            <p class="text-xs sm:text-sm md:text-base text-dark-muted max-w-xl leading-relaxed">
                                {{ $banner->subtitle }}
                            </p>
                        @endif

                        <!-- Key USP Pills -->
                        <div class="flex flex-wrap items-center gap-2 pt-1 text-[11px] text-dark-muted font-medium">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                100% Traditional Purity
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Pudukkottai Harvests
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300 hidden sm:inline-flex">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Direct MRP Storefront
                            </span>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="pt-2 sm:pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ $banner->button_link }}" class="btn-gold px-6 py-2.5 sm:py-3 rounded-xl font-bold shadow-gold text-xs sm:text-sm tracking-wide flex items-center gap-2 group">
                                <span>{{ $banner->button_text }}</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('site.products.index') }}" class="px-5 py-2.5 sm:py-3 rounded-xl font-semibold border border-gold-500/40 text-gold-300 hover:bg-gold-500/15 backdrop-blur-md transition text-xs sm:text-sm flex items-center gap-1.5">
                                <span>Explore All Products</span>
                            </a>
                        </div>

                    </div>

                    <!-- Slide Counter in Corner -->
                    <div class="absolute top-6 right-6 hidden md:flex items-center gap-2 px-3 py-1 rounded-full bg-black/60 border border-gold-500/30 backdrop-blur-md text-[11px] font-mono text-gold-400">
                        <span class="font-bold text-white">0{{ $index + 1 }}</span>
                        <span class="text-dark-muted">/</span>
                        <span>0{{ $banners->count() }}</span>
                    </div>

                </div>
            @empty
                <div class="text-center px-4 max-w-2xl mx-auto py-16">
                    <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                        Pure Traditional Purity, <br>
                        <span class="gold-gradient-text">Crafted With Nature.</span>
                    </h1>
                    <p class="mt-3 text-sm text-dark-muted">Discover authentic wood-pressed oils, single-origin Nilgiri teas, raw wild honey, and whole grains under the prestigious <strong class="text-gold-300">GGL™</strong> mark.</p>
                    <div class="mt-6">
                        <a href="{{ route('site.products.index') }}" class="btn-gold px-6 py-3 rounded-xl font-bold text-sm shadow-gold">Explore Collection &rarr;</a>
                    </div>
                </div>
            @endforelse

            <!-- Prev / Next Slider Navigation Chevrons -->
            @if($banners->count() > 1)
                <button @click="prev()" aria-label="Previous Slide" class="absolute left-4 top-1/2 -translate-y-1/2 p-3 rounded-xl bg-black/60 hover:bg-gold-500/20 border border-gold-500/30 text-gold-400 hover:text-white transition backdrop-blur-md hidden sm:flex items-center justify-center z-20 group">
                    <svg class="w-5 h-5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click="next()" aria-label="Next Slide" class="absolute right-4 top-1/2 -translate-y-1/2 p-3 rounded-xl bg-black/60 hover:bg-gold-500/20 border border-gold-500/30 text-gold-400 hover:text-white transition backdrop-blur-md hidden sm:flex items-center justify-center z-20 group">
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Interactive Dot / Pill Indicators with Smooth Progress Fill -->
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex items-center gap-2 z-20 bg-black/50 px-3.5 py-1.5 rounded-full border border-gold-500/25 backdrop-blur-md">
                    @foreach($banners as $index => $banner)
                        <button @click="goTo({{ $index }})" 
                                class="relative h-2 rounded-full transition-all duration-300 overflow-hidden cursor-pointer"
                                :class="activeSlide === {{ $index }} ? 'w-10 bg-gold-500/30' : 'w-2 bg-white/20 hover:bg-gold-400/50'"
                                title="{{ $banner->title }}">
                            <!-- Live Progress bar fill for active slide -->
                            <span x-show="activeSlide === {{ $index }}" 
                                  class="absolute top-0 left-0 bottom-0 bg-gradient-to-r from-gold-400 to-gold-300 rounded-full transition-all duration-75"
                                  :style="'width: ' + progress + '%'"></span>
                        </button>
                    @endforeach
                </div>
            @endif

        </div>

        <!-- Continuous Auto-Scrolling Marquee Ticker Strip -->
        <div class="relative overflow-hidden bg-surface-elevated border-b border-gold-500/15 py-2.5 text-xs">
            <div class="flex items-center whitespace-nowrap animate-marquee">
                <div class="inline-flex items-center gap-6 text-dark-muted px-4 font-mono uppercase text-[11px] tracking-wider">
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">✦</span> 100% Traditional Vaagai Wood-Pressed Oils</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌿</span> Single-Origin High-Elevation Nilgiri Teas</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍯</span> Raw Forest Wild Honey & Ancestral Bilona Ghee</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌾</span> Traditional Red Rice Aval & Nutrient Millet Flakes</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍫</span> Artisanal Handcrafted Chocolates & Roasted Dry Fruits</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">📍</span> Sree Karkuvel Agencies, Pudukkottai</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> Strict MRP Storefront Transparency</span>
                    <span class="text-gold-500/40">•</span>
                </div>
                <!-- Duplicate for seamless infinite loop -->
                <div class="inline-flex items-center gap-6 text-dark-muted px-4 font-mono uppercase text-[11px] tracking-wider" aria-hidden="true">
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">✦</span> 100% Traditional Vaagai Wood-Pressed Oils</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌿</span> Single-Origin High-Elevation Nilgiri Teas</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍯</span> Raw Forest Wild Honey & Ancestral Bilona Ghee</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌾</span> Traditional Red Rice Aval & Nutrient Millet Flakes</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍫</span> Artisanal Handcrafted Chocolates & Roasted Dry Fruits</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">📍</span> Sree Karkuvel Agencies, Pudukkottai</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> Strict MRP Storefront Transparency</span>
                    <span class="text-gold-500/40">•</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Trust Badges Strip -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d">
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm grid grid-cols-2 md:grid-cols-4 gap-6 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 flex items-center justify-center text-gold-400 font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px]">100% Cold/Wood Pressed</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5">Room-temp crushing &bull; Zero chemicals</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-leaf-500/10 border border-leaf-500/30 flex items-center justify-center text-leaf-400 font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px]">Direct Farm Sourced</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5">Nilgiri hills & Tamil Nadu groves</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 flex items-center justify-center text-gold-400 font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px]">MRP Transparency</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5">Zero distributor markups &bull; All inclusive</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-green-500/10 border border-green-500/30 flex items-center justify-center text-green-400 font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div>
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px]">Careful Packaging</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5">Food-grade airtight & leak-proof</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Category Showcase Grid with 3D Scroll Reveal & Card Tilt -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 scroll-3d-left">
            <div>
                <span class="text-xs uppercase font-mono tracking-widest text-gold-400">Pure Product Ranges</span>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold gold-gradient-text mt-1">Explore by Category</h2>
            </div>
            <a href="{{ route('site.categories.index') }}" class="text-xs text-gold-400 hover:text-gold-300 font-semibold mt-2 md:mt-0 flex items-center gap-1">
                <span>View All 10 Ranges</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 perspective-1000">
            @foreach($categories as $category)
                <a href="{{ route('site.category.show', $category->slug) }}" 
                   class="glass-card card-3d-tilt scroll-3d stagger-{{ ($loop->index % 5) + 1 }} rounded-2xl border border-gold-500/20 p-5 text-center hover:border-gold-500/60 hover:shadow-gold transition duration-300 group flex flex-col items-center">
                    
                    <div class="w-14 h-14 rounded-2xl bg-surface-elevated border border-gold-500/30 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:border-gold-400 transition duration-300">
                        <svg class="w-7 h-7 text-gold-400 group-hover:text-gold-300 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>

                    <h3 class="font-heading font-bold text-xs sm:text-sm text-dark-text group-hover:text-gold-400 transition">{{ $category->name }}</h3>
                    <span class="text-[10px] text-dark-muted font-mono mt-1">{{ $category->products_count }} products</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 4. Featured Collections (Best Sellers & Offers) with 3D Tilt Cards -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8 border-b border-gold-500/15 pb-4 scroll-3d-left">
            <div>
                <span class="text-xs uppercase font-mono tracking-widest text-gold-400">Curated Staples</span>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold gold-gradient-text mt-1">Best Selling Harvests</h2>
            </div>
            <a href="{{ route('site.products.index') }}" class="text-xs text-gold-400 hover:underline">View Catalog &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 perspective-1000">
            @forelse($bestSellers as $product)
                @php
                    $primaryVariant = $product->variants->first();
                    $isOutOfStock = $primaryVariant && $primaryVariant->stock <= 0;
                @endphp
                <div class="glass-card card-3d-tilt scroll-3d stagger-{{ ($loop->index % 4) + 1 }} rounded-2xl border border-gold-500/20 overflow-hidden hover:border-gold-500/50 hover:shadow-gold transition duration-300 flex flex-col justify-between group">
                    <div class="relative">
                        <a href="{{ route('site.product.show', $product->slug) }}" class="block aspect-square bg-surface-elevated overflow-hidden">
                            <img src="{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                 alt="{{ $product->primaryImage?->alt_text ?? $product->name }}" 
                                 loading="lazy" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </a>

                        @if($isOutOfStock)
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-red-500/80 text-white font-mono shadow">Out of Stock</span>
                        @elseif($product->is_new)
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-green-500/80 text-white font-mono shadow">New Season</span>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">{{ $product->category->name }}</span>
                            <a href="{{ route('site.product.show', $product->slug) }}" class="font-heading font-bold text-sm text-dark-text hover:text-gold-400 transition line-clamp-1 mt-0.5">
                                {{ $product->name }}
                            </a>
                            <p class="text-[11px] text-dark-muted line-clamp-2 mt-1">{{ $product->short_description ?? 'Pure, authentic natural product.' }}</p>
                        </div>

                        <div class="pt-3 border-t border-gold-500/15 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-dark-muted block">MRP</span>
                                <span class="font-mono font-bold text-sm text-gold-400">
                                    ₹{{ number_format($primaryVariant?->price ?? 0, 2) }}
                                </span>
                                @if($primaryVariant)
                                    <span class="text-[10px] text-dark-muted block font-mono">({{ $primaryVariant->label }})</span>
                                @endif
                            </div>

                            <a href="{{ route('site.product.show', $product->slug) }}" class="btn-gold px-3.5 py-1.5 rounded-xl text-xs font-semibold shadow-gold-sm">
                                View &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-4 text-center py-12 text-dark-muted text-xs">
                    No best seller products flagged yet. Visit catalog to browse all ranges.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 5. Promotional Video Section (Lazy loaded embed, Gold frame) -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d">
        <div class="glass-card rounded-3xl border border-gold-500/30 p-8 sm:p-12 shadow-gold text-center relative overflow-hidden">
            <div class="max-w-2xl mx-auto space-y-3 mb-8">
                <span class="text-xs uppercase font-mono tracking-widest text-gold-400">Behind the Harvest</span>
                <h2 class="text-2xl sm:text-4xl font-heading font-bold gold-gradient-text">{{ $promoVideo['title'] }}</h2>
                <p class="text-xs sm:text-sm text-dark-muted">Discover our traditional wood chekku oil mills and organic leaf estates in Tamil Nadu.</p>
            </div>

            <!-- Video Responsive Container -->
            <div class="max-w-3xl mx-auto aspect-video rounded-2xl overflow-hidden border border-gold-500/40 shadow-2xl bg-black">
                <iframe src="{{ $promoVideo['url'] }}" 
                        title="{{ $promoVideo['title'] }}" 
                        loading="lazy" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen 
                        class="w-full h-full border-0"></iframe>
            </div>
        </div>
    </section>

    <!-- 6. Brand Story Strip with Leaf Motif & Gold Dividers -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-3xl border border-gold-500/30 p-8 sm:p-12 relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 scroll-3d-left">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-gold-400"></span>
                        <span class="text-xs uppercase tracking-widest font-mono text-gold-400 font-bold">The Sree Karkuvel Heritage</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-heading font-bold text-white">
                        Born in Pudukkottai, <br class="hidden sm:inline">
                        <span class="gold-gradient-text">Dedicated to Pure Human Wellness.</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
                        Under the visionary leadership of <strong>Subha</strong>, Golden Green Leaf (GGL™) was founded to revive authentic Tamil agricultural heritage. We bypass industrial chemical extraction, artificial preservatives, and multi-tier distributor markups to deliver farm-fresh harvest directly to homes across India at true Maximum Retail Price.
                    </p>
                    <div class="pt-2 flex items-center gap-6 text-xs text-dark-muted">
                        <div>
                            <span class="text-gold-400 font-bold block text-sm font-mono">GSTIN</span>
                            <span>33FWSPS1961M1ZN</span>
                        </div>
                        <div class="w-px h-8 bg-gold-500/20"></div>
                        <div>
                            <span class="text-gold-400 font-bold block text-sm font-mono">Location</span>
                            <span>Pudukkottai, Tamil Nadu</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 flex items-center justify-center scroll-3d-right">
                    <div class="p-6 rounded-2xl border border-gold-500/30 bg-surface-elevated/50 text-center space-y-3 card-3d-tilt">
                        <img src="{{ asset(config('brand.logo_dark')) }}" alt="GGL Brand Emblem" class="h-28 w-auto mx-auto object-contain">
                        <span class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-widest block">GGL™ Quality Guarantee</span>
                        <p class="text-[10px] text-dark-muted italic">"From our traditional groves directly to your kitchen table."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
