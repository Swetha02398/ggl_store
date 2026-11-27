@extends('admin.layouts.admin', ['title' => 'CMS Pages Management'])

@section('content')
<div class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Content</span>
            <h1 class="text-xl font-heading font-bold gold-gradient-text">CMS & Legal Pages</h1>
        </div>
        <p class="text-xs text-dark-muted mt-1">Manage static pages like About Us, Privacy Policy, Terms & Conditions, and Shipping policies.</p>
    </div>

    <!-- Pages Grid / List -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($pages as $page)
            <div class="glass-card rounded-2xl border border-gold-500/20 p-5 shadow-gold-sm flex flex-col justify-between hover:border-gold-500/40 transition">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-mono text-gold-400 bg-gold-500/10 border border-gold-500/20">/{{ $page->slug }}</span>
                        @if($page->is_active)
                            <span class="text-[10px] font-semibold text-green-400">&bull; Published</span>
                        @else
                            <span class="text-[10px] font-semibold text-red-400">&bull; Draft</span>
                        @endif
                    </div>
                    <h3 class="font-heading font-bold text-dark-text text-base mb-1">{{ $page->title }}</h3>
                    <p class="text-xs text-dark-muted line-clamp-2">{{ strip_tags($page->content) }}</p>
                </div>

                <div class="mt-4 pt-4 border-t border-gold-500/15 flex items-center justify-between">
                    <a href="{{ url('/' . $page->slug) }}" target="_blank" class="text-xs text-dark-muted hover:text-gold-400 inline-flex items-center gap-1">
                        <span>View Live</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn-gold px-4 py-1.5 rounded-xl text-xs font-semibold shadow-gold-sm flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit Content</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
