<div x-data="toastHandler()" class="fixed bottom-5 right-5 z-[999] flex flex-col gap-3 pointer-events-none">
    <template x-for="item in items" :key="item.id">
        <div class="pointer-events-auto flex items-center gap-3 px-5 py-3.5 rounded-lg border backdrop-blur-xl shadow-2xl transition-all transform duration-300 min-w-[280px] max-w-md"
             :class="{
                'bg-dark-surface/95 border-gold-500/40 text-gold-300 shadow-gold-glow-sm': item.type === 'gold' || item.type === 'info',
                'bg-dark-surface/95 border-leaf-500/40 text-leaf-300 shadow-green-glow': item.type === 'success',
                'bg-dark-surface/95 border-red-500/40 text-red-300 shadow-lg': item.type === 'danger' || item.type === 'error',
                'bg-dark-surface/95 border-yellow-500/40 text-yellow-300': item.type === 'warning'
             }">
            <!-- Icon -->
            <div class="shrink-0">
                <template x-if="item.type === 'success'">
                    <svg class="w-5 h-5 text-leaf-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </template>
                <template x-if="item.type === 'danger' || item.type === 'error'">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </template>
                <template x-if="item.type !== 'success' && item.type !== 'danger' && item.type !== 'error'">
                    <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
            </div>
            
            <div class="text-sm font-medium flex-1" x-text="item.message"></div>
            
            <button @click="remove(item.id)" class="text-white/40 hover:text-white transition text-lg leading-none shrink-0">&times;</button>
        </div>
    </template>
</div>
