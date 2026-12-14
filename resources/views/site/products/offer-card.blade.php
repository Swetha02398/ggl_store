@props(['product', 'offer' => null, 'showExpiry' => false])

@php
    $offer = $offer ?? $product->activeOffer;
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
    $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();

    $badgeText = $offer?->getTranslatedAttribute('badge_text');
    $isFixedOffer = ($offer && $offer->type === 'fixed')
        || ($badgeText && (str_contains($badgeText, '₹') || stripos($badgeText, 'flat') !== false));

    $fallbackOriginalPrice = $offer?->original_price ?? $product->effective_compare_price ?? $product->mrp ?? $product->display_price;
    $fallbackOfferPrice = $offer?->offer_price ?? $product->display_price;
    $fallbackCalc = $offer ? $offer->computeDiscount((float) $fallbackOriginalPrice) : null;
    $fallbackDiscountPercent = $fallbackCalc['discount_percent'] ?? $product->discount_percent ?? 0;

    $cardTitle = $offer?->display_title ?: ($offer?->title ?: $product->display_name);
    $shortDesc = $offer?->display_description ?: ($offer?->description ?: $product->display_short_description);
    $imgUrl = $product->primaryImage?->url ?? $product->image_url ?? asset('images/products/placeholder.svg');
    $imgAlt = $product->primaryImage?->effective_alt ?? ($product->display_name . ' - Golden Green Leaf');
    $isPlaceholder = str_contains($imgUrl, 'placeholder');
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
        return this.selectedVariant ? parseFloat(this.selectedVariant.price).toFixed(2) : '{{ number_format((float) $fallbackOfferPrice, 2, '.', '') }}';
    },
    get currentComparePrice() {
        if (!this.selectedVariant) {
            const orig = {{ (float) $fallbackOriginalPrice }};
            const curr = {{ (float) $fallbackOfferPrice }};
            return orig > curr ? orig.toFixed(2) : null;
        }
        const comp = this.selectedVariant.effective_compare_price || this.selectedVariant.compare_price;
        if (comp && parseFloat(comp) > parseFloat(this.selectedVariant.price)) {
            return parseFloat(comp).toFixed(2);
        }
        @if($offer && (float) $offer->original_price > 0)
            const offerOrig = {{ (float) $offer->original_price }};
            if (offerOrig > parseFloat(this.selectedVariant.price)) {
                return offerOrig.toFixed(2);
            }
        @endif
        return null;
    },
    get isAvailable() {
        return this.selectedVariant ? this.selectedVariant.stock > 0 : {{ $product->in_stock ? 'true' : 'false' }};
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
        let q = parseInt(this.quantity);
        if (isNaN(q) || q < 1) {
            q = 1;
        } else if (this.maxStock && q > this.maxStock) {
            q = this.maxStock;
        }
        this.quantity = q;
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
            await (window.gglBuyNow || window.buyNowAjax)(this.selectedVariant.id, this.quantity);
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
class="offer-modern-card scroll-3d h-full rounded-[22px] bg-[#FCFBF7] border border-[#EAE2CE] shadow-[0_10px_28px_-8px_rgba(23,77,53,0.12),0_2px_8px_rgba(0,0,0,0.04)] hover:-translate-y-1.5 hover:shadow-[0_18px_36px_-10px_rgba(23,77,53,0.18)] hover:border-[#C5A04A]/70 overflow-hidden flex flex-col justify-between group relative transition-all duration-300">

    <!-- Top Image Area with Curved Organic Wave Split -->
    <div class="offer-modern-media relative w-full h-48 sm:h-52 shrink-0 overflow-hidden bg-[#F3EFE3]">
        <!-- Top-Left Badge (Dynamic per selected variant) -->
        <div x-show="!isAvailable" @if($product->in_stock) x-cloak @endif class="absolute top-3 left-3 z-20">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-600 text-white text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                {{ __('Out of Stock') }}
            </span>
        </div>
        @if($offer || $product->is_offer || $product->is_best_seller)
            <div x-show="isAvailable" @if(!$product->in_stock) x-cloak @endif class="absolute top-3 left-3 z-20 flex flex-col gap-1 items-start">
                @if($isFixedOffer)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F5C642] text-[#222B1F] text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                        <!-- Price Tag Icon -->
                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <line x1="7" y1="7" x2="7.01" y2="7"></line>
                        </svg>
                        <span>{{ $badgeText ?: __('Special Offer') }}</span>
                    </span>
                @elseif($offer || $product->is_offer)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#164A2C] text-white text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                        <!-- Discount Starburst Icon -->
                        <svg class="w-3.5 h-3.5 text-[#D8EC8B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M9 15l6-6"></path>
                            <circle cx="9.5" cy="9.5" r="0.5" fill="currentColor"></circle>
                            <circle cx="14.5" cy="14.5" r="0.5" fill="currentColor"></circle>
                        </svg>
                        <span>{{ $badgeText ?: ($fallbackDiscountPercent . '% ' . __('OFF')) }}</span>
                    </span>
                @elseif($product->is_best_seller)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#164A2C] text-white text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                        <svg class="w-3 h-3 text-[#F5C642] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm0 2h14v2H5v-2z"/>
                        </svg>
                        <span>{{ __('Best Seller') }}</span>
                    </span>
                @endif
            </div>
        @endif

        <!-- Top-Right Wishlist Heart Button -->
        <div class="absolute top-3 right-3 z-20">
            <button type="button"
                    @click.stop.prevent="toggleWishlist()"
                    :disabled="wishlistLoading"
                    class="w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 shadow-md border cursor-pointer"
                    :class="inWishlist ? 'bg-red-50 text-red-500 border-red-200' : 'bg-white/95 text-[#292D27] border-black/5 hover:text-red-500 hover:scale-105'"
                    :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'scale-110': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>
        </div>

        <!-- Product Image Link -->
        <a href="{{ route('site.product.show', $product->slug) }}" class="block relative w-full h-full bg-[#EAE0D0]">
            <img src="{{ $imgUrl }}"
                 alt="{{ $imgAlt }}"
                 loading="lazy"
                 @if(!$isPlaceholder) data-match-bg onload="window.gglMatchImgBg && window.gglMatchImgBg(this)" @endif
                 class="relative z-10 w-full h-full {{ $isPlaceholder ? 'object-contain p-5' : 'object-contain' }} transition-transform duration-500 group-hover:scale-105">
        </a>

        <!-- Organic Curved Wave Divider -->
        <div class="pointer-events-none absolute -bottom-px inset-x-0 z-10 leading-none">
            <svg viewBox="0 0 400 36" preserveAspectRatio="none" class="w-full h-7 sm:h-8 block">
                <path d="M0,10 C95,-5 215,31 325,23 C362,20 386,14 400,10 L400,36 L0,36 Z" fill="#FCFBF7"/>
            </svg>
        </div>
    </div>

    <!-- Centered Card Content Body -->
    <div class="px-4 pb-4 pt-0.5 flex-1 flex flex-col justify-between text-center bg-[#FCFBF7]">
        <div>
            <!-- Category Tag with Leaf Icon -->
            <div class="inline-flex items-center justify-center gap-1 text-[10px] font-bold uppercase tracking-[0.12em] text-[#2E6B3E]">
                <svg class="w-3 h-3 text-[#2E6B3E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
                <span>{{ $product->category?->display_name ?? $product->category?->name ?? __('Natural') }}</span>
            </div>

            <!-- Product Title (Clean Mixed-Case Modern Sans) -->
            <h3 class="mt-1 text-[15px] sm:text-base font-bold text-[#1A2A1E] group-hover:text-[#164A2C] transition leading-snug line-clamp-1" style="font-family: 'Inter', 'Poppins', 'Noto Sans Tamil', sans-serif;" title="{{ $cardTitle }}">
                <a href="{{ route('site.product.show', $product->slug) }}">
                    {{ $cardTitle }}
                </a>
            </h3>

            <!-- Concise Short Description -->
            <p class="mt-1 text-[11px] sm:text-xs text-[#647065] line-clamp-1 leading-relaxed min-h-[18px]" title="{{ $shortDesc ?? '' }}">
                {{ $shortDesc ?? '' }}
            </p>

            <!-- Weight / Pack Size Variant Pills -->
            <div class="flex flex-wrap items-center justify-center gap-1.5 mt-3 min-h-[30px]">
                @forelse($product->variants as $variant)
                    <button type="button"
                            @click.stop.prevent="setVariant({{ Js::from($variant) }})"
                            class="text-[11px] px-3 py-1 rounded-full transition font-semibold border cursor-pointer"
                            :class="selectedVariant && selectedVariant.id === {{ $variant->id }}
                                ? 'bg-[#164A2C] text-white border-[#164A2C] shadow-xs'
                                : 'bg-[#EFECE1] border-[#E4DEC9] text-[#2D382E] hover:border-[#164A2C]/50 hover:bg-[#E7E2D2]'">
                        {{ $variant->display_label }}
                    </button>
                @empty
                    <span class="text-[11px] px-3 py-1 rounded-full bg-[#164A2C] text-white font-semibold">{{ __('Standard') }}</span>
                @endforelse
            </div>
        </div>

        <!-- Bottom Pricing & Side-by-Side Actions -->
        <div class="mt-3.5 pt-2 border-t border-[#EAE2CE]/80">
            <!-- Price + Quantity Stepper Row -->
            <div class="flex items-center justify-between gap-2 px-0.5">
                <div class="flex items-baseline gap-1.5 min-w-0 flex-wrap">
                    <span class="text-base sm:text-[17px] font-extrabold text-[#143D29] tracking-tight">
                        ₹<span x-text="currentPrice"></span>
                    </span>
                    <template x-if="currentComparePrice">
                        <span class="text-xs text-[#8D968B] line-through font-medium">
                            ₹<span x-text="currentComparePrice"></span>
                        </span>
                    </template>
                </div>

                <!-- Quantity Stepper Box -->
                <div class="flex items-center border border-[#D9D0B8] rounded-xl bg-[#F2EEE2] overflow-hidden shrink-0 h-8 shadow-2xs">
                    <button type="button"
                            @click.stop.prevent="decrement()"
                            :disabled="!isAvailable || quantity <= 1"
                            class="w-7 h-full flex items-center justify-center text-[#164A2C] hover:bg-[#E5DFCE] disabled:opacity-30 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer"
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
                           class="w-7 h-full text-center text-xs font-mono font-bold text-[#1A2A1E] bg-transparent border-0 focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none select-none">
                    <button type="button"
                            @click.stop.prevent="increment()"
                            :disabled="!isAvailable || quantity >= maxStock"
                            class="w-7 h-full flex items-center justify-center text-[#164A2C] hover:bg-[#E5DFCE] disabled:opacity-30 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer"
                            title="{{ __('Increase Quantity') }}">
                        &#43;
                    </button>
                </div>
            </div>

            <!-- Subtle Stock Indicator if Out or Low Stock -->
            <div x-show="selectedVariant && selectedVariant.stock <= 5" class="mt-1 flex items-center justify-center">
                <template x-if="selectedVariant && selectedVariant.stock <= 0">
                    <span class="text-[10px] font-semibold text-red-600 px-2 py-0.5 rounded-full bg-red-50 border border-red-200">
                        {{ __('Out of Stock') }}
                    </span>
                </template>
                <template x-if="selectedVariant && selectedVariant.stock > 0 && selectedVariant.stock <= 5">
                    <span class="text-[10px] font-semibold text-amber-700 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200"
                          x-text="'{{ __('Only') }} ' + selectedVariant.stock + ' {{ __('left') }}'">
                    </span>
                </template>
            </div>

            <!-- Side-by-Side Add to Cart & Buy Now Buttons -->
            <div class="grid grid-cols-2 gap-2 mt-1.5">
                <!-- Add to Cart Button -->
                <button type="button"
                        @click.stop.prevent="addToCart()"
                        :disabled="!isAvailable || adding"
                        class="h-9 sm:h-10 px-2 rounded-xl text-[11px] sm:text-xs font-bold flex items-center justify-center gap-1.5 transition"
                        :class="isAvailable
                            ? 'border border-[#2C4C38]/40 bg-white text-[#164A2C] hover:bg-[#EEF3ED] hover:border-[#164A2C] cursor-pointer active:scale-98 shadow-2xs'
                            : 'bg-red-50 border border-red-300 text-red-700 font-bold cursor-not-allowed'">
                    <svg x-show="adding" class="animate-spin h-3.5 w-3.5 text-[#164A2C] shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <svg x-show="!adding" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="truncate" x-text="adding ? '{{ __('Adding...') }}' : (isAvailable ? '{{ __('Add to Cart') }}' : '{{ __('Out of Stock') }}')"></span>
                </button>

                <!-- Buy Now Button -->
                <button type="button"
                        @click.stop.prevent="buyNow()"
                        :disabled="!isAvailable || buying"
                        class="h-9 sm:h-10 px-2 rounded-xl text-[11px] sm:text-xs font-bold flex items-center justify-center gap-1.5 transition"
                        :class="isAvailable
                            ? 'bg-[#164A2C] hover:bg-[#103820] text-white cursor-pointer active:scale-98 shadow-sm'
                            : 'bg-neutral-200 text-neutral-400 cursor-not-allowed'">
                    <svg x-show="buying" class="animate-spin h-3.5 w-3.5 text-white shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <svg x-show="!buying" class="w-3.5 h-3.5 text-[#C5E86C] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 2L4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5z"></path>
                    </svg>
                    <span class="truncate" x-text="buying ? '{{ __('Wait...') }}' : '{{ __('Buy Now') }}'"></span>
                </button>
            </div>

            @if($showExpiry && $offer?->expires_at)
                <div class="text-[10px] text-[#647065] text-center mt-2">
                    {{ __('Valid until :date', ['date' => $offer->expires_at->format('d M Y')]) }}
                </div>
            @endif
        </div>
    </div>
</div>
