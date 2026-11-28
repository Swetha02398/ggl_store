@extends('admin.layouts.admin', ['title' => 'Edit Product'])

@section('content')
<div x-data="{
    activeTab: 'en',
    variants: [
        @foreach($product->variants as $variant)
        { 
            id: {{ $variant->id }},
            label: '{{ addslashes($variant->label) }}',
            label_ta: '{{ addslashes($variant->label_ta ?? '') }}',
            sku: '{{ addslashes($variant->sku) }}',
            price: '{{ $variant->price }}',
            stock: {{ $variant->stock }},
            is_default: {{ $variant->is_default ? 'true' : 'false' }}
        },
        @endforeach
    ],
    addVariant() {
        this.variants.push({ id: '', label: '', label_ta: '', sku: '', price: '{{ $product->mrp }}', stock: 10, is_default: false });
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

                    <!-- Delete Image (Allow removing any image, even if it is the only one) -->
                    <form method="POST" action="{{ route('admin.products.images.delete', [$product->id, $img->id]) }}" onsubmit="return confirm('Remove this image?');" class="absolute top-2 right-2 transition">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Remove Image" class="bg-red-600 hover:bg-red-500 text-white w-6 h-6 flex items-center justify-center rounded-full text-sm font-bold shadow-md transition">
                            &times;
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-full py-4 text-center border border-dashed border-white/10 rounded-xl">
                    <p class="text-xs text-dark-muted">No images currently assigned. Upload an image below.</p>
                </div>
            @endforelse
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- General Info Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-3">
                <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">1. Basic Information</h3>

                <!-- Language Switcher Tabs -->
                <div class="flex items-center gap-1.5 bg-dark-surface p-1 rounded-lg border border-gold-500/20">
                    <button type="button" @click="activeTab = 'en'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition"
                            :class="activeTab === 'en' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                        English
                    </button>
                    <button type="button" @click="activeTab = 'ta'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition flex items-center gap-1"
                            :class="activeTab === 'ta' ? 'bg-gold-gradient text-black font-bold shadow-sm' : 'text-dark-muted hover:text-white'">
                        <span>தமிழ் (Tamil)</span>
                        @if($product->isMissingTamil(['name']))
                            <span class="text-[9px] px-1 rounded bg-amber-500/20 text-amber-300">Missing</span>
                        @else
                            <span class="text-[9px] px-1 rounded bg-leaf-500/20 text-leaf-300">✓</span>
                        @endif
                    </button>
                </div>
            </div>

            <!-- English Fields -->
            <div x-show="activeTab === 'en'" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Product Name (English)" name="name" :value="$product->name" required :error="$errors->first('name')" />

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
                        @error('category_id') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Ingredients (English)" name="ingredients" :value="$product->ingredients" />
                    <x-global.components.input label="Shelf Life" name="shelf_life" :value="$product->shelf_life" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Short Summary / Highlights (English)</label>
                    <textarea name="short_description" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Detailed Description (English)</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Tamil Fields -->
            <div x-show="activeTab === 'ta'" class="space-y-4" style="display: none;">
                <div class="p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-xs text-leaf-300 flex items-center justify-between">
                    <span>Tamil content is automatically served to customers browsing in தமிழ் language.</span>
                    <span class="font-mono text-[10px] text-leaf-400">Fallback: English</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="பொருளின் பெயர் (Product Name in Tamil)" name="name_ta" :value="$product->name_ta" placeholder="எ.கா. பாரம்பரிய மரச்செக்கு நல்லெண்ணெய்" :error="$errors->first('name_ta')" />
                    <x-global.components.input label="பொருட்கள் (Ingredients in Tamil)" name="ingredients_ta" :value="$product->ingredients_ta" placeholder="100% தூய கருப்பு எள், பனை வெல்லம்" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">சுருக்கமான விளக்கம் (Short Summary in Tamil)</label>
                    <textarea name="short_description_ta" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="தயாரிப்பின் சுருக்கமான சிறப்பம்சங்கள்...">{{ old('short_description_ta', $product->short_description_ta) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">முழு விவரம் (Detailed Description in Tamil)</label>
                    <textarea name="description_ta" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="பாரம்பரிய செய்முறை, நன்மைகள், பயன்பாட்டு முறைகள்...">{{ old('description_ta', $product->description_ta) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-3 border-t border-gold-500/15">
                <x-global.components.input label="Display Base MRP (&#8377;)" name="mrp" type="number" step="0.01" :value="$product->mrp" required :error="$errors->first('mrp')" />
                <x-global.components.input label="Product SKU" name="sku" :value="$product->sku" required :error="$errors->first('sku')" />
                <x-global.components.input label="HSN Code" name="hsn_code" :value="$product->hsn_code" />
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
                            <th class="py-2 px-3">Size / Weight (EN)</th>
                            <th class="py-2 px-3">அளவு (தமிழ்)</th>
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
                                    <input type="text" :name="'variants[' + idx + '][label_ta]'" x-model="variant.label_ta" placeholder="எ.கா. 500 மி.லி"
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

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_offer" value="1" id="is_offer" {{ old('is_offer', $product->is_offer) ? 'checked' : '' }} class="rounded bg-dark-surface border-gold-500/40 text-amber-500 focus:ring-0">
                    <label for="is_offer" class="text-xs text-amber-300 cursor-pointer font-medium">Special Offer Deal</label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gold-500/15">
                <x-global.components.input label="Meta Title (English)" name="meta_title" :value="$product->meta_title" />
                <x-global.components.input label="மெட்டா தலைப்பு (Meta Title in Tamil)" name="meta_title_ta" :value="$product->meta_title_ta" placeholder="பாரம்பரிய மரச்செக்கு எண்ணெய் | GGL™" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Meta Description (English)</label>
                    <textarea name="meta_description" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">{{ old('meta_description', $product->meta_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">மெட்டா விளக்கம் (Meta Description in Tamil)</label>
                    <textarea name="meta_description_ta" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="தேடுபொறிக்கான சுருக்கமான விளக்கம்...">{{ old('meta_description_ta', $product->meta_description_ta) }}</textarea>
                </div>
            </div>

            <div>
                <x-global.components.input label="Meta Keywords" name="meta_keywords" :value="$product->meta_keywords" />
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
