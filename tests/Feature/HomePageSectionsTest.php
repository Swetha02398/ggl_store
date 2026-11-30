<?php

namespace Tests\Feature;

use App\Models\Shared\Product;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageSectionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            AdminSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            ContentSeeder::class,
        ]);
    }

    public function test_home_page_displays_our_collections_and_offers_and_coupons(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Our Collections main section
        $response->assertSee('OUR COLLECTIONS');
        $response->assertSee('BEST SELLERS');
        $response->assertSee("Customer's Top Choice");
        $response->assertSee('NEW ARRIVALS');
        $response->assertSee('Freshly Added');
        $response->assertSee('FEATURED PRODUCTS');
        $response->assertSee('Most Loved');

        // Special Offers (Option A - Products Grid)
        $response->assertSee('Seasonal Special Offers');
        $response->assertSee('Special Harvest Deals');
        $response->assertSee('Special Offer');
        $response->assertSee('line-through');
        $response->assertSee('Deal');
        $response->assertSee('OFF');

        // Promotional Coupons Banner Strip
        $response->assertSee('Promotional Coupons &amp; Promo Codes', false);
        $response->assertSee('Extra Cart Savings');
        $response->assertSee('WELCOME10');
        $response->assertSee('GGLFLAT100');
        $response->assertSee('FESTIVE20');
        $response->assertSee('Copy Code');
    }

    public function test_home_page_sections_render_in_tamil(): void
    {
        $response = $this->get('/?lang=ta');
        $response->assertStatus(200);

        // Tamil titles
        $response->assertSee('எங்கள் தொகுப்புகள்');
        $response->assertSee('அதிக விற்பனை');
        $response->assertSee('வாடிக்கையாளர்களின் முதல் தேர்வு');
        $response->assertSee('புதிய வரவுகள்');
        $response->assertSee('புதிதாக சேர்க்கப்பட்டவை');
        $response->assertSee('சிறப்புத் தயாரிப்புகள்');
        $response->assertSee('அனைவராலும் விரும்பப்படுபவை');
        $response->assertSee('பருவகால சிறப்புச் சலுகைகள்');
        $response->assertSee('சிறப்பு விளைபொருள் சலுகைகள்');
        $response->assertSee('சிறப்புச் சலுகை');
        $response->assertSee('சலுகை விலை');
        $response->assertSee('line-through');
        $response->assertSee('விளம்பர கூப்பன்கள் &amp; குறியீடுகள்', false);
        $response->assertSee('WELCOME10');
        $response->assertSee('குறியீட்டை நகலெடு');
    }
}
