@extends('site.layouts.app', ['title' => __('Shopping Cart - Golden Green Leaf')])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="flex items-center justify-between pb-4 border-b border-[#E5D5A5]">
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#174D35] uppercase">{{ __('Your Shopping Bag') }}</h1>
            <p class="text-xs text-[#5C6658] mt-1">{{ __('Review your pure natural items before secure checkout') }}</p>
        </div>
        <a href="{{ route('site.products.index') }}" class="text-xs text-[#174D35] hover:text-[#2E6B3E] font-semibold flex items-center gap-1">
            <span>{!! __('&larr; Continue Shopping') !!}</span>
        </a>
    </div>

    @if($cart->items->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left: Cart Items Table -->
            <div class="lg:col-span-2 space-y-4">
                <div class="glass-card rounded-2xl border border-[#E5D5A5] overflow-hidden">
                    <div class="p-5 border-b border-[#E5D5A5]/60">
                        <span class="text-xs uppercase font-heading tracking-wider text-[#174D35] font-semibold">
                            {{ __('Cart Items (:count)', ['count' => $cart->items_count]) }}
                        </span>
                    </div>

                    <div class="divide-y divide-[#EAE2CE]">
                        @foreach($cart->items as $item)
                            <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 rounded-xl bg-[#FAF8F2] border border-[#E5D5A5] overflow-hidden shrink-0 flex items-center justify-center p-1">
                                        <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $item->product?->primaryImage?->effective_alt ?? ($item->product?->display_name ?? 'Golden Green Leaf Product') }}" 
                                             class="w-full h-full object-contain">
                                    </div>

                                    <div>
                                        <a href="{{ route('site.product.show', $item->product?->slug ?? '') }}" class="font-heading text-sm font-bold text-[#174D35] hover:text-[#2E6B3E] transition">
                                            {{ $item->product?->display_name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-xs px-2 py-0.5 rounded bg-[#FAF8F2] border border-[#E5D5A5] text-[#174D35] font-medium">
                                                {{ $item->variant?->display_label }}
                                            </span>
                                            <span class="text-xs text-[#5C6658] font-mono">&#8377;{{ number_format($item->variant?->price ?? 0, 2) }} {{ __('each') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Quantity and Subtotal Actions -->
                                <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                                    <!-- Stepper Form -->
                                    <form method="POST" action="{{ route('site.cart.update') }}" class="flex items-center border border-[#D9D0B8] rounded-lg bg-[#FAF8F2] overflow-hidden">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        
                                        <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" 
                                                class="px-3 py-1.5 text-[#174D35] hover:bg-[#EAE2CE] font-bold text-xs cursor-pointer">
                                            &minus;
                                        </button>
                                        <span class="w-10 text-center text-xs font-mono font-bold text-[#1A2A1E]">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" 
                                                {{ $item->quantity >= ($item->variant?->stock ?? 0) ? 'disabled' : '' }}
                                                class="px-3 py-1.5 text-[#174D35] hover:bg-[#EAE2CE] font-bold text-xs disabled:opacity-30 cursor-pointer">
                                            &#43;
                                        </button>
                                    </form>

                                    <!-- Item Subtotal -->
                                    <div class="text-right min-w-[80px]">
                                        <span class="font-bold text-sm text-[#1A2A1E] block">
                                            &#8377;{{ number_format($item->subtotal, 2) }}
                                        </span>
                                        
                                        <!-- Remove Link -->
                                        <form method="POST" action="{{ route('site.cart.remove') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button type="submit" class="text-[11px] text-red-600 hover:text-red-700 transition underline cursor-pointer">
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
                <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4">
                    <h3 class="font-heading text-xs uppercase tracking-wider text-[#174D35] font-semibold">{{ __('Promotional Coupon') }}</h3>

                    @if($cart->coupon)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-[#EEF5EE] border border-[#2E6B3E]/30 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="text-[#2E6B3E] font-bold">&#10003;</span>
                                <div>
                                    <span class="font-bold font-mono text-[#174D35]">{{ $cart->coupon->code }}</span>
                                    <span class="text-[11px] text-[#2E6B3E] block">{{ __('Applied discount') }}</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('site.cart.coupon.remove') }}">
                                @csrf
                                <button type="submit" class="text-xs text-red-600 hover:text-red-700 font-semibold cursor-pointer">{{ __('Remove') }}</button>
                            </form>
                        </div>
                    @else
                        <form method="POST" action="{{ route('site.cart.coupon.apply') }}" class="flex items-start gap-2">
                            @csrf
                            <div class="flex-1">
                                <input type="text" name="code" placeholder="{{ $availableCoupons->isNotEmpty() ? __('Enter coupon (e.g. :code)', ['code' => $availableCoupons->first()->code]) : __('Enter coupon code') }}" required
                                       class="w-full px-3.5 py-2 text-xs rounded-lg bg-[#FAF8F2] border border-[#D9D0B8] text-[#1A2A1E] uppercase placeholder-[#7C867B] focus:outline-none focus:border-[#174D35] font-mono">
                            </div>
                            <button type="submit" class="px-4 py-2 bg-[#174D35] hover:bg-[#164A2C] text-white text-xs font-semibold rounded-lg uppercase tracking-wider transition cursor-pointer">
                                {{ __('Apply') }}
                            </button>
                        </form>
                        @if($availableCoupons->isNotEmpty())
                            <p class="text-[10px] text-[#5C6658]">
                                {{ __('Try coupon') }}
                                @foreach($availableCoupons->take(2) as $hintCoupon)
                                    @if(!$loop->first) {{ __('or') }} @endif
                                    <code class="text-[#174D35] font-semibold">{{ $hintCoupon->code }}</code>
                                @endforeach
                            </p>
                        @endif
                    @endif
                </div>

                <!-- Order Summary Breakdown -->
                <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4">
                    <h3 class="font-heading text-sm uppercase tracking-wider text-[#174D35] font-semibold pb-3 border-b border-[#E5D5A5]/60">
                        {{ __('Order Summary') }}
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-[#5C6658]">
                            <span>{{ __('Bag Subtotal') }}</span>
                            <span class="font-mono text-[#1A2A1E] font-semibold">&#8377;{{ number_format($cart->subtotal, 2) }}</span>
                        </div>

                        @if($cart->discount > 0)
                            <div class="flex justify-between text-[#2E6B3E] font-medium">
                                <span>{{ __('Coupon Discount') }}</span>
                                <span class="font-mono font-semibold">-&#8377;{{ number_format($cart->discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-[#5C6658]">
                            <span>{{ __('Standard Delivery') }}</span>
                            @if($cart->shipping_fee > 0)
                                <span class="font-mono text-[#1A2A1E] font-semibold">&#8377;{{ number_format($cart->shipping_fee, 2) }}</span>
                            @else
                                <span class="text-[#2E6B3E] font-semibold uppercase text-[11px]">{{ __('Free Shipping') }}</span>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-[#E5D5A5]/60 flex justify-between items-baseline">
                            <span class="font-heading text-sm font-bold text-[#174D35] uppercase tracking-wider">{{ __('Total Payable') }}</span>
                            <span class="font-heading text-2xl font-extrabold text-[#174D35]">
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

                    <div class="pt-2 text-center text-[10px] text-[#5C6658]">
                        🔒 {{ __('Secured 256-bit Razorpay Checkout • 100% Purity Guarantee') }}
                    </div>
                </div>

            </div>

        </div>
    @else
        <!-- Empty Cart State -->
        <div class="glass-card p-12 sm:p-16 rounded-2xl border border-[#E5D5A5] text-center max-w-lg mx-auto space-y-4">
            <div class="w-16 h-16 rounded-full bg-[#EEF5EE] border border-[#E5D5A5] flex items-center justify-center mx-auto text-[#174D35]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            
            <h2 class="font-heading text-xl font-bold text-[#174D35]">{{ __('Your Shopping Bag is Empty') }}</h2>
            <p class="text-xs text-[#5C6658] leading-relaxed">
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
