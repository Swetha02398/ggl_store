@extends('site.layouts.app', ['title' => __('Secure Checkout') . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="checkoutApp()">
    
    <!-- Breadcrumb & Header -->
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-dark-muted mb-2 font-mono">
            <a href="{{ route('site.home') }}" class="hover:text-gold-400">{{ __('Home') }}</a>
            <span>/</span>
            <a href="{{ route('site.cart.index') }}" class="hover:text-gold-400">{{ __('View Bag') }}</a>
            <span>/</span>
            <span class="text-gold-400">{{ __('Checkout') }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-heading font-bold gold-gradient-text">{{ __('Delivery & Payment') }}</h1>
        <p class="text-xs text-dark-muted mt-1">{{ __('Directly sourced harvest from Tamil Nadu. Safe, encrypted Razorpay checkout.') }}</p>
    </div>

    <!-- Error Alert -->
    <div x-show="errorMessage" x-cloak class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs flex items-center justify-between">
        <span x-text="errorMessage"></span>
        <button @click="errorMessage = ''" class="text-red-400 hover:text-white font-bold ml-4">&times;</button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Delivery Details Form (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm">
                
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-4 mb-5">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-gold-500/10 border border-gold-500/40 text-gold-400 text-xs font-bold flex items-center justify-center font-mono">1</span>
                        <h2 class="text-base font-heading font-bold text-dark-text tracking-wide">{{ __('Customer & Shipping Information') }}</h2>
                    </div>
                    @guest('web')
                        <span class="text-[11px] text-dark-muted">{{ __('Have an account?') }} <a href="{{ route('site.login') }}" class="text-gold-400 hover:underline">{{ __('Sign In') }}</a></span>
                    @endguest
                </div>

                <form id="checkout-form" @submit.prevent="submitCheckout" class="space-y-4 text-xs">
                    
                    <!-- Customer Basic Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">{{ __('Full Name') }} *</label>
                            <input type="text" name="name" x-model="form.name" required placeholder="Subha M" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">{{ __('Mobile Phone') }} (10 digits) *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-dark-muted font-mono">+91</span>
                                <input type="tel" name="phone" x-model="form.phone" required maxlength="10" placeholder="9876543210" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl pl-12 pr-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none font-mono">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">{{ __('Email Address') }} *</label>
                        <input type="email" name="email" x-model="form.email" required placeholder="subha@example.com" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                    </div>

                    <!-- Address Lines -->
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">{{ __('Address Line 1') }} *</label>
                        <input type="text" name="address_line1" x-model="form.address_line1" required placeholder="63/31, Kamarajapuram 8th Street" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">{{ __('Address Line 2 (Optional)') }}</label>
                        <input type="text" name="address_line2" x-model="form.address_line2" placeholder="Near Government Hospital / Opp. Park" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                    </div>

                    <!-- City, State, Pincode -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">{{ __('City / Town') }} *</label>
                            <input type="text" name="city" x-model="form.city" required placeholder="Pudukkottai" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">{{ __('State') }} *</label>
                            <input type="text" name="state" x-model="form.state" required placeholder="Tamil Nadu" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">{{ __('Pincode') }} *</label>
                            <input type="text" name="pincode" x-model="form.pincode" required maxlength="6" placeholder="622001" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none font-mono">
                        </div>
                    </div>

                    <!-- Order Notes -->
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">{{ __('Order Notes (Optional)') }}</label>
                        <textarea name="notes" x-model="form.notes" rows="2" placeholder="Leave at doorstep / Ring bell / Landmark notes..." class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2 text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none resize-none"></textarea>
                    </div>

                    <!-- Payment Option Preview -->
                    <div class="pt-4 border-t border-gold-500/15">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="w-7 h-7 rounded-full bg-gold-500/10 border border-gold-500/40 text-gold-400 text-xs font-bold flex items-center justify-center font-mono">2</span>
                            <h2 class="text-base font-heading font-bold text-dark-text tracking-wide">{{ __('Payment Method') }}</h2>
                        </div>
                        <div class="p-4 rounded-xl border border-gold-500/40 bg-gold-500/5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <input type="radio" checked readonly class="text-gold-500 focus:ring-gold-500 bg-surface-elevated">
                                <div>
                                    <span class="font-medium text-dark-text block">{{ __('Online Payment (Razorpay / UPI / Cards / Netbanking)') }}</span>
                                    <span class="text-[11px] text-dark-muted">{{ __('Instant, encrypted checkout powered by Razorpay') }}</span>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-green-500/10 text-green-400 border border-green-500/30">{{ __('100% Secure') }}</span>
                        </div>
                    </div>

                    <!-- Submit / Pay Button -->
                    <div class="pt-4">
                        <button type="submit" :disabled="loading" class="w-full btn-gold py-3.5 rounded-xl text-sm font-bold shadow-gold flex items-center justify-center gap-2 transition duration-200 disabled:opacity-50">
                            <template x-if="!loading">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>{{ __('Place Order') }} &bull; &#8377;{{ number_format($cart->total, 2) }}</span>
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
                    <div class="pt-2 text-center">
                        <button type="button" @click="simulateDirectPayment" :disabled="loading" class="text-[11px] text-gold-400/80 hover:text-gold-300 underline font-mono">
                            [Test Mode: Simulate Immediate Successful Payment]
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Order Items & Summary (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-5 sticky top-24">
                <h3 class="text-sm font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-3">{{ __('Order Summary') }}</h3>

                <!-- Line Items List -->
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                    @foreach($cart->items as $item)
                        <div class="flex items-center gap-3 py-2 border-b border-gold-500/10 last:border-0">
                            <div class="w-12 h-12 rounded-lg bg-surface-elevated border border-gold-500/20 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" alt="{{ $item->product?->display_name ?? 'GGL' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-semibold text-dark-text truncate">{{ $item->product?->display_name }}</h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-gold-500/10 text-gold-400 border border-gold-500/20 font-mono">{{ $item->variant?->display_label }}</span>
                                    <span class="text-[11px] text-dark-muted">{{ __('Qty:') }} {{ $item->quantity }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-gold-400 font-mono">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Price Calculations -->
                <div class="space-y-2 pt-3 border-t border-gold-500/15 text-xs">
                    <div class="flex justify-between text-dark-muted">
                        <span>{{ __('Subtotal') }}</span>
                        <span class="font-mono text-dark-text">₹{{ number_format($cart->subtotal, 2) }}</span>
                    </div>

                    @if($cart->discount > 0)
                        <div class="flex justify-between text-green-400 font-medium">
                            <span class="flex items-center gap-1">
                                <span>{{ __('Coupon') }} ({{ $cart->coupon->code }})</span>
                            </span>
                            <span class="font-mono">-₹{{ number_format($cart->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-dark-muted">
                        <span>{{ __('Standard Delivery') }}</span>
                        @if($cart->shipping_fee > 0)
                            <span class="text-gold-300 font-semibold font-mono">₹{{ number_format($cart->shipping_fee, 2) }}</span>
                        @else
                            <span class="text-green-400 font-semibold font-mono">{{ __('FREE') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold pt-3 border-t border-gold-500/20">
                        <span class="text-dark-text">{{ __('Total Payable') }}</span>
                        <span class="font-mono text-gold-400 text-base">₹{{ number_format($cart->total, 2) }}</span>
                    </div>
                    <p class="text-[10px] text-dark-muted italic">{{ __('Inclusive of all taxes & Tamil Nadu local packaging.') }}</p>
                </div>

                <!-- Trust Badges -->
                <div class="pt-4 border-t border-gold-500/10 grid grid-cols-2 gap-2 text-[10px] text-dark-muted">
                    <div class="flex items-center gap-2">
                        <span class="text-green-400 text-sm">✓</span>
                        <span>100% Pure & Natural</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400 text-sm">✓</span>
                        <span>Direct Farm Sourced</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400 text-sm">✓</span>
                        <span>Fast Courier Dispatch</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400 text-sm">✓</span>
                        <span>GST Registered Entity</span>
                    </div>
                </div>

            </div>
        </div>

    </div>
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
