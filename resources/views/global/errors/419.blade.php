@extends('global.layouts.base', ['title' => '419 - ' . __('Page Expired')])

@section('assets')
    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/global.css', 'resources/css/site.css', 'resources/js/global.js'])
    @endif
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black text-center relative overflow-hidden">
    <div class="relative glass-card max-w-lg p-10 rounded-2xl border border-gold-500/30">
        <h1 class="font-heading text-7xl font-extrabold gold-gradient-text tracking-widest">419</h1>
        <h2 class="font-heading text-xl font-semibold text-white mt-4">{{ __('Session Expired') }}</h2>
        <p class="text-dark-muted text-sm mt-3 leading-relaxed">
            {{ __('Your security token has expired. Please refresh the page and try again.') }}
        </p>
        <div class="mt-8 flex justify-center items-center gap-4 flex-wrap">
            <a href="{{ request()->is('admin*') ? route('admin.login') : (url()->previous() ?: route('site.home')) }}" 
               class="btn-gold px-6 py-2.5 rounded-xl font-bold text-xs uppercase tracking-wider inline-block">
                {{ request()->is('admin*') ? __('Back to Login') : __('Go Back') }}
            </a>
            <a href="javascript:void(0)" onclick="window.location.href = window.location.pathname;" 
               class="px-5 py-2.5 rounded-xl border border-gold-500/30 text-gold-400 hover:bg-gold-500/10 text-xs uppercase tracking-wider font-semibold transition inline-block">
                {{ __('Refresh Page') }}
            </a>
        </div>
    </div>
</div>
@endsection
