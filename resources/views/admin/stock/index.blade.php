@extends('admin.layouts.admin', ['title' => 'Stock & Inventory Management'])

@section('content')
<div x-data="{
    threshold: {{ $threshold }},
    totalVariants: {{ $totalVariants }},
    lowCount: {{ $lowStockCount }},
    zeroCount: {{ $zeroStockCount }},
    async updateStock(variantId, newStock) {
        try {
            const token = document.querySelector('meta[name=csrf-token]').content;
            const res = await fetch('{{ route('admin.stock.update') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ variant_id: variantId, stock: parseInt(newStock) })
            });
            const data = await res.json();
            if (data.success) {
                if (data.zero_stock_count !== undefined) {
                    this.zeroCount = data.zero_stock_count;
                }
                if (data.low_stock_count !== undefined) {
                    this.lowCount = data.low_stock_count;
                }
                window.dispatchEvent(new CustomEvent('stock-count-updated', {
                    detail: {
                        zeroStockCount: data.zero_stock_count,
                        lowStockCount: data.low_stock_count
                    }
                }));
                window.showToast(data.message, 'success');
                return data;
            } else {
                window.showToast(data.message || 'Failed to update stock.', 'error');
                return null;
            }
        } catch (err) {
            window.showToast('Network error updating stock.', 'error');
            return null;
        }
    }
}" class="space-y-6">

    <!-- Header & Metric Cards -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">Stock &amp; Inventory</h2>
            <p class="text-xs text-[#5C6658] mt-1">Live variant inventory tracking, instant inline stock adjustments, and low stock warnings</p>
        </div>

        <!-- Threshold Config Card -->
        <form method="POST" action="{{ route('admin.stock.threshold') }}" class="glass-card px-4 py-2.5 rounded-xl border border-gold-500/30 flex items-center gap-3">
            @csrf
            <div class="text-xs">
                <span class="text-[#174D35] font-semibold block">Low Stock Alert:</span>
                <span class="text-[10px] text-[#5C6658]">&le; {{ $threshold }} units</span>
            </div>
            <div class="relative">
                <input type="number" name="threshold" value="{{ $threshold }}" min="1" max="1000" class="w-16 px-2 py-1 text-xs rounded bg-white border border-[#E5D5A5] text-[#292D27] font-mono text-center focus:outline-none focus:border-[#174D35]">
            </div>
            <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold bg-[#174D35] text-white hover:bg-[#376B48] rounded border border-[#174D35] transition">
                Set
            </button>
        </form>
    </div>

    <!-- Inventory Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        
        <!-- All Variants -->
        <a href="{{ route('admin.stock.index', ['tab' => 'all']) }}" 
           class="glass-card p-5 rounded-xl border {{ $tab === 'all' ? 'border-[#174D35] ring-2 ring-[#174D35]/20' : 'border-gold-500/20' }} transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading uppercase tracking-wider text-[#5C6658]">Total Tracked SKUs</span>
                <span class="p-2 rounded-lg bg-gold-500/10 text-gold-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-[#174D35]">{{ $totalVariants }}</span>
                <span class="text-xs text-[#B28A36] font-semibold">All Packs</span>
            </div>
        </a>

        <!-- Low Stock -->
        <a href="{{ route('admin.stock.index', ['tab' => 'low_stock']) }}" 
           class="glass-card p-5 rounded-xl border {{ $tab === 'low_stock' ? 'border-yellow-500 ring-2 ring-yellow-500/20' : 'border-gold-500/20' }} transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading uppercase tracking-wider text-[#5C6658]">Low Stock Warnings</span>
                <span class="p-2 rounded-lg bg-yellow-500/10 text-yellow-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-yellow-600" x-text="lowCount">{{ $lowStockCount }}</span>
                <span class="text-xs text-yellow-700">&le; {{ $threshold }} units remaining</span>
            </div>
        </a>

        <!-- Zero Stock -->
        <a href="{{ route('admin.stock.index', ['tab' => 'zero_stock']) }}" 
           class="glass-card p-5 rounded-xl border {{ $tab === 'zero_stock' ? 'border-red-500 ring-2 ring-red-500/20' : 'border-gold-500/20' }} transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading uppercase tracking-wider text-[#5C6658]">Out of Stock (Zero)</span>
                <span class="p-2 rounded-lg bg-red-500/10 text-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-3xl font-extrabold text-red-600" x-text="zeroCount">{{ $zeroStockCount }}</span>
                <span class="text-xs text-red-600 font-semibold">Immediate Restock</span>
            </div>
        </a>

    </div>

    <!-- Filter & Search Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.stock.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="sm:col-span-2 lg:col-span-4 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Product Name or Variant SKU..."
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div>
                <select name="category" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">
                    Filter
                </button>
                <a href="{{ route('admin.stock.index', ['tab' => $tab]) }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Stock Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Product &amp; Variant</th>
                        <th>Category</th>
                        <th>Variant SKU</th>
                        <th>Variant Price (MRP)</th>
                        <th>Status</th>
                        <th>Current Units</th>
                        <th class="text-right">Quick Stock Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($variants as $variant)
                        <tr x-data="{ 
                            currentStock: {{ (int) $variant->stock }}, 
                            savedStock: {{ (int) $variant->stock }},
                            saving: false,
                            async saveStock() {
                                const val = parseInt(this.currentStock);
                                if (isNaN(val) || val < 0) {
                                    window.showToast('Please enter a valid stock number (0 or higher).', 'error');
                                    return;
                                }
                                this.saving = true;
                                const res = await updateStock({{ $variant->id }}, val);
                                this.saving = false;
                                if (res && res.success) {
                                    this.savedStock = res.stock;
                                    this.currentStock = res.stock;
                                }
                            }
                        }">
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($variants->currentPage() - 1) * $variants->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center">
                                        <img src="{{ $variant->product?->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $variant->product?->name }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.show', $variant->product_id) }}" class="font-semibold text-[#174D35] hover:text-[#376B48] text-xs transition" title="View Product Details">
                                            {{ $variant->product?->name }}
                                        </a>
                                        <div class="text-[11px] text-[#B28A36] font-medium">
                                            Pack: <span class="text-[#174D35] font-semibold">{{ $variant->label }}</span>
                                            @if($variant->is_default)
                                                <span class="text-[9px] text-[#5C6658]">(Default)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-xs text-[#5C6658]">
                                    {{ $variant->product?->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-[#B28A36] font-semibold">{{ $variant->sku }}</span>
                            </td>
                            <td>
                                <span class="font-bold text-[#174D35] text-xs font-mono">&#8377;{{ number_format($variant->price, 2) }}</span>
                            </td>
                            <td>
                                <span x-show="savedStock <= 0" 
                                      style="{{ $variant->stock <= 0 ? '' : 'display: none;' }}"
                                      class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                                    Out of Stock
                                </span>
                                <span x-show="savedStock > 0 && savedStock <= threshold" 
                                      style="{{ ($variant->stock > 0 && $variant->stock <= $threshold) ? '' : 'display: none;' }}"
                                      class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-yellow-500/15 text-yellow-300 border border-yellow-500/30">
                                    Low Stock
                                </span>
                                <span x-show="savedStock > threshold" 
                                      style="{{ $variant->stock > $threshold ? '' : 'display: none;' }}"
                                      class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                    In Stock
                                </span>
                            </td>
                            <td>
                                <span class="font-mono font-bold text-sm" 
                                      :class="{ 
                                          'text-red-400': savedStock <= 0, 
                                          'text-yellow-400': savedStock > 0 && savedStock <= threshold, 
                                          'text-white': savedStock > threshold 
                                      }" 
                                      x-text="savedStock + ' units'">
                                    {{ $variant->stock }} units
                                </span>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex items-center gap-2 justify-end">
                                    <input type="number" 
                                           x-model.number="currentStock" 
                                           @keydown.enter.prevent="saveStock()"
                                           min="0" 
                                           class="w-20 px-2.5 py-1 text-xs rounded bg-dark-surface border border-gold-500/30 text-white font-mono text-center focus:outline-none focus:border-gold-400 transition"
                                           :class="{ 'border-gold-400 ring-1 ring-gold-400/40': currentStock !== savedStock }">
                                    
                                    <button type="button" 
                                            @click="saveStock()" 
                                            :disabled="saving"
                                            class="px-3 py-1 bg-gold-500/20 hover:bg-gold-500/30 text-gold-300 rounded text-xs font-semibold border border-gold-500/40 transition flex items-center gap-1.5 disabled:opacity-50"
                                            :class="{ 'bg-gold-500/35 text-white border-gold-400 shadow-sm': currentStock !== savedStock }">
                                        <svg x-show="saving" class="animate-spin w-3 h-3 text-gold-300" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                        </svg>
                                        <span x-text="saving ? 'Saving...' : 'Save'">Save</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-dark-muted text-xs">
                                No variant items found in this view.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($variants->hasPages())
            <div class="p-4 border-t border-gold-500/15">
                {{ $variants->links('global.components.pagination') }}
            </div>
        @endif
    </div>

</div>
@endsection
