<div id="ggl-loading-screen" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-white transition-opacity duration-500 ease-out">
    <div class="relative flex flex-col items-center">
        <!-- Ambient Soft Gold & Sage Glow -->
        <div class="absolute -inset-6 bg-[#C5A04A]/15 rounded-full blur-2xl animate-pulse"></div>
        
        <!-- Logo (GGL Golden Green Leaf Logo) -->
        <img src="{{ asset('assets/logo/ggl-logo-white-gold.jpg') }}" 
             alt="{{ config('brand.name') }}" 
             class="relative w-28 md:w-36 h-auto drop-shadow-[0_4px_20px_rgba(23,77,53,0.15)] animate-fade-in"
             style="aspect-ratio: 598 / 1024; object-fit: contain;">
             
        <!-- Subtle pulsing Forest Green & Gold bar -->
        <div class="w-28 h-0.5 mt-6 bg-gradient-to-r from-[#174D35] via-[#C5A04A] to-[#174D35] animate-pulse"></div>
        <p class="mt-3 font-heading text-xs tracking-widest text-[#174D35] font-semibold uppercase opacity-90">
            {{ config('brand.name') }}
        </p>
    </div>
</div>
