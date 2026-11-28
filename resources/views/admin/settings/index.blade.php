@extends('admin.layouts.admin', ['title' => 'Store & Business Settings'])

@section('content')
<div class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Configuration</span>
            <h1 class="text-xl font-heading font-bold gold-gradient-text">Store & Brand Settings</h1>
        </div>
        <p class="text-xs text-dark-muted mt-1">Manage brand identity, logos, business registrations, communication channels, and inventory triggers.</p>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf

        <!-- 1. Brand Identity & Logo Uploads -->
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">1. Brand Identity & Logos</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Brand Name *</label>
                    <input type="text" name="brand_name" value="{{ old('brand_name', $settings['brand_name']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Brand Tagline (English)</label>
                    <input type="text" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">பிராண்ட் வாசகம் (Tagline in Tamil)</label>
                    <input type="text" name="brand_tagline_ta" value="{{ old('brand_tagline_ta', $settings['brand_tagline_ta'] ?? '') }}" placeholder="தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <!-- Logo Upload Slots (Light & Dark) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/40 space-y-3">
                    <span class="block font-bold text-dark-text">Dark Background Logo (Default Header/Footer)</span>
                    <div class="h-20 bg-black rounded-lg border border-gold-500/30 flex items-center justify-center p-2">
                        <img src="{{ asset($settings['logo_dark']) }}" alt="Logo Dark" class="h-full w-auto object-contain">
                    </div>
                    <div>
                        <label class="block text-[11px] text-dark-muted mb-1">Upload New Dark Logo (Overrides default)</label>
                        <input type="file" name="logo_dark_file" accept="image/*" class="w-full text-xs text-dark-muted file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-gold-500/20 file:text-gold-300">
                    </div>
                </div>

                <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/40 space-y-3">
                    <span class="block font-bold text-dark-text">Light Background Logo (Invoices / Emails)</span>
                    <div class="h-20 bg-white rounded-lg border border-gold-500/30 flex items-center justify-center p-2">
                        <img src="{{ asset($settings['logo_light']) }}" alt="Logo Light" class="h-full w-auto object-contain">
                    </div>
                    <div>
                        <label class="block text-[11px] text-dark-muted mb-1">Upload New Light Logo (Overrides default)</label>
                        <input type="file" name="logo_light_file" accept="image/*" class="w-full text-xs text-dark-muted file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-gold-500/20 file:text-gold-300">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Legal Entity & Registrations -->
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">2. Business Registrations & Proprietorship</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Registered Proprietorship Firm Name *</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Proprietor / Owner Name *</label>
                    <input type="text" name="owner_name" value="{{ old('owner_name', $settings['owner_name']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">GSTIN (Displayed in footer & invoices) *</label>
                    <input type="text" name="gstin" value="{{ old('gstin', $settings['gstin']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">FSSAI Licence Number (Displayed in footer)</label>
                    <input type="text" name="fssai_licence" value="{{ old('fssai_licence', $settings['fssai_licence']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-dark-muted mb-1 font-medium">Physical Address *</label>
                <input type="text" name="address" value="{{ old('address', $settings['address']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
            </div>
        </div>

        <!-- 3. Contact & Social Channels -->
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">3. Contact & Social Channels</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Phone 1 (Orders / Primary) *</label>
                    <input type="text" name="phone_1" value="{{ old('phone_1', $settings['phone_1']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Phone 2 (Helpline)</label>
                    <input type="text" name="phone_2" value="{{ old('phone_2', $settings['phone_2']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Primary Business Email *</label>
                    <input type="email" name="email" value="{{ old('email', $settings['email']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Customer Support Email *</label>
                    <input type="email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3 py-2 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">WhatsApp Number (e.g. 918089881225)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3 py-2 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- 4. Operations, Triggers & Toggles -->
        <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
            <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">4. Operations & System Toggles</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-center">
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Low-Stock Alert Threshold *</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required min="1" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                    <span class="text-[10px] text-dark-muted mt-1 block">Variants with stock &le; this number trigger inventory warning.</span>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <input type="checkbox" name="guest_checkout" id="guest_toggle" value="1" {{ $settings['guest_checkout'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <div>
                        <label for="guest_toggle" class="font-bold text-dark-text cursor-pointer block">Allow Guest Checkout</label>
                        <span class="text-[10px] text-dark-muted">When off, customers must log in to place orders.</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <input type="checkbox" name="sms_enabled" id="sms_toggle" value="1" {{ $settings['sms_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                    <div>
                        <label for="sms_toggle" class="font-bold text-dark-text cursor-pointer block">SMS Confirmation Active</label>
                        <span class="text-[10px] text-dark-muted">Send order verification SMS via configured provider.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="submit" class="btn-gold px-8 py-3 rounded-xl font-bold shadow-gold text-xs">
                Save All Store Settings
            </button>
        </div>

    </form>
</div>
@endsection
