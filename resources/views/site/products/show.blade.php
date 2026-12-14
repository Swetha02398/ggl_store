@php
    $prodSeoTitle = $product->display_meta_title ?: ($product->display_name . ' | Golden Green Leaf');
    $prodRawDesc = $product->display_meta_description ?: ($product->display_short_description ?: $product->display_description);
    $prodSeoDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $prodRawDesc))), 160);
    $prodImageUrl = $product->primaryImage?->url ?? asset('images/products/placeholder.svg');
    $prodPrimaryAlt = $product->primaryImage?->effective_alt ?? ($product->display_name . ' - Golden Green Leaf');
    $isWishlisted = in_array($product->id, $wishlistProductIds ?? []);
@endphp

@extends('site.layouts.app', [
    'title' => $prodSeoTitle,
    'description' => $prodSeoDesc,
    'keywords' => $product->meta_keywords ?? null,
    'image' => $prodImageUrl,
    'canonical' => route('site.product.show', $product->slug),
    'ogType' => 'product',
])

@push('structured_data')
@php
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->display_name,
        'description' => $prodSeoDesc,
        'sku' => $product->sku,
        'image' => $product->images->isNotEmpty() ? $product->images->map->url->values()->all() : [$prodImageUrl],
        'brand' => [
            '@type' => 'Brand',
            'name' => config('brand.name', 'Golden Green Leaf'),
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('site.product.show', $product->slug),
            'priceCurrency' => 'INR',
            'price' => number_format((float) $product->display_price, 2, '.', ''),
            'availability' => $product->in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => [
                '@type' => 'Organization',
                'name' => config('brand.company', 'Sree Karkuvel Agencies'),
            ],
        ],
    ];
    if ($product->category) {
        $productSchema['category'] = $product->category->display_name;
    }

    $prodBreadcrumbs = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('site.home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => __('Categories'), 'item' => route('site.categories.index')],
    ];
    $bPos = 3;
    if ($product->category) {
        if ($product->category->parent) {
            $prodBreadcrumbs[] = ['@type' => 'ListItem', 'position' => $bPos++, 'name' => $product->category->parent->display_name, 'item' => route('site.category.show', $product->category->parent->slug)];
        }
        $prodBreadcrumbs[] = ['@type' => 'ListItem', 'position' => $bPos++, 'name' => $product->category->display_name, 'item' => route('site.category.show', $product->category->slug)];
    }
    $prodBreadcrumbs[] = ['@type' => 'ListItem', 'position' => $bPos, 'name' => $product->display_name, 'item' => route('site.product.show', $product->slug)];

    $prodBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $prodBreadcrumbs,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($prodBreadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<div x-data="{
    activeImage: '{{ $prodImageUrl }}',
    activeAlt: {{ Js::from($prodPrimaryAlt) }},
    zoom: false,
    lightboxOpen: false,
    lightboxZoom: 1,
    images: {{ Js::from($product->images->map(fn($img) => ['url' => $img->url, 'alt' => $img->effective_alt])) }},
    autoScrollTimer: null,
    isHoveringGallery: false,
    variants: {{ Js::from($product->variants) }},
    selectedVariant: null,
    quantity: 1,
    adding: false,
    buying: false,
    inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
    wishlistLoading: false,
    init() {
        const def = this.variants.find(v => v.is_default) || this.variants[0];
        this.selectedVariant = def;
        this.startAutoScroll();
    },
    startAutoScroll() {
        this.stopAutoScroll();
        if (!this.images || this.images.length <= 1) return;
        this.autoScrollTimer = setInterval(() => {
            if (!this.isHoveringGallery && !this.lightboxOpen) {
                this.nextImage();
            }
        }, 2500);
    },
    stopAutoScroll() {
        if (this.autoScrollTimer) {
            clearInterval(this.autoScrollTimer);
            this.autoScrollTimer = null;
        }
    },
    selectVariant(v) {
        this.selectedVariant = v;
        this.quantity = 1;
    },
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
    openLightbox() {
        this.lightboxOpen = true;
        this.lightboxZoom = 1;
        document.body.classList.add('overflow-hidden');
    },
    closeLightbox() {
        this.lightboxOpen = false;
        this.lightboxZoom = 1;
        document.body.classList.remove('overflow-hidden');
    },
    zoomIn() {
        if (this.lightboxZoom < 3) this.lightboxZoom = +(this.lightboxZoom + 0.5).toFixed(1);
    },
    zoomOut() {
        if (this.lightboxZoom > 1) this.lightboxZoom = +(this.lightboxZoom - 0.5).toFixed(1);
    },
    resetZoom() {
        this.lightboxZoom = 1;
    },
    toggleZoom() {
        this.lightboxZoom = this.lightboxZoom === 1 ? 1.75 : 1;
    },
    nextImage() {
        if (!this.images || !this.images.length) return;
        const idx = this.images.findIndex(img => img.url === this.activeImage);
        const next = (idx + 1) % this.images.length;
        this.activeImage = this.images[next].url;
        this.activeAlt = this.images[next].alt || this.activeAlt;
    },
    prevImage() {
        if (!this.images || !this.images.length) return;
        const idx = this.images.findIndex(img => img.url === this.activeImage);
        const prev = (idx - 1 + this.images.length) % this.images.length;
        this.activeImage = this.images[prev].url;
        this.activeAlt = this.images[prev].alt || this.activeAlt;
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
@keydown.escape.window="closeLightbox()"
@wishlist-updated.window="if ($event.detail.productId === {{ $product->id }}) inWishlist = $event.detail.in_wishlist" 
class="container mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8 sm:pb-10 space-y-8 sm:space-y-10">

    <div>
        @php
            $breadcrumbItems = [
                ['label' => __('Categories'), 'url' => route('site.categories.index')],
            ];
            if ($product->category) {
                $breadcrumbItems[] = [
                    'label' => $product->category->display_name,
                    'url' => route('site.category.show', $product->category->slug),
                ];
            }
            $breadcrumbItems[] = ['label' => $product->display_name];
        @endphp

        @include('site.components.breadcrumb', [
            'items' => $breadcrumbItems,
        ])

        <!-- Compact Product Banner (Matching Shop Page) -->
        @include('site.components.page-banner', [
            'eyebrow' => $product->category?->display_name ?? __('Natural Product'),
            'title' => $product->display_name,
            'subtitle' => $product->display_short_description ?: __('All items are 100% natural, direct farm-harvested, and priced purely under transparent fair pricing.'),
            'badge' => __('100% Natural'),
            'badgeSub' => __('Direct Farm Harvest'),
        ])
    </div>

    <!-- Main Product Showcase Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">
        
        <!-- Left: Image Gallery & Enlarged Viewer -->
        <div class="space-y-4" @mouseenter="isHoveringGallery = true" @mouseleave="isHoveringGallery = false">
            <!-- Main Featured Image Canvas -->
            <div class="bg-[#EAE0D0] dark:bg-dark-surface/90 rounded-2xl border border-[#E5D5A5] shadow-sm overflow-hidden relative w-full h-[400px] sm:h-[480px] lg:h-[520px] flex items-center justify-center group cursor-zoom-in transition-[background] duration-300"
                 @click="openLightbox()">
                <img :src="activeImage" 
                     alt="{{ $prodPrimaryAlt }}"
                     :alt="activeAlt"
                     data-match-bg
                     onload="window.gglMatchImgBg && window.gglMatchImgBg(this)"
                     class="relative z-10 w-full h-full object-contain transition-transform duration-300 group-hover:scale-105 select-none">

                <!-- Prev / Next Arrows when multiple images exist -->
                <button type="button"
                        x-show="images.length > 1"
                        @click.stop="prevImage(); startAutoScroll()"
                        aria-label="{{ __('Previous Image') }}"
                        class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#E5D5A5] shadow-sm items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button"
                        x-show="images.length > 1"
                        @click.stop="nextImage(); startAutoScroll()"
                        aria-label="{{ __('Next Image') }}"
                        class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#E5D5A5] shadow-sm items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                
                <!-- Enlarge View Pill Button -->
                <button type="button" 
                        @click.stop="openLightbox()" 
                        class="absolute bottom-3 right-3 z-20 inline-flex items-center gap-1.5 text-xs font-semibold text-[#174D35] dark:text-gold-300 bg-white/95 dark:bg-black/70 px-3 py-1.5 rounded-lg border border-[#E5D5A5] dark:border-white/15 shadow-sm hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                    </svg>
                    <span>{{ __('Enlarge View') }}</span>
                </button>
            </div>

            <!-- Thumbnails Carousel / Strip -->
            @if($product->images->count() > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                        <button type="button" 
                                @click="activeImage = '{{ $img->url }}'; activeAlt = {{ Js::from($img->effective_alt) }}; startAutoScroll()"
                                class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-white p-1 border transition-all shrink-0 cursor-pointer"
                                :class="activeImage === '{{ $img->url }}' ? 'border-[#174D35] ring-2 ring-[#174D35]/30 shadow-md' : 'border-[#E5D5A5] opacity-75 hover:opacity-100 hover:border-[#174D35]'">
                            <img src="{{ $img->url }}" alt="{{ $img->effective_alt }}" class="w-full h-full object-contain rounded-lg">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Product Information & Live Variant Selector -->
        <div class="space-y-6">
            
            <!-- Category and Badges -->
            <div class="flex items-center justify-between">
                <a href="{{ route('site.category.show', $product->category->slug) }}" class="text-xs uppercase font-heading tracking-widest text-[#B28A36] dark:text-leaf-400 font-bold hover:underline">
                    {{ $product->category?->display_name }}
                </a>
                
                <div class="flex items-center gap-2">
                    @if($product->is_best_seller)
                        <span class="discount-badge text-[10px] uppercase font-bold">{{ __('Best Seller') }}</span>
                    @endif
                    @if($product->is_new)
                        <span class="px-2 py-0.5 rounded-full bg-[#174D35] text-white text-[10px] font-bold uppercase tracking-wider">{{ __('New') }}</span>
                    @endif
                </div>
            </div>

            <!-- Title & Short Description -->
            <div class="space-y-2">
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#174D35] dark:text-white leading-tight">
                    {{ $product->display_name }}
                </h1>
                <p class="text-xs sm:text-sm text-[#5C6658] dark:text-dark-muted leading-relaxed">
                    {{ $product->display_short_description }}
                </p>
            </div>

            <!-- Price & Stock Status Live Box -->
            <div class="bg-white dark:bg-dark-surface/90 p-4 rounded-xl border border-[#E5D5A5] shadow-sm flex items-center justify-between">
                <div>
                    <template x-if="currentComparePrice">
                        <div>
                            <div class="flex items-center gap-2 mb-1 flex-wrap">
                                <span class="font-heading text-3xl font-extrabold text-[#174D35] font-mono">
                                    ₹<span x-text="currentPrice"></span>
                                </span>
                                <span class="text-sm text-[#8F998A] line-through font-mono">
                                    ₹<span x-text="currentComparePrice"></span>
                                </span>
                                <span class="text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-300 px-2 py-0.5 rounded-full font-mono">
                                    <span x-text="discountPercent"></span>% {{ __('OFF') }}
                                </span>
                            </div>
                            <span class="text-[11px] text-[#5C6658]">({{ __('Inclusive of all taxes') }})</span>
                        </div>
                    </template>
                    <template x-if="!currentComparePrice">
                        <div>
                            <div class="flex items-baseline gap-2">
                                <span class="font-heading text-3xl font-extrabold text-[#174D35] font-mono">
                                    ₹<span x-text="currentPrice"></span>
                                </span>
                                <span class="text-xs text-[#5C6658]">({{ __('Inclusive of all taxes') }})</span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Live Stock Badge -->
                <div>
                    <template x-if="selectedVariant && selectedVariant.stock > 0">
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-300 dark:bg-leaf-500/15 dark:text-leaf-300 dark:border-leaf-500/30">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                {{ __('In Stock') }}
                            </span>
                            <span class="block text-[10px] text-[#5C6658] dark:text-dark-muted mt-0.5 font-mono" x-text="selectedVariant.stock + ' {{ __('units left') }}'"></span>
                        </div>
                    </template>
                    <template x-if="selectedVariant && selectedVariant.stock <= 0">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/15 text-red-600 dark:text-red-300 border border-red-500/30">
                            {{ __('Out of Stock') }}
                        </span>
                    </template>
                </div>
            </div>

            <!-- Variant Selector Chips -->
            <div class="space-y-3 pt-2">
                <label class="block text-xs uppercase tracking-wider text-[#174D35] dark:text-gold-400 font-heading font-bold">
                    {{ __('Select Pack Size / Weight:') }}
                </label>
                <div class="flex flex-wrap gap-2.5">
                    <template x-for="v in variants" :key="v.id">
                        <button type="button" 
                                @click="selectVariant(v)"
                                class="px-4 py-2.5 rounded-xl text-xs font-semibold border transition-all flex items-center gap-2 cursor-pointer"
                                :class="selectedVariant && selectedVariant.id === v.id 
                                    ? 'bg-[#174D35] text-white border-[#174D35] shadow-md font-bold scale-102 dark:bg-gold-gradient dark:text-black dark:border-gold-400' 
                                    : 'bg-white text-[#292D27] border-[#E5D5A5] hover:border-[#174D35] hover:bg-[#EEF3ED] dark:bg-dark-surface/80 dark:border-gold-500/30 dark:text-white dark:hover:border-gold-400'">
                            <span x-text="v.display_label || v.label"></span>
                            <span class="text-[10px] opacity-80" x-text="'• ₹' + parseFloat(v.price).toFixed(0)"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Quantity & Add to Cart Action -->
            <div class="pt-4 border-t border-[#E5D5A5] dark:border-gold-500/20 space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                    
                    <div class="flex items-center gap-3">
                        <!-- Quantity Stepper -->
                        <div class="flex items-center border border-[#E5D5A5] rounded-lg bg-white overflow-hidden h-11 sm:h-10 shadow-sm">
                            <button type="button" @click="decrement()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition">
                                &minus;
                            </button>
                            <span class="w-12 text-center text-xs font-mono font-bold text-[#292D27]" x-text="quantity"></span>
                            <button type="button" @click="increment()" :disabled="!selectedVariant || selectedVariant.stock <= 0"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition">
                                &#43;
                            </button>
                        </div>

                        <!-- Wishlist Toggle Button -->
                        <button type="button" 
                                @click="toggleWishlist()" 
                                :disabled="wishlistLoading"
                                class="h-11 sm:h-10 px-4 rounded-lg text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-sm shrink-0 sm:order-last cursor-pointer"
                                :class="inWishlist 
                                    ? 'border-2 border-red-500 bg-red-50 text-red-600 hover:bg-red-100 shadow-sm' 
                                    : 'border-2 border-[#174D35] bg-white text-[#174D35] hover:bg-red-50 hover:text-red-600 hover:border-red-400'"
                                :style="inWishlist 
                                    ? 'background-color: #FEF2F2 !important; color: #DC2626 !important; border: 2px solid #DC2626 !important;' 
                                    : 'background-color: #FFFFFF !important; color: #174D35 !important; border: 2px solid #174D35 !important;'"
                                :title="inWishlist ? '{{ __('Remove from Wishlist') }}' : '{{ __('Add to Wishlist') }}'">
                            <svg class="w-4 h-4 transition-transform shrink-0" :class="{ 'scale-115 text-red-600': inWishlist, 'text-[#174D35]': !inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="font-bold tracking-wider" x-text="inWishlist ? '{{ __('Wishlisted') }}' : '{{ __('Wishlist') }}'"></span>
                        </button>
                    </div>

                    <!-- Add to Cart & Buy Now Buttons Row -->
                    <div class="grid grid-cols-2 gap-2.5 flex-1">
                        <!-- Add to Cart Button -->
                        <button type="button" 
                                @click="addToCart()" 
                                :disabled="!selectedVariant || selectedVariant.stock <= 0 || adding"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md whitespace-nowrap cursor-pointer active:scale-98"
                                :class="selectedVariant && selectedVariant.stock > 0 
                                    ? 'bg-[#174D35] hover:bg-[#103B29] text-white border-2 border-[#174D35] shadow-md' 
                                    : 'bg-stone-200 border-2 border-stone-300 text-stone-400 cursor-not-allowed opacity-60'"
                                :style="selectedVariant && selectedVariant.stock > 0 
                                    ? 'background-color: #174D35 !important; color: #FFFFFF !important; border: 2px solid #174D35 !important;' 
                                    : 'background-color: #E5E7EB !important; color: #9CA3AF !important; border: 2px solid #D1D5DB !important;'">
                            <svg x-show="adding" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!adding" class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span class="truncate text-white font-bold tracking-wider" x-text="adding ? '{{ __('Adding...') }}' : (selectedVariant && selectedVariant.stock > 0 ? '{{ __('Add to Cart') }}' : '{{ __('Out of Stock') }}')"></span>
                        </button>

                        <!-- Buy Now Button -->
                        <button type="button" 
                                x-show="selectedVariant && selectedVariant.stock > 0"
                                @click="buyNow()" 
                                :disabled="!selectedVariant || selectedVariant.stock <= 0 || buying"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md btn-gold cursor-pointer hover:brightness-105 active:scale-98 whitespace-nowrap !text-white"
                                style="background: linear-gradient(135deg, #D5A52B 0%, #B8861B 100%) !important; color: #FFFFFF !important; border: 2px solid #B8861B !important;"
                                title="{{ __('Buy Now') }}">
                            <svg x-show="buying" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!buying" class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span class="truncate text-white font-bold tracking-wider" x-text="buying ? '{{ __('Processing...') }}' : '{{ __('Buy Now') }}'"></span>
                        </button>
                    </div>

                </div>

                <!-- Trust Points Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 text-xs text-[#5C6658] dark:text-dark-muted">
                    <div class="flex items-center gap-2">
                        <span class="text-[#174D35] dark:text-leaf-400 font-bold">&#10003;</span>
                        <span>{{ __('100% Authentic Pudukkottai Heritage') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#174D35] dark:text-leaf-400 font-bold">&#10003;</span>
                        <span>{{ __('Direct Farm Harvest • No Chemical Preservatives') }}</span>
                    </div>
                </div>
            </div>

            <!-- Product Specs Accordion / Details -->
            <div x-data="{ tab: 'description' }" class="pt-6 border-t border-[#E5D5A5] dark:border-gold-500/20 space-y-4">
                <div class="flex border-b border-[#E5D5A5] dark:border-gold-500/20 text-xs">
                    <button @click="tab = 'description'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'description' ? 'border-[#174D35] text-[#174D35] dark:border-gold-400 dark:text-gold-300' : 'border-transparent text-[#5C6658] hover:text-[#174D35] dark:text-dark-muted dark:hover:text-white'">{{ __('Description') }}</button>
                    @if($product->ingredients || $product->ingredients_ta)
                        <button @click="tab = 'ingredients'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'ingredients' ? 'border-[#174D35] text-[#174D35] dark:border-gold-400 dark:text-gold-300' : 'border-transparent text-[#5C6658] hover:text-[#174D35] dark:text-dark-muted dark:hover:text-white'">{{ __('Ingredients') }}</button>
                    @endif
                    <button @click="tab = 'specifications'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'specifications' ? 'border-[#174D35] text-[#174D35] dark:border-gold-400 dark:text-gold-300' : 'border-transparent text-[#5C6658] hover:text-[#174D35] dark:text-dark-muted dark:hover:text-white'">{{ __('Details & Shelf Life') }}</button>
                </div>

                <div class="text-xs text-[#292D27] dark:text-dark-muted leading-relaxed pt-2">
                    <div x-show="tab === 'description'" class="space-y-3">
                        <p class="text-[#292D27] dark:text-dark-muted leading-relaxed">{{ $product->display_description ?? $product->display_short_description }}</p>
                    </div>

                    @if($product->ingredients || $product->ingredients_ta)
                        <div x-show="tab === 'ingredients'" class="space-y-2">
                            <h4 class="text-[#174D35] dark:text-white font-semibold">{{ __('Active Composition:') }}</h4>
                            <p class="text-[#292D27] dark:text-dark-muted">{{ $product->display_ingredients }}</p>
                        </div>
                    @endif

                    <div x-show="tab === 'specifications'" class="space-y-2">
                        <div class="grid grid-cols-2 gap-2 max-w-sm">
                            <span class="text-[#5C6658] dark:text-dark-muted">{{ __('Shelf Life:') }}</span>
                            <span class="text-[#292D27] dark:text-white font-medium">{{ $product->shelf_life ?? '12 Months' }}</span>
                            @if($product->hsn_code)
                                <span class="text-[#5C6658] dark:text-dark-muted">{{ __('HSN Code:') }}</span>
                                <span class="text-[#292D27] dark:text-white font-mono">{{ $product->hsn_code }}</span>
                            @endif
                            <span class="text-[#5C6658] dark:text-dark-muted">{{ __('Origin:') }}</span>
                            <span class="text-[#292D27] dark:text-white font-medium">{{ __('Tamil Nadu, India') }}</span>
                            <span class="text-[#5C6658] dark:text-dark-muted">{{ __('Brand Mark:') }}</span>
                            <span class="text-[#B28A36] dark:text-gold-300 font-semibold">{{ config('brand.trademark') }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="pt-10 border-t border-[#E5D5A5] dark:border-gold-500/20 space-y-6">
            <div class="glass-panel p-4 sm:p-5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-heading tracking-widest uppercase text-[#B28A36] dark:text-leaf-400 font-bold block">{{ __('More From This Range') }}</span>
                    <h2 class="font-heading text-xl sm:text-2xl font-bold text-[#174D35] dark:text-white mt-0.5">{{ __('Related Authentic Products') }}</h2>
                </div>
                <a href="{{ $product->category ? route('site.category.show', $product->category->slug) : route('site.products.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#174D35] hover:text-[#103B29] transition shrink-0">
                    <span>{{ __('View All') }}</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="max-w-5xl grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                @foreach($relatedProducts as $rel)
                    @include('site.products.card', ['product' => $rel])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Sticky Mobile Purchase Bar -->
    <div x-show="selectedVariant && selectedVariant.stock > 0" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="lg:hidden fixed bottom-14 inset-x-0 z-30 bg-black/95 dark:bg-black/95 light:bg-white/95 border-t border-gold-500/30 p-2.5 px-4 backdrop-blur-xl shadow-2xl flex items-center justify-between gap-3">
        <div class="min-w-0">
            <span class="text-base font-bold text-[#174D35] font-mono truncate block">
                ₹<span x-text="selectedVariant ? parseFloat(selectedVariant.price).toFixed(2) : ''"></span>
            </span>
        </div>
        <div class="flex items-center gap-2 flex-1 max-w-[240px]">
            <button type="button" @click="addToCart()" :disabled="adding" class="flex-1 py-2 px-2 rounded-lg bg-[#B28A36] hover:bg-[#8F6D26] text-white border border-[#B28A36] text-[11px] font-bold uppercase tracking-wider text-center cursor-pointer active:scale-95 transition shadow-sm">
                <span x-text="adding ? '...' : '{{ __('Add') }}'"></span>
            </button>
            <button type="button" @click="buyNow()" :disabled="buying" class="flex-1 py-2 px-2 rounded-lg btn-gold text-[11px] font-bold uppercase tracking-wider text-center cursor-pointer active:scale-95 transition shadow-gold">
                <span x-text="buying ? '...' : '{{ __('Buy Now') }}'"></span>
            </button>
        </div>
    </div>

    <!-- Full-Size Image Lightbox Modal -->
    <div x-show="lightboxOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex flex-col bg-black/90 backdrop-blur-md select-none"
         role="dialog"
         aria-modal="true">
        
        <!-- Lightbox Top Controls Bar -->
        <div class="flex items-center justify-between px-4 sm:px-6 py-3.5 border-b border-white/10 text-white shrink-0 bg-black/40">
            <div class="flex items-center gap-3 truncate pr-4">
                <span class="font-heading font-bold text-sm sm:text-base text-gold-300 truncate">{{ $product->display_name }}</span>
            </div>
            
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Zoom Controls -->
                <button type="button" @click="zoomOut()" :disabled="lightboxZoom <= 1" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed transition text-white" title="Zoom Out">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </button>
                <span class="text-xs font-mono font-bold w-12 text-center text-white" x-text="Math.round(lightboxZoom * 100) + '%'"></span>
                <button type="button" @click="zoomIn()" :disabled="lightboxZoom >= 3" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed transition text-white" title="Zoom In">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </button>
                <button type="button" @click="resetZoom()" class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-medium transition text-white" title="Reset Zoom">
                    1:1
                </button>
                
                <div class="w-px h-6 bg-white/20 mx-1"></div>
                
                <!-- Close Button -->
                <button type="button" @click="closeLightbox()" class="p-2 rounded-lg bg-red-600/80 hover:bg-red-600 text-white transition cursor-pointer" title="Close (Esc)">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Lightbox Main Canvas -->
        <div class="flex-1 relative flex items-center justify-center p-4 overflow-auto" @click.self="closeLightbox()">
            
            <!-- Left / Prev arrow if multiple images -->
            <template x-if="images && images.length > 1">
                <button type="button" @click.stop="prevImage()" class="absolute left-4 z-10 p-3 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/20 transition cursor-pointer shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
            </template>

            <!-- Enlarged Image with Click-to-Zoom Toggle -->
            <div class="transition-transform duration-200 cursor-pointer flex items-center justify-center max-w-full max-h-full"
                 :style="'transform: scale(' + lightboxZoom + '); transform-origin: center center;'"
                 @click="toggleZoom()">
                <img :src="activeImage" 
                     alt="{{ $prodPrimaryAlt }}"
                     :alt="activeAlt" 
                     class="max-h-[75vh] sm:max-h-[82vh] max-w-[88vw] object-contain rounded-lg shadow-2xl">
            </div>

            <!-- Right / Next arrow if multiple images -->
            <template x-if="images && images.length > 1">
                <button type="button" @click.stop="nextImage()" class="absolute right-4 z-10 p-3 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/20 transition cursor-pointer shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </template>
        </div>

        <!-- Lightbox Thumbnails Bottom Strip -->
        <template x-if="images && images.length > 1">
            <div class="p-3 bg-black/70 border-t border-white/10 flex items-center justify-center gap-2 overflow-x-auto shrink-0">
                <template x-for="(img, idx) in images" :key="idx">
                    <button type="button" 
                            @click="activeImage = img.url; activeAlt = img.alt || activeAlt"
                            class="w-12 h-12 rounded-lg overflow-hidden border-2 transition cursor-pointer shrink-0"
                            :class="activeImage === img.url ? 'border-gold-400 ring-2 ring-gold-400/50 scale-105' : 'border-white/20 opacity-60 hover:opacity-100'">
                        <img :src="img.url" :alt="img.alt" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>
        </template>
    </div>

</div>
@endsection
