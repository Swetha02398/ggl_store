@extends('admin.layouts.admin', ['title' => 'Edit ' . $page->title])

@section('content')
<div x-data="{ langTab: 'en' }" class="space-y-6">

    <!-- Top Navigation -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.pages.index') }}" class="text-xs text-dark-muted hover:text-gold-400 font-mono">&larr; Back to Pages</a>
                <span class="text-dark-muted">/</span>
                <span class="text-xs font-mono text-gold-400 font-bold">{{ $page->slug }}</span>
            </div>
            <h1 class="text-xl font-heading font-bold gold-gradient-text mt-1">Edit Content: {{ $page->title }}</h1>
        </div>

        <!-- Language Switcher Tabs -->
        <div class="flex items-center gap-1.5 bg-dark-surface p-1 rounded-lg border border-gold-500/20">
            <button type="button" @click="langTab = 'en'" 
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition"
                    :class="langTab === 'en' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                English Content
            </button>
            <button type="button" @click="langTab = 'ta'" 
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5"
                    :class="langTab === 'ta' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                <span>தமிழ் (Tamil)</span>
                @if(empty($page->title_ta) || empty($page->content_ta))
                    <span class="text-[9px] px-1 rounded bg-amber-500/20 text-amber-300">Missing</span>
                @else
                    <span class="text-[9px] px-1 rounded bg-leaf-500/20 text-leaf-300">✓</span>
                @endif
            </button>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm">
        <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <!-- English Fields -->
            <div x-show="langTab === 'en'" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Page Title (English) *</label>
                        <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">SEO Meta Title (English)</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Optional custom title for search engines" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-dark-muted mb-1 font-medium">SEO Meta Description</label>
                    <textarea name="meta_description" rows="2" placeholder="Brief 150-160 character description for search results" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Page Body Content in English (HTML supported) *</label>
                    <textarea name="content" rows="14" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-4 text-dark-text font-mono text-xs focus:border-gold-400 focus:outline-none leading-relaxed">{{ old('content', $page->content) }}</textarea>
                    <p class="text-[10px] text-dark-muted mt-1">Supports standard HTML tags (`&lt;h2&gt;`, `&lt;h3&gt;`, `&lt;p&gt;`, `&lt;ul&gt;`, `&lt;li&gt;`, `&lt;strong&gt;`).</p>
                </div>
            </div>

            <!-- Tamil Fields -->
            <div x-show="langTab === 'ta'" class="space-y-4" style="display: none;">
                <div class="p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-xs text-leaf-300">
                    Tamil content is rendered on the storefront when the user switches to தமிழ். If left blank, English text is used as fallback.
                </div>

                <div>
                    <label class="block text-dark-muted mb-1 font-medium">பக்கத்தின் தலைப்பு (Page Title in Tamil)</label>
                    <input type="text" name="title_ta" value="{{ old('title_ta', $page->title_ta) }}" placeholder="எ.கா. எங்களைப் பற்றி" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>

                <div>
                    <label class="block text-dark-muted mb-1 font-medium">பக்கத்தின் முழு உள்ளடக்கம் (Tamil Content - HTML supported)</label>
                    <textarea name="content_ta" rows="14" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-4 text-dark-text font-mono text-xs focus:border-gold-400 focus:outline-none leading-relaxed" placeholder="பக்கத்தின் தமிழ் உள்ளடக்கம்...">{{ old('content_ta', $page->content_ta) }}</textarea>
                    <p class="text-[10px] text-dark-muted mt-1">HTML குறிச்சொற்களை (`&lt;h2&gt;`, `&lt;p&gt;`, `&lt;strong&gt;`) பயன்படுத்தலாம்.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2 border-t border-gold-500/15">
                <input type="checkbox" name="is_active" id="page_active" value="1" {{ $page->is_active ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                <label for="page_active" class="text-dark-text cursor-pointer">Page Published & Active</label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gold-500/15">
                <a href="{{ route('admin.pages.index') }}" class="px-5 py-2.5 rounded-xl border border-gold-500/20 text-dark-muted hover:text-dark-text">Cancel</a>
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl font-bold shadow-gold-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
