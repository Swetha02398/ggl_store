@props(['offer', 'showExpiry' => false])

@php
    $comboProducts = $offer->products;
    $collageCount = max(1, min($comboProducts->count(), 3));
    $collageGridClass = match ($collageCount) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-2',
        default => 'grid-cols-3',
    };
    $comboVariantIds = $comboProducts->map(fn ($p) => ($p->variants->firstWhere('is_default', true) ?? $p->variants->first())?->id)->filter()->values();
    $leadProduct = $comboProducts->first() ?? $offer->product;
    $leadProductId = $leadProduct?->id;
    $isWishlisted = $leadProductId ? in_array($leadProductId, $wishlistProductIds ?? []) : false;
    $badgeText = $offer->display_badge_text ?? $offer->badge_text;
    $shortDesc = $offer->display_description ?: $comboProducts->pluck('display_name')->implode(' + ');
    $bannerUrl = $offer->banner_image
        ? (\Illuminate\Support\Str::startsWith($offer->banner_image, ['http://', 'https://', '/'])
            ? $offer->banner_image
            : asset('storage/' . ltrim($offer->banner_image, '/')))
        : null;
@endphp

<div x-data="{
    addingCombo: false,
    buyingCombo: false,
    quantity: 1,
    variantIds: {{ Js::from($comboVariantIds) }},
    inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
    wishlistLoading: false,
    increment() {
        if (this.quantity < 99) this.quantity++;
    },
    decrement() {
        if (this.quantity > 1) this.quantity--;
    },
    validateQty() {
        let q = parseInt(this.quantity);
        if (isNaN(q) || q < 1) q = 1;
        else if (q > 99) q = 99;
        this.quantity = q;
    },
    async addCombo() {
        if (this.addingCombo || !this.variantIds.length) return;
        this.addingCombo = true;
        try {
            for (const vid of this.variantIds) {
                await window.addToCartAjax(vid, this.quantity);
            }
        } finally {
            this.addingCombo = false;
        }
    },
    async buyNowCombo() {
        if (this.buyingCombo || !this.variantIds.length) return;
        this.buyingCombo = true;
        try {
            const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content');
            const url = window.GGL_ROUTES?.cartAdd || ((window.APP_URL || '') + '/cart/add');
            const checkoutUrl = window.GGL_ROUTES?.checkout || ((window.APP_URL || '') + '/checkout');
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({
                    buy_now: true,
                    items: this.variantIds.map(id => ({ variant_id: id, quantity: this.quantity }))
                })
            });
            const data = await res.json();
            if (data.success) {
                window.location.href = data.checkout_url || (checkoutUrl + '?buy_now=1');
            } else if (window.showToast) {
                window.showToast(data.message || 'Error processing request.', 'error');
            }
        } finally {
            this.buyingCombo = false;
        }
    },
    async toggleWishlist() {
        @if($leadProductId)
            this.wishlistLoading = true;
            const res = await window.toggleWishlist({{ $leadProductId }});
            if (res) {
                this.inWishlist = res.in_wishlist;
            }
            this.wishlistLoading = false;
        @endif
    }
}"
@if($leadProductId)
@wishlist-updated.window="if ($event.detail.productId === {{ $leadProductId }}) inWishlist = $event.detail.in_wishlist"
@endif
class="offer-modern-card scroll-3d h-full rounded-[22px] bg-[#FCFBF7] border border-[#EAE2CE] shadow-[0_10px_28px_-8px_rgba(23,77,53,0.12),0_2px_8px_rgba(0,0,0,0.04)] hover:-translate-y-1.5 hover:shadow-[0_18px_36px_-10px_rgba(23,77,53,0.18)] hover:border-[#C5A04A]/70 overflow-hidden flex flex-col justify-between group relative transition-all duration-300">

    <!-- Top Image Area (Exact Same Height & Curved Wave Split as Normal Offer Cards) -->
    <div class="offer-modern-media relative w-full h-48 sm:h-52 shrink-0 overflow-hidden bg-[#F3EFE3]">
        <!-- Top-Left Discount Badge -->
        <div class="absolute top-3 left-3 z-20 flex flex-col gap-1 items-start">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#164A2C] text-white text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide shadow-md">
                <svg class="w-3.5 h-3.5 text-[#D8EC8B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M9 15l6-6"></path>
                    <circle cx="9.5" cy="9.5" r="0.5" fill="currentColor"></circle>
                    <circle cx="14.5" cy="14.5" r="0.5" fill="currentColor"></circle>
                </svg>
                <span>{{ $badgeText ?: __('Combo Offer') }}</span>
            </span>
        </div>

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

        <!-- Combo Banner Image (or 3-Product Collage Banner) -->
        <a href="{{ route('site.combo.show', $offer->id) }}" class="block w-full h-full">
            @if($bannerUrl)
                <img src="{{ $bannerUrl }}"
                     alt="{{ $offer->display_title ?? $offer->title }}"
                     loading="lazy"
                     class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
            @else
                <div class="grid {{ $collageGridClass }} w-full h-full gap-0.5 bg-[#EAE2CE] transition-transform duration-500 group-hover:scale-105">
                    @foreach($comboProducts->take(3) as $cp)
                        <div class="relative w-full h-full overflow-hidden bg-[#F3EFE3]">
                            <img src="{{ $cp->image_url }}"
                                 alt="{{ $cp->display_name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover object-center">
                        </div>
                    @endforeach
                </div>
            @endif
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
            <!-- Combo Eyebrow Tag -->
            <div class="inline-flex items-center justify-center gap-1 text-[10px] font-bold uppercase tracking-[0.12em] text-[#2E6B3E]">
                <svg class="w-3 h-3 text-[#2E6B3E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
                <span>{{ __('COMBO OFFER') }} &middot; {{ $comboProducts->count() }} {{ __('ITEMS') }}</span>
            </div>

            <!-- Combo Title -->
            <h3 class="mt-1 text-[15px] sm:text-base font-bold text-[#1A2A1E] group-hover:text-[#164A2C] transition leading-snug line-clamp-1" style="font-family: 'Inter', 'Poppins', 'Noto Sans Tamil', sans-serif;">
                <a href="{{ route('site.combo.show', $offer->id) }}">
                    {{ $offer->display_title ?? $offer->title }}
                </a>
            </h3>

            <!-- Short Description -->
            <p class="mt-0.5 text-[11px] sm:text-xs text-[#647065] line-clamp-1 leading-relaxed min-h-[16px]" title="{{ $shortDesc }}">
                {{ $shortDesc }}
            </p>

            <!-- Small Square Product Thumbnails in One Horizontal Row -->
            <div class="grid {{ $collageGridClass }} gap-1.5 mt-2">
                @foreach($comboProducts->take(3) as $cp)
                    <a href="{{ route('site.product.show', $cp->slug) }}" class="group/item flex flex-col items-center min-w-0">
                        <div class="w-9 h-9 rounded-lg overflow-hidden border border-[#E4DEC9] bg-white shrink-0 group-hover/item:border-[#164A2C] transition shadow-2xs">
                            <img src="{{ $cp->image_url }}" alt="{{ $cp->display_name }}" class="w-full h-full object-cover">
                        </div>
                        <span class="mt-1 text-[9.5px] font-semibold text-[#2D382E] group-hover/item:text-[#164A2C] line-clamp-1 w-full text-center leading-tight" title="{{ $cp->display_name }}">
                            {{ $cp->display_name }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Bottom Pricing & Side-by-Side Actions -->
        <div class="mt-2.5 pt-2 border-t border-[#EAE2CE]/80">
            <!-- Price + Quantity Stepper Row -->
            <div class="flex items-center justify-between gap-2 px-0.5">
                <div class="flex items-baseline gap-1.5 min-w-0 flex-wrap">
                    <span class="text-base sm:text-[17px] font-extrabold text-[#143D29] tracking-tight">
                        ₹{{ number_format((float) $offer->offer_price, 2) }}
                    </span>
                    <span class="text-xs text-[#8D968B] line-through font-medium">
                        ₹{{ number_format((float) $offer->original_price, 2) }}
                    </span>
                </div>

                <!-- Quantity Stepper Box -->
                <div class="flex items-center border border-[#D9D0B8] rounded-xl bg-[#F2EEE2] overflow-hidden shrink-0 h-8 shadow-2xs">
                    <button type="button"
                            @click.stop.prevent="decrement()"
                            :disabled="!variantIds.length || quantity <= 1"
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
                           max="99"
                           :disabled="!variantIds.length"
                           class="w-7 h-full text-center text-xs font-mono font-bold text-[#1A2A1E] bg-transparent border-0 focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none select-none">
                    <button type="button"
                            @click.stop.prevent="increment()"
                            :disabled="!variantIds.length || quantity >= 99"
                            class="w-7 h-full flex items-center justify-center text-[#164A2C] hover:bg-[#E5DFCE] disabled:opacity-30 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer"
                            title="{{ __('Increase Quantity') }}">
                        &#43;
                    </button>
                </div>
            </div>

            <!-- Side-by-Side Add to Cart & Buy Now Buttons -->
            <div class="grid grid-cols-2 gap-2 mt-1.5">
                <!-- Add to Cart Button -->
                <button type="button"
                        @click.stop.prevent="addCombo()"
                        :disabled="addingCombo || !variantIds.length"
                        class="h-9 sm:h-10 px-2 rounded-xl text-[11px] sm:text-xs font-bold flex items-center justify-center gap-1.5 transition border border-[#2C4C38]/40 bg-white text-[#164A2C] hover:bg-[#EEF3ED] hover:border-[#164A2C] cursor-pointer active:scale-98 shadow-2xs disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="addingCombo" class="animate-spin h-3.5 w-3.5 text-[#164A2C] shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <svg x-show="!addingCombo" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="truncate" x-text="addingCombo ? '{{ __('Adding...') }}' : '{{ __('Add to Cart') }}'"></span>
                </button>

                <!-- Buy Now Button -->
                <button type="button"
                        @click.stop.prevent="buyNowCombo()"
                        :disabled="buyingCombo || !variantIds.length"
                        class="h-9 sm:h-10 px-2 rounded-xl text-[11px] sm:text-xs font-bold flex items-center justify-center gap-1.5 transition bg-[#164A2C] hover:bg-[#103820] text-white cursor-pointer active:scale-98 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="buyingCombo" class="animate-spin h-3.5 w-3.5 text-white shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <svg x-show="!buyingCombo" class="w-3.5 h-3.5 text-[#C5E86C] shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 2L4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5z"></path>
                    </svg>
                    <span class="truncate" x-text="buyingCombo ? '{{ __('Wait...') }}' : '{{ __('Buy Now') }}'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
