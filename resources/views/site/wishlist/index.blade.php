@extends('site.layouts.app', ['title' => __('My Wishlist') . ' - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-dark-muted font-medium">
        <a href="{{ route('site.home') }}" class="hover:text-gold-300">{{ __('Home') }}</a>
        <span>&rsaquo;</span>
        <span class="text-gold-400">{{ __('Wishlist') }}</span>
    </nav>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-gold-500/20">
        <div>
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-red-500/15 border border-red-500/30 flex items-center justify-center text-red-400">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </span>
                <div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-extrabold gold-gradient-text uppercase">
                        {{ __('My Saved Wishlist') }}
                    </h1>
                    <p class="text-xs text-dark-muted mt-0.5">
                        {{ $wishlistItems->count() }} {{ __('saved for later') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @if($wishlistItems->isNotEmpty())
                <form method="POST" action="{{ route('site.wishlist.clear') }}" onsubmit="return confirm('{{ __('Are you sure you want to clear your entire wishlist?') }}')">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-red-500/30 text-red-400 hover:bg-red-500/10 text-xs font-semibold uppercase tracking-wider transition">
                        {{ __('Clear Wishlist') }}
                    </button>
                </form>
            @endif
            <a href="{{ route('site.products.index') }}" class="px-4 py-1.5 rounded-lg btn-outline-gold text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                <span>{!! __('&larr; Continue Shopping') !!}</span>
            </a>
        </div>
    </div>

    <!-- Wishlist Items Grid -->
    @if($wishlistItems->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($wishlistItems as $item)
                @php
                    $prod = $item->product;
                    $defaultVariant = $prod?->variants->where('is_default', true)->first() ?? $prod?->variants->first();
                @endphp

                @if($prod)
                    <div x-data="{ 
                            selectedVariantId: {{ $defaultVariant?->id ?? 'null' }},
                            inStock: {{ ($defaultVariant?->stock ?? 0) > 0 ? 'true' : 'false' }},
                            loading: false
                         }"
                         class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden flex flex-col justify-between group relative transition-all duration-300 hover:border-gold-400 hover:shadow-gold-glow">
                        
                        <!-- Top Remove Button -->
                        <form method="POST" action="{{ route('site.wishlist.remove') }}" class="absolute top-3 right-3 z-20">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $prod->id }}">
                            <button type="submit" 
                                    title="{{ __('Remove from Wishlist') }}"
                                    class="w-8 h-8 rounded-full bg-black/70 hover:bg-red-500/20 text-dark-muted hover:text-red-400 border border-white/10 hover:border-red-500/30 flex items-center justify-center transition backdrop-blur-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </form>

                        <!-- Product Thumbnail -->
                        <a href="{{ route('site.product.show', $prod->slug) }}" class="block relative w-full h-52 bg-dark-surface/60 overflow-hidden">
                            <img src="{{ $prod->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                 alt="{{ $prod->name }}" 
                                 loading="lazy"
                                 class="w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-108">
                        </a>

                        <!-- Product Details -->
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <span class="text-[10px] font-heading uppercase tracking-widest text-leaf-400 font-semibold block">
                                    {{ $prod->category?->name ?? __('Natural') }}
                                </span>

                                <h3 class="font-heading text-sm font-bold text-[#174D35] mt-1 group-hover:text-[#9A6B15] transition line-clamp-2">
                                    <a href="{{ route('site.product.show', $prod->slug) }}">
                                        {{ $prod->name }}
                                    </a>
                                </h3>

                                <!-- Variant Selector if multiple -->
                                @if($prod->variants->count() > 1)
                                    <div class="mt-2.5">
                                        <select x-model="selectedVariantId" 
                                                class="w-full bg-dark-surface border border-gold-500/30 text-white rounded-lg px-2.5 py-1 text-xs focus:border-gold-400 focus:outline-none">
                                            @foreach($prod->variants as $variant)
                                                <option value="{{ $variant->id }}">
                                                    {{ $variant->label }} - &#8377;{{ number_format($variant->price, 2) }} ({{ $variant->stock > 0 ? $variant->stock . ' ' . __('in stock') : __('Out of Stock') }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif($defaultVariant)
                                    <div class="mt-2">
                                        <span class="text-[10px] px-2 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted font-medium">
                                            {{ $defaultVariant->label }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Price and Move to Cart Action -->
                            <div class="pt-3 border-t border-gold-500/15 flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-[10px] text-dark-muted font-mono block">{{ __('MRP') }}</span>
                                    <span class="font-bold text-base gold-gradient-text">
                                        &#8377;{{ number_format($prod->display_price, 2) }}
                                    </span>
                                </div>

                                @if($defaultVariant)
                                    <form method="POST" action="{{ route('site.wishlist.move-to-cart') }}" class="shrink-0">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                        <input type="hidden" name="variant_id" :value="selectedVariantId">
                                        <button type="submit" 
                                                class="px-3.5 py-1.5 rounded-lg {{ $prod->in_stock ? 'btn-green text-white' : 'bg-dark-surface border border-red-500/30 text-red-400 opacity-60 cursor-not-allowed' }} text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5 shadow"
                                                {{ !$prod->in_stock ? 'disabled' : '' }}>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            <span>{{ __('Move to Bag') }}</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('site.product.show', $prod->slug) }}" class="px-3 py-1.5 rounded-lg btn-gold text-xs font-semibold uppercase tracking-wider">
                                        {{ __('View') }}
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                @endif
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="glass-card rounded-3xl border border-gold-500/20 p-12 text-center max-w-lg mx-auto space-y-6 my-12">
            <div class="w-20 h-20 rounded-full bg-red-500/10 border border-red-500/30 mx-auto flex items-center justify-center text-red-400 shadow-lg">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </div>

            <div class="space-y-2">
                <h3 class="font-heading text-xl font-bold text-white uppercase tracking-wider">
                    {{ __('Your Wishlist is Empty') }}
                </h3>
                <p class="text-xs text-dark-muted max-w-sm mx-auto leading-relaxed">
                    {{ __('Explore our premium traditional Pudukkottai wood-pressed oils, rich mountain teas, filter coffees, and natural honey to save items you love.') }}
                </p>
            </div>

            <div class="pt-2">
                <a href="{{ route('site.products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider shadow-gold-glow">
                    <span>{{ __('Explore Products') }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
