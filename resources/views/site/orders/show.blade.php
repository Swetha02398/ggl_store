@extends('site.layouts.app', ['title' => __('Order Details') . ' #' . $order->order_number . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Breadcrumb & Top Bar -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-dark-muted mb-2 font-mono">
                <a href="{{ route('site.home') }}" class="hover:text-gold-400">{{ __('Home') }}</a>
                <span>/</span>
                <a href="{{ route('site.orders.history') }}" class="hover:text-gold-400">{{ __('My Orders') }}</a>
                <span>/</span>
                <span class="text-gold-400 font-bold">{{ $order->order_number }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-heading font-bold gold-gradient-text">{{ __('Order Details') }}</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('site.orders.history') }}" class="px-4 py-2 text-xs font-semibold rounded-xl border border-gold-500/20 text-dark-muted hover:text-dark-text hover:bg-gold-500/10 transition">
                &larr; {{ __('Back to Orders') }}
            </a>
        </div>
    </div>

    @php
        $statuses = ['Confirmed', 'Packed', 'Shipped', 'Delivered'];
        $currentStatus = $order->status;
        $isCancelled = ($currentStatus === 'Cancelled');
        $currentIndex = array_search($currentStatus, $statuses);
        if ($currentIndex === false && !$isCancelled) {
            $currentIndex = 0;
        }
    @endphp

    <!-- Visual Status Stepper (Luxury Dark Gold / Leaf Green) -->
    <div class="glass-card rounded-2xl border border-gold-500/25 p-6 sm:p-8 mb-8 shadow-gold-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-widest">{{ __('Shipment Stepper') }}</h2>
            <span class="text-xs font-mono text-dark-muted">{{ __('Order Status') }}: <strong class="text-gold-400">{{ __($currentStatus) }}</strong></span>
        </div>

        @if($isCancelled)
            <div class="p-4 rounded-xl bg-red-500/15 border border-red-500/30 text-red-400 text-xs text-center font-semibold">
                {{ __('This order has been cancelled. Any payment debited will be refunded to your source account.') }}
            </div>
        @else
            <!-- Responsive Stepper -->
            <div class="relative">
                <!-- Background Line -->
                <div class="hidden sm:block absolute top-1/2 left-8 right-8 -translate-y-1/2 h-1 bg-surface-elevated border border-gold-500/20 rounded-full z-0">
                    <!-- Dynamic Progress Line -->
                    <div class="h-full bg-gradient-to-r from-gold-500 via-green-500 to-green-400 rounded-full transition-all duration-500"
                         style="width: {{ $currentIndex === 0 ? '5%' : ($currentIndex === 1 ? '38%' : ($currentIndex === 2 ? '70%' : '100%')) }};">
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 relative z-10">
                    @foreach($statuses as $index => $step)
                        @php
                            $isPassed = ($currentIndex !== false && $index <= $currentIndex);
                            $isCurrent = ($index === $currentIndex);
                        @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-mono font-bold text-xs transition duration-300 {{ $isPassed ? 'bg-gradient-to-br from-green-500 to-green-600 text-black shadow-glow-green border-2 border-green-300' : 'bg-surface-elevated text-dark-muted border border-gold-500/30' }}">
                                @if($isPassed)
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <span>{{ $index + 1 }}</span>
                                @endif
                            </div>
                            <span class="mt-2 text-xs font-bold {{ $isCurrent ? 'gold-gradient-text' : ($isPassed ? 'text-green-400' : 'text-dark-muted') }}">{{ __($step) }}</span>
                            <span class="text-[10px] text-dark-muted/80 mt-0.5">
                                @if($step === 'Confirmed') {{ __('Confirmed') }}
                                @elseif($step === 'Packed') {{ __('Packed') }}
                                @elseif($step === 'Shipped') {{ __('Shipped') }}
                                @elseif($step === 'Delivered') {{ __('Delivered') }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Courier & Tracking Information Box -->
        @if($order->courier_name || $order->tracking_number)
            <div class="mt-8 pt-6 border-t border-gold-500/20 bg-surface-elevated/40 p-4 rounded-xl border border-gold-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"/></svg>
                    </div>
                    <div>
                        <span class="text-[11px] text-dark-muted block">Courier Partner & Tracking ID</span>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs font-bold text-dark-text">{{ $order->courier_name ?? 'Standard Dispatch' }}</span>
                            @if($order->tracking_number)
                                <span class="px-2 py-0.5 rounded bg-surface border border-gold-500/30 text-gold-400 font-mono text-xs font-semibold">{{ $order->tracking_number }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @if($order->tracking_url)
                    <div>
                        <a href="{{ $order->tracking_url }}" target="_blank" rel="noopener noreferrer" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl inline-flex items-center gap-2 shadow-gold-sm">
                            <span>Track on {{ $order->courier_name ?? 'Courier Site' }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Order Items & Billing Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Line items (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-3">Package Contents</h3>

                <div class="divide-y divide-gold-500/10">
                    @foreach($order->items as $item)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-surface-elevated border border-gold-500/20 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                    <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="text-xs font-semibold text-dark-text">{{ $item->product_name }}</h4>
                                    <div class="flex items-center gap-2 mt-0.5 text-[11px] text-dark-muted">
                                        <span class="px-1.5 py-0.2 rounded bg-gold-500/10 text-gold-400 font-mono text-[10px]">{{ $item->variant_label }}</span>
                                        <span>SKU: {{ $item->sku }}</span>
                                        <span>&bull;</span>
                                        <span>Qty: {{ $item->quantity }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-mono font-bold text-gold-400">₹{{ number_format($item->total, 2) }}</span>
                                <span class="text-[10px] text-dark-muted block">₹{{ number_format($item->price, 2) }} each</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Audit Timeline -->
            @if($order->statusHistory->isNotEmpty())
                <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                    <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-3">Activity & Dispatch History</h3>
                    <div class="space-y-4">
                        @foreach($order->statusHistory as $hist)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 rounded-full bg-gold-400 mt-1.5 flex-shrink-0"></div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-dark-text">{{ $hist->status }}</span>
                                        <span class="text-[10px] text-dark-muted font-mono">{{ $hist->created_at->format('d M Y, h:i A') }}</span>
                                    </div>
                                    @if($hist->comment)
                                        <p class="text-[11px] text-dark-muted mt-0.5">{{ $hist->comment }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Shipping Address & Financials (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Shipping Details -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-3 text-xs">
                <h3 class="font-heading font-bold gold-gradient-text uppercase tracking-wider text-xs border-b border-gold-500/15 pb-2">Delivery Address</h3>
                <p class="font-semibold text-dark-text">{{ $order->customer_name }}</p>
                <p class="text-dark-muted">{{ $order->shipping_address_line1 }}</p>
                @if($order->shipping_address_line2)
                    <p class="text-dark-muted">{{ $order->shipping_address_line2 }}</p>
                @endif
                <p class="text-dark-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}</p>
                
                @if($order->billing_address_line1 && ($order->billing_address_line1 !== $order->shipping_address_line1 || $order->billing_pincode !== $order->shipping_pincode))
                    <div class="pt-2 border-t border-gold-500/10">
                        <h4 class="font-bold text-gold-400 text-[10px] uppercase tracking-wider mb-1">Billing Address</h4>
                        <p class="text-dark-muted">{{ $order->billing_address_line1 }}</p>
                        @if($order->billing_address_line2)
                            <p class="text-dark-muted">{{ $order->billing_address_line2 }}</p>
                        @endif
                        <p class="text-dark-muted">{{ $order->billing_city }}, {{ $order->billing_state }} - {{ $order->billing_pincode }}</p>
                    </div>
                @endif

                <div class="pt-2 border-t border-gold-500/10 text-dark-muted">
                    <p class="font-mono">Phone: +91 {{ $order->customer_phone }}</p>
                    <p>Email: {{ $order->customer_email }}</p>
                </div>
            </div>

            <!-- Price Breakdown -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-3 text-xs">
                <h3 class="font-heading font-bold gold-gradient-text uppercase tracking-wider text-xs border-b border-gold-500/15 pb-2">Payment Details</h3>
                
                <div class="flex justify-between text-dark-muted">
                    <span>Subtotal</span>
                    <span class="font-mono text-dark-text">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>

                @if($order->discount > 0)
                    <div class="flex justify-between text-green-400 font-medium">
                        <span>Coupon ({{ $order->coupon_code }})</span>
                        <span class="font-mono">-₹{{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif

                <div class="flex justify-between text-dark-muted">
                    <span>Shipping</span>
                    @if((float)$order->shipping_fee > 0)
                        <span class="font-mono text-gold-300 font-semibold">₹{{ number_format($order->shipping_fee, 2) }}</span>
                    @else
                        <span class="font-mono text-green-400 font-semibold">FREE</span>
                    @endif
                </div>

                <div class="flex justify-between text-sm font-bold pt-2 border-t border-gold-500/20 text-dark-text">
                    <span>Total Amount</span>
                    <span class="font-mono text-gold-400">₹{{ number_format($order->total, 2) }}</span>
                </div>

                <div class="pt-2 flex items-center justify-between">
                    @php
                        $orderPayment = $order->payments()->latest()->first();
                        $isCash = ($order->payment_method === 'cash' || $orderPayment?->payment_gateway === 'cash');
                    @endphp
                    @if($isCash)
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">
                            Cash on Delivery (COD)
                        </span>
                    @elseif($orderPayment?->status === 'paid')
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-green-500/10 text-green-400 border border-green-500/30">
                            Paid via Razorpay
                        </span>
                    @else
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">
                            Payment {{ ucfirst($orderPayment?->status ?? 'pending') }}
                        </span>
                    @endif
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
