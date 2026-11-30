@extends('site.layouts.app', [
    'title' => $seoTitle ?? 'Special Offers & Exclusive Harvest Deals | Golden Green Leaf (GGL™)',
    'description' => $seoDescription ?? 'Shop farm-fresh wood-pressed oils and natural harvests at discounted special offer prices.'
])

@section('content')
<div class="relative overflow-hidden pb-24">
    <!-- Ambient Depth Blur Gradients -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute top-10 left-1/4 w-[600px] h-[600px] bg-amber-500/10 rounded-full blur-[150px] will-change-transform"></div>
        <div class="absolute top-40 right-10 w-[500px] h-[500px] bg-gold-500/10 rounded-full blur-[140px] will-change-transform"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-6">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs text-[#5C6658] mb-6">
            <a href="{{ route('site.home') }}" class="hover:text-[#174D35] transition">{{ __('Home') }}</a>
            <svg class="w-3.5 h-3.5 text-[#5C6658]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-[#174D35] font-semibold">{{ __('Special Offers') }}</span>
        </nav>

        <!-- Hero Deals Banner Header -->
        <div class="glass-card rounded-3xl p-6 sm:p-10 border border-gold-500/25 relative overflow-hidden mb-10 shadow-gold-glow">
            <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-gradient-to-br from-amber-500/20 to-gold-500/5 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="max-w-2xl relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EEF3ED] border border-[#174D35]/30 text-[#174D35] text-xs font-mono uppercase tracking-widest font-bold mb-3">
                    <span class="w-2 h-2 rounded-full bg-[#174D35] animate-ping"></span>
                    <span>{{ __('Direct Farm Savings') }}</span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-heading font-extrabold text-[#174D35] tracking-tight leading-tight">
                    {{ __('Exclusive Product Offers & Deals') }}
                </h1>
                <p class="text-xs sm:text-sm text-[#5C6658] mt-2 leading-relaxed">
                    {{ __('Enjoy pure wood-pressed chekku oils and natural harvest selections at special promotional prices. Limited quantities harvested fresh directly from our estates.') }}
                </p>
                <div class="mt-4 flex flex-wrap items-center gap-4 text-xs font-mono">
                    <div class="flex items-center gap-1.5 text-[#174D35] font-semibold">
                        <svg class="w-4 h-4 text-[#376B48]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('100% Cold-Pressed Pure') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 text-emerald-800 font-semibold">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ __('Direct Price Cuts Applied') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="glass-card rounded-2xl p-4 border border-gold-500/15 mb-8">
            <form method="GET" action="{{ route('site.offers') }}" class="flex flex-col md:flex-row items-center justify-between gap-4">
                
                <!-- Filter Pills: All, Percentage, Fixed -->
                <div class="flex items-center gap-2 overflow-x-auto scrollbar-none w-full md:w-auto pb-2 md:pb-0">
                    <a href="{{ route('site.offers', array_merge(request()->except('type', 'page'))) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition cursor-pointer shrink-0 {{ !request('type') ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                        {{ __('All Deals') }} ({{ $totalOffersCount }})
                    </a>
                    <a href="{{ route('site.offers', array_merge(request()->except('page'), ['type' => 'percentage'])) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition cursor-pointer shrink-0 {{ request('type') === 'percentage' ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                        {{ __('Percentage Discounts (%)') }}
                    </a>
                    <a href="{{ route('site.offers', array_merge(request()->except('page'), ['type' => 'fixed'])) }}" 
                       class="px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap transition cursor-pointer shrink-0 {{ request('type') === 'fixed' ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                        {{ __('Flat Price Cuts (₹)') }}
                    </a>
                </div>

                <!-- Search & Sort Controls -->
                <div class="flex items-center gap-3 w-full md:w-auto">
                    <!-- Search Input -->
                    <div class="relative flex-1 md:w-56">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="{{ __('Search offers...') }}" 
                               class="w-full bg-white border border-[#E5D5A5] rounded-xl pl-8 pr-3 py-1.5 text-xs text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                        <svg class="w-3.5 h-3.5 text-[#8F998A] absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Sort Select -->
                    <select name="sort" onchange="this.form.submit()" class="bg-white border border-[#E5D5A5] rounded-xl px-3 py-1.5 text-xs text-[#292D27] focus:border-[#174D35] focus:outline-none cursor-pointer">
                        <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>{{ __('Featured') }}</option>
                        <option value="discount_desc" {{ request('sort') == 'discount_desc' ? 'selected' : '' }}>{{ __('Highest Discount') }}</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>{{ __('Newest Offers') }}</option>
                    </select>

                    <!-- Per Page Select -->
                    <select name="per_page" onchange="this.form.submit()" class="bg-white border border-[#E5D5A5] rounded-xl px-2.5 py-1.5 text-xs text-[#292D27] focus:border-[#174D35] focus:outline-none cursor-pointer" title="{{ __('Deals per page') }}">
                        <option value="8" {{ request('per_page', 8) == 8 ? 'selected' : '' }}>8 {{ __('per page') }}</option>
                        <option value="12" {{ request('per_page') == 12 ? 'selected' : '' }}>12 {{ __('per page') }}</option>
                        <option value="16" {{ request('per_page') == 16 ? 'selected' : '' }}>16 {{ __('per page') }}</option>
                        <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24 {{ __('per page') }}</option>
                    </select>

                    @if(request()->hasAny(['type', 'search', 'sort', 'per_page']))
                        <a href="{{ route('site.offers') }}" class="px-2.5 py-1.5 text-xs text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-xl bg-white hover:bg-[#EEF3ED] transition">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Offers Cards Grid -->
        @if($offers->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5 perspective-1000">
                @foreach($offers as $offer)
                    @php
                        $product = $offer->product;
                        if (!$product) continue;
                        $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
                        $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
                        $calc = $offer->computeDiscount((float) ($offer->original_price ?? $product->display_price));
                    @endphp

                    <div x-data="{
                        variants: {{ Js::from($product->variants) }},
                        selectedVariant: {{ $defaultVariant ? Js::from($defaultVariant) : 'null' }},
                        quantity: 1,
                        adding: false,
                        buying: false,
                        inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
                        wishlistLoading: false,

                        get currentPrice() {
                            return this.selectedVariant ? parseFloat(this.selectedVariant.price).toFixed(2) : '{{ number_format($offer->offer_price, 2) }}';
                        },
                        get currentComparePrice() {
                            if (!this.selectedVariant) return '{{ number_format($offer->original_price, 2) }}';
                            const comp = this.selectedVariant.compare_price || this.selectedVariant.effective_compare_price;
                            return (comp && parseFloat(comp) > parseFloat(this.selectedVariant.price)) 
                                ? parseFloat(comp).toFixed(2) 
                                : '{{ number_format($offer->original_price, 2) }}';
                        },
                        get discountPercent() {
                            const comp = parseFloat(this.currentComparePrice);
                            const curr = parseFloat(this.currentPrice);
                            return comp > curr ? Math.round(((comp - curr) / comp) * 100) : {{ $calc['discount_percent'] }};
                        },
                        get savingsAmount() {
                            const comp = parseFloat(this.currentComparePrice);
                            const curr = parseFloat(this.currentPrice);
                            return comp > curr ? (comp - curr).toFixed(2) : '{{ number_format($offer->calculated_discount, 2) }}';
                        },
                        get isAvailable() {
                            return this.selectedVariant && this.selectedVariant.stock > 0;
                        },
                        get maxStock() {
                            return this.selectedVariant ? parseInt(this.selectedVariant.stock) : 0;
                        },
                        validateQty() {
                            let q = parseInt(this.quantity);
                            if (isNaN(q) || q < 1) q = 1;
                            if (this.maxStock && q > this.maxStock) q = this.maxStock;
                            this.quantity = q;
                        },
                        increment() {
                            if (this.isAvailable && this.quantity < this.maxStock) {
                                this.quantity++;
                            }
                        },
                        decrement() {
                            if (this.quantity > 1) {
                                this.quantity--;
                            }
                        },
                        setVariant(v) {
                            this.selectedVariant = v;
                            if (this.quantity > (v.stock || 1)) {
                                this.quantity = Math.max(1, v.stock || 1);
                            }
                        },
                        async addToCart() {
                            if (!this.selectedVariant || this.selectedVariant.stock <= 0 || this.adding) return;
                            this.adding = true;
                            try {
                                await window.addToCartAjax(this.selectedVariant.id, this.quantity);
                            } finally {
                                this.adding = false;
                            }
                        },
                        async buyNow() {
                            if (!this.selectedVariant || this.selectedVariant.stock <= 0 || this.buying) return;
                            this.buying = true;
                            try {
                                await window.buyNowAjax(this.selectedVariant.id, this.quantity);
                            } finally {
                                this.buying = false;
                            }
                        },
                        async toggleWishlist() {
                            this.wishlistLoading = true;
                            const res = await window.toggleWishlist({{ $product->id }});
                            if (res) {
                                this.inWishlist = res.in_wishlist;
                            }
                            this.wishlistLoading = false;
                        }
                    }"
                    class="product-card card-3d-tilt scroll-3d rounded-xl border border-[#E5D5A5] bg-white overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-[#C5A04A] hover:shadow-md">
                        
                        <!-- Top Offer Badge / Discount Ribbon -->
                        <div class="absolute top-2 left-2 z-20 flex flex-col gap-1 items-start">
                            @if($offer->badge_text)
                                <span class="px-2 py-0.5 rounded-full bg-[#D5A52B] text-white text-[9px] font-bold uppercase tracking-wider shadow">
                                    {{ $offer->badge_text }}
                                </span>
                            @endif
                            <span class="px-1.5 py-0.5 rounded-md bg-[#174D35] text-white text-[8px] font-bold uppercase tracking-wider shadow">
                                <span x-text="`${discountPercent}% OFF`"></span>
                            </span>
                        </div>

                        <!-- Wishlist Button -->
                        <div class="absolute top-2 right-2 z-20">
                            <button type="button" 
                                    @click.prevent="toggleWishlist()" 
                                    :disabled="wishlistLoading"
                                    class="w-7 h-7 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-md shadow-sm border cursor-pointer"
                                    :class="inWishlist ? 'bg-red-50 text-red-500 border-red-300' : 'bg-white/90 text-[#5C6658] border-[#E5D5A5] hover:text-red-500 hover:border-red-300'"
                                    :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'scale-110': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Product Thumbnail Image -->
                        @php
                            $imgUrl = $product->primaryImage?->url ?? $product->image_url ?? asset('images/products/placeholder.svg');
                            $isPlaceholder = str_contains($imgUrl, 'placeholder');
                        @endphp
                        <a href="{{ route('site.product.show', $product->slug) }}" class="block relative w-full h-36 sm:h-40 bg-[#EEF3ED] border-b border-[#E5D5A5]/60 overflow-hidden">
                            <img src="{{ $imgUrl }}" 
                                 alt="{{ $product->display_name }}" 
                                 loading="lazy" 
                                 class="w-full h-full {{ $isPlaceholder ? 'object-contain p-3' : 'object-cover object-center' }} group-hover:scale-105 transition-transform duration-500">

                            <!-- Out of Stock Ribbon if applicable -->
                            @if(!$product->in_stock)
                                <div class="out-of-stock-ribbon">{{ __('Out of Stock') }}</div>
                            @endif
                        </a>

                        <!-- Card Content Body -->
                        <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2 bg-white">
                            
                            <div>
                                <!-- Category -->
                                <span class="text-[9px] font-heading uppercase tracking-widest text-[#174D35] font-semibold block">
                                    {{ $product->category?->display_name ?? $product->category?->name ?? __('Natural') }}
                                </span>

                                <!-- Product Title -->
                                <h3 class="font-heading text-xs sm:text-[13px] font-bold text-[#292D27] mt-0.5 group-hover:text-[#174D35] transition line-clamp-2 leading-snug">
                                    <a href="{{ route('site.product.show', $product->slug) }}">
                                        {{ $product->display_name }}
                                    </a>
                                </h3>

                                <!-- Offer Title / Highlights -->
                                @if($offer->display_title)
                                    <div class="text-[10px] text-[#B28A36] font-semibold mt-0.5 line-clamp-1">
                                        {{ $offer->display_title }}
                                    </div>
                                @endif

                                <!-- Variants (if more than 1) -->
                                @if($product->variants->count() > 1)
                                    <div class="mt-1.5 flex flex-wrap gap-1">
                                        <template x-for="v in variants" :key="v.id">
                                            <button type="button" 
                                                    @click="setVariant(v)" 
                                                    :class="selectedVariant && selectedVariant.id === v.id ? 'border-[#174D35] bg-[#174D35] text-white font-bold shadow-xs' : 'border-[#E5D5A5] bg-[#EEF3ED] text-[#292D27] hover:border-[#174D35]'"
                                                    class="px-2 py-0.5 rounded text-[9px] sm:text-[10px] border transition cursor-pointer" 
                                                    x-text="v.display_label || v.label">
                                            </button>
                                        </template>
                                    </div>
                                @endif
                            </div>

                            <!-- Price and Details Link Row -->
                            <div class="pt-2 border-t border-[#E5D5A5]/60 space-y-1.5">
                                <div class="flex items-center justify-between gap-1.5">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 leading-tight flex-wrap">
                                            <span class="font-bold text-sm sm:text-base text-[#174D35] font-mono" x-text="`₹${currentPrice}`"></span>
                                            <span class="text-[10px] sm:text-[11px] text-[#8F998A] line-through font-mono" x-text="`₹${currentComparePrice}`"></span>
                                            <span class="text-[8px] font-bold font-mono text-emerald-800 bg-emerald-50 border border-emerald-300 px-1 py-0.2 rounded" x-text="`Save ₹${savingsAmount}`"></span>
                                        </div>
                                    </div>

                                    <a href="{{ route('site.product.show', $product->slug) }}" 
                                       class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-[#174D35] hover:text-[#376B48] transition inline-flex items-center gap-0.5 group/details py-0.5 shrink-0"
                                       title="{{ __('Details') }}">
                                        <span>{{ __('Details') }}</span>
                                        <svg class="w-3 h-3 transition-transform group-hover/details:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>

                                <!-- Quantity and Add to Cart Section -->
                                @if($product->in_stock)
                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-1.5">
                                            <!-- Quantity Stepper -->
                                            <div class="flex items-center border border-[#E5D5A5] rounded-lg bg-[#EEF3ED] overflow-hidden shrink-0 h-8">
                                                <button type="button" 
                                                        @click.stop.prevent="decrement()" 
                                                        :disabled="!isAvailable || quantity <= 1"
                                                        class="w-6.5 h-full flex items-center justify-center text-[#174D35] hover:bg-[#E2ECE1] disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer"
                                                        title="{{ __('Decrease Quantity') }}">
                                                    &minus;
                                                </button>
                                                <input type="number" 
                                                       x-model.number="quantity"
                                                       @change="validateQty()"
                                                       @blur="validateQty()"
                                                       @click.stop
                                                       min="1" 
                                                       :max="maxStock"
                                                       :disabled="!isAvailable"
                                                       class="w-7 h-full text-center text-xs font-mono font-bold text-[#292D27] bg-transparent border-0 focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none select-none">
                                                <button type="button" 
                                                        @click.stop.prevent="increment()" 
                                                        :disabled="!isAvailable || quantity >= maxStock"
                                                        class="w-6.5 h-full flex items-center justify-center text-[#174D35] hover:bg-[#E2ECE1] disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer"
                                                        title="{{ __('Increase Quantity') }}">
                                                    &#43;
                                                </button>
                                            </div>

                                            <!-- Add to Cart Button -->
                                            <button type="button" 
                                                    @click.stop.prevent="addToCart()" 
                                                    :disabled="!isAvailable || adding"
                                                    class="flex-1 min-w-0 h-8 px-2 rounded-lg text-[11px] font-semibold uppercase tracking-wider flex items-center justify-center gap-1.5 transition shadow-xs"
                                                    :class="isAvailable 
                                                        ? 'border border-[#174D35] bg-white text-[#174D35] hover:bg-[#EEF3ED] cursor-pointer active:scale-98' 
                                                        : 'bg-neutral-100 border border-neutral-300 text-neutral-400 cursor-not-allowed opacity-60'">
                                                
                                                <!-- Spinner while adding -->
                                                <svg x-show="adding" class="animate-spin h-3.5 w-3.5 text-[#174D35] shrink-0" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                                </svg>

                                                <!-- Cart icon -->
                                                <svg x-show="!adding" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                </svg>

                                                <span class="truncate" x-text="adding ? '{{ __('Adding...') }}' : (isAvailable ? '{{ __('Add Cart') }}' : '{{ __('Out of Stock') }}')"></span>
                                            </button>
                                        </div>

                                        <!-- Buy Now Button -->
                                        <button type="button" 
                                                x-show="isAvailable"
                                                @click.stop.prevent="buyNow()" 
                                                :disabled="!isAvailable || buying"
                                                class="w-full h-8 px-2.5 rounded-lg text-[11px] font-bold uppercase tracking-wider flex items-center justify-center gap-1.5 transition shadow-xs btn-gold cursor-pointer text-white active:scale-98"
                                                title="{{ __('Buy Now') }}">
                                            
                                            <!-- Spinner while buying -->
                                            <svg x-show="buying" class="animate-spin h-3.5 w-3.5 text-white shrink-0" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>

                                            <!-- Buy icon -->
                                            <svg x-show="!buying" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>

                                            <span class="truncate" x-text="buying ? '{{ __('Wait...') }}' : '{{ __('Buy Now') }}'"></span>
                                        </button>
                                    </div>
                                @else
                                    <button type="button" disabled class="w-full h-8 px-3 rounded-lg text-[11px] font-bold bg-neutral-100 text-neutral-400 border border-neutral-300 cursor-not-allowed">
                                        {{ __('Currently Out of Stock') }}
                                    </button>
                                @endif

                                <!-- Expiry hint if set -->
                                @if($offer->expires_at)
                                    <div class="text-[9px] text-[#5C6658] text-center font-mono pt-0.5">
                                        {{ __('Valid until :date', ['date' => $offer->expires_at->format('d M Y')]) }}
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($offers->hasPages())
                <div class="mt-10 pt-6 border-t border-[#E5D5A5] flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-[#5C6658]">
                        {{ __('Showing') }} <span class="font-bold text-[#174D35]">{{ $offers->firstItem() }}</span> - <span class="font-bold text-[#174D35]">{{ $offers->lastItem() }}</span> {{ __('of') }} <span class="font-bold text-[#174D35]">{{ $offers->total() }}</span> {{ __('deals') }}
                    </div>
                    <div>
                        {{ $offers->links('global.components.pagination') }}
                    </div>
                </div>
            @else
                <div class="mt-10 pt-6 border-t border-[#E5D5A5]/60 text-center text-xs text-[#5C6658]">
                    {{ __('Showing all :count available deals', ['count' => $offers->total()]) }}
                </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="glass-card rounded-3xl p-12 text-center max-w-xl mx-auto border border-gold-500/20 my-10">
                <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-400 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-heading font-bold gold-gradient-text">{{ __('No Active Offers Found') }}</h3>
                <p class="text-xs text-dark-muted mt-2">
                    {{ __('There are currently no special discount campaigns matching your criteria. Check back soon for festive and seasonal harvest deals!') }}
                </p>
                <div class="mt-6 flex items-center justify-center gap-3">
                    <a href="{{ route('site.products.index') }}" class="btn-gold px-5 py-2 text-xs font-bold rounded-xl shadow-gold-sm">
                        {{ __('Browse All Products') }}
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
