@extends('global.layouts.base', ['title' => '419 - Page Expired'])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black text-center relative overflow-hidden">
    <div class="relative glass-card max-w-lg p-10 rounded-2xl border border-gold-500/30">
        <h1 class="font-heading text-7xl font-extrabold gold-gradient-text tracking-widest">419</h1>
        <h2 class="font-heading text-xl font-semibold text-white mt-4">Session Expired</h2>
        <p class="text-dark-muted text-sm mt-3 leading-relaxed">
            Your security token has expired. Please refresh the page and try again.
        </p>
        <div class="mt-8 flex justify-center gap-4">
            <x-global.components.button href="javascript:location.reload()" variant="gold" size="md">
                Refresh Page
            </x-global.components.button>
        </div>
    </div>
</div>
@endsection
