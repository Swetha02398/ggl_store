@props(['product', 'badgeType' => 'best_sellers'])

@php
    $defaultVariant = $product->defaultVariant ?? $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
    $hasMultipleVariants = $product->variants->count() > 1;
    $inStock = $product->in_stock && ($defaultVariant ? $defaultVariant->stock > 0 : true);
    $productUrl = route('site.product.show', $product->slug);
    $imageUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
    $imageAlt = $product->primaryImage?->effective_alt ?? ($product->display_name . ' - Golden Green Leaf');
    $weightLabel = $defaultVariant ? ($defaultVariant->display_label ?? $defaultVariant->label) : null;
    $price = $defaultVariant ? (float)$defaultVariant->price : (float)$product->display_price;
    $mrp = $defaultVariant ? (float)($defaultVariant->compare_price ?? $product->mrp) : (float)$product->mrp;
    $hasDiscount = $mrp > $price;
@endphp

<article class="card-compact group relative flex flex-col justify-between rounded-2xl bg-white border border-[#E5D5A5] hover:border-[#C5A04A] p-2.5 sm:p-3 transition-all duration-300 shadow-sm hover:shadow-md"
         x-data="{
             adding: false,
             async addToCart() {
                 if (this.adding) return;
                 this.adding = true;
                 try {
                     const res = await window.addToCartAjax({{ $defaultVariant?->id ?? 0 }}, 1);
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
                 } finally {
                     this.adding = false;
                 }
             }
         }">

    <!-- Top: Image & Badges -->
    <div class="relative w-full overflow-hidden rounded-xl bg-white border border-[#E5D5A5]/60 aspect-[4/5] mb-2.5 sm:mb-3">
        <!-- Single Badge Top-Left -->
        <div class="absolute top-2 left-2 z-10 pointer-events-none">
            @if($badgeType === 'best_sellers')
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold font-mono uppercase tracking-wider bg-[#174D35] text-white shadow-sm">
                    {{ app()->getLocale() === 'ta' ? __('Best Seller') : 'BEST SELLER' }}
                </span>
            @elseif($badgeType === 'new')
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold font-mono uppercase tracking-wider bg-[#D5A52B] text-white shadow-sm">
                    {{ app()->getLocale() === 'ta' ? __('New') : 'NEW' }}
                </span>
            @elseif($badgeType === 'featured')
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold font-mono uppercase tracking-wider border border-[#174D35] text-[#174D35] bg-[#EEF3ED] shadow-sm">
                    {{ app()->getLocale() === 'ta' ? __('Featured') : 'FEATURED' }}
                </span>
            @endif
        </div>

        <!-- Muted Out-of-Stock Ribbon Top-Right -->
        @if(!$inStock)
            <div class="absolute top-2 right-2 z-10 pointer-events-none">
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold font-mono uppercase tracking-wider bg-neutral-800 text-white shadow">
                    {{ __('Sold Out') }}
                </span>
            </div>
        @endif

        <!-- Card Image Link -->
        <a href="{{ $productUrl }}" class="relative z-0 block w-full h-full overflow-hidden bg-[#EAE0D0]" title="{{ $product->display_name }}">
            <img src="{{ $imageUrl }}"
                 alt="{{ $imageAlt }}"
                 width="400"
                 height="500"
                 loading="lazy"
                 data-match-bg
                 onload="window.gglMatchImgBg && window.gglMatchImgBg(this)"
                 class="card-compact-img relative z-10 w-full h-full object-contain transition-transform duration-300 ease-out will-change-transform {{ !$inStock ? 'grayscale contrast-75 opacity-70' : '' }}">
        </a>
    </div>

    <!-- Middle: Product Info -->
    <div class="flex-1 flex flex-col justify-between">
        <div>
            <!-- Category Label -->
            <span class="text-[10px] sm:text-[11px] text-[#174D35] font-mono uppercase tracking-wider truncate block mb-1 font-semibold">
                {{ $product->category?->display_name ?? __('Pure Harvest') }}
            </span>

            <!-- Product Name -->
            <h3 class="font-heading font-semibold text-xs sm:text-sm text-[#292D27] group-hover:text-[#174D35] transition-colors line-clamp-2 min-h-[2rem] sm:min-h-[2.5rem] leading-snug"
                title="{{ $product->display_name }}">
                <a href="{{ $productUrl }}">
                    {{ $product->display_name }}
                </a>
            </h3>

            <!-- Weight/Size Chip -->
            <div class="mt-1 flex items-center gap-1.5 min-h-[1.25rem]">
                @if($weightLabel)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono bg-[#EEF3ED] border border-[#E5D5A5] text-[#292D27]">
                        {{ $weightLabel }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Price Section -->
        <div class="mt-2.5 pt-2 border-t border-[#E5D5A5] flex items-baseline justify-between gap-1.5 flex-wrap">
            <div class="flex items-baseline gap-1.5 flex-wrap">
                <span class="text-xs sm:text-sm font-bold font-mono text-[#174D35]">
                    ₹{{ number_format($price, 2) }}
                </span>
                @if($hasDiscount)
                    <span class="font-mono text-[10px] text-[#8F998A] line-through">
                        ₹{{ number_format($mrp, 2) }}
                    </span>
                @endif
            </div>
            @if($hasDiscount && $mrp > 0)
                <span class="text-[9px] font-bold font-mono text-emerald-800 bg-emerald-50 border border-emerald-300 px-1 py-0.5 rounded">
                    {{ (int) round((($mrp - $price) / $mrp) * 100) }}% {{ __('OFF') }}
                </span>
            @endif
        </div>

        <!-- Action Button -->
        <div class="mt-2.5">
            @if(!$inStock)
                <button type="button"
                        disabled
                        class="w-full py-2 px-2.5 rounded-xl text-[11px] sm:text-xs font-bold uppercase tracking-wider text-center bg-gray-100 border border-gray-300 text-gray-400 cursor-not-allowed">
                    {{ __('Sold Out') }}
                </button>
            @elseif($hasMultipleVariants)
                <a href="{{ $productUrl }}"
                   class="w-full py-2 px-2.5 rounded-xl text-[11px] sm:text-xs font-bold uppercase tracking-wider text-center flex items-center justify-center gap-1 transition border border-[#174D35] text-[#174D35] hover:bg-[#EEF3ED]">
                    <span>{{ __('Select Options') }}</span>
                    <svg class="w-3 h-3 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <button type="button"
                        @click.stop.prevent="addToCart()"
                        :disabled="adding"
                        class="w-full py-2 px-2.5 rounded-xl text-[11px] sm:text-xs font-bold uppercase tracking-wider text-white bg-[#174D35] hover:bg-[#376B48] flex items-center justify-center gap-1.5 shadow-sm transition active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                    <svg x-show="adding" class="animate-spin h-3.5 w-3.5 text-black shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <svg x-show="!adding" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span x-text="adding ? '...' : '{{ __('Add to Cart') }}'"></span>
                </button>
            @endif
        </div>
    </div>
</article>
