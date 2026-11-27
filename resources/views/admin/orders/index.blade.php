@extends('admin.layouts.admin', ['title' => 'Customer Orders'])

@section('content')
<div class="space-y-6">

    <!-- Top Bar -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Operations</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Customer Orders</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Review incoming purchases, update fulfillment lifecycle, and record courier tracking.</p>
        </div>
    </div>

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="glass-card p-4 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] font-mono uppercase text-dark-muted block">All Orders</span>
            <span class="text-xl font-bold font-mono text-dark-text mt-1 block">{{ $stats['total_orders'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] font-mono uppercase text-gold-400 block">Confirmed</span>
            <span class="text-xl font-bold font-mono text-gold-400 mt-1 block">{{ $stats['confirmed'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-blue-500/20 text-center">
            <span class="text-[10px] font-mono uppercase text-blue-400 block">Packed</span>
            <span class="text-xl font-bold font-mono text-blue-400 mt-1 block">{{ $stats['packed'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-purple-500/20 text-center">
            <span class="text-[10px] font-mono uppercase text-purple-400 block">Shipped</span>
            <span class="text-xl font-bold font-mono text-purple-400 mt-1 block">{{ $stats['shipped'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-green-500/20 text-center">
            <span class="text-[10px] font-mono uppercase text-green-400 block">Delivered</span>
            <span class="text-xl font-bold font-mono text-green-400 mt-1 block">{{ $stats['delivered'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-gold-500/30 text-center bg-gold-500/5">
            <span class="text-[10px] font-mono uppercase text-gold-300 block">Paid Revenue</span>
            <span class="text-base font-bold font-mono text-gold-400 mt-1 block truncate">₹{{ number_format($stats['total_revenue'], 2) }}</span>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/10">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, name, phone..." class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text placeholder-dark-muted/60 focus:border-gold-400 focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    <option value="">All Fulfillment Statuses</option>
                    <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Packed" {{ request('status') === 'Packed' ? 'selected' : '' }}>Packed</option>
                    <option value="Shipped" {{ request('status') === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Delivered" {{ request('status') === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div>
                <input type="date" name="from_date" value="{{ request('from_date') }}" title="From Date" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full btn-gold px-3 py-1.5 text-xs font-semibold rounded-lg text-center">Filter</button>
                @if(request()->hasAny(['search', 'status', 'payment_status', 'from_date', 'to_date']))
                    <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 text-xs text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-lg text-center">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-elevated/80 border-b border-gold-500/20 text-dark-muted uppercase font-mono text-[10px] tracking-wider">
                    <tr>
                        <th class="p-3.5">Order Number</th>
                        <th class="p-3.5">Customer</th>
                        <th class="p-3.5">Items</th>
                        <th class="p-3.5">Total Amount</th>
                        <th class="p-3.5 text-center">Payment</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-500/10">
                    @forelse($orders as $order)
                        <tr class="hover:bg-surface-elevated/40 transition">
                            <td class="p-3.5">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="font-mono font-bold text-gold-400 hover:underline block">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[10px] text-dark-muted font-mono block mt-0.5">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-semibold text-dark-text block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-dark-muted font-mono">{{ $order->customer_phone }}</span>
                                @if($order->is_guest)
                                    <span class="inline-block text-[9px] px-1.5 py-0.2 rounded bg-surface border border-gold-500/20 text-gold-400 font-mono ml-1">Guest</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-dark-muted">
                                <span class="text-dark-text font-medium">{{ $order->items->count() }} line items</span>
                                <span class="text-[10px] block">({{ $order->items->sum('quantity') }} units)</span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-mono font-bold text-dark-text">₹{{ number_format($order->total, 2) }}</span>
                                @if($order->discount > 0)
                                    <span class="text-[10px] text-green-400 block font-mono">Saved ₹{{ number_format($order->discount, 2) }}</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @php
                                    $payment = $order->payments->first();
                                    $payStatus = $payment?->status ?? 'pending';
                                @endphp
                                @if($payStatus === 'paid')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-500/10 text-green-400 border border-green-500/30">Paid</span>
                                @elseif($payStatus === 'failed')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-500/10 text-red-400 border border-red-500/30">Failed</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gold-500/10 text-gold-400 border border-gold-500/30">Pending</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                @php
                                    $statusClasses = [
                                        'Confirmed' => 'bg-gold-500/10 text-gold-400 border-gold-500/30',
                                        'Packed' => 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                                        'Shipped' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                                        'Delivered' => 'bg-green-500/10 text-green-400 border-green-500/30',
                                        'Cancelled' => 'bg-red-500/10 text-red-400 border-red-500/30',
                                    ];
                                    $sClass = $statusClasses[$order->status] ?? 'bg-gold-500/10 text-gold-400 border-gold-500/30';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $sClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="p-1.5 rounded-lg border border-gold-500/20 text-gold-400 hover:bg-gold-500/10 transition" title="Process Order">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="p-1.5 rounded-lg border border-gold-500/20 text-dark-muted hover:text-dark-text hover:bg-gold-500/10 transition" title="Print Slip">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-dark-muted">
                                No orders matching the selected criteria.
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
