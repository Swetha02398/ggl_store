<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->admin = Admin::first();
    }

    public function test_admin_can_view_profile_edit_page(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.profile.edit'));
        $response->assertStatus(200);
        $response->assertSee('Admin Profile');
        $response->assertSee($this->admin->email);
        $response->assertSee('Non-editable');
        // Ensure Change Password and Quick Tools are removed
        $response->assertDontSee('Current Password');
        $response->assertDontSee('Quick Administrative Tools');
    }

    public function test_admin_can_update_profile_name(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.profile.update'), [
            'name' => 'Updated Admin Name',
        ]);

        $response->assertRedirect(route('admin.profile.edit'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('admins', [
            'id'    => $this->admin->id,
            'name'  => 'Updated Admin Name',
            'email' => $this->admin->email, // Email stays untouched
        ]);
    }

    public function test_admin_can_clear_cache(): void
    {
        $response = $this->actingAs($this->admin, 'admin')
            ->postJson(route('admin.cache.clear'));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
    }
}
