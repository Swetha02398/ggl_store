@extends('admin.layouts.admin', ['title' => 'Hero Banner Management'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
    viewModal: false,
    viewBanner: null,
    activeBanner: {
        id: null,
        title: '',
        title_ta: '',
        subtitle: '',
        subtitle_ta: '',
        badge_text: '',
        button_text: 'Explore Collection',
        button_text_ta: 'தொகுப்பை ஆராயுங்கள்',
        button_link: '/products',
        sort_order: 0,
        is_active: 1
    },
    openView(banner) {
        this.viewBanner = banner;
        this.viewModal = true;
    },
    openEdit(banner) {
        this.activeBanner = {
            id: banner.id,
            title: banner.title,
            title_ta: banner.title_ta || '',
            subtitle: banner.subtitle || '',
            subtitle_ta: banner.subtitle_ta || '',
            badge_text: banner.badge_text || '',
            button_text: banner.button_text,
            button_text_ta: banner.button_text_ta || '',
            button_link: banner.button_link,
            sort_order: banner.sort_order,
            image_url: banner.image_url || null,
            is_video: banner.is_video || false,
            is_active: banner.is_active ? 1 : 0
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Storefront</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Hero Banners & Slider</h1>
            </div>
            <p class="text-xs text-[#5C6658] mt-1">Manage luxury home page hero slider slides, headlines, buttons, and display sequence.</p>
        </div>
        <div>
            <button @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Slide</span>
            </button>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.banners.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="sm:col-span-2 lg:col-span-3 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by banner title, subtitle, badge..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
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
                <a href="{{ route('admin.banners.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Banners Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th class="w-16 text-center">Order</th>
                        <th class="w-24">Banner</th>
                        <th>Headline &amp; Badge</th>
                        <th>Subtext</th>
                        <th>Action Button</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                        <tr>
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ $loop->iteration }}
                            </td>
                            <td class="text-center font-mono font-bold text-gold-400 text-xs">
                                #{{ $banner->sort_order }}
                            </td>
                            <td>
                                @if($banner->image_url)
                                    @if($banner->is_video)
                                        <div class="relative w-20 h-10 rounded-lg overflow-hidden border border-gold-500/30 bg-surface shadow-sm group">
                                            <video src="{{ $banner->image_url }}" class="w-full h-full object-cover" muted autoplay loop playsinline></video>
                                            <span class="absolute bottom-0.5 right-0.5 bg-black/80 text-gold-400 text-[8px] font-mono px-1 rounded uppercase font-bold">Video</span>
                                        </div>
                                    @else
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-20 h-10 object-cover rounded-lg border border-gold-500/30 bg-surface shadow-sm">
                                    @endif
                                @else
                                    <div class="w-20 h-10 rounded-lg bg-surface border border-gold-500/20 flex items-center justify-center text-[9px] text-dark-muted font-mono">No Media</div>
                                @endif
                            </td>
                            <td>
                                @if($banner->badge_text)
                                    <span class="inline-block px-2 py-0.5 rounded text-[9px] uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/20 mb-1 font-mono">{{ $banner->badge_text }}</span>
                                @endif
                                <h3 class="font-bold text-[#174D35] text-xs">{{ $banner->title }}</h3>
                            </td>
                            <td class="text-[#5C6658] text-xs max-w-xs truncate">
                                {{ $banner->subtitle ?? 'N/A' }}
                            </td>
                            <td>
                                <span class="px-2 py-1 rounded bg-[#EEF3ED] text-[#174D35] border border-[#E5D5A5] text-[11px] font-mono">
                                    {{ $banner->button_text }} &rarr; {{ $banner->button_link }}
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.banners.toggle-status', $banner->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $banner->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button @click="openEdit({{ json_encode($banner) }})" class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition cursor-pointer" title="Edit Slide">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner slide?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded text-red-400 hover:text-red-300 hover:bg-red-500/10 transition" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted text-xs">
                                No hero banners configured. Click "Add New Slide" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Create Hero Banner Slide</h3>
                <button type="button" @click="createModal = false" class="text-dark-muted hover:text-dark-text text-lg leading-none">&times;</button>
            </div>
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Headline Title (English) *</label>
                        <input type="text" name="title" required placeholder="e.g. Pure Nilgiri Whole Leaf Teas" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">தலைப்பு (Tamil)</label>
                        <input type="text" name="title_ta" placeholder="எ.கா. தூய நீலகிரி தேயிலை" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Subtext (English)</label>
                        <textarea name="subtitle" rows="2" placeholder="Brief description in English..." class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">துணை உரை (Tamil)</label>
                        <textarea name="subtitle_ta" rows="2" placeholder="விளக்கம் தமிழில்..." class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Badge Chip Text</label>
                        <input type="text" name="badge_text" placeholder="e.g. 100% Organic" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Display Sort Order</label>
                        <input type="number" name="sort_order" value="0" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none font-mono">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Button (English) *</label>
                        <input type="text" name="button_text" required value="Explore Collection" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">பொத்தான் (Tamil)</label>
                        <input type="text" name="button_text_ta" value="தொகுப்பை ஆராயுங்கள்" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Target Link *</label>
                        <input type="text" name="button_link" required value="/products" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Background Media (Image or MP4 Video)</label>
                    <input type="file" name="image" accept="image/*,video/mp4,video/webm" class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="create_banner_active" value="1" checked class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <label for="create_banner_active" class="text-dark-text cursor-pointer">Activate Slide</label>
                </div>
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-xl">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold">Save Banner Slide</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="editModal = false" class="glass-card max-w-lg w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <h3 class="font-heading font-bold text-sm gold-gradient-text uppercase">Edit Banner Slide</h3>
                <button type="button" @click="editModal = false" class="text-dark-muted hover:text-dark-text text-lg leading-none">&times;</button>
            </div>
            <form :action="'{{ url('/admin/banners') }}/' + activeBanner.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Headline Title (English) *</label>
                        <input type="text" name="title" x-model="activeBanner.title" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">தலைப்பு (Tamil)</label>
                        <input type="text" name="title_ta" x-model="activeBanner.title_ta" placeholder="எ.கா. தூய நீலகிரி தேயிலை" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Subtext (English)</label>
                        <textarea name="subtitle" x-model="activeBanner.subtitle" rows="2" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">துணை உரை (Tamil)</label>
                        <textarea name="subtitle_ta" x-model="activeBanner.subtitle_ta" rows="2" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none resize-none"></textarea>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Badge Chip Text</label>
                        <input type="text" name="badge_text" x-model="activeBanner.badge_text" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Display Sort Order</label>
                        <input type="number" name="sort_order" x-model="activeBanner.sort_order" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none font-mono">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Button (English) *</label>
                        <input type="text" name="button_text" x-model="activeBanner.button_text" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">பொத்தான் (Tamil)</label>
                        <input type="text" name="button_text_ta" x-model="activeBanner.button_text_ta" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Target Link *</label>
                        <input type="text" name="button_link" x-model="activeBanner.button_link" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-lg px-3 py-2 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Banner Background Media (Image or MP4 Video)</label>
                    <template x-if="activeBanner.image_url">
                        <div class="mb-2 flex items-center gap-3 p-2 rounded-lg bg-surface-elevated/90 border border-gold-500/20">
                            <template x-if="activeBanner.is_video">
                                <video :src="activeBanner.image_url" class="w-24 h-12 object-cover rounded border border-gold-500/30" muted autoplay loop playsinline></video>
                            </template>
                            <template x-if="!activeBanner.is_video">
                                <img :src="activeBanner.image_url" alt="Preview" class="w-24 h-12 object-cover rounded border border-gold-500/30">
                            </template>
                            <span class="text-[11px] text-dark-muted" x-text="activeBanner.is_video ? 'Current banner video (MP4)' : 'Current banner graphic'"></span>
                        </div>
                    </template>
                    <input type="file" name="image" accept="image/*,video/mp4,video/webm" class="w-full text-xs text-dark-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="edit_banner_active" value="1" :checked="activeBanner.is_active == 1" class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <label for="edit_banner_active" class="text-dark-text cursor-pointer">Slide Active</label>
                </div>
                <div class="flex items-center justify-end gap-2 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-dark-muted hover:text-dark-text border border-gold-500/20 rounded-xl">Cancel</button>
                    <button type="submit" class="btn-gold px-5 py-2 rounded-xl font-semibold">Update Banner Slide</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Single Data View Modal for Hero Banner -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="glass-card max-w-xl w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-5 bg-white text-[#292D27]">
            <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-[#174D35]">Hero Banner Slide Details</h3>
                        <p class="text-[11px] text-[#5C6658] font-mono">Banner ID #<span x-text="viewBanner?.id"></span></p>
                    </div>
                </div>
                <button type="button" @click="viewModal = false" class="p-1 rounded-lg text-[#5C6658] hover:text-[#174D35] hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <template x-if="viewBanner">
                <div class="space-y-4 text-xs">
                    <!-- Media Preview Area -->
                    <div class="rounded-xl overflow-hidden border border-[#E5D5A5] bg-black/90 relative aspect-video flex items-center justify-center">
                        <template x-if="viewBanner.image_url">
                            <template x-if="viewBanner.is_video">
                                <video :src="viewBanner.image_url" class="w-full h-full object-cover" controls playsinline></video>
                            </template>
                            <template x-if="!viewBanner.is_video">
                                <img :src="viewBanner.image_url" :alt="viewBanner.title" class="w-full h-full object-cover">
                            </template>
                        </template>
                        <template x-if="!viewBanner.image_url">
                            <span class="text-xs text-white/60 font-mono">No Media Uploaded</span>
                        </template>
                    </div>

                    <!-- Header & Badges -->
                    <div class="p-3.5 rounded-xl bg-[#EEF3ED] border border-[#A4D678] flex items-center justify-between">
                        <div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35] text-white" x-text="viewBanner.badge_text || 'Hero Slide'"></span>
                            <span class="ml-2 font-mono text-xs text-[#5C6658]">Order: #<strong x-text="viewBanner.sort_order"></strong></span>
                        </div>
                        <div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold"
                                  :class="viewBanner.is_active ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300'"
                                  x-text="viewBanner.is_active ? 'Active Slide' : 'Inactive / Hidden'">
                            </span>
                        </div>
                    </div>

                    <!-- Titles & Content -->
                    <div class="space-y-2.5 p-3.5 rounded-xl border border-[#E5D5A5] bg-[#F8F7F1]">
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Headline Title</span>
                            <h4 class="text-sm font-bold text-[#174D35]" x-text="viewBanner.title"></h4>
                            <template x-if="viewBanner.title_ta">
                                <p class="text-xs font-tamil text-[#5C6658] mt-0.5" x-text="viewBanner.title_ta"></p>
                            </template>
                        </div>
                        <template x-if="viewBanner.subtitle">
                            <div class="pt-2 border-t border-[#E5D5A5]">
                                <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Subtitle / Description</span>
                                <p class="text-xs text-[#292D27] mt-0.5" x-text="viewBanner.subtitle"></p>
                                <template x-if="viewBanner.subtitle_ta">
                                    <p class="text-xs font-tamil text-[#5C6658] mt-0.5" x-text="viewBanner.subtitle_ta"></p>
                                </template>
                            </div>
                        </template>
                        <div class="pt-2 border-t border-[#E5D5A5]">
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Call to Action (Button)</span>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded bg-white text-[#174D35] border border-[#E5D5A5] font-semibold text-xs" x-text="viewBanner.button_text"></span>
                                <a :href="viewBanner.button_link" target="_blank" class="text-xs font-mono text-[#9A6B15] hover:underline flex items-center gap-1">
                                    <span x-text="viewBanner.button_link"></span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-[#E5D5A5] flex items-center justify-between">
                        <button type="button" @click="openEdit(viewBanner); viewModal = false;" class="btn-gold px-4 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span>Edit Banner</span>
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
