@extends('site.layouts.app', ['title' => $category->display_name . ' - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Breadcrumbs -->
    <nav class="flex items-center gap-2 text-xs text-[#5C6658] font-medium">
        <a href="{{ route('site.home') }}" class="hover:text-[#174D35]">{{ __('Home') }}</a>
        <span>&rsaquo;</span>
        <a href="{{ route('site.categories.index') }}" class="hover:text-[#174D35]">{{ __('Categories') }}</a>
        @if($category->parent)
            <span>&rsaquo;</span>
            <a href="{{ route('site.category.show', $category->parent->slug) }}" class="hover:text-[#174D35]">{{ $category->parent->display_name }}</a>
        @endif
        <span>&rsaquo;</span>
        <span class="text-[#174D35] font-semibold">{{ $category->display_name }}</span>
    </nav>

    <!-- Category Header Banner -->
    <div class="glass-card p-6 sm:p-8 rounded-2xl border border-gold-500/25 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="space-y-2 max-w-2xl">
            <span class="text-xs uppercase tracking-widest text-[#174D35] font-heading font-semibold">{{ __('Pure Tradition') }}</span>
            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#174D35] uppercase">
                {{ $category->display_name }}
            </h1>
            <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">
                {{ $category->display_description ?? __('Discover our handpicked natural harvest, directly cold-pressed or estate-blended.') }}
            </p>

            <!-- Subcategory filter pills -->
            @if($category->children->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 pt-3">
                    <span class="text-[11px] text-[#174D35] uppercase font-heading font-semibold">{{ __('Subcategories:') }}</span>
                    @foreach($category->children as $child)
                        <a href="{{ route('site.category.show', $child->slug) }}" class="text-xs px-2.5 py-1 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] hover:bg-[#174D35] hover:text-white transition">
                            {{ $child->display_name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="shrink-0 text-right">
            <span class="font-mono text-xs text-[#5C6658] block">{{ __('Showing Available Items') }}</span>
            <span class="font-heading text-2xl font-bold text-[#174D35]">{{ $products->total() }} {{ __('Products') }}</span>
        </div>
    </div>

    <!-- Filters & Sort Bar -->
    <div class="glass-panel p-4 rounded-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('site.category.show', $category->slug) }}" class="w-full flex flex-wrap items-center gap-3 text-xs">
            
            <!-- Availability filter -->
            <label class="flex items-center gap-2 cursor-pointer bg-white px-3 py-2 rounded-lg border border-[#E5D5A5] text-[#292D27] hover:border-[#174D35]">
                <input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded bg-white border-[#E5D5A5] text-[#174D35] focus:ring-0">
                <span class="text-[#292D27]">{{ __('In Stock Only') }}</span>
            </label>

            <!-- Price filter -->
            <div class="flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-lg border border-[#E5D5A5]">
                <span class="text-[#5C6658]">&#8377;</span>
                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-16 bg-transparent text-[#292D27] placeholder-[#8F998A] focus:outline-none text-xs">
                <span class="text-[#5C6658]">-</span>
                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-16 bg-transparent text-[#292D27] placeholder-[#8F998A] focus:outline-none text-xs">
                <button type="submit" class="text-[#174D35] hover:text-[#376B48] font-bold ml-1">{{ __('Go') }}</button>
            </div>

            <!-- Sorting -->
            <div class="w-full sm:w-auto sm:ml-auto flex items-center justify-between sm:justify-end gap-2 min-w-0">
                <span class="text-[#5C6658] shrink-0 font-medium">{{ __('Sort:') }}</span>
                <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto bg-white px-3 py-2 rounded-lg border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35] text-xs min-w-0">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name A-Z') }}</option>
                </select>
            </div>

            @if(request()->anyFilled(['availability', 'min_price', 'max_price', 'sort']))
                <a href="{{ route('site.category.show', $category->slug) }}" class="text-[#5C6658] hover:text-[#174D35] underline">{{ __('Clear') }}</a>
            @endif
        </form>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            @include('site.products.card', ['product' => $product])
        @empty
            <div class="col-span-full glass-card p-12 text-center rounded-2xl border border-gold-500/20 space-y-3">
                <p class="font-heading text-lg text-white">{{ __('No products found in this category.') }}</p>
                <p class="text-xs text-dark-muted">{{ __('Try adjusting your filters or explore other categories.') }}</p>
                <a href="{{ route('site.categories.index') }}" class="inline-block mt-2 btn-gold px-4 py-2 rounded-lg text-xs font-semibold">
                    {{ __('View All Categories') }}
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="pt-6">
            {{ $products->links('global.components.pagination') }}
        </div>
    @endif

</div>
@endsection
