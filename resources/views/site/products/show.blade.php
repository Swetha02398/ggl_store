@extends('site.layouts.app', ['title' => ($product->display_meta_title ?? $product->display_name) . ' - Golden Green Leaf'])

@php
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
@endphp

@section('content')
<div x-data="{
    activeImage: '{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}',
    zoom: false,
    variants: {{ Js::from($product->variants) }},
    selectedVariant: null,
    quantity: 1,
    adding: false,
    buying: false,
    inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
    wishlistLoading: false,
    init() {
        const def = this.variants.find(v => v.is_default) || this.variants[0];
        this.selectedVariant = def;
    },
    selectVariant(v) {
        this.selectedVariant = v;
        this.quantity = 1;
    },
    get currentPrice() {
        return this.selectedVariant ? parseFloat(this.selectedVariant.price).toFixed(2) : '{{ number_format($product->display_price, 2) }}';
    },
    get currentComparePrice() {
        if (!this.selectedVariant) return null;
        const comp = this.selectedVariant.effective_compare_price || this.selectedVariant.compare_price;
        return (comp && parseFloat(comp) > parseFloat(this.selectedVariant.price)) ? parseFloat(comp).toFixed(2) : null;
    },
    get discountPercent() {
        if (!this.currentComparePrice) return 0;
        const comp = parseFloat(this.currentComparePrice);
        const curr = parseFloat(this.currentPrice);
        return Math.round(((comp - curr) / comp) * 100);
    },
    increment() {
        if (this.selectedVariant && this.quantity < this.selectedVariant.stock) {
            this.quantity++;
        }
    },
    decrement() {
        if (this.quantity > 1) {
            this.quantity--;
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
}" @wishlist-updated.window="if ($event.detail.productId === {{ $product->id }}) inWishlist = $event.detail.in_wishlist" class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-xs text-[#5C6658] font-medium">
        <a href="{{ route('site.home') }}" class="hover:text-[#174D35]">{{ __('Home') }}</a>
        <span>&rsaquo;</span>
        <a href="{{ route('site.categories.index') }}" class="hover:text-[#174D35]">{{ __('Categories') }}</a>
        @if($product->category)
            <span>&rsaquo;</span>
            <a href="{{ route('site.category.show', $product->category->slug) }}" class="hover:text-[#174D35]">{{ $product->category->display_name }}</a>
        @endif
        <span>&rsaquo;</span>
        <span class="text-[#174D35] font-semibold truncate max-w-xs">{{ $product->display_name }}</span>
    </nav>

    <!-- Main Product Showcase Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14">
        
        <!-- Left: Image Gallery & Zoom -->
        <div class="space-y-4">
            <!-- Main Featured Image Canvas -->
            <div class="glass-card rounded-2xl border border-gold-500/30 overflow-hidden relative w-full h-80 sm:h-[450px] bg-dark-surface/90 flex items-center justify-center p-6 group cursor-zoom-in"
                 @click="zoom = !zoom">
                <img :src="activeImage" 
                     alt="{{ $product->display_name }}" 
                     class="max-h-full max-w-full object-contain transition-transform duration-300"
                     :class="{ 'scale-150': zoom, 'scale-100': !zoom }">
                
                <span class="absolute bottom-3 right-3 text-[10px] text-dark-muted/80 bg-black/60 px-2 py-1 rounded border border-white/10 font-mono">
                    {{ __('Click to Zoom') }}
                </span>
            </div>

            <!-- Thumbnails Carousel / Strip -->
            @if($product->images->count() > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                        <button type="button" 
                                @click="activeImage = '{{ $img->url }}'"
                                class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden glass-card p-1 border transition-all shrink-0"
                                :class="activeImage === '{{ $img->url }}' ? 'border-gold-400 ring-2 ring-gold-400/40' : 'border-gold-500/20 opacity-70 hover:opacity-100'">
                            <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-full object-cover rounded-lg">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Product Information & Live Variant Selector -->
        <div class="space-y-6">
            
            <!-- Category and Badges -->
            <div class="flex items-center justify-between">
                <a href="{{ route('site.category.show', $product->category->slug) }}" class="text-xs uppercase font-heading tracking-widest text-leaf-400 font-semibold hover:underline">
                    {{ $product->category?->display_name }}
                </a>
                
                <div class="flex items-center gap-2">
                    @if($product->is_best_seller)
                        <span class="discount-badge text-[10px] uppercase font-bold">{{ __('Best Seller') }}</span>
                    @endif
                    @if($product->is_new)
                        <span class="px-2 py-0.5 rounded-full bg-blue-600/80 text-white text-[10px] font-bold uppercase">{{ __('New') }}</span>
                    @endif
                </div>
            </div>

            <!-- Title & Short Description -->
            <div class="space-y-2">
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                    {{ $product->display_name }}
                </h1>
                <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
                    {{ $product->display_short_description }}
                </p>
            </div>

            <!-- Price & Stock Status Live Box -->
            <div class="glass-card p-4 rounded-xl border border-gold-500/25 flex items-center justify-between">
                <div>
                    <template x-if="currentComparePrice">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs text-dark-muted font-mono uppercase">{{ __('Original MRP') }}:</span>
                                <span class="text-sm text-red-400 line-through font-mono">
                                    &#8377;<span x-text="currentComparePrice"></span>
                                </span>
                                <span class="text-xs font-bold text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 rounded-full font-mono">
                                    <span x-text="discountPercent"></span>% {{ __('Savings') }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-2">
                                <span class="font-heading text-3xl font-extrabold text-[#B28A36] font-mono">
                                    &#8377;<span x-text="currentPrice"></span>
                                </span>
                                <span class="text-xs text-[#B28A36] font-bold font-mono">({{ __('Special Offer Deal') }})</span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!currentComparePrice">
                        <div>
                            <span class="text-xs text-[#5C6658] font-mono block">{{ __('Transparent Direct MRP') }}</span>
                            <div class="flex items-baseline gap-2">
                                <span class="font-heading text-3xl font-extrabold text-[#B28A36] font-mono">
                                    &#8377;<span x-text="currentPrice"></span>
                                </span>
                                <span class="text-xs text-[#5C6658]">({{ __('Inclusive of all taxes') }})</span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Live Stock Badge -->
                <div>
                    <template x-if="selectedVariant && selectedVariant.stock > 0">
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                <span class="w-2 h-2 rounded-full bg-leaf-500 animate-pulse"></span>
                                {{ __('In Stock') }}
                            </span>
                            <span class="block text-[10px] text-dark-muted mt-0.5 font-mono" x-text="selectedVariant.stock + ' {{ __('units left') }}'"></span>
                        </div>
                    </template>
                    <template x-if="selectedVariant && selectedVariant.stock <= 0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                            {{ __('Out of Stock') }}
                        </span>
                    </template>
                </div>
            </div>

            <!-- Variant Selector Chips -->
            <div class="space-y-3 pt-2">
                <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">
                    {{ __('Select Pack Size / Weight:') }}
                </label>
                <div class="flex flex-wrap gap-2.5">
                    <template x-for="v in variants" :key="v.id">
                        <button type="button" 
                                @click="selectVariant(v)"
                                class="px-4 py-2 rounded-xl text-xs font-semibold border transition-all flex items-center gap-2"
                                :class="selectedVariant && selectedVariant.id === v.id 
                                    ? 'bg-gold-gradient text-black border-gold-400 shadow-gold-glow-sm scale-102 font-bold' 
                                    : 'bg-dark-surface/80 border-gold-500/30 text-white hover:border-gold-400 hover:text-gold-300'">
                            <span x-text="v.display_label || v.label"></span>
                            <span class="text-[10px] opacity-80" x-text="'• ₹' + parseFloat(v.price).toFixed(0)"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Quantity & Add to Cart Action -->
            <div class="pt-4 border-t border-gold-500/20 space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                    
                    <div class="flex items-center gap-3">
                        <!-- Quantity Stepper -->
                        <div class="flex items-center border border-[#E5D5A5] rounded-lg bg-white overflow-hidden h-11 sm:h-10 shadow-sm">
                            <button type="button" @click="decrement()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition">
                                &minus;
                            </button>
                            <span class="w-12 text-center text-xs font-mono font-bold text-[#292D27]" x-text="quantity"></span>
                            <button type="button" @click="increment()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition">
                                &#43;
                            </button>
                        </div>

                        <!-- Wishlist Toggle Button (on mobile next to stepper, on desktop at end) -->
                        <button type="button" 
                                @click="toggleWishlist()" 
                                :disabled="wishlistLoading"
                                class="h-11 sm:h-10 px-4 rounded-lg text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-sm shrink-0 sm:order-last cursor-pointer"
                                :class="inWishlist 
                                    ? 'border-2 border-red-500 bg-red-50 text-red-600 hover:bg-red-100 shadow-sm' 
                                    : 'border-2 border-[#174D35] bg-white text-[#174D35] hover:bg-red-50 hover:text-red-600 hover:border-red-400'"
                                :style="inWishlist 
                                    ? 'background-color: #FEF2F2 !important; color: #DC2626 !important; border: 2px solid #DC2626 !important;' 
                                    : 'background-color: #FFFFFF !important; color: #174D35 !important; border: 2px solid #174D35 !important;'"
                                :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
                            <svg class="w-4 h-4 transition-transform shrink-0" :class="{ 'scale-115 text-red-600': inWishlist, 'text-[#174D35]': !inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="font-bold tracking-wider" x-text="inWishlist ? '{{ __('Wishlisted') }}' : '{{ __('Wishlist') }}'"></span>
                        </button>
                    </div>

                    <!-- Add to Cart & Buy Now Buttons Row -->
                    <div class="grid grid-cols-2 gap-2.5 flex-1">
                        <!-- Add to Cart Button -->
                        <button type="button" 
                                @click="addToCart()" 
                                :disabled="!selectedVariant || selectedVariant.stock <= 0 || adding"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md whitespace-nowrap cursor-pointer active:scale-98"
                                :class="selectedVariant && selectedVariant.stock > 0 
                                    ? 'bg-[#174D35] hover:bg-[#103B29] text-white border-2 border-[#174D35] shadow-md' 
                                    : 'bg-stone-200 border-2 border-stone-300 text-stone-400 cursor-not-allowed opacity-60'"
                                :style="selectedVariant && selectedVariant.stock > 0 
                                    ? 'background-color: #174D35 !important; color: #FFFFFF !important; border: 2px solid #174D35 !important;' 
                                    : 'background-color: #E5E7EB !important; color: #9CA3AF !important; border: 2px solid #D1D5DB !important;'">
                            <svg x-show="adding" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!adding" class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span class="truncate text-white font-bold tracking-wider" x-text="adding ? '{{ __('Adding...') }}' : (selectedVariant && selectedVariant.stock > 0 ? '{{ __('Add to Cart') }}' : '{{ __('Out of Stock') }}')"></span>
                        </button>

                        <!-- Buy Now Button -->
                        <button type="button" 
                                x-show="selectedVariant && selectedVariant.stock > 0"
                                @click="buyNow()" 
                                :disabled="!selectedVariant || selectedVariant.stock <= 0 || buying"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md btn-gold cursor-pointer hover:brightness-105 active:scale-98 whitespace-nowrap !text-white"
                                style="background: linear-gradient(135deg, #D5A52B 0%, #B8861B 100%) !important; color: #FFFFFF !important; border: 2px solid #B8861B !important;"
                                title="{{ __('Buy Now') }}">
                            <svg x-show="buying" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!buying" class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span class="truncate text-white font-bold tracking-wider" x-text="buying ? '{{ __('Processing...') }}' : '{{ __('Buy Now') }}'"></span>
                        </button>
                            <svg x-show="buying" class="animate-spin h-4 w-4 text-black" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!buying" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span class="truncate" x-text="buying ? '{{ __('Processing...') }}' : '{{ __('Buy Now') }}'"></span>
                        </button>
                    </div>

                </div>

                <!-- Trust Points Strip -->
                <div class="grid grid-cols-2 gap-3 pt-3 text-[11px] text-dark-muted">
                    <div class="flex items-center gap-2">
                        <span class="text-leaf-400 font-bold">&#10003;</span>
                        <span>{{ __('100% Authentic Pudukkottai Heritage') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-leaf-400 font-bold">&#10003;</span>
                        <span>{{ __('Direct Farm Harvest • No Chemical Preservatives') }}</span>
                    </div>
                </div>
            </div>

            <!-- Product Specs Accordion / Details -->
            <div x-data="{ tab: 'description' }" class="pt-6 border-t border-gold-500/20 space-y-4">
                <div class="flex border-b border-gold-500/20 text-xs">
                    <button @click="tab = 'description'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'description' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">{{ __('Description') }}</button>
                    @if($product->ingredients || $product->ingredients_ta)
                        <button @click="tab = 'ingredients'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'ingredients' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">{{ __('Ingredients') }}</button>
                    @endif
                    <button @click="tab = 'specifications'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'specifications' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">{{ __('Details & Shelf Life') }}</button>
                </div>

                <div class="text-xs text-dark-muted leading-relaxed pt-2">
                    <div x-show="tab === 'description'" class="space-y-3">
                        <p>{{ $product->display_description ?? $product->display_short_description }}</p>
                    </div>

                    @if($product->ingredients || $product->ingredients_ta)
                        <div x-show="tab === 'ingredients'" class="space-y-2">
                            <h4 class="text-white font-semibold">{{ __('Active Composition:') }}</h4>
                            <p>{{ $product->display_ingredients }}</p>
                        </div>
                    @endif

                    <div x-show="tab === 'specifications'" class="space-y-2">
                        <div class="grid grid-cols-2 gap-2 max-w-sm">
                            <span class="text-dark-muted">{{ __('Shelf Life:') }}</span>
                            <span class="text-white font-medium">{{ $product->shelf_life ?? '12 Months' }}</span>
                            @if($product->hsn_code)
                                <span class="text-dark-muted">{{ __('HSN Code:') }}</span>
                                <span class="text-white font-mono">{{ $product->hsn_code }}</span>
                            @endif
                            <span class="text-dark-muted">{{ __('Origin:') }}</span>
                            <span class="text-white font-medium">{{ __('Tamil Nadu, India') }}</span>
                            <span class="text-dark-muted">{{ __('Brand Mark:') }}</span>
                            <span class="text-gold-300 font-semibold">{{ config('brand.trademark') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="pt-12 border-t border-gold-500/20 space-y-6">
            <div>
                <span class="text-xs font-heading tracking-widest uppercase text-leaf-400 font-semibold block">More From This Range</span>
                <h2 class="font-heading text-2xl font-bold text-white mt-1">Related Authentic Products</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5">
                @foreach($relatedProducts as $rel)
                    @include('site.products.card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Sticky Mobile Purchase Bar -->
    <div x-show="selectedVariant && selectedVariant.stock > 0" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="lg:hidden fixed bottom-14 inset-x-0 z-30 bg-black/95 dark:bg-black/95 light:bg-white/95 border-t border-gold-500/30 p-2.5 px-4 backdrop-blur-xl shadow-2xl flex items-center justify-between gap-3">
        <div class="min-w-0">
            <span class="text-[9px] text-dark-muted font-mono block uppercase leading-none">{{ __('MRP') }}</span>
            <span class="text-base font-bold gold-gradient-text font-mono truncate block">
                &#8377;<span x-text="selectedVariant ? parseFloat(selectedVariant.price).toFixed(0) : ''"></span>
            </span>
        </div>
        <div class="flex items-center gap-2 flex-1 max-w-[240px]">
            <button type="button" @click="addToCart()" :disabled="adding" class="flex-1 py-2 px-2 rounded-lg bg-[#B28A36] hover:bg-[#8F6D26] text-white border border-[#B28A36] text-[11px] font-bold uppercase tracking-wider text-center cursor-pointer active:scale-95 transition shadow-sm">
                <span x-text="adding ? '...' : '{{ __('Add') }}'"></span>
            </button>
            <button type="button" @click="buyNow()" :disabled="buying" class="flex-1 py-2 px-2 rounded-lg btn-gold text-[11px] font-bold uppercase tracking-wider text-center cursor-pointer active:scale-95 transition shadow-gold">
                <span x-text="buying ? '...' : '{{ __('Buy Now') }}'"></span>
            </button>
        </div>
    </div>

</div>
@endsection
