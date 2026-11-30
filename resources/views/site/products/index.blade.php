@extends('site.layouts.app', ['title' => __('All Products') . ' - Golden Green Leaf'])

@section('content')
<div x-data="{ showMobileFilters: false }" class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6 sm:space-y-8">

    <!-- Header Banner -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-[#174D35] font-semibold block">{{ __('Complete Catalog') }}</span>
        <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-[#174D35] uppercase">{{ __('Explore Natural Products') }}</h1>
        <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">
            {{ __('All items are 100% natural, direct farm-harvested, and priced purely under transparent MRP.') }}
        </p>
    </div>

    <!-- Mobile Filter Toggle Button -->
    <div class="lg:hidden">
        <button type="button" 
                @click="showMobileFilters = !showMobileFilters" 
                class="w-full flex items-center justify-between p-3.5 rounded-xl bg-white border border-[#E5D5A5] text-xs font-semibold text-[#174D35] shadow-sm">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#174D35]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                <span>{{ __('Filter Products') }}</span>
                @if(request()->anyFilled(['category', 'min_price', 'max_price', 'availability', 'filter']))
                    <span class="px-1.5 py-0.5 rounded-full bg-[#174D35] text-white text-[9px] font-bold">{{ __('Active') }}</span>
                @endif
            </span>
            <span class="text-[11px] text-[#5C6658] font-normal flex items-center gap-1">
                <span x-text="showMobileFilters ? '{{ __('Hide') }}' : '{{ __('Show') }}'"></span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': showMobileFilters }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 sm:gap-8">
        
        <!-- Filters Sidebar (Collapsible on mobile) -->
        <aside :class="{ 'hidden': !showMobileFilters, 'block': showMobileFilters }" class="lg:!block space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-[#E5D5A5] shadow-sm space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-[#E5D5A5]">
                    <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-[#174D35]">{{ __('Filters') }}</h3>
                    @if(request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'availability', 'filter']))
                        <a href="{{ route('site.products.index') }}" class="text-[11px] text-[#5C6658] hover:text-[#174D35]">{{ __('Reset All') }}</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('site.products.index') }}" class="space-y-6">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif

                    <!-- Category Selection -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-semibold">{{ __('Category') }}</label>
                        <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-semibold">{{ __('Price Range') }} (&#8377;)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="{{ __('Min') }}" class="px-3 py-1.5 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="{{ __('Max') }}" class="px-3 py-1.5 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="pt-2">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-[#292D27] font-medium">
                            <input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded bg-white border-[#E5D5A5] text-[#174D35] focus:ring-0">
                            <span>{{ __('In Stock Only') }}</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                        {{ __('Apply Filters') }}
                    </button>
                </form>
            </div>
        </aside>

        <!-- Product Listing Content -->
        <main class="lg:col-span-3 space-y-6">
            
            <!-- Sorting & Count Bar -->
            <div class="glass-panel p-3.5 sm:p-4 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <span class="text-[#5C6658] leading-relaxed">
                    {{ __('Showing') }} <strong class="text-[#174D35] font-bold">{{ $products->total() }}</strong> {{ __('natural products') }}
                </span>

                <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto min-w-0">
                    <span class="text-[#5C6658] shrink-0 font-medium">{{ __('Sort:') }}</span>
                    <form method="GET" action="{{ route('site.products.index') }}" class="inline-flex flex-1 sm:flex-initial min-w-0">
                        @foreach(request()->except('sort') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto bg-white px-3 py-1.5 rounded-lg border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35] text-xs min-w-0">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name A-Z') }}</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($products as $product)
                    @include('site.products.card', ['product' => $product])
                @empty
                    <div class="col-span-full glass-card p-12 text-center rounded-2xl border border-gold-500/20 space-y-3">
                        <p class="font-heading text-lg text-[#174D35] font-bold">{{ __('No products found') }}</p>
                        <p class="text-xs text-[#5C6658]">{{ __('Try clearing your filters to view more items.') }}</p>
                        <a href="{{ route('site.products.index') }}" class="inline-block mt-2 btn-gold px-4 py-2 rounded-lg text-xs font-semibold">
                            {{ __('Reset Filters') }}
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

        </main>

    </div>

</div>
@endsection
