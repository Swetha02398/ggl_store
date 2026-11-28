<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\Setting;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BannerAdVideoTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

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

        $this->admin = Admin::first();
    }

    public function test_admin_can_upload_banner_ad_video_file_and_display_on_home(): void
    {
        $videoFile = UploadedFile::fake()->create('ad-promo.mp4', 1024, 'video/mp4');

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/promo-sections/video', [
            'video_file' => $videoFile,
            'promo_video_title' => 'Fresh Wood Pressed Sesame Oil Ads',
            'promo_video_title_ta' => 'மரச்செக்கு நல்லெண்ணெய் விளம்பரம்',
            'promo_video_badge' => 'Exclusive Offer',
            'promo_video_badge_ta' => 'சிறப்பு தள்ளுபடி விளம்பரம்',
            'promo_video_link' => '/products',
            'promo_video_button_text' => 'Buy Now',
            'promo_video_button_text_ta' => 'இப்போதே வாங்குங்கள்',
            'promo_video_enabled' => 1,
            'promo_video_autoplay' => 1,
            'promo_video_loop' => 1,
            'promo_video_muted' => 1,
            'promo_video_controls' => 1,
        ]);

        $response->assertSessionHas('success');

        $uploadedPath = Setting::get('promo_video_file');
        $this->assertNotEmpty($uploadedPath);
        $this->assertFileExists(public_path($uploadedPath));

        // Test Storefront displays HTML5 video tag with uploaded file
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('<video', false);
        $homeRes->assertSee(basename($uploadedPath));
        $homeRes->assertSee('Fresh Wood Pressed Sesame Oil Ads');
        $homeRes->assertSee('/products');
        $homeRes->assertSee('Buy Now');

        // Test removing uploaded video reverts cleanly
        $removeRes = $this->actingAs($this->admin, 'admin')->post('/admin/promo-sections/video/remove-file');
        $removeRes->assertSessionHas('success');
        $this->assertEmpty(Setting::get('promo_video_file'));
        $this->assertFileDoesNotExist(public_path($uploadedPath));

        // Storefront should now display iframe fallback
        $homeResAfter = $this->get('/');
        $homeResAfter->assertStatus(200);
        $homeResAfter->assertSee('<iframe', false);
    }
}
