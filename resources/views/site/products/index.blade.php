@extends('site.layouts.app', ['title' => 'All Products - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header Banner -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-leaf-400 font-semibold block">Complete Catalog</span>
        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold gold-gradient-text uppercase">Explore Natural Products</h1>
        <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
            All items are 100% natural, direct farm-harvested, and priced purely under transparent MRP.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Filters Sidebar -->
        <aside class="space-y-6">
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-gold-500/15">
                    <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">Filters</h3>
                    @if(request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'availability']))
                        <a href="{{ route('site.products.index') }}" class="text-[11px] text-dark-muted hover:text-gold-300">Reset All</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('site.products.index') }}" class="space-y-6">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    <!-- Category Selection -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">Category</label>
                        <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">Price Range (&#8377;)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="px-3 py-1.5 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="px-3 py-1.5 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none">
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="pt-2">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-white">
                            <input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded bg-black border-gold-500/40 text-gold-500 focus:ring-0">
                            <span>In Stock Only</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-2 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                        Apply Filters
                    </button>
                </form>
            </div>
        </aside>

        <!-- Product Listing Content -->
        <main class="lg:col-span-3 space-y-6">
            
            <!-- Sorting & Count Bar -->
            <div class="glass-panel p-4 rounded-xl flex items-center justify-between text-xs">
                <span class="text-dark-muted">
                    Showing <strong class="text-white">{{ $products->total() }}</strong> natural products
                </span>

                <div class="flex items-center gap-2">
                    <span class="text-dark-muted">Sort:</span>
                    <form method="GET" action="{{ route('site.products.index') }}" class="inline">
                        @foreach(request()->except('sort') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="bg-dark-surface px-3 py-1.5 rounded-lg border border-gold-500/20 text-white focus:outline-none focus:border-gold-400 text-xs">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name A-Z</option>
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
                        <p class="font-heading text-lg text-white">No products found.</p>
                        <p class="text-xs text-dark-muted">Try clearing your filters to view more items.</p>
                        <a href="{{ route('site.products.index') }}" class="inline-block mt-2 btn-gold px-4 py-2 rounded-lg text-xs font-semibold">
                            Reset Filters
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
