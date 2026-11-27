@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'error' => null,
])

<div class="w-full">
    @if ($label)
        <label for="{{ $name }}" class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
            {{ $label }}
            @if ($required)
                <span class="text-red-400">*</span>
            @endif
        </label>
    @endif

    <div class="relative" @if($type === 'password') x-data="{ show: false }" @endif>
        <input 
            @if($type === 'password')
                :type="show ? 'text' : 'password'"
            @endif
            type="{{ $type }}" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            value="{{ old($name, $value) }}" 
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge([
                'class' => 'w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border ' . 
                           ($error ? 'border-red-500/80 focus:border-red-500' : 'border-gold-500/30 focus:border-gold-400') . 
                           ' text-dark-text placeholder-dark-muted/60 text-sm focus:outline-none focus:ring-1 focus:ring-gold-400/50 backdrop-blur-md transition-all' .
                           ($type === 'password' ? ' pr-11' : '')
            ]) }}
        />

        @if($type === 'password')
            <button 
                type="button" 
                @click="show = !show" 
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-dark-muted hover:text-gold-400 transition-colors focus:outline-none cursor-pointer"
                tabindex="-1"
                aria-label="Toggle password visibility"
                title="Toggle password visibility"
            >
                <!-- Eye Open (when password is encrypted/hidden) -->
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <!-- Eye Off / Slashed (when password is clear/visible) -->
                <svg x-show="show" x-cloak class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
        @endif
    </div>

    @if ($error)
        <p class="mt-1 text-xs text-red-400 font-medium">{{ $error }}</p>
    @endif
</div>
