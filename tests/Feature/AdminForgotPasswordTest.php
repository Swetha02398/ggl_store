<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
    }

    public function test_admin_can_view_forgot_password_page(): void
    {
        $response = $this->get(route('admin.forgot-password'));
        $response->assertStatus(200);
        $response->assertSee('Password Recovery Protocol');
    }

    public function test_unregistered_email_is_rejected(): void
    {
        $response = $this->post(route('admin.send-otp'), [
            'email' => 'nonexistent@gglproducts.com',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_registered_admin_can_request_otp_and_verify(): void
    {
        $admin = Admin::first();
        $this->assertNotNull($admin, 'Admin record should exist.');

        $response = $this->post(route('admin.send-otp'), [
            'email' => $admin->email,
        ]);

        $response->assertRedirect(route('admin.verify-otp'));
        $response->assertSessionHas('admin_reset_email', $admin->email);
        $this->assertNotEmpty(session('admin_reset_otp'));

        $otp = session('admin_reset_otp');

        // Test invalid OTP
        $invalidOtpResponse = $this->post(route('admin.verify-otp.submit'), [
            'otp' => '000000',
        ]);
        $invalidOtpResponse->assertSessionHasErrors(['otp']);

        // Test valid OTP
        $validOtpResponse = $this->post(route('admin.verify-otp.submit'), [
            'otp' => $otp,
        ]);
        $validOtpResponse->assertRedirect(route('admin.reset-password'));
        $this->assertTrue(session('admin_otp_verified'));

        // Test resetting password
        $newPassword = 'NewSecretPassword123!';
        $resetResponse = $this->post(route('admin.reset-password.submit'), [
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $resetResponse->assertRedirect(route('admin.login'));
        $resetResponse->assertSessionHas('success');

        // Verify password was updated in DB
        $admin->refresh();
        $this->assertTrue(Hash::check($newPassword, $admin->password));
    }
}
