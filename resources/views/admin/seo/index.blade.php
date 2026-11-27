@extends('admin.layouts.admin', ['title' => 'Search Engine Optimization'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">SEO & Metadata</span>
            <h1 class="text-xl font-heading font-bold gold-gradient-text">Search Engine Optimization</h1>
        </div>
        <p class="text-xs text-dark-muted mt-1">Configure global search title defaults, meta descriptions, Open Graph previews, and web crawler directives.</p>
    </div>

    <!-- Quick Status / Links Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="glass-card p-4 rounded-xl border border-gold-500/20 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-dark-text block">Live Dynamic Sitemap</span>
                <span class="text-[11px] text-dark-muted font-mono">{{ url('/sitemap.xml') }}</span>
            </div>
            <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn-gold px-3 py-1.5 rounded-lg text-xs font-semibold shadow-gold-sm">View XML</a>
        </div>
        <div class="glass-card p-4 rounded-xl border border-gold-500/20 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-dark-text block">Robots Directives</span>
                <span class="text-[11px] text-dark-muted font-mono">{{ url('/robots.txt') }}</span>
            </div>
            <a href="{{ url('/robots.txt') }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-gold-500/30 text-gold-300 hover:bg-gold-500/10 text-xs font-semibold">View Robots.txt</a>
        </div>
    </div>

    <!-- Global SEO Form -->
    <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm">
        <form action="{{ route('admin.seo.update') }}" method="POST" class="space-y-5 text-xs">
            @csrf

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Home Page Default Meta Title *</label>
                <input type="text" name="home_title" value="{{ old('home_title', $seo['home_title']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                <span class="text-[10px] text-dark-muted mt-1 block">Ideal length: 50-60 characters.</span>
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Home Page Default Meta Description *</label>
                <textarea name="home_description" rows="3" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none resize-none leading-relaxed">{{ old('home_description', $seo['home_description']) }}</textarea>
                <span class="text-[10px] text-dark-muted mt-1 block">Ideal length: 150-160 characters.</span>
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Global Meta Keywords (comma-separated)</label>
                <input type="text" name="keywords" value="{{ old('keywords', $seo['keywords']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Robots.txt Content Directives</label>
                <textarea name="robots_content" rows="6" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-3.5 text-dark-text font-mono text-xs focus:border-gold-400 focus:outline-none leading-relaxed">{{ old('robots_content', $seo['robots_content']) }}</textarea>
                <span class="text-[10px] text-dark-muted mt-1 block">Instructs Googlebot and search crawlers which paths are allowed or disallowed.</span>
            </div>

            <div class="flex items-center justify-end pt-3 border-t border-gold-500/15">
                <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl font-bold shadow-gold-sm">
                    Save SEO Directives
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
