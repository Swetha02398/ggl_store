@props([
    'type' => 'card', // card, text, avatar
    'count' => 1,
])

<div {{ $attributes->merge(['class' => 'animate-pulse space-y-4']) }}>
    @for ($i = 0; $i < $count; $i++)
        @if ($type === 'card')
            <div class="glass-card p-4 rounded-xl space-y-3">
                <div class="h-44 bg-dark-surface/60 rounded-lg"></div>
                <div class="h-4 bg-dark-surface/60 rounded w-3/4"></div>
                <div class="h-4 bg-dark-surface/40 rounded w-1/2"></div>
                <div class="h-8 bg-dark-surface/50 rounded-lg mt-2"></div>
            </div>
        @elseif ($type === 'avatar')
            <div class="w-12 h-12 rounded-full bg-dark-surface/70"></div>
        @else
            <div class="h-4 bg-dark-surface/60 rounded w-full"></div>
        @endif
    @endfor
</div>
