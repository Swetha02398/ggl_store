<!-- GGL 4-Palette Brand Theme Switcher -->
<div x-data="{ open: false }" @click.outside="open = false" class="relative inline-block text-left">
    
    <!-- Desktop Theme Trigger Pill & Quick Dots -->
    <div class="flex items-center gap-1.5 p-0.5 rounded-full bg-black/60 border border-gold-500/25 backdrop-blur-md shadow-inner">
        <!-- Quick Switch Dots -->
        <div class="flex items-center gap-1.5 px-1.5">
            <!-- 1. Royal Gold -->
            <button type="button"
                    @click="setThemeColor('gold')"
                    :class="themeColor === 'gold' ? 'ring-2 ring-amber-400 scale-110 shadow-gold-sm' : 'opacity-60 hover:opacity-100 hover:scale-105'"
                    class="w-3.5 h-3.5 rounded-full bg-gradient-to-br from-yellow-300 via-amber-400 to-amber-600 transition-all duration-200"
                    title="{{ __('Royal Gold (Classic Luxury)') }}">
            </button>

            <!-- 2. Golden Green -->
            <button type="button"
                    @click="setThemeColor('green')"
                    :class="themeColor === 'green' ? 'ring-2 ring-emerald-400 scale-110 shadow-green-glow' : 'opacity-60 hover:opacity-100 hover:scale-105'"
                    class="w-3.5 h-3.5 rounded-full bg-gradient-to-br from-lime-300 via-emerald-400 to-green-600 transition-all duration-200"
                    title="{{ __('Golden Green (Logo Leaf)') }}">
            </button>

            <!-- 3. Warm Ivory & Olive -->
            <button type="button"
                    @click="setThemeColor('ivory')"
                    :class="themeColor === 'ivory' ? 'ring-2 ring-lime-300 scale-110' : 'opacity-60 hover:opacity-100 hover:scale-105'"
                    class="w-3.5 h-3.5 rounded-full bg-gradient-to-br from-amber-200 via-lime-600 to-emerald-800 transition-all duration-200"
                    title="{{ __('Warm Ivory & Olive (Organic Wellness)') }}">
            </button>

            <!-- 4. Midnight Navy -->
            <button type="button"
                    @click="setThemeColor('navy')"
                    :class="themeColor === 'navy' ? 'ring-2 ring-blue-300 scale-110' : 'opacity-60 hover:opacity-100 hover:scale-105'"
                    class="w-3.5 h-3.5 rounded-full bg-gradient-to-br from-amber-300 via-blue-500 to-indigo-900 transition-all duration-200"
                    title="{{ __('Midnight Navy & Gold (Heritage & Trust)') }}">
            </button>
        </div>

        <!-- Dropdown Menu Opener Pill with Current Name -->
        <button type="button" 
                @click="open = !open" 
                class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/5 hover:bg-white/10 text-[10px] uppercase font-semibold tracking-wider text-gold-300 transition-colors">
            <span x-text="currentThemeName"></span>
            <svg class="w-3 h-3 text-gold-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>

    <!-- Dropdown Panel (Smooth Animated) -->
    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
         class="absolute right-0 mt-2 w-64 rounded-2xl glass-card border border-gold-500/30 p-2 shadow-2xl z-50 divide-y divide-white/5">
        
        <div class="px-2.5 py-1.5">
            <span class="text-[10px] uppercase tracking-widest font-heading font-bold gold-gradient-text">{{ __('Brand Theme Palettes') }}</span>
            <p class="text-[9px] text-dark-muted">{{ __('Select your preferred luxury look') }}</p>
        </div>

        <div class="py-1.5 space-y-1">
            <!-- 1. Royal Gold -->
            <button type="button"
                    @click="setThemeColor('gold'); open = false;"
                    :class="themeColor === 'gold' ? 'bg-gold-500/20 border-gold-400/50' : 'hover:bg-white/5 border-transparent'"
                    class="w-full flex items-center justify-between p-2 rounded-xl border text-left transition group">
                <div class="flex items-center gap-2.5">
                    <span class="w-4 h-4 rounded-full bg-gradient-to-br from-yellow-300 via-amber-400 to-amber-600 shadow-sm shrink-0 border border-amber-200"></span>
                    <div>
                        <div class="text-xs font-semibold text-white group-hover:text-gold-300 flex items-center gap-1.5">
                            {{ __('Royal Gold') }}
                            <span class="text-[9px] px-1 py-0.2 rounded bg-amber-500/20 text-amber-300">{{ __('Classic') }}</span>
                        </div>
                        <div class="text-[9.5px] text-dark-muted">{{ __('Obsidian Black & Luxury Gold') }}</div>
                    </div>
                </div>
                <template x-if="themeColor === 'gold'">
                    <span class="text-gold-400 text-xs font-bold">&#10003;</span>
                </template>
            </button>

            <!-- 2. Golden Green -->
            <button type="button"
                    @click="setThemeColor('green'); open = false;"
                    :class="themeColor === 'green' ? 'bg-leaf-500/20 border-leaf-400/50' : 'hover:bg-white/5 border-transparent'"
                    class="w-full flex items-center justify-between p-2 rounded-xl border text-left transition group">
                <div class="flex items-center gap-2.5">
                    <span class="w-4 h-4 rounded-full bg-gradient-to-br from-lime-300 via-emerald-400 to-green-600 shadow-sm shrink-0 border border-lime-200"></span>
                    <div>
                        <div class="text-xs font-semibold text-white group-hover:text-leaf-300 flex items-center gap-1.5">
                            {{ __('Golden Green') }}
                            <span class="text-[9px] px-1 py-0.2 rounded bg-emerald-500/20 text-emerald-300">{{ __('Logo Leaf') }}</span>
                        </div>
                        <div class="text-[9.5px] text-dark-muted">{{ __('Emerald Forest & Golden Leaf') }}</div>
                    </div>
                </div>
                <template x-if="themeColor === 'green'">
                    <span class="text-leaf-400 text-xs font-bold">&#10003;</span>
                </template>
            </button>

            <!-- 3. Warm Ivory & Olive -->
            <button type="button"
                    @click="setThemeColor('ivory'); open = false;"
                    :class="themeColor === 'ivory' ? 'bg-lime-500/20 border-lime-400/50' : 'hover:bg-white/5 border-transparent'"
                    class="w-full flex items-center justify-between p-2 rounded-xl border text-left transition group">
                <div class="flex items-center gap-2.5">
                    <span class="w-4 h-4 rounded-full bg-gradient-to-br from-amber-200 via-lime-600 to-emerald-800 shadow-sm shrink-0 border border-amber-200"></span>
                    <div>
                        <div class="text-xs font-semibold text-white group-hover:text-lime-300 flex items-center gap-1.5">
                            {{ __('Warm Ivory & Olive') }}
                            <span class="text-[9px] px-1 py-0.2 rounded bg-lime-500/20 text-lime-300">{{ __('Organic') }}</span>
                        </div>
                        <div class="text-[9.5px] text-dark-muted">{{ __('Pure Linen Cream & Herbal Olive') }}</div>
                    </div>
                </div>
                <template x-if="themeColor === 'ivory'">
                    <span class="text-lime-400 text-xs font-bold">&#10003;</span>
                </template>
            </button>

            <!-- 4. Midnight Navy -->
            <button type="button"
                    @click="setThemeColor('navy'); open = false;"
                    :class="themeColor === 'navy' ? 'bg-blue-500/20 border-blue-400/50' : 'hover:bg-white/5 border-transparent'"
                    class="w-full flex items-center justify-between p-2 rounded-xl border text-left transition group">
                <div class="flex items-center gap-2.5">
                    <span class="w-4 h-4 rounded-full bg-gradient-to-br from-amber-300 via-blue-500 to-indigo-900 shadow-sm shrink-0 border border-blue-300"></span>
                    <div>
                        <div class="text-xs font-semibold text-white group-hover:text-blue-300 flex items-center gap-1.5">
                            {{ __('Midnight Navy') }}
                            <span class="text-[9px] px-1 py-0.2 rounded bg-blue-500/20 text-blue-300">{{ __('Heritage') }}</span>
                        </div>
                        <div class="text-[9.5px] text-dark-muted">{{ __('Sapphire Night & Antique Gold') }}</div>
                    </div>
                </div>
                <template x-if="themeColor === 'navy'">
                    <span class="text-blue-400 text-xs font-bold">&#10003;</span>
                </template>
            </button>
        </div>
    </div>
</div>
