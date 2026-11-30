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
class="product-card card-3d-tilt scroll-3d rounded-xl border border-[#E5D5A5] bg-white overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-[#C5A04A] hover:shadow-md">
    
    <!-- Out of Stock Ribbon / Badges -->
    @if(!$product->in_stock)
        <div class="out-of-stock-ribbon">{{ __('Out of Stock') }}</div>
    @elseif($product->is_offer)
        <div class="absolute top-2 left-2 z-10 flex flex-col gap-1">
            <span class="px-2 py-0.5 rounded-full bg-[#D5A52B] text-white text-[9px] font-bold uppercase tracking-wider shadow">
                {{ $product->activeOffer?->badge_text ?? __('Special Offer') }}
            </span>
        </div>
    @elseif($product->is_best_seller)
        <div class="absolute top-2 left-2 z-10">
            <span class="discount-badge text-[9px] uppercase font-bold tracking-wider">{{ __('Best Seller') }}</span>
        </div>
    @elseif($product->is_new)
        <div class="absolute top-2 left-2 z-10">
            <span class="px-2 py-0.5 rounded-full bg-[#174D35] text-white text-[9px] font-bold uppercase tracking-wider shadow">{{ __('New') }}</span>
        </div>
    @endif

    <!-- Wishlist Button -->
    <div class="absolute top-2 right-2 z-20">
        <button type="button" 
                @click.stop.prevent="toggleWishlist()"
                :disabled="wishlistLoading"
                class="w-7 h-7 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-md shadow-sm border cursor-pointer"
                :class="inWishlist ? 'bg-red-50 text-red-500 border-red-300' : 'bg-white/90 text-[#5C6658] border-[#E5D5A5] hover:text-red-500 hover:border-red-300'"
                :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'scale-110': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>

    <!-- Image Container with Hover Zoom -->
    <a href="{{ route('site.product.show', $product->slug) }}" class="block relative w-full h-36 sm:h-40 bg-[#EEF3ED] border-b border-[#E5D5A5]/60 overflow-hidden">
        @php
            $imgUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
            $isPlaceholder = str_contains($imgUrl, 'placeholder');
        @endphp
        <img src="{{ $imgUrl }}" 
             alt="{{ $product->display_name }}" 
             loading="lazy"
             class="w-full h-full {{ $isPlaceholder ? 'object-contain p-3' : 'object-cover object-center' }} transition-transform duration-500 group-hover:scale-105">
    </a>

    <!-- Product Details -->
    <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2 bg-white">
        <div>
            <!-- Category Tag -->
            <span class="product-cat-tag text-[9px] font-heading uppercase tracking-widest text-[#174D35] font-semibold block">
                {{ $product->category?->display_name ?? __('Natural') }}
            </span>

            <!-- Title: Charcoal #292D27 -->
            <h3 class="product-title font-heading text-xs sm:text-[13px] font-bold text-[#292D27] mt-0.5 group-hover:text-[#174D35] transition line-clamp-2 leading-snug">
                <a href="{{ route('site.product.show', $product->slug) }}">
                    {{ $product->display_name }}
                </a>
            </h3>

            <!-- Weight / Size Variant Chips -->
            <div class="flex flex-wrap gap-1 mt-1.5">
                @forelse($product->variants as $variant)
                    <button type="button" 
                            @click.stop.prevent="setVariant({{ Js::from($variant) }})"
                            class="text-[9px] sm:text-[10px] px-2 py-0.5 rounded transition font-medium border cursor-pointer"
                            :class="selectedVariant && selectedVariant.id === {{ $variant->id }}
                                ? 'bg-[#174D35] text-white font-bold border-[#174D35] shadow-xs' 
                                : 'bg-[#EEF3ED] border-[#E5D5A5] text-[#292D27] hover:border-[#174D35]'">
                        {{ $variant->display_label }}
                    </button>
                @empty
                    <span class="text-[9px] px-2 py-0.5 rounded bg-[#EEF3ED] border border-[#E5D5A5] text-[#5C6658] font-medium">{{ __('Standard') }}</span>
                @endforelse
            </div>
        </div>

        <!-- Price, Quantity Box & Add to Cart Action -->
        <div class="pt-2 border-t border-[#E5D5A5]/60 space-y-2">
            
            <!-- Price and Details Link Row -->
            <div class="flex items-center justify-between gap-1.5">
                <div class="min-w-0">
                    <template x-if="currentComparePrice">
                        <div>
                            <div class="flex items-center gap-1 leading-tight mb-0.5 flex-wrap">
                                <span class="text-[8px] text-[#5C6658] font-mono uppercase">{{ __('MRP') }}</span>
                                <span class="text-[10px] sm:text-[11px] text-red-500 line-through font-mono">
                                    &#8377;<span x-text="currentComparePrice"></span>
                                </span>
                                <span class="text-[8px] font-bold font-mono text-white bg-[#D5A52B] px-1 py-0.2 rounded">
                                    <span x-text="discountPercent"></span>% {{ __('OFF') }}
                                </span>
                            </div>
                            <div class="flex items-baseline gap-1">
                                <span class="text-[9px] text-[#174D35] font-mono font-semibold">{{ __('Deal') }}:</span>
                                <span class="font-bold text-sm sm:text-base text-[#B28A36] font-mono">
                                    &#8377;<span x-text="currentPrice"></span>
                                </span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!currentComparePrice">
                        <div>
                            <span class="text-[9px] text-[#5C6658] font-mono block leading-none mb-0.5">{{ __('MRP') }}</span>
                            <span class="font-bold text-sm sm:text-base text-[#B28A36] font-mono">
                                &#8377;<span x-text="currentPrice"></span>
                            </span>
                        </div>
                    </template>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <template x-if="selectedVariant && selectedVariant.stock <= 0">
                        <span class="text-[9px] font-semibold text-red-500 px-1.5 py-0.5 rounded bg-red-50 border border-red-200">
                            {{ __('Out of Stock') }}
                        </span>
                    </template>
                    <template x-if="selectedVariant && selectedVariant.stock > 0 && selectedVariant.stock <= 5">
                        <span class="text-[9px] font-semibold text-[#D5A52B] px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200"
                              x-text="'{{ __('Only') }} ' + selectedVariant.stock + ' {{ __('left') }}'">
                        </span>
                    </template>

                    <a href="{{ route('site.product.show', $product->slug) }}" 
                       class="product-details-link text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-[#174D35] hover:text-[#376B48] transition inline-flex items-center gap-0.5 group/details py-0.5"
                       title="{{ __('Details') }}">
                        <span>{{ __('Details') }}</span>
                        <svg class="w-3 h-3 transition-transform group-hover/details:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quantity Controls and Action Buttons -->
            <div class="space-y-1.5">
                <div class="flex items-center gap-1.5">
                    <!-- Quantity Box (Stepper) -->
                    <div class="product-qty-stepper flex items-center border border-[#E5D5A5] rounded-lg bg-[#EEF3ED] overflow-hidden shrink-0 h-8">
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
                            class="product-btn-cart flex-1 min-w-0 h-8 px-2 rounded-lg text-[11px] font-semibold uppercase tracking-wider flex items-center justify-center gap-1.5 transition shadow-xs"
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

        </div>
    </div>

</div>
