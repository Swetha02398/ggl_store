@extends('site.layouts.app', ['title' => __('Payment Failed') . ' #' . $order->order_number . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14" x-data="retryApp()">
    <div class="max-w-xl mx-auto text-center space-y-6">
        
        <div class="glass-card rounded-3xl border border-red-500/30 p-8 sm:p-10 shadow-2xl relative">
            
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-500/20 border border-red-500/40 text-red-400 mb-5 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold bg-red-500/10 text-red-400 border border-red-500/30 uppercase tracking-widest mb-3">{{ __('Payment Failed') }}</span>
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-dark-text">{{ __('Payment Failed') }}</h1>
            
            <p class="text-xs sm:text-sm text-dark-muted mt-2">
                {{ __('We could not process your payment. Please try again.') }} ({{ $order->order_number }})
            </p>

            <div class="mt-6 p-4 rounded-xl bg-surface-elevated/60 border border-gold-500/15 text-left text-xs space-y-2">
                <div class="flex justify-between text-dark-muted">
                    <span>{{ __('Total') }}</span>
                    <span class="font-mono font-bold text-gold-400">₹{{ number_format($order->total, 2) }}</span>
                </div>
                <div class="flex justify-between text-dark-muted">
                    <span>{{ __('Items') }}</span>
                    <span>{{ $order->items->sum('quantity') }} {{ __('items') }}</span>
                </div>
                <div class="flex justify-between text-dark-muted">
                    <span>{{ __('Phone Number') }}</span>
                    <span>{{ $order->customer_phone }}</span>
                </div>
            </div>

            <div x-show="errorMessage" x-cloak class="mt-4 p-3 rounded-lg bg-red-500/15 border border-red-500/30 text-red-400 text-xs">
                <span x-text="errorMessage"></span>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="retryPayment" :disabled="loading" class="w-full sm:w-auto btn-gold px-8 py-3 rounded-xl text-xs font-bold shadow-gold flex items-center justify-center gap-2 disabled:opacity-50">
                    <template x-if="!loading">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>{{ __('Retry Payment') }} (₹{{ number_format($order->total, 2) }})</span>
                        </div>
                    </template>
                    <template x-if="loading">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-black" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span>{{ __('Connecting Payment Gateway...') }}</span>
                        </div>
                    </template>
                </button>

                <a href="{{ route('site.cart.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-semibold border border-gold-500/30 text-dark-muted hover:text-dark-text hover:bg-gold-500/10 transition">
                    {{ __('View Bag') }}
                </a>
            </div>

            <!-- Simulated Test Mode Verification -->
            <div class="mt-4">
                <button type="button" @click="simulateSuccess" class="text-[11px] text-gold-400/80 hover:text-gold-300 underline font-mono">
                    [Test Mode: Simulate Payment Verification & Confirm Order]
                </button>
            </div>

        </div>

    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function retryApp() {
    return {
        loading: false,
        errorMessage: '',
        orderNumber: '{{ $order->order_number }}',

        async retryPayment() {
            this.loading = true;
            this.errorMessage = '';

            try {
                const response = await fetch('{{ route("site.payment.retry", $order->order_number) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Error initializing retry.');
                }

                const isMockMode = !data.key || 
                                   data.key === 'rzp_test_placeholder' || 
                                   (data.razorpay_order_id && (data.razorpay_order_id.startsWith('order_mock_') || data.razorpay_order_id.startsWith('order_test_') || data.razorpay_order_id.startsWith('order_retry_')));

                if (isMockMode || typeof Razorpay === 'undefined') {
                    this.simulateSuccess();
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
                    handler: function (res) {
                        self.verifyPayment(res.razorpay_order_id, res.razorpay_payment_id, res.razorpay_signature);
                    },
                    prefill: {
                        name: data.customer.name,
                        email: data.customer.email,
                        contact: data.customer.phone
                    },
                    theme: { color: '#C8A858' },
                    modal: {
                        ondismiss: function () {
                            self.loading = false;
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();

            } catch (err) {
                this.errorMessage = err.message || 'Retry failed.';
                this.loading = false;
            }
        },

        async verifyPayment(rzpOrderId, rzpPaymentId, signature) {
            try {
                const response = await fetch('{{ route("site.payment.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        order_number: this.orderNumber,
                        razorpay_order_id: rzpOrderId,
                        razorpay_payment_id: rzpPaymentId,
                        razorpay_signature: signature || 'sig_mock_retry'
                    })
                });

                const resData = await response.json();
                if (resData.redirect_url) {
                    window.location.href = resData.redirect_url;
                } else {
                    window.location.href = '{{ url("/checkout/thank-you") }}/' + this.orderNumber;
                }
            } catch (e) {
                window.location.href = '{{ url("/checkout/thank-you") }}/' + this.orderNumber;
            }
        },

        simulateSuccess() {
            this.verifyPayment('order_retry_mock_' + Date.now(), 'pay_retry_mock_' + Date.now(), 'sig_retry_test');
        }
    };
}
</script>
@endsection
