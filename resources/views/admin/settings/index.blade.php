@extends('admin.layouts.admin', ['title' => 'Store & Business Settings'])

@section('content')
<div x-data="{ 
    activeTab: 'general',
    testPhone: '{{ $settings['phone_1'] }}',
    smsTesting: false,
    smsTestResult: '',
    smsTestSuccess: true,
    async sendTestSms() {
        if (!this.testPhone) return;
        this.smsTesting = true;
        this.smsTestResult = '';
        try {
            const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');
            const res = await fetch('{{ route('admin.settings.test-sms') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ phone: this.testPhone })
            });
            const data = await res.json();
            this.smsTestSuccess = data.success;
            this.smsTestResult = data.message;
        } catch (e) {
            this.smsTestSuccess = false;
            this.smsTestResult = 'Network or server error sending test SMS: ' + e.message;
        } finally {
            this.smsTesting = false;
        }
    },
    testEmailAddr: '{{ $settings['admin_notification_email'] }}',
    emailTesting: false,
    emailTestResult: '',
    emailTestSuccess: true,
    async sendTestEmail() {
        if (!this.testEmailAddr) return;
        this.emailTesting = true;
        this.emailTestResult = '';
        try {
            const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');
            const res = await fetch('{{ route('admin.settings.test-email') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token || ''
                },
                body: JSON.stringify({ email: this.testEmailAddr })
            });
            const data = await res.json();
            this.emailTestSuccess = data.success;
            this.emailTestResult = data.message;
        } catch (e) {
            this.emailTestSuccess = false;
            this.emailTestResult = 'Network error testing SMTP: ' + e.message;
        } finally {
            this.emailTesting = false;
        }
    }
}" class="space-y-6">

    <!-- Top Header Strip -->
    <div class="glass-card p-6 rounded-2xl border border-gold-500/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Configuration Hub</span>
                <h1 class="text-xl font-heading font-bold gold-gradient-text">Store &amp; System Settings</h1>
            </div>
            <p class="text-xs text-dark-muted mt-1">Manage payments, SMS gateway, order email alerts, brand assets, and operations in one unified panel.</p>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 p-1 bg-surface-elevated/80 rounded-xl border border-gold-500/20 text-xs">
            <button type="button" @click="activeTab = 'general'" :class="activeTab === 'general' ? 'bg-[#174D35] text-white font-bold border border-gold-500/40 shadow-sm' : 'text-dark-muted hover:text-dark-text'" class="px-3.5 py-2 rounded-lg transition">
                1. Brand &amp; Store
            </button>
            <button type="button" @click="activeTab = 'payments'" :class="activeTab === 'payments' ? 'bg-[#174D35] text-white font-bold border border-gold-500/40 shadow-sm' : 'text-dark-muted hover:text-dark-text'" class="px-3.5 py-2 rounded-lg transition flex items-center gap-1.5">
                <span>2. Payments (Razorpay/COD)</span>
                <span class="w-2 h-2 rounded-full {{ $settings['razorpay_enabled'] == '1' || $settings['cod_enabled'] == '1' ? 'bg-green-400' : 'bg-red-400' }}"></span>
            </button>
            <button type="button" @click="activeTab = 'sms'" :class="activeTab === 'sms' ? 'bg-[#174D35] text-white font-bold border border-gold-500/40 shadow-sm' : 'text-dark-muted hover:text-dark-text'" class="px-3.5 py-2 rounded-lg transition flex items-center gap-1.5">
                <span>3. SMS &amp; DLT</span>
                <span class="w-2 h-2 rounded-full {{ $settings['sms_enabled'] == '1' ? 'bg-green-400' : 'bg-yellow-400' }}"></span>
            </button>
            <button type="button" @click="activeTab = 'email'" :class="activeTab === 'email' ? 'bg-[#174D35] text-white font-bold border border-gold-500/40 shadow-sm' : 'text-dark-muted hover:text-dark-text'" class="px-3.5 py-2 rounded-lg transition flex items-center gap-1.5">
                <span>4. SMTP &amp; Alerts</span>
                <span class="w-2 h-2 rounded-full {{ $settings['admin_email_alert_enabled'] == '1' ? 'bg-green-400' : 'bg-yellow-400' }}"></span>
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl border border-green-500/40 bg-green-500/10 text-green-300 text-xs flex items-center gap-3">
            <svg class="w-5 h-5 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf

        <!-- TAB 1: BRAND IDENTITY & STORE -->
        <div x-show="activeTab === 'general'" x-cloak class="space-y-6">
            
            <!-- Brand Identity & Logos -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">Brand Identity &amp; Logos</h2>
                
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
                        <span class="block font-bold text-dark-text">Dark Background Logo (Header/Footer)</span>
                        <div class="h-20 bg-black rounded-lg border border-gold-500/30 flex items-center justify-center p-2">
                            <img src="{{ asset($settings['logo_dark']) }}" alt="Logo Dark" class="h-full w-auto object-contain">
                        </div>
                        <div>
                            <label class="block text-[11px] text-dark-muted mb-1">Upload New Dark Logo</label>
                            <input type="file" name="logo_dark_file" accept="image/*" class="w-full text-xs text-dark-muted file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-gold-500/20 file:text-gold-300">
                        </div>
                    </div>

                    <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/40 space-y-3">
                        <span class="block font-bold text-dark-text">Light Background Logo (Invoices / Emails)</span>
                        <div class="h-20 bg-white rounded-lg border border-gold-500/30 flex items-center justify-center p-2">
                            <img src="{{ asset($settings['logo_light']) }}" alt="Logo Light" class="h-full w-auto object-contain">
                        </div>
                        <div>
                            <label class="block text-[11px] text-dark-muted mb-1">Upload New Light Logo</label>
                            <input type="file" name="logo_light_file" accept="image/*" class="w-full text-xs text-dark-muted file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-gold-500/20 file:text-gold-300">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Legal Entity & Registrations -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">Business Registrations &amp; Proprietorship</h2>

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
                        <label class="block text-dark-muted mb-1 font-medium">GSTIN (Displayed in footer &amp; invoices) *</label>
                        <input type="text" name="gstin" value="{{ old('gstin', $settings['gstin']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">FSSAI Licence Number (Displayed in footer)</label>
                        <input type="text" name="fssai_licence" value="{{ old('fssai_licence', $settings['fssai_licence']) }}" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Physical Business Address *</label>
                    <input type="text" name="address" value="{{ old('address', $settings['address']) }}" required class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <!-- Contact & Social Channels -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">Contact &amp; Social Channels</h2>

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

            <!-- Operations & Guest Toggles -->
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-4">
                <h2 class="text-xs font-heading font-bold gold-gradient-text uppercase tracking-wider border-b border-gold-500/15 pb-2">Store Operations &amp; Inventory Triggers</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                    <div>
                        <label class="block text-dark-muted mb-1 font-medium">Low-Stock Alert Threshold *</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required min="1" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        <span class="text-[10px] text-dark-muted mt-1 block">Variants with stock &le; this number trigger inventory warning on dashboard.</span>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <input type="checkbox" name="guest_checkout" id="guest_toggle" value="1" {{ $settings['guest_checkout'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500">
                        <div>
                            <label for="guest_toggle" class="font-bold text-dark-text cursor-pointer block">Allow Guest Checkout</label>
                            <span class="text-[10px] text-dark-muted">When enabled, customers can buy natural products without mandatory account sign-up.</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- TAB 2: PAYMENTS (RAZORPAY & COD) - S.No 15 -->
        <div x-show="activeTab === 'payments'" x-cloak class="space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Module 15</span>
                        <h2 class="text-sm font-heading font-bold gold-gradient-text uppercase tracking-wider">Payment Options (Razorpay Online Gateway &amp; Cash on Delivery)</h2>
                    </div>
                    <p class="text-xs text-dark-muted mt-1">Configure client Live Razorpay credentials, switch between Test and Live mode, and easily toggle Cash on Delivery.</p>
                </div>

                <!-- Toggles Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-surface-elevated/60 border border-gold-500/20">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="razorpay_enabled" id="rzp_toggle" value="1" {{ $settings['razorpay_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500 w-4 h-4">
                        <div>
                            <label for="rzp_toggle" class="font-bold text-dark-text cursor-pointer block">Enable Online Payment (Razorpay)</label>
                            <span class="text-[10px] text-dark-muted">Accept UPI, Credit/Debit Cards, Netbanking, and Wallets at checkout.</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="cod_enabled" id="cod_toggle" value="1" {{ $settings['cod_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500 w-4 h-4">
                        <div>
                            <label for="cod_toggle" class="font-bold text-dark-text cursor-pointer block">Enable Cash on Delivery (COD)</label>
                            <span class="text-[10px] text-dark-muted">Allow customers to pay in cash upon doorstep delivery.</span>
                        </div>
                    </div>
                </div>

                <!-- Razorpay Gateway Credentials -->
                <div class="p-5 rounded-xl border border-gold-500/30 bg-surface-elevated/40 space-y-4">
                    <div class="flex items-center justify-between border-b border-gold-500/15 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-dark-text">Razorpay Gateway Configuration</span>
                            <span class="px-2 py-0.5 rounded text-[9px] uppercase font-bold tracking-wider {{ $settings['razorpay_mode'] === 'live' ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30' }}">
                                Current Mode: {{ strtoupper($settings['razorpay_mode']) }}
                            </span>
                        </div>
                        <a href="https://dashboard.razorpay.com/#/access/api-keys" target="_blank" class="text-gold-400 hover:underline text-[11px] flex items-center gap-1">
                            <span>Get Keys from Razorpay Dashboard</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Gateway Environment Mode *</label>
                            <select name="razorpay_mode" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                                <option value="test" {{ $settings['razorpay_mode'] === 'test' ? 'selected' : '' }}>Test Mode (rzp_test_... for Sandbox)</option>
                                <option value="live" {{ $settings['razorpay_mode'] === 'live' ? 'selected' : '' }}>Live Mode (rzp_live_... for Real Money)</option>
                            </select>
                            <span class="text-[10px] text-dark-muted mt-1 block">Switch to Live Mode when launching the production store.</span>
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Razorpay Key ID (Key ID)</label>
                            <input type="text" name="razorpay_key_id" value="{{ old('razorpay_key_id', $settings['razorpay_key_id']) }}" placeholder="rzp_live_xxxxxxxxxxxxxx" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">Starts with `rzp_test_` or `rzp_live_`.</span>
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Razorpay Key Secret (Key Secret)</label>
                            <input type="password" name="razorpay_key_secret" value="{{ old('razorpay_key_secret', $settings['razorpay_key_secret']) }}" placeholder="••••••••••••••••••••" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">Stored securely in database / env cache.</span>
                        </div>
                    </div>
                </div>

                <!-- COD Limit Configuration -->
                <div class="p-5 rounded-xl border border-gold-500/20 bg-surface-elevated/30 space-y-3">
                    <span class="block font-bold text-dark-text">Cash on Delivery (COD) Safeguards</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Maximum Allowed Order Value for COD (₹)</label>
                            <input type="number" name="cod_max_amount" value="{{ old('cod_max_amount', $settings['cod_max_amount']) }}" min="100" step="50" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">Orders above this limit will require online pre-payment to minimize returns.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: SMS & DLT NOTIFICATIONS - S.No 20 & 21 -->
        <div x-show="activeTab === 'sms'" x-cloak class="space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Modules 20 &amp; 21</span>
                        <h2 class="text-sm font-heading font-bold gold-gradient-text uppercase tracking-wider">SMS Gateway &amp; DLT Templates (Order Confirmation, Shipped, Delivered)</h2>
                    </div>
                    <p class="text-xs text-dark-muted mt-1">Connect your Indian SMS Gateway (Fast2SMS, MSG91, Textlocal) and manage TRAI DLT approved template headers and message bodies.</p>
                </div>

                <!-- Master Toggle -->
                <div class="p-4 rounded-xl bg-surface-elevated/60 border border-gold-500/20 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="sms_enabled" id="sms_main_toggle" value="1" {{ $settings['sms_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500 w-4 h-4">
                        <div>
                            <label for="sms_main_toggle" class="font-bold text-dark-text cursor-pointer block">SMS Service Active</label>
                            <span class="text-[10px] text-dark-muted">Dispatch automated SMS alerts to customer mobile numbers upon Order Confirmation, Shipped, and Delivered.</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-dark-muted text-xs">Preferred Language:</label>
                        <select name="sms_language" class="bg-surface-elevated border border-gold-500/30 rounded-lg px-2.5 py-1 text-xs text-dark-text focus:outline-none">
                            <option value="en" {{ $settings['sms_language'] === 'en' ? 'selected' : '' }}>English</option>
                            <option value="ta" {{ $settings['sms_language'] === 'ta' ? 'selected' : '' }}>தமிழ் (Tamil)</option>
                            <option value="both" {{ $settings['sms_language'] === 'both' ? 'selected' : '' }}>Bilingual (Eng + தமிழ்)</option>
                        </select>
                    </div>
                </div>

                <!-- Gateway Provider Details -->
                <div class="p-5 rounded-xl border border-gold-500/30 bg-surface-elevated/40 space-y-4">
                    <span class="block font-bold text-dark-text border-b border-gold-500/15 pb-2">SMS Gateway Provider Credentials</span>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Gateway Provider *</label>
                            <select name="sms_provider" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                                <option value="log" {{ $settings['sms_provider'] === 'log' ? 'selected' : '' }}>Local Log Driver (Simulated in storage/logs)</option>
                                <option value="fast2sms" {{ $settings['sms_provider'] === 'fast2sms' ? 'selected' : '' }}>Fast2SMS (DLT / Quick SMS)</option>
                                <option value="msg91" {{ $settings['sms_provider'] === 'msg91' ? 'selected' : '' }}>MSG91 (Flow API)</option>
                                <option value="textlocal" {{ $settings['sms_provider'] === 'textlocal' ? 'selected' : '' }}>Textlocal India</option>
                                <option value="generic_http" {{ $settings['sms_provider'] === 'generic_http' ? 'selected' : '' }}>Generic HTTP API Gateway</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">API Key / Auth Token</label>
                            <input type="text" name="sms_api_key" value="{{ old('sms_api_key', $settings['sms_api_key']) }}" placeholder="Enter SMS Gateway API Key" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Sender ID / Header (6 Characters)</label>
                            <input type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $settings['sms_sender_id']) }}" maxlength="6" placeholder="GGLIND" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono uppercase focus:border-gold-400 focus:outline-none">
                            <span class="text-[10px] text-dark-muted mt-1 block">DLT Approved 6-alpha header (e.g. GGLIND, GGLEAF).</span>
                        </div>
                    </div>
                </div>

                <!-- DLT Templates & Message Bodies -->
                <div class="space-y-4">
                    <span class="block font-bold text-dark-text border-b border-gold-500/15 pb-2">DLT Template IDs &amp; Texts</span>

                    <!-- Template 1: Order Confirmation (S.No 20) -->
                    <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/30 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-gold-400">1. Order Confirmation SMS (ஆர்டர் உறுதிப்படுத்தல்)</span>
                            <div class="flex items-center gap-2">
                                <label class="text-[11px] text-dark-muted">DLT Template ID (TE ID):</label>
                                <input type="text" name="sms_dlt_order_confirm" value="{{ old('sms_dlt_order_confirm', $settings['sms_dlt_order_confirm']) }}" placeholder="1207161..." class="bg-surface-elevated border border-gold-500/30 rounded-lg px-2.5 py-1 text-xs text-dark-text font-mono w-44 focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">English Message Body</label>
                                <textarea name="sms_template_order_confirm" rows="2" placeholder="Dear {customer_name}, your Golden Green Leaf order #{order_number} for Rs.{total} is confirmed! - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_confirm', $settings['sms_template_order_confirm']) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">தமிழ் செய்தி (Tamil Message Body)</label>
                                <textarea name="sms_template_order_confirm_ta" rows="2" placeholder="அன்புள்ள {customer_name}, உங்கள் Golden Green Leaf ஆர்டர் #{order_number} (ரூ.{total}) உறுதியானது! - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_confirm_ta', $settings['sms_template_order_confirm_ta']) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Template 2: Order Shipped (S.No 21) -->
                    <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/30 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-gold-400">2. Order Shipped SMS (பார்சல் அனுப்பப்பட்டது)</span>
                            <div class="flex items-center gap-2">
                                <label class="text-[11px] text-dark-muted">DLT Template ID (TE ID):</label>
                                <input type="text" name="sms_dlt_order_shipped" value="{{ old('sms_dlt_order_shipped', $settings['sms_dlt_order_shipped']) }}" placeholder="1207162..." class="bg-surface-elevated border border-gold-500/30 rounded-lg px-2.5 py-1 text-xs text-dark-text font-mono w-44 focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">English Message Body</label>
                                <textarea name="sms_template_order_shipped" rows="2" placeholder="Dear {customer_name}, your Golden Green Leaf order #{order_number} has been SHIPPED via {courier}. Tracking: {tracking}. Delivered soon! - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_shipped', $settings['sms_template_order_shipped']) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">தமிழ் செய்தி (Tamil Message Body)</label>
                                <textarea name="sms_template_order_shipped_ta" rows="2" placeholder="அன்புள்ள {customer_name}, உங்கள் Golden Green Leaf ஆர்டர் #{order_number} அனுப்பப்பட்டுவிட்டது ({courier} - {tracking}). - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_shipped_ta', $settings['sms_template_order_shipped_ta']) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Template 3: Order Delivered (S.No 21) -->
                    <div class="p-4 rounded-xl border border-gold-500/20 bg-surface-elevated/30 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-gold-400">3. Order Delivered SMS (டெலிவரி செய்யப்பட்டது)</span>
                            <div class="flex items-center gap-2">
                                <label class="text-[11px] text-dark-muted">DLT Template ID (TE ID):</label>
                                <input type="text" name="sms_dlt_order_delivered" value="{{ old('sms_dlt_order_delivered', $settings['sms_dlt_order_delivered']) }}" placeholder="1207163..." class="bg-surface-elevated border border-gold-500/30 rounded-lg px-2.5 py-1 text-xs text-dark-text font-mono w-44 focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">English Message Body</label>
                                <textarea name="sms_template_order_delivered" rows="2" placeholder="Dear {customer_name}, your Golden Green Leaf order #{order_number} has been DELIVERED! Thank you for choosing pure natural harvest. - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_delivered', $settings['sms_template_order_delivered']) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[11px] text-dark-muted mb-1">தமிழ் செய்தி (Tamil Message Body)</label>
                                <textarea name="sms_template_order_delivered_ta" rows="2" placeholder="அன்புள்ள {customer_name}, உங்கள் Golden Green Leaf ஆர்டர் #{order_number} வெற்றிகரமாக டெலிவரி செய்யப்பட்டது! நன்றி! - GGL" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl p-2.5 text-dark-text focus:outline-none text-xs">{{ old('sms_template_order_delivered_ta', $settings['sms_template_order_delivered_ta']) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test SMS Tool -->
                <div class="p-4 rounded-xl border border-gold-500/30 bg-surface-elevated/40 space-y-3">
                    <span class="block font-bold text-dark-text">Test SMS Gateway Connectivity</span>
                    <p class="text-[11px] text-dark-muted">Send a live test verification SMS directly to your phone to ensure your SMS Gateway API Key and DLT Sender ID are functioning.</p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="w-full sm:w-72">
                            <input type="text" x-model="testPhone" placeholder="Enter 10-digit mobile number" class="w-full bg-surface-elevated border border-gold-500/30 rounded-xl px-3.5 py-2 text-dark-text font-mono text-xs focus:outline-none">
                        </div>
                        <button type="button" @click="sendTestSms" :disabled="smsTesting" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold shrink-0">
                            <span x-text="smsTesting ? 'Sending SMS...' : 'Send Test SMS Now'"></span>
                        </button>
                    </div>

                    <template x-if="smsTestResult">
                        <div class="p-3 rounded-lg text-xs" :class="smsTestSuccess ? 'bg-green-500/10 text-green-300 border border-green-500/30' : 'bg-red-500/10 text-red-300 border border-red-500/30'">
                            <span x-text="smsTestResult"></span>
                        </div>
                    </template>
                </div>

            </div>
        </div>

        <!-- TAB 4: SMTP & ADMIN ORDER ALERTS - S.No 22 -->
        <div x-show="activeTab === 'email'" x-cloak class="space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-6">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gold-500/10 text-gold-400 border border-gold-500/30">Module 22</span>
                        <h2 class="text-sm font-heading font-bold gold-gradient-text uppercase tracking-wider">Admin Order Alert &amp; Company SMTP Settings</h2>
                    </div>
                    <p class="text-xs text-dark-muted mt-1">Configure company email SMTP details. The store manager automatically receives an instant HTML order summary email whenever a new customer order is placed.</p>
                </div>

                <!-- Toggles & Recipient -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-surface-elevated/60 border border-gold-500/20">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="admin_email_alert_enabled" id="adm_email_toggle" value="1" {{ $settings['admin_email_alert_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500 w-4 h-4">
                        <div>
                            <label for="adm_email_toggle" class="font-bold text-dark-text cursor-pointer block">Admin Order Email Alert</label>
                            <span class="text-[10px] text-dark-muted">Send immediate order notification with customer address and items to store admin.</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="customer_order_email_enabled" id="cust_email_toggle" value="1" {{ $settings['customer_order_email_enabled'] == '1' ? 'checked' : '' }} class="rounded border-gold-500/30 text-gold-500 bg-surface-elevated focus:ring-gold-500 w-4 h-4">
                        <div>
                            <label for="cust_email_toggle" class="font-bold text-dark-text cursor-pointer block">Customer Order Confirmation Email</label>
                            <span class="text-[10px] text-dark-muted">Send automated branded order confirmation receipt to the customer's email.</span>
                        </div>
                    </div>
                </div>

                <!-- Admin Notification Recipient -->
                <div>
                    <label class="block text-dark-muted mb-1 font-medium">Admin Notification Recipient Email (Where orders are received) *</label>
                    <input type="email" name="admin_notification_email" value="{{ old('admin_notification_email', $settings['admin_notification_email']) }}" required placeholder="sreekarkuvelagencies@gmail.com" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                    <span class="text-[10px] text-dark-muted mt-1 block">New orders placed by customers will trigger an email notification to this address.</span>
                </div>

                <!-- Outgoing SMTP Server Configuration -->
                <div class="p-5 rounded-xl border border-gold-500/30 bg-surface-elevated/40 space-y-4">
                    <span class="block font-bold text-dark-text border-b border-gold-500/15 pb-2">Outgoing SMTP Server Credentials</span>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Mailer *</label>
                            <select name="mail_mailer" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                                <option value="smtp" {{ $settings['mail_mailer'] === 'smtp' ? 'selected' : '' }}>SMTP (Default)</option>
                                <option value="sendmail" {{ $settings['mail_mailer'] === 'sendmail' ? 'selected' : '' }}>Sendmail (Server)</option>
                                <option value="log" {{ $settings['mail_mailer'] === 'log' ? 'selected' : '' }}>Log Driver (Testing)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-dark-muted mb-1 font-medium">SMTP Host *</label>
                            <input type="text" name="mail_host" value="{{ old('mail_host', $settings['mail_host']) }}" required placeholder="mail.doxainfoplus.com or smtp.gmail.com" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">SMTP Port *</label>
                            <input type="number" name="mail_port" value="{{ old('mail_port', $settings['mail_port']) }}" required placeholder="465" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Encryption</label>
                            <select name="mail_encryption" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                                <option value="ssl" {{ $settings['mail_encryption'] === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                                <option value="tls" {{ $settings['mail_encryption'] === 'tls' ? 'selected' : '' }}>TLS / STARTTLS (Port 587)</option>
                                <option value="none" {{ $settings['mail_encryption'] === 'none' ? 'selected' : '' }}>None (Port 25)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">SMTP Username / Email</label>
                            <input type="text" name="mail_username" value="{{ old('mail_username', $settings['mail_username']) }}" placeholder="admin@doxainfoplus.com" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">SMTP Password</label>
                            <input type="password" name="mail_password" value="{{ old('mail_password', $settings['mail_password']) }}" placeholder="••••••••••••" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text font-mono focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Sender Email Address (From Email) *</label>
                            <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']) }}" required placeholder="admin@doxainfoplus.com" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-dark-muted mb-1 font-medium">Sender Name (From Name) *</label>
                            <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}" required placeholder="Golden Green Leaf" class="w-full bg-surface-elevated/70 border border-gold-500/30 rounded-xl px-3.5 py-2.5 text-dark-text focus:border-gold-400 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Test SMTP Tool -->
                <div class="p-4 rounded-xl border border-gold-500/30 bg-surface-elevated/40 space-y-3">
                    <span class="block font-bold text-dark-text">Test Outgoing SMTP Email Connection</span>
                    <p class="text-[11px] text-dark-muted">Send a live test email to verify SMTP handshake, authentication, and inbox delivery.</p>

                    <div class="flex flex-col sm:flex-row items-center gap-3">
                        <div class="w-full sm:w-80">
                            <input type="email" x-model="testEmailAddr" placeholder="Enter recipient email address" class="w-full bg-surface-elevated border border-gold-500/30 rounded-xl px-3.5 py-2 text-dark-text text-xs focus:outline-none">
                        </div>
                        <button type="button" @click="sendTestEmail" :disabled="emailTesting" class="btn-gold px-4 py-2 rounded-xl text-xs font-bold shrink-0">
                            <span x-text="emailTesting ? 'Connecting to SMTP...' : 'Send Test Email Now'"></span>
                        </button>
                    </div>

                    <template x-if="emailTestResult">
                        <div class="p-3 rounded-lg text-xs" :class="emailTestSuccess ? 'bg-green-500/10 text-green-300 border border-green-500/30' : 'bg-red-500/10 text-red-300 border border-red-500/30'">
                            <span x-text="emailTestResult"></span>
                        </div>
                    </template>
                </div>

            </div>
        </div>

        <!-- Global Save Action -->
        <div class="flex items-center justify-between p-4 rounded-2xl bg-surface-elevated border border-gold-500/20">
            <span class="text-xs text-dark-muted">Settings are immediately cached and applied to live checkout &amp; notifications.</span>
            <button type="submit" class="btn-gold px-8 py-3 rounded-xl font-bold shadow-gold text-xs flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>Save All Store Settings</span>
            </button>
        </div>

    </form>
</div>
@endsection
