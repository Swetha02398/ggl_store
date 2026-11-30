@extends('admin.layouts.admin', ['title' => 'Products Management'])

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">Store Products</h2>
            <p class="text-xs text-dark-muted mt-1">Manage single-origin teas, cold-pressed oils, coffees, variants, and gallery</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn-gold px-5 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Add New Product</span>
        </a>
    </div>

    <!-- Filters Strip -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            
            <!-- Search -->
            <div class="lg:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, SKU or HSN..."
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <!-- Category -->
            <div>
                <select name="category" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Stock Status -->
            <div>
                <select name="stock_status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Stock Status</option>
                    <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>In Stock Only</option>
                    <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock Only</option>
                </select>
            </div>

            <!-- Missing Tamil Filter -->
            <div>
                <select name="missing_tamil" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Languages</option>
                    <option value="1" {{ request('missing_tamil') == '1' ? 'selected' : '' }}>Missing Tamil</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">
                    Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">
                    Clear
                </a>
            </div>

        </form>
    </div>

    <!-- Products Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Pricing</th>
                        <th>Variants</th>
                        <th>Total Stock</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center">
                                        <img src="{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.show', $product->id) }}" class="font-semibold text-[#174D35] hover:text-[#376B48] text-sm transition" title="View Product Details">
                                            {{ $product->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            @if($product->isMissingTamil(['name']))
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/15 text-amber-700 border border-amber-500/30 font-semibold" title="Missing Tamil Translation">Missing Tamil</span>
                                            @else
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-leaf-500/15 text-leaf-700 border border-leaf-500/30 font-semibold" title="Tamil Translation Added">தமிழ் ✓</span>
                                            @endif
                                            @if($product->is_featured)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-gold-500/10 text-[#B28A36] border border-gold-500/30 font-semibold uppercase">Featured</span>
                                            @endif
                                            @if($product->is_best_seller)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-leaf-500/10 text-leaf-700 border border-leaf-500/30 font-semibold uppercase">Best Seller</span>
                                            @endif
                                            @if($product->is_new)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-blue-500/10 text-blue-700 border border-blue-500/30 font-semibold uppercase">New</span>
                                            @endif
                                            @if($product->is_offer)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/15 text-amber-700 border border-amber-500/40 font-semibold uppercase">Offer</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-xs text-[#5C6658] font-medium">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-[#B28A36] font-semibold">{{ $product->sku }}</span>
                            </td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="font-bold text-[#174D35] text-sm font-mono">&#8377;{{ number_format($product->display_price, 2) }}</span>
                                    @if($product->effective_compare_price && $product->effective_compare_price > $product->display_price)
                                        <span class="text-[10px] text-red-500 line-through font-mono">&#8377;{{ number_format($product->effective_compare_price, 2) }}</span>
                                    @elseif($product->selling_price && $product->mrp > $product->selling_price)
                                        <span class="text-[10px] text-red-500 line-through font-mono">&#8377;{{ number_format($product->mrp, 2) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1 max-w-[150px]">
                                    @foreach($product->variants as $variant)
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] font-medium">
                                            {{ $variant->label }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @php $totalStock = $product->variants->sum('stock'); @endphp
                                @if($totalStock <= 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                                        0 (Out of Stock)
                                    </span>
                                @elseif($totalStock <= 5)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-yellow-500/15 text-yellow-300 border border-yellow-500/30">
                                        {{ $totalStock }} units (Low)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                        {{ $totalStock }} units
                                    </span>
                                @endif
                            </td>
                            <td>
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.products.toggle-status', $product->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $product->status === 'active' ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $product->status === 'active' ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>

                                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Permanently remove this product and its variants?');" class="inline">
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
                            <td colspan="9" class="text-center py-8 text-dark-muted text-xs">
                                No products found matching your filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-gold-500/15">
                {{ $products->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
