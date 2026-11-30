@extends('site.layouts.app', ['title' => __('All Products') . ' - Golden Green Leaf'])

@section('content')
<div x-data="{ showMobileFilters: false }" class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-6 sm:space-y-8">

    <!-- Header Banner -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-[#174D35] font-semibold block">{{ __('Complete Catalog') }}</span>
        <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-[#174D35] uppercase">{{ __('Explore Natural Products') }}</h1>
        <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">
            {{ __('All items are 100% natural, direct farm-harvested, and priced purely under transparent fair pricing.') }}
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
                <span id="mobile-active-filter-badge" class="{{ !request()->anyFilled(['category', 'min_price', 'max_price', 'availability', 'filter']) ? 'hidden' : '' }} px-1.5 py-0.5 rounded-full bg-[#174D35] text-white text-[9px] font-bold">{{ __('Active') }}</span>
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
                    <button type="button" id="reset-filters-btn" class="text-[11px] text-[#5C6658] hover:text-[#174D35] cursor-pointer {{ !request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'availability', 'filter']) ? 'hidden' : '' }}">{{ __('Reset All') }}</button>
                </div>

                <form id="products-filter-form" method="GET" action="{{ route('site.products.index') }}" class="space-y-6">
                    @if(request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif

                    <!-- Category Selection List -->
                    <div class="space-y-2">
                        <span class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-bold">{{ __('Category') }}</span>
                        <div class="space-y-1 max-h-72 overflow-y-auto pr-1 text-xs">
                            <label class="category-radio-label flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg cursor-pointer transition select-none {{ !request('category') ? 'bg-[#EEF3ED] text-[#174D35] font-bold border border-[#A4D678]' : 'text-[#292D27] hover:bg-[#F8F7F1]' }}">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="category-radio-input text-[#174D35] focus:ring-[#174D35] cursor-pointer">
                                <span>{{ __('All Categories') }}</span>
                            </label>
                            @foreach($categories as $cat)
                                <label class="category-radio-label flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg cursor-pointer transition select-none {{ request('category') == $cat->id ? 'bg-[#EEF3ED] text-[#174D35] font-bold border border-[#A4D678]' : 'text-[#292D27] hover:bg-[#F8F7F1]' }}">
                                    <input type="radio" name="category" value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'checked' : '' }} class="category-radio-input text-[#174D35] focus:ring-[#174D35] cursor-pointer">
                                    <span class="truncate">{{ $cat->display_name }}</span>
                                </label>
                                @if($cat->children && $cat->children->isNotEmpty())
                                    @foreach($cat->children as $child)
                                        <label class="category-radio-label flex items-center gap-2.5 pl-6 pr-2.5 py-1 rounded-lg cursor-pointer transition select-none text-[11px] {{ request('category') == $child->id ? 'bg-[#EEF3ED] text-[#174D35] font-bold border border-[#A4D678]' : 'text-[#5C6658] hover:bg-[#F8F7F1] hover:text-[#174D35]' }}">
                                            <input type="radio" name="category" value="{{ $child->id }}" {{ request('category') == $child->id ? 'checked' : '' }} class="category-radio-input text-[#174D35] focus:ring-[#174D35] cursor-pointer w-3 h-3">
                                            <span class="truncate">{{ $child->display_name }}</span>
                                        </label>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="space-y-2">
                        <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-semibold">{{ __('Price Range') }} (&#8377;)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" id="filter-min-price" value="{{ request('min_price') }}" placeholder="{{ __('Min') }}" class="px-3 py-1.5 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                            <input type="number" name="max_price" id="filter-max-price" value="{{ request('max_price') }}" placeholder="{{ __('Max') }}" class="px-3 py-1.5 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="pt-2">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-[#292D27] font-medium">
                            <input type="checkbox" name="availability" id="filter-availability" value="in_stock" {{ request('availability') === 'in_stock' ? 'checked' : '' }} class="rounded bg-white border-[#E5D5A5] text-[#174D35] focus:ring-0">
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
                    {{ __('Showing') }} <strong id="products-count-number" class="text-[#174D35] font-bold">{{ $products->total() }}</strong> {{ __('natural products') }}
                </span>

                <div class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto min-w-0">
                    <span class="text-[#5C6658] shrink-0 font-medium">{{ __('Sort:') }}</span>
                    <div class="inline-flex flex-1 sm:flex-initial min-w-0">
                        <select id="products-sort-select" name="sort" class="w-full sm:w-auto bg-white px-3 py-1.5 rounded-lg border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35] text-xs min-w-0">
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>{{ __('Price: Low to High') }}</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>{{ __('Price: High to Low') }}</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>{{ __('Name A-Z') }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Product Grid Container (AJAX Target) -->
            <div id="products-grid-container" class="transition-opacity duration-200">
                @include('site.products.grid', ['products' => $products, 'gridClass' => 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5'])
            </div>

        </main>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('products-filter-form');
    const sortSelect = document.getElementById('products-sort-select');
    const productsContainer = document.getElementById('products-grid-container');
    const productCountEl = document.getElementById('products-count-number');
    const resetFiltersBtn = document.getElementById('reset-filters-btn');
    const activeFilterBadge = document.getElementById('mobile-active-filter-badge');

    if (!filterForm || !productsContainer) return;

    let abortController = null;

    // Helper: update active category radio label styling instantly
    function updateCategoryStyles(selectedVal) {
        document.querySelectorAll('.category-radio-label').forEach(label => {
            const radio = label.querySelector('input[type="radio"]');
            if (radio) {
                const isSelected = (radio.value === selectedVal) || (!radio.value && !selectedVal);
                if (isSelected) {
                    label.classList.add('bg-[#EEF3ED]', 'text-[#174D35]', 'font-bold', 'border', 'border-[#A4D678]');
                    label.classList.remove('text-[#292D27]', 'text-[#5C6658]', 'hover:bg-[#F8F7F1]');
                } else {
                    label.classList.remove('bg-[#EEF3ED]', 'text-[#174D35]', 'font-bold', 'border', 'border-[#A4D678]');
                    label.classList.add('text-[#292D27]', 'hover:bg-[#F8F7F1]');
                }
            }
        });
    }

    // Check if any filter is active
    function checkActiveFilters(formData) {
        let hasActive = false;
        for (const [key, val] of formData.entries()) {
            if (['category', 'min_price', 'max_price', 'availability', 'filter'].includes(key) && val.trim() !== '') {
                hasActive = true;
                break;
            }
        }
        if (resetFiltersBtn) {
            resetFiltersBtn.classList.toggle('hidden', !hasActive);
        }
        if (activeFilterBadge) {
            activeFilterBadge.classList.toggle('hidden', !hasActive);
        }
    }

    // Main Fetch Function
    async function fetchFilteredProducts(customUrl = null) {
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        const formData = new FormData(filterForm);
        if (sortSelect) {
            formData.set('sort', sortSelect.value);
        }

        const params = new URLSearchParams();
        for (const [key, val] of formData.entries()) {
            if (val !== null && val !== '') {
                params.append(key, val);
            }
        }

        checkActiveFilters(formData);

        let requestUrl = customUrl;
        if (!requestUrl) {
            const baseUrl = filterForm.getAttribute('action');
            requestUrl = `${baseUrl}?${params.toString()}`;
        } else {
            const tempUrl = new URL(requestUrl, window.location.origin);
            if (sortSelect && sortSelect.value && !tempUrl.searchParams.has('sort')) {
                tempUrl.searchParams.set('sort', sortSelect.value);
            }
            requestUrl = tempUrl.toString();
        }

        // Visual loading state
        productsContainer.classList.add('opacity-40', 'pointer-events-none');

        try {
            const fetchUrl = new URL(requestUrl, window.location.origin);
            fetchUrl.searchParams.set('ajax', '1');

            const response = await fetch(fetchUrl.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: abortController.signal
            });

            if (!response.ok) throw new Error('Network error');

            const data = await response.json();

            // Update HTML
            productsContainer.innerHTML = data.html;

            // Reinitialize Alpine.js on the new DOM nodes
            if (window.Alpine) {
                window.Alpine.initTree(productsContainer);
            }

            // Immediately reveal dynamic product cards and bind interactions
            requestAnimationFrame(() => {
                productsContainer.querySelectorAll('.scroll-3d, .scroll-3d-left, .scroll-3d-right, .scroll-reveal, [data-reveal="fade-up"], [data-stagger]').forEach(el => {
                    el.classList.add('in-view', 'opacity-100', 'translate-y-0');
                });
                if (typeof window.init3DCardTilt === 'function') {
                    window.init3DCardTilt(productsContainer);
                }
            });

            // Update count
            if (productCountEl && data.total !== undefined) {
                productCountEl.textContent = data.total;
            }

            // Update browser URL bar without page reload
            const cleanUrl = new URL(fetchUrl.toString());
            cleanUrl.searchParams.delete('ajax');
            window.history.pushState({ path: cleanUrl.toString() }, '', cleanUrl.toString());

        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Filter fetch error:', err);
                filterForm.submit();
            }
        } finally {
            productsContainer.classList.remove('opacity-40', 'pointer-events-none');
        }
    }

    // Event listener: Category Radios
    filterForm.querySelectorAll('.category-radio-input').forEach(radio => {
        radio.addEventListener('change', function () {
            updateCategoryStyles(this.value);
            fetchFilteredProducts();
        });
    });

    // Event listener: Availability Checkbox
    const availCheckbox = document.getElementById('filter-availability');
    if (availCheckbox) {
        availCheckbox.addEventListener('change', function () {
            fetchFilteredProducts();
        });
    }

    // Event listener: Price inputs (debounced)
    let debounceTimer;
    const minPriceInput = document.getElementById('filter-min-price');
    const maxPriceInput = document.getElementById('filter-max-price');
    [minPriceInput, maxPriceInput].forEach(input => {
        if (input) {
            input.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchFilteredProducts();
                }, 500);
            });
        }
    });

    // Prevent default form submit & run AJAX
    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        fetchFilteredProducts();
    });

    // Sort select change
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            fetchFilteredProducts();
        });
    }

    // Global reset function
    window.resetProductFilters = function () {
        filterForm.reset();
        if (minPriceInput) minPriceInput.value = '';
        if (maxPriceInput) maxPriceInput.value = '';
        if (availCheckbox) availCheckbox.checked = false;
        filterForm.querySelectorAll('.category-radio-input').forEach(r => r.checked = (r.value === ''));
        if (sortSelect) sortSelect.value = 'newest';
        updateCategoryStyles('');
        fetchFilteredProducts();
    };

    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', function (e) {
            e.preventDefault();
            window.resetProductFilters();
        });
    }

    // Intercept pagination clicks for seamless pagination
    productsContainer.addEventListener('click', function (e) {
        const link = e.target.closest('.pagination-links-wrapper a, .pagination a');
        if (link && link.href) {
            e.preventDefault();
            fetchFilteredProducts(link.href);
            productsContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
