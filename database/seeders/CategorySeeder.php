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
                'name_ta' => 'தேநீர்',
                'description' => 'Estate-grown hill teas, pure CTC blends, single-origin green leaves, orthodox black leaves, and fragrant herbal tisanes.',
                'description_ta' => 'மலைத்தோட்ட தேயிலை, சிடிசி தேயிலை, கிரீன் டீ, மற்றும் மூலிகை தேநீர் ரகங்கள்.',
                'image' => 'assets/categories/1795773866_images-3.jpeg',
                'sort_order' => 1,
                'children' => [
                    'CTC Leaf' => ['slug' => 'tea-ctc-leaf', 'name_ta' => 'சிடிசி தேயிலை', 'image' => 'assets/categories/1795773723_images-1.jpeg'],
                    'Green Leaf' => ['slug' => 'tea-green-leaf', 'name_ta' => 'கிரீன் டீ', 'image' => 'assets/categories/1795774087_images-8.jpeg'],
                    'Black Leaf' => ['slug' => 'tea-black-leaf', 'name_ta' => 'கருப்பு தேயிலை', 'image' => 'assets/categories/1795774342_images-9.jpeg'],
                    'Flavour Tea' => ['slug' => 'tea-flavour-tea', 'name_ta' => 'சுவை தேநீர்', 'image' => 'assets/categories/1795775338_images-13.jpeg'],
                    'Luxury Tea' => ['slug' => 'tea-luxury-tea', 'name_ta' => 'பிரீமியம் தேநீர்', 'image' => 'assets/categories/1795775524_images-16.jpeg'],
                    'Aroma Tea' => ['slug' => 'tea-aroma-tea', 'name_ta' => 'நறுமண தேநீர்', 'image' => 'assets/categories/1795775562_images-17.jpeg'],
                    'Estacy Tea' => ['slug' => 'tea-estacy-tea', 'name_ta' => 'எக்ஸ்டசி தேநீர்', 'image' => 'assets/categories/1795775731_images-18.jpeg'],
                    'Fruit Tea' => ['slug' => 'tea-fruit-tea', 'name_ta' => 'பழ தேநீர்', 'image' => 'assets/categories/1795775909_images-20.jpeg'],
                ],
            ],
            [
                'name' => 'Flower Infusions',
                'name_ta' => 'மலர் தேநீர் ரகங்கள்',
                'description' => 'Gentle floral tisanes including wild blue pea, sun-dried hibiscus, aromatic rose petals, and soothing chamomile.',
                'description_ta' => 'சங்குப்பூ, உலர்ந்த செம்பருத்தி, ரோஜா இதழ்கள் மற்றும் கெமோமில் மலர் தேநீர்.',
                'image' => 'assets/categories/1795773943_images-5.jpeg',
                'sort_order' => 2,
                'children' => [],
            ],
            [
                'name' => 'Coffee',
                'name_ta' => 'காபி',
                'description' => 'Authentic South Indian chicory-roasted degree filter coffees, premium blends, and artisanal roasted flavours.',
                'description_ta' => 'பாரம்பரிய தென்னிந்திய டிகிரி பில்டர் காபி மற்றும் வறுத்த காபித்தூள்.',
                'image' => 'assets/categories/1795774408_download-5.jpeg',
                'sort_order' => 3,
                'children' => [
                    'Filter Coffee' => ['slug' => 'coffee-filter-coffee', 'name_ta' => 'பில்டர் காபி', 'image' => 'assets/categories/1795773759_images-2.jpeg'],
                    'Flavour Coffee' => ['slug' => 'coffee-flavour-coffee', 'name_ta' => 'சுவை காபி', 'image' => 'assets/categories/1795773906_images-4.jpeg'],
                ],
            ],
            [
                'name' => 'Chocolates',
                'name_ta' => 'சாக்லேட்',
                'description' => 'Handcrafted dark and gourmet chocolates featuring fruit fillings, herbal fusions, and traditional natural sugars.',
                'description_ta' => 'இயற்கை சர்க்கரை மற்றும் பழங்கள் நிரப்பப்பட்ட கைவினை சாக்லேட்கள்.',
                'image' => 'assets/categories/1795775303_images-12.jpeg',
                'sort_order' => 4,
                'children' => [
                    'Fruit Filling' => ['slug' => 'chocolates-fruit-filling', 'name_ta' => 'பழ நிரப்பு சாக்லேட்', 'image' => 'assets/categories/1795773802_download-2.jpeg'],
                    'Fusion' => ['slug' => 'chocolates-fusion', 'name_ta' => 'ஃபியூஷன் சாக்லேட்', 'image' => 'assets/categories/1795774044_images-7.jpeg'],
                    'Natural Sugar' => ['slug' => 'chocolates-natural-sugar', 'name_ta' => 'இயற்கை சர்க்கரை சாக்லேட்', 'image' => 'assets/categories/1795774443_images-10.jpeg'],
                ],
            ],
            [
                'name' => 'Wood-pressed Oils',
                'name_ta' => 'மரச்செக்கு எண்ணெய்',
                'description' => 'Traditional cold Vaagai marachekku oils. Unrefined, chemical-free, and rich in natural nutrients.',
                'description_ta' => 'பாரம்பரிய வாகை மரச்செக்கில் ஆட்டப்பட்ட தூய நல்லெண்ணெய், கடலை எண்ணெய் மற்றும் தேங்காய் எண்ணெய்.',
                'image' => 'assets/categories/wood-pressed-oils.jpg',
                'sort_order' => 5,
                'children' => [],
            ],
            [
                'name' => 'Aval / Flakes',
                'name_ta' => 'அவல் மற்றும் தானியங்கள்',
                'description' => 'Nutritious flattened flakes prepared from native heirloom rice, barnyard millets, whole pulses, and ancient grains.',
                'description_ta' => 'பாரம்பரிய அரிசி அவல், சிறுதானிய அவல் மற்றும் சத்தான பயறு வகைகள்.',
                'image' => 'assets/categories/1795775382_images-14.jpeg',
                'sort_order' => 6,
                'children' => [
                    'Rice Flakes' => ['slug' => 'aval-flakes-rice-flakes', 'name_ta' => 'அரிசி அவல்', 'image' => 'assets/categories/1795773831_download-3.jpeg'],
                    'Millet Flakes' => ['slug' => 'aval-flakes-millet-flakes', 'name_ta' => 'சிறுதானிய அவல்', 'image' => 'assets/categories/1795774260_download-4.jpeg'],
                    'Pulses and Legumes' => ['slug' => 'aval-flakes-pulses-legumes', 'name_ta' => 'பயறு வகைகள்', 'image' => 'assets/categories/1795774485_images-11.jpeg'],
                    'Grains & Cereals' => ['slug' => 'aval-flakes-grains-cereals', 'name_ta' => 'தானியங்கள்', 'image' => 'assets/categories/1795775487_images-15.jpeg'],
                ],
            ],
            [
                'name' => 'Seeds',
                'name_ta' => 'விதைகள்',
                'description' => 'Cleaned, raw and roasted edible seeds packed with vital minerals, plant proteins, and essential fatty acids.',
                'description_ta' => 'இயற்கையான பூசணி விதைகள், சூரியகாந்தி விதைகள், சியா மற்றும் ஆளி விதைகள்.',
                'image' => 'assets/categories/1795775831_images-19.jpeg',
                'sort_order' => 7,
                'children' => [],
            ],
            [
                'name' => 'Dry Fruits & Raisins',
                'name_ta' => 'உலர் பழங்கள்',
                'description' => 'Premium sun-dried raisins, seedless grapes, badam pisin, and wholesome dry fruits.',
                'description_ta' => 'உயர்தர உலர் திராட்சை, பாதாம் பிசின் மற்றும் சத்தான உலர் பழங்கள்.',
                'image' => 'assets/categories/1795775869_download-9.jpeg',
                'sort_order' => 8,
                'children' => [],
            ],
            [
                'name' => 'Honey / Ghee / Nattusarkarai',
                'name_ta' => 'தேன் / நெய் / நாட்டுச்சர்க்கரை',
                'description' => 'Wild mountain forest honey, Vedic bilona desi cow ghee, and unrefined country cane sugar (nattusarkarai).',
                'description_ta' => 'தூய மலைத்தேன், பிலோனா நாட்டு மாட்டு நெய் மற்றும் தூய கரும்பு நாட்டுச்சர்க்கரை.',
                'image' => 'assets/categories/1795775943_images-21.jpeg',
                'sort_order' => 9,
                'children' => [],
            ],
            [
                'name' => 'Herbal Products',
                'name_ta' => 'மூலிகைப் பொருட்கள்',
                'description' => 'Traditional botanical herbal powders, authentic hair cleansers, and eco-friendly wellness essentials.',
                'description_ta' => 'பாரம்பரிய மூலிகைப் பொடிகள், இயற்கை சீயக்காய் மற்றும் நலப் பொருட்கள்.',
                'image' => 'assets/categories/1795775979_images-22.jpeg',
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
            foreach ($children as $childName => $childInfo) {
                if (is_array($childInfo)) {
                    $childSlug = $childInfo['slug'];
                    $childNameTa = $childInfo['name_ta'] ?? null;
                    $childImage = $childInfo['image'] ?? null;
                } else {
                    $childSlug = $childInfo;
                    $childNameTa = null;
                    $childImage = null;
                }

                if (is_numeric($childName)) {
                    $childName = $childSlug;
                    $childSlug = Str::slug($catData['name'] . ' ' . $childName);
                }

                $childData = [
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'name_ta' => $childNameTa,
                    'slug' => $childSlug,
                    'sort_order' => $childOrder++,
                    'is_active' => true,
                ];
                if ($childImage) {
                    $childData['image'] = $childImage;
                }

                Category::updateOrCreate(
                    ['slug' => $childSlug],
                    $childData
                );
            }
        }
    }
}
