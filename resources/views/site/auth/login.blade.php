@extends('site.layouts.app', ['title' => __('Sign In') . ' - Golden Green Leaf'])

@section('content')
<div class="py-16 md:py-24 container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30">
        <div class="text-center mb-8">
            <h1 class="font-heading text-2xl font-bold gold-gradient-text uppercase">{{ __('Sign In') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Access your Golden Green Leaf orders and profile') }}</p>
        </div>

        <form method="POST" action="{{ route('site.login.post') }}" class="space-y-4">
            @csrf

            <x-global.components.input 
                :label="__('Email Address')" 
                name="email" 
                type="email" 
                placeholder="you@example.com"
                required
                :error="$errors->first('email')"
            />

            <x-global.components.input 
                :label="__('Password')" 
                name="password" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password')"
            />

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-dark-muted hover:text-dark-text">
                    <input type="checkbox" name="remember" class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <span>{{ __('Remember me') }}</span>
                </label>
                <a href="{{ route('site.password.request') }}" class="text-gold-400 hover:text-gold-300">{{ __('Forgot password?') }}</a>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                    {{ __('Sign In') }}
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            {{ __("Don't have an account yet?") }} 
            <a href="{{ route('site.register') }}" class="text-gold-400 hover:underline font-semibold ml-1">{{ __('Create one now') }}</a>
        </div>
    </div>
</div>
@endsection
