<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOutOfStockTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        app()->setLocale('en');
        session()->put('locale', 'en');
        $this->seed(AdminSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);

        $this->admin = Admin::where('email', 'admin@gglproducts.com')->first();
    }

    public function test_updating_stock_to_zero_returns_out_of_stock_json_and_counts(): void
    {
        $variant = ProductVariant::where('stock', '>', 0)->first();

        // 1. Update to 0
        $response = $this->actingAs($this->admin, 'admin')->postJson('/admin/stock/update', [
            'variant_id' => $variant->id,
            'stock' => 0,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'stock' => 0,
            'status' => 'out_of_stock',
            'status_label' => 'Out of Stock',
        ]);
        $response->assertJsonStructure([
            'zero_stock_count',
            'low_stock_count',
            'total_variants',
        ]);

        $this->assertDatabaseHas('product_variants', [
            'id' => $variant->id,
            'stock' => 0,
        ]);

        // 2. Restock back to 25
        $restockResponse = $this->actingAs($this->admin, 'admin')->postJson('/admin/stock/update', [
            'variant_id' => $variant->id,
            'stock' => 25,
        ]);

        $restockResponse->assertStatus(200);
        $restockResponse->assertJson([
            'success' => true,
            'stock' => 25,
            'status' => 'in_stock',
            'status_label' => 'In Stock',
        ]);
    }

    public function test_admin_sidebar_displays_out_of_stock_count_badge(): void
    {
        // Ensure at least 1 item is out of stock
        $variant = ProductVariant::first();
        $variant->update(['stock' => 0]);

        $zeroCount = ProductVariant::where('stock', '<=', 0)->count();
        $this->assertGreaterThan(0, $zeroCount);

        $response = $this->actingAs($this->admin, 'admin')->get('/admin/stock');
        $response->assertStatus(200);
        $response->assertSee('Out of stock items count');
        $response->assertSee((string) $zeroCount);
    }
}
