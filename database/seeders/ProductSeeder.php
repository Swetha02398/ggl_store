<?php

namespace Database\Seeders;

use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductImage;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed initial site settings
        Setting::set('low_stock_threshold', '5', 'stock');
        Setting::set('guest_checkout', '1', 'general');

        $categorySlugToId = Category::pluck('id', 'slug')->toArray();

        // Complete catalog from Excel
        $products = require __DIR__ . '/catalog_data.php';

        $skuIndex = 1001;

        foreach ($products as $pData) {
            $catSlug = $pData['category'];
            $catId = $categorySlugToId[$catSlug] ?? null;

            if (!$catId) {
                continue;
            }

            $slug = Str::slug($pData['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . Str::lower(Str::random(4));
            }

            $sku = 'GGL-' . str_pad($skuIndex++, 4, '0', STR_PAD_LEFT);
            $primaryPrice = $pData['variants'][0]['price'];

            $product = Product::updateOrCreate(
                ['name' => $pData['name']],
                [
                    'category_id' => $catId,
                    'name' => $pData['name'],
                    'slug' => $slug,
                    'short_description' => $pData['short_description'],
                    'description' => $pData['short_description'] . ' Direct farm harvest from Golden Green Leaf. 100% natural, unadulterated, and packaged fresh at origin.',
                    'hsn_code' => $pData['hsn'],
                    'mrp' => $primaryPrice,
                    'sku' => $sku,
                    'status' => 'active',
                    'is_featured' => ($skuIndex % 10 === 0),
                    'is_new' => ($skuIndex % 7 === 0),
                    'is_best_seller' => ($skuIndex % 8 === 0),
                    'meta_title' => $pData['name'] . ' | GGL Store',
                    'meta_description' => $pData['short_description'],
                    'meta_keywords' => str_replace(' ', ', ', strtolower($pData['name'])),
                ]
            );

            // Default image
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'product_id' => $product->id,
                    'image_path' => 'images/products/placeholder.svg',
                    'sort_order' => 0,
                    'is_primary' => true,
                    'alt_text' => $product->name,
                ]
            );

            // Variants
            foreach ($pData['variants'] as $vIdx => $v) {
                $vSku = $product->sku . '-' . strtoupper(Str::slug($v['label']));

                ProductVariant::updateOrCreate(
                    ['product_id' => $product->id, 'label' => $v['label']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'sku' => $vSku,
                        'price' => $v['price'],
                        'stock' => $v['stock'] ?? 50,
                        'is_default' => $v['is_default'] ?? ($vIdx === 0),
                    ]
                );
            }
        }
    }
}
