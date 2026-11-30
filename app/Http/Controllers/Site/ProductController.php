<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'active')
            ->with(['category', 'primaryImage', 'variants']);

        // Search query
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('ingredients', 'like', "%{$q}%")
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

        // Collection Filter (best_sellers, new, featured, trending)
        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if (in_array($filter, ['best_sellers', 'best-sellers', 'bestsellers', 'is_best_seller'])) {
                $query->where('is_best_seller', true);
            } elseif (in_array($filter, ['new', 'new_arrivals', 'new-arrivals', 'is_new'])) {
                $query->where('is_new', true);
            } elseif (in_array($filter, ['featured', 'is_featured', 'trending', 'is_trending'])) {
                $query->where('is_featured', true);
            }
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

        $products = $query->paginate(8)->appends($request->except('ajax'));
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest' || $request->has('ajax')) {
            return response()->json([
                'html' => view('site.products.grid', [
                    'products' => $products,
                    'gridClass' => 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5',
                ])->render(),
                'total' => $products->total(),
            ]);
        }

        return view('site.products.index', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->with(['category', 'images', 'variants'])
            ->firstOrFail();

        // Related products in the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with(['category', 'primaryImage', 'variants'])
            ->take(4)
            ->get();

        return view('site.products.show', compact('product', 'relatedProducts'));
    }
}
