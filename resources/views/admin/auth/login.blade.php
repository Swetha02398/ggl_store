@extends('global.layouts.base', ['title' => 'Admin Login - Golden Green Leaf'])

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
                Authorized Personnel Only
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

        <!-- Login Form -->
        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <x-global.components.input 
                label="Administrator Email" 
                name="email" 
                type="email" 
                placeholder="admin@gglproducts.com"
                value="{{ old('email') }}"
                required
                :error="$errors->first('email')"
            />

            <!-- Password -->
            <x-global.components.input 
                label="Password" 
                name="password" 
                type="password" 
                placeholder="••••••••••••"
                required
                :error="$errors->first('password')"
            />

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-dark-muted hover:text-dark-text">
                    <input type="checkbox" name="remember" class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <span>Remember this station</span>
                </label>
                <a href="{{ route('admin.forgot-password') }}" class="text-gold-400 hover:text-gold-300 font-medium transition">
                    Forgot Password?
                </a>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 btn-gold rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>Authenticate & Access</span>
                </button>
            </div>
        </form>

        <div class="mt-8 text-center border-t border-gold-500/15 pt-4">
            <a href="{{ route('site.home') }}" class="text-xs text-dark-muted hover:text-gold-300 transition">
                &larr; Return to Storefront
            </a>
        </div>
    </div>
</div>
@endsection
