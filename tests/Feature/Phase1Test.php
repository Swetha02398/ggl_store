<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);

        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'phone' => '9876543210',
            'password' => Hash::make('Customer@123'),
        ]);
    }

    public function test_storefront_home_page_loads_with_brand(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Golden Green Leaf');
        $response->assertSee('GGL™');
    }

    public function test_logo_assets_exist_and_are_configured(): void
    {
        $logoLight = config('brand.logo_light');
        $logoDark = config('brand.logo_dark');
        $favicon = config('brand.favicon');
        $appleIcon = config('brand.apple_touch_icon');

        $this->assertFileExists(public_path($logoLight));
        $this->assertFileExists(public_path($logoDark));
        $this->assertFileExists(public_path($favicon));
        $this->assertFileExists(public_path($appleIcon));
    }

    public function test_admin_dashboard_is_protected_from_guests(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_seeded_credentials(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@gglproducts.com',
            'password' => 'Admin@GGL2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(Admin::where('email', 'admin@gglproducts.com')->first(), 'admin');
    }

    public function test_admin_dashboard_loads_for_authenticated_admin(): void
    {
        $admin = Admin::where('email', 'admin@gglproducts.com')->first();
        $response = $this->actingAs($admin, 'admin')->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');
        $response->assertSee('GGL Admin');
    }

    public function test_customer_can_register_and_authenticate(): void
    {
        $email = 'new_customer_' . uniqid() . '@example.com';
        $response = $this->post('/register', [
            'name' => 'Kavitha R',
            'email' => $email,
            'phone' => '9840123456',
            'password' => 'SecurePass@123',
            'password_confirmation' => 'SecurePass@123',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', ['email' => $email]);
        $this->assertAuthenticated('web');
    }

    public function test_customer_can_login(): void
    {
        $response = $this->post('/login', [
            'email' => 'customer@example.com',
            'password' => 'Customer@123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated('web');
    }

    public function test_customer_profile_requires_authentication(): void
    {
        $response = $this->get('/account/profile');
        $response->assertRedirect('/login');
    }
}
