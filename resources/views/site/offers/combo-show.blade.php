@php
    $comboProducts = $offer->products;
    $comboVariantIds = $comboProducts->map(fn ($p) => ($p->variants->firstWhere('is_default', true) ?? $p->variants->first())?->id)->filter()->values();
    $leadProduct = $comboProducts->first() ?? $offer->product;
    $leadProductId = $leadProduct?->id;
    $isWishlisted = $leadProductId ? in_array($leadProductId, $wishlistProductIds ?? []) : false;
    $comboTitle = $offer->display_title ?? $offer->title;
    $comboDesc = $offer->display_description ?: $comboProducts->pluck('display_name')->implode(' + ');
    $badgeText = $offer->display_badge_text ?? $offer->badge_text;
    $bannerUrl = $offer->banner_image
        ? (\Illuminate\Support\Str::startsWith($offer->banner_image, ['http://', 'https://', '/'])
            ? $offer->banner_image
            : asset('storage/' . ltrim($offer->banner_image, '/')))
        : null;

    $comboItemsData = $comboProducts->values()->map(function ($cp) {
        $cpVar = $cp->variants->firstWhere('is_default', true) ?? $cp->variants->first();
        $cpImages = $cp->images
            ->sortBy(fn ($img) => [$img->is_primary ? 0 : 1, $img->sort_order ?? 999])
            ->map(function ($img) use ($cp) {
                if (empty($img->image_path)) {
                    return null;
                }
                return ['url' => $img->url, 'alt' => $cp->display_name];
            })
            ->filter()
            ->unique('url')
            ->values();

        if ($cpImages->isEmpty()) {
            $cpImages = collect([['url' => $cp->image_url, 'alt' => $cp->display_name]]);
        }

        return [
            'id' => $cp->id,
            'name' => $cp->display_name,
            'category' => $cp->category?->display_name ?? __('Natural'),
            'short_description' => $cp->display_short_description ?: $cp->display_description,
            'description' => $cp->display_description ?: $cp->display_short_description,
            'ingredients' => $cp->display_ingredients,
            'shelf_life' => $cp->shelf_life ?? '12 Months',
            'hsn_code' => $cp->hsn_code,
            'variant_label' => $cpVar?->display_label ?? __('Standard'),
            'price' => number_format((float) $cp->display_price, 2),
            'image' => $cpImages->first()['url'],
            'images' => $cpImages->all(),
            'url' => route('site.product.show', $cp->slug),
        ];
    });

    $galleryImages = collect();
    if ($bannerUrl) {
        $galleryImages->push(['url' => $bannerUrl, 'alt' => $comboTitle, 'productIndex' => 0]);
    }
    foreach ($comboProducts->values() as $idx => $cp) {
        $itemImgs = $comboItemsData[$idx]['images'] ?? [['url' => $cp->image_url, 'alt' => $cp->display_name]];
        foreach ($itemImgs as $imgItem) {
            $galleryImages->push([
                'url' => $imgItem['url'],
                'alt' => $imgItem['alt'],
                'productIndex' => $idx,
            ]);
        }
    }
    if ($galleryImages->isEmpty()) {
        $galleryImages->push(['url' => asset('images/products/placeholder.svg'), 'alt' => $comboTitle, 'productIndex' => 0]);
    }
    $firstProductImages = $comboItemsData->first()['images'] ?? [];
    $primaryImg = !empty($firstProductImages) ? $firstProductImages[0]['url'] : $galleryImages->first()['url'];
    $primaryAlt = !empty($firstProductImages) ? $firstProductImages[0]['alt'] : $galleryImages->first()['alt'];
    $allInStock = $comboProducts->every(fn ($p) => $p->in_stock);
@endphp

@extends('site.layouts.app', [
    'title' => $comboTitle . ' | Golden Green Leaf',
    'description' => $comboDesc,
    'image' => $primaryImg,
    'canonical' => route('site.combo.show', $offer->id),
])

