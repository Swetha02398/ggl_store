@extends('site.layouts.app', ['title' => 'Product Categories - Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">

    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-heading tracking-widest uppercase text-leaf-400 font-semibold block">Artisanal Purity</span>
        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold gold-gradient-text">Our Product Ranges</h1>
        <p class="text-xs sm:text-sm text-dark-muted leading-relaxed">
            From cold-pressed Vaagai oils to estate-grown hill teas, discover the authentic harvest of South India.
        </p>
    </div>

    <!-- Category Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $cat)
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 flex flex-col justify-between group hover:border-gold-400 transition-all duration-300">
                <div class="space-y-4">
                    <div class="w-full h-44 rounded-xl bg-dark-surface/80 border border-gold-500/20 overflow-hidden flex items-center justify-center p-4">
                        @if($cat->image)
                            <img src="{{ asset($cat->image) }}" alt="{{ $cat->name }}" class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105">
                        @else
                            <span class="font-heading text-3xl text-gold-400 font-bold">{{ substr($cat->name, 0, 1) }}</span>
                        @endif
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-lg font-bold text-white group-hover:text-gold-300 transition">
                                <a href="{{ route('site.category.show', $cat->slug) }}">
                                    {{ $cat->name }}
                                </a>
                            </h2>
                            <span class="text-xs text-gold-400 font-mono font-semibold">{{ $cat->products_count }} items</span>
                        </div>

                        <p class="text-xs text-dark-muted mt-2 line-clamp-2 leading-relaxed">
                            {{ $cat->description }}
                        </p>
                    </div>

                    <!-- Subcategories pills -->
                    @if($cat->children->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5 pt-2">
                            @foreach($cat->children as $child)
                                <a href="{{ route('site.category.show', $child->slug) }}" class="text-[10px] px-2 py-0.5 rounded bg-dark-surface border border-gold-500/20 text-dark-muted hover:text-gold-300 hover:border-gold-400 transition">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-5 border-t border-gold-500/15 mt-4">
                    <a href="{{ route('site.category.show', $cat->slug) }}" class="inline-flex items-center gap-1.5 text-xs text-gold-400 font-semibold uppercase tracking-wider group-hover:text-gold-300">
                        <span>Browse Range</span>
                        <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
