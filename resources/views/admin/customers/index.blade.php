@extends('admin.layouts.admin', ['title' => 'Customer Directory'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
    editCustomer: {
        id: null,
        name: '',
        email: '',
        phone: '',
        locale: 'en',
        is_active: 1
    },
    openEdit(customer) {
        this.editCustomer = {
            id: customer.id,
            name: customer.name || '',
            email: customer.email || '',
            phone: customer.phone || '',
            locale: customer.locale || 'en',
            is_active: customer.is_active ? 1 : 0
        };
        this.editModal = true;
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

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Customers</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Customer Accounts Directory</h1>
            </div>
            <p class="text-xs text-[#5C6658] mt-1">Review registered customer profiles, purchase activity, and registered phone numbers.</p>
        </div>
        <div>
            <button type="button" @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Customer</span>
            </button>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="sm:col-span-2 lg:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name, email address, or phone number..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div>
                <select name="per_page" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                </select>
            </div>
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                <a href="{{ route('admin.customers.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Customers Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Customer Name</th>
                        <th>Email Address</th>
                        <th>Phone Number</th>
                        <th>Joined Date</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($customers->currentPage() - 1) * $customers->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="font-bold text-[#174D35] hover:text-[#376B48] transition">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td>
                                <span class="text-xs text-[#5C6658]">{{ $customer->email }}</span>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-[#B28A36] font-semibold">{{ $customer->phone ? '+91 ' . $customer->phone : 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-[#5C6658]">{{ $customer->created_at->format('d M Y') }}</span>
                            </td>
                            <td>
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.customers.toggle-status', $customer->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $customer->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button" 
                                            @click="openEdit({{ json_encode([
                                                'id' => $customer->id,
                                                'name' => $customer->name,
                                                'email' => $customer->email,
                                                'phone' => $customer->phone ?? '',
                                                'locale' => $customer->locale ?? 'en',
                                                'is_active' => (bool)$customer->is_active,
                                            ]) }})" 
                                            class="p-2 rounded-lg text-[#B28A36] hover:text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] transition inline-flex items-center justify-center cursor-pointer" 
                                            title="Edit Customer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete customer {{ addslashes($customer->name) }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg text-red-500 hover:text-white hover:bg-red-500 border border-red-200 transition inline-flex items-center justify-center cursor-pointer" title="Delete Customer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-dark-muted text-xs">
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

    <!-- Create Customer Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <div class="flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-[#174D35]/10 text-[#174D35]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </span>
                    <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Create New Customer Account</h3>
                </div>
                <button type="button" @click="createModal = false" class="text-dark-muted hover:text-dark-text text-xl leading-none">&times;</button>
            </div>
            <form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-dark-text mb-1 font-semibold">Customer Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Priya Dharshini" 
                           class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Email Address *</label>
                        <input type="email" name="email" required placeholder="customer@example.com" 
                               pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                               title="Please enter a valid email address (e.g. name@example.com)"
                               class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                    </div>
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Phone Number</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-[#8F998A] font-mono text-xs">+91</span>
                            <input type="tel" name="phone" maxlength="10" placeholder="9876543210" 
                                   pattern="[6-9][0-9]{9}"
                                   title="Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                                   class="w-full pl-11 pr-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Password *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" 
                               class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                    </div>
                    <div>
                        <label class="block text-dark-text mb-1 font-semibold">Preferred Language</label>
                        <select name="locale" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                            <option value="en">English</option>
                            <option value="ta">தமிழ் (Tamil)</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="create_customer_active" value="1" checked 
                           class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0 cursor-pointer">
                    <label for="create_customer_active" class="text-[#292D27] font-medium cursor-pointer">Active customer account (can sign in & make orders)</label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#E5D5A5]">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-xl font-medium transition cursor-pointer">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold cursor-pointer">Save Customer</button>
                </div>
            </form>
        </div>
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
            <form :action="'{{ url('/admin/customers') }}/' + editCustomer.id" method="POST" class="space-y-4 text-xs">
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
                    <input type="checkbox" name="is_active" id="edit_customer_active" value="1" :checked="editCustomer.is_active" 
                           class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0 cursor-pointer">
                    <label for="edit_customer_active" class="text-[#292D27] font-medium cursor-pointer">Active customer account</label>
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
