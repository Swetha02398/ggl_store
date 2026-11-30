@extends('site.layouts.app', ['title' => $category->display_name . ' - Golden Green Leaf'])

@php
    $theme = $category->theme;
@endphp

@push('styles')
<style>
.cat-theme-container {
    --cat-primary: {{ $theme['primary'] }};
    --cat-primary-hover: {{ $theme['primary_hover'] }};
    --cat-accent: {{ $theme['accent'] }};
    --cat-tint: {{ $theme['tint'] }};
    --cat-border: {{ $theme['border'] }};
    --cat-gradient: {{ $theme['gradient'] }};
    --cat-card-border: {{ $theme['card_border'] }};
}

/* Category header dynamic styling */
.cat-header-themed {
    background: var(--cat-gradient) !important;
    border-color: var(--cat-card-border) !important;
    box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04);
}

/* Subcategory pill buttons */
.cat-sub-pill {
    background-color: var(--cat-tint) !important;
    color: var(--cat-primary) !important;
    border: 1px solid var(--cat-border) !important;
    transition: all 0.2s ease-in-out;
}
.cat-sub-pill:hover {
    background-color: var(--cat-primary) !important;
    color: #ffffff !important;
    border-color: var(--cat-primary) !important;
    box-shadow: 0 2px 8px -1px rgba(0,0,0,0.15);
}

