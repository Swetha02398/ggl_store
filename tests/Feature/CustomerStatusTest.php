<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
    }

    public function test_active_customer_can_login(): void
    {
        $customer = User::factory()->create([
            'email' => 'active@example.com',
            'password' => bcrypt('password123'),
            'is_active' => true,
        ]);

        $res = $this->post('/login', [
            'email' => 'active@example.com',
            'password' => 'password123',
        ]);

        $res->assertRedirect('/');
        $this->assertAuthenticatedAs($customer, 'web');
    }

    public function test_inactive_customer_cannot_login(): void
    {
        $customer = User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => bcrypt('password123'),
            'is_active' => false,
        ]);

        $res = $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $res->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }

    public function test_admin_can_toggle_customer_status_via_ajax(): void
    {
        $admin = Admin::where('email', 'admin@gglproducts.com')->first();
        $customer = User::factory()->create([
            'email' => 'toggle@example.com',
            'is_active' => true,
        ]);

        $res = $this->actingAs($admin, 'admin')->postJson("/admin/customers/{$customer->id}/toggle-status");

        $res->assertStatus(200);
        $res->assertJson([
            'success' => true,
            'is_active' => false,
            'status' => 'inactive',
        ]);

        $customer->refresh();
        $this->assertFalse($customer->is_active);
    }
}
