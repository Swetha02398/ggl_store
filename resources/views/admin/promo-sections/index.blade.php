@extends('admin.layouts.admin', ['title' => 'Promotional Sections & Video'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Merchandising</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Promotional Sections & Video</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Control which showcase grids appear on the storefront home page and update your brand video.</p>
        </div>

        <a href="{{ route('admin.promo-sections.create') }}" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-semibold uppercase tracking-wider flex items-center gap-2 shadow-gold-sm hover:scale-[1.02] transition-all shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Add Showcase Section</span>
        </a>
    </div>

    <!-- Promotional Sections Table & Controls -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-gold-500/15 pb-2">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider">Home Page Showcase Sections</h2>
            <span class="text-[11px] font-mono text-gold-400/80">{{ $sections->count() }} Sections Configured</span>
        </div>

        <div class="space-y-4">
            @forelse($sections as $section)
                <div class="glass-card p-4 rounded-xl border border-gold-500/15 bg-surface-elevated/40 hover:border-gold-500/30 transition">
                    <form action="{{ route('admin.promo-sections.update', $section->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center text-xs">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-4">
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[10px] text-dark-muted uppercase font-mono">Section Title</label>
                                @if(!empty($section->type))
                                    <span class="text-[9px] px-1.5 py-0.2 rounded bg-gold-500/10 text-gold-400/90 font-mono">{{ $section->type }}</span>
                                @endif
                            </div>
                            <input type="text" name="title" value="{{ $section->title }}" required class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text font-semibold focus:border-gold-400 focus:outline-none">
                            @if(!empty($section->title_ta))
                                <span class="text-[10px] text-leaf-400 font-tamil block mt-0.5 truncate" title="{{ $section->title_ta }}">{{ $section->title_ta }}</span>
                            @endif
                        </div>
                        <div class="sm:col-span-4">
                            <label class="text-[10px] text-dark-muted block uppercase font-mono mb-1">Subtitle / Tagline</label>
                            <input type="text" name="subtitle" value="{{ $section->subtitle }}" class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text focus:border-gold-400 focus:outline-none">
                            @if(!empty($section->subtitle_ta))
                                <span class="text-[10px] text-leaf-400/80 font-tamil block mt-0.5 truncate" title="{{ $section->subtitle_ta }}">{{ $section->subtitle_ta }}</span>
                            @endif
                        </div>
                        <div class="sm:col-span-1">
                            <label class="text-[10px] text-dark-muted block uppercase font-mono mb-1">Order</label>
                            <input type="number" name="sort_order" value="{{ $section->sort_order }}" class="w-full bg-surface border border-gold-500/30 rounded-lg px-2.5 py-1.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                        <div class="sm:col-span-1 flex items-center gap-1.5 pt-3">
                            <input type="checkbox" name="is_active" id="sec_{{ $section->id }}" value="1" {{ $section->is_active ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface focus:ring-gold-500">
                            <label for="sec_{{ $section->id }}" class="text-dark-text cursor-pointer text-xs">Visible</label>
                        </div>
                        <div class="sm:col-span-2 pt-3 flex items-center justify-end gap-1.5">
                            <button type="submit" class="btn-gold px-3 py-1.5 rounded-lg text-xs font-semibold shadow-gold-sm" title="Quick Save changes">Save</button>
                            <a href="{{ route('admin.promo-sections.edit', $section->id) }}" class="p-1.5 rounded-lg border border-gold-500/20 text-gold-400 hover:text-gold-300 hover:bg-gold-500/10 transition" title="Full Edit & Tamil Translations">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button type="button" onclick="if(confirm('Delete section \'{{ addslashes($section->title) }}\'?')) { document.getElementById('delete-section-{{ $section->id }}').submit(); }" class="p-1.5 rounded-lg border border-red-500/20 text-red-400 hover:text-red-300 hover:bg-red-500/10 transition" title="Delete Section">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </form>
                    <form id="delete-section-{{ $section->id }}" action="{{ route('admin.promo-sections.destroy', $section->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-dark-muted text-xs glass-card rounded-xl border border-gold-500/10">
                    No showcase sections configured yet. Click "Add Showcase Section" above to create one.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
