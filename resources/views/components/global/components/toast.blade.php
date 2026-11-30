@php
    $initialToasts = [];
    if (session('success')) {
        $initialToasts[] = [
            'id' => 'flash_success_' . uniqid(),
            'message' => __(session('success')),
            'type' => 'success',
            'duration' => 5000
        ];
    }
    if (session('error')) {
        $initialToasts[] = [
            'id' => 'flash_error_' . uniqid(),
            'message' => __(session('error')),
            'type' => 'error',
            'duration' => 6000
        ];
    }
    if (session('status')) {
        $initialToasts[] = [
            'id' => 'flash_status_' . uniqid(),
            'message' => __(session('status')),
            'type' => 'info',
            'duration' => 5000
        ];
    }
@endphp

<div x-data="toastHandler({{ \Illuminate\Support\Js::from($initialToasts) }})" 
     class="fixed top-24 right-5 z-[999] flex flex-col gap-3 pointer-events-none">
    <template x-for="item in items" :key="item.id">
        <div x-show="true"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
             class="pointer-events-auto flex items-center gap-3 px-5 py-3 rounded-lg border backdrop-blur-md shadow-2xl transition-all min-w-[280px] max-w-md text-white text-sm"
             :class="{
                'bg-dark-surface/90 border-gold-500/40 text-gold-300 shadow-gold-glow-sm': item.type === 'gold' || item.type === 'info',
                'bg-dark-surface/90 border-leaf-500/40 text-white shadow-green-glow': item.type === 'success',
                'bg-dark-surface/90 border-red-500/40 text-white shadow-lg': item.type === 'danger' || item.type === 'error',
                'bg-dark-surface/90 border-yellow-500/40 text-yellow-300': item.type === 'warning'
             }">
            <!-- Icon -->
            <div class="shrink-0">
                <template x-if="item.type === 'success'">
                    <svg class="w-5 h-5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </template>
                <template x-if="item.type === 'danger' || item.type === 'error'">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
                <template x-if="item.type !== 'success' && item.type !== 'danger' && item.type !== 'error'">
                    <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
            </div>
            
            <div class="font-medium flex-1" x-text="item.message"></div>
            
            <button @click="remove(item.id)" class="ml-2 text-white/50 hover:text-white transition text-lg leading-none shrink-0">&times;</button>
        </div>
    </template>
</div>
