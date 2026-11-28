@extends('admin.layouts.admin', ['title' => 'Edit Showcase Section'])

@section('content')
<div x-data="{
    activeTab: 'en'
}" class="max-w-4xl mx-auto space-y-6">

    <!-- Header & Navigation -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Merchandising</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Edit Showcase Section</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Update titles, Tamil translations, order and visibility for '{{ $section->title }}'.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.promo-sections.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gold-500/20 text-xs text-dark-muted hover:text-white hover:border-gold-500/40 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Showcase Sections</span>
            </a>
            <form action="{{ route('admin.promo-sections.destroy', $section->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this showcase section?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-500/30 text-xs text-red-400 hover:text-red-300 hover:bg-red-500/10 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Delete</span>
                </button>
            </form>
        </div>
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

    <form method="POST" action="{{ route('admin.promo-sections.update', $section->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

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
                           value="{{ old('title', $section->title) }}" 
                           required 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Subtitle / Tagline (English)
                    </label>
                    <input type="text" 
                           name="subtitle" 
                           value="{{ old('subtitle', $section->subtitle) }}" 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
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
                           value="{{ old('title_ta', $section->title_ta) }}" 
                           placeholder="எ.கா. பாரம்பரிய மரச்செக்கு எண்ணெய் வகைகள்" 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-tamil focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Subtitle / Tagline (தமிழ்)
                    </label>
                    <input type="text" 
                           name="subtitle_ta" 
                           value="{{ old('subtitle_ta', $section->subtitle_ta) }}" 
                           placeholder="எ.கா. தூய வாகை மரச்செக்கில் பிழியப்பட்ட ஆரோக்கியமான சமையல் எண்ணெய்." 
                           class="w-full px-4 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-tamil focus:outline-none focus:border-gold-400 focus:ring-1 focus:ring-gold-400">
                </div>
            </div>
        </div>

        <!-- 2. Display & Configuration Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-5">
            <div class="border-b border-gold-500/20 pb-3">
                <h2 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">2. Display Settings & Placement</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                <!-- Section Type -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Section Type / Behavior <span class="text-red-400">*</span>
                    </label>
                    <select name="type" class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400">
                        <option value="featured" {{ old('type', $section->type) == 'featured' ? 'selected' : '' }}>Featured Collection (பிரத்யேக தொகுப்பு)</option>
                        <option value="best_sellers" {{ old('type', $section->type) == 'best_sellers' ? 'selected' : '' }}>Best Selling Harvests (அதிகம் விற்பனையாகும் தயாரிப்புகள்)</option>
                        <option value="new_arrivals" {{ old('type', $section->type) == 'new_arrivals' ? 'selected' : '' }}>New Season Harvests (புதிய வரவுகள்)</option>
                        <option value="offers" {{ old('type', $section->type) == 'offers' ? 'selected' : '' }}>Seasonal Special Offers & Coupons (சிறப்பு சலுகைகள்)</option>
                        <option value="custom" {{ old('type', $section->type) == 'custom' ? 'selected' : '' }}>Custom Showcase Grid (தனிப்பயன் காட்சிப் பிரிவு)</option>
                    </select>
                </div>

                <!-- Slug / Identifier -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Slug / URL Identifier
                    </label>
                    <input type="text" 
                           name="slug" 
                           value="{{ old('slug', $section->slug) }}" 
                           class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-mono focus:outline-none focus:border-gold-400">
                </div>

                <!-- Display Sort Order -->
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Display Order
                    </label>
                    <input type="number" 
                           name="sort_order" 
                           value="{{ old('sort_order', $section->sort_order) }}" 
                           min="0" 
                           class="w-full px-3 py-2.5 rounded-lg bg-surface border border-gold-500/30 text-white text-xs font-mono focus:outline-none focus:border-gold-400">
                </div>

                <!-- Visibility Toggle -->
                <div class="flex items-center gap-3 pt-6">
                    <input type="checkbox" 
                           name="is_active" 
                           id="is_active" 
                           value="1" 
                           {{ old('is_active', $section->is_active) ? 'checked' : '' }} 
                           class="w-4 h-4 rounded border-gold-500/30 text-gold-500 bg-surface focus:ring-gold-500">
                    <div>
                        <label for="is_active" class="text-xs text-white font-medium cursor-pointer block">
                            Visible on Storefront (முகப்பில் காட்டவும்)
                        </label>
                        <span class="text-[10px] text-dark-muted">Check to display this section to visitors on the storefront home page.</span>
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
                <span>Update Showcase Section</span>
            </button>
        </div>

    </form>

</div>
@endsection