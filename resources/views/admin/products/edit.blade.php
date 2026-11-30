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
            compare_price: '{{ $variant->compare_price ?? '' }}',
            price: '{{ $variant->price }}',
            stock: {{ $variant->stock }},
            is_default: {{ $variant->is_default ? 'true' : 'false' }}
        },
        @endforeach
    ],
    addVariant() {
        this.variants.push({ id: '', label: '', label_ta: '', sku: '', compare_price: '{{ $product->mrp }}', price: '{{ $product->selling_price ?? $product->mrp }}', stock: 10, is_default: false });
    },
    removeVariant(index) {
        if (this.variants.length > 1) {
            this.variants.splice(index, 1);
        }
    },
    toTamilUnit(str) {
        if (!str) return '';
        return str
            .replace(/\b(grams?|gms?|g)\b/gi, 'கிராம்')
            .replace(/\b(kilograms?|kgs?|kg)\b/gi, 'கிலோ')
            .replace(/\b(milliliters?|millilitres?|mls?|ml)\b/gi, 'மி.லி')
            .replace(/\b(liters?|litres?|ltrs?|ltr|l)\b/gi, 'லிட்டர்')
            .replace(/\b(pieces?|pcs?|pc)\b/gi, 'எண்ணிக்கை')
            .replace(/\b(packets?|packs?|pkts?|pkt)\b/gi, 'பாக்கெட்');
    }
}" class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-heading text-xl font-bold gold-gradient-text uppercase">{{ __('Edit Product') }}: {{ $product->name }}</h2>
            <p class="text-xs text-dark-muted mt-1">{{ __('SKU') }}: {{ $product->sku }} &bull; Slug: /product/{{ $product->slug }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('site.product.show', $product->slug) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-gold-500/30 text-xs text-gold-300 hover:bg-gold-500/10">
                {{ __('View on Store') }} &rarr;
            </a>
            <a href="{{ route('admin.products.index') }}" class="text-xs text-dark-muted hover:text-white">&larr; {{ __('Back to Products') }}</a>
        </div>
    </div>

    <!-- Active Gallery Management -->
    <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4 bg-white">
        <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-[#174D35]">{{ __('Current Gallery Images') }}</h3>
        
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
            @forelse($product->images as $img)
                <div class="relative group rounded-xl overflow-hidden border {{ $img->is_primary ? 'border-[#174D35] ring-2 ring-[#174D35]/30' : 'border-[#E5D5A5]' }} bg-[#F8F7F1] p-1 shadow-sm">
                    <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-24 object-cover rounded-lg">
                    
                    @if($img->is_primary)
                        <span class="absolute top-2 left-2 bg-[#174D35] text-white font-bold text-[9px] px-2 py-0.5 rounded shadow">
                            {{ __('Primary') }}
                        </span>
                    @else
                        <form method="POST" action="{{ route('admin.products.images.primary', [$product->id, $img->id]) }}" class="absolute top-2 left-2 opacity-0 group-hover:opacity-100 transition">
                            @csrf
                            <button type="submit" class="bg-white/95 hover:bg-[#174D35] text-[#174D35] hover:text-white text-[9px] px-2 py-0.5 rounded font-semibold border border-[#E5D5A5] shadow transition">
                                {{ __('Set Primary') }}
                            </button>
                        </form>
                    @endif

                    <!-- Delete Image (Allow removing any image, even if it is the only one) -->
                    <form method="POST" action="{{ route('admin.products.images.delete', [$product->id, $img->id]) }}" onsubmit="return confirm('Remove this image?');" class="absolute top-2 right-2 transition">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Remove Image" class="bg-red-600 hover:bg-red-700 text-white w-6 h-6 flex items-center justify-center rounded-full text-sm font-bold shadow-md transition">
                            &times;
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-full py-4 text-center border border-dashed border-[#E5D5A5] rounded-xl bg-[#F8F7F1]">
                    <p class="text-xs text-[#5C6658]">{{ __('No images currently assigned. Upload an image below.') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- General Info Card -->
        <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4 bg-white">
            <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-[#174D35]">{{ __('1. Basic Information') }}</h3>

                <!-- Language Switcher Tabs -->
                <div class="flex items-center gap-1.5 bg-[#EEF3ED] p-1 rounded-lg border border-[#E5D5A5]">
                    <button type="button" @click="activeTab = 'en'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition"
                            :class="activeTab === 'en' ? 'bg-[#174D35] text-white font-bold shadow-sm' : 'text-[#5C6658] hover:text-[#174D35]'">
                        {{ __('English') }}
                    </button>
                    <button type="button" @click="activeTab = 'ta'" 
                            class="px-3 py-1 rounded text-xs font-semibold transition flex items-center gap-1"
                            :class="activeTab === 'ta' ? 'bg-[#174D35] text-white font-bold shadow-sm' : 'text-[#5C6658] hover:text-[#174D35]'">
                        <span>தமிழ் (Tamil)</span>
                        @if($product->isMissingTamil(['name']))
                            <span class="text-[9px] px-1 rounded bg-amber-100 text-amber-800 font-bold border border-amber-300">{{ __('Missing') }}</span>
                        @else
                            <span class="text-[9px] px-1 rounded bg-emerald-100 text-emerald-800 font-bold border border-emerald-300">✓</span>
                        @endif
                    </button>
                </div>
            </div>

            <!-- English Fields -->
            <div x-show="activeTab === 'en'" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Product Name (English)" name="name" :value="$product->name" required :error="$errors->first('name')" />

                    <div>
                        <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">
                            {{ __('Category') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-sm focus:outline-none focus:border-[#174D35]">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->parent ? $cat->parent->name . ' → ' . $cat->name : $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="Ingredients (English)" name="ingredients" :value="$product->ingredients" />
                    <x-global.components.input label="Shelf Life" name="shelf_life" :value="$product->shelf_life" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">{{ __('Short Summary / Highlights (English)') }}</label>
                    <textarea name="short_description" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">{{ __('Detailed Description (English)') }}</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Tamil Fields -->
            <div x-show="activeTab === 'ta'" class="space-y-4" style="display: none;">
                <div class="p-3 rounded-lg bg-[#EEF3ED] border border-[#A4D678] text-xs text-[#174D35] flex items-center justify-between font-semibold">
                    <span>{{ __('Tamil content is automatically served to customers browsing in தமிழ் language.') }}</span>
                    <span class="font-mono text-[10px] text-[#5C6658]">{{ __('Fallback: English') }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-global.components.input label="பொருளின் பெயர் (Product Name in Tamil)" name="name_ta" :value="$product->name_ta" placeholder="எ.கா. பாரம்பரிய மரச்செக்கு நல்லெண்ணெய்" :error="$errors->first('name_ta')" />
                    <x-global.components.input label="பொருட்கள் (Ingredients in Tamil)" name="ingredients_ta" :value="$product->ingredients_ta" placeholder="100% தூய கருப்பு எள், பனை வெல்லம்" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">{{ __('Short Summary (Tamil)') }}</label>
                    <textarea name="short_description_ta" rows="2" class="w-full px-4 py-2 text-sm rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]" placeholder="தயாரிப்பின் சுருக்கமான சிறப்பம்சங்கள்...">{{ old('short_description_ta', $product->short_description_ta) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">{{ __('Detailed Description (Tamil)') }}</label>
                    <textarea name="description_ta" rows="5" class="w-full px-4 py-2 text-sm rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]" placeholder="பாரம்பரிய செய்முறை, நன்மைகள், பயன்பாட்டு முறைகள்...">{{ old('description_ta', $product->description_ta) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 border-t border-[#E5D5A5]">
                <div>
                    <label for="mrp" class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">
                        {{ __('MRP Price (₹)') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#174D35] font-bold text-sm pointer-events-none select-none">₹</span>
                        <input type="number" step="0.01" min="0" name="mrp" id="mrp" required placeholder="0.00" value="{{ old('mrp', $product->mrp) }}" data-label="MRP Price"
                               class="w-full pl-8 pr-4 py-2.5 rounded-lg bg-white border {{ $errors->has('mrp') ? 'border-red-500' : 'border-[#E5D5A5]' }} text-[#292D27] placeholder-[#8F998A] text-sm font-mono focus:outline-none focus:border-[#174D35]">
                    </div>
                    @error('mrp')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="selling_price" class="block text-xs uppercase tracking-wider text-[#174D35] font-heading font-bold">
                            {{ __('Sell Price (₹)') }}
                        </label>
                        <span class="text-[10px] text-emerald-800 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-300 font-mono font-bold">{{ __('(Offer Deal)') }}</span>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-[#174D35] font-bold text-sm pointer-events-none select-none">₹</span>
                        <input type="number" step="0.01" min="0" name="selling_price" id="selling_price" placeholder="e.g. 210.00" value="{{ old('selling_price', $product->selling_price) }}" data-label="Selling Price"
                               class="w-full pl-8 pr-4 py-2.5 rounded-lg bg-white border {{ $errors->has('selling_price') ? 'border-red-500' : 'border-[#E5D5A5]' }} text-[#292D27] placeholder-[#8F998A] text-sm font-mono focus:outline-none focus:border-[#174D35]">
                    </div>
                    @error('selling_price')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sku" class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">
                        {{ __('Product SKU') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="sku" id="sku" placeholder="e.g. GGL-WPO-01" value="{{ old('sku', $product->sku) }}" required data-label="Product SKU"
                           class="w-full px-4 py-2.5 rounded-lg bg-white border {{ $errors->has('sku') ? 'border-red-500' : 'border-[#E5D5A5]' }} text-[#292D27] placeholder-[#8F998A] text-sm font-mono focus:outline-none focus:border-[#174D35] uppercase">
                    @error('sku')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="hsn_code" class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">
                        {{ __('HSN Code') }}
                    </label>
                    <input type="text" name="hsn_code" id="hsn_code" placeholder="e.g. 15155091" value="{{ old('hsn_code', $product->hsn_code) }}" data-label="HSN Code"
                           class="w-full px-4 py-2.5 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] text-sm font-mono focus:outline-none focus:border-[#174D35]">
                    @error('hsn_code')
                        <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Variants Management Card -->
        <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4 bg-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-[#174D35]">{{ __('2. Product Sizes & Variants') }}</h3>
                    <p class="text-xs text-[#5C6658]">{{ __('Modify existing variant pricing and stock quantities or add new size packs') }}</p>
                </div>
                <button type="button" @click="addVariant()" class="btn-gold px-3.5 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5 shadow-sm transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>{{ __('Add Variant') }}</span>
                </button>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#E5D5A5] bg-white">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="text-[#174D35] uppercase font-heading bg-[#EEF3ED] border-b border-[#E5D5A5] text-[11px] tracking-wider whitespace-nowrap font-bold">
                            <th class="py-3 px-3">{{ __('Size / Weight (EN)') }} <span class="text-red-500">*</span></th>
                            <th class="py-3 px-3">{{ __('Size / Weight (TA)') }}</th>
                            <th class="py-3 px-3">{{ __('Variant SKU') }}</th>
                            <th class="py-3 px-3">{{ __('MRP Price (₹)') }}</th>
                            <th class="py-3 px-3">{{ __('Sell Price (₹)') }} <span class="text-red-500">*</span></th>
                            <th class="py-3 px-3">{{ __('Stock Units') }} <span class="text-red-500">*</span></th>
                            <th class="py-3 px-3 text-center">{{ __('Default?') }}</th>
                            <th class="py-3 px-3 text-center">{{ __('Remove') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3ED] bg-white">
                        <template x-for="(variant, idx) in variants" :key="idx">
                            <tr class="hover:bg-[#F8F7F1] transition">
                                <td class="py-2.5 px-3 align-middle">
                                    <input type="hidden" :name="'variants[' + idx + '][id]'" :value="variant.id">
                                    <input type="text" :name="'variants[' + idx + '][label]'" x-model="variant.label" 
                                           @input="if(!variant.label_ta || variant.label_ta === variant.label) variant.label_ta = toTamilUnit(variant.label)"
                                           required placeholder="e.g. 500 ml" data-label="Variant Size / Weight"
                                           class="w-full px-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-xs focus:outline-none focus:border-[#174D35] transition">
                                </td>
                                <td class="py-2.5 px-3 align-middle">
                                    <input type="text" :name="'variants[' + idx + '][label_ta]'" x-model="variant.label_ta" placeholder="எ.கா. 500 மி.லி" data-label="அளவு (தமிழ்)"
                                           class="w-full px-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-xs focus:outline-none focus:border-[#174D35] transition font-tamil">
                                </td>
                                <td class="py-2.5 px-3 align-middle">
                                    <input type="text" :name="'variants[' + idx + '][sku]'" x-model="variant.sku" placeholder="Auto-generated" data-label="Variant SKU"
                                           class="w-full px-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-xs font-mono focus:outline-none focus:border-[#174D35] transition uppercase">
                                </td>
                                <td class="py-2.5 px-3 align-middle">
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-[#5C6658] font-bold text-xs pointer-events-none select-none">₹</span>
                                        <input type="number" step="0.01" min="0" :name="'variants[' + idx + '][compare_price]'" x-model="variant.compare_price" placeholder="e.g. 250.00" data-label="Variant MRP"
                                               class="w-full pl-6 pr-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#5C6658] font-mono text-xs focus:text-[#292D27] focus:outline-none focus:border-[#174D35] transition">
                                    </div>
                                </td>
                                <td class="py-2.5 px-3 align-middle">
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-[#174D35] font-bold text-xs pointer-events-none select-none">₹</span>
                                        <input type="number" step="0.01" min="0" :name="'variants[' + idx + '][price]'" x-model="variant.price" required placeholder="e.g. 210.00" data-label="Selling Price"
                                               class="w-full pl-6 pr-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#174D35] text-xs font-mono font-bold focus:outline-none focus:border-[#174D35] transition">
                                    </div>
                                </td>
                                <td class="py-2.5 px-3 align-middle">
                                    <input type="number" min="0" :name="'variants[' + idx + '][stock]'" x-model="variant.stock" required placeholder="0" data-label="Stock Units"
                                           class="w-20 px-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-xs font-mono font-bold focus:outline-none focus:border-[#174D35] transition">
                                </td>
                                <td class="py-2.5 px-3 text-center align-middle">
                                    <label class="inline-flex items-center justify-center cursor-pointer p-1">
                                        <input type="radio" name="default_variant_radio" :value="idx" :checked="variant.is_default"
                                               @change="variants.forEach((v, i) => v.is_default = (i === idx))"
                                               class="text-[#174D35] bg-white border-[#E5D5A5] focus:ring-0 cursor-pointer w-4 h-4">
                                    </label>
                                    <input type="hidden" :name="'variants[' + idx + '][is_default]'" :value="variant.is_default ? 1 : 0">
                                </td>
                                <td class="py-2.5 px-3 text-center align-middle">
                                    <button type="button" @click="removeVariant(idx)" 
                                            class="w-7 h-7 rounded-lg inline-flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-100 border border-red-200 transition cursor-pointer"
                                            title="Remove this variant">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add More Gallery Images -->
        <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4 bg-white">
            <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-[#174D35]">{{ __('3. Upload Additional Images') }}</h3>
            <p class="text-xs text-[#5C6658]">{{ __('Select additional product images (JPEG, PNG, WebP) to append to the gallery.') }}</p>
            <div class="border-2 border-dashed border-[#E5D5A5] hover:border-[#174D35] rounded-2xl p-6 text-center bg-[#F8F7F1] hover:bg-[#EEF3ED] transition">
                <div class="flex flex-col items-center justify-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-[#174D35]">{{ __('Choose image files to add to gallery') }}</span>
                    <input type="file" name="images[]" multiple accept="image/*" class="w-full max-w-md text-xs text-[#5C6658] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#174D35] file:text-white hover:file:bg-[#376B48] cursor-pointer">
                </div>
            </div>
        </div>

        <!-- Merchandising Flags & SEO -->
        <div class="glass-card p-6 rounded-2xl border border-[#E5D5A5] space-y-4 bg-white">
            <h3 class="font-heading text-sm font-bold uppercase tracking-wider text-[#174D35]">{{ __('4. Status & Search Engine Optimization') }}</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-2">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-[#174D35] font-heading mb-1.5 font-bold">{{ __('Publish Status') }}</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] text-xs focus:border-[#174D35]">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>{{ __('Active (Visible)') }}</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-[#E5D5A5] text-[#174D35] bg-white focus:ring-0">
                    <label for="is_featured" class="text-xs text-[#292D27] cursor-pointer font-semibold">{{ __('Featured Product') }}</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_best_seller" value="1" id="is_best_seller" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded border-[#E5D5A5] text-[#174D35] bg-white focus:ring-0">
                    <label for="is_best_seller" class="text-xs text-[#292D27] cursor-pointer font-semibold">{{ __('Best Seller Badge') }}</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_new" value="1" id="is_new" {{ old('is_new', $product->is_new) ? 'checked' : '' }} class="rounded border-[#E5D5A5] text-[#174D35] bg-white focus:ring-0">
                    <label for="is_new" class="text-xs text-[#292D27] cursor-pointer font-semibold">{{ __('New Arrival') }}</label>
                </div>

                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_offer" value="1" id="is_offer" {{ old('is_offer', $product->is_offer) ? 'checked' : '' }} class="rounded border-[#E5D5A5] text-[#174D35] bg-white focus:ring-0">
                    <label for="is_offer" class="text-xs text-[#174D35] cursor-pointer font-semibold">{{ __('Special Offer Deal') }}</label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-gold-500/15">
                <x-global.components.input label="Meta Title (English)" name="meta_title" :value="$product->meta_title" />
                <x-global.components.input label="மெட்டா தலைப்பு (Meta Title in Tamil)" name="meta_title_ta" :value="$product->meta_title_ta" placeholder="பாரம்பரிய மரச்செக்கு எண்ணெய் | GGL™" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">{{ __('Meta Description (English)') }}</label>
                    <textarea name="meta_description" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400">{{ old('meta_description', $product->meta_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gold-400 font-heading mb-1.5 font-semibold">{{ __('Meta Description (Tamil)') }}</label>
                    <textarea name="meta_description_ta" rows="2" class="w-full px-4 py-2 text-xs rounded-lg bg-dark-surface border border-gold-500/30 text-white focus:outline-none focus:border-gold-400" placeholder="தேடுபொறிக்கான சுருக்கமான விளக்கம்...">{{ old('meta_description_ta', $product->meta_description_ta) }}</textarea>
                </div>
            </div>

            <div>
                <x-global.components.input label="Meta Keywords" name="meta_keywords" :value="$product->meta_keywords" />
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="flex items-center justify-end gap-4 pt-4">
            <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-lg border border-gold-500/20 text-dark-muted hover:text-white text-xs">{{ __('Cancel') }}</a>
            <x-global.components.button type="submit" variant="gold" size="lg">{{ __('Update Product') }}</x-global.components.button>
        </div>

    </form>
</div>
@endsection
