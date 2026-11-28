@extends('admin.layouts.admin', ['title' => 'Create Product'])

@section('content')
<div x-data="{
    activeTab: 'en',
    variants: [
        { label: '500 ml', label_ta: '500 மி.லி', price: '', stock: 20, is_default: true }
    ],
    addVariant() {
        this.variants.push({ label: '', label_ta: '', price: '', stock: 10, is_default: false });
    },
    removeVariant(index) {
        if (this.variants.length > 1) {
            this.variants.splice(index, 1);
        }
    }
}" class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">Create New Product</h2>
            <p class="text-xs text-dark-muted mt-1">Configure pricing, multiple variants, ingredients, and SEO</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-xs text-dark-muted hover:text-white">&larr; Back to Products</a>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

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
                        <span class="text-[9px] px-1 rounded bg-leaf-500/20 text-leaf-300">_ta</span>
                    </button>
                </div>
            </div>

            <!-- English Fields -->
            <div x-show="activeTab === 'en'" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Product Name (English)" name="name" required placeholder="e.g. Traditional Cold-Pressed Sesame Oil" :error="$errors->first('name')" />

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">
                            Category <span class="text-red-400">*</span>
                        </label>
                        <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white text-sm focus:outline-none focus:border-gold-400">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->parent ? $cat->parent->name . ' &rarr; ' . $cat->name : $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Ingredients (English)" name="ingredients" placeholder="100% Pure Black Sesame Seeds, Palm Jaggery" />
                    <x-global.components.input label="Shelf Life" name="shelf_life" placeholder="12 Months from packaging" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Short Summary / Highlights (English)</label>
                    <textarea name="short_description" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="Brief 1-2 sentence luxury product summary...">{{ old('short_description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Detailed Description (English)</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="Full product details, heritage extraction process, benefits...">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Tamil Fields -->
            <div x-show="activeTab === 'ta'" class="space-y-4" style="display: none;">
                <div class="p-3 rounded-lg bg-leaf-500/10 border border-leaf-500/30 text-xs text-leaf-300 flex items-center justify-between">
                    <span>Tamil dynamic content will be displayed on the storefront when customers choose தமிழ் language.</span>
                    <span class="font-mono text-[10px] text-leaf-400">Fallback: English</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="பொருளின் பெயர் (Product Name in Tamil)" name="name_ta" placeholder="எ.கா. பாரம்பரிய மரச்செக்கு நல்லெண்ணெய்" :error="$errors->first('name_ta')" />
                    <x-global.components.input label="பொருட்கள் (Ingredients in Tamil)" name="ingredients_ta" placeholder="100% தூய கருப்பு எள், பனை வெல்லம்" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">சுருக்கமான விளக்கம் (Short Summary in Tamil)</label>
                    <textarea name="short_description_ta" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="தயாரிப்பின் சுருக்கமான சிறப்பம்சங்கள்...">{{ old('short_description_ta') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">முழு விவரம் (Detailed Description in Tamil)</label>
                    <textarea name="description_ta" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-dark-surface/80 border border-gold-500/30 text-white placeholder-dark-muted focus:outline-none focus:border-gold-400" placeholder="பாரம்பரிய செய்முறை, நன்மைகள், பயன்பாட்டு முறைகள்...">{{ old('description_ta') }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-3 border-t border-gold-500/15">
                <x-global.components.input label="Display MRP (&#8377;)" name="mrp" type="number" step="0.01" required placeholder="250.00" :error="$errors->first('mrp')" />
                <x-global.components.input label="Product SKU (Leave blank to auto-generate)" name="sku" placeholder="GGL-WPO-01" :error="$errors->first('sku')" />
                <x-global.components.input label="HSN Code" name="hsn_code" placeholder="15155091" />
            </div>
        </div>

        <!-- Variants Management Card -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">2. Product Sizes &amp; Variants</h3>
                    <p class="text-xs text-dark-muted">Define pack sizes/weights with individual MRP pricing and stock units</p>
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
                            <th class="py-2 px-3">Variant SKU (Optional)</th>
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
                                    <input type="text" :name="'variants[' + idx + '][label]'" x-model="variant.label" required placeholder="e.g. 500 ml"
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" :name="'variants[' + idx + '][label_ta]'" x-model="variant.label_ta" placeholder="எ.கா. 500 மி.லி"
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs focus:outline-none focus:border-gold-400">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="text" :name="'variants[' + idx + '][sku]'" x-model="variant.sku" placeholder="Auto"
                                           class="w-full px-3 py-1.5 rounded bg-dark-surface border border-gold-500/30 text-white text-xs font-mono">
                                </td>
                                <td class="py-2.5 px-3">
                                    <input type="number" step="0.01" :name="'variants[' + idx + '][price]'" x-model="variant.price" required placeholder="210.00"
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

        <!-- Product Gallery Upload -->
        <div class="glass-card p-6 rounded-2xl border border-gold-500/20 space-y-4">
            <h3 class="font-heading text-sm font-semibold uppercase tracking-wider text-gold-400">3. Product Gallery Images</h3>
            <p class="text-xs text-dark-muted">Select high resolution product images (JPEG, PNG, WebP). First image will be used as primary thumbnail.</p>

            <div class="border-2 border-dashed border-gold-500/30 rounded-xl p-8 text-center bg-dark-surface/50 hover:bg-dark-surface/80 transition">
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
                        <option value="active">Active (Visible)</option>
                        <option value="draft">Draft</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_featured" class="text-xs text-white cursor-pointer font-medium">Featured Product</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_best_seller" value="1" id="is_best_seller" class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_best_seller" class="text-xs text-white cursor-pointer font-medium">Best Seller Badge</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_new" value="1" id="is_new" class="rounded bg-dark-surface border-gold-500/40 text-gold-500 focus:ring-0">
                    <label for="is_new" class="text-xs text-white cursor-pointer font-medium">New Arrival</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_offer" value="1" id="is_offer" class="rounded bg-dark-surface border-gold-500/40 text-amber-500 focus:ring-0">
                    <label for="is_offer" class="text-xs text-amber-300 cursor-pointer font-medium">Special Offer Deal</label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gold-500/15">
                <x-global.components.input label="Meta Title (English)" name="meta_title" placeholder="Traditional Cold-Pressed Oil | GGL™" />
                <x-global.components.input label="மெட்டா தலைப்பு (Meta Title in Tamil)" name="meta_title_ta" placeholder="பாரம்பரிய மரச்செக்கு எண்ணெய் | GGL™" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">Meta Description (English)</label>
                    <textarea name="meta_description" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="Clean 155 character search snippet..."></textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">மெட்டா விளக்கம் (Meta Description in Tamil)</label>
                    <textarea name="meta_description_ta" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="தேடுபொறிக்கான சுருக்கமான விளக்கம்..."></textarea>
                </div>
            </div>

            <div>
                <x-global.components.input label="Meta Keywords" name="meta_keywords" placeholder="oil, cold-pressed, pudukkottai, natural" />
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-4 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-lg border border-gold-500/20 text-dark-muted hover:text-white text-xs">Cancel</a>
            <x-global.components.button type="submit" variant="gold" size="lg">Save &amp; Publish Product</x-global.components.button>
        </div>

    </form>
</div>
@endsection
