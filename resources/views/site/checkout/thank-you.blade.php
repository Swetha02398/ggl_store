@extends('site.layouts.app', ['title' => __('Order Confirmed!') . ' #' . $order->order_number . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-3xl mx-auto space-y-8">
        
        <!-- Confirmation Hero Card -->
        <div class="bg-white rounded-3xl border border-[#E5D5A5] p-8 sm:p-10 text-center shadow-sm relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-[#174D35]/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-[#C5A04A]/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] mb-5 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5] uppercase tracking-widest mb-3">{{ __('Order Confirmed!') }}</span>
            <h1 class="text-2xl sm:text-4xl font-heading font-bold text-[#174D35]">{{ __('Thank You for Your Order!') }}</h1>
            <p class="text-xs sm:text-sm text-[#5C6658] mt-2 max-w-lg mx-auto">
                {{ __('Your order #:order has been placed successfully.', ['order' => $order->order_number]) }}
            </p>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                @auth('web')
                    <a href="{{ route('site.orders.show', $order->order_number) }}" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ __('View Order Details') }}</span>
                    </a>
                @endauth
                <a href="{{ route('site.products.index') }}" class="px-6 py-2.5 rounded-xl text-xs font-bold border border-[#174D35]/40 text-[#174D35] hover:bg-[#EEF3ED] transition">
                    {{ __('Continue Shopping') }}
                </a>
            </div>
        </div>

        <!-- Order Summary Details -->
        <div class="bg-white rounded-2xl border border-[#E5D5A5] p-6 sm:p-8 space-y-6 shadow-sm">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E5D5A5] pb-4">
                <div>
                    <span class="text-[11px] text-[#5C6658] block">{{ __('Order Number') }}</span>
                    <span class="text-base font-mono font-bold text-[#174D35]">{{ $order->order_number }}</span>
                </div>
                <div class="sm:text-right">
                    <span class="text-[11px] text-[#5C6658] block">{{ __('Order Date') }}</span>
                    <span class="text-xs text-[#292D27] font-medium">{{ $order->created_at->translatedFormat('d M Y, h:i A') }}</span>
                </div>
            </div>

            <!-- Ordered Line Items -->
            <div class="space-y-3">
                <h3 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider">{{ __('Items in this Order') }}</h3>
                <div class="divide-y divide-[#E5D5A5]/60">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <h4 class="text-xs font-semibold text-[#292D27]">{{ $item->product_name }}</h4>
                                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-[#5C6658]">
                                    <span class="font-mono text-[#174D35] font-semibold bg-[#EEF3ED] px-1.5 py-0.5 rounded text-[10px] border border-[#E5D5A5]">{{ $item->variant_label }}</span>
                                    <span>&bull;</span>
                                    <span>{{ __('Qty:') }} {{ $item->quantity }}</span>
                                    <span>&bull;</span>
                                    <span class="font-mono">₹{{ number_format($item->price, 2) }} {{ __('each') }}</span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="text-xs font-mono font-bold text-[#174D35]">₹{{ number_format($item->total, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Financial Breakdown & Shipping Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-[#E5D5A5]">
                
                <!-- Shipping & Billing Address -->
                <div class="space-y-3 text-xs text-[#5C6658]">
                    <div class="space-y-1.5">
                        <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[11px] mb-2 flex items-center gap-2">
                            <span>{{ __('Delivery Address') }}</span>
                        </h4>
                        <p class="font-semibold text-[#292D27]">{{ $order->customer_name }}</p>
                        <p>{{ $order->shipping_address_line1 }}</p>
                        @if($order->shipping_address_line2)
                            <p>{{ $order->shipping_address_line2 }}</p>
                        @endif
                        <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} - {{ $order->shipping_pincode }}</p>
                        <p class="font-mono pt-1 text-[#174D35] font-semibold">{{ __('Phone Number') }}: +91 {{ $order->customer_phone }}</p>
                    </div>

                    @if($order->billing_address_line1 && ($order->billing_address_line1 !== $order->shipping_address_line1 || $order->billing_pincode !== $order->shipping_pincode))
                        <div class="space-y-1.5 pt-3 border-t border-[#E5D5A5]">
                            <h4 class="font-heading font-bold text-[#174D35] uppercase tracking-wider text-[10px]">{{ __('Billing Address') }}</h4>
                            <p>{{ $order->billing_address_line1 }}</p>
                            @if($order->billing_address_line2)
                                <p>{{ $order->billing_address_line2 }}</p>
                            @endif
                            <p>{{ $order->billing_city }}, {{ $order->billing_state }} - {{ $order->billing_pincode }}</p>
                        </div>
                    @endif
                </div>

                <!-- Payment & Order Totals (User Box 1) -->
                <div class="space-y-2 text-xs bg-[#F8F7F1] p-4 rounded-xl border border-[#E5D5A5] shadow-sm">
                    <div class="flex justify-between text-[#5C6658]">
                        <span>{{ __('Subtotal') }}</span>
                        <span class="font-mono text-[#292D27] font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-700 font-medium">
                            <span>{{ __('Coupon Discount') }} ({{ $order->coupon_code }})</span>
                            <span class="font-mono">-₹{{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-[#5C6658]">
                        <span>{{ __('Shipping Charge') }}</span>
                        @if($order->shipping_fee > 0)
                            <span class="font-mono text-[#174D35] font-semibold">₹{{ number_format($order->shipping_fee, 2) }}</span>
                        @else
                            <span class="font-mono text-emerald-700 font-semibold">{{ __('FREE') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-[#E5D5A5] text-[#292D27]">
                        <span>{{ __('Total') }}</span>
                        <span class="font-mono text-[#174D35] text-base">₹{{ number_format($order->total, 2) }}</span>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-[#E5D5A5]">
                        <span class="text-[10px] text-[#5C6658]">{{ __('Payment Method') }}:</span>
                        @php
                            $latestPayment = $order->payments()->latest()->first();
                            $payGateway = $order->payment_method ?? $latestPayment?->payment_gateway ?? 'razorpay';
                            $payStatus = $latestPayment?->status ?? 'pending';
                        @endphp
                        @if($payGateway === 'cash')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35]/10 text-[#174D35] border border-[#174D35]/30">{{ __('Cash on Delivery') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">{{ __('Online (Razorpay)') }}</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-[10px] text-[#5C6658]">{{ __('Payment Status') }}:</span>
                        @if($payGateway === 'cash')
                            <span class="text-[10px] font-mono text-[#174D35] font-semibold">{{ __('Pay ₹:total on delivery', ['total' => number_format($order->total, 2)]) }}</span>
                        @elseif($payStatus === 'paid')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">{{ __('Paid') }}</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35]/10 text-[#174D35] border border-[#174D35]/30">{{ __($payStatus) }}</span>
                        @endif
                    </div>
                </div>

            </div>

        </div>

        <!-- Help / Support Info (User Box 2) -->
        <div class="p-4 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#5C6658] shadow-sm">
            <div class="flex items-center gap-3">
                <span class="text-[#174D35] font-bold">{{ __('Need Help?') }}</span>
                <span>{{ __('Contact customer care at :email or call :phone', ['email' => config('brand.emails.support'), 'phone' => config('brand.phones.primary')]) }}</span>
            </div>
            <span class="hidden sm:inline font-mono text-[10px] text-[#5C6658]">GSTIN: {{ config('brand.gstin') }}</span>
        </div>

    </div>
</div>
@endsection
