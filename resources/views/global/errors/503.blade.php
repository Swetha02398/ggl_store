@extends('global.layouts.base', ['title' => '503 - ' . __('Service Unavailable')])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black text-center relative overflow-hidden">
    <div class="relative glass-card max-w-lg p-10 rounded-2xl border border-gold-500/30">
        <h1 class="font-heading text-7xl font-extrabold gold-gradient-text tracking-widest">503</h1>
        <h2 class="font-heading text-xl font-semibold text-white mt-4">{{ __('Under Maintenance') }}</h2>
        <p class="text-dark-muted text-sm mt-3 leading-relaxed">
            {{ __('Golden Green Leaf is momentarily undergoing scheduled enhancements. We will be back shortly.') }}
        </p>
    </div>
</div>
@endsection
