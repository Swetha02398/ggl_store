<?php

namespace Database\Seeders;

use App\Models\Shared\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tea',
                'description' => 'Estate-grown hill teas, pure CTC blends, single-origin green leaves, orthodox black leaves, and fragrant herbal tisanes.',
                'image' => 'images/categories/tea.svg',
                'sort_order' => 1,
                'children' => [
                    'CTC Leaf' => 'tea-ctc-leaf',
                    'Green Leaf' => 'tea-green-leaf',
                    'Black Leaf' => 'tea-black-leaf',
                    'Flavour Tea' => 'tea-flavour-tea',
                    'Luxury Tea' => 'tea-luxury-tea',
                    'Aroma Tea' => 'tea-aroma-tea',
                    'Estacy Tea' => 'tea-estacy-tea',
                    'Fruit Tea' => 'tea-fruit-tea',
                ],
            ],
            [
                'name' => 'Flower Infusions',
                'description' => 'Gentle floral tisanes including wild blue pea, sun-dried hibiscus, aromatic rose petals, and soothing chamomile.',
                'image' => 'images/categories/flower-infusions.svg',
                'sort_order' => 2,
                'children' => [],
            ],
            [
                'name' => 'Coffee',
                'description' => 'Authentic South Indian chicory-roasted degree filter coffees, premium blends, and artisanal roasted flavours.',
                'image' => 'images/categories/coffee.svg',
                'sort_order' => 3,
                'children' => [
                    'Filter Coffee' => 'coffee-filter-coffee',
                    'Flavour Coffee' => 'coffee-flavour-coffee',
                ],
            ],
            [
                'name' => 'Chocolates',
                'description' => 'Handcrafted dark and gourmet chocolates featuring fruit fillings, herbal fusions, and traditional natural sugars.',
                'image' => 'images/categories/chocolates.svg',
                'sort_order' => 4,
                'children' => [
                    'Fruit Filling' => 'chocolates-fruit-filling',
                    'Fusion' => 'chocolates-fusion',
                    'Natural Sugar' => 'chocolates-natural-sugar',
                ],
            ],
            [
                'name' => 'Wood-pressed Oils',
                'description' => 'Traditional cold Vaagai marachekku oils. Unrefined, chemical-free, and rich in natural nutrients.',
                'image' => 'images/categories/wood-pressed-oils.svg',
                'sort_order' => 5,
                'children' => [],
            ],
            [
                'name' => 'Aval / Flakes',
                'description' => 'Nutritious flattened flakes prepared from native heirloom rice, barnyard millets, whole pulses, and ancient grains.',
                'image' => 'images/categories/aval-flakes.svg',
                'sort_order' => 6,
                'children' => [
                    'Rice Flakes' => 'aval-flakes-rice-flakes',
                    'Millet Flakes' => 'aval-flakes-millet-flakes',
                    'Pulses and Legumes' => 'aval-flakes-pulses-legumes',
                    'Grains & Cereals' => 'aval-flakes-grains-cereals',
                ],
            ],
            [
                'name' => 'Seeds',
                'description' => 'Cleaned, raw and roasted edible seeds packed with vital minerals, plant proteins, and essential fatty acids.',
                'image' => 'images/categories/seeds.svg',
                'sort_order' => 7,
                'children' => [],
            ],
            [
                'name' => 'Dry Fruits & Raisins',
                'description' => 'Premium sun-dried raisins, seedless grapes, badam pisin, and wholesome dry fruits.',
                'image' => 'images/categories/dry-fruits.svg',
                'sort_order' => 8,
                'children' => [],
            ],
            [
                'name' => 'Honey / Ghee / Nattusarkarai',
                'description' => 'Wild mountain forest honey, Vedic bilona desi cow ghee, and unrefined country cane sugar (nattusarkarai).',
                'image' => 'images/categories/honey-ghee.svg',
                'sort_order' => 9,
                'children' => [],
            ],
            [
                'name' => 'Herbal Products',
                'description' => 'Traditional botanical herbal powders, authentic hair cleansers, and eco-friendly wellness essentials.',
                'image' => 'images/categories/herbal-products.svg',
                'sort_order' => 10,
                'children' => [],
            ],
        ];

        foreach ($categories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $slug = Str::slug($catData['name']);
            $parent = Category::updateOrCreate(
                ['slug' => $slug],
                array_merge($catData, ['slug' => $slug, 'is_active' => true])
            );

            $childOrder = 1;
            foreach ($children as $childName => $childSlug) {
                if (is_numeric($childName)) {
                    $childName = $childSlug;
                    $childSlug = Str::slug($catData['name'] . ' ' . $childName);
                }

                Category::updateOrCreate(
                    ['slug' => $childSlug],
                    [
                        'parent_id' => $parent->id,
                        'name' => $childName,
                        'slug' => $childSlug,
                        'sort_order' => $childOrder++,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
