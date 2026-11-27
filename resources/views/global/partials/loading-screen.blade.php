<div id="ggl-loading-screen" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-black transition-opacity duration-500 ease-out">
    <div class="relative flex flex-col items-center">
        <!-- Ambient Gold Glow -->
        <div class="absolute -inset-4 bg-gold-500/20 rounded-full blur-2xl animate-pulse"></div>
        
        <!-- Logo (Dark background emblem, maintained aspect ratio) -->
        <img src="{{ asset(config('brand.logo_dark')) }}" 
             alt="{{ config('brand.name') }}" 
             class="relative w-28 md:w-36 h-auto drop-shadow-[0_0_20px_rgba(200,168,88,0.5)] animate-fade-in"
             style="aspect-ratio: 748 / 1280; object-fit: contain;">
             
        <!-- Subtle pulsing gold bar -->
        <div class="w-24 h-0.5 mt-6 bg-gradient-to-r from-transparent via-gold-400 to-transparent animate-pulse"></div>
        <p class="mt-3 font-heading text-xs tracking-widest text-gold-300 uppercase opacity-75">
            {{ config('brand.name') }}
        </p>
    </div>
</div>
