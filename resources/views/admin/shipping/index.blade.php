@extends('admin.layouts.admin', ['title' => 'Shipping Charges & Delivery Rates'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] bg-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#EEF3ED] text-[#174D35] border border-[#174D35]/30">Fulfillment</span>
                <h1 class="text-xl font-heading font-bold text-[#174D35]">Shipping Charges & Delivery Rates</h1>
            </div>
            <p class="text-xs text-[#5C6658] mt-1 font-medium">Configure standard delivery fees and free shipping order thresholds.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-[#EEF3ED] text-[#174D35] border border-[#174D35]/30">
                <span class="w-2 h-2 rounded-full bg-[#376B48] animate-pulse"></span>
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
                <div class="glass-card rounded-2xl border border-[#E5D5A5] bg-white p-6 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider">Fee Structure & Free Shipping Rules</h2>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Default Shipping Fee -->
                        <div>
                            <label for="shipping_fee_default" class="block text-[#292D27] mb-1.5 font-bold text-xs">
                                Standard Shipping Fee (₹) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#9A6B15] font-mono font-bold text-sm pointer-events-none">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="shipping_fee_default" 
                                       id="shipping_fee_default"
                                       value="{{ old('shipping_fee_default', $shipping['shipping_fee_default']) }}" 
                                       required 
                                       class="w-full bg-white border border-[#E5D5A5] rounded-xl pl-9 pr-3.5 py-2.5 text-[#292D27] font-mono font-bold text-sm focus:border-[#174D35] focus:ring-1 focus:ring-[#174D35] focus:outline-none transition">
                            </div>
                            <span class="text-[11px] text-[#5C6658] mt-1.5 block">Standard delivery fee charged to the customer at checkout (Set 0.00 for 100% free shipping).</span>
                        </div>

                        <!-- Free Shipping Threshold -->
                        <div>
                            <label for="shipping_free_threshold" class="block text-[#292D27] mb-1.5 font-bold text-xs">
                                Free Shipping Order Threshold (₹) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#9A6B15] font-mono font-bold text-sm pointer-events-none">₹</span>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       name="shipping_free_threshold" 
                                       id="shipping_free_threshold"
                                       value="{{ old('shipping_free_threshold', $shipping['shipping_free_threshold']) }}" 
                                       required 
                                       class="w-full bg-white border border-[#E5D5A5] rounded-xl pl-9 pr-3.5 py-2.5 text-[#292D27] font-mono font-bold text-sm focus:border-[#174D35] focus:ring-1 focus:ring-[#174D35] focus:outline-none transition">
                            </div>
                            <span class="text-[11px] text-[#5C6658] mt-1.5 block">Orders with cart value equal to or above this amount automatically qualify for free shipping.</span>
                        </div>
                    </div>

                    <!-- Free Shipping Rule Toggle -->
                    <div class="p-4 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1] flex items-start gap-3.5">
                        <input type="checkbox" 
                               name="shipping_enable_free" 
                               id="shipping_enable_free" 
                               value="1" 
                               {{ $shipping['shipping_enable_free'] == '1' ? 'checked' : '' }} 
                               class="mt-1 h-4 w-4 rounded border-[#E5D5A5] text-[#174D35] focus:ring-[#174D35] cursor-pointer">
                        <div>
                            <label for="shipping_enable_free" class="font-bold text-[#292D27] cursor-pointer block text-xs">
                                Enable Free Shipping Over Threshold
                            </label>
                            <span class="text-[11px] text-[#5C6658] mt-0.5 block leading-relaxed">
                                If checked, orders matching or exceeding the threshold amount will have ₹0.00 delivery fee applied automatically.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="submit" class="px-8 py-3 rounded-xl font-bold text-xs flex items-center gap-2 bg-[#174D35] hover:bg-[#103B29] text-white shadow-md hover:shadow-lg transition">
                        <svg class="w-4 h-4 text-[#E5D5A5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Save Shipping Settings</span>
                    </button>
                </div>

            </div>

            <!-- Right 1 Col: Live Calculator / Rule Simulator Card -->
            <div class="space-y-6">
                
                <!-- Live Preview Card -->
                <div class="glass-card rounded-2xl border border-[#E5D5A5] bg-white p-5 shadow-sm space-y-4">
                    <h3 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider border-b border-[#E5D5A5] pb-2.5 flex items-center justify-between">
                        <span>Customer Checkout Preview</span>
                        <span class="text-[10px] font-normal normal-case text-[#5C6658]">Live Example</span>
                    </h3>

                    <div class="space-y-3">
                        <!-- Scenario A (Below Threshold) -->
                        <div class="p-4 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1] space-y-2.5 shadow-sm">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-[#5C6658] font-bold">Scenario A (Below Threshold)</span>
                                <span class="text-[#C0392B] font-bold font-mono bg-red-50 border border-red-200 px-2 py-0.5 rounded text-[11px]">Cart: ₹250.00</span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-[#E5D5A5]/70 text-xs">
                                <span class="text-[#292D27] font-bold">Delivery Charge:</span>
                                <span class="font-mono font-bold text-[#9A6B15] text-sm bg-white border border-[#E5D5A5] px-2 py-0.5 rounded shadow-2xs">
                                    ₹{{ number_format((float)$shipping['shipping_fee_default'], 2) }}
                                </span>
                            </div>
                        </div>

                        <!-- Scenario B (Above Threshold) -->
                        <div class="p-4 rounded-xl border border-[#376B48]/30 bg-[#EEF3ED] space-y-2.5 shadow-sm">
                            <div class="flex justify-between items-center text-[11px]">
                                <span class="text-[#174D35] font-bold">Scenario B (Above Threshold)</span>
                                <span class="text-[#174D35] font-bold font-mono bg-emerald-50 border border-emerald-300 px-2 py-0.5 rounded text-[11px]">Cart: ₹{{ number_format((float)$shipping['shipping_free_threshold'], 2) }}+</span>
                            </div>
                            <div class="flex justify-between items-center pt-2 border-t border-[#376B48]/20 text-xs">
                                <span class="text-[#292D27] font-bold">Delivery Charge:</span>
                                @if($shipping['shipping_enable_free'] == '1')
                                    <span class="font-bold text-[#174D35] uppercase text-[11px] bg-emerald-100 border border-emerald-400 px-2.5 py-0.5 rounded tracking-wide">FREE DELIVERY</span>
                                @else
                                    <span class="font-mono font-bold text-[#9A6B15] text-sm bg-white border border-[#E5D5A5] px-2 py-0.5 rounded shadow-2xs">₹{{ number_format((float)$shipping['shipping_fee_default'], 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Notice -->
                    <div class="p-3.5 rounded-xl bg-[#FFFBEB] border border-[#FDE68A] text-[11px] text-[#78350F] leading-relaxed">
                        <span class="text-[#92400E] font-bold block mb-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#D97706]" fill="currentColor" viewBox="0 0 20 20"><path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14H8a4 4 0 01-.82-7.915A4.004 4.004 0 0112 6a4.004 4.004 0 014.82 5.085A4 4 0 0112 14z"/></svg>
                            How it works:
                        </span>
                        Shipping charge changes take effect immediately across Cart, Checkout, Razorpay totals, and invoices.
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>
@endsection
