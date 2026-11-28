@php
    $currentLocale = app()->getLocale();
    $wrapperClass = 'inline-flex items-center rounded-md border border-gold-500/25 bg-black/40 p-0.5 text-xs backdrop-blur-sm';
    if (isset($attributes)) {
        $wrapperAttributes = $attributes->merge(['class' => $wrapperClass]);
    } else {
        $wrapperAttributes = 'class="' . $wrapperClass . '"';
    }
@endphp

<div {!! $wrapperAttributes !!} role="group" aria-label="{{ __('Language selection') }}">
    <a href="{{ route('global.locale.switch', 'en') }}"
       class="px-2 py-0.5 rounded text-[11px] font-medium transition-colors duration-200 focus:outline-none focus:ring-1 focus:ring-gold-400 {{ $currentLocale === 'en' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-gold-300' }}"
       aria-label="Switch language to English"
       @if($currentLocale === 'en') aria-current="true" @endif>
        EN
    </a>
    <span class="text-gold-500/30 px-0.5 select-none text-[10px]">|</span>
    <a href="{{ route('global.locale.switch', 'ta') }}"
       class="px-2 py-0.5 rounded text-[11px] font-medium transition-colors duration-200 focus:outline-none focus:ring-1 focus:ring-gold-400 {{ $currentLocale === 'ta' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-gold-300' }}"
       aria-label="தமிழுக்கு மாற்றவும் (Switch to Tamil)"
       @if($currentLocale === 'ta') aria-current="true" @endif>
        தமிழ்
    </a>
</div>
