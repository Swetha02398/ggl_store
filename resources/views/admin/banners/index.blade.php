@extends('admin.layouts.admin', ['title' => 'Hero Banner Management'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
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
            <p class="text-xs text-dark-muted mt-1">Manage luxury home page hero slider slides, headlines, buttons, and display sequence.</p>
        </div>
        <div>
            <button @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Slide</span>
            </button>
        </div>
    </div>

    <!-- Banners Table -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-elevated/80 border-b border-gold-500/20 text-dark-muted uppercase font-mono text-[10px] tracking-wider">
                    <tr>
                        <th class="p-3.5 w-16 text-center">Order</th>
                        <th class="p-3.5 w-24">Banner</th>
                        <th class="p-3.5">Headline & Badge</th>
                        <th class="p-3.5">Subtext</th>
                        <th class="p-3.5">Action Button</th>
                        <th class="p-3.5 text-center">Status</th>
                        <th class="p-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gold-500/10">
                    @forelse($banners as $banner)
                        <tr class="hover:bg-surface-elevated/40 transition">
                            <td class="p-3.5 text-center font-mono font-bold text-gold-400">
                                #{{ $banner->sort_order }}
                            </td>
                            <td class="p-3.5">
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
                            <td class="p-3.5">
                                @if($banner->badge_text)
                                    <span class="inline-block px-2 py-0.5 rounded text-[9px] uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/20 mb-1 font-mono">{{ $banner->badge_text }}</span>
                                @endif
                                <h3 class="font-bold text-dark-text text-xs">{{ $banner->title }}</h3>
                            </td>
                            <td class="p-3.5 text-dark-muted max-w-xs truncate">
                                {{ $banner->subtitle ?? 'N/A' }}
                            </td>
                            <td class="p-3.5">
                                <span class="px-2 py-1 rounded bg-surface-elevated text-gold-400 border border-gold-500/20 text-[11px] font-mono">
                                    {{ $banner->button_text }} &rarr; {{ $banner->button_link }}
                                </span>
                            </td>
                            <td class="p-3.5 text-center">
                                @if($banner->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-green-500/10 text-green-400 border border-green-500/30">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-500/10 text-red-400 border border-red-500/30">Inactive</span>
                                @endif
                            </td>
                            <td class="p-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <button @click="openEdit({{ json_encode($banner) }})" class="p-1.5 rounded-lg border border-gold-500/20 text-gold-400 hover:bg-gold-500/10 transition" title="Edit Slide">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Delete this banner slide?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg border border-red-500/20 text-red-400 hover:bg-red-500/10 transition" title="Delete">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-dark-muted">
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
                <button @click="createModal = false" class="text-dark-muted hover:text-dark-text">&times;</button>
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
                <button @click="editModal = false" class="text-dark-muted hover:text-dark-text">&times;</button>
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

</div>
@endsection
