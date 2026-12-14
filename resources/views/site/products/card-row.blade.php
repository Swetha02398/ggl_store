@props(['product'])

@php
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
    $defaultVariant = $product->defaultVariant ?? $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    $inStock = (bool) ($product->in_stock && ($defaultVariant ? $defaultVariant->stock > 0 : true));
    $productUrl = route('site.product.show', $product->slug);
    $imageUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
    $imageAlt = $product->primaryImage?->effective_alt ?? ($product->display_name . ' - Golden Green Leaf');
    $price = $defaultVariant ? (float)$defaultVariant->price : (float)$product->display_price;
    $mrp = $defaultVariant ? (float)($defaultVariant->compare_price ?? $product->mrp) : (float)$product->mrp;
    $hasDiscount = $mrp > $price;
    $variantId = $defaultVariant?->id ?? 0;
    $weightLabel = $defaultVariant ? ($defaultVariant->display_label ?? $defaultVariant->label) : null;
@endphp

<article class="product-row-compact group relative flex items-center justify-between gap-2 sm:gap-3 p-2.5 sm:p-3 rounded-xl bg-white border border-[#E5D5A5] hover:border-[#C5A04A] hover:bg-[#F8F7F1] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_16px_rgba(23,77,53,0.08)] shadow-sm"
         x-data="{
             adding: false,
             buying: false,
             quantity: 1,
             maxStock: {{ (int) ($defaultVariant?->stock ?? 99) }},
             inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
             wishlistLoading: false,
             async toggleWishlist() {
                 this.wishlistLoading = true;
                 const res = await window.toggleWishlist({{ $product->id }});
                 if (res) {
                     this.inWishlist = res.in_wishlist;
                 }
                 this.wishlistLoading = false;
             },
             increment() {
                 if (this.quantity < this.maxStock) this.quantity++;
             },
             decrement() {
                 if (this.quantity > 1) this.quantity--;
             },
             validateQty() {
                 if (isNaN(this.quantity) || this.quantity < 1) this.quantity = 1;
                 if (this.quantity > this.maxStock) this.quantity = this.maxStock;
             },
             async addToCart(id) {
                 if (this.adding || !{{ $inStock ? 'true' : 'false' }}) return;
                 this.adding = true;
                 try {
                     if (window.addToCartAjax) {
                         const res = await window.addToCartAjax(id, this.quantity);
                         if (res && res.success) {
                             const count = res.count || res.cart_count;
                             document.querySelectorAll('.cart-count-badge').forEach(b => {
                                 b.textContent = count;
                                 b.classList.remove('scale-125');
                                 void b.offsetWidth;
                                 b.classList.add('scale-125');
                                 setTimeout(() => b.classList.remove('scale-125'), 300);
                             });
                         }
                     }
                 } catch (err) {
                     console.error('Cart add error:', err);
                 } finally {
                     this.adding = false;
                 }
             },
             async buyNow(id) {
                 if (this.buying || !{{ $inStock ? 'true' : 'false' }}) return;
                 this.buying = true;
                 try {
                     if (window.gglBuyNow || window.buyNowAjax) {
                         await (window.gglBuyNow || window.buyNowAjax)(id, this.quantity);
                     }
                 } catch (err) {
                     console.error('Buy now error:', err);
                 } finally {
                     this.buying = false;
                 }
             }
         }"
         @wishlist-updated.window="if ($event.detail.productId === {{ $product->id }}) inWishlist = $event.detail.in_wishlist">

    <!-- Left: 64px x 64px Square Product Image + Wishlist Heart -->
    <div class="relative shrink-0">
        <button type="button"
                @click.stop.prevent="toggleWishlist()"
                :disabled="wishlistLoading"
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-7 h-7 rounded-full flex items-center justify-center transition-all duration-200 shadow-sm border backdrop-blur-xs cursor-pointer"
                :class="inWishlist ? 'bg-red-50/95 text-red-500 border-red-300' : 'bg-white/85 text-[#5C6658] border-[#E5D5A5] hover:text-red-500 hover:border-red-300 hover:bg-white'"
                :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'scale-110': inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>

        <a href="{{ $productUrl }}"
           class="relative z-0 w-14 h-14 sm:w-16 sm:h-16 min-w-14 sm:min-w-16 max-w-14 sm:max-w-16 min-h-14 sm:min-h-16 max-h-14 sm:max-h-16 rounded-lg overflow-hidden bg-[#F5EFE0] border border-[#E5D5A5]/60 block group/img"
           title="{{ $product->display_name }}">
            <img src="{{ $imageUrl }}"
                 alt="{{ $imageAlt }}"
                 width="64"
                 height="64"
                 loading="lazy"
                 class="w-full h-full object-contain transition-transform duration-300 group-hover/img:scale-110 {{ !$inStock ? 'grayscale contrast-75 opacity-60' : '' }}">
            
            @if(!$inStock)
                <span class="absolute inset-0 z-10 bg-black/65 backdrop-blur-[1px] flex items-center justify-center text-[9px] font-mono font-bold uppercase tracking-wider text-neutral-300 text-center px-1">
                    {{ __('Sold Out') }}
                </span>
            @endif
        </a>
    </div>

    <!-- Center: Product Info (Name & Price) -->
    <div class="flex-1 min-w-0 pr-1">
        <h4 class="font-heading font-medium text-xs sm:text-sm text-[#292D27] group-hover:text-[#174D35] transition-colors line-clamp-2 leading-snug break-words"
            title="{{ $product->display_name }}">
            <a href="{{ $productUrl }}">
                {{ $product->display_name }}
            </a>
        </h4>

        <div class="mt-1 flex items-center gap-1.5 sm:gap-2 flex-wrap">
            <span class="font-mono font-bold text-xs sm:text-sm text-[#174D35]">
                ₹{{ number_format($price, 2) }}
            </span>

            @if($hasDiscount)
                <span class="font-mono text-[10px] sm:text-xs text-[#8F998A] line-through">
                    ₹{{ number_format($mrp, 2) }}
                </span>
                @if($mrp > 0)
                    <span class="text-[9px] font-bold font-mono text-emerald-800 bg-emerald-50 border border-emerald-300 px-1 py-0.2 rounded">
                        {{ (int) round((($mrp - $price) / $mrp) * 100) }}% {{ __('OFF') }}
                    </span>
                @endif
            @endif

            @if($weightLabel)
                <span class="text-[9px] font-mono text-[#174D35] px-1.5 py-0.5 rounded bg-[#EEF3ED] border border-[#E5D5A5] hidden sm:inline-block font-semibold">
                    {{ $weightLabel }}
                </span>
            @endif
        </div>
    </div>

    <!-- Right: Quantity Stepper, Add Cart & Buy Now Buttons -->
    <div class="shrink-0 flex items-center gap-1.5 sm:gap-2">
        @if($inStock)
            <!-- Quantity Box (Stepper) -->
            <div class="flex items-center border border-[#E5D5A5] rounded-lg bg-[#EEF3ED] overflow-hidden shrink-0 h-7 shadow-xs">
                <button type="button" 
                        @click.stop.prevent="decrement()" 
                        :disabled="quantity <= 1"
                        class="w-5 h-full flex items-center justify-center text-[#174D35] hover:bg-[#E2ECE1] disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer select-none"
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
                       class="w-6 h-full text-center text-xs font-mono font-bold text-[#292D27] bg-transparent border-0 focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none select-none">
                <button type="button" 
                        @click.stop.prevent="increment()" 
                        :disabled="quantity >= maxStock"
                        class="w-5 h-full flex items-center justify-center text-[#174D35] hover:bg-[#E2ECE1] disabled:opacity-25 disabled:cursor-not-allowed transition font-bold text-xs cursor-pointer select-none"
                        title="{{ __('Increase Quantity') }}">
                    &#43;
                </button>
            </div>

            <!-- Buttons: Add Cart on top, Buy Now directly below it -->
            <div class="flex flex-col gap-1 w-[76px] sm:w-[82px] shrink-0">
                <!-- Add Cart Button -->
                <button type="button"
                        @click.stop.prevent="addToCart({{ $variantId }})"
                        :disabled="adding"
                        class="w-full px-1.5 py-0.5 h-6.5 sm:h-7 rounded-md sm:rounded-lg border border-[#174D35] bg-white hover:bg-[#EEF3ED] text-[#174D35] font-semibold text-[9px] sm:text-[10px] uppercase tracking-wider transition-all duration-200 shadow-2xs flex items-center justify-center gap-1 active:scale-95 disabled:opacity-50 cursor-pointer"
                        title="{{ __('Add Cart') }}">
                    <template x-if="!adding">
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span class="font-bold tracking-tight whitespace-nowrap">{{ __('Add Cart') }}</span>
                        </span>
                    </template>
                    <template x-if="adding">
                        <span class="flex items-center gap-1">
                            <svg class="animate-spin w-3 h-3 sm:w-3.5 sm:h-3.5 text-[#174D35] shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </span>
                    </template>
                </button>

                <!-- Buy Now Button (Directly under Add Cart) -->
                <button type="button"
                        @click.stop.prevent="buyNow({{ $variantId }})"
                        :disabled="buying"
                        class="w-full px-1.5 py-0.5 h-6 sm:h-6.5 rounded-md sm:rounded-lg bg-[#174D35] hover:bg-[#376B48] text-white font-bold text-[9px] sm:text-[10px] uppercase tracking-wider transition-all duration-200 shadow-xs hover:shadow-[0_2px_8px_rgba(23,77,53,0.3)] flex items-center justify-center gap-1 active:scale-95 disabled:opacity-50 cursor-pointer"
                        title="{{ __('Buy Now') }}">
                    <template x-if="!buying">
                        <span class="flex items-center gap-1">
                            <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <span class="font-bold tracking-tight whitespace-nowrap">{{ __('Buy Now') }}</span>
                        </span>
                    </template>
                    <template x-if="buying">
                        <span class="flex items-center gap-1">
                            <svg class="animate-spin w-2.5 h-2.5 sm:w-3 sm:h-3 text-white shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </span>
                    </template>
                </button>
            </div>
        @else
            <button type="button"
                    disabled
                    class="w-full px-2.5 sm:px-3 py-1.5 h-8 rounded-lg bg-neutral-100 text-neutral-400 border border-neutral-300 font-semibold text-[11px] cursor-not-allowed uppercase tracking-wider text-center">
                {{ __('Sold Out') }}
            </button>
        @endif
    </div>

</article>
