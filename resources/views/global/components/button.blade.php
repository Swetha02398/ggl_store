@props([
    'variant' => 'gold', // gold, green, outline, ghost, danger
    'size' => 'md',      // sm, md, lg
    'type' => 'button',
    'href' => null,
    'disabled' => false,
])

@php
    $baseClass = "inline-flex items-center justify-center font-medium transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed select-none rounded-lg focus:outline-none";
    
    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-xs tracking-wider uppercase',
        'md' => 'px-5 py-2.5 text-sm tracking-wide',
        'lg' => 'px-7 py-3 text-base tracking-wide font-semibold',
    ];

    $variantClasses = [
        'gold' => 'btn-gold font-semibold shadow-gold-glow-sm',
        'green' => 'btn-green font-semibold shadow-green-glow',
        'outline' => 'btn-outline-gold',
        'ghost' => 'text-gold-400 hover:text-gold-300 hover:bg-gold-500/10',
        'danger' => 'bg-red-700 hover:bg-red-600 text-white shadow-md',
    ];

    $classes = "{$baseClass} {$sizeClasses[$size]} {$variantClasses[$variant]}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
