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
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            
            <!-- Search -->
            <div class="lg:col-span-2 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, SKU or HSN..."
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-dark-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <!-- Category -->
            <div>
                <select name="category" class="w-full px-3 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">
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
                <select name="stock_status" class="w-full px-3 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">
                    <option value="">All Stock Status</option>
                    <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>In Stock Only</option>
                    <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock Only</option>
                </select>
            </div>

            <!-- Missing Tamil Filter -->
            <div>
                <select name="missing_tamil" class="w-full px-3 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">
                    <option value="">All Languages</option>
                    <option value="1" {{ request('missing_tamil') == '1' ? 'selected' : '' }}>Missing Tamil</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 rounded-lg bg-gold-500/15 text-gold-300 hover:bg-gold-500/25 border border-gold-500/30 text-xs font-semibold transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'category', 'stock_status', 'missing_tamil', 'sort']))
                    <a href="{{ route('admin.products.index') }}" class="px-3 py-2 rounded-lg bg-dark-surface text-dark-muted hover:text-white text-xs">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Products Table -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Base MRP</th>
                        <th>Variants</th>
                        <th>Total Stock</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-lg bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center">
                                        <img src="{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="font-semibold text-white hover:text-gold-300 text-sm transition">
                                            {{ $product->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            @if($product->isMissingTamil(['name']))
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/15 text-amber-300 border border-amber-500/30 font-semibold" title="Missing Tamil Translation">Missing Tamil</span>
                                            @else
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 font-semibold" title="Tamil Translation Added">தமிழ் ✓</span>
                                            @endif
                                            @if($product->is_featured)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-gold-500/10 text-gold-400 border border-gold-500/30 font-semibold uppercase">Featured</span>
                                            @endif
                                            @if($product->is_best_seller)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-leaf-500/10 text-leaf-400 border border-leaf-500/30 font-semibold uppercase">Best Seller</span>
                                            @endif
                                            @if($product->is_new)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-blue-500/10 text-blue-300 border border-blue-500/30 font-semibold uppercase">New</span>
                                            @endif
                                            @if($product->is_offer)
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/15 text-amber-300 border border-amber-500/40 font-semibold uppercase">Offer</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-xs text-dark-muted font-medium">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <span class="font-mono text-xs text-gold-400/90">{{ $product->sku }}</span>
                            </td>
                            <td>
                                <span class="font-bold text-white text-sm">&#8377;{{ number_format($product->mrp, 2) }}</span>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1 max-w-[150px]">
                                    @foreach($product->variants as $variant)
                                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted">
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
                                @if($product->status === 'active')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                        Active
                                    </span>
                                @elseif($product->status === 'draft')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-500/15 text-gray-300 border border-gray-500/30">
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.products.show', $product->id) }}" class="p-1.5 rounded text-dark-muted hover:text-gold-300 hover:bg-gold-500/10 transition" title="View Product Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>

                                    <a href="{{ route('site.product.show', $product->slug) }}" target="_blank" class="p-1.5 rounded text-dark-muted hover:text-leaf-300 hover:bg-leaf-500/10 transition" title="Preview on Store">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>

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
                            <td colspan="8" class="text-center py-8 text-dark-muted text-xs">
                                No products found matching your filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-gold-500/15">
                {{ $products->links('global.components.pagination') }}
            </div>
        @endif
    </div>

</div>
@endsection
