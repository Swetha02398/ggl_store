@extends('site.layouts.app', ['title' => __('My Orders') . ' | Golden Green Leaf'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Top Heading -->
    <div class="mb-8">
        <div class="flex items-center gap-2 text-xs text-dark-muted mb-2 font-mono">
            <a href="{{ route('site.home') }}" class="hover:text-gold-400">{{ __('Home') }}</a>
            <span>/</span>
            <span class="text-gold-400">{{ __('My Orders') }}</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-heading font-bold gold-gradient-text">{{ __('My Orders') }}</h1>
        <p class="text-xs text-dark-muted mt-1">{{ __('Review your pure farm-to-table harvests, delivery progress, and invoices.') }}</p>
    </div>

    @if($orders->isEmpty())
        <div class="glass-card rounded-2xl border border-gold-500/20 p-12 text-center max-w-xl mx-auto shadow-gold-sm">
            <div class="w-16 h-16 rounded-full bg-gold-500/10 border border-gold-500/30 text-gold-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="text-lg font-heading font-bold text-dark-text mb-2">{{ __("You haven't placed any orders yet.") }}</h3>
            <p class="text-xs text-dark-muted mb-6">{{ __('Discover our traditional wood-pressed oils, Nilgiri teas, and pure wild honey.') }}</p>
            <a href="{{ route('site.products.index') }}" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold shadow-gold-sm inline-flex items-center gap-2">
                <span>{{ __('Start Shopping') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="glass-card rounded-2xl border border-gold-500/20 p-5 sm:p-6 hover:border-gold-500/40 transition">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gold-500/15 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-sm text-gold-400">{{ $order->order_number }}</span>
                                
                                @php
                                    $statusColors = [
                                        'Confirmed' => 'bg-gold-500/10 text-gold-400 border-gold-500/30',
                                        'Packed' => 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                                        'Shipped' => 'bg-purple-500/10 text-purple-400 border-purple-500/30',
                                        'Delivered' => 'bg-green-500/10 text-green-400 border-green-500/30',
                                        'Cancelled' => 'bg-red-500/10 text-red-400 border-red-500/30',
                                    ];
                                    $badgeClass = $statusColors[$order->status] ?? 'bg-gold-500/10 text-gold-400 border-gold-500/30';
                                @endphp
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $badgeClass }}">
                                    {{ __($order->status) }}
                                </span>
                            </div>
                            <span class="text-[11px] text-dark-muted block mt-1">{{ __('Ordered on :date', ['date' => $order->created_at->translatedFormat('d M Y, h:i A')]) }}</span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="text-right sm:text-right">
                                <span class="text-[11px] text-dark-muted block">{{ __('Total') }}</span>
                                <span class="text-sm font-mono font-bold text-dark-text">₹{{ number_format($order->total, 2) }}</span>
                            </div>
                            <a href="{{ route('site.orders.show', $order->order_number) }}" class="btn-gold px-4 py-2 rounded-xl text-xs font-semibold shadow-gold-sm flex items-center gap-1.5 flex-shrink-0">
                                <span>{{ __('Order Track') }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Items Quick Snapshot -->
                    <div class="pt-4 flex flex-wrap items-center gap-3">
                        @foreach($order->items->take(4) as $item)
                            <div class="flex items-center gap-2 bg-surface-elevated/60 px-3 py-1.5 rounded-lg border border-gold-500/10">
                                <span class="text-xs text-dark-text font-medium truncate max-w-[150px]">{{ $item->product_name }}</span>
                                <span class="text-[10px] font-mono text-gold-400">({{ $item->variant_label }}) &times; {{ $item->quantity }}</span>
                            </div>
                        @endforeach
                        @if($order->items->count() > 4)
                            <span class="text-xs text-dark-muted font-mono">+{{ $order->items->count() - 4 }} {{ __('items') }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($orders->hasPages())
            <div class="mt-8">
                {{ $orders->links('global.components.pagination') }}
            </div>
        @endif
    @endif
</div>
@endsection
