@extends('admin.layouts.admin', ['title' => 'Sales & Orders Reports'])

@section('content')
<div class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Analytics</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Sales &amp; Order Reports</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Audit order totals, date-range volume, fulfillment progress, and export CSV spreadsheets.</p>
        </div>

        <div>
            <a href="{{ route('admin.reports.export', request()->all()) }}" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV Spreadsheet</span>
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/10">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-dark-muted mb-1 font-mono text-[10px]">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-dark-text focus:border-gold-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-dark-muted mb-1 font-mono text-[10px]">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-dark-text focus:border-gold-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-dark-muted mb-1 font-mono text-[10px]">Fulfillment Status</label>
                <select name="status" class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-dark-text focus:border-gold-400 focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Packed" {{ request('status') === 'Packed' ? 'selected' : '' }}>Packed</option>
                    <option value="Shipped" {{ request('status') === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Delivered" {{ request('status') === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full btn-gold py-2 rounded-lg text-xs font-semibold text-center">Filter Report</button>
                @if(request()->hasAny(['from_date', 'to_date', 'status']))
                    <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 text-xs text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-lg text-center">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Filtered Scope Metric Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card p-5 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-mono text-dark-muted block">Scope Order Volume</span>
            <span class="text-2xl font-bold font-mono text-dark-text mt-1 block">{{ $totalOrders }} Orders</span>
        </div>
        <div class="glass-card p-5 rounded-xl border border-gold-500/30 bg-gold-500/5 text-center">
            <span class="text-[10px] uppercase font-mono text-gold-300 block">Scope Paid Revenue</span>
            <span class="text-2xl font-bold font-mono text-gold-400 mt-1 block">₹{{ number_format($totalRevenue, 2) }}</span>
        </div>
        <div class="glass-card p-5 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-mono text-dark-muted block">Average Order Value (AOV)</span>
            <span class="text-2xl font-bold font-mono text-dark-text mt-1 block">₹{{ number_format($avgOrderValue, 2) }}</span>
        </div>
    </div>

    <!-- Detailed Orders Table -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-elevated/80 border-b border-gold-500/20 text-dark-muted uppercase font-mono text-[10px] tracking-wider">
                    <tr>
                        <th class="p-3.5">Order Number</th>
                        <th class="p-3.5">Date</th>
                        <th class="p-3.5">Customer & City</th>
                        <th class="p-3.5">Units</th>
                        <th class="p-3.5">Subtotal</th>
                        <th class="p-3.5">Discount</th>
                        <th class="p-3.5">Total MRP</th>
                        <th class="p-3.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-500/10">
                    @forelse($orders as $order)
                        <tr class="hover:bg-surface-elevated/40 transition">
                            <td class="p-3.5 font-mono font-bold text-gold-400">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="p-3.5 text-dark-muted font-mono">
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3.5">
                                <span class="font-medium text-dark-text block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-dark-muted">{{ $order->shipping_city }}, {{ $order->shipping_state }}</span>
                            </td>
                            <td class="p-3.5 font-mono text-dark-muted">
                                {{ $order->items->sum('quantity') }}
                            </td>
                            <td class="p-3.5 font-mono text-dark-muted">
                                ₹{{ number_format($order->subtotal, 2) }}
                            </td>
                            <td class="p-3.5 font-mono text-green-400">
                                {{ $order->discount > 0 ? '-₹' . number_format($order->discount, 2) : '-' }}
                            </td>
                            <td class="p-3.5 font-mono font-bold text-dark-text">
                                ₹{{ number_format($order->total, 2) }}
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted">
                                No sales orders found in the selected date range.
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
