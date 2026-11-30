@extends('site.layouts.app', ['title' => __('Contact') . ' | Golden Green Leaf (GGL™) Pudukkottai'])

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Breadcrumb & Header -->
    <div class="mb-10 text-center max-w-2xl mx-auto">
        <span class="text-xs uppercase font-mono tracking-widest text-[#174D35] font-bold">{{ __('Direct Farm Support') }}</span>
        <h1 class="text-3xl sm:text-4xl font-heading font-bold text-[#174D35] mt-1">{{ __('Get in Touch With Us') }}</h1>
        <p class="text-xs sm:text-sm text-[#5C6658] mt-2 leading-relaxed">{{ __('Have a question regarding our traditional wood chekku oils, Nilgiri teas, or delivery timelines? Our team in Pudukkottai is ready to assist you.') }}</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="max-w-4xl mx-auto mb-8 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-700 text-xs flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-700 font-bold ml-4">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 max-w-5xl mx-auto">
        
        <!-- Left Column: Business Details & Contact Channels (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 shadow-gold-sm space-y-5">
                <h2 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider border-b border-[#E5D5A5] pb-2">{{ __('Facility & Head Office') }}</h2>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-[#5C6658] text-[10px] uppercase font-mono block font-semibold">{{ __('Registered Office') }}</span>
                        <p class="font-bold text-[#174D35] mt-0.5 text-sm">{{ __('Sree Karkuvel Agencies') }}</p>
                        <p class="text-[#292D27] mt-0.5 leading-relaxed">{{ __($contact['address']) }}</p>
                    </div>

                    <div class="pt-2 border-t border-gold-500/10">
                        <span class="text-[#5C6658] text-[10px] uppercase font-mono block font-semibold">{{ __('Orders & Helpline:') }}</span>
                        <p class="mt-1">
                            <a href="tel:{{ $contact['phone_1'] }}" class="text-[#174D35] font-mono font-bold hover:underline block text-sm">+91 {{ $contact['phone_1'] }}</a>
                            @if(!empty($contact['phone_2']))
                                <a href="tel:{{ $contact['phone_2'] }}" class="text-[#174D35] font-mono font-bold hover:underline block mt-0.5 text-sm">+91 {{ $contact['phone_2'] }}</a>
                            @endif
                        </p>
                    </div>

                    <div class="pt-2 border-t border-gold-500/10">
                        <span class="text-[#5C6658] text-[10px] uppercase font-mono block font-semibold">{{ __('Email:') }}</span>
                        <p class="mt-1 space-y-0.5">
                            <a href="mailto:{{ $contact['support_email'] }}" class="text-[#174D35] font-semibold hover:underline block">{{ $contact['support_email'] }}</a>
                            <a href="mailto:{{ $contact['email'] }}" class="text-[#5C6658] hover:text-[#174D35] block">{{ $contact['email'] }}</a>
                        </p>
                    </div>

                    <div class="pt-2 border-t border-gold-500/10 flex items-center justify-between text-[11px] font-mono text-[#5C6658]">
                        <span>GSTIN: <strong class="text-[#174D35]">{{ $contact['gstin'] }}</strong></span>
                        <span>FSSAI: <strong class="text-[#174D35]">{{ $contact['fssai'] }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Enquiry Form (7 cols) -->
        <div class="lg:col-span-7">
            <div class="glass-card rounded-2xl border border-gold-500/20 p-6 sm:p-8 shadow-gold-sm">
                <h2 class="text-xs font-heading font-bold text-[#174D35] uppercase tracking-wider border-b border-[#E5D5A5] pb-2 mb-4">{{ __('Send Enquiry') }}</h2>

                <form method="POST" action="{{ route('site.contact.submit') }}" class="space-y-4 text-xs">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[#292D27] mb-1 font-semibold">{{ __('Name') }} *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="{{ __('Subha M') }}" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none focus:ring-1 focus:ring-[#174D35]">
                            @error('name')<span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-[#292D27] mb-1 font-semibold">{{ __('Phone Number') }} *</label>
                            <div class="relative">
                                <span class="absolute left-3 top-2.5 text-[#5C6658] font-mono font-medium">+91</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="10" placeholder="9876543210" class="w-full bg-white border border-[#E5D5A5] rounded-xl pl-12 pr-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none focus:ring-1 focus:ring-[#174D35] font-mono">
                            </div>
                            @error('phone')<span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[#292D27] mb-1 font-semibold">{{ __('Email Address') }} *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="customer@example.com" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none focus:ring-1 focus:ring-[#174D35]">
                            @error('email')<span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-[#292D27] mb-1 font-semibold">{{ __('Subject') }}</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ __('Order status / Product question') }}" class="w-full bg-white border border-[#E5D5A5] rounded-xl px-3.5 py-2.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none focus:ring-1 focus:ring-[#174D35]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[#292D27] mb-1 font-semibold">{{ __('Message') }} *</label>
                        <textarea name="message" rows="4" required placeholder="{{ __('Write your question or request here...') }}" class="w-full bg-white border border-[#E5D5A5] rounded-xl p-3.5 text-[#292D27] placeholder-[#8F998A] focus:border-[#174D35] focus:outline-none focus:ring-1 focus:ring-[#174D35] resize-none leading-relaxed">{{ old('message') }}</textarea>
                        @error('message')<span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full btn-gold py-3 rounded-xl font-bold shadow-gold text-xs">
                            {{ __('Send Message') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
