@extends('admin.layouts.admin', ['title' => 'Process Order #' . $order->order_number])

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-leaf-500/10 border border-leaf-500/30 text-leaf-300 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-leaf-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-leaf-400 hover:text-white">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-white">&times;</button>
        </div>
    @endif

    <!-- Top Navigation Bar -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-dark-muted hover:text-gold-400 font-mono">&larr; Back to Orders</a>
                <span class="text-dark-muted">/</span>
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30 font-mono">{{ $order->order_number }}</span>
            </div>
            <h1 class="text-xl font-heading font-bold gold-gradient-text mt-1">Order Fulfillment & Dispatch</h1>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="px-4 py-2 rounded-xl text-xs font-semibold border border-gold-500/30 text-gold-300 hover:bg-gold-500/10 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Packing Slip</span>
            </a>
            <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" onsubmit="return confirm('Are you sure you want to permanently delete order #{{ $order->order_number }}?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold border border-red-500/30 text-red-400 hover:bg-red-500/10 transition flex items-center gap-2" title="Delete Order">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete Order</span>
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Items, Status Update, Tracking Form (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Ordered Items List -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Ordered Products</h2>
                    <span class="text-[11px] text-dark-muted font-mono">{{ $order->items->count() }} distinct variants</span>
                </div>

                <div class="divide-y divide-gold-500/10">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg bg-surface-elevated border border-gold-500/20 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                    <img src="{{ $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <a href="{{ $item->product_id ? route('admin.products.show', $item->product_id) : '#' }}" class="text-xs font-semibold text-[#174D35] hover:text-[#376B48] transition text-sm" title="View Product Details">
                                        {{ $item->product_name }}
                                    </a>
                                    <div class="flex items-center gap-2 mt-0.5 text-[11px] text-[#5C6658]">
                                        <span class="px-1.5 py-0.2 rounded bg-[#FAF4E5] text-[#8A641A] font-mono text-[10px] font-bold border border-[#E5D5A5]">{{ $item->variant_label }}</span>
                                        <span class="font-mono">SKU: {{ $item->sku }}</span>
                                        <span>&bull;</span>
                                        <span class="font-semibold text-[#292D27]">Qty: {{ $item->quantity }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-mono font-bold text-[#174D35]">₹{{ number_format($item->total, 2) }}</span>
                                <span class="text-[10px] text-[#5C6658] block">₹{{ number_format($item->price, 2) }} / unit</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Financial Calculation -->
                <div class="pt-4 border-t border-[#E5D5A5] space-y-2 text-xs">
                    <div class="flex justify-between text-[#5C6658]">
                        <span>Items Subtotal</span>
                        <span class="font-mono text-[#292D27] font-semibold">₹{{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    @if($order->discount > 0)
                        <div class="flex justify-between text-emerald-800 font-medium">
                            <span>Coupon Discount ({{ $order->coupon_code }})</span>
                            <span class="font-mono font-semibold">-₹{{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-[#5C6658]">
                        <span>Shipping Fee</span>
                        @if((float)$order->shipping_fee > 0)
                            <span class="text-[#9A6B15] font-mono font-semibold">₹{{ number_format($order->shipping_fee, 2) }}</span>
                        @else
                            <span class="text-[#174D35] font-mono font-semibold">₹0.00 (Free)</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-[#E5D5A5] text-[#174D35]">
                        <span>Total Receivable</span>
                        <span class="font-mono text-[#174D35] text-base font-extrabold">₹{{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Status Update Action Card -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Update Fulfillment Status</h3>
                    <span class="text-xs text-dark-muted">Current: <strong class="text-gold-400 font-mono">{{ $order->status }}</strong></span>
                </div>

                <form action="{{ route('admin.orders.status.update', $order->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">New Status *</label>
                            <select name="status" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                                <option value="Confirmed" {{ $order->status === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="Packed" {{ $order->status === 'Packed' ? 'selected' : '' }}>Packed</option>
                                <option value="Shipped" {{ $order->status === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="Delivered" {{ $order->status === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="Cancelled" {{ $order->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Internal / Status Comment (Optional)</label>
                            <input type="text" name="comment" placeholder="e.g. Dispatched via professional courier" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold shadow-gold-sm">
                            Update Order Status
                        </button>
                    </div>
                </form>
            </div>

            <!-- Courier & Tracking Update Form -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Courier Dispatch & Tracking</h3>
                    <span class="text-[11px] text-dark-muted">Visible to customer on storefront order tracker</span>
                </div>

                <form action="{{ route('admin.tracking.update', $order->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Courier Partner Name *</label>
                            <input type="text" name="courier_name" value="{{ old('courier_name', $order->courier_name) }}" required placeholder="e.g. ST Courier, Professional Courier, Delhivery" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Tracking / AWB Number *</label>
                            <input type="text" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" required placeholder="e.g. STC1294829" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Tracking Web Link (Optional)</label>
                        <input type="url" name="tracking_url" value="{{ old('tracking_url', $order->tracking_url) }}" placeholder="https://stcourier.com/track?awb=..." class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center gap-2 text-dark-text cursor-pointer">
                            <input type="checkbox" name="mark_as_shipped" value="1" {{ $order->status !== 'Shipped' && $order->status !== 'Delivered' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                            <span>Automatically update order status to <strong>Shipped</strong></span>
                        </label>
                        <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold shadow-gold-sm">
                            Save Tracking Info
                        </button>
                    </div>
                </form>
            </div>

            <!-- Complete Activity Audit Trail -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h3 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-3">Order Status History & Audit Log</h3>
                <div class="space-y-3">
                    @forelse($order->statusHistory as $hist)
                        <div class="flex items-start gap-3 p-3 rounded-xl bg-surface-elevated/40 border border-gold-500/10">
                            <span class="w-2.5 h-2.5 rounded-full bg-gold-400 mt-1 flex-shrink-0"></span>
                            <div class="flex-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-dark-text">{{ $hist->status }}</span>
                                    <span class="text-[10px] text-dark-muted font-mono">{{ $hist->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                @if($hist->comment)
                                    <p class="text-dark-muted mt-1">{{ $hist->comment }}</p>
                                @endif
                                @if($hist->admin)
                                    <span class="text-[10px] text-gold-400/80 mt-0.5 block font-mono">By Admin: {{ $hist->admin->name }}</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-dark-muted italic">No previous history entries recorded.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right Column: Customer Details & Payment (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Customer Information Card -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-3 text-xs">
                <h3 class="font-heading font-bold gold-gradient-text uppercase tracking-wider text-xs border-b border-gold-500/15 pb-2">Customer Profile</h3>
                <div>
                    <span class="text-dark-muted block text-[10px]">Name</span>
                    <span class="font-bold text-dark-text text-sm">{{ $order->customer_name }}</span>
                </div>
                <div>
                    <span class="text-dark-muted block text-[10px]">Contact</span>
                    <span class="font-mono text-gold-400 font-bold block">+91 {{ $order->customer_phone }}</span>
                    <span class="text-dark-text">{{ $order->customer_email }}</span>
                </div>
                <div>
                    <span class="text-dark-muted block text-[10px]">Account Type</span>
                    @if($order->is_guest)
                        <span class="px-2 py-0.5 rounded text-[10px] bg-surface-elevated border border-gold-500/20 text-gold-400 font-mono">Guest Purchase</span>
                    @else
                        <span class="px-2 py-0.5 rounded text-[10px] bg-green-500/10 text-green-400 border border-green-500/30 font-mono">Registered Customer (ID: #{{ $order->user_id }})</span>
                    @endif
                </div>
            </div>

            <!-- Shipping Destination -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-3 text-xs">
                <h3 class="font-heading font-bold gold-gradient-text uppercase tracking-wider text-xs border-b border-gold-500/15 pb-2">Delivery Address</h3>
                <p class="text-dark-text font-medium">{{ $order->shipping_address_line1 }}</p>
                @if($order->shipping_address_line2)
                    <p class="text-dark-muted">{{ $order->shipping_address_line2 }}</p>
                @endif
                <p class="text-dark-text">{{ $order->shipping_city }}, {{ $order->shipping_state }}</p>
                <p class="font-mono font-bold text-gold-400">PIN: {{ $order->shipping_pincode }}</p>
                
                @if($order->billing_address_line1 && ($order->billing_address_line1 !== $order->shipping_address_line1 || $order->billing_pincode !== $order->shipping_pincode))
                    <div class="pt-2 border-t border-gold-500/10">
                        <span class="text-gold-400 block text-[10px] uppercase font-bold tracking-wider mb-1">Billing Address:</span>
                        <p class="text-dark-text">{{ $order->billing_address_line1 }}</p>
                        @if($order->billing_address_line2)
                            <p class="text-dark-muted">{{ $order->billing_address_line2 }}</p>
                        @endif
                        <p class="text-dark-text">{{ $order->billing_city }}, {{ $order->billing_state }} - {{ $order->billing_pincode }}</p>
                    </div>
                @endif

                @if($order->notes)
                    <div class="pt-2 border-t border-gold-500/10">
                        <span class="text-dark-muted block text-[10px]">Special Instructions:</span>
                        <p class="text-dark-text italic mt-0.5">"{{ $order->notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- Payment Records -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-3 text-xs">
                <h3 class="font-heading font-bold gold-gradient-text uppercase tracking-wider text-xs border-b border-gold-500/15 pb-2">Payment Details</h3>
                @forelse($order->payments as $payment)
                    <div class="p-3 rounded-xl bg-surface-elevated/50 border border-gold-500/15 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-mono uppercase font-bold text-gold-400">{{ $payment->payment_gateway }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $payment->status === 'paid' ? 'bg-green-500/10 text-green-400 border border-green-500/30' : ($payment->status === 'failed' ? 'bg-red-500/10 text-red-400 border border-red-500/30' : 'bg-gold-500/10 text-gold-400 border border-gold-500/30') }}">
                                {{ $payment->status }}
                            </span>
                        </div>
                        <div class="flex justify-between text-dark-muted font-mono text-[11px]">
                            <span>Amount:</span>
                            <span class="text-dark-text font-bold">₹{{ number_format($payment->amount, 2) }}</span>
                        </div>
                        @if($payment->gateway_payment_id)
                            <div class="text-[10px] text-dark-muted font-mono truncate">
                                <span>Ref: {{ $payment->gateway_payment_id }}</span>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-dark-muted italic">No payment record found.</p>
                @endforelse
            </div>

        </div>

    </div>
</div>
@endsection
