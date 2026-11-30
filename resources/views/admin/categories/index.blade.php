@extends('admin.layouts.admin', ['title' => 'Categories Management'])

@section('content')
<div x-data="{ 
    createModal: false, 
    editModal: false,
    editCategory: { id: '', name: '', name_ta: '', parent_id: '', description: '', description_ta: '', sort_order: 0, is_active: true },
    openEdit(cat) {
        this.editCategory = {
            id: cat.id,
            name: cat.name || '',
            name_ta: cat.name_ta || '',
            parent_id: cat.parent_id ? String(cat.parent_id) : '',
            description: cat.description || '',
            description_ta: cat.description_ta || '',
            sort_order: cat.sort_order ?? 0,
            is_active: Boolean(cat.is_active)
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">Store Categories</h2>
            <p class="text-xs text-dark-muted mt-1">Manage catalog hierarchy, parent-child groups, and category banners</p>
        </div>

        <button @click="createModal = true" class="btn-gold px-5 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Add Category</span>
        </button>
    </div>

    <!-- Type Filter Tabs & Search -->
    <div class="space-y-3">
        <!-- Category Scope Tabs -->
        <div class="flex items-center flex-wrap gap-2">
            <a href="{{ route('admin.categories.index', array_merge(request()->except(['page', 'type']), ['type' => 'all'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition {{ ($type ?? 'all') === 'all' ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm font-bold' : 'bg-white text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5]' }}">
                All Categories ({{ $totalCount ?? $categories->total() }})
            </a>
            <a href="{{ route('admin.categories.index', array_merge(request()->except(['page', 'type']), ['type' => 'main'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition {{ ($type ?? '') === 'main' ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm font-bold' : 'bg-white text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5]' }}">
                Main Ranges ({{ $mainCount ?? 0 }})
            </a>
            <a href="{{ route('admin.categories.index', array_merge(request()->except(['page', 'type']), ['type' => 'sub'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition {{ ($type ?? '') === 'sub' ? 'bg-[#174D35] text-white border border-[#174D35] shadow-sm font-bold' : 'bg-white text-[#292D27] hover:text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5]' }}">
                Subcategories ({{ $subCount ?? 0 }})
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="glass-card p-4 rounded-xl border border-gold-500/20 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="admin-filter-form flex flex-wrap items-center gap-3 w-full lg:w-auto">
                <input type="hidden" name="type" value="{{ $type ?? 'all' }}">

                <div class="relative flex-1 sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search category name, slug..."
                           class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                    <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <div class="w-full sm:w-auto">
                    <select name="parent_id" class="w-full sm:w-auto px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                        <option value="">All Parent Ranges</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ request('parent_id') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-auto">
                    <select name="per_page" class="w-full sm:w-auto px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                    </select>
                </div>

                <div class="admin-filter-actions flex items-center gap-2 w-full sm:w-44 shrink-0">
                    <button type="submit" class="admin-filter-btn flex-1 py-2 px-3 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition">Filter</button>
                    <a href="{{ route('admin.categories.index') }}" class="admin-filter-reset py-2 px-3 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Category</th>
                        <th>Parent Group</th>
                        <th>Products</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="{{ $category->parent_id ? 'bg-dark-surface/30' : '' }}">
                            <td class="text-center font-mono text-xs text-gold-400/80">
                                {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="flex items-center gap-3 {{ $category->parent_id ? 'pl-4 sm:pl-6' : '' }}">
                                    @if($category->parent_id)
                                        <span class="text-gold-400/60 font-mono text-xs select-none">&#x2514;&#x2500;</span>
                                    @endif
                                    <a href="{{ route('admin.categories.show', $category->id) }}" class="w-10 h-10 rounded-lg bg-dark-surface/80 border border-gold-500/20 overflow-hidden flex items-center justify-center shrink-0 hover:border-gold-400 transition" title="View Category Details">
                                        @if($category->image)
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs font-bold text-gold-400 font-heading">{{ substr($category->name, 0, 1) }}</span>
                                        @endif
                                    </a>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.categories.show', $category->id) }}" class="font-semibold text-[#174D35] hover:text-[#376B48] text-sm hover:underline" title="View Category Details">
                                                {{ $category->name }}
                                            </a>
                                            @if($category->name_ta)
                                                <span class="text-xs text-[#B28A36] font-normal">({{ $category->name_ta }})</span>
                                            @else
                                                <span class="text-[9px] px-1.5 py-0.2 rounded bg-amber-500/10 text-amber-700 border border-amber-500/20">No Tamil</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-[#5C6658] font-mono">/{{ $category->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($category->parent)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-gold-500/10 text-gold-300 border border-gold-500/20">
                                        {{ $category->parent->name }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-gold-500/20 text-gold-300 border border-gold-500/40">
                                        Main Range
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="font-bold text-[#174D35] text-xs font-mono">{{ $category->products_count }}</span>
                                <span class="text-[#5C6658] text-[11px]">items</span>
                            </td>
                            <td class="text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-bold bg-gold-500/10 text-gold-400 border border-gold-500/20">
                                    #{{ $category->sort_order }}
                                </span>
                            </td>
                            <td>
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.categories.toggle-status', $category->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $category->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.categories.show', $category->id) }}" class="p-1.5 rounded text-[#174D35] hover:text-[#376B48] hover:bg-[#EEF3ED] border border-transparent hover:border-[#E5D5A5] transition inline-flex items-center justify-center" title="View Category Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <button @click="openEdit({{ json_encode($category) }})" class="p-1.5 rounded text-gold-400 hover:text-white hover:bg-gold-500/10 transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}" onsubmit="return confirm('Are you sure you want to delete this category?');" class="inline">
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
                            <td colspan="7" class="text-center py-8 text-dark-muted text-xs">
                                No categories found. Click "Add Category" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="p-4 border-t border-gold-500/15">
                {{ $categories->links('global.components.pagination') }}
            </div>
        @endif
    </div>

    <!-- Create Category Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="createModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg glass-card p-6 rounded-2xl border border-gold-500/30 bg-dark-surface" @click.outside="createModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-gold-500/20 mb-4">
                    <h3 class="font-heading text-lg font-bold gold-gradient-text uppercase">Create Category</h3>
                    <button @click="createModal = false" class="text-dark-muted hover:text-white text-xl">&times;</button>
                </div>

                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-global.components.input label="Category Name (English)" name="name" required placeholder="e.g. Cold-Pressed Oils" />
                        <x-global.components.input label="வகையின் பெயர் (Tamil)" name="name_ta" placeholder="எ.கா. மரச்செக்கு எண்ணெய்கள்" />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Parent Category (Optional)</label>
                        <select name="parent_id" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                            <option value="">None (Top-Level Root Category)</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Description (English)</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="Short description in English..."></textarea>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">விளக்கம் (Tamil)</label>
                            <textarea name="description_ta" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="சுருக்கமான விளக்கம் தமிழில்..."></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <x-global.components.input label="Sort Order" name="sort_order" type="number" :value="$nextSortOrder ?? 1" />
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Category Banner/Icon</label>
                            <input type="file" name="image" accept="image/*" class="text-xs text-dark-muted file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gold-500/10 file:text-gold-300 hover:file:bg-gold-500/20">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="is_active" value="1" id="create_active" checked class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0">
                        <label for="create_active" class="text-xs text-[#292D27] font-semibold cursor-pointer">Active and visible on storefront</label>
                    </div>

                    <div class="pt-4 flex justify-end gap-3 border-t border-[#E5D5A5]">
                        <button type="button" @click="createModal = false" class="px-4 py-2 text-xs text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-lg">Cancel</button>
                        <x-global.components.button type="submit" variant="gold" size="md">Save Category</x-global.components.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="editModal = false"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg glass-card p-6 rounded-2xl border border-gold-500/30 bg-dark-surface" @click.outside="editModal = false">
                <div class="flex items-center justify-between pb-3 border-b border-gold-500/20 mb-4">
                    <h3 class="font-heading text-lg font-bold gold-gradient-text uppercase">Edit Category</h3>
                    <button @click="editModal = false" class="text-dark-muted hover:text-white text-xl">&times;</button>
                </div>

                <form :action="'{{ url('/admin/categories') }}/' + editCategory.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Category Name (English)</label>
                            <input type="text" name="name" x-model="editCategory.name" required class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">வகையின் பெயர் (Tamil)</label>
                            <input type="text" name="name_ta" x-model="editCategory.name_ta" placeholder="எ.கா. மரச்செக்கு எண்ணெய்கள்" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Parent Category</label>
                        <select name="parent_id" x-model="editCategory.parent_id" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                            <option value="">None (Top-Level Root Category)</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Description (English)</label>
                            <textarea name="description" x-model="editCategory.description" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white focus:outline-none focus:border-gold-400"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">விளக்கம் (Tamil)</label>
                            <textarea name="description_ta" x-model="editCategory.description_ta" rows="3" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="சுருக்கமான விளக்கம் தமிழில்..."></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Sort Order</label>
                            <input type="number" name="sort_order" x-model="editCategory.sort_order" class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Replace Banner</label>
                            <input type="file" name="image" accept="image/*" class="text-xs text-dark-muted file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gold-500/10 file:text-gold-300">
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="is_active" value="1" id="edit_active" :checked="editCategory.is_active" class="rounded border-[#E5D5A5] text-[#174D35] focus:ring-0">
                        <label for="edit_active" class="text-xs text-[#292D27] font-semibold cursor-pointer">Active and visible on storefront</label>
                    </div>

                    <div class="pt-4 flex justify-end gap-3 border-t border-[#E5D5A5]">
                        <button type="button" @click="editModal = false" class="px-4 py-2 text-xs text-[#5C6658] hover:text-[#174D35] border border-[#E5D5A5] rounded-lg">Cancel</button>
                        <x-global.components.button type="submit" variant="gold" size="md">Update Category</x-global.components.button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
