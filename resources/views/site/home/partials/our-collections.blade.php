@php
    $bestSellers = $bestSellers ?? collect();
    $newArrivals = $newArrivals ?? collect();
    $trending = $trendingProducts ?? ($featuredProducts ?? collect());

    $bestSellersList = $bestSellers->take(4);
    $newArrivalsList = $newArrivals->take(4);
    $trendingList = $trending->take(4);

    $bestSellersUrl = route('site.products.index', ['filter' => 'best_sellers']);
    $newArrivalsUrl = route('site.products.index', ['filter' => 'new']);
    $trendingUrl = route('site.products.index', ['filter' => 'featured']);
    $allProductsUrl = route('site.products.index');
@endphp

<section class="py-10 sm:py-14 bg-[#F8F7F1] text-[#292D27] border-y border-[#E5D5A5] relative overflow-hidden" id="our-collections">
    <!-- Subtle Ambient Glow -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 left-1/4 w-96 h-96 bg-[#C5A04A]/5 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-[#174D35]/5 rounded-full blur-[140px]"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Main Header: Section Title & Top-Right View All Products Link -->
        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 sm:gap-4 mb-6 sm:mb-8 pb-4 border-b border-[#E5D5A5]">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-2 h-2 rounded-full bg-[#174D35] animate-pulse shrink-0"></span>
                    <span class="text-[10px] sm:text-xs font-mono uppercase tracking-widest text-[#174D35] font-semibold">
                        {{ __('Curated Selection') }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-heading font-extrabold text-[#174D35] tracking-wide uppercase break-words leading-tight">
                    {{ __('OUR COLLECTIONS') }}
                </h2>
            </div>

            <!-- Top-right View All Products Link -->
            <a href="{{ $allProductsUrl }}"
               class="text-xs sm:text-sm text-[#174D35] hover:text-[#376B48] font-semibold inline-flex items-center gap-1.5 transition-all group shrink-0 py-1.5 px-2.5 sm:px-3 rounded-lg border border-[#174D35]/40 hover:border-[#174D35] hover:bg-[#EEF3ED]"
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
            <div class="bg-white border border-[#E5D5A5] rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-sm relative overflow-hidden group/col hover:border-[#C5A04A] transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#E5D5A5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-inner">
                            <!-- Trophy Icon -->
                            <svg class="w-5 h-5 text-[#174D35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                <path d="M4 22h16"></path>
                                <path d="M10 14.66V17c0 .55-.45 1-1 1H7c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h10c.55 0 1-.45 1-1v-1c0-.55-.45-1-1-1h-2c-.55 0-1-.45-1-1v-2.34"></path>
                                <path d="M18 4H6v7a6 6 0 0 0 12 0V4z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-[#174D35] tracking-wider uppercase">
                                {{ __('BEST SELLERS') }}
                            </h3>
                            <p class="text-xs text-[#C5A04A] font-semibold">
                                {{ __("Customer's Top Choice") }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $bestSellersUrl }}"
                       class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold inline-flex items-center gap-1 group/link transition-colors"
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
                        <div class="text-center py-10 text-[#5C6658] text-xs">
                            {{ __('No best seller products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Column 2: New Arrivals -->
            <div class="bg-white border border-[#E5D5A5] rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-sm relative overflow-hidden group/col hover:border-[#C5A04A] transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#E5D5A5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0 shadow-inner">
                            <!-- Leaf Icon -->
                            <svg class="w-5 h-5 text-[#174D35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-[#174D35] tracking-wider uppercase">
                                {{ __('NEW ARRIVALS') }}
                            </h3>
                            <p class="text-xs text-[#376B48] font-semibold">
                                {{ __('Freshly Added') }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $newArrivalsUrl }}"
                       class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold inline-flex items-center gap-1 group/link transition-colors"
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
                        <div class="text-center py-10 text-[#5C6658] text-xs">
                            {{ __('No new arrival products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Column 3: Featured Products -->
            <div class="bg-white border border-[#E5D5A5] rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-sm relative overflow-hidden group/col hover:border-[#C5A04A] transition-colors">
                <!-- Column Header -->
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-[#E5D5A5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#D5A52B] shrink-0 shadow-inner">
                            <!-- Star Icon for Featured -->
                            <svg class="w-5 h-5 text-[#D5A52B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-sm sm:text-base text-[#174D35] tracking-wider uppercase">
                                {{ __('FEATURED PRODUCTS') }}
                            </h3>
                            <p class="text-xs text-[#D5A52B] font-semibold">
                                {{ __('Most Loved') }}
                            </p>
                        </div>
                    </div>

                    <!-- Column View All Link -->
                    <a href="{{ $trendingUrl }}"
                       class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold inline-flex items-center gap-1 group/link transition-colors"
                       title="{{ __('View All Featured Products') }}">
                        <span>{{ __('View All') }}</span>
                        <span class="transition-transform duration-200 group-hover/link:translate-x-0.5">&rarr;</span>
                    </a>
                </div>

                <!-- 4 Products Vertically in Compact Horizontal Rows -->
                <div class="space-y-3 flex-1">
                    @forelse($trendingList as $product)
                        @include('site.products.card-row', ['product' => $product])
                    @empty
                        <div class="text-center py-10 text-[#5C6658] text-xs">
                            {{ __('No featured products available.') }}
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- ====================================================================
             MOBILE RESPONSIVE DESIGN: Horizontal Swipeable Carousel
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

            <!-- Mobile Navigation Bar: Quick Switch Tabs -->
            <div class="grid grid-cols-3 gap-1.5 sm:gap-2 mb-3.5">
                <button type="button"
                        @click="goTo(0)"
                        class="w-full text-center px-1.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold leading-tight transition-colors"
                        :class="activeCol === 0 ? 'bg-[#174D35] text-white font-bold shadow-sm' : 'bg-white text-[#292D27] border border-[#E5D5A5] hover:bg-[#EEF3ED]'">
                    {{ __('Best Sellers') }}
                </button>
                <button type="button"
                        @click="goTo(1)"
                        class="w-full text-center px-1.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold leading-tight transition-colors"
                        :class="activeCol === 1 ? 'bg-[#174D35] text-white font-bold shadow-sm' : 'bg-white text-[#292D27] border border-[#E5D5A5] hover:bg-[#EEF3ED]'">
                    {{ __('New Arrivals') }}
                </button>
                <button type="button"
                        @click="goTo(2)"
                        class="w-full text-center px-1.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold leading-tight transition-colors"
                        :class="activeCol === 2 ? 'bg-[#174D35] text-white font-bold shadow-sm' : 'bg-white text-[#292D27] border border-[#E5D5A5] hover:bg-[#EEF3ED]'">
                    {{ __('Featured') }}
                </button>
            </div>

            <!-- Horizontal Swipeable Track (Shows 1 collection panel at a time) -->
            <div class="relative w-full overflow-hidden rounded-2xl"
                 @touchstart.passive="handleTouchStart($event)"
                 @touchend.passive="handleTouchEnd($event)">
                
                <div class="flex transition-transform duration-300 ease-out will-change-transform"
                     :style="'transform: translateX(-' + (activeCol * 100) + '%)'">

                    <!-- Mobile Panel 1: Best Sellers -->
                    <div class="w-full flex-shrink-0 bg-white border border-[#E5D5A5] rounded-2xl p-3.5 sm:p-4 shadow-sm">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5D5A5] gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0">
                                    <svg class="w-4 h-4 text-[#174D35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                        <path d="M4 22h16"></path>
                                        <path d="M10 14.66V17c0 .55-.45 1-1 1H7c-.55 0-1 .45-1 1v1c0 .55.45 1 1 1h10c.55 0 1-.45 1-1v-1c0-.55-.45-1-1-1h-2c-.55 0-1-.45-1-1v-2.34"></path>
                                        <path d="M18 4H6v7a6 6 0 0 0 12 0V4z"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-[#174D35] uppercase tracking-wider leading-snug">
                                        {{ __('BEST SELLERS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-[#C5A04A] font-medium leading-tight">
                                        {{ __("Customer's Top Choice") }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $bestSellersUrl }}" class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($bestSellersList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-[#5C6658] text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Mobile Panel 2: New Arrivals -->
                    <div class="w-full flex-shrink-0 bg-white border border-[#E5D5A5] rounded-2xl p-3.5 sm:p-4 shadow-sm">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5D5A5] gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35] shrink-0">
                                    <svg class="w-4 h-4 text-[#174D35]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-[#174D35] uppercase tracking-wider leading-snug">
                                        {{ __('NEW ARRIVALS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-[#376B48] font-medium leading-tight">
                                        {{ __('Freshly Added') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $newArrivalsUrl }}" class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($newArrivalsList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-[#5C6658] text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Mobile Panel 3: Featured Products -->
                    <div class="w-full flex-shrink-0 bg-white border border-[#E5D5A5] rounded-2xl p-3.5 sm:p-4 shadow-sm">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#E5D5A5] gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#D5A52B] shrink-0">
                                    <svg class="w-4 h-4 text-[#D5A52B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-heading font-bold text-xs sm:text-sm text-[#174D35] uppercase tracking-wider leading-snug">
                                        {{ __('FEATURED PRODUCTS') }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-[#D5A52B] font-medium leading-tight">
                                        {{ __('Most Loved') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ $trendingUrl }}" class="text-xs text-[#174D35] hover:text-[#376B48] font-semibold flex items-center gap-1 shrink-0">
                                <span>{{ __('View All') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>

                        <!-- 4 Compact Square Product Cards (2x2 Grid) -->
                        <div class="grid grid-cols-2 gap-2.5">
                            @forelse($trendingList as $product)
                                @include('site.products.card-compact-grid', ['product' => $product])
                            @empty
                                <div class="col-span-2 text-center py-8 text-[#5C6658] text-xs">
                                    {{ __('No products available.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            <!-- Pagination Dots -->
            <div class="flex items-center justify-center gap-2 mt-4">
                <button type="button"
                        @click="goTo(0)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 0 ? 'w-6 bg-[#174D35]' : 'w-2 bg-[#E5D5A5] hover:bg-[#174D35]/50'"
                        aria-label="{{ __('Go to Best Sellers') }}"></button>
                <button type="button"
                        @click="goTo(1)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 1 ? 'w-6 bg-[#174D35]' : 'w-2 bg-[#E5D5A5] hover:bg-[#174D35]/50'"
                        aria-label="{{ __('Go to New Arrivals') }}"></button>
                <button type="button"
                        @click="goTo(2)"
                        class="h-2 rounded-full transition-all duration-300"
                        :class="activeCol === 2 ? 'w-6 bg-[#174D35]' : 'w-2 bg-[#E5D5A5] hover:bg-[#174D35]/50'"
                        aria-label="{{ __('Go to Featured Products') }}"></button>
            </div>

        </div>

    </div>
</section>
