@extends('site.layouts.app', [
    'title' => ($page->display_meta_title ?? $page->display_title ?? __('Privacy Policy')) . ' | Golden Green Leaf (GGL™)'
])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 max-w-4xl">
    <div class="glass-card p-8 sm:p-12 rounded-3xl border border-gold-500/25 shadow-gold-sm space-y-6">
        
        <div class="flex items-center gap-2">
            <span class="w-6 h-0.5 bg-[#174D35]"></span>
            <span class="text-xs uppercase tracking-widest font-mono text-[#174D35] font-bold">{{ __('Customer Security') }}</span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl font-bold text-[#174D35]">{{ $page->display_title ?? __('Privacy Policy') }}</h1>

        <div class="prose max-w-none text-[#292D27] prose-headings:text-[#174D35] prose-headings:font-heading prose-headings:font-bold prose-p:text-[#292D27] prose-strong:text-[#174D35] prose-li:text-[#292D27] text-xs sm:text-sm leading-relaxed space-y-4">
            @if($page && ($page->display_content || $page->content))
                {!! $page->display_content ?: $page->content !!}
            @else
                <h2>Privacy Policy</h2>
                <p>At Golden Green Leaf (GGL&trade;), operated by Sree Karkuvel Agencies, we respect your privacy and are committed to protecting any personal identifiable information you share with us.</p>
                <p>We do not store payment card numbers on our servers. All transactions are securely processed directly by Razorpay.</p>
            @endif
        </div>

    </div>
</div>
@endsection