@section('content')
<div x-data="{
    activeImage: '{{ $primaryImg }}',
    activeAlt: {{ Js::from($primaryAlt) }},
    activeProductIndex: 0,
    comboItems: {{ Js::from($comboItemsData) }},
    lightboxOpen: false,
    lightboxZoom: 1,
    images: {{ Js::from($galleryImages->values()) }},
    autoScrollTimer: null,
    isHoveringGallery: false,
    variantIds: {{ Js::from($comboVariantIds) }},
    quantity: 1,
    adding: false,
    buying: false,
    inWishlist: {{ $isWishlisted ? 'true' : 'false' }},
    wishlistLoading: false,
    init() {
        this.startAutoScroll();
    },
    get activeProduct() {
        return this.comboItems[this.activeProductIndex] || this.comboItems[0] || null;
    },
    get currentImages() {
        const prod = this.activeProduct;
        if (prod && prod.images && prod.images.length) {
            return prod.images;
        }
        return this.images;
    },
    startAutoScroll() {
        this.stopAutoScroll();
        if (this.currentImages.length <= 1) return;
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
    selectImage(img) {
        this.activeImage = img.url;
        this.activeAlt = img.alt || this.activeAlt;
        if (typeof img.productIndex === 'number') {
            this.activeProductIndex = img.productIndex;
        }
    },
    selectProductIndex(idx) {
        this.activeProductIndex = idx;
        if (this.comboItems[idx]) {
            const firstImg = (this.comboItems[idx].images && this.comboItems[idx].images.length)
                ? this.comboItems[idx].images[0].url
                : this.comboItems[idx].image;
            this.activeImage = firstImg;
            this.activeAlt = this.comboItems[idx].name;
        }
        this.startAutoScroll();
    },
    increment() {
        if (this.quantity < 99) this.quantity++;
    },
    decrement() {
        if (this.quantity > 1) this.quantity--;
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
        const list = this.currentImages;
        if (!list || !list.length) return;
        const idx = list.findIndex(img => img.url === this.activeImage);
        const next = (idx + 1) % list.length;
        this.selectImage(list[next]);
    },
    prevImage() {
        const list = this.currentImages;
        if (!list || !list.length) return;
        const idx = list.findIndex(img => img.url === this.activeImage);
        const prev = (idx - 1 + list.length) % list.length;
        this.selectImage(list[prev]);
    },
    async addToCart() {
        if (!this.variantIds.length || this.adding) return;
        this.adding = true;
        try {
            for (const vid of this.variantIds) {
                await window.addToCartAjax(vid, this.quantity);
            }
        } finally {
            this.adding = false;
        }
    },
    async buyNow() {
        if (!this.variantIds.length || this.buying) return;
        this.buying = true;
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
            this.buying = false;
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
@keydown.escape.window="closeLightbox()"
@if($leadProductId)
@wishlist-updated.window="if ($event.detail.productId === {{ $leadProductId }}) inWishlist = $event.detail.in_wishlist"
@endif
class="container mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8 sm:pb-10 space-y-8 sm:space-y-10">

    <!-- Breadcrumb + Uniform Banner -->
    <div>
        @include('site.components.breadcrumb', [
            'items' => [
                ['label' => __('Offers'), 'url' => route('site.offers', ['type' => 'combo'])],
                ['label' => $comboTitle],
            ],
        ])

        @include('site.components.page-banner', [
            'eyebrow' => __('COMBO OFFER') . ' · ' . $comboProducts->count() . ' ' . __('ITEMS'),
            'title' => $comboTitle,
            'subtitle' => $comboDesc,
            'badge' => $badgeText ?: __('Combo Deal'),
            'badgeSub' => __('Direct Farm Harvest'),
        ])
    </div>

    <!-- Main Combo Showcase Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">

        <!-- Left: Combo Gallery & Enlarged Viewer -->
        <div class="space-y-4" @mouseenter="isHoveringGallery = true" @mouseleave="isHoveringGallery = false">
            <div class="bg-[#EAE0D0] rounded-2xl border border-[#E5D5A5] shadow-sm overflow-hidden relative w-full h-[400px] sm:h-[480px] lg:h-[520px] flex items-center justify-center group cursor-zoom-in transition-[background] duration-300"
                 @click="openLightbox()">
                <img :src="activeImage"
                     alt="{{ $primaryAlt }}"
                     :alt="activeAlt"
                     data-match-bg
                     onload="window.gglMatchImgBg && window.gglMatchImgBg(this)"
                     class="relative z-10 w-full h-full object-contain transition-transform duration-300 group-hover:scale-105 select-none">

                <!-- Prev / Next Arrows when selected product has multiple images -->
                <button type="button"
                        x-show="currentImages.length > 1"
                        @click.stop="prevImage(); startAutoScroll()"
                        aria-label="{{ __('Previous Image') }}"
                        class="hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#E5D5A5] shadow-sm items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button"
                        x-show="currentImages.length > 1"
                        @click.stop="nextImage(); startAutoScroll()"
                        aria-label="{{ __('Next Image') }}"
                        class="hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-[#174D35] text-[#174D35] hover:text-white border border-[#E5D5A5] shadow-sm items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <button type="button"
                        @click.stop="openLightbox()"
                        class="absolute bottom-3 right-3 z-20 inline-flex items-center gap-1.5 text-xs font-semibold text-[#174D35] bg-white/95 px-3 py-1.5 rounded-lg border border-[#E5D5A5] shadow-sm hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                    </svg>
                    <span>{{ __('Enlarge View') }}</span>
                </button>
            </div>

            <!-- Thumbnails Strip (All Images of Selected Product) -->
            <div x-show="currentImages.length > 1" x-cloak class="flex items-center gap-3 overflow-x-auto pb-2">
                <template x-for="(img, idx) in currentImages" :key="img.url + '-' + idx">
                    <button type="button"
                            @click="selectImage(img); startAutoScroll()"
                            class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-white p-1 border transition-all shrink-0 cursor-pointer"
                            :class="activeImage === img.url ? 'border-[#174D35] ring-2 ring-[#174D35]/30 shadow-md' : 'border-[#E5D5A5] opacity-75 hover:opacity-100 hover:border-[#174D35]'">
                        <img :src="img.url" :alt="img.alt" class="w-full h-full object-contain rounded-lg">
                    </button>
                </template>
            </div>
        </div>

        <!-- Right: Combo Information & Dynamic Product Details -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase font-heading tracking-widest text-[#B28A36] font-bold">
                    {{ __('COMBO OFFER') }} &middot; {{ $comboProducts->count() }} {{ __('ITEMS') }}
                </span>

                @if($badgeText)
                    <span class="px-2.5 py-0.5 rounded-full bg-[#174D35] text-white text-[10px] font-bold uppercase tracking-wider">
                        {{ $badgeText }}
                    </span>
                @endif
            </div>

            <!-- Title & Dynamic Active Product Subtitle -->
            <div class="space-y-2">
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#174D35] leading-tight">
                    {{ $comboTitle }}
                </h1>
                <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">
                    {{ $comboDesc }}
                </p>
            </div>

            <!-- Price & Stock Status Box -->
            <div class="bg-white p-4 rounded-xl border border-[#E5D5A5] shadow-sm flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="font-heading text-3xl font-extrabold text-[#174D35] font-mono">
                            ₹{{ number_format((float) $offer->offer_price, 2) }}
                        </span>
                        @if((float) $offer->original_price > (float) $offer->offer_price)
                            <span class="text-sm text-[#8F998A] line-through font-mono">
                                ₹{{ number_format((float) $offer->original_price, 2) }}
                            </span>
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-300 px-2 py-0.5 rounded-full font-mono">
                                {{ __('Save') }} ₹{{ number_format((float) $offer->calculated_discount, 2) }}
                            </span>
                        @endif
                    </div>
                    <span class="text-[11px] text-[#5C6658]">({{ __('Inclusive of all taxes') }})</span>
                </div>

                <div>
                    @if($allInStock)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            {{ __('In Stock') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/15 text-red-600 border border-red-500/30">
                            {{ __('Limited Stock') }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Included Products in This Combo (Click to Inspect Image & Details) -->
            <div class="space-y-2.5 pt-1">
                <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-bold">
                    {{ __('Included Products in This Combo:') }}
                </label>
                @php
                    $comboShowCols = $comboProducts->count() <= 1 ? 'sm:grid-cols-1' : ($comboProducts->count() === 2 ? 'sm:grid-cols-2' : 'sm:grid-cols-3');
                @endphp
                <div class="grid grid-cols-1 {{ $comboShowCols }} gap-2.5">
                    <template x-for="(item, idx) in comboItems" :key="item.id">
                        <button type="button"
                                @click="selectProductIndex(idx)"
                                class="flex items-center gap-2.5 p-2.5 rounded-xl border text-left transition cursor-pointer"
                                :class="activeProductIndex === idx
                                    ? 'bg-[#EEF3ED] border-[#174D35] ring-2 ring-[#174D35]/20 shadow-xs'
                                    : 'bg-white border-[#E5D5A5] hover:border-[#174D35] hover:bg-[#EEF3ED]/50'">
                            <img :src="item.image" :alt="item.name" class="w-11 h-11 rounded-lg object-cover border border-[#E5D5A5] shrink-0">
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-[#174D35] truncate" x-text="item.name"></div>
                                <div class="text-[10px] text-[#5C6658] truncate" x-text="item.variant_label"></div>
                                <div class="text-[11px] font-mono font-semibold text-[#164A2C]" x-text="'₹' + item.price"></div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Quantity, Wishlist, Add to Cart & Buy Now -->
            <div class="pt-4 border-t border-[#E5D5A5] space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                    <div class="flex items-center gap-3">
                        <!-- Quantity Stepper -->
                        <div class="flex items-center border border-[#E5D5A5] rounded-lg bg-white overflow-hidden h-11 sm:h-10 shadow-sm">
                            <button type="button" @click="decrement()" :disabled="!variantIds.length || quantity <= 1"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition cursor-pointer">
                                &minus;
                            </button>
                            <span class="w-12 text-center text-xs font-mono font-bold text-[#292D27]" x-text="quantity"></span>
                            <button type="button" @click="increment()" :disabled="!variantIds.length"
                                    class="w-10 sm:w-9 h-full flex items-center justify-center text-[#174D35] hover:bg-[#EEF3ED] font-bold text-base disabled:opacity-30 disabled:cursor-not-allowed transition cursor-pointer">
                                &#43;
                            </button>
                        </div>

                        <!-- Wishlist Toggle Button -->
                        <button type="button"
                                @click="toggleWishlist()"
                                :disabled="wishlistLoading"
                                class="h-11 sm:h-10 px-4 rounded-lg text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-sm shrink-0 sm:order-last cursor-pointer"
                                :style="inWishlist
                                    ? 'background-color: #FEF2F2 !important; color: #DC2626 !important; border: 2px solid #DC2626 !important;'
                                    : 'background-color: #FFFFFF !important; color: #174D35 !important; border: 2px solid #174D35 !important;'">
                            <svg class="w-4 h-4 transition-transform shrink-0" :class="{ 'scale-115 text-red-600': inWishlist, 'text-[#174D35]': !inWishlist }" :fill="inWishlist ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="font-bold tracking-wider" x-text="inWishlist ? '{{ __('Wishlisted') }}' : '{{ __('Wishlist') }}'"></span>
                        </button>
                    </div>

                    <!-- Add to Cart & Buy Now Buttons Row -->
                    <div class="grid grid-cols-2 gap-2.5 flex-1">
                        <button type="button"
                                @click="addToCart()"
                                :disabled="!variantIds.length || adding"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md whitespace-nowrap cursor-pointer active:scale-98"
                                style="background-color: #174D35 !important; color: #FFFFFF !important; border: 2px solid #174D35 !important;">
                            <svg x-show="adding" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <svg x-show="!adding" class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span class="truncate text-white font-bold tracking-wider" x-text="adding ? '{{ __('Adding...') }}' : '{{ __('Add to Cart') }}'"></span>
                        </button>

                        <button type="button"
                                @click="buyNow()"
                                :disabled="!variantIds.length || buying"
                                class="h-11 sm:h-10 px-3 rounded-lg font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 sm:gap-2 transition-all shadow-md btn-gold cursor-pointer hover:brightness-105 active:scale-98 whitespace-nowrap !text-white"
                                style="background: linear-gradient(135deg, #D5A52B 0%, #B8861B 100%) !important; color: #FFFFFF !important; border: 2px solid #B8861B !important;">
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
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 text-xs text-[#5C6658]">
                    <div class="flex items-center gap-2">
                        <span class="text-[#174D35] font-bold">&#10003;</span>
                        <span>{{ __('100% Authentic Pudukkottai Heritage') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[#174D35] font-bold">&#10003;</span>
                        <span>{{ __('Direct Farm Harvest • No Chemical Preservatives') }}</span>
                    </div>
                </div>
            </div>

            <!-- Dynamic Selected Product Details Tabs -->
            <div x-data="{ tab: 'description' }" class="pt-6 border-t border-[#E5D5A5] space-y-4">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <div class="flex border-b border-[#E5D5A5] text-xs">
                        <button @click="tab = 'description'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'description' ? 'border-[#174D35] text-[#174D35]' : 'border-transparent text-[#5C6658] hover:text-[#174D35]'">{{ __('Description') }}</button>
                        <button x-show="activeProduct && activeProduct.ingredients" @click="tab = 'ingredients'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'ingredients' ? 'border-[#174D35] text-[#174D35]' : 'border-transparent text-[#5C6658] hover:text-[#174D35]'">{{ __('Ingredients') }}</button>
                        <button @click="tab = 'specifications'" class="pb-2.5 px-4 font-semibold font-heading uppercase tracking-wider border-b-2 transition cursor-pointer" :class="tab === 'specifications' ? 'border-[#174D35] text-[#174D35]' : 'border-transparent text-[#5C6658] hover:text-[#174D35]'">{{ __('Details & Shelf Life') }}</button>
                    </div>

                    <template x-if="activeProduct">
                        <a :href="activeProduct.url" class="text-[11px] font-bold text-[#174D35] hover:underline">
                            <span x-text="activeProduct.name"></span> &rarr;
                        </a>
                    </template>
                </div>

                <div class="text-xs text-[#292D27] leading-relaxed pt-1">
                    <div x-show="tab === 'description'" class="space-y-2">
                        <p class="font-semibold text-[#174D35]" x-text="activeProduct ? activeProduct.name + ' (' + activeProduct.category + ')' : ''"></p>
                        <p class="text-[#292D27] leading-relaxed" x-text="(activeProduct && activeProduct.description) ? activeProduct.description : '{{ addslashes($comboDesc) }}'"></p>
                    </div>

                    <div x-show="tab === 'ingredients'" class="space-y-2">
                        <h4 class="text-[#174D35] font-semibold">{{ __('Active Composition:') }}</h4>
                        <p class="text-[#292D27]" x-text="activeProduct ? activeProduct.ingredients : ''"></p>
                    </div>

                    <div x-show="tab === 'specifications'" class="space-y-2">
                        <div class="grid grid-cols-2 gap-2 max-w-sm">
                            <span class="text-[#5C6658]">{{ __('Selected Item:') }}</span>
                            <span class="text-[#292D27] font-medium" x-text="activeProduct ? activeProduct.name : '-'"></span>
                            <span class="text-[#5C6658]">{{ __('Pack Size:') }}</span>
                            <span class="text-[#292D27] font-medium" x-text="activeProduct ? activeProduct.variant_label : '-'"></span>
                            <span class="text-[#5C6658]">{{ __('Shelf Life:') }}</span>
                            <span class="text-[#292D27] font-medium" x-text="activeProduct ? activeProduct.shelf_life : '12 Months'"></span>
                            <span class="text-[#5C6658]">{{ __('Origin:') }}</span>
                            <span class="text-[#292D27] font-medium">{{ __('Tamil Nadu, India') }}</span>
                            @if($offer->expires_at)
                                <span class="text-[#5C6658]">{{ __('Valid Until:') }}</span>
                                <span class="text-[#292D27] font-medium">{{ $offer->expires_at->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Authentic Products (Matching Single Product Page) -->
    @if($relatedProducts->isNotEmpty())
        <div class="pt-10 border-t border-[#E5D5A5] space-y-6">
            <div class="glass-panel p-4 sm:p-5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-heading tracking-widest uppercase text-[#B28A36] font-bold block">{{ __('More From This Range') }}</span>
                    <h2 class="font-heading text-xl sm:text-2xl font-bold text-[#174D35] mt-0.5">{{ __('Related Authentic Products') }}</h2>
                </div>
                <a href="{{ route('site.products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#174D35] hover:text-[#103B29] transition shrink-0">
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

    <!-- Full-Size Image Lightbox Modal -->
    <div x-show="lightboxOpen"
         x-cloak
         class="fixed inset-0 z-50 flex flex-col bg-black/90 backdrop-blur-md select-none"
         role="dialog"
         aria-modal="true">
        <div class="flex items-center justify-between px-4 sm:px-6 py-3.5 border-b border-white/10 text-white shrink-0 bg-black/40">
            <span class="font-heading font-bold text-sm sm:text-base text-gold-300 truncate pr-4" x-text="activeAlt || '{{ addslashes($comboTitle) }}'"></span>
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <button type="button" @click="zoomOut()" :disabled="lightboxZoom <= 1" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 transition text-white">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </button>
                <span class="text-xs font-mono font-bold w-12 text-center text-white" x-text="Math.round(lightboxZoom * 100) + '%'"></span>
                <button type="button" @click="zoomIn()" :disabled="lightboxZoom >= 3" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 disabled:opacity-40 transition text-white">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </button>
                <button type="button" @click="closeLightbox()" class="p-2 rounded-lg bg-red-600/80 hover:bg-red-600 text-white transition cursor-pointer">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
        <div class="flex-1 relative flex items-center justify-center p-4 overflow-auto" @click.self="closeLightbox()">
            <template x-if="images && images.length > 1">
                <button type="button" @click.stop="prevImage()" class="absolute left-4 z-10 p-3 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/20 transition cursor-pointer shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
            </template>
            <div class="transition-transform duration-200 cursor-pointer flex items-center justify-center max-w-full max-h-full"
                 :style="'transform: scale(' + lightboxZoom + '); transform-origin: center center;'"
                 @click="toggleZoom()">
                <img :src="activeImage" :alt="activeAlt" class="max-h-[75vh] sm:max-h-[82vh] max-w-[88vw] object-contain rounded-lg shadow-2xl">
            </div>
            <template x-if="images && images.length > 1">
                <button type="button" @click.stop="nextImage()" class="absolute right-4 z-10 p-3 rounded-full bg-black/60 hover:bg-black/80 text-white border border-white/20 transition cursor-pointer shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </template>
        </div>
    </div>
</div>
@endsection
