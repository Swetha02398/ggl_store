@extends('site.layouts.app', ['title' => __('Payment Failed') . ' #' . $order->order_number . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14" x-data="retryApp()">
    <div class="max-w-xl mx-auto text-center space-y-6">
        
        <div class="bg-white rounded-3xl border border-red-300 p-8 sm:p-10 shadow-sm relative">
            
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 border border-red-300 text-red-600 mb-5 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>

            <span class="inline-block px-3 py-1 rounded-full text-xs font-mono font-bold bg-red-100 text-red-700 border border-red-300 uppercase tracking-widest mb-3">{{ __('Payment Failed') }}</span>
            <h1 class="text-2xl sm:text-3xl font-heading font-bold text-[#174D35]">{{ __('Payment Failed') }}</h1>
            
            <p class="text-xs sm:text-sm text-[#5C6658] mt-2">
                {{ __('We could not process your payment. Please try again.') }} ({{ $order->order_number }})
            </p>

            <div class="mt-6 p-4 rounded-xl bg-[#F8F7F1] border border-[#E5D5A5] text-left text-xs space-y-2">
                <div class="flex justify-between text-[#5C6658]">
                    <span>{{ __('Total') }}</span>
                    <span class="font-mono font-bold text-[#174D35]">₹{{ number_format($order->total, 2) }}</span>
                </div>
                <div class="flex justify-between text-[#5C6658]">
                    <span>{{ __('Items') }}</span>
                    <span class="text-[#292D27] font-medium">{{ $order->items->sum('quantity') }} {{ __('items') }}</span>
                </div>
                <div class="flex justify-between text-[#5C6658]">
                    <span>{{ __('Phone Number') }}</span>
                    <span class="text-[#292D27] font-mono">{{ $order->customer_phone }}</span>
                </div>
            </div>

            <div x-show="errorMessage" x-cloak class="mt-4 p-3 rounded-lg bg-red-100 border border-red-300 text-red-700 text-xs">
                <span x-text="errorMessage"></span>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="retryPayment" :disabled="loading" class="w-full sm:w-auto btn-gold px-8 py-3 rounded-xl text-xs font-bold shadow-sm flex items-center justify-center gap-2 disabled:opacity-50">
                    <template x-if="!loading">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>{{ __('Retry Payment') }} (₹{{ number_format($order->total, 2) }})</span>
                        </div>
                    </template>
                    <template x-if="loading">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                            <span>{{ __('Connecting Payment Gateway...') }}</span>
                        </div>
                    </template>
                </button>

                <a href="{{ route('site.cart.index') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-semibold border border-[#174D35]/40 text-[#174D35] hover:bg-[#EEF3ED] transition">
                    {{ __('View Bag') }}
                </a>
            </div>

            <!-- Simulated Test Mode Verification -->
            <div class="mt-4">
                <button type="button" @click="simulateSuccess" class="text-[11px] text-[#C5A04A] hover:text-[#174D35] underline font-mono">
                    [{{ __('Test Mode: Simulate Payment Verification & Confirm Order') }}]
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
                                   data.key.toLowerCase().includes('placeholder') || 
                                   data.key.toLowerCase().includes('dummy');

                if (isMockMode) {
                    this.fallbackVerify(data.order_number, data.razorpay_order_id, 'pay_mock_' + Date.now());
                    return;
                }

                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency || 'INR',
                    name: 'Golden Green Leaf',
                    description: 'Retry Payment for Order #' + data.order_number,
                    order_id: data.razorpay_order_id,
                    handler: (res) => {
                        this.verifyPayment(res);
                    },
                    modal: {
                        ondismiss: () => {
                            this.loading = false;
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();

            } catch (err) {
                this.errorMessage = err.message || 'Failed to retry payment.';
                this.loading = false;
            }
        },

        async verifyPayment(rzpResponse) {
            try {
                const response = await fetch('{{ route("site.payment.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        razorpay_payment_id: rzpResponse.razorpay_payment_id,
                        razorpay_order_id: rzpResponse.razorpay_order_id,
                        razorpay_signature: rzpResponse.razorpay_signature,
                        order_number: this.orderNumber
                    })
                });

                const data = await response.json();
                if (data.success && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    throw new Error(data.message || 'Payment verification failed.');
                }
            } catch (err) {
                this.errorMessage = err.message || 'Verification failed.';
                this.loading = false;
            }
        },

        fallbackVerify(orderNumber, razorpayOrderId, mockPaymentId) {
            this.verifyPayment({
                razorpay_payment_id: mockPaymentId,
                razorpay_order_id: razorpayOrderId,
                razorpay_signature: 'mock_signature_test_mode'
            });
        },

        simulateSuccess() {
            this.loading = true;
            this.fallbackVerify(this.orderNumber, 'order_simulated_' + Date.now(), 'pay_simulated_' + Date.now());
        }
    };
}
</script>
@endsection
