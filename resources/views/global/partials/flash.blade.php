{{-- Flash notifications are rendered via the unified top-right toast system in global.components.toast --}}
<noscript>
@if (session('success'))
    <div class="fixed top-24 right-5 z-50 flex items-center gap-3 px-5 py-3 rounded-lg border border-leaf-500/40 bg-dark-surface/90 backdrop-blur-md shadow-green-glow text-white text-sm">
        <svg class="w-5 h-5 text-leaf-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span>{{ __(session('success')) }}</span>
    </div>
@endif

@if (session('error'))
    <div class="fixed top-24 right-5 z-50 flex items-center gap-3 px-5 py-3 rounded-lg border border-red-500/40 bg-dark-surface/90 backdrop-blur-md shadow-lg text-white text-sm">
        <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ __(session('error')) }}</span>
    </div>
@endif

@if (session('status'))
    <div class="fixed top-24 right-5 z-50 flex items-center gap-3 px-5 py-3 rounded-lg border border-gold-500/40 bg-dark-surface/90 backdrop-blur-md shadow-gold-glow-sm text-gold-300 text-sm">
        <svg class="w-5 h-5 text-gold-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ __(session('status')) }}</span>
    </div>
@endif
</noscript>
