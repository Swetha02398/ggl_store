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

            // Natural Tamil product translations map
            $tamilNameMap = [
                'Sesame Oil' => 'மரச்செக்கு நல்லெண்ணெய்',
                'Gingelly Oil' => 'மரச்செக்கு நல்லெண்ணெய்',
                'Groundnut Oil' => 'மரச்செக்கு கடலை எண்ணெய்',
                'Coconut Oil' => 'மரச்செக்கு தேங்காய் எண்ணெய்',
                'Honey' => 'தூய மலைத்தேன்',
                'Ghee' => 'பாரம்பரிய நாட்டு மாட்டு நெய்',
                'CTC Leaf' => 'சிடிசி இலை தேநீர்',
                'Green Leaf' => 'தூய கிரீன் டீ இலைகள்',
                'Filter Coffee' => 'கும்பகோணம் டிகிரி பில்டர் காபி',
                'Red Rice Aval' => 'சிவப்பு அரிசி அவல்',
                'Millet' => 'சிறுதானிய அவல்',
                'Chocolate' => 'கைவினை சாக்லேட்',
                'Raisin' => 'உயர்ரக உலர் திராட்சை',
                'Flax Seed' => 'ஆளி விதைகள்',
                'Chia Seed' => 'சியா விதைகள்',
                'Pumpkin Seed' => 'பூசணி விதைகள்',
                'Nattusarkarai' => 'தூய நாட்டுச்சர்க்கரை',
                'Herbal' => 'பாரம்பரிய மூலிகைப் பொடி',
            ];

            $nameTa = null;
            foreach ($tamilNameMap as $engTerm => $tamTerm) {
                if (stripos($pData['name'], $engTerm) !== false) {
                    $nameTa = $tamTerm . ' (' . $pData['name'] . ')';
                    break;
                }
            }
            if (!$nameTa) {
                // If specific keyword not matched, provide category-based Tamil prefix
                $nameTa = $pData['name'];
            }

            $product = Product::updateOrCreate(
                ['name' => $pData['name']],
                [
                    'category_id' => $catId,
                    'name' => $pData['name'],
                    'name_ta' => $nameTa,
                    'slug' => $slug,
                    'short_description' => $pData['short_description'],
                    'short_description_ta' => $pData['short_description'],
                    'description' => $pData['short_description'] . ' Direct farm harvest from Golden Green Leaf. 100% natural, unadulterated, and packaged fresh at origin.',
                    'description_ta' => $pData['short_description'] . ' கோல்டன் கிரீன் லீப் நிறுவனத்தின் நேரடி பண்ணை தயாரிப்பு. 100% இயற்கை, எவ்வித கலப்படமும் அற்றது.',
                    'hsn_code' => $pData['hsn'],
                    'mrp' => $primaryPrice,
                    'sku' => $sku,
                    'status' => 'active',
                    'is_featured' => ($skuIndex % 10 === 0),
                    'is_new' => ($skuIndex % 7 === 0),
                    'is_best_seller' => ($skuIndex % 8 === 0),
                    'is_offer' => ($skuIndex % 6 === 0),
                    'meta_title' => $pData['name'] . ' | GGL Store',
                    'meta_title_ta' => $nameTa . ' | GGL Store',
                    'meta_description' => $pData['short_description'],
                    'meta_keywords' => str_replace(' ', ', ', strtolower($pData['name'])),
                ]
            );

            // Resolve product-specific real image
            $productImageMap = [
                1 => 'assets/products/ctc-black-tea-plain-leaf.jpg',
                2 => 'assets/products/ctc-leaf-masala-tea.jpg',
                3 => 'assets/products/ctc-leaf-cardamon-tea.jpg',
                4 => 'assets/products/ctc-leaf-masala-tea.jpg',
                5 => 'assets/categories/1795773723_images-1.jpeg',
                6 => 'assets/products/ctc-black-tea-plain-leaf.jpg',
                7 => 'assets/products/assam-premium-tea.jpg',
                8 => 'assets/categories/1795773723_images-1.jpeg',
                9 => 'assets/products/assam-premium-tea.jpg',
                10 => 'assets/products/darjeeling-green-tea.jpg',
                11 => 'assets/products/assam-premium-tea.jpg',
                12 => 'assets/products/darjeeling-green-tea.jpg',
                13 => 'assets/categories/1795774087_images-8.jpeg',
                14 => 'assets/products/green-leaf-tea-chamomile-turmeric.jpg',
                15 => 'assets/products/green-leaf-tea-chamomile-turmeric.jpg',
                16 => 'assets/products/green-leaf-tea-chamomile-turmeric.jpg',
                17 => 'assets/categories/1795774342_images-9.jpeg',
                18 => 'assets/categories/1795774342_images-9.jpeg',
                19 => 'assets/products/rose-petal-tea.jpg',
                20 => 'assets/categories/1795774342_images-9.jpeg',
                21 => 'assets/products/natusarkarai-ginger-tulsi-tea.jpg',
                22 => 'assets/products/natusarkarai-ginger-tulsi-tea.jpg',
                23 => 'assets/products/natusarkarai-ginger-tulsi-tea.jpg',
                24 => 'assets/products/rose-petal-tea.jpg',
                25 => 'assets/categories/1795775524_images-16.jpeg',
                26 => 'assets/categories/1795775562_images-17.jpeg',
                27 => 'assets/products/1795772625_0_images.jpeg',
                28 => 'assets/products/1795772732_0_download.jpeg',
                29 => 'assets/products/1795779070_0_download-1.jpeg',
                30 => 'assets/products/rose-petal-tea.jpg',
                31 => 'assets/products/premium-chocolate-tea.jpg',
                32 => 'assets/products/alphonse-mango-tea.jpg',
                33 => 'assets/products/rose-petals-infusions.jpg',
                34 => 'assets/products/chamomile-flower-infusions.jpg',
                35 => 'assets/categories/1795773943_images-5.jpeg',
                36 => 'assets/products/rose-petals-infusions.jpg',
                37 => 'assets/products/chamomile-flower-infusions.jpg',
                38 => 'assets/categories/1795773943_images-5.jpeg',
                39 => 'assets/products/rose-mary-flower-infusions.jpg',
                40 => 'assets/categories/1795775562_images-17.jpeg',
                41 => 'assets/categories/1795773943_images-5.jpeg',
                42 => 'assets/products/chamomile-flower-infusions.jpg',
                43 => 'assets/products/chamomile-flower-infusions.jpg',
                44 => 'assets/products/filter-coffee-power-play.jpg',
                45 => 'assets/products/filter-coffee-power-play.jpg',
                46 => 'assets/products/ggl-golden-maharaja-24-caret.jpg',
                47 => 'assets/products/ggl-golden-maharaja-24-caret.jpg',
                48 => 'assets/categories/1795773906_images-4.jpeg',
                49 => 'assets/categories/1795773906_images-4.jpeg',
                50 => 'assets/categories/1795773906_images-4.jpeg',
                51 => 'assets/categories/1795773906_images-4.jpeg',
                52 => 'assets/categories/1795773906_images-4.jpeg',
                53 => 'assets/categories/1795773759_images-2.jpeg',
                54 => 'assets/categories/1795775303_images-12.jpeg',
                55 => 'assets/products/wood-pressed-coconut-oil.jpg',
                56 => 'assets/categories/wood-pressed-oils.jpg',
                57 => 'assets/categories/wood-pressed-oils.jpg',
                58 => 'assets/products/strawberry-filled-chocolate.jpg',
                59 => 'assets/categories/1795773802_download-2.jpeg',
                60 => 'assets/categories/1795773802_download-2.jpeg',
                61 => 'assets/categories/1795773802_download-2.jpeg',
                62 => 'assets/categories/1795773802_download-2.jpeg',
                63 => 'assets/products/caramel-blast-chocolate.jpg',
                64 => 'assets/categories/1795774044_images-7.jpeg',
                65 => 'assets/categories/1795774044_images-7.jpeg',
                66 => 'assets/categories/1795774044_images-7.jpeg',
                67 => 'assets/categories/1795774044_images-7.jpeg',
                68 => 'assets/categories/1795774443_images-10.jpeg',
                69 => 'assets/categories/1795774443_images-10.jpeg',
                70 => 'assets/categories/1795774443_images-10.jpeg',
                71 => 'assets/products/dates-sugar-chocolate.jpg',
                72 => 'assets/categories/1795774443_images-10.jpeg',
                73 => 'assets/categories/1795774443_images-10.jpeg',
                74 => 'assets/products/thooya-malli-aval.jpg',
                75 => 'assets/categories/1795773831_download-3.jpeg',
                76 => 'assets/categories/1795775668_download-8.jpeg',
                77 => 'assets/categories/1795775668_download-8.jpeg',
                78 => 'assets/products/sigapu-rice-aval.jpg',
                79 => 'assets/products/sigapu-rice-aval.jpg',
                80 => 'assets/products/sigapu-rice-aval.jpg',
                81 => 'assets/categories/1795773831_download-3.jpeg',
                82 => 'assets/products/thooya-malli-aval.jpg',
                83 => 'assets/products/sigapu-rice-aval.jpg',
                84 => 'assets/products/sigapu-rice-aval.jpg',
                85 => 'assets/categories/1795773831_download-3.jpeg',
                86 => 'assets/categories/1795773831_download-3.jpeg',
                87 => 'assets/products/kudavalai-aval.jpg',
                88 => 'assets/categories/1795774260_download-4.jpeg',
                89 => 'assets/categories/1795774260_download-4.jpeg',
                90 => 'assets/categories/1795774260_download-4.jpeg',
                91 => 'assets/categories/1795774260_download-4.jpeg',
                92 => 'assets/categories/1795774260_download-4.jpeg',
                93 => 'assets/categories/1795774260_download-4.jpeg',
                94 => 'assets/categories/1795774485_images-11.jpeg',
                95 => 'assets/products/kollu-aval.jpg',
                96 => 'assets/categories/1795775487_images-15.jpeg',
                97 => 'assets/categories/1795775487_images-15.jpeg',
                98 => 'assets/categories/1795775487_images-15.jpeg',
                99 => 'assets/categories/1795775487_images-15.jpeg',
                100 => 'assets/categories/1795775487_images-15.jpeg',
                101 => 'assets/categories/1795775831_images-19.jpeg',
                102 => 'assets/categories/1795775831_images-19.jpeg',
                103 => 'assets/products/cucumber-seeds.jpg',
                104 => 'assets/categories/1795775831_images-19.jpeg',
                105 => 'assets/categories/1795775831_images-19.jpeg',
                106 => 'assets/categories/1795775831_images-19.jpeg',
                107 => 'assets/categories/1795775831_images-19.jpeg',
                108 => 'assets/categories/1795775831_images-19.jpeg',
                109 => 'assets/categories/1795775831_images-19.jpeg',
                110 => 'assets/categories/1795775869_download-9.jpeg',
                111 => 'assets/products/dry-black-grapes.jpg',
                112 => 'assets/products/dry-black-grapes.jpg',
                113 => 'assets/categories/1795775869_download-9.jpeg',
                114 => 'assets/products/nattusarkarai.jpg',
                115 => 'assets/categories/1795775943_images-21.jpeg',
                116 => 'assets/categories/1795775943_images-21.jpeg',
                117 => 'assets/categories/1795775979_images-22.jpeg',
                118 => 'assets/categories/1795775979_images-22.jpeg',
                119 => 'assets/products/bamboo-brush.jpg',
            ];

            $assignedImage = $productImageMap[$product->id] ?? 'assets/categories/1795773866_images-3.jpeg';

            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'product_id' => $product->id,
                    'image_path' => $assignedImage,
                    'sort_order' => 0,
                    'is_primary' => true,
                    'alt_text' => $product->name,
                ]
            );

            // Variants
            foreach ($pData['variants'] as $vIdx => $v) {
                $vSku = $product->sku . '-' . strtoupper(Str::slug($v['label']));

                // Translate variant label to Tamil
                $labelTa = str_replace(
                    ['ml', 'L', 'g', 'kg'],
                    ['மி.லி', 'லிட்டர்', 'கிராம்', 'கிலோ'],
                    $v['label']
                );

                ProductVariant::updateOrCreate(
                    ['product_id' => $product->id, 'label' => $v['label']],
                    [
                        'product_id' => $product->id,
                        'label' => $v['label'],
                        'label_ta' => $labelTa,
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
