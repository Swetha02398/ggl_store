@extends('site.layouts.app', ['title' => __('Create Account') . ' - Golden Green Leaf'])

@section('content')
<div class="py-16 md:py-24 container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30">
        <div class="text-center mb-8">
            <h1 class="font-heading text-2xl font-bold gold-gradient-text uppercase">{{ __('Create Account') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Join Golden Green Leaf for direct farm-pure natural foods') }}</p>
        </div>

        <form method="POST" action="{{ route('site.register.post') }}" class="space-y-4">
            @csrf

            <x-global.components.input 
                :label="__('Full Name')" 
                name="name" 
                type="text" 
                placeholder="Subha"
                required
                :error="$errors->first('name')"
            />

            <x-global.components.input 
                :label="__('Email Address')" 
                name="email" 
                type="email" 
                placeholder="you@example.com"
                required
                :error="$errors->first('email')"
            />

            <x-global.components.input 
                :label="__('Mobile Phone')" 
                name="phone" 
                type="tel" 
                placeholder="9876543210"
                maxlength="10"
                inputmode="numeric"
                pattern="[0-9]{10}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                title="{{ __('Please enter a valid 10-digit mobile number') }}"
                :error="$errors->first('phone')"
            />

            <x-global.components.input 
                :label="__('Password')" 
                name="password" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password')"
            />

            <x-global.components.input 
                :label="__('Confirm Password')" 
                name="password_confirmation" 
                type="password" 
                placeholder="••••••••••••"
                required
            />

            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider">
                    {{ __('Register Account') }}
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            {{ __('Already registered?') }} 
            <a href="{{ route('site.login') }}" class="text-gold-400 hover:underline font-semibold ml-1">{{ __('Sign in here') }}</a>
        </div>
    </div>
</div>
@endsection
