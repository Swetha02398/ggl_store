<!-- Product Grid -->
<div class="{{ $gridClass ?? 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-4 sm:gap-5' }}">
    @forelse($products as $product)
        @include('site.products.card', ['product' => $product])
    @empty
        <div class="col-span-full glass-card p-12 text-center rounded-2xl border border-gold-500/20 space-y-3" style="border-color: var(--cat-card-border, rgba(229, 213, 165, 0.4));">
            <p class="font-heading text-lg font-bold" style="color: var(--cat-primary, #174D35);">{{ __('No products found') }}</p>
            <p class="text-xs text-[#5C6658]">{{ __('Try clearing your filters to view more items.') }}</p>
            <button type="button" onclick="window.resetProductFilters && window.resetProductFilters()" class="inline-block mt-2 btn-gold px-4 py-2 rounded-lg text-xs font-semibold cursor-pointer">
                {{ __('Reset Filters') }}
            </button>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($products->hasPages())
    <div class="pt-6 pagination-links-wrapper">
        {{ $products->links('global.components.pagination') }}
    </div>
@endif
