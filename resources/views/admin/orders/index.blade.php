@extends('admin.layouts.admin', ['title' => 'Customer Orders'])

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
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] text-center bg-white">
            <span class="text-[10px] font-mono uppercase text-[#5C6658] font-semibold block">All Orders</span>
            <span class="text-xl font-bold font-mono text-[#174D35] mt-1 block">{{ $stats['total_orders'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] text-center bg-white">
            <span class="text-[10px] font-mono uppercase text-[#9A6B15] font-semibold block">Confirmed</span>
            <span class="text-xl font-bold font-mono text-[#9A6B15] mt-1 block">{{ $stats['confirmed'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-blue-200 text-center bg-white">
            <span class="text-[10px] font-mono uppercase text-[#1E40AF] font-semibold block">Packed</span>
            <span class="text-xl font-bold font-mono text-[#1E40AF] mt-1 block">{{ $stats['packed'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-purple-200 text-center bg-white">
            <span class="text-[10px] font-mono uppercase text-[#6B21A8] font-semibold block">Shipped</span>
            <span class="text-xl font-bold font-mono text-[#6B21A8] mt-1 block">{{ $stats['shipped'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-emerald-200 text-center bg-white">
            <span class="text-[10px] font-mono uppercase text-[#174D35] font-semibold block">Delivered</span>
            <span class="text-xl font-bold font-mono text-[#174D35] mt-1 block">{{ $stats['delivered'] }}</span>
        </div>
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] text-center bg-[#FAF4E5]">
            <span class="text-[10px] font-mono uppercase text-[#8A641A] font-bold block">Paid Revenue</span>
            <span class="text-base font-bold font-mono text-[#174D35] mt-1 block truncate">₹{{ number_format($stats['total_revenue'], 2) }}</span>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, name, phone..." class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Fulfillment Statuses</option>
                    <option value="Confirmed" {{ request('status') === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Packed" {{ request('status') === 'Packed' ? 'selected' : '' }}>Packed</option>
                    <option value="Shipped" {{ request('status') === 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Delivered" {{ request('status') === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div>
                <input type="date" name="from_date" value="{{ request('from_date') }}" title="From Date" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
            </div>
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Orders Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th class="text-center">Payment</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}
                            </td>
                            <td class="p-3.5">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="font-mono font-bold text-[#B28A36] hover:underline block">
                                    {{ $order->order_number }}
                                </a>
                                <span class="text-[10px] text-[#5C6658] font-mono block mt-0.5">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-semibold text-[#174D35] block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-[#5C6658] font-mono">{{ $order->customer_phone }}</span>
                                @if($order->is_guest)
                                    <span class="inline-block text-[9px] px-1.5 py-0.2 rounded bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] font-mono ml-1">Guest</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-[#5C6658]">
                                <span class="text-[#292D27] font-medium">{{ $order->items->count() }} line items</span>
                                <span class="text-[10px] block">({{ $order->items->sum('quantity') }} units)</span>
                            </td>
                            <td class="p-3.5">
                                <span class="font-mono font-bold text-[#174D35]">₹{{ number_format($order->total, 2) }}</span>
                                @if($order->discount > 0)
                                    <span class="text-[10px] text-green-700 block font-mono">Saved ₹{{ number_format($order->discount, 2) }}</span>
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
                                    <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" onsubmit="return confirm('Are you sure you want to delete order #{{ $order->order_number }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg border border-red-500/20 text-red-400 hover:text-red-300 hover:bg-red-500/10 transition" title="Delete Order">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="p-1.5 rounded-lg border border-gold-500/20 text-dark-muted hover:text-dark-text hover:bg-gold-500/10 transition" title="Print Slip">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted">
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
