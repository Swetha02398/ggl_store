@extends('admin.layouts.admin', ['title' => 'Product Offers Management'])

@section('content')
<div x-data="{
    createModal: false,
    editModal: false,
    viewModal: false,
    viewOffer: null,
    productsList: {{ Js::from($products) }},
    openView(offer) {
        this.viewOffer = offer;
        this.viewModal = true;
    },
    activeOffer: {
        id: null,
        product_id: '',
        title: '',
        title_ta: '',
        badge_text: '',
        badge_text_ta: '',
        type: 'percentage',
        discount_value: '',
        description: '',
        description_ta: '',
        starts_at: '',
        expires_at: '',
        is_active: 1
    },
    newOffer: {
        product_id: '',
        title: '',
        title_ta: '',
        badge_text: '',
        badge_text_ta: '',
        type: 'percentage',
        discount_value: '',
        description: '',
        description_ta: '',
        starts_at: '',
        expires_at: '',
        is_active: 1
    },

    getSelectedProduct(productId) {
        if (!productId) return null;
        return this.productsList.find(p => p.id == productId) || null;
    },

    calcDiscount(productId, type, val) {
        const prod = this.getSelectedProduct(productId);
        if (!prod || !val || isNaN(val)) {
            return { original: 0, discount: 0, offer: 0, percent: 0 };
        }
        const orig = parseFloat(prod.price) || 0;
        const discountVal = parseFloat(val) || 0;
        let discount = 0;
        let percent = 0;

        if (type === 'percentage') {
            percent = Math.min(100, Math.max(0, discountVal));
            discount = (orig * percent) / 100;
        } else {
            discount = Math.min(orig, Math.max(0, discountVal));
            percent = orig > 0 ? Math.round((discount / orig) * 100) : 0;
        }

        const offer = Math.max(0, orig - discount);
        return {
            original: orig.toFixed(2),
            discount: discount.toFixed(2),
            offer: offer.toFixed(2),
            percent: Math.round(percent)
        };
    },

    openEdit(offer) {
        this.activeOffer = {
            id: offer.id,
            product_id: offer.product_id,
            title: offer.title,
            title_ta: offer.title_ta || '',
            badge_text: offer.badge_text || '',
            badge_text_ta: offer.badge_text_ta || '',
            type: offer.type || 'percentage',
            discount_value: offer.discount_value,
            description: offer.description || '',
            description_ta: offer.description_ta || '',
            starts_at: offer.starts_at ? offer.starts_at.replace(' ', 'T').substring(0, 16) : '',
            expires_at: offer.expires_at ? offer.expires_at.replace(' ', 'T').substring(0, 16) : '',
            is_active: offer.is_active ? 1 : 0
        };
        this.editModal = true;
    }
}" class="space-y-6">

    <!-- Top Header -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/30">Promotions</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Product Offers & Special Deals</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Configure percentage or flat price cuts for products, with live discount calculation, badges, and storefront showcase.</p>
        </div>
        <div>
            <button @click="createModal = true" class="btn-gold px-4 py-2 text-xs font-semibold rounded-xl flex items-center gap-2 shadow-gold-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Create New Offer</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass-card p-4 rounded-xl border border-gold-500/20">
        <form method="GET" action="{{ route('admin.offers.index') }}" class="admin-filter-form grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="sm:col-span-2 lg:col-span-3 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search offer title, product name or SKU..." 
                       class="w-full pl-9 pr-4 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] placeholder-[#8F998A] focus:outline-none focus:border-[#174D35]">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-[#8F998A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <div>
                <select name="type" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Discount Types</option>
                    <option value="percentage" {{ request('type') == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="fixed" {{ request('type') == 'fixed' ? 'selected' : '' }}>Flat Amount (₹)</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-[#E5D5A5] text-[#292D27] focus:outline-none focus:border-[#174D35]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive / Paused</option>
                </select>
            </div>
            <div class="admin-filter-actions flex items-center gap-1.5 w-full min-w-0">
                <button type="submit" class="admin-filter-btn flex-1 min-w-0 py-2 px-2 rounded-lg bg-[#174D35] text-white hover:bg-[#376B48] border border-[#174D35] text-xs font-semibold transition cursor-pointer text-center">Filter</button>
                <a href="{{ route('admin.offers.index') }}" class="admin-filter-reset flex-1 min-w-0 py-2 px-2 rounded-lg bg-white text-[#174D35] hover:bg-[#EEF3ED] border border-[#E5D5A5] text-xs font-medium transition text-center">Clear</a>
            </div>
        </form>
    </div>

    <!-- Offers Table Container -->
    <div class="glass-card rounded-2xl border border-gold-500/20 overflow-hidden" id="admin-table-container">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="w-16 text-center">S.No</th>
                        <th>Product</th>
                        <th>Offer Title &amp; Badge</th>
                        <th>Discount Type</th>
                        <th>Original → Offer Price</th>
                        <th>Validity</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offers as $offer)
                        @php
                            $prod = $offer->product;
                            $calc = $offer->computeDiscount((float) ($offer->original_price ?? $prod?->display_price ?? 0));
                        @endphp
                        <tr>
                            <td class="text-center font-mono text-xs text-[#9A6B15] font-bold">
                                {{ ($offers->currentPage() - 1) * $offers->perPage() + $loop->iteration }}
                            </td>
                            <!-- Product -->
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $prod?->image_url ?? asset('images/products/placeholder.svg') }}" 
                                         alt="{{ $prod?->name }}" 
                                         class="w-12 h-12 rounded-lg object-cover border border-[#E5D5A5] bg-white shrink-0 shadow-sm">
                                    <div>
                                        <a href="{{ route('admin.products.show', $offer->product_id) }}" class="font-bold text-[#174D35] hover:text-[#376B48] transition text-sm" title="View Product Details">
                                            {{ $prod?->name ?? 'Deleted Product' }}
                                        </a>
                                        <div class="text-[11px] text-[#5C6658] font-mono flex items-center gap-2 mt-0.5">
                                            <span>SKU: {{ $prod?->sku ?? 'N/A' }}</span>
                                            <span>•</span>
                                            <span>{{ $prod?->category?->name ?? 'General' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Title & Badge -->
                            <td class="p-3.5">
                                <div>
                                    <div class="font-semibold text-[#174D35] flex items-center gap-2 text-sm">
                                        <span>{{ $offer->title }}</span>
                                    </div>
                                    @if($offer->title_ta)
                                        <div class="text-[11px] text-[#5C6658] font-tamil">{{ $offer->title_ta }}</div>
                                    @endif
                                    @if($offer->badge_text)
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded bg-[#FAF4E5] text-[#8A641A] border border-[#E5D5A5] text-[10px] font-bold uppercase tracking-wider">
                                            {{ $offer->badge_text }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Discount Type & Value -->
                            <td class="p-3.5">
                                <div class="space-y-1">
                                    @if($offer->type === 'percentage')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#EEF3ED] text-[#174D35] border border-[#A4D678]">
                                            <span>{{ (int) round($offer->discount_value) }}% OFF</span>
                                        </span>
                                        <div class="text-[10px] text-[#5C6658]">Percentage cut</div>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-bold bg-[#EFF6FF] text-[#1E40AF] border border-[#BFDBFE]">
                                            <span>₹{{ number_format($offer->discount_value, 2) }} FLAT OFF</span>
                                        </span>
                                        <div class="text-[10px] text-[#5C6658]">Fixed amount cut</div>
                                    @endif
                                </div>
                            </td>

                            <!-- Price Calculation -->
                            <td class="p-3.5">
                                <div>
                                    <div class="flex items-baseline gap-2 font-mono">
                                        <span class="line-through text-[#5C6658] text-xs">₹{{ number_format($offer->original_price, 2) }}</span>
                                        <span class="font-bold text-sm text-[#174D35]">₹{{ number_format($offer->offer_price, 2) }}</span>
                                    </div>
                                    <div class="text-[11px] text-[#174D35] font-semibold mt-0.5">
                                        Save ₹{{ number_format($offer->calculated_discount, 2) }} ({{ $calc['discount_percent'] }}% saved)
                                    </div>
                                </div>
                            </td>

                            <!-- Validity -->
                            <td class="p-3.5">
                                <div class="text-[11px] space-y-0.5 text-[#5C6658] font-mono">
                                    @if($offer->starts_at)
                                        <div>From: <span class="text-[#292D27] font-semibold">{{ $offer->starts_at->format('d M Y') }}</span></div>
                                    @endif
                                    @if($offer->expires_at)
                                        <div>Till: <span class="{{ $offer->expires_at->isPast() ? 'text-red-600 font-bold' : 'text-[#292D27] font-semibold' }}">{{ $offer->expires_at->format('d M Y') }}</span></div>
                                        @if($offer->expires_at->isPast())
                                            <span class="inline-block px-1.5 py-0.2 rounded text-[9px] bg-red-100 text-red-700 border border-red-300">Expired</span>
                                        @endif
                                    @else
                                        <span class="text-[#174D35] font-semibold text-[10px]">No Expiration</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="p-3.5 text-center">
                                <button type="button" 
                                        data-toggle-status="{{ route('admin.offers.toggle-status', $offer->id) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold cursor-pointer transition {{ $offer->is_active ? 'bg-leaf-500/15 text-leaf-300 border border-leaf-500/30 hover:bg-leaf-500/25' : 'bg-red-500/15 text-red-300 border border-red-500/30 hover:bg-red-500/25' }}"
                                        title="Click to toggle status">
                                    {{ $offer->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>

                            <!-- Actions -->
                            <td class="p-3.5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click='openView(@json($offer))' class="p-1.5 rounded-lg text-[#174D35] hover:text-[#376B48] hover:bg-[#EEF3ED] border border-transparent hover:border-[#E5D5A5] transition cursor-pointer" title="View Offer Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button @click='openEdit(@json($offer))' class="p-1.5 rounded-lg text-dark-muted hover:text-gold-300 hover:bg-gold-500/10 border border-transparent hover:border-gold-500/20 transition cursor-pointer" title="Edit Offer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form method="POST" action="{{ route('admin.offers.destroy', $offer->id) }}" onsubmit="return confirm('Are you sure you want to delete this offer? Product prices will revert back to normal.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-dark-muted hover:text-red-400 hover:bg-red-500/10 border border-transparent hover:border-red-500/20 transition cursor-pointer" title="Delete Offer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-dark-muted">
                                <div class="w-12 h-12 mx-auto rounded-full bg-gold-500/10 border border-gold-500/20 flex items-center justify-center text-gold-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="text-sm font-semibold text-dark-text">No Product Offers Found</div>
                                <p class="text-xs text-dark-muted mt-1">Click "Create New Offer" above to configure your first product deal.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($offers->hasPages())
            <div class="p-4 border-t border-gold-500/10">
                {{ $offers->links() }}
            </div>
        @endif
    </div>

    <!-- ==================== CREATE OFFER MODAL ==================== -->
    <div x-show="createModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4" 
         style="display: none;">
        
        <div @click.away="createModal = false" class="glass-card max-w-2xl w-full rounded-2xl border border-gold-500/30 shadow-gold-glow p-6 space-y-5 bg-dark-bg/95 my-8">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-4">
                <div>
                    <h3 class="text-lg font-heading font-bold gold-gradient-text">Create Product Offer</h3>
                    <p class="text-xs text-dark-muted mt-0.5">Select a product and configure percentage or fixed discount with live calculation.</p>
                </div>
                <button @click="createModal = false" class="text-dark-muted hover:text-dark-text p-1 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('admin.offers.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Product Selection -->
                <div>
                    <label class="block text-xs font-semibold text-dark-text mb-1.5">
                        Select Product for Offer <span class="text-red-400">*</span>
                    </label>
                    <select name="product_id" 
                            x-model="newOffer.product_id" 
                            required 
                            class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                        <option value="">-- Choose a product --</option>
                        <template x-for="p in productsList" :key="p.id">
                            <option :value="p.id" x-text="`${p.name} (SKU: ${p.sku}) — Current Price: ₹${p.price}`"></option>
                        </template>
                    </select>
                </div>

                <!-- Offer Title (EN & TA) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Offer Title (English) <span class="text-red-400">*</span></label>
                        <input type="text" name="title" x-model="newOffer.title" required placeholder="e.g. Weekend Super Savings" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Offer Title (Tamil)</label>
                        <input type="text" name="title_ta" x-model="newOffer.title_ta" placeholder="எ.கா. வார இறுதி சிறப்பு தள்ளுபடி" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none font-tamil">
                    </div>
                </div>

                <!-- Discount Type & Value -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Discount Type <span class="text-red-400">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center justify-center gap-2 p-2 rounded-xl border cursor-pointer transition text-xs font-semibold"
                                   :class="newOffer.type === 'percentage' ? 'border-amber-400 bg-amber-500/20 text-amber-300' : 'border-gold-500/20 bg-surface-elevated text-dark-muted'">
                                <input type="radio" name="type" value="percentage" x-model="newOffer.type" class="sr-only">
                                <span>Percentage (%)</span>
                            </label>
                            <label class="flex items-center justify-center gap-2 p-2 rounded-xl border cursor-pointer transition text-xs font-semibold"
                                   :class="newOffer.type === 'fixed' ? 'border-amber-400 bg-amber-500/20 text-amber-300' : 'border-gold-500/20 bg-surface-elevated text-dark-muted'">
                                <input type="radio" name="type" value="fixed" x-model="newOffer.type" class="sr-only">
                                <span>Fixed Amount (₹)</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">
                            <span x-text="newOffer.type === 'percentage' ? 'Percentage Discount (%)' : 'Flat Discount (₹)'"></span>
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0.01" :max="newOffer.type === 'percentage' ? 100 : null" name="discount_value" x-model="newOffer.discount_value" required placeholder="e.g. 20" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                            <span class="absolute right-3 top-2 text-xs font-bold text-gold-400" x-text="newOffer.type === 'percentage' ? '%' : '₹'"></span>
                        </div>
                    </div>
                </div>

                <!-- LIVE REAL-TIME DISCOUNT CALCULATION BOX -->
                <div x-show="newOffer.product_id && newOffer.discount_value > 0" 
                     x-transition 
                     class="p-4 rounded-xl bg-gradient-to-r from-amber-500/10 via-gold-500/10 to-amber-500/5 border border-amber-500/30">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-400 mb-2 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        <span>Live Calculation Preview</span>
                    </div>
                    <template x-if="newOffer.product_id && newOffer.discount_value > 0">
                        <div x-data="{ calc: calcDiscount(newOffer.product_id, newOffer.type, newOffer.discount_value) }" class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                            <div class="p-2 rounded-lg bg-[#F8F7F1] border border-[#E5D5A5]">
                                <div class="text-[10px] text-[#5C6658] uppercase font-semibold">Original Price</div>
                                <div class="text-sm font-bold text-[#5C6658] line-through font-mono" x-text="`₹${calc.original}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-red-50 border border-red-200">
                                <div class="text-[10px] text-red-700 uppercase font-semibold">Discount Cut</div>
                                <div class="text-sm font-bold text-red-600 font-mono" x-text="`- ₹${calc.discount}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-[#FAF4E5] border border-[#E5D5A5]">
                                <div class="text-[10px] text-[#8A641A] font-bold uppercase">Customer Pays</div>
                                <div class="text-base font-extrabold text-[#174D35] font-mono" x-text="`₹${calc.offer}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-[#EEF3ED] border border-[#A4D678]">
                                <div class="text-[10px] text-[#174D35] font-bold uppercase">Customer Saves</div>
                                <div class="text-sm font-bold text-[#174D35] font-mono" x-text="`${calc.percent}% OFF`"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Badge Text (EN & TA) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Badge Text (English)</label>
                        <input type="text" name="badge_text" x-model="newOffer.badge_text" placeholder="e.g. 20% OFF or LIMITED DEAL" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Badge Text (Tamil)</label>
                        <input type="text" name="badge_text_ta" x-model="newOffer.badge_text_ta" placeholder="எ.கா. 20% தள்ளுபடி" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text placeholder-dark-muted/50 focus:border-gold-400 focus:outline-none font-tamil">
                    </div>
                </div>

                <!-- Start & End Date -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Starts At (Optional)</label>
                        <input type="datetime-local" name="starts_at" x-model="newOffer.starts_at" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Expires At (Optional)</label>
                        <input type="datetime-local" name="expires_at" x-model="newOffer.expires_at" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>

                <!-- Optional Banner Image -->
                <div>
                    <label class="block text-xs font-semibold text-dark-text mb-1">Custom Offer Banner Image (Optional)</label>
                    <input type="file" name="banner_image" accept="image/*" class="w-full text-xs text-dark-muted file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30 cursor-pointer">
                </div>

                <!-- Active Status -->
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="new_is_active" name="is_active" value="1" checked class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 border-gold-500/30 bg-surface-elevated">
                    <label for="new_is_active" class="text-xs text-dark-text font-medium cursor-pointer">
                        Activate this offer immediately on storefront
                    </label>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-xs rounded-xl border border-gold-500/20 text-dark-muted hover:text-dark-text cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="btn-gold px-5 py-2 text-xs font-semibold rounded-xl cursor-pointer">
                        Save &amp; Apply Offer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== EDIT OFFER MODAL ==================== -->
    <div x-show="editModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4" 
         style="display: none;">
        
        <div @click.away="editModal = false" class="glass-card max-w-2xl w-full rounded-2xl border border-gold-500/30 shadow-gold-glow p-6 space-y-5 bg-dark-bg/95 my-8">
            <div class="flex items-center justify-between border-b border-gold-500/20 pb-4">
                <div>
                    <h3 class="text-lg font-heading font-bold gold-gradient-text">Edit Product Offer</h3>
                    <p class="text-xs text-dark-muted mt-0.5">Update discount rates, validity dates or active status.</p>
                </div>
                <button @click="editModal = false" class="text-dark-muted hover:text-dark-text p-1 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form method="POST" :action="`{{ url('admin/offers') }}/${activeOffer.id}`" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Product Selection -->
                <div>
                    <label class="block text-xs font-semibold text-dark-text mb-1.5">
                        Product <span class="text-red-400">*</span>
                    </label>
                    <select name="product_id" 
                            x-model="activeOffer.product_id" 
                            required 
                            class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                        <template x-for="p in productsList" :key="p.id">
                            <option :value="p.id" :selected="p.id == activeOffer.product_id" x-text="`${p.name} (SKU: ${p.sku}) — Current Price: ₹${p.price}`"></option>
                        </template>
                    </select>
                </div>

                <!-- Offer Title (EN & TA) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Offer Title (English) <span class="text-red-400">*</span></label>
                        <input type="text" name="title" x-model="activeOffer.title" required class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Offer Title (Tamil)</label>
                        <input type="text" name="title_ta" x-model="activeOffer.title_ta" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none font-tamil">
                    </div>
                </div>

                <!-- Discount Type & Value -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Discount Type <span class="text-red-400">*</span></label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center justify-center gap-2 p-2 rounded-xl border cursor-pointer transition text-xs font-semibold"
                                   :class="activeOffer.type === 'percentage' ? 'border-amber-400 bg-amber-500/20 text-amber-300' : 'border-gold-500/20 bg-surface-elevated text-dark-muted'">
                                <input type="radio" name="type" value="percentage" x-model="activeOffer.type" class="sr-only">
                                <span>Percentage (%)</span>
                            </label>
                            <label class="flex items-center justify-center gap-2 p-2 rounded-xl border cursor-pointer transition text-xs font-semibold"
                                   :class="activeOffer.type === 'fixed' ? 'border-amber-400 bg-amber-500/20 text-amber-300' : 'border-gold-500/20 bg-surface-elevated text-dark-muted'">
                                <input type="radio" name="type" value="fixed" x-model="activeOffer.type" class="sr-only">
                                <span>Fixed Amount (₹)</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">
                            <span x-text="activeOffer.type === 'percentage' ? 'Percentage Discount (%)' : 'Flat Discount (₹)'"></span>
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.01" min="0.01" :max="activeOffer.type === 'percentage' ? 100 : null" name="discount_value" x-model="activeOffer.discount_value" required class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                            <span class="absolute right-3 top-2 text-xs font-bold text-gold-400" x-text="activeOffer.type === 'percentage' ? '%' : '₹'"></span>
                        </div>
                    </div>
                </div>

                <!-- LIVE REAL-TIME DISCOUNT CALCULATION BOX (EDIT) -->
                <div x-show="activeOffer.product_id && activeOffer.discount_value > 0" 
                     x-transition 
                     class="p-4 rounded-xl bg-gradient-to-r from-amber-500/10 via-gold-500/10 to-amber-500/5 border border-amber-500/30">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-400 mb-2 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        <span>Live Calculation Preview</span>
                    </div>
                    <template x-if="activeOffer.product_id && activeOffer.discount_value > 0">
                        <div x-data="{ calc: calcDiscount(activeOffer.product_id, activeOffer.type, activeOffer.discount_value) }" class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                            <div class="p-2 rounded-lg bg-[#F8F7F1] border border-[#E5D5A5]">
                                <div class="text-[10px] text-[#5C6658] uppercase font-semibold">Original Price</div>
                                <div class="text-sm font-bold text-[#5C6658] line-through font-mono" x-text="`₹${calc.original}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-red-50 border border-red-200">
                                <div class="text-[10px] text-red-700 uppercase font-semibold">Discount Cut</div>
                                <div class="text-sm font-bold text-red-600 font-mono" x-text="`- ₹${calc.discount}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-[#FAF4E5] border border-[#E5D5A5]">
                                <div class="text-[10px] text-[#8A641A] font-bold uppercase">Customer Pays</div>
                                <div class="text-base font-extrabold text-[#174D35] font-mono" x-text="`₹${calc.offer}`"></div>
                            </div>
                            <div class="p-2 rounded-lg bg-[#EEF3ED] border border-[#A4D678]">
                                <div class="text-[10px] text-[#174D35] font-bold uppercase">Customer Saves</div>
                                <div class="text-sm font-bold text-[#174D35] font-mono" x-text="`${calc.percent}% OFF`"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Badge Text (EN & TA) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Badge Text (English)</label>
                        <input type="text" name="badge_text" x-model="activeOffer.badge_text" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Badge Text (Tamil)</label>
                        <input type="text" name="badge_text_ta" x-model="activeOffer.badge_text_ta" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none font-tamil">
                    </div>
                </div>

                <!-- Start & End Date -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Starts At (Optional)</label>
                        <input type="datetime-local" name="starts_at" x-model="activeOffer.starts_at" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-dark-text mb-1">Expires At (Optional)</label>
                        <input type="datetime-local" name="expires_at" x-model="activeOffer.expires_at" class="w-full bg-surface-elevated border border-gold-500/20 rounded-xl px-3 py-2 text-xs text-dark-text focus:border-gold-400 focus:outline-none">
                    </div>
                </div>

                <!-- Optional Banner Image -->
                <div>
                    <label class="block text-xs font-semibold text-dark-text mb-1">Replace Offer Banner Image (Optional)</label>
                    <input type="file" name="banner_image" accept="image/*" class="w-full text-xs text-dark-muted file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/20 file:text-gold-300 hover:file:bg-gold-500/30 cursor-pointer">
                </div>

                <!-- Active Status -->
                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="edit_is_active" name="is_active" value="1" :checked="activeOffer.is_active == 1" class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 border-gold-500/30 bg-surface-elevated">
                    <label for="edit_is_active" class="text-xs text-dark-text font-medium cursor-pointer">
                        Active offer on storefront
                    </label>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gold-500/20">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-xs rounded-xl border border-gold-500/20 text-dark-muted hover:text-dark-text cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="btn-gold px-5 py-2 text-xs font-semibold rounded-xl cursor-pointer">
                        Update Offer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Single Data View Modal for Offer -->
    <div x-show="viewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="viewModal = false" class="glass-card max-w-xl w-full rounded-2xl border border-gold-500/30 p-6 shadow-gold space-y-5 bg-white text-[#292D27]">
            <div class="flex items-center justify-between border-b border-[#E5D5A5] pb-3">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-[#EEF3ED] border border-[#E5D5A5] flex items-center justify-center text-[#174D35]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-[#174D35]">Product Deal & Offer Details</h3>
                        <p class="text-[11px] text-[#5C6658] font-mono">Offer ID #<span x-text="viewOffer?.id"></span></p>
                    </div>
                </div>
                <button type="button" @click="viewModal = false" class="p-1 rounded-lg text-[#5C6658] hover:text-[#174D35] hover:bg-[#EEF3ED] transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <template x-if="viewOffer">
                <div class="space-y-4 text-xs">
                    <!-- Product & Offer Header Card -->
                    <div class="p-3.5 rounded-xl bg-[#EEF3ED] border border-[#A4D678] flex items-start gap-3">
                        <template x-if="viewOffer.product && viewOffer.product.primary_image">
                            <img :src="viewOffer.product.primary_image.url" :alt="viewOffer.product.name" class="w-14 h-14 object-cover rounded-lg border border-[#E5D5A5] bg-white shrink-0">
                        </template>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#174D35] text-white" x-text="viewOffer.badge_text || 'Special Deal'"></span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                      :class="viewOffer.is_active ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300'"
                                      x-text="viewOffer.is_active ? 'Active on Store' : 'Inactive / Paused'">
                                </span>
                            </div>
                            <h4 class="font-bold text-[#174D35] text-sm truncate" x-text="viewOffer.title"></h4>
                            <p class="text-[#5C6658] text-xs font-medium" x-text="viewOffer.product ? viewOffer.product.name : 'No linked product'"></p>
                        </div>
                    </div>

                    <!-- Price Calculations Highlights -->
                    <div class="grid grid-cols-3 gap-2.5 p-3.5 rounded-xl bg-[#F8F7F1] border border-[#E5D5A5] text-center font-mono">
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Original Price</span>
                            <span class="line-through text-[#8F998A] text-xs" x-text="'₹' + Number(viewOffer.original_price).toFixed(2)"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block mb-1">Discount Cut</span>
                            <span class="font-bold text-[#9A6B15] text-xs" x-text="viewOffer.type === 'percentage' ? (viewOffer.discount_value + '% Off') : ('₹' + Number(viewOffer.discount_value).toFixed(2) + ' Flat')"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#174D35] uppercase font-bold block mb-1">Offer Price</span>
                            <span class="font-extrabold text-[#174D35] text-sm" x-text="'₹' + Number(viewOffer.offer_price).toFixed(2)"></span>
                        </div>
                    </div>

                    <!-- Validity & Info Grid -->
                    <div class="grid grid-cols-2 gap-3 p-3 rounded-xl border border-[#E5D5A5] bg-white">
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Start Date</span>
                            <span class="text-xs font-mono text-[#292D27]" x-text="viewOffer.starts_at ? new Date(viewOffer.starts_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : 'Immediate'"></span>
                        </div>
                        <div>
                            <span class="text-[10px] text-[#5C6658] uppercase font-bold block">End / Expiry Date</span>
                            <span class="text-xs font-mono font-semibold" 
                                  :class="(viewOffer.expires_at && new Date(viewOffer.expires_at) < new Date()) ? 'text-red-600' : 'text-[#292D27]'"
                                  x-text="viewOffer.expires_at ? new Date(viewOffer.expires_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : 'Never Expires'"></span>
                        </div>
                        <template x-if="viewOffer.title_ta">
                            <div class="col-span-2 pt-2 border-t border-[#E5D5A5]">
                                <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Tamil Title</span>
                                <span class="text-xs font-tamil text-[#292D27]" x-text="viewOffer.title_ta"></span>
                            </div>
                        </template>
                        <template x-if="viewOffer.description">
                            <div class="col-span-2 pt-2 border-t border-[#E5D5A5]">
                                <span class="text-[10px] text-[#5C6658] uppercase font-bold block">Offer Description</span>
                                <p class="text-xs text-[#292D27] mt-0.5 leading-relaxed" x-text="viewOffer.description"></p>
                            </div>
                        </template>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-[#E5D5A5] flex items-center justify-between">
                        <button type="button" @click="openEdit(viewOffer); viewModal = false;" class="btn-gold px-4 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            <span>Edit Offer</span>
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
