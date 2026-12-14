@extends('site.layouts.app', [
    'title' => \App\Models\Shared\Setting::get('seo_home_title', 'Golden Green Leaf (GGL™) | Pure Farm Harvests & Oils of Tamil Nadu'),
    'description' => \App\Models\Shared\Setting::get('seo_home_description', 'Discover pure Nilgiri whole leaf teas, traditional cold-pressed wood chekku oils, raw wild forest honey, and organic millets from Tamil Nadu. Direct farm delivery at true MRP.'),
    'canonical' => route('site.home'),
])

@push('structured_data')
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('brand.name', 'Golden Green Leaf'),
        'legalName' => config('brand.company', 'Sree Karkuvel Agencies'),
        'url' => url('/'),
        'logo' => asset(\App\Models\Shared\Setting::get('logo_dark', config('brand.logo_dark'))),
        'telephone' => '+91-' . config('brand.phones.primary'),
        'email' => config('brand.emails.support'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '63/31, Kamarajapuram 8th Street',
            'addressLocality' => 'Pudukkottai',
            'addressRegion' => 'Tamil Nadu',
            'postalCode' => '622001',
            'addressCountry' => 'IN',
        ],
    ];
    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => config('brand.name', 'Golden Green Leaf'),
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('site.search') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div class="relative overflow-hidden pb-0">
    
    <!-- Hero Ambient Gradients with 3D Depth Parallax -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div data-parallax-speed="0.12" class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-gold-500/10 rounded-full blur-[160px] will-change-transform"></div>
        <div data-parallax-speed="-0.15" class="absolute top-1/3 right-10 w-[450px] h-[450px] bg-leaf-500/10 rounded-full blur-[140px] will-change-transform"></div>
    </div>

    <!-- 1. Hero Banner Slider (Automatic Auto-Scroll, Animated Progress, Dot Navigation) -->
    <section class="relative !mt-0" x-data="{
        activeSlide: 0,
        totalSlides: {{ $banners->count() > 0 ? $banners->count() : 1 }},
        progress: 0,
        intervalTime: 7000,
        stepTime: 50,
        timer: null,
        isPaused: false,
        isMuted: true,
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
        toggleMute() {
            this.isMuted = !this.isMuted;
            this.$el.querySelectorAll('.hero-banner-video').forEach(v => {
                v.muted = this.isMuted;
            });
        },
        playCurrentVideo() {
            const activeVid = this.$el.querySelector(`[data-slide='${this.activeSlide}'] video`);
            if (activeVid) {
                activeVid.currentTime = 0;
                activeVid.play().catch(() => {});
            }
        },
        next() {
            this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
            this.progress = 0;
            this.$nextTick(() => this.playCurrentVideo());
        },
        prev() {
            this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
            this.progress = 0;
            this.$nextTick(() => this.playCurrentVideo());
        },
        goTo(index) {
            this.activeSlide = index;
            this.progress = 0;
            this.$nextTick(() => this.playCurrentVideo());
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
        <style>
            .hero-banner-viewport { min-height: 300px; }
            @media (min-width: 640px) { .hero-banner-viewport { min-height: 360px; } }
            @media (min-width: 768px) { .hero-banner-viewport { min-height: 420px; } }
            @media (min-width: 1024px) { .hero-banner-viewport { min-height: 480px; } }
        </style>
        <div class="hero-banner-viewport relative min-h-[300px] sm:min-h-[360px] md:min-h-[420px] lg:min-h-[480px] flex items-center overflow-hidden border-b border-gold-500/20 bg-[#0d2b1d]">
            
            @forelse($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" 
                     data-slide="{{ $index }}"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-[0.99]"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-[1.01]"
                     class="absolute inset-0 overflow-hidden flex items-center px-4 sm:px-8 md:px-12 lg:px-16 xl:px-20 py-4 sm:py-6 md:py-7">

                    @if($banner->is_video && $banner->image_url)
                        <!-- High Performance Video Element -->
                        <video autoplay loop muted playsinline 
                               class="hero-banner-video absolute inset-0 w-full h-full object-cover z-0 pointer-events-none">
                            <source src="{{ $banner->image_url }}" type="video/mp4">
                        </video>
                    @elseif($banner->image_url)
                        <!-- Hero Banner Background Image -->
                        <img src="{{ $banner->image_url }}"
                             alt="{{ $banner->display_title }}"
                             loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                             decoding="async"
                             @if($index === 0) fetchpriority="high" @endif
                             class="absolute inset-0 w-full h-full object-cover object-center z-0 pointer-events-none select-none">
                    @endif

                    @if($banner->show_text ?? true)
                        <!-- Natural Green & Deep Forest Green Gradient Overlay for Readability -->
                        <div class="absolute inset-0 bg-gradient-to-r from-[#174D35]/90 via-[#174D35]/65 md:via-[#174D35]/50 to-[#174D35]/20 z-[1] pointer-events-none"></div>

                        <div class="max-w-2xl lg:max-w-3xl space-y-2 sm:space-y-2.5 md:space-y-3 text-left z-10 relative">
                            @if($banner->badge_text)
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border border-[#E5D5A5]/60 bg-[#C5A04A]/30 backdrop-blur-md shadow-sm">
                                    <span class="relative flex h-1.5 w-1.5">
                                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#A4C639] opacity-75"></span>
                                      <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-[#8AB45B]"></span>
                                    </span>
                                    <span class="text-[9px] sm:text-[10px] uppercase tracking-widest text-white font-heading font-bold font-mono" style="color: #FFFFFF !important;">{{ $banner->badge_text }}</span>
                                </div>
                            @endif

                            @if($banner->display_title)
                                <h1 class="font-heading text-xl sm:text-2xl md:text-3xl lg:text-[2.25rem] font-black tracking-tight leading-[1.2] hero-banner-title" style="color: #FFFFFF !important; text-shadow: 0 2px 10px rgba(0,0,0,0.75);">
                                    {{ $banner->display_title }}
                                </h1>
                            @endif

                            @if($banner->subtitle || $banner->subtitle_ta)
                                <p class="text-xs sm:text-xs md:text-sm text-white/95 max-w-xl leading-relaxed hero-banner-subtitle line-clamp-2" style="color: #F8F7F1 !important; text-shadow: 0 1px 4px rgba(0,0,0,0.6);">
                                    {{ $banner->display_subtitle }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-2 pt-0.5 text-[10px] sm:text-[11px] font-medium">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white/15 border border-[#E5D5A5]/60 text-white font-semibold shadow-xs" style="color: #FFFFFF !important;">
                                    <svg class="w-3 h-3 text-[#A4C639]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ __('100% Traditional Purity') }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white/15 border border-[#E5D5A5]/60 text-white font-semibold shadow-xs" style="color: #FFFFFF !important;">
                                    <svg class="w-3 h-3 text-[#A4C639]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ __('Pudukkottai Harvests') }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white/15 border border-[#E5D5A5]/60 text-white font-semibold shadow-xs hidden sm:inline-flex" style="color: #FFFFFF !important;">
                                    <svg class="w-3 h-3 text-[#A4C639]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    {{ __('Direct Farm Storefront') }}
                                </span>
                            </div>

                            <div class="pt-1.5 sm:pt-2 flex flex-wrap items-center gap-2.5">
                                @if($banner->display_button_text)
                                    <a href="{{ $banner->resolved_button_link ?? route('site.products.index') }}" class="btn-gold px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl font-bold shadow-md text-xs tracking-wide flex items-center gap-1.5 group !text-white" style="color: #FFFFFF !important;">
                                        <span>{{ $banner->display_button_text }}</span>
                                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                @endif
                                <a href="{{ route('site.products.index') }}" class="px-4 py-2 sm:py-2.5 rounded-xl font-semibold border border-white/60 text-white hover:bg-white/15 backdrop-blur-md transition text-xs flex items-center gap-1" style="color: #FFFFFF !important;">
                                    <span>{{ __('Explore All Products') }}</span>
                                </a>
                            </div>
                        </div>
                    @elseif($banner->resolved_button_link)
                        <a href="{{ $banner->resolved_button_link }}" class="absolute inset-0 z-[5]" aria-label="{{ $banner->display_title }}"></a>
                    @endif

                    <!-- Slide Counter & Video Sound Toggle in Corner -->
                    <div class="absolute top-2 sm:top-3 right-2 sm:right-4 flex items-center gap-2 z-20">
                        @if($banner->is_video)
                            <button type="button" 
                                    @click.stop="toggleMute()" 
                                    class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/65 hover:bg-white/20 border border-white/30 backdrop-blur-md text-[10px] sm:text-[11px] font-mono text-white transition shadow-sm"
                                    :title="isMuted ? 'Turn Audio On' : 'Mute Audio'">
                                <span x-show="isMuted" class="flex items-center gap-1 text-white">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                    <span class="hidden sm:inline">Muted</span>
                                </span>
                                <span x-show="!isMuted" class="flex items-center gap-1 text-[#A4C639] font-bold">
                                    <svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                    <span class="hidden sm:inline">Sound On</span>
                                </span>
                            </button>
                        @endif

                        <div class="hidden md:flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-black/55 border border-white/25 backdrop-blur-md text-[10px] font-mono text-white">
                            <span class="font-bold text-white">0{{ $index + 1 }}</span>
                            <span class="text-white/60">/</span>
                            <span class="text-white/80">0{{ $banners->count() }}</span>
                        </div>
                    </div>

                </div>
            @empty
                <div class="text-center px-4 max-w-2xl mx-auto py-16">
                    <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight" style="color: #FFFFFF !important;">
                        Pure Traditional Purity, <br>
                        <span class="text-[#E5D5A5]">Crafted With Nature.</span>
                    </h1>
                    <p class="mt-3 text-sm text-white/95" style="color: #F8F7F1 !important;">Discover authentic wood-pressed oils, single-origin Nilgiri teas, raw wild honey, and whole grains under the prestigious <strong class="text-white">GGL™</strong> mark.</p>
                    <div class="mt-6">
                        <a href="{{ route('site.products.index') }}" class="btn-gold px-6 py-3 rounded-xl font-bold text-sm shadow-md !text-white" style="color: #FFFFFF !important;">Explore Collection &rarr;</a>
                    </div>
                </div>
            @endforelse

            <!-- Prev / Next Slider Navigation Chevrons -->
            @if($banners->count() > 1)
                <button @click="prev()" aria-label="Previous Slide" class="absolute left-1.5 sm:left-3 top-1/2 -translate-y-1/2 p-1.5 sm:p-2 rounded-full bg-black/50 hover:bg-black/80 border border-white/30 text-white hover:text-white transition backdrop-blur-md flex items-center justify-center z-20 group cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click="next()" aria-label="Next Slide" class="absolute right-1.5 sm:right-3 top-1/2 -translate-y-1/2 p-1.5 sm:p-2 rounded-full bg-black/50 hover:bg-black/80 border border-white/30 text-white hover:text-white transition backdrop-blur-md flex items-center justify-center z-20 group cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <!-- Interactive Dot / Pill Indicators with Smooth Progress Fill -->
                <div class="absolute bottom-1.5 sm:bottom-2 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-20 bg-black/55 px-2.5 py-1 rounded-full border border-gold-500/25 backdrop-blur-md">
                    @foreach($banners as $index => $banner)
                        <button @click="goTo({{ $index }})" 
                                class="relative h-1.5 rounded-full transition-all duration-300 overflow-hidden cursor-pointer"
                                :class="activeSlide === {{ $index }} ? 'w-8 bg-gold-500/30' : 'w-1.5 bg-white/30 hover:bg-gold-400/60'"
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
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">✦</span> {{ __('100% Traditional Vaagai Wood-Pressed Oils') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌿</span> {{ __('Single-Origin High-Elevation Nilgiri Teas') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍯</span> {{ __('Raw Forest Wild Honey & Ancestral Bilona Ghee') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌾</span> {{ __('Traditional Red Rice Aval & Nutrient Millet Flakes') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍫</span> {{ __('Artisanal Handcrafted Chocolates & Roasted Dry Fruits') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">📍</span> {{ __('Sree Karkuvel Agencies, Pudukkottai') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> {{ __('Strict Price Transparency & Purity') }}</span>
                    <span class="text-gold-500/40">•</span>
                </div>
                <!-- Duplicate for seamless infinite loop -->
                <div class="inline-flex items-center gap-6 text-dark-muted px-4 font-mono uppercase text-[11px] tracking-wider" aria-hidden="true">
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">✦</span> {{ __('100% Traditional Vaagai Wood-Pressed Oils') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌿</span> {{ __('Single-Origin High-Elevation Nilgiri Teas') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍯</span> {{ __('Raw Forest Wild Honey & Ancestral Bilona Ghee') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">🌾</span> {{ __('Traditional Red Rice Aval & Nutrient Millet Flakes') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🍫</span> {{ __('Artisanal Handcrafted Chocolates & Roasted Dry Fruits') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-white font-semibold"><span class="text-leaf-400">📍</span> {{ __('Sree Karkuvel Agencies, Pudukkottai') }}</span>
                    <span class="text-gold-500/40">•</span>
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> {{ __('Strict Price Transparency & Purity') }}</span>
                    <span class="text-gold-500/40">•</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Sections Wrapper with consistent inter-section spacing -->
    <div class="space-y-10 md:space-y-14 mt-8 md:mt-10">

    <!-- 2. Trust Badges Strip -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d">
        <div class="bg-white rounded-2xl border border-[#E5D5A5] p-4 sm:p-6 shadow-sm grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-xs">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('100% Cold/Wood Pressed') }}</h4>
                    <p class="text-[#5C6658] text-[10.5px] mt-0.5 break-words leading-relaxed font-medium">{{ __('Room-temp crushing • Zero chemicals') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('Direct Farm Sourced') }}</h4>
                    <p class="text-[#5C6658] text-[10.5px] mt-0.5 break-words leading-relaxed font-medium">{{ __('Nilgiri hills & Tamil Nadu groves') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('Price Transparency') }}</h4>
                    <p class="text-[#5C6658] text-[10.5px] mt-0.5 break-words leading-relaxed font-medium">{{ __('Zero distributor markups • All inclusive') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('Careful Packaging') }}</h4>
                    <p class="text-[#5C6658] text-[10.5px] mt-0.5 break-words leading-relaxed font-medium">{{ __('Food-grade airtight & leak-proof') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Category Showcase Grid (Fresh Botanical Design) -->
    <section class="!mt-6 sm:!mt-8 py-9 sm:py-12 bg-gradient-to-b from-[#EFF8E7] via-[#F9FCF5] to-[#EDF7E3] border-t border-[#DCEAD5] relative overflow-hidden">
        <!-- Soft Ambient Glow & Corner Botanical Leaves -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -top-16 left-1/4 w-80 h-80 bg-[#9AE04B]/15 rounded-full blur-[110px]"></div>
            <div class="absolute -bottom-16 right-1/4 w-80 h-80 bg-[#174D35]/8 rounded-full blur-[110px]"></div>
        </div>
        <div class="pointer-events-none hidden md:block absolute top-0 left-0 w-44 h-28 opacity-40 text-[#5BA329]">
            <svg viewBox="0 0 200 120" fill="currentColor" class="w-full h-full">
                <path d="M12,0 C40,26 64,48 96,56 C66,54 38,38 10,14 Z"/>
                <path d="M84,2 C98,28 94,52 78,74 C74,48 76,24 84,2 Z"/>
                <path d="M122,0 C116,22 104,40 84,50 C96,30 108,12 122,0 Z"/>
                <path d="M32,40 C58,46 82,60 98,84 C70,74 48,60 32,40 Z"/>
            </svg>
        </div>
        <div class="pointer-events-none hidden md:block absolute top-0 right-0 w-48 h-32 opacity-40 text-[#5BA329]">
            <svg viewBox="0 0 220 130" fill="currentColor" class="w-full h-full">
                <path d="M208,0 C178,28 148,52 112,64 C144,58 176,40 208,12 Z"/>
                <path d="M138,4 C122,28 124,54 140,76 C144,50 146,26 138,4 Z"/>
                <path d="M170,46 C142,52 118,68 102,94 C128,82 152,68 170,46 Z"/>
                <path d="M98,0 C104,24 116,44 136,54 C124,34 112,16 98,0 Z"/>
            </svg>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Centered Header with Top-Right Pill Button -->
            <div class="relative mb-7 sm:mb-9 scroll-3d-left">
                <div class="text-center max-w-2xl mx-auto">
                    <div class="inline-flex items-center justify-center gap-2.5 text-[10px] sm:text-xs font-heading uppercase tracking-widest text-[#174D35] font-bold mb-1.5">
                        <span class="hidden sm:inline-block w-12 h-px bg-[#9CC486]"></span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-[#5BA329] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17 8C8 10 5.9 16.17 3.82 21.34l1.89.66.95-2.3c.48.17.98.3 1.34.3C19 20 22 3 22 3c-1 2-8 2.25-13 3.25S2 11.5 2 13.5s1.75 3.75 1.75 3.75C7 8 17 8 17 8Z"/>
                            </svg>
                            <span>{{ __('Premium Natural Products') }}</span>
                        </span>
                        <span class="hidden sm:inline-block w-12 h-px bg-[#9CC486]"></span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight" style="font-family: 'Playfair Display', 'Noto Serif Tamil', serif;">
                        @if(app()->getLocale() !== 'ta')
                            <span class="text-[#174D35]">{{ __('Explore by') }}</span>
                            <span class="text-[#8B5E1A]">{{ __('Category') }}</span>
                        @else
                            <span class="text-[#174D35]">{{ __('Explore by Category') }}</span>
                        @endif
                    </h2>
                    <p class="text-xs sm:text-sm text-[#4A5648] mt-1 font-medium">
                        {{ __('Discover the goodness of nature in every category') }}
                    </p>
                </div>
            </div>

            <!-- 5-Column Auto-Scroll Category Carousel with Left/Right Arrows -->
            <style>
                .cat-carousel::-webkit-scrollbar { display: none; }
                .cat-carousel { -ms-overflow-style: none; scrollbar-width: none; }
                .cat-carousel-item { flex: 0 0 calc((100% - 0.75rem) / 2); }
                @media (min-width: 640px) {
                    .cat-carousel-item { flex: 0 0 calc((100% - 2rem) / 3); }
                }
                @media (min-width: 1024px) {
                    .cat-carousel-item { flex: 0 0 calc((100% - 4rem) / 5); }
                }
            </style>
            <div x-data="{
                    timer: null,
                    paused: false,
                    stepSize() {
                        const track = this.$refs.track;
                        const first = track ? track.querySelector('.cat-carousel-item') : null;
                        if (!first) return 260;
                        const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '16') || 16;
                        return first.getBoundingClientRect().width + gap;
                    },
                    next(manual = false) {
                        const track = this.$refs.track;
                        if (!track) return;
                        if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 8) {
                            track.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            track.scrollBy({ left: this.stepSize(), behavior: 'smooth' });
                        }
                        if (manual) this.restart();
                    },
                    prev() {
                        const track = this.$refs.track;
                        if (!track) return;
                        if (track.scrollLeft <= 8) {
                            track.scrollTo({ left: track.scrollWidth - track.clientWidth, behavior: 'smooth' });
                        } else {
                            track.scrollBy({ left: -this.stepSize(), behavior: 'smooth' });
                        }
                        this.restart();
                    },
                    start() {
                        this.stop();
                        this.timer = setInterval(() => {
                            if (!this.paused) this.next(false);
                        }, 3200);
                    },
                    stop() {
                        if (this.timer) { clearInterval(this.timer); this.timer = null; }
                    },
                    restart() {
                        this.start();
                    }
                 }"
                 x-init="start()"
                 @mouseenter="paused = true"
                 @mouseleave="paused = false"
                 @touchstart.passive="paused = true"
                 @touchend.passive="paused = false"
                 class="relative group/cat">

                <!-- Left Scroll Arrow -->
                <button type="button"
                        @click="prev()"
                        aria-label="{{ __('Previous categories') }}"
                        title="{{ __('Previous') }}"
                        class="absolute -left-2 sm:-left-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#DCEAD5] shadow-md hover:shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Scrollable Track (5 visible on desktop) -->
                <div x-ref="track" class="cat-carousel flex gap-3 sm:gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory py-1 perspective-1000">
                    @foreach($categories as $category)
                        @php
                            $catImg = $category->image ? asset($category->image) : null;
                            $isSvgCat = $catImg && str_ends_with(strtolower($catImg), '.svg');
                        @endphp
                        <a href="{{ route('site.category.show', $category->slug) }}" 
                           style="--cat-index: {{ $loop->index }};"
                           class="cat-carousel-item snap-start category-card card-3d-tilt rounded-2xl border border-[#DCEAD5] bg-white text-center hover:border-[#7CC238] hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group flex flex-col items-center justify-between overflow-hidden relative min-w-0">
                            
                            <!-- Top Image Frame -->
                            <div class="w-full px-3 pt-3 pb-1 relative z-10">
                                <div class="w-full h-28 sm:h-32 rounded-xl bg-[#EAE0D0] border border-[#EEF3ED] overflow-hidden flex items-center justify-center">
                                    @if($catImg)
                                        <img src="{{ $catImg }}" 
                                             alt="{{ $category->display_name }} - Golden Green Leaf" 
                                             @if(!$isSvgCat) data-match-bg onload="window.gglMatchImgBg && window.gglMatchImgBg(this)" @endif
                                             class="w-full h-full {{ $isSvgCat ? 'object-contain p-3' : 'object-contain' }} transition-transform duration-500 group-hover:scale-105"
                                             loading="lazy">
                                    @else
                                        <svg class="w-9 h-9 text-[#174D35] group-hover:text-[#376B48] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                        </svg>
                                    @endif
                                </div>
                            </div>

                            <!-- Category Title & Product Count Pill -->
                            <div class="px-2.5 pt-1 pb-0.5 flex flex-col items-center relative z-10 w-full">
                                <h3 class="category-title font-heading font-extrabold text-[11px] sm:text-xs uppercase tracking-wide text-[#174D35] group-hover:text-[#0F3826] transition break-words line-clamp-2 w-full min-h-[2rem] flex items-center justify-center leading-snug">
                                    {{ $category->display_name }}
                                </h3>
                                <span class="mt-1.5 inline-flex items-center justify-center px-3.5 py-1 rounded-full bg-[#174D35] group-hover:bg-[#236B49] text-white text-[10px] sm:text-[11px] font-semibold shadow-xs transition-colors">
                                    {{ $category->total_products_count }} {{ __('products') }}
                                </span>
                            </div>

                            <!-- Bottom Decorative Fresh Green Wave -->
                            <div class="w-full h-3.5 sm:h-4 mt-1.5 relative z-0 overflow-hidden pointer-events-none">
                                <svg viewBox="0 0 300 28" preserveAspectRatio="none" class="w-full h-full block">
                                    <path d="M0,18 Q75,2 150,15 T300,12 L300,28 L0,28 Z" fill="#C4EE6B" opacity="0.75"/>
                                    <path d="M0,22 Q90,10 180,20 T300,16 L300,28 L0,28 Z" fill="#82CA2E" opacity="0.85"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Right Scroll Arrow -->
                <button type="button"
                        @click="next(true)"
                        aria-label="{{ __('Next categories') }}"
                        title="{{ __('Next') }}"
                        class="absolute -right-2 sm:-right-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#DCEAD5] shadow-md hover:shadow-lg flex items-center justify-center transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    {{-- 4. Our Collections (Compact 3-Column Layout: Best Sellers, New Arrivals, Trending Products) --}}
    @include('site.home.partials.our-collections', [
        'bestSellers' => $bestSellers,
        'newArrivals' => $newArrivals,
        'trendingProducts' => $trendingProducts ?? $featuredProducts
    ])

    @php
        $offersSection = $promoSections->firstWhere('type', 'offers') ?? $promoSections->firstWhere('slug', 'offers');
        $offersTitleRaw = $offersSection?->display_title ?? __('Seasonal Special Offers');
        $offersTitleWords = preg_split('/\s+/', trim($offersTitleRaw));
        $offersHasSplit = app()->getLocale() !== 'ta' && count($offersTitleWords) > 1;
        $offersTitleLead = $offersHasSplit ? implode(' ', array_slice($offersTitleWords, 0, -1)) : $offersTitleRaw;
        $offersTitleAccent = $offersHasSplit ? end($offersTitleWords) : '';
    @endphp

    <!-- 4c. Seasonal Special Offers (Design 1 - Modern Card Showcase) -->
    @if(isset($offerProducts) && $offerProducts->count() > 0 && (!$offersSection || $offersSection->is_active))
    <section class="!mt-0 py-10 sm:py-14 bg-gradient-to-b from-[#FAF7EE] via-[#FDFCF8] to-[#FAF7EE] border-b border-[#E5D5A5]/70 relative overflow-hidden">
        <!-- Subtle Decorative Botanical Leaves -->
        <div class="pointer-events-none hidden md:block absolute top-0 left-0 w-44 h-28 opacity-25 text-[#4E7A38]">
            <svg viewBox="0 0 200 120" fill="currentColor" class="w-full h-full">
                <path d="M18,0 C42,26 62,48 92,58 C64,54 38,38 14,12 Z"/>
                <path d="M84,4 C98,28 96,52 80,74 C76,48 76,26 84,4 Z"/>
                <path d="M120,0 C118,22 106,42 86,52 C98,32 108,14 120,0 Z"/>
                <path d="M36,38 C60,44 82,58 98,82 C72,72 52,58 36,38 Z"/>
            </svg>
        </div>
        <div class="pointer-events-none hidden md:block absolute top-0 right-0 w-48 h-32 opacity-25 text-[#4E7A38]">
            <svg viewBox="0 0 220 130" fill="currentColor" class="w-full h-full">
                <path d="M204,0 C176,28 146,52 110,64 C142,58 174,40 206,12 Z"/>
                <path d="M138,6 C122,30 124,56 140,78 C144,52 146,28 138,6 Z"/>
                <path d="M168,46 C142,52 118,68 102,94 C128,82 152,68 168,46 Z"/>
                <path d="M96,0 C102,24 114,44 134,54 C122,34 110,16 96,0 Z"/>
            </svg>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Centered Section Header -->
            <div class="relative mb-8 sm:mb-10 scroll-3d-left">
                <div class="text-center max-w-2xl mx-auto">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EEF3ED] border border-[#174D35]/20 text-[#174D35] text-[10px] font-mono uppercase tracking-widest font-bold mb-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#174D35] animate-ping shrink-0"></span>
                        <span>{{ __('Special Harvest Deals') }}</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#1A2A1E] leading-tight flex items-center justify-center gap-2.5 sm:gap-3 flex-wrap" style="font-family: 'Playfair Display', 'Noto Serif Tamil', serif;">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#E5B84B] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/>
                        </svg>
                        <span>
                            {{ $offersTitleLead }}
                            @if($offersTitleAccent)
                                <span class="italic text-[#164A2C] font-bold">{{ $offersTitleAccent }}</span>
                            @endif
                        </span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#E5B84B] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2L14.5 9.5L22 12L14.5 14.5L12 22L9.5 14.5L2 12L9.5 9.5L12 2Z"/>
                        </svg>
                    </h2>

                    <p class="text-xs sm:text-sm text-[#5C6658] mt-2 font-medium">
                        {{ $offersSection?->display_subtitle ?? __('Curated farm-fresh specials and seasonal bundle combinations.') }}
                    </p>
                </div>

                <div class="mt-3.5 text-center lg:mt-0 lg:text-right lg:absolute lg:right-0 lg:bottom-1">
                    <a href="{{ route('site.offers') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white border border-[#164A2C]/25 text-xs font-semibold text-[#164A2C] hover:bg-[#164A2C] hover:text-white transition shadow-xs">
                        <span>{{ __('View All Deals') }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 perspective-1000">
                @forelse($offerProducts as $product)
                    @php
                        $matchedOffer = isset($activeOffers) ? ($activeOffers->firstWhere('product_id', $product->id) ?? $product->activeOffer) : $product->activeOffer;
                    @endphp
                    @include('site.products.offer-card', ['product' => $product, 'offer' => $matchedOffer])
                @empty
                    <div class="col-span-4 text-center py-12 text-dark-muted text-xs">
                        {{ __('No seasonal offer products flagged yet. Visit catalog to browse all ranges.') }}
                    </div>
                @endforelse
            </div>

            @if(isset($activeOffers) && $activeOffers->count() > 8)
                <div class="mt-9 text-center">
                    <a href="{{ route('site.offers') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#164A2C] hover:bg-[#103820] text-[#FAF8F5] text-xs font-semibold uppercase tracking-wider transition shadow-sm hover:shadow-md cursor-pointer">
                        <span>{{ __('View All Deals (:count Offers)', ['count' => $activeOffers->count()]) }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 4d. Promotional Coupons Banner Strip -->
    @if(isset($coupons) && $coupons->count() > 0)
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d !mt-8 sm:!mt-10 md:!mt-12 lg:!mt-14 !mb-6 sm:!mb-8 md:!mb-10" x-data="{
        copiedCode: null,
        autoTimer: null,
        paused: false,
        init() {
            this.startAuto();
        },
        startAuto() {
            this.stopAuto();
            this.autoTimer = setInterval(() => {
                if (!this.paused) {
                    this.scrollNext();
                }
            }, 3500);
        },
        stopAuto() {
            if (this.autoTimer) {
                clearInterval(this.autoTimer);
                this.autoTimer = null;
            }
        },
        getStepWidth() {
            const track = this.$refs.couponTrack;
            if (!track || !track.firstElementChild) return 360;
            const card = track.firstElementChild;
            const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || '24') || 24;
            return card.getBoundingClientRect().width + gap;
        },
        scrollNext() {
            const track = this.$refs.couponTrack;
            if (!track) return;
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 4) return;
            if (track.scrollLeft >= maxScroll - 8) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: this.getStepWidth(), behavior: 'smooth' });
            }
        },
        scrollPrev() {
            const track = this.$refs.couponTrack;
            if (!track) return;
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 4) return;
            if (track.scrollLeft <= 8) {
                track.scrollTo({ left: maxScroll, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: -this.getStepWidth(), behavior: 'smooth' });
            }
        },
        copyCoupon(code) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(() => {
                    this.copiedCode = code;
                    setTimeout(() => { if (this.copiedCode === code) this.copiedCode = null; }, 3000);
                });
            } else {
                const el = document.createElement('textarea');
                el.value = code;
                document.body.appendChild(el);
                el.select();
                document.execCommand('copy');
                document.body.removeChild(el);
                this.copiedCode = code;
                setTimeout(() => { if (this.copiedCode === code) this.copiedCode = null; }, 3000);
            }
        }
    }"
    @mouseenter="paused = true"
    @mouseleave="paused = false"
    @touchstart.passive="paused = true"
    @touchend.passive="paused = false">
        <div class="coupon-section rounded-3xl border-2 border-dashed border-[#E5D5A5] p-5 sm:p-8 md:p-10 relative overflow-hidden bg-[#EEF3ED] shadow-sm">
            <!-- Ambient Soft Glow -->
            <div class="pointer-events-none absolute -top-16 -right-16 w-64 h-64 bg-[#C5A04A]/10 rounded-full blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 w-64 h-64 bg-[#174D35]/10 rounded-full blur-3xl"></div>

            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 sm:mb-8 border-b border-[#E5D5A5] pb-4 sm:pb-6 relative z-10">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-[#E5D5A5] bg-white mb-2 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-[#174D35]"></span>
                        <span class="text-[10px] font-mono tracking-widest text-[#174D35] uppercase font-bold">{{ __('Extra Cart Savings') }}</span>
                    </div>
                    <h2 class="text-xl sm:text-3xl lg:text-4xl font-heading font-bold text-[#174D35]">
                        {{ __('Promotional Coupons & Promo Codes') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-[#5C6658] mt-1 max-w-xl">
                        {{ __('Apply these verified discount codes on your cart or checkout page for extra savings.') }}
                    </p>
                </div>

                <div class="flex items-center flex-wrap gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-[#E5D5A5] text-xs font-mono text-[#174D35] font-semibold">
                        <svg class="w-3.5 h-3.5 text-[#174D35]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>{{ $coupons->count() }} {{ __('Active Coupons') }}</span>
                    </span>
                    <a href="{{ route('site.cart.index') }}" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-sm text-white">
                        <span>{{ __('Apply in Cart') }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Single-Row Auto-Scrolling Coupons Carousel -->
            <div class="relative z-10 group">
                <button type="button" @click="scrollPrev()" aria-label="{{ __('Previous Coupon') }}"
                        class="hidden sm:flex absolute left-0 top-1/2 -translate-y-1/2 -translate-x-3 z-20 w-10 h-10 rounded-full bg-white/95 border border-[#E5D5A5] text-[#174D35] hover:bg-[#174D35] hover:text-white hover:border-[#174D35] items-center justify-center shadow-md transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" @click="scrollNext()" aria-label="{{ __('Next Coupon') }}"
                        class="hidden sm:flex absolute right-0 top-1/2 -translate-y-1/2 translate-x-3 z-20 w-10 h-10 rounded-full bg-white/95 border border-[#E5D5A5] text-[#174D35] hover:bg-[#174D35] hover:text-white hover:border-[#174D35] items-center justify-center shadow-md transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div x-ref="couponTrack" class="flex flex-nowrap gap-4 sm:gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden relative z-10 pb-1">
                @foreach($coupons as $coupon)
                    <div class="w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc((100%-3rem)/3)] shrink-0 snap-start relative rounded-2xl border border-[#E5D5A5] bg-white p-4 sm:p-5 flex flex-col justify-between transition-all duration-300 hover:border-[#C5A04A] hover:shadow-md group overflow-hidden">
                        
                        <!-- Top Accent Badge -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-mono font-bold tracking-wider uppercase
                                {{ $coupon->type === 'percentage' ? 'bg-[#D5A52B] text-white' : 'bg-[#174D35] text-white' }}">
                                @if($coupon->type === 'percentage')
                                    <span>{{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}% {{ __('OFF') }}</span>
                                @else
                                    <span>₹{{ number_format($coupon->value, 0) }} {{ __('FLAT OFF') }}</span>
                                @endif
                            </span>

                            @if($coupon->expires_at)
                                <span class="text-[10px] text-[#5C6658] font-mono">
                                    {{ __('Valid Till:') }} {{ $coupon->expires_at->format('M Y') }}
                                </span>
                            @endif
                        </div>

                        <!-- Coupon Description / Title -->
                        <div class="mb-4 flex-1">
                            <h3 class="font-heading font-bold text-sm text-[#292D27] group-hover:text-[#174D35] transition line-clamp-2">
                                {{ $coupon->display_description ?: ($coupon->type === 'percentage' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') . '% off on min order ₹' . number_format($coupon->min_order_value, 0) : 'Flat ₹' . number_format($coupon->value, 0) . ' off on orders above ₹' . number_format($coupon->min_order_value, 0)) }}
                            </h3>
                            
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-[11px] font-mono text-[#5C6658]">
                                <span>{{ __('Min Order:') }} <strong class="text-[#292D27]">₹{{ number_format($coupon->min_order_value, 0) }}</strong></span>
                                @if($coupon->max_discount)
                                    <span>•</span>
                                    <span>{{ __('Max Savings:') }} <strong class="text-[#174D35]">₹{{ number_format($coupon->max_discount, 0) }}</strong></span>
                                @endif
                            </div>
                        </div>

                        <!-- Coupon Code Strip with 1-Click Copy -->
                        <div class="pt-3 border-t border-[#E5D5A5] flex items-center justify-between gap-2">
                            <div class="px-3 py-1.5 rounded-lg bg-[#EEF3ED] border border-dashed border-[#174D35] font-mono font-bold text-xs sm:text-sm text-[#174D35] tracking-wider">
                                {{ $coupon->code }}
                            </div>

                            <button type="button" 
                                    @click="copyCoupon('{{ $coupon->code }}')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold tracking-wide transition flex items-center gap-1.5 cursor-pointer shadow-sm bg-[#174D35] hover:bg-[#376B48] text-white">
                                <svg x-show="copiedCode !== '{{ $coupon->code }}'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <svg x-show="copiedCode === '{{ $coupon->code }}'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="copiedCode === '{{ $coupon->code }}' ? '{{ __('Copied!') }}' : '{{ __('Copy Code') }}'"></span>
                            </button>
                        </div>

                    </div>
                @endforeach
                </div>
            </div>

            <!-- Footer Note inside Offers Card -->
            <div class="mt-6 pt-4 border-t border-[#E5D5A5] flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#5C6658]">
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-[#174D35]">✦</span>
                    {{ __('Coupons can be applied directly on the cart or checkout page.') }}
                </span>
                <a href="{{ route('site.cart.index') }}" class="text-[#174D35] hover:underline font-bold">
                    {{ __('Go to Cart to Apply') }} &rarr;
                </a>
            </div>

        </div>
    </section>
    @endif

    <!-- 4d. Dynamic Custom Showcase Sections -->
    @php
        $customPromoSections = $promoSections->filter(function($s) {
            return $s->is_active && !in_array($s->type, ['best_sellers', 'new_arrivals', 'offers'])
                && !in_array($s->slug, ['best-sellers', 'new-arrivals', 'offers']);
        });
    @endphp

    @foreach($customPromoSections as $customSection)
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 mb-6 sm:mb-8 border-b border-[#E5D5A5] pb-4 scroll-3d-left">
            <div class="w-full sm:flex-1 sm:min-w-0">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EEF3ED] border border-[#174D35]/30 text-[#174D35] text-[10px] font-mono uppercase tracking-widest font-bold mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#174D35] animate-pulse"></span>
                    <span>{{ __('Showcase Collection') }}</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-bold text-[#174D35] leading-snug">
                    {{ $customSection->display_title }}
                </h2>
                @if($customSection->display_subtitle)
                    <p class="text-xs sm:text-sm text-[#5C6658] mt-1 font-medium">{{ $customSection->display_subtitle }}</p>
                @endif
            </div>
            <a href="{{ route('site.products.index') }}" class="text-xs text-[#174D35] hover:text-[#376B48] hover:underline shrink-0 font-semibold inline-flex items-center gap-1 self-start sm:self-auto pt-1 sm:pt-0">
                <span>{{ __('View Catalog') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 perspective-1000">
            @forelse($featuredProducts->take(4) as $product)
                @include('site.products.card', ['product' => $product])
            @empty
                <div class="col-span-4 text-center py-12 text-[#5C6658] text-xs">
                    {{ __('No products available.') }}
                </div>
            @endforelse
        </div>
    </section>
    @endforeach

    <!-- 4e. Dynamic Video & GIF Advertisements Section -->
    @if(isset($featuredVideoAds) && $featuredVideoAds->isNotEmpty())
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d !mt-6 sm:!mt-8 md:!mt-10 !mb-6 sm:!mb-8 md:!mb-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 mb-6 sm:mb-8 border-b border-[#E5D5A5] pb-4 scroll-3d-left">
            <div class="w-full sm:flex-1 sm:min-w-0">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EEF3ED] border border-[#174D35]/30 text-[#174D35] text-[10px] font-mono uppercase tracking-widest font-bold mb-1">
                    <span class="w-2 h-2 rounded-full bg-[#376B48] animate-pulse"></span>
                    <span>{{ __('Special Promotions & Video Ads') }}</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-bold text-[#174D35] leading-snug">
                    {{ __('Featured Video & GIF Advertisements') }}
                </h2>
                <p class="text-xs sm:text-sm text-[#5C6658] mt-1 font-medium">
                    {{ __('Explore authentic traditional products and exclusive highlights directly from our farms.') }}
                </p>
            </div>
            <a href="{{ route('site.products.index') }}" class="text-xs text-[#174D35] hover:text-[#376B48] hover:underline shrink-0 font-semibold inline-flex items-center gap-1 self-start sm:self-auto pt-1 sm:pt-0">
                <span>{{ __('Browse Products') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 {{ $featuredVideoAds->count() > 1 ? 'md:grid-cols-2' : '' }} gap-6 sm:gap-8">
            @foreach($featuredVideoAds as $ad)
                <div class="glass-card rounded-3xl border border-gold-500/30 overflow-hidden shadow-gold flex flex-col group hover:border-gold-500/60 transition-all duration-300"
                     x-data="{
                         isMuted: true,
                         isPlaying: false,
                         progress: 0,
                         observer: null,
                         init() {
                             this.$nextTick(() => {
                                 const vid = this.$refs.videoPlayer;
                                 if (!vid) return;

                                 // Explicitly set muted & playsinline properties for modern browser autoplay policies
                                 vid.defaultMuted = true;
                                 vid.muted = true;
                                 vid.playsInline = true;

                                 const onPlay = () => { this.isPlaying = true; };
                                 const onPause = () => { this.isPlaying = false; };
                                 const onPlaying = () => { this.isPlaying = true; };
                                 const onTimeUpdate = () => {
                                     if (vid.duration) {
                                         this.progress = (vid.currentTime / vid.duration) * 100;
                                     }
                                     if (!vid.paused && !this.isPlaying) {
                                         this.isPlaying = true;
                                     }
                                 };

                                 vid.addEventListener('play', onPlay);
                                 vid.addEventListener('pause', onPause);
                                 vid.addEventListener('playing', onPlaying);
                                 vid.addEventListener('timeupdate', onTimeUpdate);

                                 const playVideo = () => {
                                     if (!vid) return;
                                     vid.defaultMuted = true;
                                     vid.muted = this.isMuted;
                                     const p = vid.play();
                                     if (p !== undefined) {
                                         p.then(() => {
                                             this.isPlaying = true;
                                         }).catch(() => {
                                             // Fallback to strict muted autoplay if audio play was blocked
                                             vid.muted = true;
                                             this.isMuted = true;
                                             vid.play().then(() => {
                                                 this.isPlaying = true;
                                             }).catch(() => {
                                                 this.isPlaying = false;
                                             });
                                         });
                                     }
                                 };

                                 // Try playing immediately
                                 playVideo();
                                 if (vid.readyState >= 2) {
                                     playVideo();
                                 } else {
                                     vid.addEventListener('loadeddata', playVideo, { once: true });
                                     vid.addEventListener('canplay', playVideo, { once: true });
                                 }

                                 // Autoplay smoothly when scrolled into viewport
                                 if ('IntersectionObserver' in window) {
                                     this.observer = new IntersectionObserver((entries) => {
                                         entries.forEach(entry => {
                                             if (entry.isIntersecting) {
                                                 playVideo();
                                             }
                                         });
                                     }, { threshold: 0.15 });
                                     this.observer.observe(vid);
                                 }

                                 // User gesture unlock if browser blocked early autoplay
                                 const unlock = () => {
                                     if (vid && vid.paused) playVideo();
                                 };
                                 ['click', 'scroll', 'touchstart'].forEach(evt => {
                                     window.addEventListener(evt, unlock, { once: true, passive: true });
                                 });
                             });
                         },
                         togglePlay(e) {
                             if (e) e.stopPropagation();
                             const vid = this.$refs.videoPlayer;
                             if (!vid) return;
                             if (vid.paused) {
                                 vid.defaultMuted = true;
                                 vid.muted = this.isMuted;
                                 vid.play().then(() => {
                                     this.isPlaying = true;
                                 }).catch(() => {
                                     vid.muted = true;
                                     this.isMuted = true;
                                     vid.play().then(() => {
                                         this.isPlaying = true;
                                     }).catch(() => {});
                                 });
                             } else {
                                 vid.pause();
                                 this.isPlaying = false;
                             }
                         },
                         toggleMute(e) {
                             if (e) e.stopPropagation();
                             this.isMuted = !this.isMuted;
                             const vid = this.$refs.videoPlayer;
                             if (vid) {
                                 vid.muted = this.isMuted;
                                 if (vid.paused) {
                                     vid.play().catch(() => {});
                                 }
                             }
                         }
                     }">
                    
                    <!-- Media Container -->
                    <div class="relative w-full aspect-video sm:aspect-[16/9] bg-black overflow-hidden flex items-center justify-center cursor-pointer"
                         @click="togglePlay($event)">
                        @if($ad->is_gif && $ad->media_url)
                            <!-- Animated GIF -->
                            <img src="{{ $ad->media_url }}" 
                                 alt="{{ $ad->display_title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-purple-900/80 text-purple-200 border border-purple-500/40 backdrop-blur-md">
                                GIF AD
                            </span>
                        @elseif($ad->is_external_embed)
                            <!-- External Video Embed (YouTube/Vimeo) -->
                            <iframe src="{{ $ad->embed_url }}" 
                                     title="{{ $ad->display_title }}" 
                                     loading="lazy" 
                                     allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                     allowfullscreen 
                                     class="w-full h-full border-0"></iframe>
                        @elseif($ad->media_url)
                            <!-- Video Player -->
                            <video x-ref="videoPlayer"
                                   id="ggl-vid-{{ $ad->id }}"
                                   class="w-full h-full object-cover"
                                   src="{{ $ad->media_url }}"
                                   autoplay
                                   loop
                                   muted
                                   playsinline
                                   webkit-playsinline
                                   preload="metadata"
                                   @if($ad->poster_url) poster="{{ $ad->poster_url }}" @endif>
                                <source src="{{ $ad->media_url }}" type="video/mp4">
                                <source src="{{ $ad->media_url }}">
                            </video>

                            <!-- Subtle Video Playback Progress Bar -->
                            <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/20 z-10 pointer-events-none">
                                <div class="h-full bg-gradient-to-r from-[#A4C639] via-[#E5D5A5] to-[#174D35] transition-all duration-100"
                                     :style="'width: ' + progress + '%'"></div>
                            </div>

                            <!-- Play/Pause Overlay Button when Paused -->
                            <div x-show="!isPlaying"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-90"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-90"
                                 class="absolute inset-0 m-auto flex flex-col items-center justify-center bg-black/40 backdrop-blur-[2px] transition-all z-10 pointer-events-none">
                                <button type="button"
                                        @click.stop="togglePlay($event)"
                                        class="pointer-events-auto flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#174D35]/95 hover:bg-[#174D35] text-[#E5D5A5] border-2 border-[#E5D5A5] shadow-2xl hover:scale-110 active:scale-95 transition-all duration-300 cursor-pointer group/play"
                                        title="{{ __('Play Video') }}">
                                    <svg class="w-8 h-8 sm:w-10 sm:h-10 ml-1 text-[#E5D5A5] group-hover/play:text-white drop-shadow transition-colors" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </button>
                                <span class="mt-2.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-black/75 text-[#E5D5A5] border border-[#E5D5A5]/30 shadow-md">
                                    {{ __('Click to Watch Video') }}
                                </span>
                            </div>

                            <!-- Video Overlay Sound Button -->
                            <button type="button" 
                                    @click.stop="toggleMute($event)" 
                                    class="absolute bottom-3 right-3 px-2.5 py-1.5 rounded-full bg-black/75 hover:bg-black/95 text-[#E5D5A5] border border-white/20 backdrop-blur-md transition shadow-md z-20 cursor-pointer flex items-center gap-1.5 text-xs"
                                    :title="isMuted ? 'Turn Sound On' : 'Mute Sound'">
                                <template x-if="isMuted">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                        <span class="text-[10px] uppercase font-mono tracking-wider hidden sm:inline">{{ __('Muted') }}</span>
                                    </span>
                                </template>
                                <template x-if="!isMuted">
                                    <span class="flex items-center gap-1 text-[#A4C639]">
                                        <svg class="w-4 h-4 text-[#A4C639] animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                        <span class="text-[10px] uppercase font-mono tracking-wider text-white hidden sm:inline">{{ __('Audio') }}</span>
                                    </span>
                                </template>
                            </button>

                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-black/80 text-white border border-white/20 backdrop-blur-md">
                                VIDEO AD
                            </span>
                        @endif

                        @if($ad->display_badge_text)
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase tracking-wider bg-[#174D35]/90 text-white border border-[#E5D5A5]/40 backdrop-blur-md shadow-sm">
                                {{ $ad->display_badge_text }}
                            </span>
                        @endif
                    </div>

                    <!-- Details & Call to Action -->
                    <div class="p-5 sm:p-6 flex flex-col flex-1 justify-between gap-4">
                        <div class="space-y-2">
                            <h3 class="text-base sm:text-xl font-heading font-bold text-[#174D35] leading-snug">
                                {{ $ad->display_title }}
                            </h3>
                            @if($ad->display_subtitle)
                                <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed line-clamp-2">
                                    {{ $ad->display_subtitle }}
                                </p>
                            @endif
                        </div>

                        @if($ad->resolved_button_link)
                            <div class="pt-2">
                                <a href="{{ $ad->resolved_button_link }}" 
                                   class="btn-gold inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold shadow-gold hover:scale-[1.02] transition-transform">
                                    <span>{{ $ad->display_button_text ?? __('Shop Now') }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 6. Brand Story Strip with Leaf Motif & Gold Dividers -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 !mt-8 sm:!mt-10 md:!mt-12 lg:!mt-14 !mb-2 sm:!mb-3">
        <div class="rounded-3xl border border-[#E5D5A5] bg-[#F8F7F1] p-5 sm:p-8 md:p-10 relative overflow-hidden shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 scroll-3d-left">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-[#174D35]"></span>
                        <span class="text-xs uppercase tracking-widest font-mono text-[#174D35] font-bold">{{ __('The Sree Karkuvel Heritage') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-heading font-bold text-[#174D35]">
                        {{ __('Born in Pudukkottai,') }} <br class="hidden sm:inline">
                        <span class="text-[#315C36]">{{ __('Dedicated to Pure Human Wellness.') }}</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-[#292D27] leading-relaxed">
                        @if(app()->getLocale() === 'ta')
                            சுபாவின் தொலைநோக்கு தலைமையின் கீழ், உண்மையான தமிழ் விவசாயப் பாரம்பரியத்தை மீட்டெடுக்கும் நோக்கில் <strong>கோல்டன் கிரீன் லீஃப் (GGL™)</strong> நிறுவப்பட்டது. ரசாயனப் பிரித்தெடுத்தல், செயற்கைப் பாதுகாப்புகள் மற்றும் இடைத்தரகர் கூடுதல் கட்டணங்களைத் தவிர்த்து, பண்ணை புதிய அறுவடைகளை உண்மையான சில்லறை விலையில் நேரடியாக இந்திய குடும்பங்களுக்கு வழங்குகிறோம்.
                        @else
                            Under the visionary leadership of <strong>Subha</strong>, Golden Green Leaf (GGL™) was founded to revive authentic Tamil agricultural heritage. We bypass industrial chemical extraction, artificial preservatives, and multi-tier distributor markups to deliver farm-fresh harvest directly to homes across India at true Maximum Retail Price.
                        @endif
                    </p>
                    <div class="pt-2 flex items-center gap-6 text-xs text-[#5C6658]">
                        <div>
                            <span class="text-[#174D35] font-bold block text-sm font-mono">{{ __('GSTIN') }}</span>
                            <span class="font-semibold text-[#292D27]">33FWSPS1961M1ZN</span>
                        </div>
                        <div class="w-px h-8 bg-[#E5D5A5]"></div>
                        <div>
                            <span class="text-[#174D35] font-bold block text-sm font-mono">{{ __('Location') }}</span>
                            <span class="font-semibold text-[#292D27]">{{ __('Pudukkottai, Tamil Nadu') }}</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 flex items-center justify-center scroll-3d-right">
                    <div class="p-6 rounded-2xl border border-[#E5D5A5] bg-white text-center space-y-3 shadow-sm card-3d-tilt">
                        <img src="{{ asset('assets/logo/ggl-logo.png') }}" alt="GGL Brand Emblem" class="h-28 w-auto mx-auto object-contain" style="aspect-ratio: 382 / 654;">
                        <span class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-widest block">{{ __('GGL™ Quality Guarantee') }}</span>
                        <p class="text-[10px] text-[#5C6658] italic">"{{ __('From our traditional groves directly to your kitchen table.') }}"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </div>

</div>
@endsection