/* Product cards within this category view */
.cat-theme-container .product-card:hover {
    border-color: var(--cat-border) !important;
    box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.06), 0 0 12px -2px var(--cat-card-border);
}
.cat-theme-container .product-cat-tag {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-title a:hover {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-details-link {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-details-link:hover {
    color: var(--cat-primary-hover) !important;
}
.cat-theme-container .product-qty-stepper button {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-qty-stepper button:hover {
    background-color: var(--cat-tint) !important;
}
.cat-theme-container .product-btn-cart {
    border-color: var(--cat-primary) !important;
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-btn-cart:hover {
    background-color: var(--cat-tint) !important;
}
.cat-theme-container .pagination-links-wrapper .active span,
.cat-theme-container .pagination .active span {
    background-color: var(--cat-primary) !important;
    border-color: var(--cat-primary) !important;
}
</style>
@endpush

@section('content')
<div class="cat-theme-container container mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-5 sm:space-y-6">

    <!-- Category Header -->
    <div class="glass-card cat-header-themed p-5 sm:p-6 rounded-xl border flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all duration-300">
        <div class="space-y-1.5 max-w-2xl">
            <div class="flex items-center gap-2 text-xs text-[#5C6658]">
                <a href="{{ route('site.categories.index') }}" class="hover:text-[var(--cat-primary)] transition-colors">{{ __('Categories') }}</a>
                <span>/</span>
                @if($category->parent)
                    <a href="{{ route('site.category.show', $category->parent->slug) }}" class="hover:text-[var(--cat-primary)] transition-colors">{{ $category->parent->display_name }}</a>
                    <span>/</span>
                @endif
                <span class="font-semibold" style="color: var(--cat-primary);">{{ $category->display_name }}</span>
            </div>

            <h1 class="font-heading text-xl sm:text-2xl font-extrabold uppercase transition-colors" style="color: var(--cat-primary);">{{ $category->display_name }}</h1>
            @if($category->display_description)
                <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">{{ $category->display_description }}</p>
            @endif

            <!-- Subcategory filter pills -->
            @if($category->children->isNotEmpty())
                <div class="pt-2 flex flex-wrap gap-1.5">
                    <span class="text-xs text-[#5C6658] self-center mr-1 font-medium">{{ __('Subcategories:') }}</span>
                    @foreach($category->children as $sub)
                        <a href="{{ route('site.category.show', $sub->slug) }}" class="cat-sub-pill px-2.5 py-0.5 rounded-full text-xs font-semibold">
                            {{ $sub->display_name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="shrink-0 text-right">
            <span class="font-mono text-xs text-[#5C6658] block">{{ __('Showing Available Items') }}</span>
            <span class="font-heading text-xl sm:text-2xl font-bold" style="color: var(--cat-primary);"><span id="category-products-count">{{ $products->total() }}</span> {{ __('Products') }}</span>
        </div>
    </div>

    <!-- Filters & Sort Bar -->
    <div class="glass-panel p-3 sm:p-3.5 rounded-xl flex flex-col md:flex-row items-center justify-between gap-3 text-xs" style="border-color: var(--cat-card-border);">
        <form id="category-filter-form" method="GET" action="{{ route('site.category.show', $category->slug) }}" class="w-full flex flex-wrap items-center gap-3 text-xs">
            
            <!-- Availability filter -->
            <label class="flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-lg border text-[#292D27] hover:border-[var(--cat-primary)] transition-colors" style="border-color: var(--cat-border);">
                <input type="checkbox" name="availability" id="cat-filter-avail" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} class="rounded bg-white border-[#E5D5A5] focus:ring-0" style="accent-color: var(--cat-primary); color: var(--cat-primary);">
                <span class="text-[#292D27]">{{ __('In Stock Only') }}</span>
            </label>

            <!-- Price filter -->
            <div class="flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-lg border" style="border-color: var(--cat-border);">
                <span class="text-[#5C6658]">&#8377;</span>
                <input type="number" name="min_price" id="cat-filter-min" value="{{ request('min_price') }}" placeholder="Min" class="w-16 bg-transparent text-[#292D27] placeholder-[#8F998A] focus:outline-none text-xs">
                <span class="text-[#5C6658]">-</span>
                <input type="number" name="max_price" id="cat-filter-max" value="{{ request('max_price') }}" placeholder="Max" class="w-16 bg-transparent text-[#292D27] placeholder-[#8F998A] focus:outline-none text-xs">
                <button type="submit" class="font-bold ml-1 cursor-pointer transition-colors" style="color: var(--cat-primary);">{{ __('Go') }}</button>
            </div>

            <!-- Sorting -->
            <div class="w-full sm:w-auto sm:ml-auto flex items-center justify-between sm:justify-end gap-2 min-w-0">
                <span class="text-[#5C6658] shrink-0 font-medium">{{ __('Sort:') }}</span>
                <select name="sort" id="cat-filter-sort" class="w-full sm:w-auto bg-white px-3 py-1.5 rounded-lg border text-[#292D27] focus:outline-none text-xs min-w-0 transition-colors" style="border-color: var(--cat-border);">
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name A-Z') }}</option>
                </select>
            </div>

            <a href="{{ route('site.category.show', $category->slug) }}" id="cat-filter-clear" class="text-[#5C6658] underline hover:text-[var(--cat-primary)] {{ !request()->anyFilled(['availability', 'min_price', 'max_price', 'sort']) ? 'hidden' : '' }}">{{ __('Clear') }}</a>
        </form>
    </div>

    <!-- Product Grid (AJAX Target) -->
    <div id="category-products-container" class="transition-opacity duration-200">
        @include('site.products.grid', ['products' => $products, 'gridClass' => 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-4 sm:gap-5'])
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('category-filter-form');
    const container = document.getElementById('category-products-container');
    const countEl = document.getElementById('category-products-count');
    const clearBtn = document.getElementById('cat-filter-clear');
    if (!filterForm || !container) return;

    let abortController = null;

    async function fetchProducts(url = null) {
        if (abortController) abortController.abort();
        abortController = new AbortController();

        const formData = new FormData(filterForm);
        const params = new URLSearchParams();
        let hasActive = false;
        for (const [k, v] of formData.entries()) {
            if (v !== '') {
                params.append(k, v);
                if (['availability', 'min_price', 'max_price'].includes(k)) hasActive = true;
            }
        }
        if (clearBtn) clearBtn.classList.toggle('hidden', !hasActive);

        let reqUrl = url || `${filterForm.action}?${params.toString()}`;
        container.classList.add('opacity-40', 'pointer-events-none');

        try {
            const fetchUrl = new URL(reqUrl, window.location.origin);
            fetchUrl.searchParams.set('ajax', '1');
            const res = await fetch(fetchUrl.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                signal: abortController.signal
            });
            if (!res.ok) throw new Error('Network error');
            const data = await res.json();
            container.innerHTML = data.html;
            if (window.Alpine) window.Alpine.initTree(container);
            if (countEl && data.total !== undefined) countEl.textContent = data.total;

            const cleanUrl = new URL(reqUrl, window.location.origin);
            cleanUrl.searchParams.delete('ajax');
            window.history.pushState({}, '', cleanUrl.toString());
        } catch (err) {
            if (err.name !== 'AbortError') filterForm.submit();
        } finally {
            container.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    const availInput = document.getElementById('cat-filter-avail');
    if (availInput) availInput.addEventListener('change', () => fetchProducts());

    const sortInput = document.getElementById('cat-filter-sort');
    if (sortInput) sortInput.addEventListener('change', () => fetchProducts());

    let debTimer;
    [document.getElementById('cat-filter-min'), document.getElementById('cat-filter-max')].forEach(inp => {
        if (inp) {
            inp.addEventListener('input', () => {
                clearTimeout(debTimer);
                debTimer = setTimeout(() => fetchProducts(), 500);
            });
        }
    });

    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchProducts();
    });

    container.addEventListener('click', (e) => {
        const link = e.target.closest('.pagination-links-wrapper a, .pagination a');
        if (link && link.href) {
            e.preventDefault();
            fetchProducts(link.href);
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>
@endpush
@endsection
