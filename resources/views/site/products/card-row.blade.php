@props(['product'])

@php
    $defaultVariant = $product->defaultVariant ?? $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    $inStock = (bool) ($product->in_stock && ($defaultVariant ? $defaultVariant->stock > 0 : true));
    $productUrl = route('site.product.show', $product->slug);
    $imageUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
    $price = $defaultVariant ? (float)$defaultVariant->price : (float)$product->display_price;
    $mrp = $defaultVariant ? (float)($defaultVariant->compare_price ?? $product->mrp) : (float)$product->mrp;
    $hasDiscount = $mrp > $price;
    $variantId = $defaultVariant?->id ?? 0;
    $weightLabel = $defaultVariant ? ($defaultVariant->display_label ?? $defaultVariant->label) : null;
@endphp

<article class="product-row-compact group relative flex items-center justify-between gap-3 p-2.5 sm:p-3 rounded-xl bg-[#191810] border border-[#D6A832]/15 hover:border-[#D6A832]/50 hover:bg-[#212015] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_16px_rgba(214,168,50,0.12)]"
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

    <!-- Left: 64px x 64px Square Product Image -->
    <a href="{{ $productUrl }}"
       class="relative w-16 h-16 min-w-16 max-w-16 min-h-16 max-h-16 rounded-lg overflow-hidden bg-black/50 border border-white/5 shrink-0 block group/img"
       title="{{ $product->display_name }}">
        <img src="{{ $imageUrl }}"
             alt="{{ $product->display_name }}"
             width="64"
             height="64"
             loading="lazy"
             class="w-full h-full object-cover transition-transform duration-300 group-hover/img:scale-110 {{ !$inStock ? 'grayscale contrast-75 opacity-60' : '' }}">
        
        @if(!$inStock)
            <span class="absolute inset-0 bg-black/65 backdrop-blur-[1px] flex items-center justify-center text-[9px] font-mono font-bold uppercase tracking-wider text-neutral-300 text-center px-1">
                {{ __('Sold Out') }}
            </span>
        @endif
    </a>

    <!-- Center: Product Info (Name & Price) -->
    <div class="flex-1 min-w-0 pr-1">
        <h4 class="font-heading font-medium text-xs sm:text-sm text-[#F5F5F5] group-hover:text-[#F2C94C] transition-colors line-clamp-2 leading-snug break-words"
            title="{{ $product->display_name }}">
            <a href="{{ $productUrl }}">
                {{ $product->display_name }}
            </a>
        </h4>

        <div class="mt-1 flex items-center gap-2 flex-wrap">
            <span class="font-mono font-bold text-xs sm:text-sm text-[#D6A832]">
                ₹{{ number_format($price, 2) }}
            </span>

            @if($hasDiscount)
                <span class="font-mono text-[10px] sm:text-xs text-dark-muted line-through opacity-75">
                    ₹{{ number_format($mrp, 2) }}
                </span>
            @endif

            @if($weightLabel)
                <span class="text-[9px] font-mono text-dark-muted px-1.5 py-0.5 rounded bg-white/5 border border-white/5 hidden sm:inline-block">
                    {{ $weightLabel }}
                </span>
            @endif
        </div>
    </div>

    <!-- Right: Compact Gold Add Cart Button -->
    <div class="shrink-0">
        @if($inStock)
            <button type="button"
                    @click.stop.prevent="addToCart({{ $variantId }})"
                    :disabled="adding"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-[#D6A832] hover:bg-[#F2C94C] text-[#080906] font-bold text-[11px] sm:text-xs transition-all duration-200 shadow-sm hover:shadow-[0_2px_10px_rgba(214,168,50,0.4)] flex items-center justify-center gap-1.5 active:scale-95 disabled:opacity-50 cursor-pointer"
                    title="{{ __('Add Cart') }}">
                <template x-if="!adding">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="font-bold tracking-tight">{{ __('Add Cart') }}</span>
                    </span>
                </template>
                <template x-if="adding">
                    <span class="flex items-center gap-1">
                        <svg class="animate-spin w-3.5 h-3.5 text-[#080906]" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </span>
                </template>
            </button>
        @else
            <button type="button"
                    disabled
                    class="px-2 sm:px-2.5 py-1.5 rounded-lg bg-neutral-800 text-neutral-400 border border-neutral-700/60 font-semibold text-[10px] cursor-not-allowed uppercase tracking-wider">
                {{ __('Sold Out') }}
            </button>
        @endif
    </div>

</article>
