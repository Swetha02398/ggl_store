@extends('site.layouts.app', ['title' => __('Define New Password') . ' - Golden Green Leaf'])

@section('content')
<div class="py-16 md:py-24 container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30 shadow-lg">
        <div class="text-center mb-6">
            <h1 class="font-heading text-2xl font-bold gold-gradient-text uppercase">{{ __('New Password') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Enter a secure new password for your account') }}</p>
            <p class="text-xs font-semibold text-gold-500 mt-2 font-mono bg-gold-500/10 py-1 px-3 rounded-md inline-block">
                {{ $email ?? session('customer_reset_email') }}
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-leaf-700 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5 text-leaf-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-600 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('site.password.reset.submit') }}" class="space-y-4">
            @csrf

            <x-global.components.input 
                :label="__('New Password')" 
                name="password" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password')"
            />

            <x-global.components.input 
                :label="__('Confirm New Password')" 
                name="password_confirmation" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password_confirmation')"
            />

            <p class="text-[11px] text-dark-muted">
                {{ __('Password must be at least 8 characters in length.') }}
            </p>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ __('Update Password & Sign In') }}</span>
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            <a href="{{ route('site.login') }}" class="text-gold-500 hover:underline font-semibold">
                {{ __('Cancel and Return to Sign In') }}
            </a>
        </div>
    </div>
</div>
@endsection
