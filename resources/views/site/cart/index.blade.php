@extends('site.layouts.app', ['title' => __('Shopping Cart - Golden Green Leaf')])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="flex items-center justify-between pb-4 border-b border-gold-500/20">
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold gold-gradient-text uppercase">{{ __('Your Shopping Bag') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Review your pure natural items before secure checkout') }}</p>
        </div>
        <a href="{{ route('site.products.index') }}" class="text-xs text-gold-400 hover:text-gold-300 font-semibold flex items-center gap-1">
            <span>{!! __('&larr; Continue Shopping') !!}</span>
        </a>
    </div>

    @if($cart->items->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left: Cart Items Table -->
            <div class="lg:col-span-2 space-y-4">
                <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
                    <div class="p-5 border-b border-gold-500/15">
                        <span class="text-xs uppercase font-heading tracking-wider text-gold-400 font-semibold">
                            {{ __('Cart Items (:count)', ['count' => $cart->items_count]) }}
                        </span>
                    </div>

                    <div class="divide-y divide-white/5">
                        @foreach($cart->items as $item)
                            <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-xl bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center p-1">
                                        <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $item->product?->display_name }}" 
                                             class="w-full h-full object-contain">
                                    </div>

                                    <div>
                                        <a href="{{ route('site.product.show', $item->product?->slug ?? '') }}" class="font-heading text-sm font-bold text-white hover:text-gold-300 transition">
                                            {{ $item->product?->display_name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs px-2 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-gold-400 font-medium">
                                                {{ $item->variant?->display_label }}
                                            </span>
                                            <span class="text-xs text-dark-muted font-mono">&#8377;{{ number_format($item->variant?->price ?? 0, 2) }} {{ __('each') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quantity and Subtotal Actions -->
                                <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                                    <!-- Stepper Form -->
                                    <form method="POST" action="{{ route('site.cart.update') }}" class="flex items-center border border-gold-500/30 rounded-lg bg-dark-surface overflow-hidden">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        
                                        <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" 
                                                class="px-3 py-1.5 text-gold-400 hover:bg-gold-500/10 font-bold text-xs">
                                            &minus;
                                        </button>
                                        <span class="w-10 text-center text-xs font-mono font-bold text-white">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" 
                                                {{ $item->quantity >= ($item->variant?->stock ?? 0) ? 'disabled' : '' }}
                                                class="px-3 py-1.5 text-gold-400 hover:bg-gold-500/10 font-bold text-xs disabled:opacity-30">
                                            &#43;
                                        </button>
                                    </form>

                                    <!-- Item Subtotal -->
                                    <div class="text-right min-w-[80px]">
                                        <span class="font-bold text-sm text-white block">
                                            &#8377;{{ number_format($item->subtotal, 2) }}
                                        </span>
                                        
                                        <!-- Remove Link -->
                                        <form method="POST" action="{{ route('site.cart.remove') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button type="submit" class="text-[11px] text-red-400/80 hover:text-red-400 transition underline">
                                                {{ __('Remove') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary & Coupon -->
            <div class="space-y-6">
                
                <!-- Coupon Code Card -->
                <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
                    <h3 class="font-heading text-xs uppercase tracking-wider text-gold-400 font-semibold">{{ __('Promotional Coupon') }}</h3>

                    @if($cart->coupon)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-leaf-500/10 border border-leaf-500/30 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="text-leaf-400 font-bold">&#10003;</span>
                                <div>
                                    <span class="font-bold font-mono text-white">{{ $cart->coupon->code }}</span>
                                    <span class="text-[11px] text-leaf-300 block">{{ __('Applied discount') }}</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('site.cart.coupon.remove') }}">
                                @csrf
                                <button type="submit" class="text-xs text-red-400 hover:text-red-300 font-semibold">{{ __('Remove') }}</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('site.cart.coupon.apply') }}" class="flex items-start gap-2">
                            @csrf
                            <div class="flex-1">
                                <input type="text" name="code" placeholder="{{ __('Enter coupon (e.g. WELCOME10)') }}" required
                                       class="w-full px-3.5 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white uppercase placeholder-dark-muted focus:outline-none focus:border-gold-400 font-mono">
                            </div>
                            <button type="submit" class="px-4 py-2 bg-gold-500/20 hover:bg-gold-500/30 text-gold-300 text-xs font-semibold rounded-lg border border-gold-500/40 uppercase tracking-wider transition">
                                {{ __('Apply') }}
                            </button>
                        </form>
                        <p class="text-[10px] text-dark-muted">{{ __('Try coupon') }} <code class="text-gold-300">WELCOME10</code> {{ __('or') }} <code class="text-gold-300">GGLFLAT100</code></p>
                    @endif
                </div>

                <!-- Order Summary Breakdown -->
                <div class="glass-card p-6 rounded-2xl border border-gold-500/30 space-y-4">
                    <h3 class="font-heading text-sm uppercase tracking-wider text-gold-400 font-semibold pb-3 border-b border-gold-500/15">
                        {{ __('Order Summary') }}
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-dark-muted">
                            <span>{{ __('Bag Subtotal (MRP)') }}</span>
                            <span class="font-mono text-white font-semibold">&#8377;{{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        @if($cart->discount > 0)
                            <div class="flex justify-between text-leaf-400 font-medium">
                                <span>{{ __('Coupon Discount') }}</span>
                                <span class="font-mono font-semibold">-&#8377;{{ number_format($cart->discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-dark-muted">
                            <span>{{ __('Standard Delivery') }}</span>
                            @if($cart->shipping_fee > 0)
                                <span class="font-mono text-gold-300 font-semibold">&#8377;{{ number_format($cart->shipping_fee, 2) }}</span>
                            @else
                                <span class="text-leaf-400 font-semibold uppercase text-[11px]">{{ __('Free Shipping') }}</span>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-gold-500/15 flex justify-between items-baseline">
                            <span class="font-heading text-sm font-bold text-white uppercase tracking-wider">{{ __('Total Payable') }}</span>
                            <span class="font-heading text-2xl font-extrabold gold-gradient-text">
                                &#8377;{{ number_format($cart->total, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-3">
                        <a href="{{ route('site.checkout.index') }}" class="w-full py-3.5 btn-gold rounded-xl text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-gold-glow">
                            <span>{{ __('Proceed to Checkout') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>

                    <div class="pt-2 text-center text-[10px] text-dark-muted">
                        🔒 {{ __('Secured 256-bit Razorpay Checkout • 100% MRP Guarantee') }}
                    </div>
                </div>

            </div>

        </div>
    @else
        <!-- Empty Cart State -->
        <div class="glass-card p-12 sm:p-16 rounded-2xl border border-gold-500/20 text-center max-w-lg mx-auto space-y-4">
            <div class="w-16 h-16 rounded-full bg-gold-500/10 border border-gold-500/30 flex items-center justify-center mx-auto text-gold-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            
            <h2 class="font-heading text-xl font-bold text-white">{{ __('Your Shopping Bag is Empty') }}</h2>
            <p class="text-xs text-dark-muted leading-relaxed">
                {{ __('Discover our traditional cold wood-pressed oils, hill teas, filter coffees, and native flakes to fill your bag with natural vitality.') }}
            </p>

            <div class="pt-2">
                <x-global.components.button href="{{ route('site.products.index') }}" variant="gold" size="md">
                    {!! __('Explore our products &rarr;') !!}
                </x-global.components.button>
            </div>
        </div>
    @endif

</div>
@endsection
