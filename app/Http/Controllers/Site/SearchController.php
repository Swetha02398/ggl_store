<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->input('q', ''));
        $query = Product::where('status', 'active')
            ->with(['category', 'primaryImage', 'variants']);

        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('name_ta', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('description_ta', 'like', "%{$q}%")
                    ->orWhere('ingredients', 'like', "%{$q}%")
                    ->orWhere('ingredients_ta', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $catId = $request->input('category');
            $cat = Category::find($catId);
            if ($cat && $cat->children()->exists()) {
                $ids = array_merge([$cat->id], $cat->children->pluck('id')->toArray());
                $query->whereIn('category_id', $ids);
            } else {
                $query->where('category_id', $catId);
            }
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('mrp', '>=', (float)$request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('mrp', '<=', (float)$request->input('max_price'));
        }

        // Availability
        if ($request->input('availability') === 'in_stock') {
            $query->whereHas('variants', fn ($q) => $q->where('stock', '>', 0));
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

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('site.search.index', compact('products', 'categories', 'q'));
    }

    public function suggestions(Request $request)
    {
        $q = trim($request->input('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = Product::where('status', 'active')
            ->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('name_ta', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            })
            ->with(['category', 'primaryImage', 'defaultVariant'])
            ->take(6)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->display_name,
                    'slug' => $product->slug,
                    'category' => $product->category?->display_name,
                    'price' => number_format($product->display_price, 2),
                    'url' => route('site.product.show', $product->slug),
                    'thumbnail' => $product->primaryImage?->url ?? asset('images/products/placeholder.svg'),
                    'in_stock' => $product->in_stock,
                ];
            });

        return response()->json($results);
    }
}
