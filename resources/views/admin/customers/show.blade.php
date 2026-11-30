@extends('admin.layouts.admin', ['title' => 'Customer: ' . $customer->name])

@section('content')
<div class="space-y-6">

    <!-- Top Navigation -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.customers.index') }}" class="text-xs text-dark-muted hover:text-gold-400 font-mono">&larr; Back to Directory</a>
                <span class="text-dark-muted">/</span>
                <span class="text-xs font-mono text-gold-400 font-bold">#{{ $customer->id }}</span>
            </div>
            <h1 class="text-xl font-heading font-bold gold-gradient-text mt-1">{{ $customer->name }}</h1>
        </div>
    </div>

    <!-- Customer Profile Header Card -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card p-5 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted block">Contact Details</span>
            <div class="mt-2 space-y-1 text-xs">
                <p class="font-bold text-dark-text">{{ $customer->name }}</p>
                <p class="text-dark-muted">{{ $customer->email }}</p>
                <p class="font-mono text-gold-400 font-bold">{{ $customer->phone ? '+91 ' . $customer->phone : 'No Phone Recorded' }}</p>
            </div>
        </div>

        <div class="glass-card p-5 rounded-xl border border-gold-500/20">
            <div class="flex items-center justify-between">
                <span class="text-[10px] uppercase font-mono text-dark-muted block">Account Info</span>
                <button type="button" 
                        data-toggle-status="{{ route('admin.customers.toggle-status', $customer->id) }}"
                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $customer->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                        title="Click to toggle status">
                    {{ $customer->is_active ? 'Active' : 'Inactive' }}
                </button>
            </div>
            <div class="mt-2 space-y-1 text-xs">
                <p class="text-dark-text">Registered: <span class="font-mono text-gold-400">{{ $customer->created_at->format('d M Y, h:i A') }}</span></p>
                <p class="text-dark-muted">Customer ID: #{{ $customer->id }}</p>
            </div>
        </div>

        <div class="glass-card p-5 rounded-xl border border-gold-500/30 bg-gold-500/5">
            <span class="text-[10px] uppercase font-mono text-gold-300 block">Total Lifetime Spend</span>
            <div class="mt-2">
                <span class="text-2xl font-bold font-mono gold-gradient-text">₹{{ number_format($totalSpent, 2) }}</span>
                <span class="text-[10px] text-dark-muted block mt-0.5">Across all confirmed & paid orders</span>
            </div>
        </div>
    </div>

    <!-- Orders by this Customer -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="p-5 border-b border-gold-500/15 flex items-center justify-between">
            <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-gold-400">Order History ({{ $orders->total() }} Orders)</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}
                            </td>
                            <td class="p-3.5 font-mono font-bold text-gold-400">
                                {{ $order->order_number }}
                            </td>
                            <td class="p-3.5 text-dark-muted font-mono">
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3.5 text-dark-muted">
                                {{ $order->items->count() }} line items ({{ $order->items->sum('quantity') }} units)
                            </td>
                            <td class="p-3.5 font-mono font-bold text-dark-text">
                                ₹{{ number_format($order->total, 2) }}
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs text-gold-400 hover:underline">
                                    Process Order &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-dark-muted">
                                No purchases recorded for this customer yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-4 border-t border-gold-500/20">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
