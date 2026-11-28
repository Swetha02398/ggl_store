@extends('site.layouts.app', ['title' => __('Reset Password') . ' - Golden Green Leaf'])

@section('content')
<div class="py-16 md:py-24 container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30">
        <div class="text-center mb-8">
            <h1 class="font-heading text-2xl font-bold gold-gradient-text uppercase">{{ __('Reset Password') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Enter your registered email address to receive password instructions') }}</p>
        </div>

        <form method="POST" action="{{ route('site.password.email') }}" class="space-y-4">
            @csrf

            <x-global.components.input 
                :label="__('Email Address')" 
                name="email" 
                type="email" 
                placeholder="you@example.com"
                required
                :error="$errors->first('email')"
            />

            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                    {{ __('Send Reset Link') }}
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            {{ __('Remembered your credentials?') }} 
            <a href="{{ route('site.login') }}" class="text-gold-400 hover:underline font-semibold ml-1">{{ __('Return to Sign In') }}</a>
        </div>
    </div>
</div>
@endsection
