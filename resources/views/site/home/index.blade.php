@extends('site.layouts.app', [
    'title' => \App\Models\Shared\Setting::get('seo_home_title', 'Golden Green Leaf (GGL™) | Pure Farm Harvests & Oils of Tamil Nadu')
])

@section('content')
<div class="relative overflow-hidden pb-20">
    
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
        <div class="relative min-h-[420px] sm:min-h-[460px] md:min-h-[500px] lg:min-h-[520px] flex items-center overflow-hidden border-b border-gold-500/20 bg-dark-bg">
            
            @forelse($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" 
                     data-slide="{{ $index }}"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-[0.98] translate-x-12"
                     x-transition:enter-end="opacity-100 scale-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100 translate-x-0"
                     x-transition:leave-end="opacity-0 scale-[1.02] -translate-x-12"
                     class="absolute inset-0 flex items-center px-4 sm:px-8 md:px-12 lg:px-16 xl:px-20 py-6 sm:py-8 md:py-10 overflow-hidden"
                     @if(!$banner->is_video && $banner->image_url)
                     style="background-image: linear-gradient(to right, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.82) 42%, rgba(0,0,0,0.40) 75%, rgba(0,0,0,0.55) 100%), url('{{ $banner->image_url }}'); background-size: cover; background-position: center right;"
                     @endif>

                    @if($banner->is_video && $banner->image_url)
                        <!-- High Performance Video Element -->
                        <video autoplay loop muted playsinline 
                               class="hero-banner-video absolute inset-0 w-full h-full object-cover z-0 pointer-events-none">
                            <source src="{{ $banner->image_url }}" type="video/mp4">
                        </video>
                        <!-- Dark Gradient Backdrop for Readability -->
                        <div class="absolute inset-0 bg-gradient-to-r from-black/95 via-black/80 md:via-black/65 to-black/35 z-[1] pointer-events-none"></div>
                    @endif
                    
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
                            {{ $banner->display_title }}
                        </h1>

                        <!-- Subtitle Description -->
                        @if($banner->subtitle || $banner->subtitle_ta)
                            <p class="text-xs sm:text-sm md:text-base text-dark-muted max-w-xl leading-relaxed">
                                {{ $banner->display_subtitle }}
                            </p>
                        @endif

                        <!-- Key USP Pills -->
                        <div class="flex flex-wrap items-center gap-2 pt-1 text-[11px] text-dark-muted font-medium">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ __('100% Traditional Purity') }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ __('Pudukkottai Harvests') }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-white/5 border border-gold-500/20 text-gold-300 hidden sm:inline-flex">
                                <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                {{ __('Direct MRP Storefront') }}
                            </span>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="pt-2 sm:pt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ $banner->button_link }}" class="btn-gold px-6 py-2.5 sm:py-3 rounded-xl font-bold shadow-gold text-xs sm:text-sm tracking-wide flex items-center gap-2 group">
                                <span>{{ $banner->display_button_text }}</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('site.products.index') }}" class="px-5 py-2.5 sm:py-3 rounded-xl font-semibold border border-gold-500/40 text-gold-300 hover:bg-gold-500/15 backdrop-blur-md transition text-xs sm:text-sm flex items-center gap-1.5">
                                <span>{{ __('Explore All Products') }}</span>
                            </a>
                        </div>

                    </div>

                    <!-- Slide Counter & Video Sound Toggle in Corner -->
                    <div class="absolute top-4 sm:top-6 right-4 sm:right-6 flex items-center gap-2 z-20">
                        @if($banner->is_video)
                            <button type="button" 
                                    @click.stop="toggleMute()" 
                                    class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/65 hover:bg-gold-500/20 border border-gold-500/30 backdrop-blur-md text-[10px] sm:text-[11px] font-mono text-gold-300 hover:text-white transition shadow-sm"
                                    :title="isMuted ? 'Turn Audio On' : 'Mute Audio'">
                                <span x-show="isMuted" class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                    <span class="hidden sm:inline">Muted</span>
                                </span>
                                <span x-show="!isMuted" class="flex items-center gap-1 text-leaf-400 font-bold">
                                    <svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                    <span class="hidden sm:inline">Sound On</span>
                                </span>
                            </button>
                        @endif

                        <div class="hidden md:flex items-center gap-2 px-3 py-1 rounded-full bg-black/60 border border-gold-500/30 backdrop-blur-md text-[11px] font-mono text-gold-400">
                            <span class="font-bold text-white">0{{ $index + 1 }}</span>
                            <span class="text-dark-muted">/</span>
                            <span>0{{ $banners->count() }}</span>
                        </div>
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
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> {{ __('Strict MRP Storefront Transparency') }}</span>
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
                    <span class="inline-flex items-center gap-1.5 text-gold-300 font-bold"><span class="text-leaf-400">🛡️</span> {{ __('Strict MRP Storefront Transparency') }}</span>
                    <span class="text-gold-500/40">•</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Sections Wrapper with consistent inter-section spacing -->
    <div class="space-y-16 md:space-y-20 mt-10 md:mt-14">

    <!-- 2. Trust Badges Strip -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d">
        <div class="glass-card rounded-2xl border border-gold-500/20 p-4 sm:p-6 shadow-gold-sm grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 text-xs">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 flex items-center justify-center text-gold-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('100% Cold/Wood Pressed') }}</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5 break-words leading-relaxed">{{ __('Room-temp crushing • Zero chemicals') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-leaf-500/10 border border-leaf-500/30 flex items-center justify-center text-leaf-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('Direct Farm Sourced') }}</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5 break-words leading-relaxed">{{ __('Nilgiri hills & Tamil Nadu groves') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-gold-500/10 border border-gold-500/30 flex items-center justify-center text-gold-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('MRP Transparency') }}</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5 break-words leading-relaxed">{{ __('Zero distributor markups • All inclusive') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-green-500/10 border border-green-500/30 flex items-center justify-center text-green-400 font-bold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px] sm:text-xs break-words leading-snug">{{ __('Careful Packaging') }}</h4>
                    <p class="text-dark-muted text-[10px] mt-0.5 break-words leading-relaxed">{{ __('Food-grade airtight & leak-proof') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Category Showcase Grid with 3D Scroll Reveal & Card Tilt -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 scroll-3d-left">
            <div class="min-w-0">
                <span class="text-xs uppercase font-mono tracking-widest text-gold-400 block">{{ __('Pure Product Ranges') }}</span>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-heading font-bold gold-gradient-text mt-1 break-words leading-tight">{{ __('Explore by Category') }}</h2>
            </div>
            <a href="{{ route('site.categories.index') }}" class="text-xs text-gold-400 hover:text-gold-300 font-semibold mt-2 md:mt-0 flex items-center gap-1 shrink-0">
                <span>{{ __('View All Categories') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 perspective-1000">
            @foreach($categories as $category)
                <a href="{{ route('site.category.show', $category->slug) }}" 
                   class="glass-card card-3d-tilt scroll-3d stagger-{{ ($loop->index % 5) + 1 }} rounded-2xl border border-gold-500/20 p-3.5 sm:p-5 text-center hover:border-gold-500/60 hover:shadow-gold transition duration-300 group flex flex-col items-center min-w-0">
                    
                    <div class="w-14 h-14 rounded-2xl bg-surface-elevated border border-gold-500/30 flex items-center justify-center mb-3 group-hover:scale-110 group-hover:border-gold-400 transition duration-300 overflow-hidden shrink-0">
                        @if($category->image)
                            <img src="{{ asset($category->image) }}" 
                                 alt="{{ $category->display_name }}" 
                                 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110"
                                 loading="lazy">
                        @else
                            <svg class="w-7 h-7 text-gold-400 group-hover:text-gold-300 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        @endif
                    </div>

                    <h3 class="font-heading font-bold text-xs sm:text-sm text-dark-text group-hover:text-gold-400 transition break-words line-clamp-2 w-full">{{ $category->display_name }}</h3>
                    <span class="text-[10px] text-dark-muted font-mono mt-1">{{ $category->total_products_count }} {{ __('products') }}</span>
                </a>
            @endforeach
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
    @endphp

    <!-- 4c. Seasonal Special Offers (Products Grid - Option A) with 3D Tilt Cards -->
    @if(isset($offerProducts) && $offerProducts->count() > 0 && (!$offersSection || $offersSection->is_active))
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 mb-6 sm:mb-8 border-b border-gold-500/15 pb-4 scroll-3d-left">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-[10px] font-mono uppercase tracking-widest font-bold mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    <span>{{ __('Special Harvest Deals') }}</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-bold gold-gradient-text break-words leading-tight">
                    {{ $offersSection?->display_title ?? __('Seasonal Special Offers') }}
                </h2>
                <p class="text-xs sm:text-sm text-dark-muted mt-1">
                    {{ $offersSection?->display_subtitle ?? __('Curated farm-fresh specials and seasonal bundle combinations.') }}
                </p>
            </div>
            <a href="{{ route('site.offers') }}" class="text-xs text-gold-400 hover:text-gold-300 hover:underline shrink-0 font-medium inline-flex items-center gap-1">
                <span>{{ __('View All Deals') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 perspective-1000">
            @forelse($offerProducts as $product)
                @include('site.products.card', ['product' => $product])
            @empty
                <div class="col-span-4 text-center py-12 text-dark-muted text-xs">
                    {{ __('No seasonal offer products flagged yet. Visit catalog to browse all ranges.') }}
                </div>
            @endforelse
        </div>
    </section>
    @endif

    <!-- 4d. Promotional Coupons Banner Strip -->
    @if(isset($coupons) && $coupons->count() > 0)
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d" x-data="{
        copiedCode: null,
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
    }">
        <div class="glass-card rounded-3xl border border-gold-500/30 p-5 sm:p-8 md:p-10 relative overflow-hidden bg-gradient-to-br from-dark-surface/95 via-dark-bg/90 to-surface-elevated/70 shadow-2xl">
            <!-- Ambient Golden Glow -->
            <div class="pointer-events-none absolute -top-16 -right-16 w-64 h-64 bg-gold-500/10 rounded-full blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 w-64 h-64 bg-leaf-500/10 rounded-full blur-3xl"></div>

            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 sm:mb-8 border-b border-gold-500/20 pb-4 sm:pb-6 relative z-10">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-gold-500/30 bg-gold-500/10 mb-2">
                        <span class="w-2 h-2 rounded-full bg-gold-400"></span>
                        <span class="text-[10px] font-mono tracking-widest text-gold-300 uppercase font-bold">{{ __('Extra Cart Savings') }}</span>
                    </div>
                    <h2 class="text-xl sm:text-3xl lg:text-4xl font-heading font-bold text-white">
                        {{ __('Promotional Coupons & Promo Codes') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-dark-muted mt-1 max-w-xl">
                        {{ __('Apply these verified discount codes on your cart or checkout page for extra savings.') }}
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-surface-elevated border border-gold-500/25 text-xs font-mono text-gold-300">
                        <svg class="w-3.5 h-3.5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>{{ $coupons->count() }} {{ __('Active Coupons') }}</span>
                    </span>
                    <a href="{{ route('site.cart.index') }}" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-gold">
                        <span>{{ __('Apply in Cart') }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Coupons Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 relative z-10">
                @foreach($coupons as $coupon)
                    <div class="relative rounded-2xl border border-gold-500/25 bg-black/40 hover:bg-black/60 p-4 sm:p-5 flex flex-col justify-between transition-all duration-300 hover:border-gold-400/60 hover:shadow-gold-sm group overflow-hidden">
                        
                        <!-- Top Accent Badge -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-mono font-bold tracking-wider uppercase
                                {{ $coupon->type === 'percentage' ? 'bg-gold-500/20 text-gold-300 border border-gold-500/40' : 'bg-leaf-500/20 text-leaf-300 border border-leaf-500/40' }}">
                                @if($coupon->type === 'percentage')
                                    <span>{{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}% {{ __('OFF') }}</span>
                                @else
                                    <span>₹{{ number_format($coupon->value, 0) }} {{ __('FLAT OFF') }}</span>
                                @endif
                            </span>

                            @if($coupon->expires_at)
                                <span class="text-[10px] text-dark-muted font-mono">
                                    {{ __('Valid Till:') }} {{ $coupon->expires_at->format('M Y') }}
                                </span>
                            @endif
                        </div>

                        <!-- Coupon Description / Title -->
                        <div class="mb-4 flex-1">
                            <h3 class="font-heading font-bold text-sm text-white group-hover:text-gold-300 transition line-clamp-2">
                                {{ $coupon->display_description ?: ($coupon->type === 'percentage' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') . '% off on min order ₹' . number_format($coupon->min_order_value, 0) : 'Flat ₹' . number_format($coupon->value, 0) . ' off on orders above ₹' . number_format($coupon->min_order_value, 0)) }}
                            </h3>
                            
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-[11px] font-mono text-dark-muted">
                                <span>{{ __('Min Order:') }} <strong class="text-white">₹{{ number_format($coupon->min_order_value, 0) }}</strong></span>
                                @if($coupon->max_discount)
                                    <span>•</span>
                                    <span>{{ __('Max Savings:') }} <strong class="text-leaf-400">₹{{ number_format($coupon->max_discount, 0) }}</strong></span>
                                @endif
                            </div>
                        </div>

                        <!-- Coupon Code Strip with 1-Click Copy -->
                        <div class="pt-3 border-t border-gold-500/15 flex items-center justify-between gap-2">
                            <div class="px-3 py-1.5 rounded-lg bg-surface-elevated/90 border border-dashed border-gold-500/40 font-mono font-bold text-xs sm:text-sm text-gold-300 tracking-wider">
                                {{ $coupon->code }}
                            </div>

                            <button type="button" 
                                    @click="copyCoupon('{{ $coupon->code }}')"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold tracking-wide transition flex items-center gap-1.5 cursor-pointer shadow-sm"
                                    :class="copiedCode === '{{ $coupon->code }}' ? 'bg-emerald-500 text-black font-bold' : 'bg-gold-500/20 text-gold-300 hover:bg-gold-500 hover:text-black border border-gold-500/40'">
                                <svg x-show="copiedCode !== '{{ $coupon->code }}'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <svg x-show="copiedCode === '{{ $coupon->code }}'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="copiedCode === '{{ $coupon->code }}' ? '{{ __('Copied!') }}' : '{{ __('Copy Code') }}'"></span>
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Footer Note inside Offers Card -->
            <div class="mt-6 pt-4 border-t border-gold-500/15 flex flex-wrap items-center justify-between gap-2 text-[11px] text-dark-muted">
                <span class="inline-flex items-center gap-1.5">
                    <span class="text-leaf-400">✦</span>
                    {{ __('Coupons can be applied directly on the cart or checkout page.') }}
                </span>
                <a href="{{ route('site.cart.index') }}" class="text-gold-400 hover:text-gold-300 underline font-medium">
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
        <div class="flex items-center justify-between gap-3 mb-6 sm:mb-8 border-b border-gold-500/15 pb-4 scroll-3d-left">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-gold-500/10 border border-gold-500/25 text-gold-400 text-[10px] font-mono uppercase tracking-widest font-bold mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold-400 animate-pulse"></span>
                    <span>{{ __('Showcase Collection') }}</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-bold gold-gradient-text break-words leading-tight">
                    {{ $customSection->display_title }}
                </h2>
                @if($customSection->display_subtitle)
                    <p class="text-xs sm:text-sm text-dark-muted mt-1">{{ $customSection->display_subtitle }}</p>
                @endif
            </div>
            <a href="{{ route('site.products.index') }}" class="text-xs text-gold-400 hover:text-gold-300 hover:underline shrink-0 font-medium inline-flex items-center gap-1">
                <span>{{ __('View Catalog') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 perspective-1000">
            @forelse($featuredProducts->take(4) as $product)
                @include('site.products.card', ['product' => $product])
            @empty
                <div class="col-span-4 text-center py-12 text-dark-muted text-xs">
                    {{ __('No products available.') }}
                </div>
            @endforelse
        </div>
    </section>
    @endforeach

    <!-- 4e. Dynamic Video & GIF Advertisements Section -->
    @if(isset($featuredVideoAds) && $featuredVideoAds->isNotEmpty())
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d my-10 sm:my-14">
        <div class="flex items-center justify-between gap-3 mb-6 sm:mb-8 border-b border-gold-500/15 pb-4 scroll-3d-left">
            <div class="min-w-0">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-gold-500/10 border border-gold-500/25 text-gold-400 text-[10px] font-mono uppercase tracking-widest font-bold mb-1">
                    <span class="w-2 h-2 rounded-full bg-leaf-400 animate-pulse"></span>
                    <span>{{ __('Special Promotions & Video Ads') }}</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-heading font-bold gold-gradient-text break-words leading-tight">
                    {{ __('Featured Video & GIF Advertisements') }}
                </h2>
                <p class="text-xs sm:text-sm text-dark-muted mt-1">
                    {{ __('Explore authentic traditional products and exclusive highlights directly from our farms.') }}
                </p>
            </div>
            <a href="{{ route('site.products.index') }}" class="text-xs text-gold-400 hover:text-gold-300 hover:underline shrink-0 font-medium inline-flex items-center gap-1">
                <span>{{ __('Browse Products') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 {{ $featuredVideoAds->count() > 1 ? 'md:grid-cols-2' : '' }} gap-6 sm:gap-8">
            @foreach($featuredVideoAds as $ad)
                <div class="glass-card rounded-3xl border border-gold-500/30 overflow-hidden shadow-gold flex flex-col group hover:border-gold-500/60 transition-all duration-300"
                     x-data="{ isMuted: {{ $ad->is_muted ? 'true' : 'false' }} }">
                    
                    <!-- Media Container -->
                    <div class="relative w-full aspect-video sm:aspect-[16/9] bg-black overflow-hidden flex items-center justify-center">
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
                            <video class="w-full h-full object-cover"
                                   @if($ad->is_autoplay) autoplay @endif
                                   @if($ad->is_loop) loop @endif
                                   :muted="isMuted"
                                   playsinline
                                   preload="metadata"
                                   @if($ad->poster_url) poster="{{ $ad->poster_url }}" @endif>
                                <source src="{{ $ad->media_url }}" type="video/mp4">
                                {{ __('Your browser does not support the video tag.') }}
                            </video>

                            <!-- Video Overlay Sound Button -->
                            <button type="button" 
                                    @click="isMuted = !isMuted" 
                                    class="absolute bottom-3 right-3 p-2 rounded-full bg-black/70 hover:bg-black/90 text-gold-400 border border-gold-500/30 backdrop-blur-md transition shadow-md z-10"
                                    title="Toggle Audio">
                                <template x-if="isMuted">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                </template>
                                <template x-if="!isMuted">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                </template>
                            </button>

                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase bg-gold-900/80 text-gold-300 border border-gold-500/40 backdrop-blur-md">
                                VIDEO AD
                            </span>
                        @endif

                        @if($ad->display_badge_text)
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase tracking-wider bg-gold-500/20 text-gold-300 border border-gold-500/50 backdrop-blur-md shadow-gold-sm">
                                {{ $ad->display_badge_text }}
                            </span>
                        @endif
                    </div>

                    <!-- Details & Call to Action -->
                    <div class="p-5 sm:p-6 flex flex-col flex-1 justify-between gap-4">
                        <div class="space-y-2">
                            <h3 class="text-base sm:text-xl font-heading font-bold gold-gradient-text leading-snug">
                                {{ $ad->display_title }}
                            </h3>
                            @if($ad->display_subtitle)
                                <p class="text-xs sm:text-sm text-dark-muted leading-relaxed line-clamp-2">
                                    {{ $ad->display_subtitle }}
                                </p>
                            @endif
                        </div>

                        @if($ad->button_link)
                            <div class="pt-2">
                                <a href="{{ $ad->button_link }}" 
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

    <!-- 5. Promotional Video Section (Lazy loaded embed, Gold frame) -->
    @if($promoVideo['enabled'] ?? true)
    <section class="container mx-auto px-4 sm:px-6 lg:px-8 scroll-3d">
        <div class="glass-card rounded-3xl border border-gold-500/30 p-8 sm:p-12 shadow-gold text-center relative overflow-hidden">
            <div class="max-w-2xl mx-auto space-y-3 mb-8">
                <span class="text-xs uppercase font-mono tracking-widest text-gold-400">{{ app()->getLocale() === 'ta' ? ($promoVideo['badge_ta'] ?? $promoVideo['badge']) : $promoVideo['badge'] }}</span>
                <h2 class="text-2xl sm:text-4xl font-heading font-bold gold-gradient-text">{{ app()->getLocale() === 'ta' ? ($promoVideo['title_ta'] ?? $promoVideo['title']) : $promoVideo['title'] }}</h2>
                <p class="text-xs sm:text-sm text-dark-muted">{{ app()->getLocale() === 'ta' ? ($promoVideo['subtitle_ta'] ?? $promoVideo['subtitle']) : $promoVideo['subtitle'] }}</p>
            </div>

            <!-- Video Responsive Container -->
            <div class="relative max-w-4xl mx-auto rounded-2xl overflow-hidden border-2 border-gold-500/40 shadow-gold bg-black aspect-video">
                @if($promoVideo['is_video_tag'])
                    <video class="w-full h-full object-cover" 
                           @if($promoVideo['autoplay']) autoplay @endif
                           @if($promoVideo['loop']) loop @endif
                           @if($promoVideo['muted']) muted @endif
                           @if($promoVideo['controls']) controls @endif
                           playsinline
                           @if($promoVideo['poster']) poster="{{ $promoVideo['poster'] }}" @endif>
                        <source src="{{ $promoVideo['video_src'] }}" type="video/mp4">
                        {{ __('Your browser does not support the video tag.') }}
                    </video>
                @else
                    <iframe class="w-full h-full border-0" 
                            src="{{ $promoVideo['video_src'] }}" 
                            title="{{ $promoVideo['title'] }}" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen></iframe>
                @endif
            </div>

            @if(!empty($promoVideo['link']))
                <div class="mt-8">
                    <a href="{{ $promoVideo['link'] }}" class="btn-gold px-8 py-3.5 rounded-xl font-bold text-sm shadow-gold inline-flex items-center gap-2">
                        <span>{{ app()->getLocale() === 'ta' ? ($promoVideo['button_text_ta'] ?? $promoVideo['button_text']) : $promoVideo['button_text'] }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 6. Brand Story Strip with Leaf Motif & Gold Dividers -->
    <section class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-3xl border border-gold-500/30 p-5 sm:p-12 relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4 scroll-3d-left">
                    <div class="inline-flex items-center gap-2">
                        <span class="w-6 h-0.5 bg-gold-400"></span>
                        <span class="text-xs uppercase tracking-widest font-mono text-gold-400 font-bold">{{ __('The Sree Karkuvel Heritage') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-heading font-bold text-white">
                        {{ __('Born in Pudukkottai,') }} <br class="hidden sm:inline">
                        <span class="gold-gradient-text">{{ __('Dedicated to Pure Human Wellness.') }}</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
                        @if(app()->getLocale() === 'ta')
                            சுபாவின் தொலைநோக்கு தலைமையின் கீழ், உண்மையான தமிழ் விவசாயப் பாரம்பரியத்தை மீட்டெடுக்கும் நோக்கில் <strong>கோல்டன் கிரீன் லீஃப் (GGL™)</strong> நிறுவப்பட்டது. ரசாயனப் பிரித்தெடுத்தல், செயற்கைப் பாதுகாப்புகள் மற்றும் இடைத்தரகர் கூடுதல் கட்டணங்களைத் தவிர்த்து, பண்ணை புதிய அறுவடைகளை உண்மையான சில்லறை விலையில் நேரடியாக இந்திய குடும்பங்களுக்கு வழங்குகிறோம்.
                        @else
                            Under the visionary leadership of <strong>Subha</strong>, Golden Green Leaf (GGL™) was founded to revive authentic Tamil agricultural heritage. We bypass industrial chemical extraction, artificial preservatives, and multi-tier distributor markups to deliver farm-fresh harvest directly to homes across India at true Maximum Retail Price.
                        @endif
                    </p>
                    <div class="pt-2 flex items-center gap-6 text-xs text-dark-muted">
                        <div>
                            <span class="text-gold-400 font-bold block text-sm font-mono">{{ __('GSTIN') }}</span>
                            <span>33FWSPS1961M1ZN</span>
                        </div>
                        <div class="w-px h-8 bg-gold-500/20"></div>
                        <div>
                            <span class="text-gold-400 font-bold block text-sm font-mono">{{ __('Location') }}</span>
                            <span>{{ __('Pudukkottai, Tamil Nadu') }}</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 flex items-center justify-center scroll-3d-right">
                    <div class="p-6 rounded-2xl border border-gold-500/30 bg-surface-elevated/50 text-center space-y-3 card-3d-tilt">
                        <img src="{{ asset(config('brand.logo_dark')) }}" alt="GGL Brand Emblem" class="h-28 w-auto mx-auto object-contain">
                        <span class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-widest block">{{ __('GGL™ Quality Guarantee') }}</span>
                        <p class="text-[10px] text-dark-muted italic">"{{ __('From our traditional groves directly to your kitchen table.') }}"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Corner Video/GIF Ad Widget (if active) -->
    @if(isset($floatingVideoAds) && $floatingVideoAds->isNotEmpty())
        @php $floatingAd = $floatingVideoAds->first(); @endphp
        <div x-data="{ 
                open: true, 
                minimized: false,
                isMuted: true
             }" 
             x-show="open" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 translate-y-8 scale-90"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-75"
             class="fixed bottom-6 right-6 z-40 max-w-[280px] sm:max-w-[320px] w-full"
             x-cloak>
            
            <div class="glass-card rounded-2xl border border-gold-500/40 p-3 shadow-2xl bg-black/95 backdrop-blur-xl relative group">
                <!-- Header toolbar -->
                <div class="flex items-center justify-between pb-2 mb-2 border-b border-gold-500/20 text-xs">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="w-2 h-2 rounded-full bg-gold-400 animate-ping"></span>
                        <span class="text-[10px] font-mono uppercase tracking-wider text-gold-300 font-bold truncate">
                            {{ $floatingAd->display_badge_text ?: ($floatingAd->is_gif ? 'GIF AD' : 'FEATURED AD') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="minimized = !minimized" class="p-1 rounded text-dark-muted hover:text-gold-300 transition" title="Minimize / Expand">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <button type="button" @click="open = false" class="p-1 rounded text-dark-muted hover:text-red-400 transition" title="Close Ad">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Video/GIF viewport (collapsible) -->
                <div x-show="!minimized" x-collapse>
                    <div class="relative w-full aspect-video rounded-xl overflow-hidden border border-gold-500/30 bg-black">
                        @if($floatingAd->is_gif && $floatingAd->media_url)
                            <img src="{{ $floatingAd->media_url }}" alt="{{ $floatingAd->display_title }}" class="w-full h-full object-cover">
                        @elseif($floatingAd->is_external_embed)
                            <iframe src="{{ $floatingAd->embed_url }}" class="w-full h-full border-0"></iframe>
                        @elseif($floatingAd->media_url)
                            <video src="{{ $floatingAd->media_url }}" 
                                   autoplay loop :muted="isMuted" playsinline 
                                   class="w-full h-full object-cover"
                                   @if($floatingAd->poster_url) poster="{{ $floatingAd->poster_url }}" @endif></video>
                            
                            <button type="button" @click="isMuted = !isMuted" 
                                    class="absolute bottom-2 right-2 p-1.5 rounded-full bg-black/80 text-gold-400 border border-gold-500/30 shadow">
                                <template x-if="isMuted">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                                </template>
                                <template x-if="!isMuted">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                                </template>
                            </button>
                        @endif
                    </div>

                    <!-- Mini details -->
                    <div class="mt-2.5">
                        <h4 class="text-xs font-heading font-bold text-white line-clamp-1">{{ $floatingAd->display_title }}</h4>
                        @if($floatingAd->display_subtitle)
                            <p class="text-[10px] text-dark-muted line-clamp-1 mt-0.5">{{ $floatingAd->display_subtitle }}</p>
                        @endif
                        @if($floatingAd->button_link)
                            <a href="{{ $floatingAd->button_link }}" class="btn-gold w-full mt-2 py-1.5 text-center text-[11px] font-semibold rounded-lg flex items-center justify-center gap-1.5 shadow-gold-sm">
                                <span>{{ $floatingAd->display_button_text ?? __('Shop Now') }}</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
