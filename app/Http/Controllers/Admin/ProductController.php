<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use App\Models\Shared\ProductImage;
use App\Models\Shared\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage', 'variants']);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('hsn_code', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Stock availability filter
        if ($request->filled('stock_status')) {
            if ($request->input('stock_status') === 'in_stock') {
                $query->whereHas('variants', fn ($q) => $q->where('stock', '>', 0));
            } elseif ($request->input('stock_status') === 'out_of_stock') {
                $query->whereDoesntHave('variants', fn ($q) => $q->where('stock', '>', 0));
            }
        }

        // Missing Tamil filter
        if ($request->input('missing_tamil') === '1' || $request->input('missing_tamil') === 'true') {
            $query->missingTamil('name');
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        if ($sort === 'price_asc') {
            $query->orderBy('mrp', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('mrp', 'desc');
        } elseif ($sort === 'name') {
            $query->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::with('parent')->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $translator = app(\App\Services\Shared\TamilTranslatorService::class);
        $data = $translator->fillMissingTranslations(
            $request->validated(),
            ['name', 'short_description', 'description', 'ingredients', 'meta_title', 'meta_description']
        );

        DB::transaction(function () use ($data, $request, $translator) {
            $data['slug'] = Str::slug($data['name']);
            if (Product::where('slug', $data['slug'])->exists()) {
                $data['slug'] .= '-' . Str::random(4);
            }

            $data['sku'] = !empty(trim((string) ($data['sku'] ?? ''))) ? strtoupper(trim($data['sku'])) : null;

            $data['is_featured'] = $request->boolean('is_featured');
            $data['is_new'] = $request->boolean('is_new');
            $data['is_best_seller'] = $request->boolean('is_best_seller');
            $data['is_offer'] = false; // New products don't have an offer until added in Offers module

            $product = Product::create($data);

            // Handle Multiple Image Uploads
            if ($request->hasFile('images')) {
                $dir = public_path('assets/products');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                foreach ($request->file('images') as $index => $file) {
                    $filename = time() . '_' . $index . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $filename);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'assets/products/' . $filename,
                        'sort_order' => $index,
                        'is_primary' => ($index === 0),
                        'alt_text' => $product->name . ' - Golden Green Leaf',
                    ]);
                }
            } else {
                // Default placeholder
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'assets/products/placeholder.svg',
                    'sort_order' => 0,
                    'is_primary' => true,
                    'alt_text' => $product->name . ' - Golden Green Leaf',
                ]);
            }

            // Handle Variants (First variant is always default)
            $variants = array_values($request->input('variants', []));
            if (!empty($variants)) {
                foreach ($variants as $idx => $vData) {
                    $isDefault = ($idx === 0);

                    $rawSku = trim((string) ($vData['sku'] ?? ''));
                    $vSku = $rawSku !== '' ? $this->uniqueVariantSku(strtoupper($rawSku)) : null;
                    $comparePrice = !empty($vData['compare_price']) ? $vData['compare_price'] : (!empty($product->mrp) ? $product->mrp : null);
                    $price = !empty($vData['price']) ? $vData['price'] : (!empty($product->selling_price) ? $product->selling_price : $product->mrp);

                    ProductVariant::create([
                        'product_id' => $product->id,
                        'label' => $vData['label'],
                        'label_ta' => !empty(trim((string) ($vData['label_ta'] ?? ''))) ? $vData['label_ta'] : $translator->translate($vData['label']),
                        'sku' => $vSku,
                        'compare_price' => $comparePrice,
                        'price' => $price,
                        'shipping_charge' => null,
                        'stock' => $vData['stock'],
                        'is_default' => $isDefault,
                    ]);
                }
            } else {
                // Create single default variant matching product MRP and selling price
                ProductVariant::create([
                    'product_id' => $product->id,
                    'label' => 'Standard Pack',
                    'sku' => null,
                    'compare_price' => $product->mrp,
                    'price' => $product->selling_price ?? $product->mrp,
                    'stock' => 10,
                    'is_default' => true,
                ]);
            }

            // Sync default variant sell price to product model
            $defaultVariant = $product->variants()->where('is_default', true)->first() ?? $product->variants()->first();
            if ($defaultVariant) {
                $product->update([
                    'selling_price' => $defaultVariant->price,
                    'mrp' => $defaultVariant->compare_price ?: ($product->mrp ?: $defaultVariant->price),
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully with variants.');
    }

    public function show($id)
    {
        $product = Product::with(['category.parent', 'images', 'variants'])->findOrFail($id);

        return view('admin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::with(['category', 'images', 'variants'])->findOrFail($id);
        $categories = Category::with('parent')->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $translator = app(\App\Services\Shared\TamilTranslatorService::class);
        $data = $translator->fillMissingTranslations(
            $request->validated(),
            ['name', 'short_description', 'description', 'ingredients', 'meta_title', 'meta_description']
        );

        DB::transaction(function () use ($data, $request, $product, $translator) {
            $data['slug'] = Str::slug($data['name']);
            if (Product::where('slug', $data['slug'])->where('id', '!=', $product->id)->exists()) {
                $data['slug'] .= '-' . Str::random(4);
            }

            $data['sku'] = !empty(trim((string) ($data['sku'] ?? ''))) ? strtoupper(trim($data['sku'])) : null;
            $data['is_featured'] = $request->boolean('is_featured');
            $data['is_new'] = $request->boolean('is_new');
            $data['is_best_seller'] = $request->boolean('is_best_seller');
            $data['is_offer'] = $product->activeOffer()->exists(); // Preserved automatically based on active offer in Offers module

            $product->update($data);

            // Handle Staged Image Deletions (from Edit Product form)
            $deletedPrimary = false;
            $removeIds = array_filter(array_map('intval', (array) $request->input('remove_images', [])));
            if (!empty($removeIds)) {
                $toDelete = $product->images()->whereIn('id', $removeIds)->get();
                foreach ($toDelete as $img) {
                    if ($img->is_primary) {
                        $deletedPrimary = true;
                    }
                    if ($img->image_path && !str_contains($img->image_path, 'placeholder.svg') && file_exists(public_path($img->image_path))) {
                        @unlink(public_path($img->image_path));
                    }
                    $img->delete();
                }
            }

            // Handle New Uploaded Images
            if ($request->hasFile('images')) {
                // Remove placeholder image automatically when real images are uploaded
                $product->images()->where('image_path', 'like', '%placeholder.svg%')->delete();

                $dir = public_path('assets/products');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                $startOrder = ((int) $product->images()->max('sort_order')) + 1;
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                // If the old primary was deleted (or none exists), make the first newly uploaded image primary
                $makeFirstPrimary = ($deletedPrimary || !$hasPrimary);
                if ($makeFirstPrimary) {
                    $product->images()->update(['is_primary' => false]);
                }

                foreach ($request->file('images') as $idx => $file) {
                    $filename = time() . '_' . $idx . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                    $file->move($dir, $filename);
                    $isPrimary = ($makeFirstPrimary && $idx === 0);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => 'assets/products/' . $filename,
                        'sort_order' => $startOrder++,
                        'is_primary' => $isPrimary,
                        'alt_text' => $product->name . ' - Golden Green Leaf',
                    ]);
                }
            } elseif ($deletedPrimary) {
                $nextPrimary = $product->images()->orderBy('sort_order')->orderBy('id')->first();
                if ($nextPrimary) {
                    $nextPrimary->update(['is_primary' => true]);
                }
            }

            // Sync / Update Variants
            $submittedVariants = $request->input('variants', []);
            $keptVariantIds = [];

            if (!empty($submittedVariants)) {
                $submittedVariants = array_values($submittedVariants);
                foreach ($submittedVariants as $idx => $vData) {
                    $isDefault = ($idx === 0);
                    $rawSku = trim((string) ($vData['sku'] ?? ''));
                    $vSku = $rawSku !== '' ? $this->uniqueVariantSku(strtoupper($rawSku), !empty($vData['id']) ? (int) $vData['id'] : null) : null;
                    $vComparePrice = !empty($vData['compare_price']) ? $vData['compare_price'] : (!empty($product->mrp) ? $product->mrp : null);
                    $vPrice = !empty($vData['price']) ? $vData['price'] : (!empty($product->selling_price) ? $product->selling_price : $product->mrp);

                    if (!empty($vData['id'])) {
                        $variant = ProductVariant::where('product_id', $product->id)->find($vData['id']);
                        if ($variant) {
                            $variant->update([
                                'label' => $vData['label'],
                                'label_ta' => !empty(trim((string) ($vData['label_ta'] ?? ''))) ? $vData['label_ta'] : $translator->translate($vData['label']),
                                'sku' => $vSku,
                                'compare_price' => $vComparePrice,
                                'price' => $vPrice,
                                'shipping_charge' => null,
                                'stock' => $vData['stock'],
                                'is_default' => $isDefault,
                            ]);
                            $keptVariantIds[] = $variant->id;
                            continue;
                        }
                    }

                    $newVariant = ProductVariant::create([
                        'product_id' => $product->id,
                        'label' => $vData['label'],
                        'label_ta' => !empty(trim((string) ($vData['label_ta'] ?? ''))) ? $vData['label_ta'] : $translator->translate($vData['label']),
                        'sku' => $vSku,
                        'compare_price' => $vComparePrice,
                        'price' => $vPrice,
                        'shipping_charge' => null,
                        'stock' => $vData['stock'],
                        'is_default' => $isDefault,
                    ]);
                    $keptVariantIds[] = $newVariant->id;
                }

                // Delete variants removed by user (if more than 1)
                if (count($keptVariantIds) > 0) {
                    ProductVariant::where('product_id', $product->id)
                        ->whereNotIn('id', $keptVariantIds)
                        ->delete();
                }

                // Sync default variant sell price to product model
                $defaultVariant = $product->variants()->where('is_default', true)->first() ?? $product->variants()->first();
                if ($defaultVariant) {
                    $product->update([
                        'selling_price' => $defaultVariant->price,
                        'mrp' => $defaultVariant->compare_price ?: ($product->mrp ?: $defaultVariant->price),
                    ]);
                }
            }
        });

        \App\Services\Site\HomeService::clearCache();

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        foreach ($product->images as $img) {
            if ($img->image_path && file_exists(public_path($img->image_path))) {
                @unlink(public_path($img->image_path));
            }
            if (str_starts_with($img->image_path, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $img->image_path));
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function deleteImage($productId, $imageId)
    {
        $image = ProductImage::where('product_id', $productId)->findOrFail($imageId);

        // Only delete uploaded product images, protect system assets (like assets/logo/)
        if ($image->image_path && !str_starts_with($image->image_path, 'assets/logo/') && file_exists(public_path($image->image_path))) {
            @unlink(public_path($image->image_path));
        }
        if (str_starts_with($image->image_path, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $image->image_path));
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $next = ProductImage::where('product_id', $productId)->orderBy('sort_order')->orderBy('id')->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        \App\Services\Site\HomeService::clearCache();

        return back()->with('success', 'Image removed.');
    }

    public function setPrimaryImage($productId, $imageId)
    {
        ProductImage::where('product_id', $productId)->update(['is_primary' => false]);
        ProductImage::where('product_id', $productId)->where('id', $imageId)->update(['is_primary' => true]);

        \App\Services\Site\HomeService::clearCache();

        return back()->with('success', 'Primary display image updated.');
    }

    public function toggleStatus(int $id, Request $request)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $product->status,
                'is_active' => $product->status === 'active',
                'label' => $product->status === 'active' ? 'Active' : 'Inactive',
                'message' => "Product status updated to {$product->status}."
            ]);
        }

        return back()->with('success', "Product {$product->name} status set to {$product->status}.");
    }

    /**
     * Ensure a variant SKU is unique across product_variants, appending a numeric suffix if needed.
     */
    private function uniqueVariantSku(?string $baseSku, ?int $ignoreVariantId = null): ?string
    {
        $sku = trim((string) $baseSku);
        if ($sku === '') {
            return null;
        }
        $candidate = $sku;
        $counter = 2;

        while (
            ProductVariant::where('sku', $candidate)
                ->when($ignoreVariantId, fn ($q) => $q->where('id', '!=', $ignoreVariantId))
                ->exists()
        ) {
            $candidate = $sku . '-' . $counter;
            $counter++;
        }

        return $candidate;
    }
}
