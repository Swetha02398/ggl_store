<?php

namespace Tests\Feature;

use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->seed(ContentSeeder::class);
    }

    public function test_register_page_loads_successfully_without_vite_error(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Create Account');
    }

    public function test_register_creates_user_and_redirects_to_login_without_autologin(): void
    {
        $email = 'flow_test_' . uniqid() . '@example.com';

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => $email,
            'phone' => '9876543210',
            'password' => 'SecurePass@123',
            'password_confirmation' => 'SecurePass@123',
        ]);

        // Must redirect to login page (not home)
        $response->assertRedirect(route('site.login'));
        $response->assertSessionHas('success');

        // User must be created in database
        $this->assertDatabaseHas('users', ['email' => $email]);

        // User must NOT be logged in automatically (must remain guest)
        $this->assertGuest('web');
    }

    public function test_register_fails_when_phone_exceeds_10_digits(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'phone_invalid_' . uniqid() . '@example.com',
            'phone' => '979797979797979',
            'password' => 'SecurePass@123',
            'password_confirmation' => 'SecurePass@123',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_register_fails_when_phone_has_invalid_characters(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'phone_chars_' . uniqid() . '@example.com',
            'phone' => '98765abcde',
            'password' => 'SecurePass@123',
            'password_confirmation' => 'SecurePass@123',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_logout_via_get_redirects_to_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')->get('/logout');

        $response->assertRedirect(route('site.home'));
        $this->assertGuest('web');
    }

    public function test_logout_via_post_redirects_to_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')->post('/logout');

        $response->assertRedirect(route('site.home'));
        $this->assertGuest('web');
    }

    public function test_unauthenticated_logout_redirects_to_home_without_419(): void
    {
        $response = $this->get('/logout');
        $response->assertRedirect(route('site.home'));

        $response = $this->post('/logout');
        $response->assertRedirect(route('site.home'));
    }
}
