<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
        $this->admin = Admin::where('email', 'admin@gglproducts.com')->first();
    }

    public function test_admin_can_view_customers_page(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.customers.index'));
        $response->assertStatus(200);
        $response->assertSee('Add Customer');
        // Assert eye icon is removed
        $response->assertDontSee('View Customer Details & Orders');
    }

    public function test_admin_can_create_customer(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.customers.store'), [
            'name' => 'Karthi Test',
            'email' => 'karthi@example.com',
            'phone' => '+91 9876543210',
            'password' => 'secret123',
            'locale' => 'ta',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Karthi Test',
            'email' => 'karthi@example.com',
            'phone' => '9876543210',
            'locale' => 'ta',
            'is_active' => 1,
        ]);

        $customer = User::where('email', 'karthi@example.com')->first();
        $this->assertNotNull($customer);
        $this->assertTrue(Hash::check('secret123', $customer->password));
        $this->assertNotNull($customer->email_verified_at);
    }

    public function test_customer_creation_validates_email_and_password(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.customers.store'), [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_customer_creation_validates_phone_number(): void
    {
        // Invalid: starts with 2 (must be 6-9 in India)
        $response1 = $this->actingAs($this->admin, 'admin')->post(route('admin.customers.store'), [
            'name' => 'Phone Tester',
            'email' => 'phone1@example.com',
            'phone' => '2345678901',
            'password' => 'secret123',
        ]);
        $response1->assertSessionHasErrors('phone');

        // Invalid: only 7 digits
        $response2 = $this->actingAs($this->admin, 'admin')->post(route('admin.customers.store'), [
            'name' => 'Phone Tester',
            'email' => 'phone2@example.com',
            'phone' => '9876543',
            'password' => 'secret123',
        ]);
        $response2->assertSessionHasErrors('phone');

        // Valid: 10 digits starting with 8
        $response3 = $this->actingAs($this->admin, 'admin')->post(route('admin.customers.store'), [
            'name' => 'Phone Tester',
            'email' => 'phone3@example.com',
            'phone' => '8248679849',
            'password' => 'secret123',
        ]);
        $response3->assertSessionDoesntHaveErrors('phone');
    }

    public function test_admin_can_update_customer_details(): void
    {
        $customer = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '8111111111',
            'password' => Hash::make('oldpassword'),
            'is_active' => true,
            'locale' => 'en',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.customers.update', $customer->id), [
            'name' => 'New Updated Name',
            'email' => 'new@example.com',
            'phone' => '9999999999',
            'password' => '', // blank should keep old password
            'locale' => 'ta',
            'is_active' => '0',
        ]);

        $response->assertSessionHas('success');

        $customer->refresh();
        $this->assertEquals('New Updated Name', $customer->name);
        $this->assertEquals('new@example.com', $customer->email);
        $this->assertEquals('9999999999', $customer->phone);
        $this->assertEquals('ta', $customer->locale);
        $this->assertFalse($customer->is_active);
        $this->assertTrue(Hash::check('oldpassword', $customer->password));
    }

    public function test_admin_can_update_customer_password(): void
    {
        $customer = User::factory()->create([
            'password' => Hash::make('oldpassword'),
        ]);

        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.customers.update', $customer->id), [
            'name' => $customer->name,
            'email' => $customer->email,
            'password' => 'newpassword123',
            'is_active' => '1',
        ]);

        $response->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('newpassword123', $customer->password));
    }
}
