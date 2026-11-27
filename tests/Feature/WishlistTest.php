<?php

namespace Tests\Feature;

use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\User;
use App\Models\Site\Wishlist;
use App\Services\Site\WishlistService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;
    protected ProductVariant $variant;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Cold Pressed Oils',
            'slug' => 'cold-pressed-oils',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Pure Groundnut Oil',
            'slug' => 'pure-groundnut-oil',
            'sku' => 'GGL-PROD-GNO',
            'mrp' => 380.00,
            'status' => 'active',
            'is_active' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'GGL-GNO-1L',
            'label' => '1 Litre',
            'price' => 380.00,
            'stock' => 10,
            'is_default' => true,
        ]);

        $this->user = User::factory()->create([
            'email' => 'subha@ggl.com',
            'password' => bcrypt('password123'),
        ]);
    }

    public function test_customer_can_toggle_and_view_wishlist(): void
    {
        // 1. View empty wishlist page
        $response = $this->actingAs($this->user, 'web')->get(route('site.wishlist.index'));
        $response->assertStatus(200);
        $response->assertSee('Your Wishlist is Empty');

        // 2. Toggle add to wishlist via JSON API
        $response = $this->actingAs($this->user, 'web')->postJson(route('site.wishlist.toggle'), [
            'product_id' => $this->product->id,
        ]);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'in_wishlist' => true,
            'count' => 1,
        ]);

        // 3. View wishlist page with added item
        $response = $this->actingAs($this->user, 'web')->get(route('site.wishlist.index'));
        $response->assertStatus(200);
        $response->assertSee('Pure Groundnut Oil');

        // 4. Move to cart from wishlist
        $response = $this->actingAs($this->user, 'web')->postJson(route('site.wishlist.move-to-cart'), [
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
        ]);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'wishlist_count' => 0,
        ]);

        // Verify it was removed from wishlist and added to cart
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
        ]);
    }

    public function test_guest_session_wishlist_merges_into_user_account(): void
    {
        $sessionId = 'mock-session-12345';

        // Create guest wishlist record
        Wishlist::create([
            'session_id' => $sessionId,
            'product_id' => $this->product->id,
        ]);

        $this->assertDatabaseHas('wishlists', [
            'session_id' => $sessionId,
            'product_id' => $this->product->id,
            'user_id' => null,
        ]);

        // Run merge
        app(WishlistService::class)->mergeSessionWishlistIntoUser($this->user->id, $sessionId);

        // Assert record is updated to user_id
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'session_id' => null,
        ]);
    }
}
