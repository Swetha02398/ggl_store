<?php

namespace Tests\Feature;

use App\Models\Shared\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_locale_is_english(): void
    {
        $response = $this->get(route('site.home'));
        $response->assertStatus(200);
        $response->assertSee('lang="en"', false);
    }

    public function test_language_switch_route_sets_session_and_cookie(): void
    {
        $response = $this->get(route('global.locale.switch', ['locale' => 'ta']));
        
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ta');
        $response->assertCookie('locale', 'ta');
    }

    public function test_invalid_locale_is_rejected_or_falls_back_to_en(): void
    {
        $response = $this->get(route('global.locale.switch', ['locale' => 'fr']));
        
        $response->assertRedirect();
        $this->assertEquals('en', session('locale', 'en'));
    }

    public function test_authenticated_customer_locale_preference_is_persisted(): void
    {
        $user = User::factory()->create([
            'locale' => 'en',
        ]);

        $this->actingAs($user)
            ->get(route('global.locale.switch', ['locale' => 'ta']))
            ->assertRedirect();

        $this->assertEquals('ta', $user->fresh()->locale);
    }

    public function test_query_param_sets_tamil_locale_and_renders_tamil_text(): void
    {
        $response = $this->get('/?lang=ta');
        
        $response->assertStatus(200);
        $response->assertSee('lang="ta"', false);
        // Verify Tamil text present in nav / page
        $response->assertSee('முகப்பு');
    }

    public function test_cookie_locale_is_respected(): void
    {
        $response = $this->withCookie('locale', 'ta')->get(route('site.home'));
        
        $response->assertStatus(200);
        $response->assertSee('lang="ta"', false);
    }

    public function test_carbon_localization_works_for_tamil(): void
    {
        Carbon::setLocale('ta');
        $date = Carbon::create(2026, 11, 28, 10, 0, 0);
        $formatted = $date->translatedFormat('d F Y');
        
        $this->assertStringContainsString('நவம்பர்', $formatted);
    }
}
