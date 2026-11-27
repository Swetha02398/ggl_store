@extends('admin.layouts.admin', ['title' => 'Edit Product'])

@section('content')
<div x-data="{
    variants: [
        @foreach($product->variants as $variant)
        { 
            id: {{ $variant->id }},
            label: '{{ addslashes($variant->label) }}',
            sku: '{{ addslashes($variant->sku) }}',
            price: '{{ $variant->price }}',
            stock: {{ $variant->stock }},
            is_default: {{ $variant->is_default ? 'true' : 'false' }}
        },
        @endforeach
    ],
    addVariant() {
        this.variants.push({ id: '', label: '', sku: '', price: '{{ $product->mrp }}', stock: 10, is_default: false });
    },
    removeVariant(index) {
        if (this.variants.length > 1) {
            this.variants.splice(index, 1);
        }
    }
}" class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">Edit Product: {{ $product->name }}</h2>
            <p class="text-xs text-dark-muted mt-1">SKU: {{ $product->sku }} &bull; Slug: /product/{{ $product->slug }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('site.product.show', $product->slug) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-gold-500/30 text-xs text-gold-300 hover:bg-gold-500/10">
                View on Store &rarr;
            </a>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-dark-muted hover:text-white">&larr; Back</a>
        </div>
    </div>

    <!-- Active Gallery Management -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
        <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">Current Gallery Images</h3>
        
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
            @forelse($product->images as $img)
                <div class="relative group rounded-xl overflow-hidden border {{ $img->is_primary ? 'border-gold-400 ring-2 ring-gold-400/40' : 'border-white/10' }} bg-dark-surface p-1">
                    <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-24 object-cover rounded-lg">
                    
                    @if($img->is_primary)
                        <span class="absolute top-2 left-2 bg-gold-gradient text-black font-bold text-[9px] px-1.5 py-0.5 rounded shadow">
                            Primary
                        </span>
                    @else
                        <form method="POST" action="{{ route('admin.products.images.primary', [$product->id, $img->id]) }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            <button type="submit" class="bg-black/80 hover:bg-gold-500 text-white hover:text-black text-[9px] px-1.5 py-0.5 rounded font-semibold border border-gold-500/40">
                                Set Primary
                            </button>
                        </form>
                    @endif

                    <!-- Delete Image -->
                    @if($product->images->count() > 1)
                        <form method="POST" action="{{ route('admin.products.images.delete', [$product->id, $img->id]) }}" onsubmit="return confirm('Remove this image?');" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-900/80 hover:bg-red-700 text-white p-1 rounded-full text-xs">
                                &times;
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-xs text-dark-muted">No images uploaded.</p>
            @endforelse
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- General Info Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">1. Basic Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-global.components.input label="Product Name" name="name" :value="$product->name" required :error="$errors->first('name')" />

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                        Category <span class="text-red-400">*</span>
                    </label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->parent ? $cat->parent->name . ' &rarr; ' . $cat->name : $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-global.components.input label="Display Base MRP (&#8377;)" name="mrp" type="number" step="0.01" :value="$product->mrp" required :error="$errors->first('mrp')" />
                <x-global.components.input label="Product SKU" name="sku" :value="$product->sku" required :error="$errors->first('sku')" />
                <x-global.components.input label="HSN Code" name="hsn_code" :value="$product->hsn_code" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-global.components.input label="Ingredients" name="ingredients" :value="$product->ingredients" />
                <x-global.components.input label="Shelf Life" name="shelf_life" :value="$product->shelf_life" />
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Short Summary / Highlights</label>
                <textarea name="short_description" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Detailed Description</label>
                <textarea name="description" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <!-- Variants Management Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">2. Product Sizes &amp; Variants</h3>
                    <p class="text-xs text-dark-muted">Modify existing variant pricing and stock quantities or add new size packs</p>
                </div>
                <button type="button" @click="addVariant()" class="px-3 py-1.5 rounded-lg bg-gold-500/10 text-gold-300 hover:bg-gold-500/20 text-xs font-semibold uppercase tracking-wider border border-gold-500/30">
                    + Add Variant
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gold-400 uppercase font-heading border-b border-gold-500/20">
                            <th class="py-2 px-3">Size / Weight Label</th>
                            <th class="py-2 px-3">Variant SKU</th>
                            <th class="py-2 px-3">Variant MRP (&#8377;)</th>
                            <th class="py-2 px-3">Stock Units</th>
                            <th class="py-2 px-3 text-center">Default?</th>
                            <th class="py-2 px-3 text-right">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(variant, idx) in variants" :key="idx">
                            <tr class="border-b border-white/5">
                                <td class="py-2.5 px-3">
                                    <input type="hidden" :name="'variants[' + idx + '][id]'" :value="variant.id">
                                    <input type="text" :name="'variants[' + idx + '][label]'" x-model="variant.label" required
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" :name="'variants[' + idx + '][sku]'" x-model="variant.sku"
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs font-mono">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="number" step="0.01" :name="'variants[' + idx + '][price]'" x-model="variant.price" required
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs font-bold focus:outline-none focus:border-gold-400">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="number" :name="'variants[' + idx + '][stock]'" x-model="variant.stock" required min="0"
                                           class="w-24 px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs font-mono">
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <input type="radio" name="default_variant_radio" :value="idx" :checked="variant.is_default"
                                           @change="variants.forEach((v, i) => v.is_default = (i === idx))"
                                           class="text-gold-500 bg-dark-surface border-gold-500/40">
                                    <input type="hidden" :name="'variants[' + idx + '][is_default]'" :value="variant.is_default ? 1 : 0">
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <button type="button" @click="removeVariant(idx)" class="text-red-400 hover:text-red-300 font-bold text-base">&times;</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add More Gallery Images -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">3. Upload Additional Images</h3>
            <div class="border-2 border-dashed border-gold-500/30 rounded-xl p-6 text-center bg-dark-surface/50">
                <input type="file" name="images[]" multiple accept="image/*" class="w-full text-xs text-dark-muted file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30 cursor-pointer">
            </div>
        </div>

        <!-- Merchandising Flags & SEO -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">4. Status &amp; Search Engine Optimization</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-2">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Publish Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg bg-dark-surface border border-gold-500/30 text-white text-xs">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active (Visible)</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_featured" class="text-xs text-white cursor-pointer font-medium">Featured Product</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_best_seller" value="1" id="is_best_seller" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_best_seller" class="text-xs text-white cursor-pointer font-medium">Best Seller Badge</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_new" value="1" id="is_new" {{ old('is_new', $product->is_new) ? 'checked' : '' }} class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_new" class="text-xs text-white cursor-pointer font-medium">New Arrival</label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gold-500/15">
                <x-global.components.input label="Meta Title" name="meta_title" :value="$product->meta_title" />
                <x-global.components.input label="Meta Keywords" name="meta_keywords" :value="$product->meta_keywords" />
            </div>

            <div>
                <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Meta Description</label>
                <textarea name="meta_description" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">{{ old('meta_description', $product->meta_description) }}</textarea>
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-4 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-lg border border-gold-500/20 text-dark-muted hover:text-white text-xs">Cancel</a>
            <x-global.components.button type="submit" variant="gold" size="lg">Update Product</x-global.components.button>
        </div>

    </form>
</div>
@endsection
