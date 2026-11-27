@extends('global.layouts.base', ['title' => 'Password Recovery - GGL Control Center'])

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
        <div class="text-center mb-8">
            <img src="{{ asset(config('brand.logo_dark')) }}" 
                 alt="{{ config('brand.name') }}" 
                 class="h-20 w-auto mx-auto object-contain mb-3 drop-shadow-[0_0_15px_rgba(200,168,88,0.3)]"
                 style="aspect-ratio: 748 / 1280;">
            
            <h1 class="font-heading text-xl font-bold tracking-wider gold-gradient-text uppercase">
                GGL™ Control Center
            </h1>
            <p class="text-xs text-dark-muted mt-1">
                Password Recovery Protocol
            </p>
        </div>

        <!-- Session Status / Errors -->
        @if (session('success'))
            <div class="mb-5 p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-leaf-400 text-xs flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-3 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-xs flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <p class="text-xs text-dark-muted leading-relaxed mb-6 text-center">
            Enter your registered administrator email address. We will transmit a 6-digit one-time verification code (OTP) to restore your access.
        </p>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.send-otp') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <x-global.components.input 
                label="Administrator Email" 
                name="email" 
                type="email" 
                placeholder="admin@gglproducts.com"
                value="{{ old('email') }}"
                required
                autofocus
                :error="$errors->first('email')"
            />

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Send Verification Code</span>
                </button>
            </div>
        </form>

        <div class="mt-8 text-center border-t border-gold-500/15 pt-4">
            <a href="{{ route('admin.login') }}" class="text-xs text-dark-muted hover:text-gold-300 transition flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Return to Admin Login</span>
            </a>
        </div>
    </div>
</div>
@endsection
