@extends('admin.layouts.admin', ['title' => 'Customer: ' . $customer->name])

@section('content')
<div x-data="{
    editModal: false,
    editCustomer: {
        id: {{ $customer->id }},
        name: '{{ addslashes($customer->name) }}',
        email: '{{ addslashes($customer->email) }}',
        phone: '{{ addslashes($customer->phone ?? '') }}',
        locale: '{{ $customer->locale ?? 'en' }}',
        is_active: {{ $customer->is_active ? 1 : 0 }}
    }
}" class="space-y-6">

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-xs flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-white">&times;</button>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-xs flex items-center justify-between">
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <div>
                    <span class="font-bold">Please check the form inputs:</span>
                    <ul class="list-disc list-inside mt-1 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-400 hover:text-white">&times;</button>
        </div>
    @endif

    <!-- Top Navigation -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.customers.index') }}" class="text-xs text-[#5C6658] hover:text-[#174D35] font-mono transition">&larr; Back to Directory</a>
                <span class="text-dark-muted">/</span>
                <span class="text-xs font-mono text-gold-400 font-bold">#{{ $customer->id }}</span>
            </div>
            <h1 class="text-xl font-heading font-bold gold-gradient-text mt-1">{{ $customer->name }}</h1>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" @click="editModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Edit Profile</span>
            </button>

            <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete customer {{ addslashes($customer->name) }}? All order history links will remain intact.');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 rounded-xl text-red-500 hover:text-white hover:bg-red-500 border border-red-200 transition inline-flex items-center justify-center cursor-pointer" title="Delete Customer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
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
                <p class="text-dark-muted">Preferred Language: <span class="uppercase font-semibold text-[#174D35]">{{ $customer->locale ?? 'EN' }}</span></p>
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
                            <td>
                                <span class="font-mono text-xs font-bold text-dark-text">{{ $order->order_number }}</span>
                            </td>
                            <td>
                                <span class="text-xs text-dark-muted font-mono">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                            <td>
                                <span class="text-xs text-dark-muted">{{ $order->items->count() }} item(s)</span>
                            </td>
                            <td>
                                <span class="font-mono text-xs font-bold text-gold-400">₹{{ number_format($order->total, 2) }}</span>
                            </td>
                            <td class="text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider
                                    {{ $order->status === 'delivered' ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30' : '' }}
                                    {{ $order->status === 'cancelled' ? 'bg-red-500/15 text-red-300 border border-red-500/30' : '' }}
                                    {{ in_array($order->status, ['processing', 'confirmed', 'shipped']) ? 'bg-gold-500/15 text-gold-300 border border-gold-500/30' : '' }}
                                    {{ $order->status === 'pending' ? 'bg-dark-surface text-dark-muted border border-dark-border' : '' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-xs text-gold-400 hover:text-white font-mono transition">View &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-dark-muted text-xs">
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

    <!-- Edit Customer Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-[#B28A36]/10 text-[#B28A36]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </span>
                    <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Edit Customer Account</h3>
                </div>
                <button type="button" @click="editModal = false" class="text-dark-muted hover:text-dark-text text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-dark-text mb-1 font-semibold">Customer Full Name *</label>
                    <input type="text" name="name" x-model="editCustomer.name" required 
                           class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Email Address *</label>
                        <input type="email" name="email" x-model="editCustomer.email" required placeholder="customer@example.com" 
                               pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                               title="Please enter a valid email address (e.g. name@example.com)"
                               class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                    </div>
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Phone Number</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-[#8F998A] font-mono text-xs">+91</span>
                            <input type="tel" name="phone" x-model="editCustomer.phone" maxlength="10" placeholder="9876543210" 
                                   pattern="[6-9][0-9]{9}"
                                   title="Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                   class="w-full pl-11 pr-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">New Password <span class="text-[10px] font-normal text-[#8F998A]">(Leave blank to keep unchanged)</span></label>
                        <input type="password" name="password" minlength="6" placeholder="Enter new password" 
                               class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                    </div>
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Preferred Language</label>
                        <select name="locale" x-model="editCustomer.locale" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                            <option value="en">English</option>
                            <option value="ta">தமிழ் (Tamil)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="edit_cust_active_show" value="1" :checked="editCustomer.is_active" 
                           class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0 cursor-pointer">
                    <label for="edit_cust_active_show" class="text-[#292D27] font-medium cursor-pointer">Active customer account</label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#E5D5A5]">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-xl font-medium transition cursor-pointer">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold cursor-pointer">Update Customer</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
