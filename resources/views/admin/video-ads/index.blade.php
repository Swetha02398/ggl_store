@extends('admin.layouts.admin', ['title' => 'Video & GIF Ads Management'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
    previewModal: false,
    viewModal: false,
    viewAd: null,
    openView(ad) {
        this.viewAd = ad;
        this.viewModal = true;
    },
    activeAd: {
        id: null,
        title: '',
        title_ta: '',
        subtitle: '',
        subtitle_ta: '',
        badge_text: '',
        badge_text_ta: '',
        media_type: 'video',
        media_url: '',
        poster_url: '',
        external_url: '',
        button_text: 'Shop Now',
        button_text_ta: 'இப்போதே வாங்குங்கள்',
        button_link: '/products',
        placement: 'home_featured',
        is_muted: 1,
        is_loop: 1,
        is_autoplay: 1,
        sort_order: 0,
        is_active: 1
    },
    previewAd: null,
    openEdit(ad) {
        this.activeAd = {
            id: ad.id,
            title: ad.title || '',
            title_ta: ad.title_ta || '',
            subtitle: ad.subtitle || '',
            subtitle_ta: ad.subtitle_ta || '',
            badge_text: ad.badge_text || '',
            badge_text_ta: ad.badge_text_ta || '',
            media_type: ad.media_type || (ad.is_gif ? 'gif' : 'video'),
            media_url: ad.media_url || '',
            poster_url: ad.poster_url || '',
            external_url: ad.external_url || '',
            button_text: ad.button_text || 'Shop Now',
            button_text_ta: ad.button_text_ta || 'இப்போதே வாங்குங்கள்',
            button_link: ad.button_link || '/products',
            placement: ad.placement || 'home_featured',
            is_muted: ad.is_muted ? 1 : 0,
            is_loop: ad.is_loop ? 1 : 0,
            is_autoplay: ad.is_autoplay ? 1 : 0,
            sort_order: ad.sort_order ?? 0,
            is_active: ad.is_active ? 1 : 0
        };
        this.editModal = true;
    },
    openPreview(ad) {
        this.previewAd = ad;
        this.previewModal = true;
    }
}" class="space-y-6">

    <!-- Top Header & Stats -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Storefront & Brand</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Video &amp; GIF Ads</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Upload high-converting Video advertisements and animated GIF banners displayed on the storefront.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Video / GIF Ad</span>
            </button>
        </div>
    </div>

    <!-- Quick Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <div class="text-[10px] font-mono uppercase tracking-wider text-[#5C6658] font-semibold">Total Ads</div>
            <div class="text-2xl font-bold font-heading text-[#174D35] mt-1">{{ $counts['total'] }}</div>
        </div>
        <div class="glass-card p-4 rounded-xl border border-emerald-200 bg-white">
            <div class="text-[10px] font-mono uppercase tracking-wider text-emerald-700 font-semibold">Active Live Ads</div>
            <div class="text-2xl font-bold font-heading text-emerald-800 mt-1">{{ $counts['active'] }}</div>
        </div>
        <div class="glass-card p-4 rounded-xl border border-[#E5D5A5] bg-white">
            <div class="text-[10px] font-mono uppercase tracking-wider text-[#9A6B15] font-semibold">Video Ads (MP4/WebM)</div>
            <div class="text-2xl font-bold font-heading text-[#174D35] mt-1">{{ $counts['video'] }}</div>
        </div>
        <div class="glass-card p-4 rounded-xl border border-purple-200 bg-white">
            <div class="text-[10px] font-mono uppercase tracking-wider text-purple-700 font-semibold">Animated GIF Ads</div>
            <div class="text-2xl font-bold font-heading text-purple-800 mt-1">{{ $counts['gif'] }}</div>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.video-ads.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="sm:col-span-2 lg:col-span-2 relative">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search ads by title, badge..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>

            <div>
                <select name="type" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Formats</option>
                    <option value="video" {{ request('type') === 'video' ? 'selected' : '' }}>Video Ads</option>
                    <option value="gif" {{ request('type') === 'gif' ? 'selected' : '' }}>GIF Ads</option>
                </select>
            </div>

            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition text-center">Filter</button>
                <a href="{{ route('admin.video-ads.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Ads Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th class="w-14 text-center">Order</th>
                        <th class="w-28">Ad Media</th>
                        <th>Headline &amp; Details</th>
                        <th>Type &amp; Placement</th>
                        <th>Call to Action</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videoAds as $ad)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ $loop->iteration }}
                            </td>
                            <td class="p-3.5 text-center font-mono font-bold text-gold-400">
                                #{{ $ad->sort_order }}
                            </td>
                            <td class="p-3.5">
                                <div class="relative w-24 h-14 rounded-lg overflow-hidden border border-gold-500/30 bg-surface shadow-sm group cursor-pointer"
                                     @click="openPreview({{ json_encode($ad) }})">
                                    @if($ad->is_gif && $ad->media_url)
                                        <img src="{{ $ad->media_url }}" alt="{{ $ad->title }}" class="w-full h-full object-cover">
                                        <span class="absolute bottom-1 right-1 bg-purple-900/90 text-purple-200 text-[8px] font-mono px-1 rounded uppercase font-bold tracking-wider">GIF</span>
                                    @elseif($ad->media_url)
                                        <video src="{{ $ad->media_url }}" class="w-full h-full object-cover" muted loop playsinline></video>
                                        <span class="absolute bottom-1 right-1 bg-gold-900/90 text-gold-300 text-[8px] font-mono px-1 rounded uppercase font-bold tracking-wider">Video</span>
                                    @elseif($ad->is_external_embed)
                                        <div class="w-full h-full bg-black/80 flex items-center justify-center text-red-400">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                                        </div>
                                    @else
                                        <div class="w-full h-full bg-surface border border-gold-500/10 flex items-center justify-center text-[9px] text-dark-muted font-mono">No Media</div>
                                    @endif
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                                        <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3.5">
                                @if($ad->badge_text)
                                    <span class="inline-block px-2 py-0.5 rounded text-[9px] uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/20 mb-1 font-mono font-bold">{{ $ad->badge_text }}</span>
                                @endif
                                <h3 class="font-bold text-[#174D35] text-xs leading-snug">{{ $ad->title }}</h3>
                                @if($ad->title_ta)
                                    <p class="text-[11px] text-[#B28A36]">{{ $ad->title_ta }}</p>
                                @endif
                                @if($ad->subtitle)
                                    <p class="text-[11px] text-[#5C6658] line-clamp-1 mt-0.5">{{ $ad->subtitle }}</p>
                                @endif
                            </td>
                            <td class="p-3.5">
                                <div class="flex flex-col gap-1 items-start">
                                    @if($ad->is_gif)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-purple-500/15 text-purple-300 border border-purple-500/30">GIF Animated</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-gold-500/15 text-gold-300 border border-gold-500/30">Video Player</span>
                                    @endif

                                    @if($ad->placement === 'home_featured')
                                        <span class="text-[10px] text-dark-muted flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gold-400"></span> Home Featured Ad
                                        </span>
                                    @elseif($ad->placement === 'floating_corner')
                                        <span class="text-[10px] text-blue-400 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span> Floating Corner PiP
                                        </span>
                                    @else
                                        <span class="text-[10px] text-emerald-400 flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Both Placements
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-3.5">
                                @if($ad->button_text)
                                    <div class="font-semibold text-[#174D35] text-[11px]">{{ $ad->button_text }}</div>
                                @endif
                                @if($ad->button_link)
                                    <a href="{{ $ad->button_link }}" target="_blank" class="text-[10px] text-gold-400 hover:underline line-clamp-1">
                                        {{ $ad->button_link }}
                                    </a>
                                @endif
                            </td>
                            <td class="p-3.5 text-center">
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.video-ads.toggle', $ad->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $ad->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $ad->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="p-3.5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="openView({{ json_encode($ad) }})" class="p-1.5 rounded-lg text-[#174D35] hover:text-[#376B48] hover:bg-[#EEF3ED] border border-transparent hover:border-[#E5D5A5] transition cursor-pointer" title="View Ad Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button @click="openEdit({{ json_encode($ad) }})" 
                                            class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition cursor-pointer" title="Edit Ad">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form method="POST" action="{{ route('admin.video-ads.destroy', $ad->id) }}" onsubmit="return confirm('Are you sure you want to delete this ad? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded text-red-400 hover:text-red-300 hover:bg-red-500/10 transition" title="Delete Ad">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 text-gold-500/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <p class="font-medium text-xs">No video or GIF ads found.</p>
                                    <button @click="createModal = true" class="btn-gold px-3 py-1.5 text-xs font-semibold rounded-lg mt-2">Create First Ad</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CREATE MODAL -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="glass-card w-full max-w-2xl rounded-2xl border border-gold-500/30 p-6 shadow-2xl bg-black relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-gold-500/20 mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-gold-400 animate-pulse"></span>
                    <h2 class="font-heading text-lg font-bold gold-gradient-text">Create Video / GIF Ad</h2>
                </div>
                <button @click="createModal = false" class="text-dark-muted hover:text-white">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.video-ads.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Ad Media Type Switcher -->
                <div class="p-3 rounded-xl bg-surface-elevated/60 border border-gold-500/20">
                    <label class="block text-[11px] font-mono text-gold-400 uppercase tracking-wider mb-2">Select Ad Format *</label>
                    <div class="grid grid-cols-2 gap-3" x-data="{ selectedType: 'video' }">
                        <label class="cursor-pointer flex items-center gap-3 p-3 rounded-xl border transition"
                               :class="selectedType === 'video' ? 'bg-gold-500/15 border-gold-500/50 text-gold-300' : 'border-gold-500/20 text-dark-muted hover:border-gold-500/30'">
                            <input type="radio" name="media_type" value="video" x-model="selectedType" class="text-gold-500 focus:ring-0">
                            <div>
                                <div class="font-bold text-xs">Video Ad</div>
                                <div class="text-[10px] text-dark-muted">MP4, WebM, MOV, or Video link</div>
                            </div>
                        </label>
                        <label class="cursor-pointer flex items-center gap-3 p-3 rounded-xl border transition"
                               :class="selectedType === 'gif' ? 'bg-purple-500/15 border-purple-500/50 text-purple-300' : 'border-gold-500/20 text-dark-muted hover:border-purple-500/30'">
                            <input type="radio" name="media_type" value="gif" x-model="selectedType" class="text-purple-500 focus:ring-0">
                            <div>
                                <div class="font-bold text-xs">Animated GIF Ad</div>
                                <div class="text-[10px] text-dark-muted">Lightweight loop animated GIF</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Title & Translation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Headline / Title (EN) *</label>
                        <input type="text" name="title" required placeholder="e.g. Pure Wood Pressed Sesame Oil" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Headline / Title (தமிழ்)</label>
                        <input type="text" name="title_ta" placeholder="எ.கா. தூய மரச்செக்கு நல்லெண்ணெய்" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                </div>

                <!-- Subtitle / Caption -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Subtitle / Ad Message (EN)</label>
                        <textarea name="subtitle" rows="2" placeholder="e.g. Crafted traditionally in Pudukkottai with no preservatives." 
                                  class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Subtitle / Ad Message (தமிழ்)</label>
                        <textarea name="subtitle_ta" rows="2" placeholder="எ.கா. புதுக்கோட்டையில் பாரம்பரிய முறைப்படி தயாரிக்கப்பட்டது." 
                                  class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50"></textarea>
                    </div>
                </div>

                <!-- Badge & Placement -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Badge Text (EN)</label>
                        <input type="text" name="badge_text" placeholder="e.g. Special Offer / 20% Off" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Badge Text (தமிழ்)</label>
                        <input type="text" name="badge_text_ta" placeholder="எ.கா. சிறப்பு சலுகை" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Display Placement *</label>
                        <select name="placement" class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                            <option value="home_featured" selected>Home Page - Featured Ad Section</option>
                            <option value="floating_corner">Storefront - Floating Corner Mini PiP</option>
                            <option value="both">Both (Featured Section & Floating Corner)</option>
                        </select>
                    </div>
                </div>

                <!-- Media Upload & External Link -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-surface-elevated/40 border border-gold-500/20">
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Upload Media File (.GIF, .MP4, .WebM)</label>
                        <input type="file" name="media_file" accept=".gif,video/mp4,video/webm,video/quicktime,video/ogg" 
                               class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30">
                        <p class="text-[10px] text-dark-muted mt-1">Accepts animated GIF, MP4, WebM (up to 100MB).</p>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">OR External Video URL</label>
                        <input type="text" name="external_url" placeholder="https://www.youtube.com/watch?v=... or .mp4 link" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                        <p class="text-[10px] text-dark-muted mt-1">Optional fallback if media is hosted externally.</p>
                    </div>
                </div>

                <!-- Video Poster (Thumbnail) -->
                <div>
                    <label class="block text-[11px] font-medium text-dark-text mb-1">Video Thumbnail / Poster Image (Optional for videos)</label>
                    <input type="file" name="poster_file" accept="image/*" 
                           class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface file:border file:border-gold-500/30 file:text-gold-300">
                </div>

                <!-- Button CTA & Link -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Button Text (EN)</label>
                        <input type="text" name="button_text" value="Shop Now" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Button Text (தமிழ்)</label>
                        <input type="text" name="button_text_ta" value="இப்போதே வாங்குங்கள்" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Target Link URL</label>
                        <input type="text" name="button_link" value="/products" placeholder="/products or /categories/..." 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                </div>

                <!-- Toggles: Muted, Autoplay, Loop, Sort Order & Active -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-gold-500/20 text-xs">
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_autoplay" value="1" checked class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Autoplay</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_muted" value="1" checked class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Muted (Required for auto)</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_loop" value="1" checked class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Loop</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-emerald-400 font-semibold">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-emerald-500/30 text-emerald-500 focus:ring-0">
                            <span>Active Status</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-dark-muted">Order:</span>
                        <input type="number" name="sort_order" value="0" class="w-16 bg-dark-bg border border-gold-500/20 rounded px-2 py-1 text-xs text-center text-white">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-xs text-dark-muted hover:text-white">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 text-xs font-semibold rounded-xl">Save &amp; Publish Ad</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="glass-card w-full max-w-2xl rounded-2xl border border-gold-500/30 p-6 shadow-2xl bg-black relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-gold-500/20 mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-gold-400"></span>
                    <h2 class="font-heading text-lg font-bold gold-gradient-text">Edit Video / GIF Ad</h2>
                </div>
                <button @click="editModal = false" class="text-dark-muted hover:text-white">&times;</button>
            </div>

            <form method="POST" :action="'{{ url('admin/video-ads') }}/' + activeAd.id" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Format Switcher -->
                <div class="p-3 rounded-xl bg-surface-elevated/60 border border-gold-500/20">
                    <label class="block text-[11px] font-mono text-gold-400 uppercase tracking-wider mb-2">Ad Format</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer flex items-center gap-3 p-3 rounded-xl border transition"
                               :class="activeAd.media_type === 'video' ? 'bg-gold-500/15 border-gold-500/50 text-gold-300' : 'border-gold-500/20 text-dark-muted hover:border-gold-500/30'">
                            <input type="radio" name="media_type" value="video" x-model="activeAd.media_type" class="text-gold-500 focus:ring-0">
                            <div>
                                <div class="font-bold text-xs">Video Ad</div>
                                <div class="text-[10px] text-dark-muted">MP4, WebM, MOV, or Video URL</div>
                            </div>
                        </label>
                        <label class="cursor-pointer flex items-center gap-3 p-3 rounded-xl border transition"
                               :class="activeAd.media_type === 'gif' ? 'bg-purple-500/15 border-purple-500/50 text-purple-300' : 'border-gold-500/20 text-dark-muted hover:border-purple-500/30'">
                            <input type="radio" name="media_type" value="gif" x-model="activeAd.media_type" class="text-purple-500 focus:ring-0">
                            <div>
                                <div class="font-bold text-xs">Animated GIF Ad</div>
                                <div class="text-[10px] text-dark-muted">Lightweight loop animated GIF</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Current Media Preview -->
                <template x-if="activeAd.media_url">
                    <div class="p-3 rounded-xl bg-black/60 border border-gold-500/20 flex items-center gap-4">
                        <div class="w-24 h-14 rounded-lg overflow-hidden border border-gold-500/30 bg-surface shrink-0">
                            <template x-if="activeAd.media_type === 'gif'">
                                <img :src="activeAd.media_url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="activeAd.media_type !== 'gif'">
                                <video :src="activeAd.media_url" class="w-full h-full object-cover" muted loop playsinline autoplay></video>
                            </template>
                        </div>
                        <div class="text-xs">
                            <span class="text-emerald-400 font-semibold">Current Media Loaded</span>
                            <p class="text-[11px] text-dark-muted mt-0.5 truncate max-w-sm" x-text="activeAd.media_url"></p>
                            <span class="text-[10px] text-gold-400/80">Upload a new file below only if you want to replace it.</span>
                        </div>
                    </div>
                </template>

                <!-- Title & Translation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Headline / Title (EN) *</label>
                        <input type="text" name="title" x-model="activeAd.title" required 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Headline / Title (தமிழ்)</label>
                        <input type="text" name="title_ta" x-model="activeAd.title_ta" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                </div>

                <!-- Subtitle / Caption -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Subtitle / Ad Message (EN)</label>
                        <textarea name="subtitle" x-model="activeAd.subtitle" rows="2" 
                                  class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50"></textarea>
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Subtitle / Ad Message (தமிழ்)</label>
                        <textarea name="subtitle_ta" x-model="activeAd.subtitle_ta" rows="2" 
                                  class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50"></textarea>
                    </div>
                </div>

                <!-- Badge & Placement -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Badge Text (EN)</label>
                        <input type="text" name="badge_text" x-model="activeAd.badge_text" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Badge Text (தமிழ்)</label>
                        <input type="text" name="badge_text_ta" x-model="activeAd.badge_text_ta" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Display Placement</label>
                        <select name="placement" x-model="activeAd.placement" class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                            <option value="home_featured">Home Page - Featured Ad Section</option>
                            <option value="floating_corner">Storefront - Floating Corner Mini PiP</option>
                            <option value="both">Both (Featured Section & Floating Corner)</option>
                        </select>
                    </div>
                </div>

                <!-- Replace Media File -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-surface-elevated/40 border border-gold-500/20">
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Replace Media File (.GIF, .MP4, .WebM)</label>
                        <input type="file" name="media_file" accept=".gif,video/mp4,video/webm,video/quicktime,video/ogg" 
                               class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">External Video URL</label>
                        <input type="text" name="external_url" x-model="activeAd.external_url" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                </div>

                <!-- Video Poster File -->
                <div>
                    <label class="block text-[11px] font-medium text-dark-text mb-1">Replace Poster / Thumbnail Image</label>
                    <input type="file" name="poster_file" accept="image/*" 
                           class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-surface file:border file:border-gold-500/30 file:text-gold-300">
                </div>

                <!-- Button CTA & Link -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Button Text (EN)</label>
                        <input type="text" name="button_text" x-model="activeAd.button_text" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-gold-400 mb-1">Button Text (தமிழ்)</label>
                        <input type="text" name="button_text_ta" x-model="activeAd.button_text_ta" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                    <div>
                        <label class="block text-[11px] font-medium text-dark-text mb-1">Target Link URL</label>
                        <input type="text" name="button_link" x-model="activeAd.button_link" 
                               class="w-full bg-dark-bg border border-gold-500/20 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-500/50">
                    </div>
                </div>

                <!-- Toggles -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-gold-500/20 text-xs">
                    <div class="flex items-center gap-4">
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_autoplay" value="1" :checked="activeAd.is_autoplay" class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Autoplay</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_muted" value="1" :checked="activeAd.is_muted" class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Muted</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-dark-muted hover:text-white">
                            <input type="checkbox" name="is_loop" value="1" :checked="activeAd.is_loop" class="rounded border-gold-500/30 text-gold-500 focus:ring-0">
                            <span>Loop</span>
                        </label>
                        <label class="flex items-center gap-1.5 cursor-pointer text-emerald-400 font-semibold">
                            <input type="checkbox" name="is_active" value="1" :checked="activeAd.is_active" class="rounded border-emerald-500/30 text-emerald-500 focus:ring-0">
                            <span>Active Status</span>
                        </label>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-dark-muted">Order:</span>
                        <input type="number" name="sort_order" x-model="activeAd.sort_order" class="w-16 bg-dark-bg border border-gold-500/20 rounded px-2 py-1 text-xs text-center text-white">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-xs text-dark-muted hover:text-white">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 text-xs font-semibold rounded-xl">Update Ad</button>
                </div>
            </form>
        </div>
    </div>

    <!-- PREVIEW MODAL -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/90 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="previewModal = false" class="glass-card w-full max-w-xl rounded-2xl border border-gold-500/40 p-6 shadow-2xl bg-black relative">
            <div class="flex items-center justify-between pb-3 border-b border-gold-500/20 mb-4">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-mono uppercase font-bold"
                          :class="previewAd?.is_gif ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-gold-500/20 text-gold-300 border border-gold-500/30'"
                          x-text="previewAd?.is_gif ? 'GIF AD' : 'VIDEO AD'"></span>
                    <h2 class="font-heading text-sm font-bold text-white truncate" x-text="previewAd?.title"></h2>
                </div>
                <button @click="previewModal = false" class="text-dark-muted hover:text-white text-lg">&times;</button>
            </div>

            <!-- Media Container -->
            <div class="relative rounded-xl overflow-hidden border border-gold-500/30 bg-black aspect-video flex items-center justify-center">
                <template x-if="previewAd?.is_gif">
                    <img :src="previewAd?.media_url" class="w-full h-full object-contain">
                </template>
                <template x-if="!previewAd?.is_gif && previewAd?.media_url">
                    <video :src="previewAd?.media_url" class="w-full h-full object-contain" controls autoplay playsinline loop></video>
                </template>
                <template x-if="!previewAd?.is_gif && !previewAd?.media_url && previewAd?.external_url">
                    <iframe :src="previewAd?.embed_url || previewAd?.external_url" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                </template>
            </div>

            <!-- Ad Details & CTA -->
            <div class="mt-4 flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-bold text-white" x-text="previewAd?.title"></h3>
                    <p class="text-xs text-dark-muted mt-0.5" x-text="previewAd?.subtitle"></p>
                </div>
                <template x-if="previewAd?.button_link">
                    <a :href="previewAd?.button_link" target="_blank" class="btn-gold px-4 py-2 rounded-xl text-xs font-semibold shrink-0">
                        <span x-text="previewAd?.button_text || 'Visit Offer'"></span>
                    </a>
                </template>
            </div>
        </div>
    </div>

    <!-- Single Data View Modal for Video Ad -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="glass-card max-w-xl w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-5 bg-white text-[#292D27]">
            <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-[#174D35]">Video & GIF Ad Details</h3>
                        <p class="text-[11px] text-[#5C6658] font-mono">Advertisement ID #<span x-text="viewAd?.id"></span></p>
                    </div>
                </div>
                <button type="button" @click="viewModal = false" class="p-1 rounded-lg text-[#5C6658] hover:text-[#174D35] hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <template x-if="viewAd">
                <div class="space-y-4 text-xs">
                    <!-- Media Player Box -->
                    <div class="rounded-xl overflow-hidden border border-[#E5D5A5] bg-black aspect-video flex items-center justify-center relative">
                        <template x-if="viewAd.is_gif">
                            <img :src="viewAd.media_url" class="w-full h-full object-contain">
                        </template>
                        <template x-if="!viewAd.is_gif && viewAd.media_url">
                            <video :src="viewAd.media_url" :poster="viewAd.poster_url" class="w-full h-full object-contain" controls playsinline></video>
                        </template>
                        <template x-if="!viewAd.is_gif && !viewAd.media_url && viewAd.external_url">
                            <iframe :src="viewAd.external_url" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                        </template>
                    </div>

                    <!-- Header & Status Card -->
                    <div class="p-3.5 rounded-xl bg-[#EEF3ED] border border-[#A4D678] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <template x-if="viewAd.badge_text">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35] text-white" x-text="viewAd.badge_text"></span>
                            </template>
                            <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold"
                                  :class="viewAd.is_gif ? 'bg-purple-100 text-purple-800 border border-purple-300' : 'bg-gold-100 text-amber-800 border border-amber-300'"
                                  x-text="viewAd.is_gif ? 'GIF Animation' : 'Video Ad'"></span>
                        </div>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                  :class="viewAd.is_active ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300'"
                                  x-text="viewAd.is_active ? 'Active Ad' : 'Inactive / Paused'">
                            </span>
                        </div>
                    </div>

                    <!-- Ad Content & Titles -->
                    <div class="p-3.5 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1] space-y-2">
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Ad Headline</span>
                            <h4 class="text-sm font-bold text-[#174D35]" x-text="viewAd.title"></h4>
                            <template x-if="viewAd.title_ta">
                                <p class="text-xs font-tamil text-[#5C6658] mt-0.5" x-text="viewAd.title_ta"></p>
                            </template>
                        </div>
                        <template x-if="viewAd.subtitle">
                            <div class="pt-2 border-t border-[#E5D5A5]">
                                <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Subtitle / Description</span>
                                <p class="text-xs text-[#292D27] mt-0.5" x-text="viewAd.subtitle"></p>
                                <template x-if="viewAd.subtitle_ta">
                                    <p class="text-xs font-tamil text-[#5C6658] mt-0.5" x-text="viewAd.subtitle_ta"></p>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Configuration Specs Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <div class="p-3 rounded-xl border border-[#E5D5A5] bg-white">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Placement</span>
                            <span class="text-xs font-bold text-[#174D35] capitalize" 
                                  x-text="viewAd.placement === 'home_featured' ? 'Home Featured' : (viewAd.placement === 'floating_corner' ? 'Floating Corner PiP' : 'Both Locations')"></span>
                        </div>
                        <div class="p-3 rounded-xl border border-[#E5D5A5] bg-white">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Display Order</span>
                            <span class="text-xs font-mono font-bold text-[#292D27]" x-text="'#' + (viewAd.sort_order ?? 0)"></span>
                        </div>
                        <div class="p-3 rounded-xl border border-[#E5D5A5] bg-white">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Playback Flags</span>
                            <span class="text-xs text-[#5C6658] font-mono block" x-text="'Autoplay: ' + (viewAd.is_autoplay ? 'Yes' : 'No') + ' | Loop: ' + (viewAd.is_loop ? 'Yes' : 'No')"></span>
                        </div>
                        <div class="col-span-2 sm:col-span-3 p-3 rounded-xl border border-[#E5D5A5] bg-white">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Call to Action Link</span>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded bg-[#EEF3ED] text-[#174D35] font-semibold text-xs" x-text="viewAd.button_text || 'Visit'"></span>
                                <a :href="viewAd.button_link" target="_blank" class="text-xs font-mono text-[#9A6B15] hover:underline truncate max-w-sm" x-text="viewAd.button_link"></a>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-[#E5D5A5] flex items-center justify-between">
                        <button type="button" @click="openEdit(viewAd); viewModal = false;" class="btn-gold px-4 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span>Edit Ad</span>
                        </button>
                        <button type="button" @click="viewModal = false" class="px-4 py-1.5 rounded-lg bg-white border border-[#E5D5A5] text-[#5C6658] hover:bg-[#EEF3ED] text-xs font-medium cursor-pointer">
                            Close
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection
