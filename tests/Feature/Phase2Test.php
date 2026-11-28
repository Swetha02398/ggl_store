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
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class Phase2Test extends TestCase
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

    public function test_storefront_categories_index_loads(): void
    {
        $response = $this->get('/categories');
        $response->assertStatus(200);
        $response->assertSee('Our Product Ranges');
        $response->assertSee('Wood-pressed Oils');
    }

    public function test_storefront_category_show_loads_with_products(): void
    {
        $category = Category::where('slug', 'wood-pressed-oils')->first();
        $response = $this->get('/category/' . $category->slug);
        $response->assertStatus(200);
        $response->assertSee($category->name);
        $response->assertSee('Wood Pressed Coconut Oil');
    }

    public function test_storefront_product_detail_page_loads_with_variants(): void
    {
        $product = Product::where('slug', 'wood-pressed-coconut-oil')->first();
        $response = $this->get('/product/' . $product->slug);
        $response->assertStatus(200);
        $response->assertSee($product->name);
        $response->assertSee('500 Ml');
        $response->assertSee('1000 Ml');
        $response->assertSee('MRP');
    }

    public function test_search_suggestions_api_returns_json(): void
    {
        $response = $this->getJson('/search/suggestions?q=Oil');
        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'Wood Pressed Coconut Oil']);
    }

    public function test_full_search_page_filters_results(): void
    {
        $response = $this->get('/search?q=Tea');
        $response->assertStatus(200);
        $response->assertSee('CTC Black Tea Plain Leaf');
    }

    public function test_admin_can_manage_categories(): void
    {
        // 1. Create Category
        $response = $this->actingAs($this->admin, 'admin')->post('/admin/categories', [
            'name' => 'Artisanal Spices',
            'description' => 'Estate whole spices from Tamil Nadu',
            'sort_order' => 12,
            'is_active' => 1,
        ]);
        $response->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'artisanal-spices']);

        // 2. Update Category
        $cat = Category::where('slug', 'artisanal-spices')->first();
        $updateRes = $this->actingAs($this->admin, 'admin')->put('/admin/categories/' . $cat->id, [
            'name' => 'Artisanal Mountain Spices',
            'sort_order' => 15,
            'is_active' => 1,
        ]);
        $updateRes->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['name' => 'Artisanal Mountain Spices']);

        // 3. Delete Category
        $delRes = $this->actingAs($this->admin, 'admin')->delete('/admin/categories/' . $cat->id);
        $delRes->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_admin_can_create_product_with_variants(): void
    {
        $category = Category::where('slug', 'wood-pressed-oils')->first();

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Heritage Cold-Pressed Castor Oil',
            'mrp' => 280.00,
            'sku' => 'GGL-TEST-001',
            'status' => 'active',
            'short_description' => 'Pure virgin castor oil for hair and body.',
            'description' => 'Cold-pressed virgin castor oil extracted under low friction.',
            'variants' => [
                ['label' => '250 ml', 'sku' => 'GGL-TEST-001-250', 'price' => 150.00, 'stock' => 30, 'is_default' => 1],
                ['label' => '500 ml', 'sku' => 'GGL-TEST-001-500', 'price' => 280.00, 'stock' => 20, 'is_default' => 0],
            ],
        ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['sku' => 'GGL-TEST-001']);
        $this->assertDatabaseHas('product_variants', ['sku' => 'GGL-TEST-001-250', 'stock' => 30]);
    }

    public function test_admin_can_update_stock_inline(): void
    {
        $variant = ProductVariant::first();
        $newStock = $variant->stock + 15;

        $response = $this->actingAs($this->admin, 'admin')->post('/admin/stock/update', [
            'variant_id' => $variant->id,
            'stock' => $newStock,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('product_variants', ['id' => $variant->id, 'stock' => $newStock]);
    }

    public function test_artisan_csv_import_command_works(): void
    {
        $csvPath = tempnam(sys_get_temp_dir(), 'ggl_import_') . '.csv';
        $content = "category,name,size_label,hsn,mrp,stock,description\n" .
                   "\"Wood-pressed Oils\",\"Artisan Black Seed Oil\",\"100 ml\",\"15159099\",240.00,30,\"Cold-pressed Nigella Sativa oil.\"\n";
        file_put_contents($csvPath, $content);

        $exitCode = Artisan::call('products:import', ['file' => $csvPath]);
        $this->assertEquals(0, $exitCode);
        $this->assertDatabaseHas('products', ['slug' => 'artisan-black-seed-oil']);
        $this->assertDatabaseHas('product_variants', ['label' => '100 ml', 'price' => 240.00]);

        @unlink($csvPath);
    }
}
