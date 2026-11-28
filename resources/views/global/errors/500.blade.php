@extends('global.layouts.base', ['title' => '500 - ' . __('Server Error')])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black text-center relative overflow-hidden">
    <div class="relative glass-card max-w-lg p-10 rounded-2xl border border-red-500/30">
        <h1 class="font-heading text-7xl font-extrabold text-red-500 tracking-widest">500</h1>
        <h2 class="font-heading text-xl font-semibold text-white mt-4">{{ __('Internal Server Error') }}</h2>
        <p class="text-dark-muted text-sm mt-3 leading-relaxed">
            {{ __('Something unexpected occurred on our servers. Our team has been notified.') }}
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <x-global.components.button href="{{ route('site.home') }}" variant="gold" size="md">
                {{ __('Return to Store') }}
            </x-global.components.button>
        </div>
    </div>
</div>
@endsection
