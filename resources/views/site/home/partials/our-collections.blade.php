@php
    $bestSellers = $bestSellers ?? collect();
    $newArrivals = $newArrivals ?? collect();
    $trending = $trendingProducts ?? ($featuredProducts ?? collect());

    $bestSellersList = $bestSellers->take(4);
    $newArrivalsList = $newArrivals->take(4);
    $trendingList = $trending->take(4);

    $bestSellersUrl = route('site.products.index', ['filter' => 'best_sellers']);
    $newArrivalsUrl = route('site.products.index', ['filter' => 'new']);
    $trendingUrl = route('site.products.index', ['filter' => 'trending']);
    $allProductsUrl = route('site.products.index');
@endphp

<section class="py-10 sm:py-14 bg-[#080906] text-[#F5F5F5] border-y border-[#D6A832]/15 relative overflow-hidden" id="our-collections">
    <!-- Subtle Emerald & Gold Background Ambient Glow -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 left-1/4 w-96 h-96 bg-[#D6A832]/5 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-[#174D30]/15 rounded-full blur-[140px]"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Main Header: Section Title & Top-Right View All Products Link -->
        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 sm:gap-4 mb-6 sm:mb-8 pb-4 border-b border-[#D6A832]/15">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-[#D6A832] animate-pulse shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-mono uppercase tracking-widest text-[#D6A832] font-semibold">
                        {{ __('Curated Selection') }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-heading font-extrabold gold-gradient-text tracking-wide uppercase break-words leading-tight">
                    {{ __('OUR COLLECTIONS') }}
                </h2>
            </div>

            <!-- Top-right View All Products Link -->
            <a href="{{ $allProductsUrl }}"
               class="text-xs sm:text-sm text-[#D6A832] hover:text-[#F2C94C] font-semibold inline-flex items-center gap-1.5 transition-all group shrink-0 py-1.5 px-2.5 sm:px-3 rounded-lg border border-[#D6A832]/30 hover:border-[#D6A832]/60 hover:bg-[#D6A832]/10"
               title="{{ __('View All Products') }}">
                <span class="hidden sm:inline">{{ __('View All Products') }}</span>
                <span class="sm:hidden">{{ __('View All') }}</span>
                <span class="transition-transform duration-200 group-hover:translate-x-1 font-bold">&rarr;</span>
            </a>
        </div>

        <!-- ====================================================================
             DESKTOP DESIGN: 3-Column Equal-Width Layout (3 columns x 4 products)
             ==================================================================== -->
        <div class="hidden lg:grid lg:grid-cols-3 gap-6">

            <!-- Column 1: Best Sellers -->
            <div class="bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-lg relative overflow-hidden group/col hover:border-[#D6A832]/40 transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#D6A832]/15">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#D6A832]/10 border border-[#D6A832]/30 flex items-center justify-center text-[#D6A832] shrink-0 shadow-inner">
                            <!-- Trophy Icon -->
                            <svg class="w-5 h-5 text-[#D6A832]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                <path d="M4 22h16"></path>
                                <path d="M10 14.66V17c0 .55-.45 1-1 1H7c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h10c.55 0 1-.45 1-1v-1c0-.55-.45-1-1-1h-2c-.55 0-1-.45-1-1v-2.34"></path>
                                <path d="M18 4H6v7a6 6 0 0 0 12 0V4z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-white tracking-wider uppercase">
                                {{ __('BEST SELLERS') }}
                            </h3>
                            <p class="text-xs text-[#D6A832]/90 font-medium">
                                {{ __("Customer's Top Choice") }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $bestSellersUrl }}"
                       class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold inline-flex items-center gap-1 group/link transition-colors"
                       title="{{ __('View All Best Sellers') }}">
                        <span>{{ __('View All') }}</span>
                        <span class="transition-transform duration-200 group-hover/link:translate-x-0.5">&rarr;</span>
                    </a>
                </div>

                <!-- 4 Products Vertically in Compact Horizontal Rows -->
                <div class="space-y-3 flex-1">
                    @forelse($bestSellersList as $product)
                        @include('site.products.card-row', ['product' => $product])
                    @empty
                        <div class="text-center py-10 text-dark-muted text-xs">
                            {{ __('No best seller products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Column 2: New Arrivals -->
            <div class="bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-lg relative overflow-hidden group/col hover:border-[#D6A832]/40 transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#D6A832]/15">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#174D30]/30 border border-leaf-500/40 flex items-center justify-center text-leaf-400 shrink-0 shadow-inner">
                            <!-- Leaf Icon -->
                            <svg class="w-5 h-5 text-leaf-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-white tracking-wider uppercase">
                                {{ __('NEW ARRIVALS') }}
                            </h3>
                            <p class="text-xs text-leaf-400 font-medium">
                                {{ __('Freshly Added') }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $newArrivalsUrl }}"
                       class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold inline-flex items-center gap-1 group/link transition-colors"
                       title="{{ __('View All New Arrivals') }}">
                        <span>{{ __('View All') }}</span>
                        <span class="transition-transform duration-200 group-hover/link:translate-x-0.5">&rarr;</span>
                    </a>
                </div>

                <!-- 4 Products Vertically in Compact Horizontal Rows -->
                <div class="space-y-3 flex-1">
                    @forelse($newArrivalsList as $product)
                        @include('site.products.card-row', ['product' => $product])
                    @empty
                        <div class="text-center py-10 text-dark-muted text-xs">
                            {{ __('No new arrival products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Column 3: Trending Products -->
            <div class="bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-lg relative overflow-hidden group/col hover:border-[#D6A832]/40 transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#D6A832]/15">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-[#F2C94C] shrink-0 shadow-inner">
                            <!-- Fire Icon -->
                            <svg class="w-5 h-5 text-[#F2C94C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-white tracking-wider uppercase">
                                {{ __('TRENDING PRODUCTS') }}
                            </h3>
                            <p class="text-xs text-[#F2C94C]/90 font-medium">
                                {{ __('Most Loved') }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $trendingUrl }}"
                       class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold inline-flex items-center gap-1 group/link transition-colors"
                       title="{{ __('View All Trending Products') }}">
                        <span>{{ __('View All') }}</span>
                        <span class="transition-transform duration-200 group-hover/link:translate-x-0.5">&rarr;</span>
                    </a>
                </div>

                <!-- 4 Products Vertically in Compact Horizontal Rows -->
                <div class="space-y-3 flex-1">
                    @forelse($trendingList as $product)
                        @include('site.products.card-row', ['product' => $product])
                    @empty
                        <div class="text-center py-10 text-dark-muted text-xs">
                            {{ __('No trending products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- ====================================================================
             MOBILE RESPONSIVE DESIGN: Horizontal Swipeable Carousel
             (Shows 1 collection panel at a time, touch swipe, dots & nav arrows,
              4 compact square product cards in each collection)
             ==================================================================== -->
        <div class="block lg:hidden"
             x-data="{
                 activeCol: 0,
                 totalCols: 3,
                 touchStartX: 0,
                 touchStartY: 0,
                 touchEndX: 0,
                 touchEndY: 0,
                 next() {
                     this.activeCol = (this.activeCol + 1) % this.totalCols;
                 },
                 prev() {
                     this.activeCol = (this.activeCol - 1 + this.totalCols) % this.totalCols;
                 },
                 goTo(index) {
                     this.activeCol = index;
                 },
                 handleTouchStart(e) {
                     this.touchStartX = e.touches[0].clientX;
                     this.touchStartY = e.touches[0].clientY;
                 },
                 handleTouchEnd(e) {
                     this.touchEndX = e.changedTouches[0].clientX;
                     this.touchEndY = e.changedTouches[0].clientY;
                     const diffX = this.touchStartX - this.touchEndX;
                     const diffY = this.touchStartY - this.touchEndY;
                     if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
                         if (diffX > 0) {
                             this.next();
                         } else {
                             this.prev();
                         }
                     }
                 }
             }">

            <!-- Mobile Navigation Bar: Quick Switch Pills & Prev/Next Arrows -->
            <div class="flex items-center justify-between gap-2 mb-3.5">
                <!-- Collection Switch Tabs -->
                <div class="flex items-center gap-1.5 overflow-x-auto scrollbar-none py-1 min-w-0">
                    <button type="button"
                            @click="goTo(0)"
                            class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors shrink-0"
                            :class="activeCol === 0 ? 'bg-[#D6A832] text-[#080906] font-bold shadow-sm' : 'bg-[#191810] text-dark-muted border border-[#D6A832]/20 hover:text-white'">
                        {{ __('Best Sellers') }}
                    </button>
                    <button type="button"
                            @click="goTo(1)"
                            class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors shrink-0"
                            :class="activeCol === 1 ? 'bg-leaf-500 text-white font-bold shadow-sm' : 'bg-[#191810] text-dark-muted border border-[#D6A832]/20 hover:text-white'">
                        {{ __('New Arrivals') }}
                    </button>
                    <button type="button"
                            @click="goTo(2)"
                            class="px-2.5 py-1 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors shrink-0"
                            :class="activeCol === 2 ? 'bg-[#F2C94C] text-[#080906] font-bold shadow-sm' : 'bg-[#191810] text-dark-muted border border-[#D6A832]/20 hover:text-white'">
                        {{ __('Trending') }}
                    </button>
                </div>

                <!-- Prev / Next Arrow Controls -->
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button"
                            @click="prev()"
                            class="w-7 h-7 rounded-lg bg-[#191810] border border-[#D6A832]/30 text-[#D6A832] hover:bg-[#D6A832]/20 flex items-center justify-center transition active:scale-95"
                            aria-label="{{ __('Previous Collection') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button"
                            @click="next()"
                            class="w-7 h-7 rounded-lg bg-[#191810] border border-[#D6A832]/30 text-[#D6A832] hover:bg-[#D6A832]/20 flex items-center justify-center transition active:scale-95"
                            aria-label="{{ __('Next Collection') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- Horizontal Swipeable Track (Shows 1 collection panel at a time) -->
            <div class="relative w-full overflow-hidden rounded-2xl"
                 @touchstart.passive="handleTouchStart($event)"
                 @touchend.passive="handleTouchEnd($event)">
                
                <div class="flex transition-transform duration-300 ease-out will-change-transform"
                     :style="'transform: translateX(-' + (activeCol * 100) + '%)'">

                    <!-- Mobile Panel 1: Best Sellers -->
                    <div class="w-full flex-shrink-0 bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-3.5 sm:p-4">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#D6A832]/15 gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#D6A832]/15 border border-[#D6A832]/30 flex items-center justify-center text-[#D6A832] shrink-0">
                                    <svg class="w-4 h-4 text-[#D6A832]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                        <path d="M4 22h16"></path>
                                        <path d="M10 14.66V17c0 .55-.45 1-1 1H7c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h10c.55 0 1-.45 1-1v-1c0-.55-.45-1-1-1h-2c-.55 0-1-.45-1-1v-2.34"></path>
                                        <path d="M18 4H6v7a6 6 0 0 0 12 0V4z"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-white uppercase tracking-wider truncate">
                                        {{ __('BEST SELLERS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-[#D6A832]/90 truncate">
                                        {{ __("Customer's Top Choice") }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $bestSellersUrl }}" class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($bestSellersList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-dark-muted text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Mobile Panel 2: New Arrivals -->
                    <div class="w-full flex-shrink-0 bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-3.5 sm:p-4">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#D6A832]/15 gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#174D30]/30 border border-leaf-500/40 flex items-center justify-center text-leaf-400 shrink-0">
                                    <svg class="w-4 h-4 text-leaf-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-white uppercase tracking-wider truncate">
                                        {{ __('NEW ARRIVALS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-leaf-400 truncate">
                                        {{ __('Freshly Added') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $newArrivalsUrl }}" class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($newArrivalsList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-dark-muted text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Mobile Panel 3: Trending Products -->
                    <div class="w-full flex-shrink-0 bg-[#12120D] border border-[#D6A832]/20 rounded-2xl p-3.5 sm:p-4">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#D6A832]/15 gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-[#F2C94C] shrink-0">
                                    <svg class="w-4 h-4 text-[#F2C94C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-white uppercase tracking-wider truncate">
                                        {{ __('TRENDING PRODUCTS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-[#F2C94C]/90 truncate">
                                        {{ __('Most Loved') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $trendingUrl }}" class="text-xs text-[#D6A832] hover:text-[#F2C94C] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($trendingList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-dark-muted text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            <!-- Pagination Dots (Customer can tap or swipe) -->
            <div class="flex items-center justify-center gap-2 mt-4">
                <button type="button"
                        @click="goTo(0)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 0 ? 'w-6 bg-[#D6A832]' : 'w-2 bg-white/20 hover:bg-white/40'"
                        aria-label="{{ __('Go to Best Sellers') }}"></button>
                <button type="button"
                        @click="goTo(1)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 1 ? 'w-6 bg-leaf-400' : 'w-2 bg-white/20 hover:bg-white/40'"
                        aria-label="{{ __('Go to New Arrivals') }}"></button>
                <button type="button"
                        @click="goTo(2)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 2 ? 'w-6 bg-[#F2C94C]' : 'w-2 bg-white/20 hover:bg-white/40'"
                        aria-label="{{ __('Go to Trending Products') }}"></button>
            </div>

        </div>

    </div>
</section>
