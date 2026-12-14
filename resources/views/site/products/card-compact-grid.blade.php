@props(['product'])

@php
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

<article class="compact-grid-card group relative flex flex-col justify-between p-2 sm:p-2.5 rounded-xl bg-white border border-[#E5D5A5] hover:border-[#C5A04A] transition-all duration-200 shadow-sm hover:shadow-md"
         x-data="{
             adding: false,
             async addToCart(id) {
                 if (this.adding || !{{ $inStock ? 'true' : 'false' }}) return;
                 this.adding = true;
                 try {
                     if (window.addToCartAjax) {
                         const res = await window.addToCartAjax(id, 1);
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
             }
         }">

    <!-- Top: Square Product Image -->
    <a href="{{ $productUrl }}"
       class="relative z-0 w-full aspect-square rounded-lg overflow-hidden bg-[#EAE0D0] border border-[#E5D5A5]/60 block mb-2"
       title="{{ $product->display_name }}">
        <img src="{{ $imageUrl }}"
             alt="{{ $imageAlt }}"
             width="150"
             height="150"
             loading="lazy"
             data-match-bg
             onload="window.gglMatchImgBg && window.gglMatchImgBg(this)"
             class="relative z-10 w-full h-full object-contain transition-transform duration-300 group-hover:scale-105 {{ !$inStock ? 'grayscale contrast-75 opacity-60' : '' }}">
        
        @if(!$inStock)
            <span class="absolute top-1 right-1 z-10 bg-black/80 text-neutral-300 text-[8px] sm:text-[9px] px-1.5 py-0.5 rounded font-mono font-bold uppercase tracking-wider border border-neutral-700">
                {{ __('Sold Out') }}
            </span>
        @endif
    </a>

    <!-- Middle: Product Name & Price -->
    <div class="flex-1 flex flex-col justify-between min-w-0 mb-2">
        <h4 class="font-heading font-medium text-[11px] sm:text-xs text-[#292D27] group-hover:text-[#174D35] transition-colors line-clamp-2 leading-tight min-h-[2rem]"
            title="{{ $product->display_name }}">
            <a href="{{ $productUrl }}">
                {{ $product->display_name }}
            </a>
        </h4>

        <div class="mt-1 flex items-baseline gap-1.5 flex-wrap">
            <span class="font-mono font-bold text-xs sm:text-sm text-[#174D35]">
                ₹{{ number_format($price, 2) }}
            </span>

            @if($hasDiscount)
                <span class="font-mono text-[9px] sm:text-[10px] text-[#8F998A] line-through">
                    ₹{{ number_format($mrp, 2) }}
                </span>
            @endif
        </div>
    </div>

    <!-- Bottom: Compact Forest Green Add Cart Button -->
    <div class="mt-auto">
        @if($inStock)
            <button type="button"
                    @click.stop.prevent="addToCart({{ $variantId }})"
                    :disabled="adding"
                    class="w-full py-1.5 px-2 rounded-lg bg-[#174D35] hover:bg-[#376B48] text-white font-bold text-[10px] sm:text-[11px] transition-all duration-200 shadow-sm flex items-center justify-center gap-1 active:scale-95 disabled:opacity-50 cursor-pointer">
                <template x-if="!adding">
                    <span class="flex items-center gap-1">
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="tracking-tight">{{ __('Add Cart') }}</span>
                    </span>
                </template>
                <template x-if="adding">
                    <span class="flex items-center gap-1">
                        <svg class="animate-spin w-3 h-3 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </span>
                </template>
            </button>
        @else
            <button type="button"
                    disabled
                    class="w-full py-1.5 px-1 rounded-lg bg-neutral-100 text-neutral-400 border border-neutral-300 font-semibold text-[9px] cursor-not-allowed uppercase tracking-wider text-center">
                {{ __('Sold Out') }}
            </button>
        @endif
    </div>

</article>
