<?php

namespace Tests\Feature;

use App\Models\Admin\Admin;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class DynamicTranslationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AdminSeeder::class);
    }

    public function test_translated_attributes_return_english_when_locale_is_en(): void
    {
        App::setLocale('en');

        $category = Category::create([
            'name' => 'Wood-pressed Oils',
            'name_ta' => 'மரச்செக்கு எண்ணெய்',
            'slug' => 'wood-pressed-oils',
        ]);

        $this->assertEquals('Wood-pressed Oils', $category->display_name);
    }

    public function test_translated_attributes_return_tamil_when_locale_is_ta(): void
    {
        App::setLocale('ta');

        $category = Category::create([
            'name' => 'Wood-pressed Oils',
            'name_ta' => 'மரச்செக்கு எண்ணெய்',
            'slug' => 'wood-pressed-oils',
        ]);

        $this->assertEquals('மரச்செக்கு எண்ணெய்', $category->display_name);
    }

    public function test_translated_attributes_fallback_to_english_if_tamil_is_empty(): void
    {
        App::setLocale('ta');

        $category = Category::create([
            'name' => 'Speciality Honey',
            'name_ta' => null,
            'slug' => 'speciality-honey',
        ]);

        $this->assertEquals('Speciality Honey', $category->display_name);
    }

    public function test_missing_tamil_helper_and_scope(): void
    {
        $cat = Category::create([
            'name' => 'Test Cat',
            'slug' => 'test-cat',
        ]);

        $productWithTamil = Product::create([
            'category_id' => $cat->id,
            'name' => 'Sesame Oil',
            'name_ta' => 'நல்லெண்ணெய்',
            'slug' => 'sesame-oil',
            'mrp' => 200,
            'sku' => 'GGL-TEST-01',
            'status' => 'active',
        ]);

        $productWithoutTamil = Product::create([
            'category_id' => $cat->id,
            'name' => 'Coconut Oil',
            'name_ta' => '',
            'slug' => 'coconut-oil',
            'mrp' => 250,
            'sku' => 'GGL-TEST-02',
            'status' => 'active',
        ]);

        $this->assertFalse($productWithTamil->isMissingTamil(['name']));
        $this->assertTrue($productWithoutTamil->isMissingTamil(['name']));

        $missingList = Product::missingTamil('name')->get();
        $this->assertTrue($missingList->contains($productWithoutTamil));
        $this->assertFalse($missingList->contains($productWithTamil));
    }

    public function test_search_bilingual_matches_both_english_and_tamil(): void
    {
        $cat = Category::create([
            'name' => 'Oils',
            'slug' => 'oils',
        ]);

        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Cold Pressed Sesame Oil',
            'name_ta' => 'வாகை மரச்செக்கு நல்லெண்ணெய்',
            'slug' => 'sesame-oil',
            'mrp' => 300,
            'sku' => 'GGL-TEST-03',
            'status' => 'active',
        ]);

        // Search English
        $resEn = Product::searchBilingual('Sesame')->get();
        $this->assertTrue($resEn->contains($product));

        // Search Tamil
        $resTa = Product::searchBilingual('நல்லெண்ணெய்')->get();
        $this->assertTrue($resTa->contains($product));
    }

    public function test_admin_product_form_saves_tamil_fields(): void
    {
        $admin = Admin::first();
        $cat = Category::create(['name' => 'Beverages', 'slug' => 'beverages']);

        $response = $this->actingAs($admin, 'admin')->post(route('admin.products.store'), [
            'category_id' => $cat->id,
            'name' => 'Nilgiri Leaf Tea',
            'name_ta' => 'நீலகிரி இலை தேநீர்',
            'short_description' => 'Fine mountain tea',
            'short_description_ta' => 'உயர்தர மலை தேநீர்',
            'description' => 'Fresh whole leaf tea harvested in Nilgiri.',
            'description_ta' => 'நீலகிரியில் அறுவடை செய்யப்பட்ட தூய தேயிலை.',
            'ingredients' => 'Whole Tea Leaves',
            'ingredients_ta' => 'முழு தேயிலை',
            'mrp' => 180,
            'status' => 'active',
            'variants' => [
                [
                    'label' => '250 g',
                    'label_ta' => '250 கிராம்',
                    'price' => 180,
                    'stock' => 25,
                    'is_default' => 1,
                ]
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Nilgiri Leaf Tea')->first();
        $this->assertNotNull($product);
        $this->assertEquals('நீலகிரி இலை தேநீர்', $product->name_ta);
        $this->assertEquals('உயர்தர மலை தேநீர்', $product->short_description_ta);

        $variant = $product->variants->first();
        $this->assertNotNull($variant);
        $this->assertEquals('250 கிராம்', $variant->label_ta);
    }
}
