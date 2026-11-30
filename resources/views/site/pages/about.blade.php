@extends('site.layouts.app', [
    'title' => ($page->display_meta_title ?? $page->display_title ?? __('About Us')) . ' | Golden Green Leaf (GGL™) Pudukkottai'
])

@section('content')
<div class="w-full overflow-hidden" style="background-color: #FAF9F5; color: #111827;">

    <!-- 1. FULL-WIDTH HERO BANNER SECTION (Deep Forest Green Background, Crisp White & Gold Text) -->
    <section class="relative py-8 sm:py-10 lg:py-12 overflow-hidden" style="background: #174D35; background: linear-gradient(135deg, #0A2618 0%, #174D35 50%, #0A2618 100%); color: #ffffff; border-bottom: 2px solid #C5A04A;">
        
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <!-- Breadcrumbs -->
            <nav class="flex items-center gap-2 text-xs mb-3 font-mono font-semibold" style="color: #F3E5AB;">
                <a href="{{ route('site.home') }}" class="hover:underline transition-colors" style="color: #F3E5AB;">{{ __('Home') }}</a>
                <span style="color: rgba(255, 255, 255, 0.6);">/</span>
                <span style="color: #ffffff; font-weight: bold;">{{ __('About Us') }}</span>
            </nav>

            <div class="max-w-3xl">
                <!-- Eyebrow Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full mb-3 shadow-sm" style="background-color: rgba(0, 0, 0, 0.45); border: 1px solid #F3E5AB;">
                    <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: #F3E5AB;"></span>
                    <span class="text-[10px] sm:text-xs uppercase font-mono tracking-widest font-bold" style="color: #F3E5AB;">
                        {{ app()->getLocale() === 'ta' ? 'பாரம்பரியம் • தூய்மை • நல்வாழ்வு' : 'HERITAGE • PURITY • WELLNESS' }}
                    </span>
                </div>

                <!-- Main Hero Heading -->
                <h1 class="font-heading text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-snug" style="color: #ffffff;">
                    {{ app()->getLocale() === 'ta' ? 'பாரம்பரியத்தின் வேர்கள்,' : 'Rooted in Tradition,' }}
                    <span class="block mt-1" style="color: #F3E5AB;">
                        {{ app()->getLocale() === 'ta' ? 'தூய நல்வாழ்வின் தொடக்கம்.' : 'Crafted for Pure Living.' }}
                    </span>
                </h1>

                <!-- Subtitle Description -->
                <p class="mt-3 sm:mt-4 text-xs sm:text-sm leading-relaxed font-normal max-w-2xl" style="color: #F9FAFB;">
                    @if(app()->getLocale() === 'ta')
                        <strong style="color: #F3E5AB;">கோல்டன் கிரீன் லீப் (GGL™)</strong> - தமிழ்நாடு புதுக்கோட்டையில் <strong>ஸ்ரீ காற்குவேல் ஏஜென்ஸீஸ்</strong> மூலம் இயங்கும் முதன்மை இயற்கை உணவு நிறுவனம். பாரம்பரிய மரச்செக்கு எண்ணெய்கள், நீலகிரி மலைத் தேநீர், இயற்கை தேன் மற்றும் பாரம்பரிய சிறுதானியங்களை கலப்படமின்றி உங்கள் இல்லத்திற்கு கொண்டு சேர்க்கிறோம்.
                    @else
                        Welcome to <strong style="color: #F3E5AB;">Golden Green Leaf (GGL™)</strong>, operated by <strong style="color: #ffffff;">Sree Karkuvel Agencies</strong> in Pudukkottai, Tamil Nadu. We revive ancestral food wisdom by delivering 100% unadulterated cold-pressed oils, mountain teas, raw forest honey, and wholesome native grains.
                    @endif
                </p>

                <!-- Quick Highlights Row -->
                <div class="mt-4 sm:mt-5 flex flex-wrap items-center gap-2 text-[11px] sm:text-xs font-semibold">
                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg shadow-sm" style="background-color: rgba(0, 0, 0, 0.45); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff;">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" style="color: #F3E5AB;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span>{{ app()->getLocale() === 'ta' ? '100% மரச்செக்கு முறை' : '100% Cold-Pressed' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg shadow-sm" style="background-color: rgba(0, 0, 0, 0.45); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff;">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" style="color: #F3E5AB;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span>{{ app()->getLocale() === 'ta' ? 'ரசாயனம் அற்ற தூய்மை' : 'Zero Chemicals & Preservatives' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg shadow-sm" style="background-color: rgba(0, 0, 0, 0.45); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff;">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" style="color: #F3E5AB;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span>{{ app()->getLocale() === 'ta' ? 'நேரடி விவசாய பங்களிப்பு' : 'Direct Farmer Sourcing' }}</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg shadow-sm" style="background-color: rgba(0, 0, 0, 0.45); border: 1px solid rgba(255, 255, 255, 0.35); color: #ffffff;">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" style="color: #F3E5AB;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span>{{ app()->getLocale() === 'ta' ? 'புதுக்கோட்டை தயாரிப்பு' : 'Pudukkottai Registered Facility' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. OUR STORY & HERITAGE (Crisp Pure White Section, Ultra High Contrast Dark Text) -->
    <section class="py-16 sm:py-20" style="background-color: #FFFFFF; color: #111827; border-bottom: 2px solid #E5D5A5;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                
                <!-- Left Column: Detailed Narrative (7 cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex items-center gap-2.5">
                        <span class="w-10 h-1 rounded-full" style="background-color: #174D35;"></span>
                        <span class="text-xs sm:text-sm uppercase tracking-widest font-mono font-extrabold" style="color: #174D35;">
                            {{ app()->getLocale() === 'ta' ? 'எங்கள் கதை & பாரம்பரியம்' : 'OUR HERITAGE & ORIGIN' }}
                        </span>
                    </div>

                    <h2 class="font-heading text-3xl sm:text-4xl font-extrabold leading-tight" style="color: #111827;">
                        @if(app()->getLocale() === 'ta')
                            தூய உணவின் மாண்பை மீண்டும் இல்லங்களுக்கு மீட்டெடுத்தல்
                        @else
                            Restoring Ancestral Food Purity to Indian Dining Tables
                        @endif
                    </h2>

                    <div class="space-y-4 text-base leading-relaxed font-normal" style="color: #1F2937;">
                        @if(app()->getLocale() === 'ta')
                            <p style="color: #1F2937;">
                                <strong style="color: #174D35; font-weight: bold;">கோல்டன் கிரீன் லீப் (Golden Green Leaf - GGL™)</strong> என்பது தமிழ்நாடு புதுக்கோட்டையில் <strong>சுபா</strong> அவர்களின் தலைமையில் செயல்படும் <strong>ஸ்ரீ காற்குவேல் ஏஜென்ஸீஸ் (Sree Karkuvel Agencies)</strong> நிறுவனத்தின் முதன்மை இயற்கை உணவு பிராண்ட் ஆகும்.
                            </p>
                            <p style="color: #1F2937;">
                                இன்றைய நவீன காலகட்டத்தில், கடைகளில் கிடைக்கும் சமையல் எண்ணெய்களும் உணவுப் பொருட்களும் தீவிர ரசாயன சுத்தகரிப்பு, மினரல் ஆயில் கலப்பு மற்றும் செயற்கை பாதுகாப்புகளால் தங்களின் இயற்கை சத்துக்களை இழந்து விடுகின்றன. இந்த நிலைமையை மாற்றி, நமது முன்னோர்கள் உட்கொண்ட கலப்படமற்ற, ஊட்டச்சத்து நிறைந்த உணவை ஒவ்வொரு குடும்பத்திற்கும் வழங்க வேண்டும் என்ற உன்னத நோக்கத்தோடு கோல்டன் கிரீன் லீப் துவங்கப்பட்டது.
                            </p>
                            <p style="color: #1F2937;">
                                தமிழ்நாட்டின் மண் சார்ந்த விவசாயிகளிடமிருந்து நேரடியாக தரமான தானியங்கள், கடலை, எள் மற்றும் தேங்காய்களை கொள்முதல் செய்து, பாரம்பரிய <strong style="color: #174D35; font-weight: bold;">வாகை மரச்செக்கு</strong> மூலம் அறைத்து எந்தவித ரசாயன சுத்தகரிப்போ வெப்ப மூட்டலோ இன்றி இயற்கையான மணத்துடனும் சுவையுடனும் உங்களிடம் சேர்க்கிறோம்.
                            </p>
                        @else
                            <p style="color: #1F2937;">
                                <strong style="color: #174D35; font-weight: bold;">Golden Green Leaf (GGL™)</strong> is a premier natural wellness brand operated under the proprietary leadership of <strong style="color: #111827; font-weight: bold;">Subha</strong> at <strong style="color: #111827; font-weight: bold;">Sree Karkuvel Agencies</strong>, registered in Pudukkottai, Tamil Nadu.
                            </p>
                            <p style="color: #1F2937;">
                                In an era dominated by hyper-processed food, industrial bleaching, chemical solvent extractions, and mineral oil fillers, everyday dining tables have been stripped of natural vitality. GGL was founded on an unshakeable premise: to protect families from harmful synthetic preservatives and bring back genuine, ancestral purity.
                            </p>
                            <p style="color: #1F2937;">
                                We work in close harmony with verified indigenous farmers across Tamil Nadu. By reviving the revered <strong style="color: #174D35; font-weight: bold;">Vaagai Marachekku (Cold Wood-Pressed)</strong> methodology and minimal stone-grinding, our oils, mountain teas, forest honeys, and millets retain their living enzymes, beneficial fatty acids, and wholesome earthy flavors.
                            </p>
                        @endif
                    </div>

                    <!-- Highlight Bullet Points -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm" style="background-color: #F0F6F2; border: 1px solid rgba(23, 77, 53, 0.25);">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" style="background-color: #174D35; color: #ffffff;">✓</span>
                            <div>
                                <h4 class="text-sm font-bold" style="color: #111827;">{{ app()->getLocale() === 'ta' ? 'வாகை மரச்செக்கு முறை' : 'Vaagai Wood Cold Press' }}</h4>
                                <p class="text-xs font-medium mt-1" style="color: #374151;">{{ app()->getLocale() === 'ta' ? 'இயற்கை சத்துக்களும் மணமும் முழுமையாகப் பாதுகாக்கப்படுகிறது' : 'Zero friction heat; protects vital vitamins & natural aroma' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm" style="background-color: #F0F6F2; border: 1px solid rgba(23, 77, 53, 0.25);">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" style="background-color: #174D35; color: #ffffff;">✓</span>
                            <div>
                                <h4 class="text-sm font-bold" style="color: #111827;">{{ app()->getLocale() === 'ta' ? 'நேரடி விவசாயக் கொள்முதல்' : 'Direct Farm Sourced' }}</h4>
                                <p class="text-xs font-medium mt-1" style="color: #374151;">{{ app()->getLocale() === 'ta' ? 'இடைத்தரகர்கள் இன்றி விவசாயிகளுக்கு நியாயமான விலை' : 'Fair trade prices for local Tamil Nadu farmers' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm" style="background-color: #F0F6F2; border: 1px solid rgba(23, 77, 53, 0.25);">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" style="background-color: #174D35; color: #ffffff;">✓</span>
                            <div>
                                <h4 class="text-sm font-bold" style="color: #111827;">{{ app()->getLocale() === 'ta' ? '0% ரசாயனம் & கலப்படம்' : 'Zero Chemical Refining' }}</h4>
                                <p class="text-xs font-medium mt-1" style="color: #374151;">{{ app()->getLocale() === 'ta' ? 'செயற்கை நிறம் அல்லது மினரல் ஆயில் கிடையாது' : 'No bleaching, artificial essences or mineral oils' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm" style="background-color: #F0F6F2; border: 1px solid rgba(23, 77, 53, 0.25);">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold" style="background-color: #174D35; color: #ffffff;">✓</span>
                            <div>
                                <h4 class="text-sm font-bold" style="color: #111827;">{{ app()->getLocale() === 'ta' ? 'சான்றிதழ் பெற்ற நிறுவனம்' : 'FSSAI & GSTIN Certified' }}</h4>
                                <p class="text-xs font-medium mt-1" style="color: #374151;">{{ app()->getLocale() === 'ta' ? 'ஒவ்வொரு தயாரிப்பிலும் நம்பகத்தன்மை உறுதி' : 'Rigorous batch quality testing and compliance' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Business Profile Card (5 cols) -->
                <div class="lg:col-span-5">
                    <div class="rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden" style="background-color: #FFFDF9; border: 2px solid #C5A04A; color: #111827;">
                        
                        <div class="flex items-center gap-4 pb-5" style="border-bottom: 2px solid #E5D5A5;">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center p-2.5 shadow-md flex-shrink-0" style="background-color: #174D35;">
                                <img src="{{ asset('assets/logo/ggl-logo.png') }}" alt="GGL" class="w-full h-full object-contain filter brightness-0 invert" onerror="this.onerror=null; this.parentElement.innerHTML='<span style=\'color: #F3E5AB; font-family: serif; font-weight: bold; font-size: 1.25rem;\'>GGL</span>'">
                            </div>
                            <div>
                                <span class="text-xs font-mono tracking-widest uppercase font-bold block" style="color: #B28A36;">{{ __('Official Enterprise Entity') }}</span>
                                <h3 class="font-heading text-xl font-extrabold" style="color: #111827;">Sree Karkuvel Agencies</h3>
                                <p class="text-xs font-medium mt-0.5" style="color: #4B5563;">{{ __('Proprietor:') }} <strong style="color: #174D35; font-weight: bold;">Subha</strong></p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4 text-sm">
                            <div class="p-4 rounded-xl shadow-sm space-y-1" style="background-color: #FFFFFF; border: 1px solid #E5D5A5;">
                                <span class="text-xs uppercase font-mono font-bold block" style="color: #6B7280;">{{ __('Registered Production Facility') }}</span>
                                <p class="font-bold text-sm leading-relaxed" style="color: #111827;">
                                    63/31, Kamarajapuram 8th Street,<br>
                                    Pudukkottai, Tamil Nadu &ndash; 622001
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3.5 rounded-xl shadow-sm" style="background-color: #FFFFFF; border: 1px solid #E5D5A5;">
                                    <span class="text-xs uppercase font-mono font-bold block" style="color: #6B7280;">GSTIN</span>
                                    <p class="font-mono font-extrabold text-xs sm:text-sm mt-1" style="color: #174D35;">33FWSPS1961M1ZN</p>
                                </div>
                                <div class="p-3.5 rounded-xl shadow-sm" style="background-color: #FFFFFF; border: 1px solid #E5D5A5;">
                                    <span class="text-xs uppercase font-mono font-bold block" style="color: #6B7280;">FSSAI Status</span>
                                    <span class="inline-flex items-center gap-1 font-mono font-extrabold text-xs sm:text-sm mt-1" style="color: #065F46;">
                                        <svg class="w-4 h-4" style="color: #059669;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        {{ __('Registered') }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl space-y-2" style="background-color: #F0F6F2; border: 1px solid rgba(23, 77, 53, 0.3);">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs uppercase font-mono font-bold" style="color: #174D35;">{{ __('Customer Support Helpline') }}</span>
                                    <span class="text-xs font-mono font-bold" style="color: #065F46;">{{ __('Mon-Sat: 9AM-8PM') }}</span>
                                </div>
                                <a href="tel:8089881225" class="text-base font-mono font-extrabold hover:underline flex items-center gap-2" style="color: #174D35;">
                                    <svg class="w-5 h-5" style="color: #B28A36;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    +91 8089881225
                                </a>
                            </div>

                            <div class="pt-2">
                                <a href="{{ route('site.contact') }}" class="w-full btn-gold py-3 px-4 rounded-xl font-bold text-center block text-sm shadow-md hover:shadow-lg transition-all" style="color: #111827; background-color: #C5A04A;">
                                    {{ app()->getLocale() === 'ta' ? 'எங்களை தொடர்பு கொள்ள' : 'Contact Pudukkottai Office' }} &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. VISION & MISSION SECTION (Prominent, High-Contrast Cards with Clear Text) -->
    <section class="py-16 sm:py-20 relative overflow-hidden" style="background-color: #F4F1EA; color: #111827; border-bottom: 2px solid #E5D5A5;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-1 rounded-full" style="background-color: #174D35;"></span>
                    <span class="text-xs sm:text-sm uppercase tracking-widest font-mono font-extrabold" style="color: #174D35;">
                        {{ app()->getLocale() === 'ta' ? 'எங்களின் வழிகாட்டி நெறிமுறைகள்' : 'OUR GUIDING PURPOSE' }}
                    </span>
                    <span class="w-8 h-1 rounded-full" style="background-color: #174D35;"></span>
                </div>
                <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold" style="color: #111827;">
                    {{ app()->getLocale() === 'ta' ? 'தொலைநோக்கும் குறிக்கோளும்' : 'Vision & Mission' }}
                </h2>
                <p class="text-sm sm:text-base mt-3 leading-relaxed font-medium" style="color: #374151;">
                    {{ app()->getLocale() === 'ta' ? 'ஒவ்வொரு தயாரிப்பின் பின்னும் உள்ள எங்களது தூய உறுதிமொழியும் எதிர்காலப் பார்வையும்.' : 'The north star guiding every harvest we source, every wood-press cycle, and every delivery to your home.' }}
                </p>
            </div>

            <!-- Side-by-Side Cards (Ultra High Contrast, Bold Heading, Crisp Typography) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10">
                
                <!-- VISION CARD -->
                <div class="rounded-3xl p-8 sm:p-10 shadow-xl relative overflow-hidden transition-all duration-300" style="background-color: #FFFFFF; border: 2px solid #C5A04A; color: #111827;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0" style="background-color: #174D35; color: #F3E5AB;">
                            <!-- Compass / Eye Icon -->
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-mono uppercase tracking-widest font-extrabold block" style="color: #B28A36;">
                                {{ app()->getLocale() === 'ta' ? 'எதிர்காலப் பார்வை' : 'LONG-TERM HORIZON' }}
                            </span>
                            <h3 class="font-heading text-2xl sm:text-3xl font-extrabold" style="color: #111827;">
                                {{ app()->getLocale() === 'ta' ? 'எங்கள் தொலைநோக்கு (Vision)' : 'Our Vision' }}
                            </h3>
                        </div>
                    </div>

                    <!-- Vision Statement Quote -->
                    <blockquote class="text-base sm:text-lg leading-relaxed font-semibold italic pl-4 py-2 mb-6 rounded-r-xl" style="background-color: #FAF7F0; border-left: 4px solid #C5A04A; color: #111827;">
                        @if(app()->getLocale() === 'ta')
                            &ldquo;பாரம்பரிய தென்னிந்திய இயற்கை உணவுப் பொருட்களுக்கான மிகவும் போற்றத்தக்க, நம்பகமான பிராண்டாக திகழ்ந்து, ஒவ்வொரு குடும்பத்திலும் கலப்படமற்ற ஆரோக்கிய நல்வாழ்வை உறுதி செய்வதே எங்கள் தொலைநோக்கு.&rdquo;
                        @else
                            &ldquo;To be South India’s most revered and trusted household name for authentic heritage nutrition—reviving ancient culinary wellness in modern homes while establishing Tamil Nadu’s agricultural excellence across India.&rdquo;
                        @endif
                    </blockquote>

                    <!-- Key Vision Pillars with Crisp Text -->
                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #174D35; color: #ffffff;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'பாரம்பரிய விதை பாதுகாப்பு:' : 'Reviving Indigenous Grains:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'மறக்கப்பட்ட பாரம்பரிய சிறுதானியங்கள் மற்றும் சிவப்பு அரிசி அவல் ரகங்களை மீண்டும் இல்லங்களுக்கு கொண்டு வருதல்.' : 'Preserving forgotten heirloom millets and nutrient-packed red rice aval varieties.' }}
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #174D35; color: #ffffff;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'விவசாயிகளின் வாழ்வாதாரம்:' : 'Empowering Rural Livelihoods:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'தமிழ்நாட்டு விவசாயிகளுக்கு கௌரவமான நேரடி விலை வழங்கி கிராமப்புற பொருளாதாரத்தை உயர்த்துதல்.' : 'Creating sustainable, fair economic value for 500+ indigenous agricultural families.' }}
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #174D35; color: #ffffff;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'ரசாயனமற்ற வாழ்வியல்:' : 'Zero-Chemical Generations:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'எதிர்கால சந்ததியினருக்கு நச்சுத்தன்மை இல்லாத சுத்தமான உணவு பழக்கத்தை ஏற்படுத்துதல்.' : 'Safeguarding future generations from the hazards of synthetic additives and bleached fats.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- MISSION CARD -->
                <div class="rounded-3xl p-8 sm:p-10 shadow-xl relative overflow-hidden transition-all duration-300" style="background-color: #FFFFFF; border: 2px solid #174D35; color: #111827;">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0" style="background-color: #C5A04A; color: #0F3524;">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-mono uppercase tracking-widest font-extrabold block" style="color: #174D35;">
                                {{ app()->getLocale() === 'ta' ? 'செயல் திட்டம் & நோக்கம்' : 'DAILY ACTION PLAN' }}
                            </span>
                            <h3 class="font-heading text-2xl sm:text-3xl font-extrabold" style="color: #111827;">
                                {{ app()->getLocale() === 'ta' ? 'எங்கள் குறிக்கோள் (Mission)' : 'Our Mission' }}
                            </h3>
                        </div>
                    </div>

                    <!-- Mission Statement Quote -->
                    <blockquote class="text-base sm:text-lg leading-relaxed font-semibold italic pl-4 py-2 mb-6 rounded-r-xl" style="background-color: #F0F6F2; border-left: 4px solid #174D35; color: #111827;">
                        @if(app()->getLocale() === 'ta')
                            &ldquo;சான்றளிக்கப்பட்ட விவசாயிகளிடமிருந்து நேரடியாகத் தூய விளைபொருட்களைப் பெற்று, பாரம்பரிய வாகன மரச்செக்கு முறையில் ரசாயன கலப்பின்றி தயாரித்து, நியாயமான விலையில் வாடிக்கையாளர்களுக்கு வழங்குவதே எங்கள் குறிக்கோள்.&rdquo;
                        @else
                            &ldquo;To ethically procure pristine crops directly from local growers, gently extract via ancestral Vaagai wood cold-pressing without heat or synthetic additives, and deliver genuine farm goodness with absolute transparency.&rdquo;
                        @endif
                    </blockquote>

                    <!-- Key Mission Commitments with Crisp Text -->
                    <div class="space-y-4 pt-2">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #C5A04A; color: #111827;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'தூய மரச்செக்கு முறை:' : 'Strict Vaagai Extraction:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'சூடுபடுத்தாமல் மெதுவாக அறைத்து, எண்ணெயின் வைட்டமின்-E மற்றும் ஒமேகா சத்துக்களை அப்படியே காத்தல்.' : 'Slow room-temperature crushing that keeps essential fatty acids and antioxidants intact.' }}
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #C5A04A; color: #111827;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'நேரடி விநியோகம்:' : 'Direct-From-Source Model:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'மலிவான கலப்பட எண்ணெய்களுக்கு மாற்றாக, தூய தயாரிப்புகளை நியாயமான தயாரிப்பு விலையில் வீடுகளுக்கு சேர்த்தல்.' : 'Bypassing commercial middlemen to bring certified farm-fresh harvest directly to homes.' }}
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5 flex-shrink-0" style="background-color: #C5A04A; color: #111827;">✦</span>
                            <p class="text-sm sm:text-base leading-relaxed" style="color: #1F2937;">
                                <strong style="color: #111827; font-weight: bold;">{{ app()->getLocale() === 'ta' ? 'வெளிப்படையான தரம்:' : 'Complete Quality Auditing:' }}</strong>
                                {{ app()->getLocale() === 'ta' ? 'ஒவ்வொரு தயாரிப்பிலும் ஆய்வக பரிசோதனை, தூய்மை உத்தரவாதம் மற்றும் FSSAI நெறிமுறைகளை பின்பற்றுதல்.' : 'Stringent batch-level testing and total adherence to FSSAI food hygiene parameters.' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 4. FOUR PILLARS OF PURITY (High-Contrast Category Cards) -->
    <section class="py-16 sm:py-20" style="background-color: #FFFFFF; color: #111827; border-bottom: 2px solid #E5D5A5;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="text-xs sm:text-sm uppercase tracking-widest font-mono font-extrabold block mb-2" style="color: #B28A36;">
                    {{ app()->getLocale() === 'ta' ? 'முக்கிய தயாரிப்பு வரிசைகள்' : 'SIGNATURE OFFERINGS' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold" style="color: #111827;">
                    {{ app()->getLocale() === 'ta' ? 'தூய்மையின் 4 முதன்மை தூண்கள்' : 'Our 4 Core Pillars of Purity' }}
                </h2>
                <p class="text-sm sm:text-base mt-3 font-medium" style="color: #374151;">
                    {{ app()->getLocale() === 'ta' ? 'இயற்கை அன்னை வழங்கிய அசல் சுவையும் ஆரோக்கியமும் மாறாமல் தயாரிக்கப்படும் எங்களின் சிறப்புகள்.' : 'Every product category is traditionally processed and packaged with zero synthetic additives.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Pillar 1: Cold Pressed Oils -->
                <div class="rounded-2xl p-6 shadow-md hover:shadow-xl transition-all group flex flex-col justify-between" style="background-color: #FFFDF9; border: 2px solid #E5D5A5;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-md" style="background-color: #174D35; color: #F3E5AB;">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>
                        </div>
                        <span class="text-xs font-mono tracking-wider uppercase font-bold block" style="color: #B28A36;">100% Vaagai Wood Chekku</span>
                        <h3 class="font-heading text-lg font-bold mt-1" style="color: #111827;">
                            {{ app()->getLocale() === 'ta' ? 'மரச்செக்கு எண்ணெய்கள்' : 'Wood-Pressed Oils' }}
                        </h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: #374151;">
                            {{ app()->getLocale() === 'ta' ? 'கடலை, நல்லெண்ணெய், தேங்காய் எண்ணெய் – வாகை மரச்செக்கில் அறைக்கப்பட்டு சத்துக்கள் அழியாமல் பாதுகாக்கப்படுகிறது.' : 'Groundnut, Gingelly (Sesame), and Virgin Coconut crushed at low temperatures without chemical refining or mineral oils.' }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3 flex items-center justify-between text-xs font-bold" style="border-top: 1px solid #E5D5A5; color: #174D35;">
                        <span>{{ app()->getLocale() === 'ta' ? 'அசல் மரச்செக்கு' : 'Cold Extracted' }}</span>
                        <span class="text-base font-bold" style="color: #B28A36;">&rarr;</span>
                    </div>
                </div>

                <!-- Pillar 2: Nilgiri Mountain Teas -->
                <div class="rounded-2xl p-6 shadow-md hover:shadow-xl transition-all group flex flex-col justify-between" style="background-color: #FFFDF9; border: 2px solid #E5D5A5;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-md" style="background-color: #174D35; color: #F3E5AB;">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <span class="text-xs font-mono tracking-wider uppercase font-bold block" style="color: #B28A36;">Pristine Nilgiri Hills</span>
                        <h3 class="font-heading text-lg font-bold mt-1" style="color: #111827;">
                            {{ app()->getLocale() === 'ta' ? 'நீலகிரி மலைத் தேநீர்' : 'Nilgiri Mountain Teas' }}
                        </h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: #374151;">
                            {{ app()->getLocale() === 'ta' ? 'சிடிசி, முழு பச்சை இலை தேநீர், மசாலா மற்றும் வாசனை கலவைகள் – புத்துணர்ச்சியூட்டும் தூய தேயிலைகள்.' : 'CTC, Whole Green Leaf, Cardamom, Herbal Infusions, and Antioxidant-rich blends harvested from misty slopes.' }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3 flex items-center justify-between text-xs font-bold" style="border-top: 1px solid #E5D5A5; color: #174D35;">
                        <span>{{ app()->getLocale() === 'ta' ? 'பச்சை இலை தேநீர்' : 'Whole Leaf Grade' }}</span>
                        <span class="text-base font-bold" style="color: #B28A36;">&rarr;</span>
                    </div>
                </div>

                <!-- Pillar 3: Honey & Farm Ghee -->
                <div class="rounded-2xl p-6 shadow-md hover:shadow-xl transition-all group flex flex-col justify-between" style="background-color: #FFFDF9; border: 2px solid #E5D5A5;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-md" style="background-color: #174D35; color: #F3E5AB;">
                            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a4 4 0 0 0-4 4v1H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2V6a4 4 0 0 0-4-4zm-2 5V6a2 2 0 1 1 4 0v1h-4z"/></svg>
                        </div>
                        <span class="text-xs font-mono tracking-wider uppercase font-bold block" style="color: #B28A36;">Raw & Traditional Bilona</span>
                        <h3 class="font-heading text-lg font-bold mt-1" style="color: #111827;">
                            {{ app()->getLocale() === 'ta' ? 'இயற்கை தேன் & நெய்' : 'Pure Honey & Farm Ghee' }}
                        </h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: #374151;">
                            {{ app()->getLocale() === 'ta' ? 'காட்டுத்தேன் சூடுபடுத்தாமல் இயற்கை வடிவில் பெறப்படுகிறது. தூய நாட்டு மாட்டு நெய் பாரம்பரிய முறையில் மணக்கிறது.' : 'Unpasteurized multi-flora forest honey and traditionally churned A2 bilona desi cow ghee with natural aroma.' }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3 flex items-center justify-between text-xs font-bold" style="border-top: 1px solid #E5D5A5; color: #174D35;">
                        <span>{{ app()->getLocale() === 'ta' ? '100% இயற்கை' : 'Unpasteurized' }}</span>
                        <span class="text-base font-bold" style="color: #B28A36;">&rarr;</span>
                    </div>
                </div>

                <!-- Pillar 4: Millets & Aval -->
                <div class="rounded-2xl p-6 shadow-md hover:shadow-xl transition-all group flex flex-col justify-between" style="background-color: #FFFDF9; border: 2px solid #E5D5A5;">
                    <div>
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-md" style="background-color: #174D35; color: #F3E5AB;">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <span class="text-xs font-mono tracking-wider uppercase font-bold block" style="color: #B28A36;">Nutrient-Dense Staples</span>
                        <h3 class="font-heading text-lg font-bold mt-1" style="color: #111827;">
                            {{ app()->getLocale() === 'ta' ? 'பாரம்பரிய அவல் & தானியங்கள்' : 'Heritage Millets & Aval' }}
                        </h3>
                        <p class="text-sm mt-2 leading-relaxed" style="color: #374151;">
                            {{ app()->getLocale() === 'ta' ? 'சிவப்பு அரிசி அவல், குதிரைவாலி, தினை, சாமை – இரும்புச்சத்து மற்றும் நார்ச்சத்துள்ள பாரம்பரிய நற்பயிர்கள்.' : 'Red Rice Aval, Foxtail, Kodo, and Barnyard Millets loaded with complex fiber, iron, and slow-digesting nutrients.' }}
                        </p>
                    </div>
                    <div class="mt-5 pt-3 flex items-center justify-between text-xs font-bold" style="border-top: 1px solid #E5D5A5; color: #174D35;">
                        <span>{{ app()->getLocale() === 'ta' ? 'ஊட்டச்சத்து நிறைந்தது' : 'High Fiber' }}</span>
                        <span class="text-base font-bold" style="color: #B28A36;">&rarr;</span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- 5. OUR CORE VALUES (Crisp White Cards with Number Badges) -->
    <section class="py-16 sm:py-20" style="background-color: #FAF8F2; color: #111827; border-bottom: 2px solid #E5D5A5;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="text-xs sm:text-sm uppercase tracking-widest font-mono font-extrabold block mb-2" style="color: #174D35;">
                    {{ app()->getLocale() === 'ta' ? 'எங்களின் கொள்கைகள்' : 'OUR PILLARS' }}
                </span>
                <h2 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-extrabold" style="color: #111827;">
                    {{ app()->getLocale() === 'ta' ? 'எங்களின் 4 அடிப்படை நற்பண்புகள்' : 'Our Guiding Principles' }}
                </h2>
                <p class="text-sm sm:text-base mt-3 font-medium" style="color: #374151;">
                    {{ app()->getLocale() === 'ta' ? 'வணிக லாபத்தை விட வாடிக்கையாளரின் உடல் நலனே எங்களின் பிரதான நோக்கம்.' : 'Ethical sourcing, authentic processing, and honest pricing at every step.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="rounded-2xl p-6 shadow-sm space-y-3" style="background-color: #FFFFFF; border: 2px solid #E5D5A5;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-base" style="background-color: #174D35; color: #FFFFFF;">
                        01
                    </div>
                    <h3 class="font-heading font-extrabold text-lg" style="color: #111827;">
                        {{ app()->getLocale() === 'ta' ? 'கலப்படமற்ற தூய்மை' : '100% Unadulterated' }}
                    </h3>
                    <p class="text-sm leading-relaxed" style="color: #374151;">
                        {{ app()->getLocale() === 'ta' ? 'எந்தவொரு தயாரிப்பிலும் மினரல் ஆயில், செயற்கை மணமூட்டிகள் அல்லது ரசாயன பாதுகாப்புகள் துளியும் சேர்க்கப்படுவதில்லை.' : 'We never blend, dilute, or use chemical anti-foaming agents. Zero mineral oils or synthetic coloring agents.' }}
                    </p>
                </div>

                <div class="rounded-2xl p-6 shadow-sm space-y-3" style="background-color: #FFFFFF; border: 2px solid #E5D5A5;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-base" style="background-color: #174D35; color: #FFFFFF;">
                        02
                    </div>
                    <h3 class="font-heading font-extrabold text-lg" style="color: #111827;">
                        {{ app()->getLocale() === 'ta' ? 'பாரம்பரிய மரச்செக்கு' : 'Traditional Craft' }}
                    </h3>
                    <p class="text-sm leading-relaxed" style="color: #374151;">
                        {{ app()->getLocale() === 'ta' ? 'நவீன ஆலைகளில் அதிக வெப்பத்தால் சத்துக்கள் அழிவதைத் தடுத்து, வாகன மரச்செக்கில் மெதுவாக ஆட்டி எடுக்கப்படுகிறது.' : 'We honor ancestral wooden cold expellers, protecting natural polyphenols and delicate flavor profiles from friction heat.' }}
                    </p>
                </div>

                <div class="rounded-2xl p-6 shadow-sm space-y-3" style="background-color: #FFFFFF; border: 2px solid #E5D5A5;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-base" style="background-color: #174D35; color: #FFFFFF;">
                        03
                    </div>
                    <h3 class="font-heading font-extrabold text-lg" style="color: #111827;">
                        {{ app()->getLocale() === 'ta' ? 'விவசாயிகளுக்கு நியாய விலை' : 'Farmer Fair Trade' }}
                    </h3>
                    <p class="text-sm leading-relaxed" style="color: #374151;">
                        {{ app()->getLocale() === 'ta' ? 'இடைத்தரகர்கள் இன்றி உழைக்கும் விவசாயிகளுக்குரிய முழுமையான கௌரவ விலையை வழங்கி உறவை பேணுகிறோம்.' : 'We procure crops straight from generational agrarian families, providing equitable livelihood support.' }}
                    </p>
                </div>

                <div class="rounded-2xl p-6 shadow-sm space-y-3" style="background-color: #FFFFFF; border: 2px solid #E5D5A5;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-extrabold text-base" style="background-color: #174D35; color: #FFFFFF;">
                        04
                    </div>
                    <h3 class="font-heading font-extrabold text-lg" style="color: #111827;">
                        {{ app()->getLocale() === 'ta' ? 'முழு வெளிப்படைத்தன்மை' : 'Total Transparency' }}
                    </h3>
                    <p class="text-sm leading-relaxed" style="color: #374151;">
                        {{ app()->getLocale() === 'ta' ? 'அனைத்து பாக்கெட்டுகளிலும் FSSAI, GSTIN மற்றும் தயாரிப்பு விவரங்கள் வெளிப்படையாக அச்சிடப்படுகின்றன.' : 'Clean labeling, verified GSTIN/FSSAI credentials, and open communication with every valued patron.' }}
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- 6. FOUNDER'S COMMITMENT & TRUST STATEMENT -->
    <section class="py-16 sm:py-20" style="background-color: #FFFFFF; color: #111827; border-bottom: 2px solid #E5D5A5;">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
            <div class="rounded-3xl p-8 sm:p-12 shadow-xl relative" style="background-color: #F7FAF8; border: 2px solid #174D35;">
                <span class="absolute top-4 left-6 text-7xl font-serif select-none" style="color: rgba(197, 160, 74, 0.35);">&ldquo;</span>

                <div class="relative z-10 space-y-6 text-center max-w-3xl mx-auto">
                    <span class="text-xs uppercase tracking-widest font-mono font-extrabold block" style="color: #B28A36;">
                        {{ app()->getLocale() === 'ta' ? 'நிறுவனர் வாக்குறுதி' : 'FOUNDER’S PERSONAL COMMITMENT' }}
                    </span>

                    <p class="text-lg sm:text-2xl font-heading italic font-semibold leading-relaxed" style="color: #111827;">
                        @if(app()->getLocale() === 'ta')
                            &ldquo;கோல்டன் கிரீன் லீப் தயாரிப்புகளை நீங்கள் வாங்கும் போது, அது வெறும் உணவுப் பொருள் அல்ல; எங்களின் சொந்தக் குழந்தைகளுக்கு வழங்கும் அதே அன்போடும் தூய்மையோடும் தயாரிக்கப்பட்ட பாரம்பரிய நல்வாழ்வின் அரவணைப்பு.&rdquo;
                        @else
                            &ldquo;When you welcome Golden Green Leaf into your home, you are choosing far more than everyday groceries; you are choosing the sacred bond between our rich soil, our farmers’ dedication, and your family’s vibrant health.&rdquo;
                        @endif
                    </p>

                    <div class="pt-3">
                        <h4 class="font-heading font-extrabold text-xl" style="color: #174D35;">Subha</h4>
                        <p class="text-sm font-mono font-semibold mt-1" style="color: #4B5563;">
                            {{ app()->getLocale() === 'ta' ? 'உரிமையாளர், ஸ்ரீ காற்குவேல் ஏஜென்ஸீஸ், புதுக்கோட்டை' : 'Proprietor, Sree Karkuvel Agencies, Pudukkottai' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. NUMERICAL HIGHLIGHTS STRIP -->
    <section class="py-12 sm:py-14" style="background-color: #103B29; color: #FFFFFF; border-bottom: 2px solid rgba(197, 160, 74, 0.4);">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 text-center items-center">
                
                <div class="space-y-1">
                    <span class="font-heading text-3xl sm:text-4xl md:text-5xl font-extrabold" style="color: #F3E5AB;">100%</span>
                    <p class="text-[11px] sm:text-xs md:text-sm font-mono uppercase tracking-wider font-bold" style="color: #FFFFFF;">
                        {{ app()->getLocale() === 'ta' ? 'இயற்கை மரச்செக்கு' : 'Pure Wood-Pressed' }}
                    </p>
                </div>

                <div class="space-y-1">
                    <span class="font-heading text-3xl sm:text-4xl md:text-5xl font-extrabold" style="color: #F3E5AB;">0%</span>
                    <p class="text-[11px] sm:text-xs md:text-sm font-mono uppercase tracking-wider font-bold" style="color: #FFFFFF;">
                        {{ app()->getLocale() === 'ta' ? 'ரசாயனம் & பிரிசர்வேடிவ்' : 'Zero Chemicals / Solvents' }}
                    </p>
                </div>

                <div class="space-y-1">
                    <span class="font-heading text-3xl sm:text-4xl md:text-5xl font-extrabold" style="color: #F3E5AB;">500+</span>
                    <p class="text-[11px] sm:text-xs md:text-sm font-mono uppercase tracking-wider font-bold" style="color: #FFFFFF;">
                        {{ app()->getLocale() === 'ta' ? 'விவசாய குடும்பங்கள்' : 'Farm Families Supported' }}
                    </p>
                </div>

                <div class="space-y-1">
                    <span class="font-heading text-xl sm:text-2xl md:text-3xl lg:text-4xl font-extrabold tracking-tight sm:tracking-normal" style="color: #F3E5AB;">Pudukkottai</span>
                    <p class="text-[11px] sm:text-xs md:text-sm font-mono uppercase tracking-wider font-bold" style="color: #FFFFFF;">
                        {{ app()->getLocale() === 'ta' ? 'பதிவு செய்யப்பட்ட ஆலை' : 'Registered Facility' }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- 8. CALL TO ACTION BANNER (Separated with Clean Spacing & Rounded Card) -->
    <div class="py-10 sm:py-14 md:py-16 bg-[#F8F7F1]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
            <section class="py-14 sm:py-16 md:py-20 px-6 sm:px-10 text-center relative overflow-hidden rounded-3xl border border-[#E5D5A5] shadow-xl" style="background: #174D35; background: linear-gradient(135deg, #0A2618 0%, #174D35 50%, #0A2618 100%); color: #FFFFFF;">
                <div class="max-w-4xl mx-auto text-center relative z-10 space-y-5 sm:space-y-6">
                    <span class="text-xs sm:text-sm uppercase font-mono tracking-widest font-extrabold block" style="color: #F3E5AB;">
                        {{ app()->getLocale() === 'ta' ? 'ஆரோக்கியத்தை இன்றே தொடங்குங்கள்' : 'START YOUR PURE LIVING JOURNEY' }}
                    </span>

                    <h2 class="font-heading text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold leading-tight" style="color: #FFFFFF;">
                        {{ app()->getLocale() === 'ta' ? 'தூய தமிழ்நாட்டு பாரம்பரிய உணவை ருசித்துப் பாருங்கள்' : 'Taste the Authenticity of True Tamil Nadu Heritage' }}
                    </h2>

                    <p class="text-xs sm:text-sm md:text-base max-w-2xl mx-auto leading-relaxed font-normal" style="color: #F9FAFB;">
                        {{ app()->getLocale() === 'ta' ? 'எங்கள் புதுக்கோட்டை ஆலையில் புதிதாக அறைக்கப்பட்ட மரச்செக்கு எண்ணெய்கள், நீலகிரி தேநீர் மற்றும் பாரம்பரிய சிறுதானியங்களை ஆன்லைனில் எளிதாக ஆர்டர் செய்யுங்கள்.' : 'Explore our freshly processed batches of wood-pressed oils, Nilgiri teas, raw honey, and healthy snacks. Delivered directly from our Pudukkottai facility to your doorstep.' }}
                    </p>

                    <div class="pt-3 sm:pt-4 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('site.products.index') }}" class="btn-gold py-3 sm:py-3.5 px-6 sm:px-8 rounded-xl font-extrabold text-xs sm:text-sm shadow-lg transition-all hover:scale-105" style="background-color: #C5A04A; color: #111827;">
                            {{ app()->getLocale() === 'ta' ? 'அனைத்து தயாரிப்புகளையும் காண்க' : 'Explore All Products' }} &rarr;
                        </a>
                        <a href="{{ route('site.contact') }}" class="py-2.5 sm:py-3 px-5 sm:px-6 rounded-xl font-extrabold text-xs sm:text-sm transition-all" style="background-color: rgba(255, 255, 255, 0.15); border: 2px solid rgba(255, 255, 255, 0.45); color: #FFFFFF;">
                            {{ app()->getLocale() === 'ta' ? 'எங்களை தொடர்பு கொள்ள' : 'Contact Our Pudukkottai Team' }}
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>

</div>
@endsection
