@props([
    'id' => 'modal',
    'title' => '',
])

<div x-data="{ open: false }" 
     x-show="open" 
     x-cloak
     @open-modal.window="if ($event.detail.id === '{{ $id }}') open = true"
     @close-modal.window="if ($event.detail.id === '{{ $id }}') open = false"
     @keydown.escape.window="open = false"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" 
         @click="open = false"></div>

    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative w-full max-w-lg glass-panel rounded-xl p-6 shadow-2xl border border-gold-500/40 bg-dark-surface/95"
             @click.outside="open = false">
            <div class="flex items-center justify-between pb-3 border-b border-gold-500/20 mb-4">
                <h3 class="font-heading text-lg font-semibold gold-gradient-text">{{ $title }}</h3>
                <button @click="open = false" class="text-dark-muted hover:text-gold-300 transition text-xl">&times;</button>
            </div>
            
            <div>
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
