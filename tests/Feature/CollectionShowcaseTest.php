<?php

namespace Tests\Feature;

use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use App\Services\Site\HomeService;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CollectionShowcaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('en');
        session()->put('locale', 'en');

        $this->seed([
            AdminSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            ContentSeeder::class,
        ]);
    }

    public function test_our_collections_section_renders_on_home_page(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Section Heading & Top-right View All Products
        $response->assertSee('OUR COLLECTIONS');
        $response->assertSee('View All Products');
        $response->assertSee('gold-gradient-text');

        // Column 1: Best Sellers
        $response->assertSee('BEST SELLERS');
        $response->assertSee("Customer's Top Choice");

        // Column 2: New Arrivals
        $response->assertSee('NEW ARRIVALS');
        $response->assertSee('Freshly Added');

        // Column 3: Trending Products
        $response->assertSee('TRENDING PRODUCTS');
        $response->assertSee('Most Loved');

        // View All links for each collection
        $response->assertSee('/products?filter=best_sellers');
        $response->assertSee('/products?filter=new');
        $response->assertSee('/products?filter=trending');

        // Compact Product Row
        $response->assertSee('product-row-compact', false);
        $response->assertSee('width="64"', false);
        $response->assertSee('height="64"', false);
        $response->assertSee('Add Cart');

        // Mobile responsive swipeable carousel elements
        $response->assertSee('activeCol', false);
        $response->assertSee('handleTouchStart', false);
        $response->assertSee('handleTouchEnd', false);
        $response->assertSee('Go to Best Sellers');
        $response->assertSee('Go to New Arrivals');
        $response->assertSee('Go to Trending Products');
    }

    public function test_our_collections_renders_in_tamil(): void
    {
        $response = $this->get('/?lang=ta');
        $response->assertStatus(200);

        // Tamil translations
        $response->assertSee('எங்கள் தொகுப்புகள்'); // OUR COLLECTIONS
        $response->assertSee('அனைத்து தயாரிப்புகளும்'); // View All Products
        $response->assertSee('அதிக விற்பனை');   // BEST SELLERS
        $response->assertSee('வாடிக்கையாளர்களின் முதல் தேர்வு'); // Customer's Top Choice
        $response->assertSee('புதிய வரவுகள்'); // NEW ARRIVALS
        $response->assertSee('புதிதாக சேர்க்கப்பட்டவை'); // Freshly Added
        $response->assertSee('பிரபலமானவை'); // TRENDING PRODUCTS
        $response->assertSee('அனைவராலும் விரும்பப்படுபவை'); // Most Loved
        $response->assertSee('அனைத்தும் காண்க'); // View All
        $response->assertSee('கூடையில் சேர்க்க'); // Add Cart
    }

    public function test_compact_card_elements_and_row_behavior(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Card compact image attributes (64px x 64px on desktop rows)
        $response->assertSee('product-row-compact', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('width="64"', false);
        $response->assertSee('height="64"', false);

        // Compact square grid card on mobile
        $response->assertSee('compact-grid-card', false);
        $response->assertSee('aspect-square', false);

        // Add Cart button
        $response->assertSee('Add Cart');
    }

    public function test_out_of_stock_product_shows_sold_out(): void
    {
        // Set all variants of all products to 0 stock
        Product::active()->each(function ($p) {
            $p->variants()->update(['stock' => 0]);
        });
        HomeService::clearCache();

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Sold Out');
    }

    public function test_shop_controller_filters(): void
    {
        // Best sellers filter
        $resBest = $this->get('/products?filter=best_sellers');
        $resBest->assertStatus(200);
        $products = $resBest->viewData('products');
        $this->assertTrue($products->every(fn ($p) => (bool) $p->is_best_seller));

        // New arrivals filter
        $resNew = $this->get('/products?filter=new');
        $resNew->assertStatus(200);
        $productsNew = $resNew->viewData('products');
        $this->assertTrue($productsNew->every(fn ($p) => (bool) $p->is_new));

        // Trending filter
        $resTrending = $this->get('/products?filter=trending');
        $resTrending->assertStatus(200);
        $productsTrending = $resTrending->viewData('products');
        $this->assertTrue($productsTrending->every(fn ($p) => (bool) $p->is_featured));

        // Featured filter
        $resFeatured = $this->get('/products?filter=featured');
        $resFeatured->assertStatus(200);
        $productsFeatured = $resFeatured->viewData('products');
        $this->assertTrue($productsFeatured->every(fn ($p) => (bool) $p->is_featured));
    }

    public function test_home_service_caches_and_clears_on_change(): void
    {
        $service = new HomeService();
        $showcase1 = $service->getCollectionShowcase();
        $this->assertTrue(Cache::has(HomeService::CACHE_KEY));

        // Must contain bestSellers, newArrivals, and trending
        $this->assertArrayHasKey('bestSellers', $showcase1);
        $this->assertArrayHasKey('newArrivals', $showcase1);
        $this->assertArrayHasKey('trending', $showcase1);
        $this->assertCount(4, $showcase1['bestSellers']);
        $this->assertCount(4, $showcase1['newArrivals']);
        $this->assertCount(4, $showcase1['trending']);

        // Updating a product clears cache
        $product = Product::first();
        $product->name = $product->name . ' Updated';
        $product->save();

        $this->assertFalse(Cache::has(HomeService::CACHE_KEY));

        // Updating a variant clears cache
        $service->getCollectionShowcase();
        $this->assertTrue(Cache::has(HomeService::CACHE_KEY));

        $variant = ProductVariant::first();
        $variant->stock = $variant->stock + 5;
        $variant->save();

        $this->assertFalse(Cache::has(HomeService::CACHE_KEY));
    }
}
