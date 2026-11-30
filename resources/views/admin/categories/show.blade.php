@extends('admin.layouts.admin', ['title' => 'Category Details: ' . $category->name])

@section('content')
<div x-data="{
    editModal: false,
    editCategory: {
        id: '{{ $category->id }}',
        name: '{{ addslashes($category->name) }}',
        name_ta: '{{ addslashes($category->name_ta ?? '') }}',
        parent_id: '{{ $category->parent_id ?? '' }}',
        description: '{{ addslashes($category->description ?? '') }}',
        description_ta: '{{ addslashes($category->description_ta ?? '') }}',
        sort_order: {{ $category->sort_order ?? 0 }},
        is_active: {{ $category->is_active ? 'true' : 'false' }}
    }
}" class="space-y-6">

    <!-- Top Navigation Bar -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.categories.index') }}" class="text-xs text-[#174D35] hover:text-[#376B48] font-mono transition flex items-center gap-1 font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to Categories</span>
                </a>
                <span class="text-dark-muted">/</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30 font-mono">
                    {{ $category->parent_id ? 'Subcategory' : 'Main Range' }}
                </span>
                <span class="text-dark-muted">/</span>
                <span class="text-xs font-mono text-dark-muted">#{{ $category->id }}</span>
            </div>
            <div class="flex items-center gap-3 mt-2 flex-wrap">
                <h1 class="text-2xl font-heading font-bold gold-gradient-text">{{ $category->name }}</h1>
                @if($category->name_ta)
                    <span class="text-base font-medium text-[#B28A36]">({{ $category->name_ta }})</span>
                @else
                    <span class="text-[10px] px-2 py-0.5 rounded bg-amber-500/10 text-amber-700 border border-amber-500/20">No Tamil Name</span>
                @endif
                <span class="text-xs font-mono text-[#5C6658]">/{{ $category->slug }}</span>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('site.category.show', $category->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-gold-500/30 text-gold-300 hover:bg-gold-500/10 transition flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Storefront Preview</span>
            </a>

            <button @click="editModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Edit Category</span>
            </button>

            <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 rounded-xl border border-red-500/20 text-red-400 hover:bg-red-500/10 transition" title="Delete Category">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Stats Cards (4 Columns) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Hierarchy Group -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Parent Group</span>
            <div class="mt-1 flex items-center gap-1.5">
                @if($category->parent)
                    <a href="{{ route('admin.categories.show', $category->parent->id) }}" class="text-sm font-bold text-[#174D35] hover:underline flex items-center gap-1">
                        <span>{{ $category->parent->name }}</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <span class="text-sm font-bold text-gold-400 font-heading">Main Range (Root)</span>
                @endif
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">Level: {{ $category->parent_id ? 'Subcategory' : 'Top Level Range' }}</span>
        </div>

        <!-- Total Products -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Direct Products</span>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold font-mono gold-gradient-text">{{ $category->products_count }}</span>
                <span class="text-xs text-[#5C6658]">items</span>
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">Active in store</span>
        </div>

        <!-- Subcategories Count -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Child Categories</span>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold font-mono text-[#174D35]">{{ $category->children->count() }}</span>
                <span class="text-xs text-[#5C6658]">subcategories</span>
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">{{ $category->children->count() > 0 ? 'Nested under this range' : 'No children' }}</span>
        </div>

        <!-- Status & Sort Order -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <div class="flex items-center justify-between">
                <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Status & Order</span>
                <span class="text-xs font-mono font-bold text-gold-400">#{{ $category->sort_order }}</span>
            </div>
            <div class="mt-1.5">
                <button type="button" 
                        data-toggle-status="{{ route('admin.categories.toggle-status', $category->id) }}"
                        class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold cursor-pointer transition {{ $category->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                        title="Click to toggle status">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $category->is_active ? 'bg-leaf-400' : 'bg-red-400' }}"></span>
                    {{ $category->is_active ? 'Active on Store' : 'Inactive (Hidden)' }}
                </button>
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">Display order: #{{ $category->sort_order }}</span>
        </div>
    </div>

    <!-- Category Information Details Card -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="p-5 border-b border-gold-500/15 flex items-center justify-between">
            <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-gold-400 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Category Overview</span>
            </h3>
            <span class="text-xs font-mono text-dark-muted">Last Updated: {{ $category->updated_at ? $category->updated_at->format('d M Y, h:i A') : 'N/A' }}</span>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Banner / Image Preview -->
            <div class="flex flex-col items-center justify-center p-4 rounded-xl bg-dark-surface/40 border border-gold-500/20">
                <span class="text-xs uppercase font-mono text-dark-muted tracking-wider mb-3">Category Banner / Icon</span>
                <div class="w-36 h-36 rounded-xl overflow-hidden bg-dark-surface border-2 border-gold-500/30 flex items-center justify-center shadow-md">
                    @if($category->image)
                        <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="flex flex-col items-center text-dark-muted">
                            <span class="text-3xl font-heading font-bold text-gold-400">{{ substr($category->name, 0, 1) }}</span>
                            <span class="text-[10px] mt-1">No Image</span>
                        </div>
                    @endif
                </div>
                @if($category->image)
                    <a href="{{ asset($category->image) }}" target="_blank" class="mt-3 text-xs text-[#174D35] hover:underline flex items-center gap-1 font-medium">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>View Full Image</span>
                    </a>
                @endif
            </div>

            <!-- Details Description -->
            <div class="md:col-span-2 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-lg bg-dark-surface/30 border border-gold-500/15">
                        <span class="text-[10px] uppercase font-mono text-dark-muted block">Category Name (English)</span>
                        <p class="text-sm font-semibold text-dark-text mt-1">{{ $category->name }}</p>
                    </div>

                    <div class="p-3.5 rounded-lg bg-dark-surface/30 border border-gold-500/15">
                        <span class="text-[10px] uppercase font-mono text-dark-muted block">வகையின் பெயர் (Tamil)</span>
                        <p class="text-sm font-semibold text-[#B28A36] mt-1">{{ $category->name_ta ?: '—' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-3.5 rounded-lg bg-dark-surface/30 border border-gold-500/15">
                        <span class="text-[10px] uppercase font-mono text-dark-muted block">URL Slug</span>
                        <p class="text-xs font-mono text-gold-400 mt-1">/{{ $category->slug }}</p>
                    </div>

                    <div class="p-3.5 rounded-lg bg-dark-surface/30 border border-gold-500/15">
                        <span class="text-[10px] uppercase font-mono text-dark-muted block">Created Date</span>
                        <p class="text-xs font-mono text-dark-text mt-1">{{ $category->created_at ? $category->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="p-4 rounded-lg bg-dark-surface/30 border border-gold-500/15 space-y-3">
                    <div>
                        <span class="text-[10px] uppercase font-mono text-dark-muted block">Description (English)</span>
                        <p class="text-xs text-dark-text mt-1 leading-relaxed">{{ $category->description ?: 'No English description provided.' }}</p>
                    </div>
                    @if($category->description_ta)
                        <div class="pt-2 border-t border-gold-500/10">
                            <span class="text-[10px] uppercase font-mono text-dark-muted block">விளக்கம் (Tamil)</span>
                            <p class="text-xs text-dark-text mt-1 leading-relaxed">{{ $category->description_ta }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Subcategories Section (if any) -->
    @if($category->children->isNotEmpty())
        <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
            <div class="p-5 border-b border-gold-500/15 flex items-center justify-between">
                <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-gold-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Subcategories ({{ $category->children->count() }})</span>
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="w-16 text-center">S.No</th>
                            <th>Subcategory</th>
                            <th>Products</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->children as $child)
                            <tr>
                                <td class="text-center font-mono text-xs text-gold-400/80">
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-dark-surface/80 border border-gold-500/20 overflow-hidden flex items-center justify-center shrink-0">
                                            @if($child->image)
                                                <img src="{{ asset($child->image) }}" alt="{{ $child->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-xs font-bold text-gold-400 font-heading">{{ substr($child->name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.categories.show', $child->id) }}" class="font-semibold text-[#174D35] hover:text-[#376B48] text-sm hover:underline flex items-center gap-2">
                                                <span>{{ $child->name }}</span>
                                                @if($child->name_ta)
                                                    <span class="text-xs text-[#B28A36] font-normal">({{ $child->name_ta }})</span>
                                                @endif
                                            </a>
                                            <div class="text-[11px] text-[#5C6658] font-mono">/{{ $child->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-bold text-[#174D35] text-xs font-mono">{{ $child->products_count }}</span>
                                    <span class="text-[#5C6658] text-[11px]">items</span>
                                </td>
                                <td>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-gold-500/10 text-gold-400 border border-gold-500/20">
                                        #{{ $child->sort_order }}
                                    </span>
                                </td>
                                <td>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $child->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30' : 'bg-red-500/15 text-red-300 border border-red-500/30' }}">
                                        {{ $child->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.categories.show', $child->id) }}" class="p-1.5 rounded text-[#174D35] hover:text-[#376B48] hover:bg-[#EEF3ED] transition inline-flex items-center gap-1 text-xs font-semibold" title="View Subcategory">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>View</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Products in this Category -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="p-5 border-b border-gold-500/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-heading text-sm uppercase tracking-wider font-semibold text-gold-400 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Products in Category ({{ $products->total() }})</span>
                </h3>
                <p class="text-[11px] text-dark-muted mt-0.5">Showing all products tagged under {{ $category->name }}</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="btn-gold px-3.5 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5 self-start sm:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Add Product</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Pricing</th>
                        <th>Variants</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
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
                                    <div class="w-10 h-10 rounded-lg bg-dark-surface border border-gold-500/20 overflow-hidden shrink-0 flex items-center justify-center">
                                        <img src="{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.products.show', $product->id) }}" class="font-semibold text-[#174D35] hover:text-[#376B48] text-sm hover:underline" title="View Product Details">
                                            {{ $product->name }}
                                        </a>
                                        @if($product->name_ta)
                                            <div class="text-[11px] text-[#B28A36]">({{ $product->name_ta }})</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="font-mono text-xs text-dark-muted">
                                {{ $product->sku ?: '—' }}
                            </td>
                            <td>
                                <div class="flex flex-col">
                                    <span class="font-bold text-[#174D35] text-xs font-mono">&#8377;{{ number_format($product->display_price, 2) }}</span>
                                    @if($product->effective_compare_price && $product->effective_compare_price > $product->display_price)
                                        <span class="text-[10px] text-red-500 line-through font-mono">&#8377;{{ number_format($product->effective_compare_price, 2) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="text-xs font-mono font-medium text-[#174D35]">{{ $product->variants->count() }} variants</span>
                            </td>
                            <td>
                                @php $totalStock = $product->variants->sum('stock'); @endphp
                                @if($totalStock <= 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-500/15 text-red-400 border border-red-500/30">
                                        Out of stock
                                    </span>
                                @elseif($totalStock <= 5)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-yellow-500/15 text-yellow-500 border border-yellow-500/30">
                                        {{ $totalStock }} units (Low)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-leaf-500/15 text-leaf-500 border border-leaf-500/30">
                                        {{ $totalStock }} units
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $product->status === 'active' ? 'bg-leaf-500/15 text-leaf-500 border border-leaf-500/30' : 'bg-red-500/15 text-red-400 border border-red-500/30' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.products.show', $product->id) }}" class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition inline-flex items-center gap-1 text-xs" title="View Product">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>View</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-dark-muted text-xs">
                                No products found in this category yet.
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

    <!-- Edit Category Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="editModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg glass-card p-6 rounded-2xl border border-gold-500/30 bg-dark-surface" @click.outside="editModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-gold-500/20 mb-4">
                    <h3 class="font-heading text-lg font-bold gold-gradient-text uppercase">Edit Category</h3>
                    <button @click="editModal = false" class="text-dark-muted hover:text-white text-xl">&times;</button>
                </div>

                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="redirect_to" value="show">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Category Name (English)</label>
                            <input type="text" name="name" x-model="editCategory.name" required class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">வகையின் பெயர் (Tamil)</label>
                            <input type="text" name="name_ta" x-model="editCategory.name_ta" placeholder="எ.கா. மரச்செக்கு எண்ணெய்கள்" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Parent Category</label>
                        <select name="parent_id" x-model="editCategory.parent_id" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                            <option value="">None (Top-Level Root Category)</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Description (English)</label>
                            <textarea name="description" x-model="editCategory.description" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white focus:outline-none focus:border-gold-400"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">விளக்கம் (Tamil)</label>
                            <textarea name="description_ta" x-model="editCategory.description_ta" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="சுருக்கமான விளக்கம் தமிழில்..."></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Sort Order</label>
                            <input type="number" name="sort_order" x-model="editCategory.sort_order" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Replace Banner</label>
                            <input type="file" name="image" accept="image/*" class="text-xs text-dark-muted file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gold-500/10 file:text-gold-300">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="is_active" value="1" id="edit_active_show" :checked="editCategory.is_active" class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0">
                        <label for="edit_active_show" class="text-xs text-[#292D27] font-semibold cursor-pointer">Active and visible on storefront</label>
                    </div>

                    <div class="pt-4 flex justify-end gap-3 border-t border-[#E5D5A5]">
                        <button type="button" @click="editModal = false" class="px-4 py-2 text-xs text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-lg">Cancel</button>
                        <x-global.components.button type="submit" variant="gold" size="md">Update Category</x-global.components.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
