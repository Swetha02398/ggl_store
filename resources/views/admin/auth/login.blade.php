@extends('global.layouts.base', ['title' => 'Admin Login - Golden Green Leaf'])

@section('assets')
    @vite(['resources/css/global.css', 'resources/css/admin.css', 'resources/js/global.js'])
@endsection

@section('body')
<div class="min-h-screen flex items-center justify-center p-6 bg-[#F8F7F1] relative overflow-hidden">
    <!-- Ambient luxury subtle background glow -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#174D35]/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-[#C5A04A]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative glass-card p-8 sm:p-10 rounded-2xl border border-[#E5D5A5] bg-white shadow-xl">
        
        <!-- Header & Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex p-3 rounded-2xl bg-[#EEF3ED] border border-[#E5D5A5] mb-4 shadow-sm">
                <img src="{{ asset('assets/logo/ggl-logo.png') }}" 
                     alt="{{ config('brand.name') }}" 
                     class="h-20 w-auto object-contain mx-auto"
                     style="aspect-ratio: 598 / 1024;">
            </div>
            
            <h1 class="font-heading text-xl font-bold tracking-wider text-[#174D35] uppercase">
                GGL™ Control Center
            </h1>
            <p class="text-xs text-[#5C6658] mt-1 font-medium">
                Authorized Personnel Only &bull; Golden Green Leaf
            </p>
        </div>

        <!-- Session Status / Errors -->
        @if (session('success'))
            <div class="mb-5 p-3 rounded-lg bg-[#EEF3ED] border border-[#174D35]/30 text-[#174D35] text-xs flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs flex items-center gap-2">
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
                <label class="flex items-center gap-2 cursor-pointer text-[#5C6658] hover:text-[#292D27]">
                    <input type="checkbox" name="remember" class="rounded bg-white border-[#E5D5A5] text-[#174D35] focus:ring-[#174D35]">
                    <span>Remember this station</span>
                </label>
                <a href="{{ route('admin.forgot-password') }}" class="text-[#174D35] hover:text-[#376B48] font-semibold transition">
                    Forgot Password?
                </a>
            </div>

            <!-- Submit Button (Primary Forest Green #174D35) -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 bg-[#174D35] hover:bg-[#376B48] text-white rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center justify-center gap-2 transition shadow-md cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    <span>Authenticate & Access</span>
                </button>
            </div>
        </form>

        <div class="mt-8 text-center border-t border-[#E5D5A5]/60 pt-4">
            <a href="{{ route('site.home') }}" class="text-xs text-[#5C6658] hover:text-[#174D35] font-semibold transition">
                &larr; Return to Storefront
            </a>
        </div>
    </div>
</div>
@endsection
