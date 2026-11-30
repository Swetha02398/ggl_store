@extends('site.layouts.app', ['title' => __('Verify OTP') . ' - Golden Green Leaf'])

@section('content')
<div class="py-16 md:py-24 container mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30 shadow-lg">
        <div class="text-center mb-6">
            <h1 class="font-heading text-2xl font-bold gold-gradient-text uppercase">{{ __('Verify OTP') }}</h1>
            <p class="text-xs text-dark-muted mt-1">{{ __('Enter the 6-digit verification code sent to your email') }}</p>
            <p class="text-xs font-semibold text-gold-500 mt-2 font-mono bg-gold-500/10 py-1.5 px-3 rounded-md inline-block">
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

        <form method="POST" action="{{ route('site.password.verify.submit') }}" class="space-y-5">
            @csrf

            <div>
                <label for="otp" class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-2 text-center font-bold">
                    {{ __('6-Digit Verification Code') }} <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="otp" 
                    id="otp" 
                    maxlength="6" 
                    pattern="[0-9]{6}" 
                    inputmode="numeric" 
                    autocomplete="one-time-code"
                    required 
                    autofocus
                    placeholder="••••••"
                    value="{{ old('otp') }}"
                    class="w-full text-center text-2xl tracking-[0.5em] font-mono py-3 px-4 rounded-lg bg-white border {{ $errors->has('otp') ? 'border-red-500/80 focus:border-red-500' : 'border-[#E5D5A5] focus:border-[#174D35]' }} text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:ring-1 focus:ring-[#174D35] transition-all"
                >
                <p class="text-[11px] text-center text-dark-muted mt-2">
                    {{ __('Code expires in 10 minutes. Check your spam / junk folder if not in inbox.') }}
                </p>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ __('Verify Code & Proceed') }}</span>
                </button>
            </div>
        </form>

        <div class="mt-6 flex items-center justify-between text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            <a href="{{ route('site.password.request') }}" class="text-gold-500 hover:underline">
                &larr; {{ __('Change Email / Resend Code') }}
            </a>
            <a href="{{ route('site.login') }}" class="text-gold-500 hover:underline">
                {{ __('Return to Sign In') }}
            </a>
        </div>
    </div>
</div>
@endsection
