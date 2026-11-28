@extends('site.layouts.app', ['title' => __('My Profile')])
@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-2xl mx-auto glass-card p-8 rounded-2xl border border-gold-500/30">
        <h1 class="font-heading text-2xl font-bold gold-gradient-text mb-4">{{ __('My Profile') }}</h1>
        <p class="text-xs text-dark-muted mb-6">{{ __('Manage your account details and delivery addresses.') }}</p>
        <div class="space-y-4 text-sm">
            <div><span class="text-dark-muted block text-xs">{{ __('Name') }}</span> <span class="font-semibold text-white">{{ auth('web')->user()->name ?? 'Customer' }}</span></div>
            <div><span class="text-dark-muted block text-xs">{{ __('Email Address') }}</span> <span class="font-semibold text-white">{{ auth('web')->user()->email ?? '-' }}</span></div>
            <div><span class="text-dark-muted block text-xs">{{ __('Phone Number') }}</span> <span class="font-semibold text-white">{{ auth('web')->user()->phone ?? __('Not set') }}</span></div>
        </div>
    </div>
</div>
@endsection