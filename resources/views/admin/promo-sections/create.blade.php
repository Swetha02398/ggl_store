@extends('admin.layouts.admin', ['title' => 'Add Showcase Section'])

@section('content')
<div x-data="{
    activeTab: 'en',
    title: '',
    slug: '',
    autoSlug: true,
    generateSlug() {
        if (this.autoSlug) {
            this.slug = this.title.toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .trim()
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }
    }
}" class="max-w-4xl mx-auto space-y-6">

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Merchandising</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Add Showcase Section</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Configure a new promotional showcase section or highlight grid for your storefront home page.</p>
        </div>
        <a href="{{ route('admin.promo-sections.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gold-500/20 text-xs text-dark-muted hover:text-white hover:border-gold-500/40 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to Showcase Sections</span>
        </a>
    </div>

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
            <div class="font-bold uppercase tracking-wider">Please fix the following errors:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.promo-sections.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Bilingual Titles & Content Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-5">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <div>
                    <h2 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">1. Section Titles & Copy</h2>
                    <p class="text-[11px] text-dark-muted mt-0.5">Define headline and supporting tagline in English and Tamil.</p>
                </div>
                
                <!-- Language Switcher Tabs -->
                <div class="flex items-center gap-1 bg-surface-elevated p-1 rounded-lg border border-gold-500/20">
                    <button type="button" @click="activeTab = 'en'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition"
                            :class="activeTab === 'en' ? 'bg-gold-500 text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                        English
                    </button>
                    <button type="button" @click="activeTab = 'ta'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition flex items-center gap-1"
                            :class="activeTab === 'ta' ? 'bg-gold-500 text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                        <span>தமிழ் (Tamil)</span>
                        <span class="text-[9px] px-1 rounded bg-leaf-500/20 text-leaf-300">_ta</span>
                    </button>
                </div>
            </div>

            <!-- English Fields -->
            <div x-show="activeTab === 'en'" class="space-y-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Section Title (English) <span class="text-red-400">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           x-model="title" 
                           @input="generateSlug()"
                           value="{{ old('title') }}" 
                           required 
                           placeholder="e.g. Traditional Wood Pressed Oils, Heritage Rice Collection" 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">This title will be displayed prominently above the product grid on the storefront home page.</p>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Subtitle / Tagline (English)
                    </label>
                    <input type="text" 
                           name="subtitle" 
                           value="{{ old('subtitle') }}" 
                           placeholder="e.g. Pure cold-pressed oils made using traditional vagai wood chekku." 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">Optional tagline shown below the title for additional context.</p>
                </div>
            </div>

            <!-- Tamil Fields -->
            <div x-show="activeTab === 'ta'" style="display: none;" class="space-y-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Section Title (தமிழ்)
                    </label>
                    <input type="text" 
                           name="title_ta" 
                           value="{{ old('title_ta') }}" 
                           placeholder="எ.கா. பாரம்பரிய மரச்செக்கு எண்ணெய் வகைகள்" 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-tamil focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">தமிழ் மொழி மாற்றத்தில் முகப்பில் காட்டப்படும் பிரிவுத் தலைப்பு.</p>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Subtitle / Tagline (தமிழ்)
                    </label>
                    <input type="text" 
                           name="subtitle_ta" 
                           value="{{ old('subtitle_ta') }}" 
                           placeholder="எ.கா. தூய வாகை மரச்செக்கில் பிழியப்பட்ட ஆரோக்கியமான சமையல் எண்ணெய்." 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-tamil focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">தமிழ் மொழி மாற்றத்தில் காட்டப்படும் விளக்கக் குறிப்பு அல்லது உபதலைப்பு.</p>
                </div>
            </div>
        </div>

        <!-- 2. Display & Configuration Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-5">
            <div class="border-b border-gold-500/20 pb-3">
                <h2 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">2. Display Settings & Placement</h2>
                <p class="text-[11px] text-dark-muted mt-0.5">Control where this showcase appears, its identifier slug, and storefront visibility.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                <!-- Section Type -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Section Type / Behavior <span class="text-red-400">*</span>
                    </label>
                    <select name="type" class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400">
                        <option value="featured" {{ old('type') == 'featured' ? 'selected' : '' }}>Featured Collection (பிரத்யேக தொகுப்பு)</option>
                        <option value="best_sellers" {{ old('type') == 'best_sellers' ? 'selected' : '' }}>Best Selling Harvests (அதிகம் விற்பனையாகும் தயாரிப்புகள்)</option>
                        <option value="new_arrivals" {{ old('type') == 'new_arrivals' ? 'selected' : '' }}>New Season Harvests (புதிய வரவுகள்)</option>
                        <option value="offers" {{ old('type') == 'offers' ? 'selected' : '' }}>Seasonal Special Offers & Coupons (சிறப்பு சலுகைகள்)</option>
                        <option value="custom" {{ old('type') == 'custom' ? 'selected' : '' }}>Custom Showcase Grid (தனிப்பயன் காட்சிப் பிரிவு)</option>
                    </select>
                    <p class="text-[10px] text-dark-muted mt-1">Select the collection type or custom showcase behavior.</p>
                </div>

                <!-- Slug / Identifier -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Slug / URL Identifier
                    </label>
                    <input type="text" 
                           name="slug" 
                           x-model="slug"
                           @focus="autoSlug = false"
                           value="{{ old('slug') }}" 
                           placeholder="auto-generated-slug" 
                           class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-mono focus:outline-none focus:border-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">Unique key for this section (e.g. <span class="font-mono text-gold-400">wood-pressed-oils</span>). Generated automatically if left empty.</p>
                </div>

                <!-- Display Sort Order -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Display Order
                    </label>
                    <input type="number" 
                           name="sort_order" 
                           value="{{ old('sort_order', $nextOrder) }}" 
                           min="0" 
                           class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-mono focus:outline-none focus:border-gold-400">
                    <p class="text-[10px] text-dark-muted mt-1">Lower numbers appear first on the storefront home page.</p>
                </div>

                <!-- Visibility Toggle -->
                <div class="flex items-center gap-3 pt-6">
                    <input type="checkbox" 
                           name="is_active" 
                           id="is_active" 
                           value="1" 
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }} 
                           class="w-4 h-4 rounded border-gold-500/30 text-gold-500 bg-surface focus:ring-gold-500">
                    <div>
                        <label for="is_active" class="text-xs text-white font-medium cursor-pointer block">
                            Visible on Storefront (முகப்பில் காட்டவும்)
                        </label>
                        <span class="text-[10px] text-dark-muted">Uncheck if you want to save this showcase section as a draft without displaying it immediately.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit & Actions Strip -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.promo-sections.index') }}" class="px-4 py-2.5 rounded-xl border border-gold-500/20 text-xs font-medium text-dark-muted hover:text-white hover:bg-surface transition">
                Cancel
            </a>
            <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-2 shadow-gold hover:scale-[1.02] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Save Showcase Section</span>
            </button>
        </div>

    </form>

</div>
@endsection