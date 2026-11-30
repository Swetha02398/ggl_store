@extends('site.layouts.app', ['title' => __('Secure Checkout') . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="checkoutApp()">
    
    <!-- Breadcrumb & Header -->
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-[#5C6658] mb-2 font-mono">
            <a href="{{ route('site.home') }}" class="hover:text-[#174D35]">{{ __('Home') }}</a>
            <span>/</span>
            <a href="{{ route('site.cart.index') }}" class="hover:text-[#174D35]">{{ __('View Bag') }}</a>
            <span>/</span>
            <span class="text-[#174D35] font-semibold">{{ __('Checkout') }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-heading font-bold text-[#174D35]">{{ __('Delivery & Payment') }}</h1>
        <p class="text-xs text-[#5C6658] mt-1">{{ __('Directly sourced harvest from Tamil Nadu. Safe, encrypted Razorpay checkout.') }}</p>
    </div>

    <!-- Error Alert -->
    <div x-show="errorMessage" x-cloak class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-600 text-xs flex items-center justify-between">
        <span x-text="errorMessage"></span>
        <button @click="errorMessage = ''" class="text-red-600 hover:text-red-800 font-bold ml-4">&times;</button>
    </div>

    <form id="checkout-form" @submit.prevent="submitCheckout" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Delivery Details Form (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E5D5A5] p-6 shadow-sm space-y-4 text-xs">
                
                <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-4 mb-3">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] text-xs font-bold flex items-center justify-center font-mono">1</span>
                        <h2 class="text-base font-heading font-bold text-[#174D35] tracking-wide">{{ __('Customer & Billing Information') }}</h2>
                    </div>
                    @guest('web')
                        <span class="text-[11px] text-[#5C6658]">{{ __('Have an account?') }} <a href="{{ route('site.login') }}" class="text-[#174D35] font-semibold hover:underline">{{ __('Sign In') }}</a></span>
                    @endguest
                </div>

                <!-- Customer Basic Info -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Full Name') }} *</label>
                        <input type="text" name="name" x-model="form.name" required placeholder="Subha M" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Mobile Phone') }} (10 digits) *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-[#5C6658] font-mono">+91</span>
                            <input type="tel" name="phone" x-model="form.phone" required maxlength="10" placeholder="9876543210" class="w-full bg-white border border-[#E5D5A5] rounded-xl pl-12 pr-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none font-mono">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Email Address') }} *</label>
                    <input type="email" name="email" x-model="form.email" required placeholder="subha@example.com" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                </div>

                <!-- Billing Address Header -->
                <div class="pt-2">
                    <span class="block text-[11px] font-bold text-[#174D35] uppercase tracking-wider mb-2 font-heading">{{ __('Billing Address') }}</span>
                </div>

                <!-- Address Lines -->
                <div>
                    <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Address Line 1') }} *</label>
                    <input type="text" name="address_line1" x-model="form.address_line1" required placeholder="63/31, Kamarajapuram 8th Street" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Address Line 2 (Optional)') }}</label>
                    <input type="text" name="address_line2" x-model="form.address_line2" placeholder="Near Government Hospital / Opp. Park" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                </div>

                <!-- City, State, Pincode -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('City / Town') }} *</label>
                        <input type="text" name="city" x-model="form.city" required placeholder="Pudukkottai" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('State') }} *</label>
                        <input type="text" name="state" x-model="form.state" required placeholder="Tamil Nadu" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Pincode') }} *</label>
                        <input type="text" name="pincode" x-model="form.pincode" required maxlength="6" placeholder="622001" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none font-mono">
                    </div>
                </div>

                <!-- Same Address Checkbox (Clean Warm Cream Theme) -->
                <div class="p-4 rounded-xl border-2 border-[#D5C28F] bg-[#F8F7F1] my-4 shadow-sm" style="background-color: #F8F7F1 !important; border-color: #D5C28F !important;">
                    <label class="flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" 
                               x-model="form.same_as_billing" 
                               name="same_as_billing" 
                               value="1" 
                               class="w-4 h-4 rounded text-[#174D35] border-[#D5C28F] bg-white focus:ring-[#174D35] focus:ring-offset-0 transition cursor-pointer">
                        <span class="text-[#174D35] font-bold text-xs sm:text-sm">
                            {{ __('Shipping address is the same as billing address') }}
                        </span>
                    </label>
                </div>

                <!-- Shipping Address Details Form (Revealed when unchecked) -->
                <div x-show="!form.same_as_billing" x-cloak class="space-y-4 p-4 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1]">
                    <div class="flex items-center gap-2 pb-2 border-b border-[#E5D5A5]">
                        <svg class="w-4 h-4 text-[#174D35]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <h3 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider">{{ __('Shipping Address (Destination)') }}</h3>
                    </div>

                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Shipping Address Line 1') }} *</label>
                        <input type="text" name="shipping_address_line1" x-model="form.shipping_address_line1" :required="!form.same_as_billing" placeholder="House/Flat No., Street Name" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Shipping Address Line 2 (Optional)') }}</label>
                        <input type="text" name="shipping_address_line2" x-model="form.shipping_address_line2" placeholder="Apartment, Landmark, Suite" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[#174D35] mb-1 font-semibold">{{ __('City / Town') }} *</label>
                            <input type="text" name="shipping_city" x-model="form.shipping_city" :required="!form.same_as_billing" placeholder="Pudukkottai" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[#174D35] mb-1 font-semibold">{{ __('State') }} *</label>
                            <input type="text" name="shipping_state" x-model="form.shipping_state" :required="!form.same_as_billing" placeholder="Tamil Nadu" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Pincode') }} *</label>
                            <input type="text" name="shipping_pincode" x-model="form.shipping_pincode" :required="!form.same_as_billing" maxlength="6" placeholder="622001" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none font-mono">
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div>
                    <label class="block text-[#174D35] mb-1 font-semibold">{{ __('Order Notes (Optional)') }}</label>
                    <textarea name="notes" x-model="form.notes" rows="2" placeholder="Leave at doorstep / Ring bell / Landmark notes..." class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Right: Order Items & Summary + Payment Method (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <!-- 1. Order Summary Card -->
            <div class="bg-white rounded-2xl border border-[#E5D5A5] p-6 shadow-sm space-y-5">
                <h3 class="text-sm font-heading font-bold text-[#174D35] uppercase tracking-wider border-b border-[#E5D5A5] pb-3">{{ __('Order Summary') }}</h3>

                <!-- Line Items List -->
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                    @foreach($cart->items as $item)
                        <div class="flex items-center gap-3 py-2 border-b border-[#E5D5A5]/60 last:border-0">
                            <div class="w-12 h-12 rounded-lg bg-[#F8F7F1] border border-[#E5D5A5] overflow-hidden flex-shrink-0 flex items-center justify-center">
                                <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" alt="{{ $item->product?->display_name ?? 'GGL' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-semibold text-[#292D27] truncate">{{ $item->product?->display_name }}</h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5] font-mono">{{ $item->variant?->display_label }}</span>
                                    <span class="text-[11px] text-[#5C6658]">{{ __('Qty:') }} {{ $item->quantity }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-[#174D35] font-mono">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Price Calculations -->
                <div class="space-y-2 pt-3 border-t border-[#E5D5A5] text-xs">
                    <div class="flex justify-between text-[#5C6658]">
                        <span>{{ __('Subtotal') }}</span>
                        <span class="font-mono font-semibold text-[#292D27]">₹{{ number_format($cart->subtotal, 2) }}</span>
                    </div>

                    @if($cart->discount > 0)
                        <div class="flex justify-between text-emerald-700 font-medium">
                            <span class="flex items-center gap-1">
                                <span>{{ __('Coupon') }} ({{ $cart->coupon->code }})</span>
                            </span>
                            <span class="font-mono">-₹{{ number_format($cart->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-[#5C6658]">
                        <span>{{ __('Standard Delivery') }}</span>
                        @if($cart->shipping_fee > 0)
                            <span class="text-[#174D35] font-semibold font-mono">₹{{ number_format($cart->shipping_fee, 2) }}</span>
                        @else
                            <span class="text-emerald-700 font-semibold font-mono">{{ __('FREE') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold pt-3 border-t border-[#E5D5A5]">
                        <span class="text-[#292D27]">{{ __('Total Payable') }}</span>
                        <span class="font-mono text-[#174D35] text-base">₹{{ number_format($cart->total, 2) }}</span>
                    </div>
                    <p class="text-[10px] text-[#5C6658] italic">{{ __('Inclusive of all taxes & Tamil Nadu local packaging.') }}</p>
                </div>

                <!-- Trust Badges -->
                <div class="pt-4 border-t border-[#E5D5A5] grid grid-cols-2 gap-2 text-[10px] text-[#5C6658]">
                    <div class="flex items-center gap-2">
                        <span class="text-emerald-700 font-bold text-sm">✓</span>
                        <span>100% Pure &amp; Natural</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-emerald-700 font-bold text-sm">✓</span>
                        <span>Direct Farm Sourced</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-emerald-700 font-bold text-sm">✓</span>
                        <span>Fast Courier Dispatch</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-emerald-700 font-bold text-sm">✓</span>
                        <span>GST Registered Entity</span>
                    </div>
                </div>

            </div>

            <!-- 2. Payment Method Card (Placed right below Order Summary) -->
            <div class="bg-white rounded-2xl border border-[#E5D5A5] p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-[#E5D5A5]">
                    <span class="w-7 h-7 rounded-full bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] text-xs font-bold flex items-center justify-center font-mono">2</span>
                    <h2 class="text-base font-heading font-bold text-[#174D35] tracking-wide">{{ __('Payment Method') }}</h2>
                </div>

                <div class="space-y-3">
                    @if($isRazorpayEnabled)
                    <!-- Option 1: Online Payment (Razorpay) -->
                    <label @click="form.payment_method = 'razorpay'" 
                           class="p-4 rounded-xl border-2 flex items-center justify-between cursor-pointer transition-all duration-200"
                           :class="form.payment_method === 'razorpay' ? 'border-[#174D35] bg-[#EEF3ED] ring-2 ring-[#174D35]/20 shadow-sm' : 'border-[#E5D5A5] bg-[#FDFBF7] hover:bg-[#F8F7F1] hover:border-[#174D35]/50'"
                           :style="form.payment_method === 'razorpay' ? 'background-color: #EEF3ED !important; border-color: #174D35 !important;' : 'background-color: #FFFFFF !important; border-color: #E5D5A5 !important;'">
                        <div class="flex items-center gap-3">
                            <input type="radio" 
                                   name="payment_method" 
                                   value="razorpay" 
                                   x-model="form.payment_method" 
                                   class="text-[#174D35] focus:ring-[#174D35] bg-white border-[#E5D5A5] cursor-pointer">
                            <div>
                                <span class="font-bold text-[#174D35] block text-sm">{{ __('Online Payment (Razorpay / UPI / Cards / Netbanking)') }}</span>
                                <span class="text-[11px] text-[#5C6658]">{{ __('Instant, encrypted checkout powered by Razorpay') }}</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300 flex-shrink-0">{{ __('100% Secure') }}</span>
                    </label>
                    @endif

                    @if($isCodEnabled)
                    <!-- Option 2: Cash on Delivery / Cash (COD) -->
                    <label @click="form.payment_method = 'cash'" 
                           class="p-4 rounded-xl border-2 flex items-center justify-between cursor-pointer transition-all duration-200"
                           :class="form.payment_method === 'cash' ? 'border-[#174D35] bg-[#EEF3ED] ring-2 ring-[#174D35]/20 shadow-sm' : 'border-[#E5D5A5] bg-[#FDFBF7] hover:bg-[#F8F7F1] hover:border-[#174D35]/50'"
                           :style="form.payment_method === 'cash' ? 'background-color: #EEF3ED !important; border-color: #174D35 !important;' : 'background-color: #FFFFFF !important; border-color: #E5D5A5 !important;'">
                        <div class="flex items-center gap-3">
                            <input type="radio" 
                                   name="payment_method" 
                                   value="cash" 
                                   x-model="form.payment_method" 
                                   class="text-[#174D35] focus:ring-[#174D35] bg-white border-[#E5D5A5] cursor-pointer">
                            <div>
                                <span class="font-bold text-[#174D35] block text-sm">{{ __('Cash on Delivery (Cash / COD)') }}</span>
                                <span class="text-[11px] text-[#5C6658]">{{ __('Pay in cash when your natural order is delivered at your doorstep') }}</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35]/10 text-[#174D35] border border-[#174D35]/30 flex-shrink-0">{{ __('Cash') }}</span>
                    </label>
                    @endif

                    @if(!$isRazorpayEnabled && !$isCodEnabled)
                    <div class="p-4 rounded-xl border border-red-500/30 bg-red-50 text-red-700 text-xs">
                        {{ __('No payment gateways are currently active. Please contact store administrator.') }}
                    </div>
                    @endif
                </div>

                <!-- Submit / Pay Button -->
                <div class="pt-2">
                    <button type="submit" :disabled="loading" class="w-full btn-gold py-3.5 rounded-xl text-sm font-bold shadow-gold flex items-center justify-center gap-2 transition duration-200 disabled:opacity-50">
                        <template x-if="!loading">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                <span x-text="form.payment_method === 'cash' ? '{{ __('Place Cash on Delivery Order') }} • ₹{{ number_format($cart->total, 2) }}' : '{{ __('Place Order') }} • ₹{{ number_format($cart->total, 2) }}'"></span>
                            </div>
                        </template>
                        <template x-if="loading">
                            <div class="flex items-center gap-2">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-black" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span>{{ __('Processing...') }}</span>
                            </div>
                        </template>
                    </button>
                </div>

                <!-- Test Mode Quick Helper for Local / Automated Testing -->
                <div class="pt-1 text-center">
                    <button type="button" @click="simulateDirectPayment" :disabled="loading" class="text-[11px] text-gold-400/80 hover:text-gold-300 underline font-mono">
                        [Test Mode: Simulate Immediate Successful Payment]
                    </button>
                </div>
            </div>

        </div>

    </form>
</div>

<!-- Razorpay Standard SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
function checkoutApp() {
    return {
        loading: false,
        errorMessage: '',
        form: {
            name: '{{ old("name", $user->name ?? "") }}',
            email: '{{ old("email", $user->email ?? "") }}',
            phone: '{{ old("phone", $user->phone ?? "") }}',
            address_line1: '{{ old("address_line1", $user->address ?? "") }}',
            address_line2: '{{ old("address_line2", "") }}',
            city: '{{ old("city", "Pudukkottai") }}',
            state: '{{ old("state", "Tamil Nadu") }}',
            pincode: '{{ old("pincode", "622001") }}',
            same_as_billing: true,
            shipping_address_line1: '{{ old("shipping_address_line1", "") }}',
            shipping_address_line2: '{{ old("shipping_address_line2", "") }}',
            shipping_city: '{{ old("shipping_city", "") }}',
            shipping_state: '{{ old("shipping_state", "Tamil Nadu") }}',
            shipping_pincode: '{{ old("shipping_pincode", "") }}',
            payment_method: '{{ old("payment_method", $isRazorpayEnabled ? "razorpay" : ($isCodEnabled ? "cash" : "")) }}',
            notes: '{{ old("notes", "") }}',
        },

        async submitCheckout() {
            const formEl = document.getElementById('checkout-form');
            if (window.validateForm && !window.validateForm(formEl)) {
                return;
            }

            this.loading = true;
            this.errorMessage = '';

            try {
                const response = await fetch('{{ route("site.checkout.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Error initializing checkout.');
                }

                // If Cash on Delivery, redirect immediately to thank-you page
                if (this.form.payment_method === 'cash' || data.is_cash || data.redirect_url) {
                    window.location.href = data.redirect_url || ('{{ url("/checkout/thank-you") }}/' + data.order_number);
                    return;
                }

                this.launchRazorpay(data);

            } catch (err) {
                this.errorMessage = err.message || 'Unable to place order. Please verify your details.';
                this.loading = false;
            }
        },

        launchRazorpay(data) {
            // Check if placeholder/mock keys are being used for local development
            const isMockMode = !data.key || 
                               data.key === 'rzp_test_placeholder' || 
                               (data.razorpay_order_id && (data.razorpay_order_id.startsWith('order_mock_') || data.razorpay_order_id.startsWith('order_test_')));

            // If Razorpay SDK is not loaded or running in mock mode
            if (isMockMode || typeof Razorpay === 'undefined') {
                this.fallbackVerify(data.order_number, data.razorpay_order_id, 'pay_mock_' + Date.now());
                return;
            }

            const self = this;
            const options = {
                key: data.key,
                amount: data.amount,
                currency: data.currency,
                name: 'Golden Green Leaf',
                description: 'Order #' + data.order_number,
                image: '{{ asset(config("brand.logo_dark")) }}',
                order_id: data.razorpay_order_id,
                handler: function (response) {
                    self.verifyPayment(data.order_number, response.razorpay_order_id, response.razorpay_payment_id, response.razorpay_signature);
                },
                prefill: {
                    name: data.customer.name,
                    email: data.customer.email,
                    contact: data.customer.phone
                },
                theme: {
                    color: '#C8A858'
                },
                modal: {
                    ondismiss: function () {
                        self.loading = false;
                        window.location.href = '{{ url("/checkout/failed") }}/' + data.order_number;
                    }
                }
            };

            try {
                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function (response) {
                    self.loading = false;
                    window.location.href = '{{ url("/checkout/failed") }}/' + data.order_number;
                });
                rzp.open();
            } catch (e) {
                // Mock test fallback if network blocked
                self.fallbackVerify(data.order_number, data.razorpay_order_id, 'pay_mock_' + Date.now());
            }
        },

        async verifyPayment(orderNumber, rzpOrderId, rzpPaymentId, signature) {
            try {
                const response = await fetch('{{ route("site.payment.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        order_number: orderNumber,
                        razorpay_order_id: rzpOrderId,
                        razorpay_payment_id: rzpPaymentId,
                        razorpay_signature: signature || 'sig_mock'
                    })
                });

                const resData = await response.json();
                if (resData.redirect_url) {
                    window.location.href = resData.redirect_url;
                } else {
                    window.location.href = '{{ url("/checkout/thank-you") }}/' + orderNumber;
                }
            } catch (e) {
                window.location.href = '{{ url("/checkout/thank-you") }}/' + orderNumber;
            }
        },

        fallbackVerify(orderNumber, rzpOrderId, rzpPaymentId) {
            this.verifyPayment(orderNumber, rzpOrderId, rzpPaymentId, 'mock_signature_test');
        },

        // Test mode shortcut
        async simulateDirectPayment() {
            this.loading = true;
            this.errorMessage = '';
            try {
                const response = await fetch('{{ route("site.checkout.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();
                if (!data.success) {
                    throw new Error(data.message || 'Checkout failed.');
                }

                if (this.form.payment_method === 'cash' || data.is_cash || data.redirect_url) {
                    window.location.href = data.redirect_url || ('{{ url("/checkout/thank-you") }}/' + data.order_number);
                    return;
                }

                this.fallbackVerify(data.order_number, data.razorpay_order_id, 'pay_simulated_' + Date.now());
            } catch (err) {
                this.errorMessage = err.message || 'Simulation error.';
                this.loading = false;
            }
        }
    };
}
</script>
@endsection
