@extends('site.layouts.app', ['title' => $product->meta_title ?? $product->name . ' - Golden Green Leaf'])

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
        if (!this.selectedVariant || this.selectedVariant.stock <= 0) return;
        await window.addToCartAjax(this.selectedVariant.id, this.quantity);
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
    <nav class="flex items-center gap-2 text-xs text-dark-muted font-medium">
        <a href="{{ route('site.home') }}" class="hover:text-gold-300">Home</a>
        <span>&rsaquo;</span>
        <a href="{{ route('site.categories.index') }}" class="hover:text-gold-300">Categories</a>
        @if($product->category)
            <span>&rsaquo;</span>
            <a href="{{ route('site.category.show', $product->category->slug) }}" class="hover:text-gold-300">{{ $product->category->name }}</a>
        @endif
        <span>&rsaquo;</span>
        <span class="text-gold-400 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <!-- Main Product Showcase Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14">
        
        <!-- Left: Image Gallery & Zoom -->
        <div class="space-y-4">
            <!-- Main Featured Image Canvas -->
            <div class="glass-card rounded-2xl border border-gold-500/30 overflow-hidden relative w-full h-80 sm:h-[450px] bg-dark-surface/90 flex items-center justify-center p-6 group cursor-zoom-in"
                 @click="zoom = !zoom">
                <img :src="activeImage" 
                     alt="{{ $product->name }}" 
                     class="max-h-full max-w-full object-contain transition-transform duration-300"
                     :class="{ 'scale-150': zoom, 'scale-100': !zoom }">
                
                <span class="absolute bottom-3 right-3 text-[10px] text-dark-muted/80 bg-black/60 px-2 py-1 rounded border border-white/10 font-mono">
                    Click to Zoom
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
                    {{ $product->category?->name }}
                </a>
                
                <div class="flex items-center gap-2">
                    @if($product->is_best_seller)
                        <span class="discount-badge text-[10px] uppercase font-bold">Best Seller</span>
                    @endif
                    @if($product->is_new)
                        <span class="px-2 py-0.5 rounded-full bg-blue-600/80 text-white text-[10px] font-bold uppercase">New</span>
                    @endif
                </div>
            </div>

            <!-- Title & Short Description -->
            <div class="space-y-2">
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                    {{ $product->name }}
                </h1>
                <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
                    {{ $product->short_description }}
                </p>
            </div>

            <!-- Price & Stock Status Live Box -->
            <div class="glass-card p-4 rounded-xl border border-gold-500/25 flex items-center justify-between">
                <div>
                    <span class="text-xs text-dark-muted font-mono block">Transparent Direct MRP</span>
                    <div class="flex items-baseline gap-2">
                        <span class="font-heading text-3xl font-extrabold gold-gradient-text">
                            &#8377;<span x-text="selectedVariant ? parseFloat(selectedVariant.price).toFixed(2) : '{{ number_format($product->display_price, 2) }}'"></span>
                        </span>
                        <span class="text-xs text-dark-muted/80">(Inclusive of all taxes)</span>
                    </div>
                </div>

                <!-- Live Stock Badge -->
                <div>
                    <template x-if="selectedVariant && selectedVariant.stock > 0">
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                <span class="w-2 h-2 rounded-full bg-leaf-500 animate-pulse"></span>
                                In Stock
                            </span>
                            <span class="block text-[10px] text-dark-muted mt-0.5 font-mono" x-text="selectedVariant.stock + ' units left'"></span>
                        </div>
                    </template>
                    <template x-if="selectedVariant && selectedVariant.stock <= 0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                            Out of Stock
                        </span>
                    </template>
                </div>
            </div>

            <!-- Variant Selector Chips -->
            <div class="space-y-3 pt-2">
                <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">
                    Select Pack Size / Weight:
                </label>
                <div class="flex flex-wrap gap-2.5">
                    <template x-for="v in variants" :key="v.id">
                        <button type="button" 
                                @click="selectVariant(v)"
                                class="px-4 py-2 rounded-xl text-xs font-semibold border transition-all flex items-center gap-2"
                                :class="selectedVariant && selectedVariant.id === v.id 
                                    ? 'bg-gold-gradient text-black border-gold-400 shadow-gold-glow-sm scale-102 font-bold' 
                                    : 'bg-dark-surface/80 border-gold-500/30 text-white hover:border-gold-400 hover:text-gold-300'">
                            <span x-text="v.label"></span>
                            <span class="text-[10px] opacity-80" x-text="'• ₹' + parseFloat(v.price).toFixed(0)"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Quantity & Add to Cart Action -->
            <div class="pt-4 border-t border-gold-500/20 space-y-4">
                <div class="flex items-center gap-4">
                    
                    <!-- Quantity Stepper -->
                    <div class="flex items-center border border-gold-500/30 rounded-lg bg-dark-surface overflow-hidden">
                        <button type="button" @click="decrement()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                class="px-3.5 py-2.5 text-gold-400 hover:bg-gold-500/10 font-bold text-sm disabled:opacity-30 disabled:cursor-not-allowed">
                            &minus;
                        </button>
                        <span class="w-12 text-center text-xs font-mono font-bold text-white" x-text="quantity"></span>
                        <button type="button" @click="increment()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                class="px-3.5 py-2.5 text-gold-400 hover:bg-gold-500/10 font-bold text-sm disabled:opacity-30 disabled:cursor-not-allowed">
                            &#43;
                        </button>
                    </div>

                    <!-- Add to Cart Button -->
                    <button type="button" 
                            @click="addToCart()" 
                            :disabled="!selectedVariant || selectedVariant.stock <= 0"
                            class="flex-1 py-3 rounded-lg font-semibold text-xs uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-lg"
                            :class="selectedVariant && selectedVariant.stock > 0 
                                ? 'btn-green text-white cursor-pointer hover:shadow-green-glow' 
                                : 'bg-dark-surface border border-red-500/30 text-red-400 cursor-not-allowed opacity-60'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span x-text="selectedVariant && selectedVariant.stock > 0 ? 'Add to Cart' : 'Currently Out of Stock'"></span>
                    </button>

                    <!-- Wishlist Toggle Button -->
                    <button type="button" 
                            @click="toggleWishlist()" 
                            :disabled="wishlistLoading"
                            class="px-4 py-3 rounded-lg border text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md shrink-0"
                            :class="inWishlist 
                                ? 'border-red-500/40 bg-red-500/20 text-red-400 hover:bg-red-500/30' 
                                : 'border-gold-500/30 bg-dark-surface text-dark-muted hover:text-red-400 hover:border-red-400/40'"
                            :title="inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'">
                        <svg class="w-4 h-4 transition-transform" :class="{ 'scale-115 text-red-400': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="hidden sm:inline" x-text="inWishlist ? 'Wishlisted' : 'Wishlist'"></span>
                    </button>
                </div>

                <!-- Trust Points Strip -->
                <div class="grid grid-cols-2 gap-3 pt-3 text-[11px] text-dark-muted">
                    <div class="flex items-center gap-2">
                        <span class="text-leaf-400 font-bold">&#10003;</span>
                        <span>100% Authentic Pudukkottai Heritage</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-leaf-400 font-bold">&#10003;</span>
                        <span>Direct Farm Harvest &bull; No Chemical Preservatives</span>
                    </div>
                </div>
            </div>

            <!-- Product Specs Accordion / Details -->
            <div x-data="{ tab: 'description' }" class="pt-6 border-t border-gold-500/20 space-y-4">
                <div class="flex border-b border-gold-500/20 text-xs">
                    <button @click="tab = 'description'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'description' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">Description</button>
                    @if($product->ingredients)
                        <button @click="tab = 'ingredients'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'ingredients' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">Ingredients</button>
                    @endif
                    <button @click="tab = 'specifications'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition" :class="tab === 'specifications' ? 'border-gold-400 text-gold-300' : 'border-transparent text-dark-muted hover:text-white'">Details &amp; Shelf Life</button>
                </div>

                <div class="text-xs text-dark-muted leading-relaxed pt-2">
                    <div x-show="tab === 'description'" class="space-y-3">
                        <p>{{ $product->description ?? $product->short_description }}</p>
                    </div>

                    @if($product->ingredients)
                        <div x-show="tab === 'ingredients'" class="space-y-2">
                            <h4 class="text-white font-semibold">Active Composition:</h4>
                            <p>{{ $product->ingredients }}</p>
                        </div>
                    @endif

                    <div x-show="tab === 'specifications'" class="space-y-2">
                        <div class="grid grid-cols-2 gap-2 max-w-sm">
                            <span class="text-dark-muted">Shelf Life:</span>
                            <span class="text-white font-medium">{{ $product->shelf_life ?? '12 Months' }}</span>
                            @if($product->hsn_code)
                                <span class="text-dark-muted">HSN Code:</span>
                                <span class="text-white font-mono">{{ $product->hsn_code }}</span>
                            @endif
                            <span class="text-dark-muted">Origin:</span>
                            <span class="text-white font-medium">Tamil Nadu, India</span>
                            <span class="text-dark-muted">Brand Mark:</span>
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    @include('site.products.card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
