@extends('site.layouts.app', [
    'title' => ($page->display_meta_title ?? $page->display_title ?? __('Terms & Conditions')) . ' | Golden Green Leaf (GGL™)'
])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 max-w-4xl">
    <div class="glass-card p-8 sm:p-12 rounded-3xl border border-gold-500/25 shadow-gold-sm space-y-6">
        
        <div class="flex items-center gap-2">
            <span class="w-6 h-0.5 bg-gold-400"></span>
            <span class="text-xs uppercase tracking-widest font-mono text-gold-400 font-bold">{{ __('Terms of Sale') }}</span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl font-bold gold-gradient-text">{{ $page->display_title ?? __('Terms & Conditions') }}</h1>

        <div class="prose prose-invert max-w-none text-dark-text text-xs sm:text-sm leading-relaxed space-y-4">
            @if($page && ($page->display_content || $page->content))
                {!! $page->display_content ?: $page->content !!}
            @else
                <h2>Terms and Conditions of Sale</h2>
                <p>All prices displayed in our storefront represent the Maximum Retail Price (MRP) inclusive of applicable goods and services taxes (GST).</p>
                <p>Disputes are subject to the exclusive jurisdiction of the competent courts in Pudukkottai, Tamil Nadu.</p>
            @endif
        </div>

    </div>
</div>
@endsection
