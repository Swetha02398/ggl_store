@extends('admin.layouts.admin', ['title' => 'Customer Directory'])

@section('content')
<div class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Customers</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Customer Accounts Directory</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Review registered customer profiles, purchase activity, and registered phone numbers.</p>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/10">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex items-center gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name, email address, or phone number..." class="w-full bg-surface-elevated/70 border border-gold-500/20 rounded-lg px-3 py-1.5 text-xs text-dark-text placeholder-dark-muted/60 focus:border-gold-400 focus:outline-none">
            </div>
            <button type="submit" class="btn-gold px-4 py-1.5 text-xs font-semibold rounded-lg text-center">Search</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.customers.index') }}" class="px-3 py-1.5 text-xs text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-lg text-center">Clear</a>
            @endif
        </form>
    </div>

    <!-- Customers Table -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-elevated/80 border-b border-gold-500/20 text-dark-muted uppercase font-mono text-[10px] tracking-wider">
                    <tr>
                        <th class="p-3.5">Customer Name</th>
                        <th class="p-3.5">Email Address</th>
                        <th class="p-3.5">Phone Number</th>
                        <th class="p-3.5">Joined Date</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-500/10">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-surface-elevated/40 transition">
                            <td class="p-3.5">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="font-bold text-dark-text hover:text-gold-400 transition">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td class="p-3.5 text-dark-muted">
                                {{ $customer->email }}
                            </td>
                            <td class="p-3.5 font-mono text-gold-400/90">
                                {{ $customer->phone ? '+91 ' . $customer->phone : 'N/A' }}
                            </td>
                            <td class="p-3.5 text-dark-muted font-mono">
                                {{ $customer->created_at->format('d M Y') }}
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn-gold px-3 py-1 rounded-lg text-xs font-semibold shadow-gold-sm inline-flex items-center gap-1">
                                    <span>Profile & Orders</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-dark-muted">
                                No registered customer records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($customers->hasPages())
            <div class="p-4 border-t border-gold-500/20">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
