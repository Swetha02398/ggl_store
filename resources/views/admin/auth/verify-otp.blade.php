@extends('global.layouts.base', ['title' => 'Verify OTP - GGL Control Center'])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/admin.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-black relative overflow-hidden">
    <!-- Ambient luxury background glow -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-leaf-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative glass-card p-8 sm:p-10 rounded-2xl border border-gold-500/30">
        
        <!-- Header & Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset(config('brand.logo_dark')) }}" 
                 alt="{{ config('brand.name') }}" 
                 class="h-20 w-auto mx-auto object-contain mb-3 drop-shadow-[0_0_15px_rgba(200,168,88,0.3)]"
                 style="aspect-ratio: 748 / 1280;">
            
            <h1 class="font-heading text-xl font-bold tracking-wider gold-gradient-text uppercase">
                GGL™ Control Center
            </h1>
            <p class="text-xs text-dark-muted mt-1">
                Two-Factor Security Verification
            </p>
        </div>

        <!-- Session Status / Errors -->
        @if (session('success'))
            <div class="mb-5 p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-leaf-400 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-xs flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="text-center mb-6">
            <p class="text-xs text-dark-muted">
                Enter the 6-digit verification code transmitted to:
            </p>
            <p class="text-xs font-semibold text-gold-400 mt-1 font-mono">
                {{ $email ?? session('admin_reset_email') }}
            </p>
        </div>

        <!-- Verify OTP Form -->
        <form method="POST" action="{{ route('admin.verify-otp.submit') }}" class="space-y-5">
            @csrf

            <!-- OTP Input -->
            <div class="w-full">
                <label for="otp" class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-2 text-center font-semibold">
                    6-Digit Security Code <span class="text-red-400">*</span>
                </label>
                <div class="relative">
                    <input 
                        type="text" 
                        name="otp" 
                        id="otp" 
                        maxlength="6" 
                        pattern="[0-9]{6}" 
                        inputmode="numeric" 
                        autocomplete="one-time-code"
                        placeholder="••••••"
                        required 
                        autofocus
                        class="w-full px-4 py-3 rounded-lg bg-dark-surface/90 border border-gold-500/40 text-gold-300 font-mono text-center text-2xl tracking-[0.6em] focus:outline-none focus:ring-2 focus:ring-gold-400/50 focus:border-gold-400 backdrop-blur-md transition-all shadow-inner"
                    />
                </div>
                <p class="text-[11px] text-dark-muted/80 text-center mt-2">
                    Code expires in 10 minutes.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Verify Code & Continue</span>
                </button>
            </div>
        </form>

        <!-- Resend Hidden Form -->
        <form id="resend-otp-form" method="POST" action="{{ route('admin.send-otp') }}" class="hidden">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? session('admin_reset_email') }}">
        </form>

        <!-- Secondary Actions -->
        <div class="mt-6 flex items-center justify-between text-xs text-dark-muted border-t border-gold-500/15 pt-4">
            <button type="submit" form="resend-otp-form" class="text-gold-400 hover:text-gold-300 transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span>Resend Code</span>
            </button>
            <a href="{{ route('admin.forgot-password') }}" class="hover:text-gold-300 transition">
                Change Email
            </a>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('admin.login') }}" class="text-xs text-dark-muted hover:text-gold-300 transition flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Return to Admin Login</span>
            </a>
        </div>
    </div>
</div>
@endsection
