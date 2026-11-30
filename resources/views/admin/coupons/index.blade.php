@extends('admin.layouts.admin', ['title' => 'Coupon Management'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
    activeCoupon: {
        id: null,
        code: '',
        type: 'percentage',
        value: '',
        min_order_amount: '',
        max_discount_amount: '',
        usage_limit: '',
        expires_at: '',
        is_active: 1
    },
    openEdit(coupon) {
        this.activeCoupon = {
            id: coupon.id,
            code: coupon.code,
            type: coupon.type,
            value: coupon.value,
            min_order_amount: (coupon.min_order_amount !== undefined && coupon.min_order_amount !== null && coupon.min_order_amount !== '') ? coupon.min_order_amount : (coupon.min_order_value || ''),
            max_discount_amount: (coupon.max_discount_amount !== undefined && coupon.max_discount_amount !== null && coupon.max_discount_amount !== '') ? coupon.max_discount_amount : (coupon.max_discount || ''),
            usage_limit: coupon.usage_limit || '',
            expires_at: coupon.expires_at ? coupon.expires_at.split('T')[0] : '',
            is_active: coupon.is_active ? 1 : 0
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Promotions</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Coupons & Promo Codes</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Configure percentage and flat discount vouchers with minimum order limits and expiry dates.</p>
        </div>
        <div>
            <button @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Create New Coupon</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="sm:col-span-2 lg:col-span-3 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code (e.g. FESTIVE20)..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="type" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Types</option>
                    <option value="percentage" {{ request('type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="flat" {{ request('type') == 'flat' ? 'selected' : '' }}>Flat Amount (₹)</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                <a href="{{ route('admin.coupons.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Coupons Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Min Order</th>
                        <th>Usage / Limit</th>
                        <th>Expiry Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td class="text-center font-mono text-xs text-[#9A6B15] font-bold">
                                {{ ($coupons->currentPage() - 1) * $coupons->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-[#174D35] bg-[#EEF3ED] border border-[#A4D678] px-2.5 py-0.5 rounded text-xs tracking-wider">{{ $coupon->code }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="font-medium text-[#174D35] text-xs font-semibold">
                                    @if($coupon->type === 'percentage')
                                        {{ $coupon->value }}% Off
                                        @if($coupon->max_discount ?? $coupon->max_discount_amount)
                                            <span class="text-[10px] text-[#5C6658] block">(up to ₹{{ number_format($coupon->max_discount ?? $coupon->max_discount_amount, 2) }})</span>
                                        @endif
                                    @else
                                        ₹{{ number_format($coupon->value, 2) }} Flat Off
                                    @endif
                                </span>
                            </td>
                            <td>
                                @php
                                    $minOrderVal = $coupon->min_order_value ?? $coupon->min_order_amount;
                                @endphp
                                <span class="text-xs text-[#5C6658]">{{ ($minOrderVal > 0) ? '₹' . number_format($minOrderVal, 2) : 'No minimum' }}</span>
                            </td>
                            <td>
                                <span class="font-semibold text-[#174D35] text-xs">{{ $coupon->used_count }}</span>
                                <span class="text-[10px] text-[#5C6658]">/ {{ $coupon->usage_limit ?? '∞' }}</span>
                            </td>
                            <td>
                                @if($coupon->expires_at)
                                    <span class="{{ $coupon->expires_at->isPast() ? 'text-red-400 font-medium' : 'text-xs text-dark-muted' }}">
                                        {{ $coupon->expires_at->format('d M Y') }}
                                        @if($coupon->expires_at->isPast())
                                            (Expired)
                                        @endif
                                    </span>
                                @else
                                    <span class="text-green-400 text-xs">Never Expires</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.coupons.toggle-status', $coupon->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $coupon->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="openEdit({{ json_encode($coupon) }})" class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition" title="Edit Coupon">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete coupon {{ $coupon->code }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded text-red-400 hover:text-red-300 hover:bg-red-500/10 transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted text-xs">
                                No coupons found. Click "Create New Coupon" to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($coupons->hasPages())
            <div class="p-4 border-t border-gold-500/20">
                {{ $coupons->links() }}
            </div>
        @endif
    </div>

    <!-- Create Coupon Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Create New Coupon</h3>
                <button @click="createModal = false" class="text-dark-muted hover:text-dark-text">&times;</button>
            </div>
            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Coupon Code *</label>
                    <input type="text" name="code" required placeholder="e.g. FESTIVE25" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text uppercase font-mono focus:border-gold-400 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Discount Type *</label>
                        <select name="type" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                            <option value="percentage">Percentage (%)</option>
                            <option value="flat">Flat Amount (₹)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Discount Value *</label>
                        <input type="number" step="0.01" name="value" required placeholder="e.g. 15 or 100" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Min Order Amount (₹)</label>
                        <input type="number" step="0.01" name="min_order_amount" placeholder="0 = None" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Max Discount (₹, for %)</label>
                        <input type="number" step="0.01" name="max_discount_amount" placeholder="Unlimited" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Usage Limit</label>
                        <input type="number" name="usage_limit" placeholder="Blank = unlimited" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Expiry Date</label>
                        <input type="date" name="expires_at" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="create_is_active" value="1" checked class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <label for="create_is_active" class="text-dark-text cursor-pointer">Activate coupon immediately</label>
                </div>
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-xl">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Coupon Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Edit Coupon</h3>
                <button @click="editModal = false" class="text-dark-muted hover:text-dark-text">&times;</button>
            </div>
            <form :action="'{{ url('/admin/coupons') }}/' + activeCoupon.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Coupon Code *</label>
                    <input type="text" name="code" x-model="activeCoupon.code" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text uppercase font-mono focus:border-gold-400 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Discount Type *</label>
                        <select name="type" x-model="activeCoupon.type" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                            <option value="percentage">Percentage (%)</option>
                            <option value="flat">Flat Amount (₹)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Discount Value *</label>
                        <input type="number" step="0.01" name="value" x-model="activeCoupon.value" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Min Order Amount (₹)</label>
                        <input type="number" step="0.01" name="min_order_amount" x-model="activeCoupon.min_order_amount" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Max Discount (₹, for %)</label>
                        <input type="number" step="0.01" name="max_discount_amount" x-model="activeCoupon.max_discount_amount" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Usage Limit</label>
                        <input type="number" name="usage_limit" x-model="activeCoupon.usage_limit" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Expiry Date</label>
                        <input type="date" name="expires_at" x-model="activeCoupon.expires_at" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" :checked="activeCoupon.is_active == 1" class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <label for="edit_is_active" class="text-dark-text cursor-pointer">Coupon Active</label>
                </div>
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-xl">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold">Update Coupon</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
