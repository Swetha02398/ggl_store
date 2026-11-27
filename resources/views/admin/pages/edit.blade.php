@extends('admin.layouts.admin', ['title' => 'Edit ' . $page->title])

@section('content')
<div class="space-y-6">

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
    </div>

    <!-- Edit Form -->
    <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm">
        <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Page Title *</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">SEO Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" placeholder="Optional custom title for search engines" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">SEO Meta Description</label>
                <textarea name="meta_description" rows="2" placeholder="Brief 150-160 character description for search results" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none">{{ old('meta_description', $page->meta_description) }}</textarea>
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Page Body Content (HTML supported) *</label>
                <textarea name="content" rows="15" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-4 text-dark-text font-mono text-xs focus:border-gold-400 focus:outline-none leading-relaxed">{{ old('content', $page->content) }}</textarea>
                <p class="text-[10px] text-dark-muted mt-1">Supports standard HTML tags (`&lt;h2&gt;`, `&lt;h3&gt;`, `&lt;p&gt;`, `&lt;ul&gt;`, `&lt;li&gt;`, `&lt;strong&gt;`).</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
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
