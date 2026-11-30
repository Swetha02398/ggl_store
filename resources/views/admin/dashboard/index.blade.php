@extends('admin.layouts.admin', ['title' => 'Dashboard Overview'])

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Header Strip -->
    <div class="glass-card p-6 rounded-2xl flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border border-[#E5D5A5]">
        <div>
            <h2 class="font-heading text-xl md:text-2xl font-bold text-[#174D35]">
                Welcome back, <span class="gold-gradient-text">{{ auth('admin')->user()->name }}</span>
            </h2>
            <p class="text-xs text-[#5C6658] mt-1">
                Golden Green Leaf Control Center &bull; Real-time operations & inventory monitor.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5]">
                <span class="w-2 h-2 rounded-full bg-[#174D35] animate-pulse"></span>
                System Live
            </span>
            <span class="text-xs text-[#5C6658] font-mono">{{ now()->format('d M Y, h:i A') }}</span>
        </div>
    </div>

    <!-- Stat Cards Grid (6 Metric Cards as required) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        
        <!-- Total Orders -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <span class="text-[10px] font-heading uppercase tracking-wider text-[#5C6658] block">Total Orders</span>
            <span class="text-2xl font-extrabold text-[#174D35] mt-1 block font-mono">{{ $totalOrders }}</span>
            <span class="text-[10px] text-[#5C6658]">Lifetime purchases</span>
        </div>

        <!-- Pending Orders -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <span class="text-[10px] font-heading uppercase tracking-wider text-[#B28A36] block">Pending Dispatch</span>
            <span class="text-2xl font-extrabold text-[#B28A36] mt-1 block font-mono">{{ $pendingOrders }}</span>
            <span class="text-[10px] text-[#5C6658]">Requires fulfillment</span>
        </div>

        <!-- Catalog Products -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <span class="text-[10px] font-heading uppercase tracking-wider text-[#174D35] block">Catalog Products</span>
            <span class="text-2xl font-extrabold text-[#174D35] mt-1 block font-mono">{{ $totalProducts }}</span>
            <span class="text-[10px] text-[#5C6658]">Active listings</span>
        </div>

        <!-- Low Stock Count -->
        <div class="glass-card p-4 rounded-xl border border-red-200 bg-white">
            <span class="text-[10px] font-heading uppercase tracking-wider text-red-600 block">Low / Zero Stock</span>
            <span class="text-2xl font-extrabold text-red-600 mt-1 block font-mono">{{ $lowStockCount }}</span>
            <a href="{{ route('admin.stock.index') }}" class="text-[10px] text-red-600 hover:underline block">&le; Threshold warning</a>
        </div>

        <!-- Total Customers -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <span class="text-[10px] font-heading uppercase tracking-wider text-[#174D35] block">Customers</span>
            <span class="text-2xl font-extrabold text-[#174D35] mt-1 block font-mono">{{ $totalCustomers }}</span>
            <a href="{{ route('admin.customers.index') }}" class="text-[10px] text-[#5C6658] hover:underline block">Registered profiles</a>
        </div>

        <!-- Gross Revenue -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-[#EEF3ED]/40">
            <span class="text-[10px] font-heading uppercase tracking-wider text-[#B28A36] block font-bold">Paid Revenue</span>
            <span class="text-lg font-extrabold text-[#B28A36] mt-1 block font-mono truncate">&#8377;{{ number_format($totalRevenue, 2) }}</span>
            <span class="text-[10px] text-[#174D35]">MRP verified sales</span>
        </div>

    </div>

    <!-- Lightweight 7-Day Orders Chart -->
    <div class="glass-card rounded-2xl border border-[#E5D5A5] p-6 bg-white space-y-4">
        <div class="flex items-center justify-between border-b border-[#E5D5A5]/60 pb-3">
            <div>
                <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-[#174D35]">7-Day Order Volume &amp; Trends</h3>
                <p class="text-xs text-[#5C6658] mt-0.5">Daily purchase frequencies across the past week</p>
            </div>
            <span class="text-xs font-mono text-[#5C6658]">Max Day: <strong>{{ $maxDailyOrders }}</strong></span>
        </div>

        <div class="pt-4">
            <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-44 border-b border-[#E5D5A5]/40 pb-3">
                @foreach($chartData as $bar)
                    @php
                        $heightPercent = $maxDailyOrders > 0 ? max(8, round(($bar['count'] / $maxDailyOrders) * 100)) : 8;
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full group relative">
                        <!-- Tooltip on hover -->
                        <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition duration-200 bg-white border border-[#E5D5A5] px-2 py-1 rounded text-[10px] font-mono text-[#174D35] shadow-md pointer-events-none whitespace-nowrap z-20">
                            {{ $bar['count'] }} orders &bull; &#8377;{{ number_format($bar['sales'], 0) }}
                        </div>

                        <!-- Bar Pillar -->
                        <div class="w-full max-w-[42px] rounded-t-lg bg-gradient-to-t from-[#174D35] via-[#315C36] to-[#C5A04A] border border-[#E5D5A5] group-hover:to-[#376B48] transition-all duration-300 relative shadow-sm"
                             style="height: {{ $heightPercent }}%;">
                            <span class="absolute -top-4 left-1/2 -translate-x-1/2 text-[10px] font-mono font-bold text-[#174D35]">{{ $bar['count'] }}</span>
                        </div>

                        <!-- Day Label -->
                        <span class="mt-2 text-[11px] font-mono text-[#5C6658] block group-hover:text-[#174D35] font-semibold">{{ $bar['day'] }}</span>
                        <span class="text-[9px] text-[#5C6658]/70 font-mono">{{ $bar['date'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="glass-card rounded-2xl border border-[#E5D5A5] bg-white overflow-hidden">
        <div class="p-5 border-b border-[#E5D5A5] flex items-center justify-between">
            <div>
                <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-[#174D35]">Recent Customer Orders</h3>
                <p class="text-xs text-[#5C6658] mt-0.5">Real-time order statuses and tracking status</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-[#174D35] hover:text-[#376B48] font-bold">View all &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#EEF3ED] border-b border-[#E5D5A5] text-[#174D35] uppercase font-mono text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="p-3.5">Order #</th>
                        <th class="p-3.5">Customer</th>
                        <th class="p-3.5">Items</th>
                        <th class="p-3.5">Total Amount</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF3ED]">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-[#F8F7F1] transition">
                            <td class="p-3.5 font-mono font-bold text-[#174D35]">
                                {{ $order->order_number }}
                            </td>
                            <td class="p-3.5">
                                <span class="text-[#292D27] font-semibold block">{{ $order->customer_name }}</span>
                                <span class="text-[10px] text-[#5C6658] font-mono">{{ $order->customer_phone }}</span>
                            </td>
                            <td class="p-3.5 text-[#5C6658]">
                                {{ $order->items->count() }} line items
                            </td>
                            <td class="p-3.5 font-mono font-bold text-[#B28A36]">
                                ₹{{ number_format($order->total, 2) }}
                            </td>
                            <td class="p-3.5 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5]">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs font-semibold text-[#174D35] hover:underline">
                                    Process &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-[#5C6658]">
                                No customer orders recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
