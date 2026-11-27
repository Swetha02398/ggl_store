<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\Banner;
use App\Models\Shared\Category;
use App\Models\Shared\Coupon;
use App\Models\Shared\Enquiry;
use App\Models\Shared\Order;
use App\Models\Shared\Page;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4Test extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);
        $this->seed(CouponSeeder::class);
        $this->seed(ContentSeeder::class);

        $this->admin = Admin::where('email', 'admin@gglproducts.com')->first();
        $this->user = User::factory()->create([
            'email' => 'customer@example.com',
            'phone' => '9876543210',
        ]);
    }

    public function test_home_page_loads_with_managed_content(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Pure Nilgiri Harvests & Aroma Teas');
        $response->assertSee('Explore by Category');
        $response->assertSee('Behind the Harvest');
        $response->assertSee('The Sree Karkuvel Heritage');
    }

    public function test_static_pages_load_cleanly(): void
    {
        $aboutRes = $this->get('/about-us');
        $aboutRes->assertStatus(200);
        $aboutRes->assertSee('Sree Karkuvel Agencies');
        $aboutRes->assertSee('Subha');

        $privacyRes = $this->get('/privacy-policy');
        $privacyRes->assertStatus(200);
        $privacyRes->assertSee('Privacy Policy');

        $termsRes = $this->get('/terms-and-conditions');
        $termsRes->assertStatus(200);
        $termsRes->assertSee('Maximum Retail Price (MRP)');

        $shippingRes = $this->get('/shipping-and-returns');
        $shippingRes->assertStatus(200);
        $shippingRes->assertSee('Packaging & Dispatch Standards');
    }

    public function test_customer_can_submit_contact_enquiry(): void
    {
        $contactPage = $this->get('/contact');
        $contactPage->assertStatus(200);
        $contactPage->assertSee('Get in Touch With Us');

        $submitRes = $this->post('/contact', [
            'name' => 'Meenakshi Sundaram',
            'email' => 'meenakshi@example.com',
            'phone' => '9840123456',
            'subject' => 'Wholesale harvest query',
            'message' => 'Interested in pure wood-pressed groundnut oil bulk batches.',
        ]);

        $submitRes->assertSessionHas('success');
        $this->assertDatabaseHas('enquiries', [
            'name' => 'Meenakshi Sundaram',
            'email' => 'meenakshi@example.com',
            'phone' => '9840123456',
            'is_read' => false,
        ]);
    }

    public function test_dynamic_sitemap_and_robots(): void
    {
        // 1. Dynamic Sitemap
        $sitemapRes = $this->get('/sitemap.xml');
        $sitemapRes->assertStatus(200);
        $sitemapRes->assertHeader('Content-Type', 'application/xml');
        $sitemapRes->assertSee(url('/'));
        $sitemapRes->assertSee(url('/about-us'));
        $sitemapRes->assertSee(url('/category/wood-pressed-oils'));

        // 2. Dynamic Robots.txt
        $robotsRes = $this->get('/robots.txt');
        $robotsRes->assertStatus(200);
        $robotsRes->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $robotsRes->assertSee('User-agent: *');
        $robotsRes->assertSee('Disallow: /admin/');
        $robotsRes->assertSee('Sitemap: ' . url('/sitemap.xml'));
    }

    public function test_admin_dashboard_stat_cards_and_chart(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Orders');
        $response->assertSee('Pending Dispatch');
        $response->assertSee('Catalog Products');
        $response->assertSee('Low / Zero Stock');
        $response->assertSee('Customers');
        $response->assertSee('Paid Revenue');
        $response->assertSee('7-Day Order Volume & Trends');
    }

    public function test_admin_banners_crud(): void
    {
        // 1. Create banner
        $createRes = $this->actingAs($this->admin, 'admin')->post('/admin/banners', [
            'title' => 'Festive Cold-Pressed Sesame Oil Special',
            'subtitle' => 'Traditional palm jaggery blended gingelly oil.',
            'badge_text' => 'Diwali Harvest',
            'button_text' => 'Shop Now',
            'button_link' => '/category/wood-pressed-oils',
            'sort_order' => 5,
            'is_active' => 1,
        ]);
        $createRes->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseHas('banners', ['title' => 'Festive Cold-Pressed Sesame Oil Special']);

        $banner = Banner::where('title', 'Festive Cold-Pressed Sesame Oil Special')->first();

        // 2. Update banner
        $updateRes = $this->actingAs($this->admin, 'admin')->put('/admin/banners/' . $banner->id, [
            'title' => 'Festive Gingelly Oil Special',
            'button_text' => 'Explore',
            'button_link' => '/products',
            'sort_order' => 6,
            'is_active' => 1,
        ]);
        $updateRes->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseHas('banners', ['title' => 'Festive Gingelly Oil Special']);

        // 3. Delete banner
        $delRes = $this->actingAs($this->admin, 'admin')->delete('/admin/banners/' . $banner->id);
        $delRes->assertRedirect(route('admin.banners.index'));
        $this->assertDatabaseMissing('banners', ['title' => 'Festive Gingelly Oil Special']);
    }

    public function test_admin_promo_sections_and_video(): void
    {
        $section = PromoSection::first();

        $updateRes = $this->actingAs($this->admin, 'admin')->put('/admin/promo-sections/' . $section->id, [
            'title' => 'Top Recommended Nilgiri Blends',
            'subtitle' => 'Hand-curated estate picks',
            'sort_order' => 1,
            'is_active' => 1,
        ]);
        $updateRes->assertSessionHas('success');
        $section->refresh();
        $this->assertEquals('Top Recommended Nilgiri Blends', $section->title);

        // Update video
        $videoRes = $this->actingAs($this->admin, 'admin')->post('/admin/promo-sections/video', [
            'promo_video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'promo_video_title' => 'Heritage Oil Pressing in Tamil Nadu',
        ]);
        $videoRes->assertSessionHas('success');
        $this->assertEquals('https://www.youtube.com/embed/dQw4w9WgXcQ', Setting::get('promo_video_url'));
    }

    public function test_admin_pages_content_editor(): void
    {
        $page = Page::where('slug', 'about-us')->first();

        $res = $this->actingAs($this->admin, 'admin')->put('/admin/pages/' . $page->id, [
            'title' => 'About Golden Green Leaf (GGL™)',
            'content' => '<h2>Our Pudukkottai Heritage</h2><p>Updated brand history of Sree Karkuvel Agencies.</p>',
            'meta_title' => 'Heritage & Purity | GGL',
            'meta_description' => 'Detailed farm origins.',
            'is_active' => 1,
        ]);
        $res->assertRedirect(route('admin.pages.index'));
        $page->refresh();
        $this->assertEquals('Heritage & Purity | GGL', $page->meta_title);
    }

    public function test_admin_enquiries_management(): void
    {
        $enquiry = Enquiry::create([
            'name' => 'Kavitha R',
            'email' => 'kavitha@example.com',
            'phone' => '9443312345',
            'subject' => 'Packaging query',
            'message' => 'Are your glass bottles sealed?',
            'is_read' => false,
        ]);

        // List enquiries
        $listRes = $this->actingAs($this->admin, 'admin')->get('/admin/enquiries');
        $listRes->assertStatus(200);
        $listRes->assertSee('Kavitha R');

        // Mark as read
        $readRes = $this->actingAs($this->admin, 'admin')->put('/admin/enquiries/' . $enquiry->id . '/read');
        $readRes->assertSessionHas('success');
        $enquiry->refresh();
        $this->assertTrue($enquiry->is_read);

        // Delete enquiry
        $delRes = $this->actingAs($this->admin, 'admin')->delete('/admin/enquiries/' . $enquiry->id);
        $delRes->assertSessionHas('success');
        $this->assertDatabaseMissing('enquiries', ['id' => $enquiry->id]);
    }

    public function test_admin_customer_directory_and_show(): void
    {
        // List customers
        $listRes = $this->actingAs($this->admin, 'admin')->get('/admin/customers');
        $listRes->assertStatus(200);
        $listRes->assertSee($this->user->name);

        // View customer profile
        $showRes = $this->actingAs($this->admin, 'admin')->get('/admin/customers/' . $this->user->id);
        $showRes->assertStatus(200);
        $showRes->assertSee($this->user->name);
        $showRes->assertSee($this->user->email);
    }

    public function test_admin_reports_and_csv_export(): void
    {
        // 1. Reports view
        $reportRes = $this->actingAs($this->admin, 'admin')->get('/admin/reports');
        $reportRes->assertStatus(200);
        $reportRes->assertSee('Sales & Order Reports');
        $reportRes->assertSee('Export CSV Spreadsheet');

        // 2. CSV Stream Export
        $exportRes = $this->actingAs($this->admin, 'admin')->get('/admin/reports/export');
        $exportRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportRes->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment; filename=', $exportRes->headers->get('Content-Disposition'));
    }

    public function test_admin_settings_update(): void
    {
        $settingsData = [
            'brand_name' => 'Golden Green Leaf',
            'brand_tagline' => '100% Farm Pure Harvests',
            'company_name' => 'Sree Karkuvel Agencies',
            'owner_name' => 'Subha M',
            'address' => '63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001',
            'phone_1' => '8089881225',
            'phone_2' => '8189828844',
            'email' => 'sreekarkuvelagencies@gmail.com',
            'support_email' => 'support@gglproducts.com',
            'gstin' => '33FWSPS1961M1ZN',
            'fssai_licence' => '12423008000456',
            'guest_checkout' => 1,
            'low_stock_threshold' => 8,
            'sms_enabled' => 1,
        ];

        $res = $this->actingAs($this->admin, 'admin')->post('/admin/settings', $settingsData);
        $res->assertSessionHas('success');

        $this->assertEquals('8', Setting::get('low_stock_threshold'));
        $this->assertEquals('Subha M', Setting::get('owner_name'));
    }
}
