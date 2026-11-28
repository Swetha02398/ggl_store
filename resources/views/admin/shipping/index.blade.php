@extends('admin.layouts.admin', ['title' => 'Shipping Charges & Delivery Rates'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Fulfillment</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Shipping Charges & Delivery Rates</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Configure default shipping fees, free shipping order thresholds, delivery timelines, and courier partners.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-leaf-500/10 text-leaf-400 border border-leaf-500/30">
                <span class="w-2 h-2 rounded-full bg-leaf-400 animate-pulse"></span>
                Active Shipping Rules
            </span>
        </div>
    </div>

    <!-- Main Configuration Form -->
    <form action="{{ route('admin.shipping.update') }}" method="POST" class="space-y-6 text-xs">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left 2 Cols: Form Inputs -->
            <div class="lg:col-span-2 space-y-6">

                <!-- 1. Rates & Free Shipping Rule -->
                <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-5">
                    <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-gold-400 font-mono font-bold text-sm">01</span>
                            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Fee Structure & Free Shipping</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Default Shipping Fee -->
                        <div>
                            <label class="block text-dark-muted mb-1.5 font-medium">
                                Standard Shipping Fee (₹) *
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gold-400 font-mono font-bold text-sm pointer-events-none">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="shipping_fee_default" 
                                       id="shipping_fee_default"
                                       value="{{ old('shipping_fee_default', $shipping['shipping_fee_default']) }}" 
                                       required 
                                       class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl pl-9 pr-3.5 py-2.5 text-dark-text font-mono font-semibold focus:border-gold-400 focus:outline-none">
                            </div>
                            <span class="text-[10px] text-dark-muted mt-1.5 block">Standard delivery fee charged to the customer at checkout (Set 0.00 for 100% free shipping).</span>
                        </div>

                        <!-- Free Shipping Threshold -->
                        <div>
                            <label class="block text-dark-muted mb-1.5 font-medium">
                                Free Shipping Order Threshold (₹) *
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gold-400 font-mono font-bold text-sm pointer-events-none">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="shipping_free_threshold" 
                                       id="shipping_free_threshold"
                                       value="{{ old('shipping_free_threshold', $shipping['shipping_free_threshold']) }}" 
                                       required 
                                       class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl pl-9 pr-3.5 py-2.5 text-dark-text font-mono font-semibold focus:border-gold-400 focus:outline-none">
                            </div>
                            <span class="text-[10px] text-dark-muted mt-1.5 block">Orders with cart value equal to or above this amount automatically qualify for free shipping.</span>
                        </div>
                    </div>

                    <!-- Free Shipping Rule Toggle -->
                    <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/40 flex items-start gap-3">
                        <input type="checkbox" 
                               name="shipping_enable_free" 
                               id="shipping_enable_free" 
                               value="1" 
                               {{ $shipping['shipping_enable_free'] == '1' ? 'checked' : '' }} 
                               class="mt-0.5 rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                        <div>
                            <label for="shipping_enable_free" class="font-bold text-dark-text cursor-pointer block text-xs">
                                Enable Free Shipping Over Threshold
                            </label>
                            <span class="text-[11px] text-dark-muted">
                                If checked, orders matching or exceeding the threshold amount will have ₹0.00 delivery fee applied automatically.
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 2. Delivery Timeline & Courier Partners -->
                <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-5">
                    <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-gold-400 font-mono font-bold text-sm">02</span>
                            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Delivery Timelines & Supported Couriers</h2>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Estimated Delivery Timeline (English)</label>
                            <input type="text" 
                                   name="shipping_estimated_days" 
                                   value="{{ old('shipping_estimated_days', $shipping['shipping_estimated_days']) }}" 
                                   placeholder="e.g. 2 - 4 Business Days in Tamil Nadu, 4 - 7 Days across India" 
                                   class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">Displayed on product details & checkout screens.</span>
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">டெலிவரி கால அளவு (Tamil)</label>
                            <input type="text" 
                                   name="shipping_estimated_days_ta" 
                                   value="{{ old('shipping_estimated_days_ta', $shipping['shipping_estimated_days_ta']) }}" 
                                   placeholder="எ.கா. தமிழ்நாட்டிற்குள் 2 - 4 வேலை நாட்கள், பிற மாநிலங்களுக்கு 4 - 7 நாட்கள்" 
                                   class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Active Courier Partners</label>
                            <input type="text" 
                                   name="shipping_couriers" 
                                   value="{{ old('shipping_couriers', $shipping['shipping_couriers']) }}" 
                                   placeholder="ST Courier, Professional Courier, DTDC, India Post" 
                                   class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">Comma-separated list of courier services used for dispatch.</span>
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Shipping & Packaging Notes (Customer View)</label>
                            <textarea name="shipping_notes" 
                                      rows="3" 
                                      class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none"
                                      placeholder="Note shown on checkout page...">{{ old('shipping_notes', $shipping['shipping_notes']) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="submit" class="btn-gold px-8 py-3 rounded-xl font-bold shadow-gold text-xs flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Save Shipping Settings</span>
                    </button>
                </div>

            </div>

            <!-- Right 1 Col: Live Calculator / Rule Simulator Card -->
            <div class="space-y-6">
                
                <!-- Live Preview Card -->
                <div class="glass-card rounded-2xl border border-gold-500/20 p-5 shadow-gold-sm space-y-4">
                    <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">
                        Customer Checkout Preview
                    </h3>

                    <div class="space-y-3">
                        <div class="p-3.5 rounded-xl border border-gold-500/20 bg-surface-elevated/60 space-y-2">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-dark-muted">Scenario A (Below Threshold)</span>
                                <span class="text-red-400 font-bold font-mono">Cart: ₹250.00</span>
                            </div>
                            <div class="flex justify-between items-center pt-1 border-t border-gold-500/10 text-xs">
                                <span class="text-dark-text">Delivery Charge:</span>
                                <span class="font-mono font-bold text-gold-300">
                                    ₹{{ number_format((float)$shipping['shipping_fee_default'], 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-3.5 rounded-xl border border-leaf-500/20 bg-surface-elevated/60 space-y-2">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-dark-muted">Scenario B (Above Threshold)</span>
                                <span class="text-leaf-400 font-bold font-mono">Cart: ₹{{ number_format((float)$shipping['shipping_free_threshold'], 2) }}+</span>
                            </div>
                            <div class="flex justify-between items-center pt-1 border-t border-gold-500/10 text-xs">
                                <span class="text-dark-text">Delivery Charge:</span>
                                @if($shipping['shipping_enable_free'] == '1')
                                    <span class="font-bold text-leaf-400 uppercase text-[11px]">FREE DELIVERY</span>
                                @else
                                    <span class="font-mono font-bold text-gold-300">₹{{ number_format((float)$shipping['shipping_fee_default'], 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Notice -->
                    <div class="p-3 rounded-xl bg-gold-500/5 border border-gold-500/20 text-[11px] text-dark-muted leading-relaxed">
                        <span class="text-gold-400 font-bold block mb-1">💡 How it works:</span>
                        Shipping charge changes take effect immediately across Cart, Checkout, Razorpay totals, and invoices.
                    </div>

                    <!-- Quick Navigation Links -->
                    <div class="pt-3 border-t border-gold-500/15 space-y-2">
                        <a href="{{ route('admin.orders.index') }}" class="w-full flex items-center justify-between p-2.5 rounded-lg bg-surface-elevated/40 hover:bg-gold-500/10 border border-gold-500/20 text-dark-text transition">
                            <span class="text-[11px] font-medium">View Orders & Tracking</span>
                            <span class="text-gold-400 font-mono text-xs">&rarr;</span>
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="w-full flex items-center justify-between p-2.5 rounded-lg bg-surface-elevated/40 hover:bg-gold-500/10 border border-gold-500/20 text-dark-text transition">
                            <span class="text-[11px] font-medium">Edit Shipping & Return Policy CMS</span>
                            <span class="text-gold-400 font-mono text-xs">&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>
@endsection
