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

                    @if(request()->hasAny(['type', 'search', 'sort']))
                        <a href="{{ route('site.offers') }}" class="px-2.5 py-1.5 text-xs text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-xl bg-white hover:bg-[#EEF3ED] transition">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Offers Cards Grid -->
        @if($offers->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 perspective-1000">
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
                    class="glass-card card-3d-tilt rounded-2xl border border-gold-500/20 overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-gold-400 hover:shadow-gold-glow">
                        
                        <!-- Top Offer Badge / Discount Ribbon -->
                        <div class="absolute top-2.5 left-2.5 z-20 flex flex-col gap-1 items-start">
                            @if($offer->badge_text)
                                <span class="px-2.5 py-0.5 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 text-black text-[10px] font-extrabold uppercase tracking-wider shadow-md border border-amber-300 animate-pulse">
                                    {{ $offer->badge_text }}
                                </span>
                            @endif
                            <span class="px-2 py-0.5 rounded-md bg-emerald-500/90 text-white text-[9px] font-bold uppercase tracking-wider shadow">
                                <span x-text="`${discountPercent}% OFF`"></span>
                            </span>
                        </div>

                        <!-- Wishlist Button -->
                        <button type="button" 
                                @click.prevent="toggleWishlist()" 
                                :disabled="wishlistLoading"
                                class="absolute top-2.5 right-2.5 z-20 w-8 h-8 rounded-full bg-black/60 backdrop-blur-md border border-white/10 flex items-center justify-center text-dark-muted hover:text-red-400 transition cursor-pointer">
                            <svg class="w-4 h-4" :class="inWishlist ? 'text-red-400 fill-current' : 'text-white'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>

                        <!-- Product Thumbnail Image -->
                        <div class="relative w-full aspect-square bg-dark-bg/80 overflow-hidden">
                            <a href="{{ route('site.product.show', $product->slug) }}" class="block w-full h-full">
                                <img src="{{ $product->image_url }}" 
                                     alt="{{ $product->name }}" 
                                     loading="lazy" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>

                            <!-- Out of Stock Ribbon if applicable -->
                            @if(!$product->in_stock)
                                <div class="absolute inset-0 bg-black/70 backdrop-blur-xs flex items-center justify-center">
                                    <span class="px-3 py-1 rounded bg-red-600 text-white text-xs font-bold uppercase tracking-wider">{{ __('Out of Stock') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Card Content Body -->
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            
                            <div>
                                <!-- Category & SKU -->
                                <div class="flex items-center justify-between text-[10px] text-dark-muted font-mono uppercase tracking-wider mb-1">
                                    <span>{{ $product->category?->name ?? 'Pure Harvest' }}</span>
                                    <span>{{ $product->sku }}</span>
                                </div>

                                <!-- Product Title -->
                                <h3 class="font-heading font-bold text-sm sm:text-base text-[#174D35] group-hover:text-[#9A6B15] transition line-clamp-1">
                                    <a href="{{ route('site.product.show', $product->slug) }}">
                                        {{ $product->display_name }}
                                    </a>
                                </h3>

                                <!-- Offer Title / Highlights -->
                                <div class="text-xs text-[#9A6B15] font-semibold mt-0.5 line-clamp-1">
                                    {{ $offer->display_title }}
                                </div>

                                <!-- Price Display -->
                                <div class="mt-2.5 flex items-baseline gap-2">
                                    <span class="text-xs text-[#5C6658] line-through font-mono" x-text="`₹${currentComparePrice}`"></span>
                                    <span class="text-lg font-heading font-black text-[#174D35]" x-text="`₹${currentPrice}`"></span>
                                    <span class="text-[10px] text-emerald-800 font-bold bg-emerald-50 border border-emerald-300 px-1.5 py-0.5 rounded" x-text="`Save ₹${savingsAmount}`"></span>
                                </div>

                                <!-- Variants (if more than 1) -->
                                @if($product->variants->count() > 1)
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        <template x-for="v in variants" :key="v.id">
                                            <button type="button" 
                                                    @click="setVariant(v)" 
                                                    :class="selectedVariant && selectedVariant.id === v.id ? 'border-[#174D35] bg-[#174D35] text-white font-bold shadow-sm' : 'border-[#E5D5A5] bg-white text-[#292D27] hover:border-[#174D35] hover:bg-[#EEF3ED]'"
                                                    class="px-2 py-0.5 rounded text-[10px] border transition cursor-pointer" 
                                                    x-text="v.display_label || v.label">
                                            </button>
                                        </template>
                                    </div>
                                @endif
                            </div>

                            <!-- Quantity and Add to Cart Section -->
                            <div class="space-y-2 pt-2 border-t border-[#E5D5A5]">
                                
                                @if($product->in_stock)
                                    <div class="flex items-center gap-2">
                                        <!-- Quantity Stepper -->
                                        <div class="inline-flex items-center rounded-lg border border-[#E5D5A5] bg-[#F8F7F1]">
                                            <button type="button" @click="decrement()" class="px-2 py-1 text-xs text-[#174D35] hover:bg-[#EEF3ED] rounded-l-lg cursor-pointer font-bold">-</button>
                                            <span class="px-2 py-1 text-xs font-mono font-bold text-[#292D27] min-w-[24px] text-center" x-text="quantity"></span>
                                            <button type="button" @click="increment()" class="px-2 py-1 text-xs text-[#174D35] hover:bg-[#EEF3ED] rounded-r-lg cursor-pointer font-bold">+</button>
                                        </div>

                                        <!-- Add to Cart Button -->
                                        <button type="button" 
                                                @click="addToCart()" 
                                                :disabled="adding || !isAvailable"
                                                class="flex-1 btn-gold py-1.5 px-3 rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer shadow-gold-sm transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            <span x-text="adding ? '{{ __('Adding...') }}' : '{{ __('Add to Cart') }}'"></span>
                                        </button>
                                    </div>

                                    <!-- Buy Now Button -->
                                    <button type="button" 
                                            @click="buyNow()" 
                                            :disabled="buying || !isAvailable"
                                            class="w-full py-1.5 px-3 rounded-lg text-xs font-bold border border-[#174D35] text-[#174D35] hover:bg-[#174D35] hover:text-white transition cursor-pointer text-center">
                                        <span x-text="buying ? '{{ __('Processing...') }}' : '{{ __('Buy Now') }}'"></span>
                                    </button>
                                @else
                                    <button type="button" disabled class="w-full py-2 px-3 rounded-lg text-xs font-bold bg-dark-bg/60 text-dark-muted border border-white/5 cursor-not-allowed">
                                        {{ __('Currently Out of Stock') }}
                                    </button>
                                @endif

                                <!-- Expiry hint if set -->
                                @if($offer->expires_at)
                                    <div class="text-[10px] text-dark-muted/80 text-center font-mono pt-1">
                                        {{ __('Deal valid until :date', ['date' => $offer->expires_at->format('d M Y')]) }}
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($offers->hasPages())
                <div class="mt-10">
                    {{ $offers->links() }}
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
