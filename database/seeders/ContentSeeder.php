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
            'promo_video_url' => 'https://www.youtube.com/embed/ScMzIvxBSi4',
            'promo_video_title' => 'The Journey of Pure Leaves & Traditional Oils',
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
                'subtitle' => 'Handcrafted whole green leaves, aromatic fruit blends, and rich luxury CTC infusions directly from high-elevation estates.',
                'badge_text' => '100% Organically Grown',
                'image_path' => 'images/banners/banner-tea.svg',
                'button_text' => 'Explore Tea Ranges',
                'button_link' => '/category/tea',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Traditional Wood-Pressed Pure Oils',
                'subtitle' => 'Slowly extracted in traditional wooden Vaagai chekku at room temperature. Zero chemical bleaching or heat degradation.',
                'badge_text' => 'Vaagai Chekku Tradition',
                'image_path' => 'images/banners/banner-oils.svg',
                'button_text' => 'Shop Pure Oils',
                'button_link' => '/category/wood-pressed-oils',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Raw Forest Honey & Indigenous Ghee',
                'subtitle' => 'Unpasteurized wildflower honey and cultured A2 country butter ghee packed with natural enzymes and aroma.',
                'badge_text' => 'Pure Farm to Table',
                'image_path' => 'images/banners/banner-honey-ghee.svg',
                'button_text' => 'Taste the Purity',
                'button_link' => '/category/honey-ghee-nattusarkarai',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Traditional Aval Flakes & Ancient Millets',
                'subtitle' => 'Hand-pounded red rice aval, dietary millet flakes (Ragi, Thinai, Kuthiraivali) high in iron and wholesome fiber.',
                'badge_text' => 'Ancient Grains & Flakes',
                'image_path' => 'images/banners/banner-flakes.svg',
                'button_text' => 'Discover Healthy Flakes',
                'button_link' => '/category/aval-flakes',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Artisanal Luxury Chocolates & Rich Dry Fruits',
                'subtitle' => 'Velvety cacao squares, fruit filling delights, and premium roasted dry fruits crafted for healthy luxury snacking.',
                'badge_text' => 'Artisanal Confectionery',
                'image_path' => 'images/banners/banner-chocolates.svg',
                'button_text' => 'Indulge in Chocolates',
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
                'slug' => 'best-sellers',
                'subtitle' => 'The most loved staples of Tamil Nadu households.',
                'type' => 'best_sellers',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'New Season Harvests',
                'slug' => 'new-arrivals',
                'subtitle' => 'Freshly harvested and packaged in Pudukkottai.',
                'type' => 'new_arrivals',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Seasonal Special Offers',
                'slug' => 'offers',
                'subtitle' => 'Special bundled savings and festive combinations.',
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
                'slug' => 'about-us',
                'meta_title' => 'About Us | Golden Green Leaf (GGL™) Pudukkottai',
                'meta_description' => 'Discover the story of Golden Green Leaf and Sree Karkuvel Agencies, bringing pure natural products from Tamil Nadu farms.',
                'content' => '<h2>Welcome to Golden Green Leaf (GGL&trade;)</h2><p>Golden Green Leaf is a premium natural food brand operated by <strong>Sree Karkuvel Agencies</strong>, under the proprietary leadership of <strong>Subha</strong> in Pudukkottai, Tamil Nadu.</p><p>We specialize in sourcing and processing unadulterated, wholesome food staples directly from certified agricultural growers. Our mission is to restore traditional purity to Indian dining tables by avoiding harmful synthetic preservatives, mineral oils, chemical refining, and artificial essences.</p><h3>Our Purity Commitment</h3><ul><li><strong>Traditional Wood-Pressed Chekku Oils:</strong> Groundnut, sesame, and coconut crushed slowly at cold temperatures.</li><li><strong>Nilgiri Mountain Teas:</strong> CTC, whole green leaf, aroma blends, and antioxidant-rich herbal infusions.</li><li><strong>Pure Forest Wild Honey & Ghee:</strong> Sourced ethically without heat pasteurization.</li><li><strong>Traditional Millets & Flakes (Aval):</strong> Nutrient-dense red rice, pulses, and grain flakes.</li></ul><p>Our registered facility is situated at 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001. GSTIN: 33FWSPS1961M1ZN.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'meta_title' => 'Privacy Policy | Golden Green Leaf',
                'meta_description' => 'Our commitment to safeguarding your personal data, order records, and payment credentials.',
                'content' => '<h2>Privacy Policy</h2><p>At Golden Green Leaf (GGL&trade;), operated by Sree Karkuvel Agencies, we respect your privacy and are committed to protecting any personal identifiable information you share with us.</p><h3>Information We Collect</h3><p>When you purchase or register on our website, we collect your name, shipping address, mobile phone number, and email address to process orders and provide SMS delivery updates.</p><h3>Payment Security</h3><p>We do not store credit card or debit card numbers on our servers. All transactions are securely encrypted and processed directly by our PCI-DSS compliant payment partner, Razorpay.</p><h3>Contact Us</h3><p>For any privacy concerns, reach our data grievance officer at support@gglproducts.com or sreekarkuvelagencies@gmail.com.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'meta_title' => 'Terms & Conditions | Golden Green Leaf',
                'meta_description' => 'Read our terms of service, customer ordering rules, and pricing policies.',
                'content' => '<h2>Terms and Conditions of Sale</h2><p>By accessing or ordering from Golden Green Leaf (GGL&trade;), you agree to be bound by the following terms and conditions:</p><h3>Pricing & Maximum Retail Price (MRP)</h3><p>All prices displayed in our storefront are in Indian Rupees (INR) and represent the Maximum Retail Price (MRP) inclusive of applicable goods and services taxes (GST). We never display wholesale or distributor tariffs.</p><h3>Order Acceptance</h3><p>We reserve the right to refuse or cancel orders due to sudden harvest unavailability, pricing typographical errors, or delivery restrictions to specific PIN codes.</p><h3>Jurisdiction</h3><p>Any disputes arising from purchases shall be subject to the exclusive jurisdiction of the competent courts in Pudukkottai, Tamil Nadu.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Shipping & Return Policy',
                'slug' => 'shipping-and-returns',
                'meta_title' => 'Shipping & Return Policy | Golden Green Leaf',
                'meta_description' => 'Details on our express courier dispatch, packaging standards, and return guidelines.',
                'content' => '<h2>Shipping &amp; Return Policy</h2><h3>Packaging &amp; Dispatch Standards</h3><p>All oils, teas, honey, and dry fruits are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai depot.</p><h3>Delivery Timeline</h3><ul><li><strong>Tamil Nadu &amp; South India:</strong> 2 to 4 business days.</li><li><strong>Rest of India:</strong> 4 to 7 business days via professional courier networks.</li></ul><h3>Damages &amp; Replacements</h3><p>If your package arrives visibly damaged or tampered with, please take photos and notify us within 48 hours of delivery at <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement promptly.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Refund Policy',
                'slug' => 'refund-policy',
                'meta_title' => 'Refund Policy | Golden Green Leaf (GGL™)',
                'meta_description' => 'Customer return and refund policy for Golden Green Leaf products.',
                'content' => '<h2>Refund & Cancellation Policy</h2><p>At Golden Green Leaf, customer satisfaction is our highest commitment. Due to the perishable and consumable nature of food products (such as wood-pressed oils, wild honey, and freshly processed teas), returns are accepted under specific conditions.</p><h3>Damaged or Defective Items</h3><p>If your package arrives visibly damaged, leaking, or with broken seals, please notify us within 48 hours of delivery with photos of the package and shipping label to <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement or initiate a full refund promptly.</p><h3>Refund Processing</h3><p>Approved refunds are credited back to the original source of payment within 5 to 7 business days via our secure payment gateway.</p>',
                'is_active' => true,
            ],
            [
                'title' => 'Shipping Policy',
                'slug' => 'shipping-policy',
                'meta_title' => 'Shipping Policy | Golden Green Leaf (GGL™)',
                'meta_description' => 'Fast courier dispatch and delivery policy for Golden Green Leaf products.',
                'content' => '<h2>Shipping & Dispatch Policy</h2><h3>Packaging & Dispatch Standards</h3><p>All oils, teas, honey, and dry fruits are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai depot.</p><h3>Delivery Timeline</h3><ul><li><strong>Tamil Nadu & South India:</strong> 2 to 4 business days.</li><li><strong>Rest of India:</strong> 4 to 7 business days via professional express courier networks.</li></ul><h3>Tracking Your Delivery</h3><p>Once dispatched, tracking links and courier AWB details are sent via SMS and email. You can also monitor your live shipment progress directly from your account order history.</p>',
                'is_active' => true,
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(['slug' => $p['slug']], $p);
        }
    }
}
