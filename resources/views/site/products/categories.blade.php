@extends('site.layouts.app', ['title' => __('Categories') . ' - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-leaf-400 font-semibold block">{{ __('Artisanal Purity') }}</span>
        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold gold-gradient-text">{{ __('Our Product Ranges') }}</h1>
        <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
            {{ __('From cold-pressed Vaagai oils to estate-grown hill teas, discover the authentic harvest of South India.') }}
        </p>

        <!-- Category Filter Tabs -->
        <div class="flex items-center justify-center flex-wrap gap-2 pt-3">
            <a href="{{ route('site.categories.index', ['type' => 'all']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'all' ? 'bg-gold-500 text-black font-bold shadow-gold' : 'bg-dark-surface text-dark-muted hover:text-white border border-gold-500/20' }}">
                {{ __('All Categories') }} ({{ $totalCount }})
            </a>
            <a href="{{ route('site.categories.index', ['type' => 'main']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'main' ? 'bg-gold-500 text-black font-bold shadow-gold' : 'bg-dark-surface text-dark-muted hover:text-white border border-gold-500/20' }}">
                {{ __('Main Ranges') }} ({{ $mainCount }})
            </a>
            <a href="{{ route('site.categories.index', ['type' => 'sub']) }}" 
               class="px-3.5 py-1.5 rounded-full text-xs transition duration-200 {{ $type === 'sub' ? 'bg-gold-500 text-black font-bold shadow-gold' : 'bg-dark-surface text-dark-muted hover:text-white border border-gold-500/20' }}">
                {{ __('Subcategories') }} ({{ $subCount }})
            </a>
        </div>
    </div>

    <!-- Category Grid (8 items per page: 4 cols x 2 rows) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5 items-stretch">
        @foreach($categories as $cat)
            <div class="glass-card rounded-xl border border-gold-500/20 p-3 flex flex-col justify-between group hover:border-gold-400 transition-all duration-300"
                 style="height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                
                <div class="space-y-2 flex flex-col flex-1">
                    <!-- Uniform Category Image Box (Aspect ratio preserved, crisp & sharp) -->
                    <div class="w-full h-44 sm:h-48 rounded-lg border border-gold-500/20 overflow-hidden relative shrink-0 bg-dark-surface/60">
                        @if($cat->image)
                            <img src="{{ asset($cat->image) }}" 
                                 alt="{{ $cat->display_name }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-black/40">
                                <span class="font-heading text-2xl text-gold-400 font-bold">{{ mb_substr($cat->display_name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Details Area -->
                    <div class="flex-1 flex flex-col justify-between pt-0.5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-heading text-sm sm:text-base font-bold text-white group-hover:text-gold-300 transition truncate" title="{{ $cat->display_name }}">
                                    <a href="{{ route('site.category.show', $cat->slug) }}">
                                        {{ $cat->display_name }}
                                    </a>
                                </h2>
                                <span class="text-[10px] text-gold-400 font-mono font-semibold shrink-0">{{ $cat->total_products_count }} {{ __('items') }}</span>
                            </div>

                            @if($cat->parent)
                                <span class="text-[9px] text-gold-400/80 font-heading uppercase tracking-wider block mt-0.5">
                                    {{ $cat->parent->display_name }}
                                </span>
                            @endif

                            <p class="text-[11px] text-dark-muted mt-1 line-clamp-2 leading-relaxed" style="min-height: 2rem; max-height: 2rem; overflow: hidden;">
                                {{ $cat->display_description ?: ($cat->parent ? __('Authentic harvest from our range.') : __('Pure natural harvest directly sourced.')) }}
                            </p>
                        </div>

                        <!-- Subcategories pills -->
                        @if($cat->children->isNotEmpty())
                            <div class="flex flex-wrap gap-1 pt-1.5 max-h-6 overflow-hidden">
                                @foreach($cat->children->take(2) as $child)
                                    <a href="{{ route('site.category.show', $child->slug) }}" class="text-[9px] px-1.5 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted hover:text-gold-300 hover:border-gold-400 transition truncate max-w-[90px]">
                                        {{ $child->display_name }}
                                    </a>
                                @endforeach
                                @if($cat->children->count() > 2)
                                    <span class="text-[9px] px-1 py-0.5 text-dark-muted font-mono">+{{ $cat->children->count() - 2 }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-2 border-t border-gold-500/15 mt-2 shrink-0">
                    <a href="{{ route('site.category.show', $cat->slug) }}" class="inline-flex items-center gap-1 text-[10px] text-gold-400 font-semibold uppercase tracking-wider group-hover:text-gold-300">
                        <span>{{ __('Browse Range') }}</span>
                        <svg class="w-3 h-3 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="pt-4 border-t border-gold-500/15">
            {{ $categories->links('global.components.pagination') }}
        </div>
    @endif

</div>

</div>
@endsection
