@extends('admin.layouts.admin', ['title' => 'Promotional Sections & Video'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Merchandising</span>
            <h1 class="text-xl font-heading font-bold gold-gradient-text">Promotional Sections & Video</h1>
        </div>
        <p class="text-xs text-dark-muted mt-1">Control which showcase grids appear on the storefront home page and update your brand video.</p>
    </div>

    <!-- Promotional Sections Table & Controls -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden p-6 space-y-4">
        <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">Home Page Showcase Sections</h2>

        <div class="space-y-4">
            @foreach($sections as $section)
                <div class="glass-card p-4 rounded-xl border border-gold-500/15 bg-surface-elevated/40">
                    <form action="{{ route('admin.promo-sections.update', $section->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center text-xs">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-3">
                            <label class="text-[10px] text-dark-muted block uppercase font-mono">Section Title</label>
                            <input type="text" name="title" value="{{ $section->title }}" required class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text font-semibold focus:border-gold-400 focus:outline-none">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="text-[10px] text-dark-muted block uppercase font-mono">Subtitle / Tagline</label>
                            <input type="text" name="subtitle" value="{{ $section->subtitle }}" class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="text-[10px] text-dark-muted block uppercase font-mono">Order</label>
                            <input type="number" name="sort_order" value="{{ $section->sort_order }}" class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                        <div class="sm:col-span-2 flex items-center gap-2 pt-3">
                            <input type="checkbox" name="is_active" id="sec_{{ $section->id }}" value="1" {{ $section->is_active ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface focus:ring-gold-500">
                            <label for="sec_{{ $section->id }}" class="text-dark-text cursor-pointer">Visible</label>
                        </div>
                        <div class="sm:col-span-1 pt-3 text-right">
                            <button type="submit" class="btn-gold px-3 py-1.5 rounded-lg text-xs font-semibold shadow-gold-sm">Save</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Promotional Brand Video Section Settings -->
    <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
        <div class="flex items-center justify-between border-b border-gold-500/15 pb-2">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Promotional Video Section</h2>
            <span class="text-[11px] text-dark-muted">Renders in luxury gold glass frame with lazy-loading</span>
        </div>

        <form action="{{ route('admin.promo-sections.video') }}" method="POST" class="space-y-4 text-xs max-w-2xl">
            @csrf
            <div>
                <label class="block text-dark-muted mb-1 font-medium">Video Section Headline</label>
                <input type="text" name="promo_video_title" value="{{ $videoTitle }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Video Embed Link (YouTube / Vimeo / MP4 URL) *</label>
                <input type="url" name="promo_video_url" value="{{ $videoUrl }}" required placeholder="https://www.youtube.com/embed/..." class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                <p class="text-[10px] text-dark-muted mt-1">Supports responsive YouTube embed URLs or direct MP4 video paths.</p>
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold shadow-gold-sm">
                    Save Video Settings
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
