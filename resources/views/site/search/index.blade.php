@extends('site.layouts.app', ['title' => __('Search') . ': ' . ($q ? $q : __('Search catalog')) . ' - Golden Green Leaf'])

@section('content')
<div x-data="{
    searchQuery: '{{ addslashes($q) }}',
    suggestions: [],
    loading: false,
    showDropdown: false,
    showMobileFilters: false,
    async fetchSuggestions() {
        if (this.searchQuery.length < 2) {
            this.suggestions = [];
            this.showDropdown = false;
            return;
        }
        this.loading = true;
        try {
            const res = await fetch('{{ route('site.search.suggestions') }}?q=' + encodeURIComponent(this.searchQuery));
            this.suggestions = await res.json();
            this.showDropdown = this.suggestions.length > 0;
        } catch(e) {
            this.suggestions = [];
        } finally {
            this.loading = false;
        }
    }
}" class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Search Header with Live Suggestion Autocomplete Input -->
    <div class="max-w-3xl mx-auto space-y-4 text-center">
        <h1 class="font-heading text-3xl font-extrabold gold-gradient-text uppercase">{{ __('Search') }}</h1>
        <p class="text-xs text-dark-muted">{{ __('Find pure wood-pressed oils, hill teas, filter coffees, honeys, and traditional aval') }}</p>

        <!-- Search Bar with Live Suggestion Dropdown -->
        <div class="relative text-left">
            <form method="GET" action="{{ route('site.search') }}">
                <div class="relative">
                    <input type="text" name="q" x-model="searchQuery" 
                           @input.debounce.300ms="fetchSuggestions()" 
                           @focus="if(suggestions.length) showDropdown = true"
                           placeholder="{{ __('Search our pure natural harvests...') }}" 
                           autocomplete="off"
                           class="w-full pl-12 pr-28 py-3.5 rounded-2xl bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] text-sm focus:outline-none focus:border-[#174D35] focus:ring-1 focus:ring-[#174D35] shadow-lg">
                    
                    <svg class="w-5 h-5 absolute left-4 top-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    
                    <button type="submit" class="absolute right-2 top-2 px-5 py-2 btn-gold rounded-xl text-xs font-semibold uppercase tracking-wider">
                        {{ __('Search') }}
                    </button>
                </div>
            </form>

            <!-- Live Suggestion Dropdown -->
            <div x-show="showDropdown" @click.outside="showDropdown = false" x-cloak
                 class="absolute left-0 right-0 mt-2 rounded-2xl glass-card border border-gold-500/30 p-2 shadow-2xl z-50 divide-y divide-white/5 bg-dark-elevated">
                <template x-for="item in suggestions" :key="item.id">
                    <a :href="item.url" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-gold-500/10 transition group">
                        <img :src="item.thumbnail" :alt="item.name" class="w-10 h-10 object-contain rounded-lg bg-black/40 p-1 border border-white/10 shrink-0">
                        <div class="flex-1 min-w-0">
                            <span class="text-xs font-semibold text-[#174D35] group-hover:text-[#9A6B15] truncate block" x-text="item.name"></span>
                            <span class="text-[10px] text-dark-muted" x-text="item.category"></span>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs font-bold text-gold-300" x-text="'₹' + item.price"></span>
                            <span class="block text-[9px] font-semibold" :class="item.in_stock ? 'text-leaf-400' : 'text-red-400'" x-text="item.in_stock ? 'In Stock' : 'Out of Stock'"></span>
                        </div>
                    </a>
                </template>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="space-y-4 pt-4">
        <!-- Mobile Filter Toggle Button -->
        <div class="lg:hidden">
            <button type="button" 
                    @click="showMobileFilters = !showMobileFilters" 
                    class="w-full flex items-center justify-between p-3.5 rounded-xl glass-card border border-gold-500/30 text-xs font-semibold text-gold-300 shadow-md">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>{{ __('Filter Results') }}</span>
                    @if(request()->anyFilled(['category', 'min_price', 'max_price', 'availability']))
                        <span class="px-1.5 py-0.5 rounded-full bg-gold-400 text-black text-[9px] font-bold">{{ __('Active') }}</span>
                    @endif
                </span>
                <span class="text-[11px] text-dark-muted font-normal flex items-center gap-1">
                    <span x-text="showMobileFilters ? '{{ __('Hide') }}' : '{{ __('Show') }}'"></span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': showMobileFilters }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 sm:gap-8">
            
            <!-- Filters Sidebar (Collapsible on mobile) -->
            <aside :class="{ 'hidden': !showMobileFilters, 'block': showMobileFilters }" class="lg:!block space-y-6">
            <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-gold-500/15">
                    <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">{{ __('Filters') }}</h3>
                    @if(request()->anyFilled(['category', 'min_price', 'max_price', 'availability']))
                        <a href="{{ route('site.search', ['q' => $q]) }}" class="text-[11px] text-dark-muted hover:text-gold-300">{{ __('Reset') }}</a>
                    @endif
                </div>

                <form method="GET" action="{{ route('site.search') }}" class="space-y-6">
                    <input type="hidden" name="q" value="{{ $q }}">

                    <!-- Category Filter -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">{{ __('Category') }}</label>
                        <select name="category" onchange="this.form.submit()" class="w-full px-3 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading font-semibold">{{ __('Price Range') }} (&#8377;)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="px-3 py-1.5 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white placeholder-dark-muted">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="px-3 py-1.5 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white placeholder-dark-muted">
                        </div>
                    </div>

                    <!-- In Stock Checkbox -->
                    <div class="pt-2">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-white">
                            <input type="checkbox" name="availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} onchange="this.form.submit()" class="rounded bg-black border-gold-500/40 text-gold-500 focus:ring-0">
                            <span>{{ __('In Stock Only') }}</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                        {{ __('Apply Filters') }}
                    </button>
                </form>
            </div>
        </aside>

        <!-- Results Grid -->
        <main class="lg:col-span-3 space-y-6">
            
            <div class="glass-panel p-3.5 sm:p-4 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div>
                    @if($q)
                        <span class="text-dark-muted">{{ __('Results for') }} "<strong class="text-white">{{ $q }}</strong>":</span>
                    @else
                        <span class="text-dark-muted">{{ __('Catalog Search:') }}</span>
                    @endif
                    <strong class="text-gold-300 ml-1">{{ $products->total() }} {{ __('items') }}</strong>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto min-w-0">
                    <span class="text-dark-muted shrink-0">{{ __('Sort:') }}</span>
                    <form method="GET" action="{{ route('site.search') }}" class="inline-flex flex-1 sm:flex-initial min-w-0">
                        <input type="hidden" name="q" value="{{ $q }}">
                        @foreach(request()->except(['sort', 'q']) as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="w-full sm:w-auto bg-dark-surface px-3 py-1.5 rounded-lg border border-gold-500/20 text-white text-xs min-w-0">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name A-Z') }}</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                @forelse($products as $product)
                    @include('site.products.card', ['product' => $product])
                @empty
                    <div class="col-span-full glass-card p-12 text-center rounded-2xl border border-gold-500/20 space-y-3">
                        <p class="font-heading text-lg text-white">{{ __('No products found') }}</p>
                        <p class="text-xs text-dark-muted">{{ __('Try searching with a broader keyword or exploring all categories.') }}</p>
                        <a href="{{ route('site.products.index') }}" class="inline-block mt-2 btn-gold px-4 py-2 rounded-lg text-xs font-semibold">
                            {{ __('All Products') }}
                        </a>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="pt-6">
                    {{ $products->links('global.components.pagination') }}
                </div>
            @endif

        </main>

        </div>
    </div>

</div>
@endsection
