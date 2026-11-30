<?php

namespace Database\Seeders;

use App\Models\Shared\Banner;
use App\Models\Shared\Page;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Settings
        $settings = [
            'brand_name' => 'Golden Green Leaf',
            'brand_tagline' => 'Pure Natural Harvests of Tamil Nadu',
            'brand_tagline_ta' => 'தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்',
            'company_name' => 'Sree Karkuvel Agencies',
            'owner_name' => 'Subha',
            'address' => '63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001',
            'phone_1' => '8089881225',
            'phone_2' => '8189828844',
            'email' => 'sreekarkuvelagencies@gmail.com',
            'support_email' => 'support@gglproducts.com',
            'gstin' => '33FWSPS1961M1ZN',
            'fssai_licence' => '12423008000456',
            'guest_checkout' => '1',
            'low_stock_threshold' => '5',
            'sms_enabled' => '1',
            'shipping_note' => 'Carefully packed in food-grade containers and dispatched from Pudukkottai.',
            'shipping_note_ta' => 'புதுக்கோட்டையிலிருந்து கவனமாக உணவுத் தரம் வாய்ந்த பாட்டில்களில் பேக் செய்யப்பட்டு அனுப்பப்படுகிறது.',
            'promo_video_url' => 'https://www.youtube.com/embed/2GwQtQT3yAA',
            'promo_video_title' => 'Traditional Wood Pressed Chekku Oil Extraction',
            'promo_video_poster' => '',
            'instagram_url' => 'https://instagram.com/goldengreenleaf',
            'facebook_url' => 'https://facebook.com/goldengreenleaf',
            'whatsapp_number' => '918089881225',
        ];

        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }

        // 2. Seed Hero Banners
        $banners = [
            [
                'title' => 'Pure Nilgiri Harvests & Aroma Teas',
                'title_ta' => 'தூய நீலகிரி தேயிலை மற்றும் நறுமண தேநீர்',
                'subtitle' => 'Handcrafted whole green leaves, aromatic fruit blends, and rich luxury CTC infusions directly from high-elevation estates.',
                'subtitle_ta' => 'உயர்மலைத் தோட்டங்களிலிருந்து பெறப்பட்ட முழு பச்சை இலைகள், நறுமண பழக் கலவைகள் மற்றும் சிடிசி தேயிலைகள்.',
                'badge_text' => '100% Organically Grown',
                'image_path' => 'images/banners/banner-tea.svg',
                'button_text' => 'Explore Tea Ranges',
                'button_text_ta' => 'தேநீர் ரகங்களை காண்க',
                'button_link' => '/category/tea',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Traditional Wood-Pressed Pure Oils',
                'title_ta' => 'பாரம்பரிய மரச்செக்கு தூய எண்ணெய்கள்',
                'subtitle' => 'Slowly extracted in traditional wooden Vaagai chekku at room temperature. Zero chemical bleaching or heat degradation.',
                'subtitle_ta' => 'பாரம்பரிய வாகை மரச்செக்கில் குறைந்த வெப்பநிலையில் ஆட்டப்பட்டது. எந்த ரசாயன கலப்பும் அற்றது.',
                'badge_text' => 'Vaagai Chekku Tradition',
                'image_path' => 'images/banners/banner-oils.svg',
                'button_text' => 'Shop Pure Oils',
                'button_text_ta' => 'எண்ணெய் வாங்குக',
                'button_link' => '/category/wood-pressed-oils',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Raw Forest Honey & Indigenous Ghee',
                'title_ta' => 'தூய காட்டுத் தேன் & நாட்டு மாட்டு நெய்',
                'subtitle' => 'Unpasteurized wildflower honey and cultured A2 country butter ghee packed with natural enzymes and aroma.',
                'subtitle_ta' => 'காட்டுப் பூக்களிலிருந்து எடுக்கப்பட்ட இயற்கை தேன் மற்றும் பாரம்பரிய நாட்டு மாட்டு வெண்ணெய் நெய்.',
                'badge_text' => 'Pure Farm to Table',
                'image_path' => 'images/banners/banner-honey-ghee.svg',
                'button_text' => 'Taste the Purity',
                'button_text_ta' => 'தூய்மையை சுவைக்க',
                'button_link' => '/category/honey-ghee-nattusarkarai',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Traditional Aval Flakes & Ancient Millets',
                'title_ta' => 'பாரம்பரிய அரிசி அவல் & சிறுதானியங்கள்',
                'subtitle' => 'Hand-pounded red rice aval, dietary millet flakes (Ragi, Thinai, Kuthiraivali) high in iron and wholesome fiber.',
                'subtitle_ta' => 'கைக்குத்தல் சிவப்பு அரிசி அவல், கேழ்வரகு, தினை, குதிரைவாலி சிறுதானிய அவல் ரகங்கள்.',
                'badge_text' => 'Ancient Grains & Flakes',
                'image_path' => 'images/banners/banner-flakes.svg',
                'button_text' => 'Discover Healthy Flakes',
                'button_text_ta' => 'அவல் வகைகளை காண்க',
                'button_link' => '/category/aval-flakes',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Artisanal Luxury Chocolates & Rich Dry Fruits',
                'title_ta' => 'கைவினை சாக்லேட்கள் & உலர் பழங்கள்',
                'subtitle' => 'Velvety cacao squares, fruit filling delights, and premium roasted dry fruits crafted for healthy luxury snacking.',
                'subtitle_ta' => 'இயற்கை சர்க்கரை கலந்த சாக்லேட்கள் மற்றும் ஆரோக்கியமான பிரீமியம் உலர் பழங்கள்.',
                'badge_text' => 'Artisanal Confectionery',
                'image_path' => 'images/banners/banner-chocolates.svg',
                'button_text' => 'Indulge in Chocolates',
                'button_text_ta' => 'சாக்லேட்களை சுவைக்க',
                'button_link' => '/category/chocolates',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['title' => $b['title']], $b);
        }

        // 3. Seed Promo Sections
        $sections = [
            [
                'title' => 'Best Selling Harvests',
                'title_ta' => 'அதிகம் விரும்பப்படும் தயாரிப்புகள்',
                'slug' => 'best-sellers',
                'subtitle' => 'The most loved staples of Tamil Nadu households.',
                'subtitle_ta' => 'தமிழ்நாட்டு குடும்பங்களால் பெரிதும் விரும்பப்படும் தயாரிப்புகள்.',
                'type' => 'best_sellers',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'New Season Harvests',
                'title_ta' => 'புதிய வரவுகள்',
                'slug' => 'new-arrivals',
                'subtitle' => 'Freshly harvested and packaged in Pudukkottai.',
                'subtitle_ta' => 'புதுக்கோட்டையில் புதிதாக அறுவடை செய்யப்பட்டு பேக் செய்யப்பட்டது.',
                'type' => 'new_arrivals',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Seasonal Special Offers',
                'title_ta' => 'பருவகால சிறப்புச் சலுகைகள்',
                'slug' => 'offers',
                'subtitle' => 'Special bundled savings and festive combinations.',
                'subtitle_ta' => 'சிறப்புச் சேமிப்புகள் மற்றும் பண்டிகை காம்போ தொகுப்புகள்.',
                'type' => 'offers',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $sec) {
            PromoSection::updateOrCreate(['slug' => $sec['slug']], $sec);
        }

        // 4. Seed CMS Static Pages
        $pages = [
            [
                'title' => 'About Us',
                'title_ta' => 'எங்களைப் பற்றி',
                'slug' => 'about-us',
                'meta_title' => 'About Us | Golden Green Leaf (GGL™) Pudukkottai',
                'meta_description' => 'Discover the story of Golden Green Leaf and Sree Karkuvel Agencies, bringing pure natural products from Tamil Nadu farms.',
                'content' => '<h2>Welcome to Golden Green Leaf (GGL&trade;)</h2><p>Golden Green Leaf is a premium natural food brand operated by <strong>Sree Karkuvel Agencies</strong>, under the proprietary leadership of <strong>Subha</strong> in Pudukkottai, Tamil Nadu.</p><p>We specialize in sourcing and processing unadulterated, wholesome food staples directly from certified agricultural growers. Our mission is to restore traditional purity to Indian dining tables by avoiding harmful synthetic preservatives, mineral oils, chemical refining, and artificial essences.</p><h3>Our Purity Commitment</h3><ul><li><strong>Traditional Wood-Pressed Chekku Oils:</strong> Groundnut, sesame, and coconut crushed slowly at cold temperatures.</li><li><strong>Nilgiri Mountain Teas:</strong> CTC, whole green leaf, aroma blends, and antioxidant-rich herbal infusions.</li><li><strong>Pure Forest Wild Honey & Ghee:</strong> Sourced ethically without heat pasteurization.</li><li><strong>Traditional Millets & Flakes (Aval):</strong> Nutrient-dense red rice, pulses, and grain flakes.</li></ul><p>Our registered facility is situated at 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001. GSTIN: 33FWSPS1961M1ZN.</p>',
                'content_ta' => '<h2>கோல்டன் கிரீன் லீப் (GGL&trade;) உங்களை அன்புடன் வரவேற்கிறது</h2><p>கோல்டன் கிரீன் லீப் என்பது தமிழ்நாடு புதுக்கோட்டையில் <strong>சுபா</strong> அவர்களின் தலைமையில் இயங்கும் <strong>ஸ்ரீ காற்குவேல் ஏஜென்சீஸ்</strong> நிறுவனத்தின் பிரீமியம் இயற்கை உணவுப் பிராண்ட் ஆகும்.</p><p>நாங்கள் விவசாயிகளிடமிருந்து நேரடியாகத் தூய விளைபொருட்களைப் பெற்று, பாரம்பரிய முறையில் தயாரித்து வழங்குகிறோம். தீங்கு விளைவிக்கும் செயற்கைப் பாதுகாப்புகள், மினரல் ஆயில், கெமிக்கல் சுத்திகரிப்பு எதுவும் இன்றி, நமது முன்னோர்களின் பாரம்பரிய உணவை உங்கள் இல்லத்திற்கு கொண்டு சேர்ப்பதே எங்கள் நோக்கம்.</p><h3>எங்கள் தூய்மை வாக்குறுதி</h3><ul><li><strong>பாரம்பரிய மரச்செக்கு எண்ணெய்கள்:</strong> வாகை மரச்செக்கில் அரைக்கப்பட்ட கடலை, நல்லெண்ணெய், தேங்காய் எண்ணெய்.</li><li><strong>நீலகிரி மலை தேநீர்:</strong> சிடிசி, முழு பச்சை இலை, மூலிகை தேநீர் ரகங்கள்.</li><li><strong>இயற்கை காட்டுத் தேன் & நெய்:</strong> இயற்கை சத்துக்கள் மாறாத தூய தேன் மற்றும் நாட்டு மாட்டு நெய்.</li><li><strong>பாரம்பரிய அவல் & சிறுதானியங்கள்:</strong> கைக்குத்தல் அரிசி அவல் மற்றும் சிறுதானிய வகைகள்.</li></ul><p>முகவரி: 63/31, காமராஜபுரம் 8-வது தெரு, புதுக்கோட்டை, தமிழ்நாடு – 622001. GSTIN: 33FWSPS1961M1ZN.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Privacy Policy',
                'title_ta' => 'தனியுரிமைக் கொள்கை',
                'slug' => 'privacy-policy',
                'meta_title' => 'Privacy Policy | Golden Green Leaf',
                'meta_description' => 'Our commitment to safeguarding your personal data, order records, and payment credentials.',
                'content' => '<h2>Privacy Policy</h2><p>At Golden Green Leaf (GGL&trade;), operated by Sree Karkuvel Agencies, we respect your privacy and are committed to protecting any personal identifiable information you share with us.</p><h3>Information We Collect</h3><p>When you purchase or register on our website, we collect your name, shipping address, mobile phone number, and email address to process orders and provide SMS delivery updates.</p><h3>Payment Security</h3><p>We do not store credit card or debit card numbers on our servers. All transactions are securely encrypted and processed directly by our PCI-DSS compliant payment partner, Razorpay.</p><h3>Contact Us</h3><p>For any privacy concerns, reach our data grievance officer at support@gglproducts.com or sreekarkuvelagencies@gmail.com.</p>',
                'content_ta' => '<h2>தனியுரிமைக் கொள்கை</h2><p>ஸ்ரீ காற்குவேல் ஏஜென்சீஸ் நடத்தும் கோல்டன் கிரீன் லீப் (GGL&trade;) தளத்தில் உங்கள் தனிப்பட்ட தகவல்களின் பாதுகாப்பை நாங்கள் முழுமையாக மதிக்கிறோம்.</p><h3>நாங்கள் சேகரிக்கும் தகவல்கள்</h3><p>நீங்கள் ஆர்டர் செய்யும் போது அல்லது பதிவு செய்யும் போது, ஆர்டர்களைச் செயல்படுத்தவும் டெலிவரி நிலையை எஸ்எம்எஸ் மூலம் தெரிவிக்கவும் உங்கள் பெயர், முகவரி, கைபேசி எண் மற்றும் மின்னஞ்சல் தகவல்களைப் பெறுகிறோம்.</p><h3>பணம் செலுத்தும் பாதுகாப்பு</h3><p>நாங்கள் உங்கள் கிரெடிட் அல்லது டெபிட் கார்டு எண்களை எங்கள் சேவையகங்களில் சேமிப்பதில்லை. அனைத்து பரிவர்த்தனைகளும் ரேஸர்பே (Razorpay) வழியாகப் பாதுகாப்பாக செயலாக்கப்படுகின்றன.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Terms & Conditions',
                'title_ta' => 'விதிமுறைகள் மற்றும் நிபந்தனைகள்',
                'slug' => 'terms-and-conditions',
                'meta_title' => 'Terms & Conditions | Golden Green Leaf',
                'meta_description' => 'Read our terms of service, customer ordering rules, and pricing policies.',
                'content' => '<h2>Terms and Conditions of Sale</h2><p>By accessing or ordering from Golden Green Leaf (GGL&trade;), you agree to be bound by the following terms and conditions:</p><h3>Pricing & Maximum Retail Price (MRP)</h3><p>All prices displayed in our storefront are in Indian Rupees (INR) and represent the Maximum Retail Price (MRP) inclusive of applicable goods and services taxes (GST). We never display wholesale or distributor tariffs.</p><h3>Order Acceptance</h3><p>We reserve the right to refuse or cancel orders due to sudden harvest unavailability, pricing typographical errors, or delivery restrictions to specific PIN codes.</p><h3>Jurisdiction</h3><p>Any disputes arising from purchases shall be subject to the exclusive jurisdiction of the competent courts in Pudukkottai, Tamil Nadu.</p>',
                'content_ta' => '<h2>விற்பனை விதிமுறைகள் மற்றும் நிபந்தனைகள்</h2><p>கோல்டன் கிரீன் லீப் தளத்தைப் பயன்படுத்துவதன் மூலம் கீழ்க்கண்ட விதிமுறைகளை ஏற்றுக்கொள்கிறீர்கள்:</p><h3>விலை விவரம் (MRP)</h3><p>தளத்தில் காட்டப்படும் அனைத்து விலைகளும் ஜிஎஸ்டி (GST) வரி உள்ளிட்ட அதிகபட்ச சில்லறை விலையைக் (MRP) குறிக்கும்.</p><h3>தகராறுகள் மற்றும் அதிகார வரம்பு</h3><p>எழும் எந்தவொரு சட்டரீதியான தகராறுகளும் தமிழ்நாடு புதுக்கோட்டை நீதிமன்றங்களின் அதிகார வரம்பிற்கு உட்பட்டது.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Shipping & Return Policy',
                'title_ta' => 'டெலிவரி மற்றும் திரும்பப் பெறுதல் கொள்கை',
                'slug' => 'shipping-and-returns',
                'meta_title' => 'Shipping & Return Policy | Golden Green Leaf',
                'meta_description' => 'Details on our express courier dispatch, packaging standards, and return guidelines.',
                'content' => '<h2>Shipping &amp; Return Policy</h2><h3>Packaging &amp; Dispatch Standards</h3><p>All oils, teas, honey, and dry fruits are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai depot.</p><h3>Delivery Timeline</h3><ul><li><strong>Tamil Nadu &amp; South India:</strong> 2 to 4 business days.</li><li><strong>Rest of India:</strong> 4 to 7 business days via professional courier networks.</li></ul><h3>Damages &amp; Replacements</h3><p>If your package arrives visibly damaged or tampered with, please take photos and notify us within 48 hours of delivery at <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement promptly.</p>',
                'content_ta' => '<h2>டெலிவரி மற்றும் திரும்பப் பெறுதல் கொள்கை</h2><h3>பேக்கிங் மற்றும் அனுப்புதல்</h3><p>அனைத்து எண்ணெய்கள், தேநீர், தேன் மற்றும் உலர் பழங்கள் உணவுத் தரம் வாய்ந்த பாட்டில்களில் பேக் செய்யப்பட்டு 24 முதல் 48 மணி நேரத்திற்குள் புதுக்கோட்டையிலிருந்து அனுப்பப்படும்.</p><h3>டெலிவரி காலம்</h3><ul><li><strong>தமிழ்நாடு மற்றும் தென்னிந்தியா:</strong> 2 முதல் 4 வேலை நாட்கள்.</li><li><strong>இதர இந்திய பகுதிகள்:</strong> 4 முதல் 7 வேலை நாட்கள்.</li></ul><h3>சேதமடைந்த பொருட்கள் மாற்றுதல்</h3><p>பார்சல் சேதமடைந்திருந்தால், 48 மணி நேரத்திற்குள் புகைப்படத்துடன் support@gglproducts.com அல்லது 8089881225 எண்ணுக்குத் தெரிவிக்கவும். மாற்றுப் பொருள் இலவசமாக அனுப்பி வைக்கப்படும்.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Refund and Return Policy',
                'title_ta' => 'பணம் மற்றும் பொருள் திரும்பப் பெறுதல் கொள்கை',
                'slug' => 'refund-policy',
                'meta_title' => 'Refund and Return Policy | Golden Green Leaf (GGL™)',
                'meta_description' => 'Customer return and refund policy for Golden Green Leaf products.',
                'content' => '<h2>Refund & Cancellation Policy</h2><p>At Golden Green Leaf, customer satisfaction is our highest commitment. Due to the perishable and consumable nature of food products (such as wood-pressed oils, wild honey, and freshly processed teas), returns are accepted under specific conditions.</p><h3>Damaged or Defective Items</h3><p>If your package arrives visibly damaged, leaking, or with broken seals, please notify us within 48 hours of delivery with photos of the package and shipping label to <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement or initiate a full refund promptly.</p><h3>Refund Processing</h3><p>Approved refunds are credited back to the original source of payment within 5 to 7 business days via our secure payment gateway.</p>',
                'content_ta' => '<h2>பணம் திரும்பப்பெறும் மற்றும் ரத்து செய்யும் கொள்கை</h2><p>உணவுப் பொருட்களின் தன்மை காரணமாக, நியாயமான காரணங்களின் அடிப்படையில் மட்டுமே திரும்பப் பெறுதல் ஏற்றுக்கொள்ளப்படும்.</p><h3>சேதம் அல்லது குறைபாடுள்ள பொருட்கள்</h3><p>பார்சல் சேதமடைந்து கசிந்திருந்தால், டெலிவரி செய்யப்பட்ட 48 மணி நேரத்திற்குள் புகைப்பட ஆதாரத்துடன் support@gglproducts.com அல்லது 8089881225 என்ற எண்ணுக்குத் தெரிவிக்கவும். மாற்றுப் பொருள் அல்லது முழு பணம் திரும்ப வழங்கப்படும்.</p><h3>பணம் திரும்பப் பெறும் காலம்</h3><p>அங்கீகரிக்கப்பட்ட பணமானது 5 முதல் 7 வேலை நாட்களுக்குள் பணம் செலுத்திய வங்கி கணக்கிற்குத் திருப்பி அனுப்பப்படும்.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Shipping and Delivery',
                'title_ta' => 'டெலிவரி மற்றும் விநியோகக் கொள்கை',
                'slug' => 'shipping-policy',
                'meta_title' => 'Shipping and Delivery | Golden Green Leaf (GGL™)',
                'meta_description' => 'Fast courier dispatch and delivery policy for Golden Green Leaf products.',
                'content' => '<h2>Shipping & Dispatch Policy</h2><h3>Packaging & Dispatch Standards</h3><p>All oils, teas, honey, and dry fruits are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai depot.</p><h3>Delivery Timeline</h3><ul><li><strong>Tamil Nadu & South India:</strong> 2 to 4 business days.</li><li><strong>Rest of India:</strong> 4 to 7 business days via professional express courier networks.</li></ul><h3>Tracking Your Delivery</h3><p>Once dispatched, tracking links and courier AWB details are sent via SMS and email. You can also monitor your live shipment progress directly from your account order history.</p>',
                'content_ta' => '<h2>டெலிவரி மற்றும் விநியோகக் கொள்கை</h2><h3>பேக்கிங் மற்றும் அனுப்புதல்</h3><p>அனைத்து பொருட்களும் உணவுத் தரம் வாய்ந்த காற்றுப்புகா பாட்டில்களில் பேக் செய்யப்பட்டு 24 முதல் 48 மணி நேரத்திற்குள் அனுப்பப்படும்.</p><h3>டெலிவரி கால அளவு</h3><ul><li><strong>தமிழ்நாடு மற்றும் தென்னிந்தியா:</strong> 2 முதல் 4 வேலை நாட்கள்.</li><li><strong>இதர இந்திய பகுதிகள்:</strong> 4 முதல் 7 வேலை நாட்கள்.</li></ul><h3>டெலிவரி கண்காணிப்பு</h3><p>பொருட்கள் அனுப்பப்பட்டவுடன் டிராக்கிங் இணைப்பு SMS மற்றும் மின்னஞ்சல் வழியாக அனுப்பப்படும்.</p>',
                'is_active' => true,
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
