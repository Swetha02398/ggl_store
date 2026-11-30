<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Category;
use App\Models\Shared\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->input('type', 'all');

        $query = Category::select('categories.*')
            ->where('categories.is_active', true)
            ->with(['parent', 'children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order', 'asc')->orderBy('name', 'asc')])
            ->withCount(['products' => fn ($q) => $q->where('status', 'active')])
            ->leftJoin('categories as p', 'categories.parent_id', '=', 'p.id');

        if ($type === 'main') {
            $query->whereNull('categories.parent_id')
                ->orderBy('categories.sort_order', 'asc')
                ->orderBy('categories.name', 'asc');
        } elseif ($type === 'sub') {
            $query->whereNotNull('categories.parent_id')
                ->orderByRaw('COALESCE(p.sort_order, 0) ASC, categories.sort_order ASC, categories.name ASC');
        } else {
            $query->orderByRaw('COALESCE(p.sort_order, categories.sort_order) ASC, COALESCE(p.id, categories.id) ASC, categories.parent_id IS NOT NULL ASC, categories.sort_order ASC, categories.name ASC');
        }

        $categories = $query->paginate(12)->withQueryString();

        $totalCount = Category::where('is_active', true)->count();
        $mainCount = Category::where('is_active', true)->whereNull('parent_id')->count();
        $subCount = Category::where('is_active', true)->whereNotNull('parent_id')->count();

        return view('site.products.categories', compact('categories', 'type', 'totalCount', 'mainCount', 'subCount'));
    }

    public function show(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['parent', 'children' => fn ($q) => $q->where('is_active', true)])
            ->firstOrFail();

        // Get subcategory IDs if parent
        $categoryIds = [$category->id];
        if ($category->children->isNotEmpty()) {
            $categoryIds = array_merge($categoryIds, $category->children->pluck('id')->toArray());
        }

        $query = Product::whereIn('category_id', $categoryIds)
            ->where('status', 'active')
            ->with(['category', 'primaryImage', 'variants']);

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('mrp', '>=', (float)$request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('mrp', '<=', (float)$request->input('max_price'));
        }

        // Availability filter
        if ($request->input('availability') === 'in_stock') {
            $query->whereHas('variants', fn ($q) => $q->where('stock', '>', 0));
        }

        // Specific subcategory filter
        if ($request->filled('subcategory')) {
            $query->where('category_id', $request->input('subcategory'));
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

        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest' || $request->has('ajax')) {
            return response()->json([
                'html' => view('site.products.grid', [
                    'products' => $products,
                    'gridClass' => 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-4 sm:gap-5',
                ])->render(),
                'total' => $products->total(),
            ]);
        }

        return view('site.products.category', compact('category', 'products'));
    }
}
