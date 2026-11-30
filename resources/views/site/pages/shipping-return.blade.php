@extends('site.layouts.app', [
    'title' => ($page->display_meta_title ?? $page->display_title ?? __('Shipping & Return Policy')) . ' | Golden Green Leaf (GGL™)'
])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 max-w-4xl">
    <div class="glass-card p-8 sm:p-12 rounded-3xl border border-gold-500/25 shadow-gold-sm space-y-6">
        
        <div class="flex items-center gap-2">
            <span class="w-6 h-0.5 bg-[#174D35]"></span>
            <span class="text-xs uppercase tracking-widest font-mono text-[#174D35] font-bold">{{ __('Logistics & Care') }}</span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl font-bold text-[#174D35]">{{ $page->display_title ?? __('Shipping & Return Policy') }}</h1>

        <div class="prose max-w-none text-[#292D27] prose-headings:text-[#174D35] prose-headings:font-heading prose-headings:font-bold prose-p:text-[#292D27] prose-strong:text-[#174D35] prose-li:text-[#292D27] text-xs sm:text-sm leading-relaxed space-y-4">
            @if($page && ($page->display_content || $page->content))
                {!! $page->display_content ?: $page->content !!}
            @else
                <h2>Packaging & Dispatch Standards</h2>
                <p>All oils, teas, and honeys are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai facility.</p>
                <p>Damages notified within 48 hours will receive a prompt free replacement.</p>
            @endif
        </div>

    </div>
</div>
@endsection
