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

/* 1. Category Header Banner */
.cat-header-themed {
    background: var(--cat-gradient) !important;
    border: 1px solid var(--cat-card-border) !important;
    box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05), 0 0 20px -5px var(--cat-tint);
}

/* 2. Subcategory Pill Buttons */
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
    box-shadow: 0 2px 8px -1px var(--cat-card-border);
    transform: translateY(-1px);
}
.cat-sub-pill.cat-sub-pill-active {
    background-color: var(--cat-primary) !important;
    color: #ffffff !important;
    border-color: var(--cat-primary) !important;
    box-shadow: 0 2px 8px -1px var(--cat-card-border);
}

/* 3. Filter and Sort Bar */
.cat-theme-container .glass-panel {
    border-color: var(--cat-card-border) !important;
    background: #ffffff !important;
    box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.03);
}
.cat-theme-container #category-filter-form input[type="checkbox"] {
    accent-color: var(--cat-primary) !important;
}
.cat-theme-container #category-filter-form label,
.cat-theme-container #category-filter-form > div,
.cat-theme-container #category-filter-form select {
    border-color: var(--cat-border) !important;
}
.cat-theme-container #category-filter-form select:focus,
.cat-theme-container #category-filter-form input:focus {
    border-color: var(--cat-primary) !important;
}

