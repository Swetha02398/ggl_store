@extends('global.layouts.base', ['title' => 'Define New Password - GGL Control Center'])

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
                Establish New Credentials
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
                Establishing credentials for administrator:
            </p>
            <p class="text-xs font-semibold text-gold-400 mt-1 font-mono">
                {{ $email ?? session('admin_reset_email') }}
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('admin.reset-password.submit') }}" class="space-y-5">
            @csrf

            <!-- New Password -->
            <x-global.components.input 
                label="New Password" 
                name="password" 
                type="password" 
                placeholder="••••••••••••"
                required
                autofocus
                :error="$errors->first('password')"
            />

            <!-- Confirm Password -->
            <x-global.components.input 
                label="Confirm New Password" 
                name="password_confirmation" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password_confirmation')"
            />

            <div class="text-[11px] text-dark-muted/80 bg-dark-surface/50 p-2.5 rounded-lg border border-gold-500/15">
                <p class="flex items-center gap-1.5 text-gold-400/90 font-medium mb-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Security Requirement:</span>
                </p>
                <p>Must be at least 8 characters in length. Strong alphanumeric passwords recommended.</p>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Update Password & Authenticate</span>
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
