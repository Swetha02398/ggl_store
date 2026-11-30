@extends('site.layouts.app', ['title' => __('Order Confirmed!') . ' #' . $order->order_number . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-3xl mx-auto space-y-8">
        
        <!-- Confirmation Hero Card -->
        <div class="glass-card rounded-3xl border border-gold-500/30 p-8 sm:p-10 text-center shadow-gold relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-green-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-500/20 border border-green-500/40 text-green-400 mb-5 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold bg-gold-500/10 text-gold-400 border border-gold-500/30 uppercase tracking-widest mb-3">{{ __('Order Confirmed!') }}</span>
            <h1 class="text-2xl sm:text-4xl font-heading font-bold gold-gradient-text">{{ __('Thank You for Your Order!') }}</h1>
            <p class="text-xs sm:text-sm text-dark-muted mt-2 max-w-lg mx-auto">
                {{ __('Your order #:order has been placed successfully.', ['order' => $order->order_number]) }}
            </p>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                @auth('web')
                    <a href="{{ route('site.orders.show', $order->order_number) }}" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold shadow-gold-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ __('View Order Details') }}</span>
                    </a>
                @endauth
                <a href="{{ route('site.products.index') }}" class="px-6 py-2.5 rounded-xl text-xs font-bold border border-gold-500/30 text-gold-300 hover:bg-gold-500/10 transition">
                    {{ __('Continue Shopping') }}
                </a>
            </div>
        </div>

        <!-- Order Summary Details -->
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 sm:p-8 space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gold-500/15 pb-4">
                <div>
                    <span class="text-[11px] text-dark-muted block">{{ __('Order Number') }}</span>
                    <span class="text-base font-mono font-bold text-gold-400">{{ $order->order_number }}</span>
                </div>
                <div class="sm:text-right">
                    <span class="text-[11px] text-dark-muted block">{{ __('Order Date') }}</span>
                    <span class="text-xs text-dark-text font-medium">{{ $order->created_at->translatedFormat('d M Y, h:i A') }}</span>
                </div>
            </div>

            <!-- Ordered Line Items -->
            <div class="space-y-3">
                <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">{{ __('Items in this Order') }}</h3>
                <div class="divide-y divide-gold-500/10">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <h4 class="text-xs font-semibold text-dark-text">{{ $item->product_name }}</h4>
                                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-dark-muted">
                                    <span class="font-mono text-gold-400/90">{{ $item->variant_label }}</span>
                                    <span>&bull;</span>
                                    <span>{{ __('Qty:') }} {{ $item->quantity }}</span>
                                    <span>&bull;</span>
                                    <span class="font-mono">₹{{ number_format($item->price, 2) }} {{ __('each') }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="text-xs font-mono font-bold text-dark-text">₹{{ number_format($item->total, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Financial Breakdown & Shipping Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-gold-500/15">
                
                <!-- Shipping & Billing Address -->
                <div class="space-y-3 text-xs text-dark-muted">
                    <div class="space-y-1.5">
                        <h4 class="font-heading font-bold text-dark-text uppercase tracking-wider text-[11px] mb-2 flex items-center gap-2">
                            <span>{{ __('Delivery Address') }}</span>
                        </h4>
                        <p class="font-semibold text-dark-text">{{ $order->customer_name }}</p>
                        <p>{{ $order->shipping_address_line1 }}</p>
                        @if($order->shipping_address_line2)
                            <p>{{ $order->shipping_address_line2 }}</p>
                        @endif
                        <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}</p>
                        <p class="font-mono pt-1 text-gold-400/90">{{ __('Phone Number') }}: +91 {{ $order->customer_phone }}</p>
                    </div>

                    @if($order->billing_address_line1 && ($order->billing_address_line1 !== $order->shipping_address_line1 || $order->billing_pincode !== $order->shipping_pincode))
                        <div class="space-y-1.5 pt-3 border-t border-gold-500/10">
                            <h4 class="font-heading font-bold text-gold-400 uppercase tracking-wider text-[10px]">{{ __('Billing Address') }}</h4>
                            <p>{{ $order->billing_address_line1 }}</p>
                            @if($order->billing_address_line2)
                                <p>{{ $order->billing_address_line2 }}</p>
                            @endif
                            <p>{{ $order->billing_city }}, {{ $order->billing_state }} - {{ $order->billing_pincode }}</p>
                        </div>
                    @endif
                </div>

                <!-- Payment & Order Totals -->
                <div class="space-y-2 text-xs bg-surface-elevated/40 p-4 rounded-xl border border-gold-500/15">
                    <div class="flex justify-between text-dark-muted">
                        <span>{{ __('Subtotal') }}</span>
                        <span class="font-mono text-dark-text">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    @if($order->discount > 0)
                        <div class="flex justify-between text-green-400 font-medium">
                            <span>{{ __('Coupon Discount') }} ({{ $order->coupon_code }})</span>
                            <span class="font-mono">-₹{{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-dark-muted">
                        <span>{{ __('Shipping Charge') }}</span>
                        @if($order->shipping_fee > 0)
                            <span class="font-mono text-gold-300 font-semibold">₹{{ number_format($order->shipping_fee, 2) }}</span>
                        @else
                            <span class="font-mono text-green-400 font-semibold">{{ __('FREE') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-gold-500/20 text-dark-text">
                        <span>{{ __('Total') }}</span>
                        <span class="font-mono text-gold-400 text-base">₹{{ number_format($order->total, 2) }}</span>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-gold-500/10">
                        <span class="text-[10px] text-dark-muted">{{ __('Payment Method') }}:</span>
                        @php
                            $latestPayment = $order->payments()->latest()->first();
                            $payGateway = $order->payment_method ?? $latestPayment?->payment_gateway ?? 'razorpay';
                            $payStatus = $latestPayment?->status ?? 'pending';
                        @endphp
                        @if($payGateway === 'cash')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">{{ __('Cash on Delivery') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-green-500/10 text-green-400 border border-green-500/30">{{ __('Online (Razorpay)') }}</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-dark-muted">{{ __('Payment Status') }}:</span>
                        @if($payGateway === 'cash')
                            <span class="text-[10px] font-mono text-gold-400/90 font-medium">{{ __('Pay ₹:total on delivery', ['total' => number_format($order->total, 2)]) }}</span>
                        @elseif($payStatus === 'paid')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-green-500/10 text-green-400 border border-green-500/30">{{ __('Paid') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">{{ __($payStatus) }}</span>
                        @endif
                    </div>
                </div>

            </div>

        </div>

        <!-- Help / Support Info -->
        <div class="p-4 rounded-xl border border-gold-500/15 bg-surface-elevated/30 flex items-center justify-between text-xs text-dark-muted">
            <div class="flex items-center gap-3">
                <span class="text-gold-400 font-bold">{{ __('Need Help?') }}</span>
                <span>{{ __('Contact customer care at :email or call :phone', ['email' => config('brand.emails.support'), 'phone' => config('brand.phones.primary')]) }}</span>
            </div>
            <span class="hidden sm:inline font-mono text-[10px]">GSTIN: {{ config('brand.gstin') }}</span>
        </div>

    </div>
</div>
@endsection
