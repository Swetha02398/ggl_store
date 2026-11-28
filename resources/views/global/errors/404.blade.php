@extends('global.layouts.base', ['title' => '404 - ' . __('Page Not Found')])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black text-center relative overflow-hidden">
    <!-- Ambient gold glow -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-leaf-500/10 rounded-full blur-3xl"></div>

    <div class="relative glass-card max-w-lg p-10 rounded-2xl border border-gold-500/30">
        <h1 class="font-heading text-7xl font-extrabold gold-gradient-text tracking-widest">404</h1>
        <h2 class="font-heading text-xl font-semibold text-white mt-4">{{ __('Page Not Found') }}</h2>
        <p class="text-dark-muted text-sm mt-3 leading-relaxed">
            {{ __('The page you are looking for does not exist or has been moved.') }}
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <x-global.components.button href="{{ route('site.home') }}" variant="gold" size="md">
                {{ __('Back to Home') }}
            </x-global.components.button>
        </div>
    </div>
</div>
@endsection
