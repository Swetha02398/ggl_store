@extends('admin.layouts.admin', ['title' => 'Product Details: ' . $product->name])

@section('content')
<div x-data="{
    activeTab: 'en',
    previewImage: '{{ $product->primaryImage?->url ?? asset('images/products/placeholder.svg') }}'
}" class="space-y-6">

    <!-- Top Navigation Bar -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}" class="text-xs text-dark-muted hover:text-gold-400 font-mono transition">&larr; Back to Products</a>
                <span class="text-dark-muted">/</span>
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30 font-mono">{{ $product->sku }}</span>
                <span class="text-dark-muted">/</span>
                <span class="text-xs font-mono text-dark-muted">#{{ $product->id }}</span>
            </div>
            <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                <h1 class="text-xl font-heading font-bold gold-gradient-text">{{ $product->name }}</h1>
                @if($product->name_ta)
                    <span class="text-sm font-medium text-gold-300/80 font-tamil">({{ $product->name_ta }})</span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('site.product.show', $product->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold border border-gold-500/30 text-gold-300 hover:bg-gold-500/10 transition flex items-center gap-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Storefront Preview</span>
            </a>

            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Edit Product</span>
            </a>

            <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" onsubmit="return confirm('Permanently remove this product and all associated variants?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 rounded-xl border border-red-500/20 text-red-400 hover:bg-red-500/10 transition" title="Delete Product">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Stats Cards (4 Columns) -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Base Pricing -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Base Pricing</span>
            <div class="mt-1 flex items-baseline gap-2">
                <span class="text-xl font-bold font-mono gold-gradient-text">₹{{ number_format($product->display_price, 2) }}</span>
                @if($product->effective_compare_price && $product->effective_compare_price > $product->display_price)
                    <span class="text-xs text-red-400 line-through font-mono">₹{{ number_format($product->effective_compare_price, 2) }}</span>
                @endif
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">Base MRP: ₹{{ number_format($product->mrp, 2) }}</span>
        </div>

        <!-- Total Stock -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Total Stock</span>
            <div class="mt-1">
                @php $totalStock = $product->variants->sum('stock'); @endphp
                @if($totalStock <= 0)
                    <span class="text-xl font-bold font-mono text-red-400">{{ $totalStock }} units</span>
                    <span class="text-[10px] text-red-400/80 block mt-1">Out of stock</span>
                @elseif($totalStock <= 10)
                    <span class="text-xl font-bold font-mono text-yellow-400">{{ $totalStock }} units</span>
                    <span class="text-[10px] text-yellow-400/80 block mt-1">Low inventory warning</span>
                @else
                    <span class="text-xl font-bold font-mono text-leaf-400">{{ $totalStock }} units</span>
                    <span class="text-[10px] text-leaf-400/80 block mt-1">Healthy inventory</span>
                @endif
            </div>
        </div>

        <!-- Variants -->
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <span class="text-[10px] uppercase font-mono text-[#5C6658] font-semibold tracking-wider block">Variants</span>
            <div class="mt-1">
                <span class="text-xl font-bold font-mono text-[#174D35]">{{ $product->variants->count() }}</span>
                <span class="text-xs text-[#5C6658] ml-1">SKU pack{{ $product->variants->count() !== 1 ? 's' : '' }}</span>
            </div>
            <span class="text-[10px] text-[#5C6658] block mt-1">Default: {{ $product->defaultVariant?->label ?? 'Standard' }}</span>
        </div>

        <!-- Status & Visibility -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20">
            <span class="text-[10px] uppercase font-mono text-dark-muted tracking-wider block">Status</span>
            <div class="mt-1.5 flex items-center gap-1.5 flex-wrap">
                @if($product->status === 'active')
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                        Active
                    </span>
                @elseif($product->status === 'draft')
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-gray-500/15 text-gray-300 border border-gray-500/30">
                        Draft
                    </span>
                @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-red-500/15 text-red-300 border border-red-500/30">
                        Inactive
                    </span>
                @endif

                @if($product->is_featured)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-gold-500/20 text-gold-300 border border-gold-500/40">Featured</span>
                @endif
                @if($product->is_new)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-blue-500/20 text-blue-300 border border-blue-500/40">New</span>
                @endif
                @if($product->is_best_seller)
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold uppercase bg-purple-500/20 text-purple-300 border border-purple-500/40">Best Seller</span>
                @endif
            </div>
            <span class="text-[10px] text-dark-muted block mt-1">Storefront visibility state</span>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Column: Details, Description, Variants (8 cols) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Basic Information & Catalog Categorization -->
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Product Specifications</h2>
                    <span class="text-[11px] text-dark-muted font-mono">ID: {{ $product->id }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="space-y-1">
                        <span class="text-dark-muted font-mono text-[10px] uppercase">Category</span>
                        <div class="font-semibold text-dark-text">
                            @if($product->category)
                                @if($product->category->parent)
                                    <span class="text-dark-muted">{{ $product->category->parent->name }} →</span>
                                @endif
                                <span class="text-gold-400">{{ $product->category->name }}</span>
                                @if($product->category->name_ta)
                                    <span class="text-dark-muted text-[11px]">({{ $product->category->name_ta }})</span>
                                @endif
                            @else
                                <span class="text-dark-muted italic">Uncategorized</span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-1">
                        <span class="text-dark-muted font-mono text-[10px] uppercase">Base SKU</span>
                        <div class="font-mono font-bold text-white">{{ $product->sku }}</div>
                    </div>

                    <div class="space-y-1">
                        <span class="text-dark-muted font-mono text-[10px] uppercase">HSN Code</span>
                        <div class="font-mono text-dark-text">{{ $product->hsn_code ?: 'Not Specified' }}</div>
                    </div>

                    <div class="space-y-1">
                        <span class="text-dark-muted font-mono text-[10px] uppercase">Shelf Life</span>
                        <div class="text-dark-text">{{ $product->shelf_life ?: 'Not Specified' }}</div>
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <span class="text-dark-muted font-mono text-[10px] uppercase">Storefront URL Slug</span>
                        <div class="font-mono text-dark-text text-[11px] bg-dark-surface/60 p-2 rounded-lg border border-gold-500/15 flex items-center justify-between">
                            <span class="text-gold-300/90 truncate">/product/{{ $product->slug }}</span>
                            <a href="{{ route('site.product.show', $product->slug) }}" target="_blank" class="text-gold-400 hover:text-white flex-shrink-0 ml-2 text-[10px]">Open &nearr;</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content & Descriptions (Bilingual Tabs) -->
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Product Content & Description</h2>

                    <!-- Language Switcher Tabs -->
                    <div class="flex items-center gap-1.5 bg-dark-surface p-1 rounded-lg border border-gold-500/20">
                        <button type="button" @click="activeTab = 'en'"
                                class="px-3 py-1 rounded text-xs font-semibold transition"
                                :class="activeTab === 'en' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                            English
                        </button>
                        <button type="button" @click="activeTab = 'ta'"
                                class="px-3 py-1 rounded text-xs font-semibold transition flex items-center gap-1"
                                :class="activeTab === 'ta' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                            <span>தமிழ் (Tamil)</span>
                            @if(empty($product->name_ta) && empty($product->description_ta))
                                <span class="text-[9px] px-1 rounded bg-amber-500/20 text-amber-300">Empty</span>
                            @else
                                <span class="text-[9px] px-1 rounded bg-leaf-500/20 text-leaf-300">✓</span>
                            @endif
                        </button>
                    </div>
                </div>

                <!-- English Content Panel -->
                <div x-show="activeTab === 'en'" class="space-y-4 text-xs">
                    <div>
                        <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Product Title (English)</span>
                        <p class="text-sm font-semibold text-white">{{ $product->name }}</p>
                    </div>

                    @if($product->short_description)
                        <div>
                            <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Short Summary / Highlights</span>
                            <div class="p-3 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-dark-text leading-relaxed">
                                {{ $product->short_description }}
                            </div>
                        </div>
                    @endif

                    <div>
                        <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Detailed Description</span>
                        <div class="p-3.5 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-dark-text leading-relaxed whitespace-pre-line">
                            {{ $product->description ?: 'No detailed description provided.' }}
                        </div>
                    </div>

                    @if($product->ingredients)
                        <div>
                            <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Ingredients</span>
                            <div class="p-3 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-gold-300 font-medium">
                                {{ $product->ingredients }}
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Tamil Content Panel -->
                <div x-show="activeTab === 'ta'" class="space-y-4 text-xs" style="display: none;">
                    <div>
                        <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">பொருளின் பெயர் (Tamil Name)</span>
                        <p class="text-sm font-semibold text-white font-tamil">{{ $product->name_ta ?: 'தமிழ் பெயர் உள்ளிடப்படவில்லை' }}</p>
                    </div>

                    @if($product->short_description_ta)
                        <div>
                            <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">சுருக்கமான விளக்கம் (Short Summary)</span>
                            <div class="p-3 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-dark-text leading-relaxed font-tamil">
                                {{ $product->short_description_ta }}
                            </div>
                        </div>
                    @endif

                    <div>
                        <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">முழு விவரம் (Full Description)</span>
                        <div class="p-3.5 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-dark-text leading-relaxed whitespace-pre-line font-tamil">
                            {{ $product->description_ta ?: 'தமிழ் விளக்கம் உள்ளிடப்படவில்லை.' }}
                        </div>
                    </div>

                    @if($product->ingredients_ta)
                        <div>
                            <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">பொருட்கள் (Ingredients)</span>
                            <div class="p-3 rounded-lg bg-dark-surface/60 border border-gold-500/15 text-gold-300 font-medium font-tamil">
                                {{ $product->ingredients_ta }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Variants Table -->
            <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-gold-sm">
                <div class="p-5 border-b border-gold-500/15 flex items-center justify-between">
                    <div>
                        <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Product Variants & Inventory</h2>
                        <p class="text-[11px] text-dark-muted mt-0.5">Sizes, packaging options, SKU tracking, and individual stock counts</p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-gold-500/10 text-gold-400 font-mono text-xs border border-gold-500/20">
                        {{ $product->variants->count() }} Variants
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-surface-elevated/80 border-b border-gold-500/20 text-dark-muted uppercase font-mono text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3.5">Variant Label</th>
                                <th class="p-3.5">Tamil Label</th>
                                <th class="p-3.5">SKU</th>
                                <th class="p-3.5">Selling Price</th>
                                <th class="p-3.5">MRP Price</th>
                                <th class="p-3.5">Current Stock</th>
                                <th class="p-3.5 text-center">Default</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gold-500/10">
                            @forelse($product->variants as $variant)
                                <tr class="hover:bg-gold-500/5 transition">
                                    <td class="p-3.5 font-semibold text-white">
                                        {{ $variant->label }}
                                    </td>
                                    <td class="p-3.5 text-dark-muted font-tamil">
                                        {{ $variant->label_ta ?: '-' }}
                                    </td>
                                    <td class="p-3.5 font-mono text-gold-400">
                                        {{ $variant->sku }}
                                    </td>
                                    <td class="p-3.5 font-mono font-bold text-white">
                                        ₹{{ number_format($variant->price, 2) }}
                                    </td>
                                    <td class="p-3.5 font-mono text-dark-muted">
                                        @if($variant->compare_price && $variant->compare_price > $variant->price)
                                            <span class="text-red-400 line-through">₹{{ number_format($variant->compare_price, 2) }}</span>
                                        @else
                                            <span>₹{{ number_format($variant->compare_price ?: $product->mrp, 2) }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 font-mono">
                                        @if($variant->stock <= 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-500/15 text-red-300 border border-red-500/30">
                                                0 (Out of stock)
                                            </span>
                                        @elseif($variant->stock <= 10)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-yellow-500/15 text-yellow-300 border border-yellow-500/30">
                                                {{ $variant->stock }} units (Low)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-leaf-500/15 text-leaf-300 border border-leaf-500/30">
                                                {{ $variant->stock }} units
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3.5 text-center">
                                        @if($variant->is_default)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gold-500/20 text-gold-300 border border-gold-500/40">
                                                Default
                                            </span>
                                        @else
                                            <span class="text-dark-muted font-mono text-[10px]">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-dark-muted">No variants created for this product.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SEO & Meta Information (if present) -->
            @if($product->meta_title || $product->meta_description || $product->meta_keywords)
                <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-3">
                    <div class="border-b border-gold-500/15 pb-3">
                        <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Search Engine Optimization (SEO)</h2>
                    </div>

                    <div class="space-y-3 text-xs">
                        @if($product->meta_title)
                            <div>
                                <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Meta Title</span>
                                <p class="text-dark-text font-medium">{{ $product->meta_title }}</p>
                            </div>
                        @endif

                        @if($product->meta_description)
                            <div>
                                <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Meta Description</span>
                                <p class="text-dark-muted">{{ $product->meta_description }}</p>
                            </div>
                        @endif

                        @if($product->meta_keywords)
                            <div>
                                <span class="text-dark-muted font-mono text-[10px] uppercase block mb-1">Keywords</span>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    @foreach(explode(',', $product->meta_keywords) as $keyword)
                                        @if(trim($keyword))
                                            <span class="px-2 py-0.5 rounded bg-dark-surface text-gold-400 border border-gold-500/20 text-[10px] font-mono">
                                                {{ trim($keyword) }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: Gallery, Primary Image & Audit Info (4 cols) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Primary Image & Gallery Preview -->
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
                <div class="flex items-center justify-between border-b border-gold-500/15 pb-3">
                    <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Product Gallery</h2>
                    <span class="text-[11px] text-dark-muted font-mono">{{ $product->images->count() }} image{{ $product->images->count() !== 1 ? 's' : '' }}</span>
                </div>

                <!-- Large Active Image Display -->
                <div class="w-full aspect-square rounded-xl bg-dark-surface border border-gold-500/20 overflow-hidden flex items-center justify-center p-2">
                    <img :src="previewImage" alt="{{ $product->name }}" class="w-full h-full object-contain rounded-lg transition duration-200">
                </div>

                <!-- Gallery Thumbnails -->
                @if($product->images->count() > 0)
                    <div>
                        <span class="text-[10px] uppercase font-mono text-dark-muted block mb-2">Click thumbnail to inspect</span>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach($product->images as $img)
                                <div @click="previewImage = '{{ $img->url }}'" 
                                     :class="previewImage === '{{ $img->url }}' ? 'border-gold-400 ring-2 ring-gold-400/50' : 'border-white/10 hover:border-gold-500/40'"
                                     class="relative aspect-square rounded-lg overflow-hidden border bg-dark-surface cursor-pointer p-1 transition">
                                    <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-full object-cover rounded">
                                    @if($img->is_primary)
                                        <span class="absolute top-1 left-1 bg-gold-gradient text-black font-bold text-[8px] px-1 py-0.2 rounded shadow">
                                            Primary
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-xs text-dark-muted text-center py-2">No product gallery images uploaded.</p>
                @endif
            </div>

            <!-- Audit & Record Details -->
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-3">
                <div class="border-b border-gold-500/15 pb-3">
                    <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Record Information</h2>
                </div>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-dark-muted">Created:</span>
                        <span class="font-mono text-white">{{ $product->created_at?->format('d M Y, h:i A') ?: 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-muted">Last Modified:</span>
                        <span class="font-mono text-white">{{ $product->updated_at?->format('d M Y, h:i A') ?: 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-muted">Primary Image:</span>
                        <span class="text-gold-300">{{ $product->primaryImage ? 'Assigned' : 'Default placeholder' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-dark-muted">Tamil Translation:</span>
                        @if($product->name_ta)
                            <span class="text-leaf-400 font-semibold">Available</span>
                        @else
                            <span class="text-amber-400 font-semibold">Missing Name</span>
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-gold-500/15 flex items-center justify-between gap-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="w-full text-center px-3 py-2 rounded-lg bg-gold-500/10 text-gold-300 hover:bg-gold-500/20 border border-gold-500/30 text-xs font-semibold transition">
                        Edit Full Details
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
