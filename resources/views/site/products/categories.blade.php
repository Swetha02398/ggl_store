@extends('site.layouts.app', ['title' => __('Categories') . ' - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-[#174D35] font-semibold block">{{ __('Artisanal Purity') }}</span>
        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-[#174D35]">{{ __('Our Product Ranges') }}</h1>
        <p class="text-xs sm:text-sm text-[#5C6658] leading-relaxed">
            {{ __('From cold-pressed Vaagai oils to estate-grown hill teas, discover the authentic harvest of South India.') }}
        </p>

        <!-- Category Filter Tabs -->
        <div class="flex items-center justify-center flex-wrap gap-2 pt-3">
            <a href="{{ route('site.categories.index', ['type' => 'all']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'all' ? 'bg-[#174D35] text-white font-bold border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                {{ __('All Categories') }} ({{ $totalCount }})
            </a>
            <a href="{{ route('site.categories.index', ['type' => 'main']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'main' ? 'bg-[#174D35] text-white font-bold border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                {{ __('Main Ranges') }} ({{ $mainCount }})
            </a>
            <a href="{{ route('site.categories.index', ['type' => 'sub']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'sub' ? 'bg-[#174D35] text-white font-bold border border-[#174D35] shadow-sm' : 'bg-white text-[#292D27] hover:bg-[#EEF3ED] hover:text-[#174D35] border border-[#E5D5A5]' }}">
                {{ __('Subcategories') }} ({{ $subCount }})
            </a>
        </div>
    </div>

    <!-- Category Grid (8 items per page: 4 cols x 2 rows) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5 items-stretch">
        @foreach($categories as $cat)
            <div class="glass-card rounded-xl border border-[#E5D5A5] hover:border-[#C5A04A] hover:shadow-[0_8px_25px_rgba(197,160,74,0.32)] p-3 flex flex-col justify-between group transition-all duration-300 bg-white"
                 style="height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                
                <div class="space-y-2 flex flex-col flex-1">
                    <!-- Uniform Category Image Box (Aspect ratio preserved, crisp & sharp) -->
                    <div class="w-full h-44 sm:h-48 rounded-lg border border-[#E5D5A5] group-hover:border-[#C5A04A] overflow-hidden relative shrink-0 bg-[#F8F7F1] transition-colors">
                        @if($cat->image)
                            <img src="{{ asset($cat->image) }}" 
                                 alt="{{ $cat->display_name }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-[#EEF3ED]">
                                <span class="font-heading text-2xl text-[#9A6B15] font-bold">{{ mb_substr($cat->display_name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Details Area -->
                    <div class="flex-1 flex flex-col justify-between pt-0.5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-heading text-sm sm:text-base font-bold text-[#174D35] group-hover:text-[#9A6B15] transition truncate" title="{{ $cat->display_name }}">
                                    <a href="{{ route('site.category.show', $cat->slug) }}">
                                        {{ $cat->display_name }}
                                    </a>
                                </h2>
                                <span class="text-[11px] text-[#9A6B15] font-mono font-bold shrink-0">{{ $cat->total_products_count }} {{ __('items') }}</span>
                            </div>

                            @if($cat->parent)
                                <span class="text-[10px] text-[#9A6B15] font-heading font-semibold uppercase tracking-wider block mt-0.5">
                                    {{ $cat->parent->display_name }}
                                </span>
                            @endif

                            <p class="text-[11px] text-[#5C6658] mt-1 line-clamp-2 leading-relaxed" style="min-height: 2rem; max-height: 2rem; overflow: hidden;">
                                {{ $cat->display_description ?: ($cat->parent ? __('Authentic harvest from our range.') : __('Pure natural harvest directly sourced.')) }}
                            </p>
                        </div>

                        <!-- Subcategories pills -->
                        @if($cat->children->isNotEmpty())
                            <div class="flex flex-wrap gap-1 pt-1.5 max-h-6 overflow-hidden">
                                @foreach($cat->children->take(2) as $child)
                                    <a href="{{ route('site.category.show', $child->slug) }}" class="text-[9px] px-1.5 py-0.5 rounded bg-[#EEF3ED] border border-[#E5D5A5] text-[#174D35] hover:bg-[#174D35] hover:text-white transition truncate max-w-[90px]">
                                        {{ $child->display_name }}
                                    </a>
                                @endforeach
                                @if($cat->children->count() > 2)
                                    <span class="text-[9px] px-1 py-0.5 text-[#5C6658] font-mono">+{{ $cat->children->count() - 2 }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-2 border-t border-[#E5D5A5] mt-2 shrink-0">
                    <a href="{{ route('site.category.show', $cat->slug) }}" class="inline-flex items-center gap-1.5 text-[11px] text-[#9A6B15] font-bold uppercase tracking-wider group-hover:text-[#174D35] transition-colors">
                        <span>{{ __('Browse Range') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="pt-4 border-t border-[#E5D5A5]">
            {{ $categories->links('global.components.pagination') }}
        </div>
    @endif

</div>
@endsection