/* 4. Product Card Div Box & Container */
.cat-theme-container .product-card {
    border-color: var(--cat-border) !important;
    background-color: #ffffff !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.cat-theme-container .product-card:hover {
    border-color: var(--cat-primary) !important;
    box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.08), 0 0 16px -2px var(--cat-card-border) !important;
    transform: translateY(-3px);
}
.cat-theme-container .product-card-image-wrap {
    background: var(--cat-tint) !important;
    border-bottom: 1px solid var(--cat-border) !important;
}
.cat-theme-container .product-cat-tag {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-title a:hover,
.cat-theme-container .product-card:hover .product-title a {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-details-link {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-details-link:hover {
    color: var(--cat-primary-hover) !important;
}

/* 5. Variant Chips */
.cat-theme-container .product-variant-btn.product-variant-active,
.cat-theme-container .product-variant-active {
    background-color: var(--cat-primary) !important;
    border-color: var(--cat-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px -1px var(--cat-card-border) !important;
}
.cat-theme-container .product-variant-btn.product-variant-inactive,
.cat-theme-container .product-variant-inactive,
.cat-theme-container .product-variant-empty {
    background-color: var(--cat-tint) !important;
    border-color: var(--cat-border) !important;
    color: #292D27 !important;
}
.cat-theme-container .product-variant-btn.product-variant-inactive:hover {
    border-color: var(--cat-primary) !important;
    color: var(--cat-primary) !important;
}

/* 6. Price & Footer */
.cat-theme-container .product-card-footer {
    border-top-color: var(--cat-border) !important;
}
.cat-theme-container .product-card-price {
    color: var(--cat-primary) !important;
}

/* 7. Quantity Stepper */
.cat-theme-container .product-qty-stepper {
    background-color: var(--cat-tint) !important;
    border-color: var(--cat-border) !important;
}
.cat-theme-container .product-qty-stepper .product-qty-btn,
.cat-theme-container .product-qty-stepper button {
    color: var(--cat-primary) !important;
}
.cat-theme-container .product-qty-stepper .product-qty-btn:hover:not(:disabled),
.cat-theme-container .product-qty-stepper button:hover:not(:disabled) {
    background-color: rgba(0, 0, 0, 0.05) !important;
    color: var(--cat-primary-hover) !important;
}

/* 8. Add to Cart Button */
.cat-theme-container .product-btn-cart {
    border: 1px solid var(--cat-primary) !important;
    color: var(--cat-primary) !important;
    background-color: #ffffff !important;
    transition: all 0.2s ease-in-out;
}
.cat-theme-container .product-btn-cart:hover:not(:disabled) {
    background-color: var(--cat-primary) !important;
    color: #ffffff !important;
    border-color: var(--cat-primary) !important;
    box-shadow: 0 4px 12px -2px var(--cat-card-border) !important;
}
.cat-theme-container .product-btn-cart:hover:not(:disabled) svg {
    stroke: #ffffff !important;
    color: #ffffff !important;
}

/* 9. Buy Now Button */
.cat-theme-container .product-btn-buy,
.cat-theme-container .product-card button.btn-gold {
    background: var(--cat-primary) !important;
    background-image: linear-gradient(135deg, var(--cat-primary) 0%, var(--cat-accent, var(--cat-primary)) 100%) !important;
    border: 1px solid var(--cat-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 8px -1px var(--cat-card-border) !important;
    transition: all 0.2s ease-in-out;
}
.cat-theme-container .product-btn-buy:hover:not(:disabled),
.cat-theme-container .product-card button.btn-gold:hover:not(:disabled) {
    background: var(--cat-primary-hover) !important;
    border-color: var(--cat-primary-hover) !important;
    box-shadow: 0 6px 16px -2px var(--cat-card-border) !important;
    transform: translateY(-1px);
}

/* 10. Pagination Styling */
.cat-theme-container nav[aria-label="Pagination Navigation"] a {
    color: #292D27 !important;
    border-color: var(--cat-border) !important;
    background-color: #ffffff !important;
    transition: all 0.2s ease-in-out;
}
.cat-theme-container nav[aria-label="Pagination Navigation"] a:hover {
    color: var(--cat-primary) !important;
    border-color: var(--cat-primary) !important;
    background-color: var(--cat-tint) !important;
}
.cat-theme-container nav[aria-label="Pagination Navigation"] a:hover svg {
    stroke: var(--cat-primary) !important;
}
.cat-theme-container nav[aria-label="Pagination Navigation"] .font-mono {
    background-color: var(--cat-tint) !important;
    border-color: var(--cat-border) !important;
    color: var(--cat-primary) !important;
}
/* Three dots separator */
.cat-theme-container nav[aria-label="Pagination Navigation"] span:not([aria-current="page"]):not([aria-disabled="true"]).font-bold {
    color: var(--cat-primary) !important;
}
/* Active page number button (high specificity to keep white number crisp and clearly visible) */
.cat-theme-container nav[aria-label="Pagination Navigation"] span[aria-current="page"],
.cat-theme-container nav[aria-label="Pagination Navigation"] .pagination-current-page,
.cat-theme-container nav[aria-label="Pagination Navigation"] span.pagination-current-page {
    background-color: var(--cat-primary) !important;
    border-color: var(--cat-primary) !important;
    color: #ffffff !important;
    box-shadow: 0 3px 8px -1px var(--cat-card-border) !important;
}

/* Empty State Button */
.cat-theme-container .btn-gold:not(.product-btn-buy) {
    background: var(--cat-primary) !important;
    border-color: var(--cat-primary) !important;
    color: #ffffff !important;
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
            @php
                $subcategories = $category->children->isNotEmpty() 
                    ? $category->children 
                    : ($category->parent ? $category->parent->children : collect());
                $parentCat = $category->parent ?: $category;
            @endphp
            @if($subcategories->isNotEmpty())
                <div class="pt-2 flex flex-wrap items-center gap-1.5">
                    <span class="text-xs text-[#5C6658] self-center mr-1 font-medium">{{ __('Subcategories:') }}</span>
                    @if($category->parent)
                        <a href="{{ route('site.category.show', $parentCat->slug) }}" class="cat-sub-pill px-2.5 py-0.5 rounded-full text-xs font-semibold">
                            {{ __('All') }} {{ $parentCat->display_name }}
                        </a>
                    @endif
                    @foreach($subcategories as $sub)
                        <a href="{{ route('site.category.show', $sub->slug) }}" class="cat-sub-pill px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $category->id === $sub->id ? 'cat-sub-pill-active' : '' }}">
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
        if (url && sortInput && sortInput.value) {
            const tempUrl = new URL(reqUrl, window.location.origin);
            if (!tempUrl.searchParams.has('sort')) {
                tempUrl.searchParams.set('sort', sortInput.value);
            }
            reqUrl = tempUrl.toString();
        }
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

            // Immediately reveal dynamic product cards and bind interactions
            requestAnimationFrame(() => {
                container.querySelectorAll('.scroll-3d, .scroll-3d-left, .scroll-3d-right, .scroll-reveal, [data-reveal="fade-up"], [data-stagger]').forEach(el => {
                    el.classList.add('in-view', 'opacity-100', 'translate-y-0');
                });
                if (typeof window.init3DCardTilt === 'function') {
                    window.init3DCardTilt(container);
                }
            });

            if (countEl && data.total !== undefined) countEl.textContent = data.total;

            const cleanUrl = new URL(fetchUrl.toString());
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

    window.resetProductFilters = function () {
        filterForm.reset();
        fetchProducts(filterForm.action);
    };

    container.addEventListener('click', (e) => {
        const link = e.target.closest('.pagination-links-wrapper a, .pagination a');
        if (link && link.href) {
            e.preventDefault();
            fetchProducts(link.href);
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });

    // Handle Browser Back / Forward buttons
    window.addEventListener('popstate', function () {
        window.location.reload();
    });
});
</script>
@endpush
@endsection
