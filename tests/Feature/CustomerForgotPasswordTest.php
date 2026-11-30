<?php

namespace Tests\Feature;

use App\Models\Shared\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_view_forgot_password_page(): void
    {
        $response = $this->get(route('site.password.request'));
        $response->assertStatus(200);
        $response->assertSee('Reset Password');
    }

    public function test_unregistered_customer_email_is_rejected(): void
    {
        $response = $this->post(route('site.password.email'), [
            'email' => 'unregistered_person@example.com',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_registered_customer_can_request_otp_verify_and_reset_password(): void
    {
        $user = User::factory()->create([
            'email' => 'testcustomer@example.com',
            'password' => Hash::make('OldPassword123!'),
        ]);

        $response = $this->post(route('site.password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('site.password.verify'));
        $response->assertSessionHas('customer_reset_email', $user->email);
        $this->assertNotEmpty(session('customer_reset_otp'));

        $otp = session('customer_reset_otp');

        // Test invalid OTP
        $invalidOtpResponse = $this->post(route('site.password.verify.submit'), [
            'otp' => '000000',
        ]);
        $invalidOtpResponse->assertSessionHasErrors(['otp']);

        // Test valid OTP
        $validOtpResponse = $this->post(route('site.password.verify.submit'), [
            'otp' => $otp,
        ]);
        $validOtpResponse->assertRedirect(route('site.password.reset'));
        $this->assertTrue(session('customer_otp_verified'));

        // Test resetting password
        $newPassword = 'NewSecretCustomerPassword123!';
        $resetResponse = $this->post(route('site.password.reset.submit'), [
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ]);

        $resetResponse->assertRedirect(route('site.login'));
        $resetResponse->assertSessionHas('success');

        // Verify password was updated in DB
        $user->refresh();
        $this->assertTrue(Hash::check($newPassword, $user->password));
    }
}
