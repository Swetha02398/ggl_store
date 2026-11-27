@props(['product'])

@php
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
@endphp

<div class="glass-card card-3d-tilt scroll-3d rounded-2xl border border-gold-500/20 overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-gold-400 hover:shadow-gold-glow">
    
    <!-- Out of Stock Ribbon -->
    @if(!$product->in_stock)
        <div class="out-of-stock-ribbon">Out of Stock</div>
    @elseif($product->is_best_seller)
        <div class="absolute top-3 left-3 z-10">
            <span class="discount-badge text-[10px] uppercase font-bold tracking-wider">Best Seller</span>
        </div>
    @elseif($product->is_new)
        <div class="absolute top-3 left-3 z-10">
            <span class="px-2 py-0.5 rounded-full bg-blue-600/80 text-white text-[10px] font-bold uppercase tracking-wider shadow">New</span>
        </div>
    @endif

    <!-- Wishlist Button -->
    <div x-data="{ inWishlist: {{ $isWishlisted ? 'true' : 'false' }}, loading: false }"
         @wishlist-updated.window="if ($event.detail.productId === {{ $product->id }}) inWishlist = $event.detail.in_wishlist"
         class="absolute top-3 right-3 z-20">
        <button type="button" 
                @click.stop.prevent="loading = true; window.toggleWishlist({{ $product->id }}).then(res => { if(res) inWishlist = res.in_wishlist; loading = false; })"
                :disabled="loading"
                class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-md shadow-md border"
                :class="inWishlist ? 'bg-red-500/20 text-red-500 border-red-500/40 hover:bg-red-500/30' : 'bg-black/60 text-dark-muted border-white/10 hover:text-red-400 hover:border-red-400/30'"
                :title="inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'">
            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'scale-115': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>

    <!-- Image Container with Hover Zoom -->
    <a href="{{ route('site.product.show', $product->slug) }}" class="block relative w-full h-56 bg-dark-surface/60 overflow-hidden">
        <img src="{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
             alt="{{ $product->name }}" 
             loading="lazy"
             class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-108 group-hover:rotate-0.5">
    </a>

    <!-- Product Details -->
    <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
        <div>
            <!-- Category Tag -->
            <span class="text-[10px] font-heading uppercase tracking-widest text-leaf-400 font-semibold block">
                {{ $product->category?->name ?? 'Natural' }}
            </span>

            <!-- Title -->
            <h3 class="font-heading text-sm sm:text-base font-bold text-white mt-1 group-hover:text-gold-300 transition line-clamp-2">
                <a href="{{ route('site.product.show', $product->slug) }}">
                    {{ $product->name }}
                </a>
            </h3>

            <!-- Weight / Size Variant Chips -->
            <div class="flex flex-wrap gap-1.5 mt-2.5">
                @foreach($product->variants as $variant)
                    <span class="text-[10px] px-2 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted font-medium">
                        {{ $variant->label }}
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Price & Action Bar -->
        <div class="pt-3 border-t border-gold-500/15 flex items-center justify-between">
            <div>
                <span class="text-[10px] text-dark-muted font-mono block">MRP</span>
                <span class="font-bold text-base sm:text-lg gold-gradient-text">
                    &#8377;{{ number_format($product->display_price, 2) }}
                </span>
            </div>

            <a href="{{ route('site.product.show', $product->slug) }}" 
               class="px-3.5 py-1.5 rounded-lg {{ $product->in_stock ? 'btn-gold' : 'bg-dark-surface border border-red-500/30 text-red-400 cursor-not-allowed opacity-75' }} text-xs font-semibold uppercase tracking-wider transition">
                {{ $product->in_stock ? 'View & Buy' : 'Sold Out' }}
            </a>
        </div>
    </div>

</div>
