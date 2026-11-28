@props(['product'])

@php
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
    $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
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
    validateQty() {
        if (!this.quantity || this.quantity < 1) {
            this.quantity = 1;
        } else if (this.quantity > this.maxStock) {
            this.quantity = this.maxStock;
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
@wishlist-updated.window="if ($event.detail.productId === {{ $product->id }}) inWishlist = $event.detail.in_wishlist"
class="glass-card card-3d-tilt scroll-3d rounded-2xl border border-gold-500/20 overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-gold-400 hover:shadow-gold-glow">
    
    <!-- Out of Stock Ribbon / Badges -->
    @if(!$product->in_stock)
        <div class="out-of-stock-ribbon">{{ __('Out of Stock') }}</div>
    @elseif($product->is_offer)
        <div class="absolute top-2.5 left-2.5 z-10 flex flex-col gap-1">
            <span class="px-2 py-0.5 rounded-full bg-gradient-to-r from-amber-500 to-amber-600 text-black text-[10px] font-bold uppercase tracking-wider shadow border border-amber-300">
                {{ $product->activeOffer?->badge_text ?? __('Special Offer') }}
            </span>
        </div>
    @elseif($product->is_best_seller)
        <div class="absolute top-2.5 left-2.5 z-10">
            <span class="discount-badge text-[10px] uppercase font-bold tracking-wider">{{ __('Best Seller') }}</span>
        </div>
    @elseif($product->is_new)
        <div class="absolute top-2.5 left-2.5 z-10">
            <span class="px-2 py-0.5 rounded-full bg-blue-600/80 text-white text-[10px] font-bold uppercase tracking-wider shadow">{{ __('New') }}</span>
        </div>
    @endif

    <!-- Wishlist Button -->
    <div class="absolute top-2.5 right-2.5 z-20">
        <button type="button" 
                @click.stop.prevent="toggleWishlist()"
                :disabled="wishlistLoading"
                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-md shadow-md border cursor-pointer"
                :class="inWishlist ? 'bg-red-500/20 text-red-500 border-red-500/40 hover:bg-red-500/30' : 'bg-black/60 text-dark-muted border-white/10 hover:text-red-400 hover:border-red-400/30'"
                :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transition-transform duration-200" :class="{ 'scale-115': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>

    <!-- Image Container with Hover Zoom -->
    <a href="{{ route('site.product.show', $product->slug) }}" class="block relative w-full h-44 sm:h-48 bg-dark-surface/60 overflow-hidden">
        @php
            $imgUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
            $isPlaceholder = str_contains($imgUrl, 'placeholder');
        @endphp
        <img src="{{ $imgUrl }}" 
             alt="{{ $product->display_name }}" 
             loading="lazy"
             class="w-full h-full {{ $isPlaceholder ? 'object-contain p-4' : 'object-cover object-center' }} transition-transform duration-500 group-hover:scale-105">
    </a>

    <!-- Product Details -->
    <div class="p-4 flex-1 flex flex-col justify-between space-y-2.5">
        <div>
            <!-- Category Tag -->
            <span class="text-[10px] font-heading uppercase tracking-widest text-leaf-400 font-semibold block">
                {{ $product->category?->display_name ?? __('Natural') }}
            </span>

            <!-- Title -->
            <h3 class="font-heading text-sm font-bold text-white mt-1 group-hover:text-gold-300 transition line-clamp-2">
                <a href="{{ route('site.product.show', $product->slug) }}">
                    {{ $product->display_name }}
                </a>
            </h3>

            <!-- Weight / Size Variant Chips -->
            <div class="flex flex-wrap gap-1.5 mt-2">
                @forelse($product->variants as $variant)
                    <button type="button" 
                            @click.stop.prevent="setVariant({{ Js::from($variant) }})"
                            class="text-[10px] px-2.5 py-0.5 rounded transition font-medium border cursor-pointer"
                            :class="selectedVariant && selectedVariant.id === {{ $variant->id }}
                                ? 'bg-gold-gradient text-black font-bold border-gold-400 shadow-gold-glow-sm' 
                                : 'bg-dark-surface border-gold-500/20 text-dark-muted hover:border-gold-400/40 hover:text-white'">
                        {{ $variant->display_label }}
                    </button>
                @empty
                    <span class="text-[10px] px-2 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted font-medium">{{ __('Standard') }}</span>
                @endforelse
            </div>
        </div>

        <!-- Price, Quantity Box & Add to Cart Action -->
        <div class="pt-2.5 border-t border-gold-500/15 space-y-2.5">
            
            <!-- Price and Details Link Row -->
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <template x-if="currentComparePrice">
                        <div>
                            <div class="flex items-center gap-1.5 leading-tight mb-0.5 flex-wrap">
                                <span class="text-[9px] text-dark-muted font-mono uppercase">{{ __('MRP') }}</span>
                                <span class="text-[11px] sm:text-xs text-red-400/90 line-through font-mono">
                                    &#8377;<span x-text="currentComparePrice"></span>
                                </span>
                                <span class="text-[9px] font-bold font-mono text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 px-1 py-0.2 rounded">
                                    <span x-text="discountPercent"></span>% {{ __('OFF') }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-[10px] text-amber-300 font-mono font-semibold">{{ __('Deal') }}:</span>
                                <span class="font-bold text-base sm:text-lg text-gold-300 font-mono">
                                    &#8377;<span x-text="currentPrice"></span>
                                </span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!currentComparePrice">
                        <div>
                            <span class="text-[10px] text-dark-muted font-mono block">{{ __('MRP') }}</span>
                            <span class="font-bold text-base sm:text-lg gold-gradient-text font-mono">
                                &#8377;<span x-text="currentPrice"></span>
                            </span>
                        </div>
                    </template>
                </div>

                <div class="flex items-center gap-2">
                    <template x-if="selectedVariant && selectedVariant.stock <= 0">
                        <span class="text-[10px] font-semibold text-red-400 px-2 py-0.5 rounded bg-red-500/15 border border-red-500/30">
                            {{ __('Out of Stock') }}
                        </span>
                    </template>
                    <template x-if="selectedVariant && selectedVariant.stock > 0 && selectedVariant.stock <= 5">
                        <span class="text-[10px] font-semibold text-amber-400 px-2 py-0.5 rounded bg-amber-500/15 border border-amber-500/30"
                              x-text="'{{ __('Only') }} ' + selectedVariant.stock + ' {{ __('left') }}'">
                        </span>
                    </template>

                    <a href="{{ route('site.product.show', $product->slug) }}" 
                       class="text-[11px] font-semibold uppercase tracking-wider text-gold-400 hover:text-gold-300 transition inline-flex items-center gap-1 group/details py-1"
                       title="{{ __('Details') }}">
                        <span>{{ __('Details') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform group-hover/details:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quantity Controls and Action Buttons -->
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <!-- Quantity Box (Stepper) -->
                    <div class="flex items-center border border-gold-500/30 rounded-lg bg-dark-surface overflow-hidden shrink-0 h-9">
                        <button type="button" 
                                @click.stop.prevent="decrement()" 
                                :disabled="!isAvailable || quantity <= 1"
                                class="w-7 h-full flex items-center justify-center text-gold-400 hover:bg-gold-500/15 disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-sm cursor-pointer"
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
                               class="w-8 h-full text-center text-xs font-mono font-bold text-white bg-transparent border-0 focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none select-none">
                        <button type="button" 
                                @click.stop.prevent="increment()" 
                                :disabled="!isAvailable || quantity >= maxStock"
                                class="w-7 h-full flex items-center justify-center text-gold-400 hover:bg-gold-500/15 disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-sm cursor-pointer"
                                title="{{ __('Increase Quantity') }}">
                            &#43;
                        </button>
                    </div>

                    <!-- Add to Cart Button -->
                    <button type="button"
                            @click.stop.prevent="addToCart()"
                            :disabled="!isAvailable || adding"
                            class="flex-1 min-w-0 h-9 px-2 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-1.5 transition shadow-sm"
                            :class="isAvailable 
                                ? 'border border-gold-500/40 bg-gold-500/10 text-gold-300 hover:bg-gold-500/25 hover:border-gold-400 cursor-pointer active:scale-98' 
                                : 'bg-dark-surface border border-red-500/30 text-red-400 cursor-not-allowed opacity-60'">
                        
                        <!-- Spinner while adding -->
                        <svg x-show="adding" class="animate-spin h-3.5 w-3.5 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24">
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
                        class="w-full h-9 px-3 rounded-lg text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-1.5 transition shadow-sm btn-gold cursor-pointer hover:shadow-gold-glow active:scale-98"
                        title="{{ __('Buy Now') }}">
                    
                    <!-- Spinner while buying -->
                    <svg x-show="buying" class="animate-spin h-3.5 w-3.5 text-black shrink-0" fill="none" viewBox="0 0 24 24">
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

        </div>
    </div>

</div>
