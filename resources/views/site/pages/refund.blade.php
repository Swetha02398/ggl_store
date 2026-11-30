@extends('site.layouts.app', [
    'title' => ($page->display_meta_title ?? $page->display_title ?? __('Refund and Return Policy')) . ' | Golden Green Leaf (GGL™)'
])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 max-w-4xl">
    <div class="glass-card p-8 sm:p-12 rounded-3xl border border-gold-500/25 shadow-gold-sm space-y-6">
        
        <div class="flex items-center gap-2">
            <span class="w-6 h-0.5 bg-[#174D35]"></span>
            <span class="text-xs uppercase tracking-widest font-mono text-[#174D35] font-bold">{{ __('Policy & Care') }}</span>
        </div>

        <h1 class="font-heading text-3xl sm:text-4xl font-bold text-[#174D35]">{{ $page->display_title ?? __('Refund and Return Policy') }}</h1>

        <div class="prose max-w-none text-[#292D27] prose-headings:text-[#174D35] prose-headings:font-heading prose-headings:font-bold prose-p:text-[#292D27] prose-strong:text-[#174D35] prose-li:text-[#292D27] text-xs sm:text-sm leading-relaxed space-y-4">
            @if($page && ($page->display_content || $page->content))
                {!! $page->display_content ?: $page->content !!}
            @else
                <h2>Refund & Cancellation Policy</h2>
                <p>At Golden Green Leaf, customer satisfaction is our highest commitment. Due to the perishable and consumable nature of food products (including traditional wood-pressed oils, pure mountain honey, and artisanal teas), we accept returns and issue refunds under designated terms.</p>
                <h3>Damaged or Defective Items</h3>
                <p>If your package arrives visibly damaged, leaking, or with broken seals, please notify us within 48 hours of delivery with photographic evidence at <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement or initiate a full refund promptly.</p>
                <h3>Refund Processing Timeline</h3>
                <p>Once approved, refunds are credited back to the original source of payment within 5 to 7 business days via our secure Razorpay payment gateway.</p>
            @endif
        </div>

    </div>
</div>
@endsection
