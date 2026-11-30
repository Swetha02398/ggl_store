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
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs">
            <div>
                <label class="block text-[#5C6658] mb-1 font-mono text-[10px] font-semibold">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
            </div>
            <div>
                <label class="block text-[#5C6658] mb-1 font-mono text-[10px] font-semibold">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-[#5C6658] mb-1 font-mono text-[10px] font-semibold">Fulfillment Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Packed" {{ request('status') === 'Packed' ? 'selected' : '' }}>Packed</option>
                    <option value="Shipped" {{ request('status') === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Delivered" {{ request('status') === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <span class="hidden lg:block text-[10px] font-semibold mb-1 invisible">&nbsp;</span>
                <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                    <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                    <a href="{{ route('admin.reports.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Filtered Scope Metric Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card p-5 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-mono text-[#5C6658] block font-semibold">Scope Order Volume</span>
            <span class="text-2xl font-bold font-mono text-[#174D35] mt-1 block">{{ $totalOrders }} Orders</span>
        </div>
        <div class="glass-card p-5 rounded-xl border border-gold-500/30 bg-gold-500/5 text-center">
            <span class="text-[10px] uppercase font-mono text-[#B28A36] block font-semibold">Scope Paid Revenue</span>
            <span class="text-2xl font-bold font-mono text-[#174D35] mt-1 block">₹{{ number_format($totalRevenue, 2) }}</span>
        </div>
        <div class="glass-card p-5 rounded-xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-mono text-[#5C6658] block font-semibold">Average Order Value (AOV)</span>
            <span class="text-2xl font-bold font-mono text-[#174D35] mt-1 block">₹{{ number_format($avgOrderValue, 2) }}</span>
        </div>
    </div>

    <!-- Detailed Orders Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Customer &amp; City</th>
                        <th>Units</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Total MRP</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}
                            </td>
                            <td class="p-3.5 font-mono font-bold text-[#B28A36]">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="p-3.5 text-[#5C6658] font-mono">
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3.5">
                                <span class="font-medium text-[#174D35] block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-[#5C6658]">{{ $order->shipping_city }}, {{ $order->shipping_state }}</span>
                            </td>
                            <td class="p-3.5 font-mono text-[#292D27]">
                                {{ $order->items->sum('quantity') }}
                            </td>
                            <td class="p-3.5 font-mono text-[#292D27]">
                                ₹{{ number_format($order->subtotal, 2) }}
                            </td>
                            <td class="p-3.5 font-mono text-green-700 font-semibold">
                                {{ $order->discount > 0 ? '-₹' . number_format($order->discount, 2) : '-' }}
                            </td>
                            <td class="p-3.5 font-mono font-bold text-[#174D35]">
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
                            <td colspan="9" class="p-8 text-center text-dark-muted">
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
