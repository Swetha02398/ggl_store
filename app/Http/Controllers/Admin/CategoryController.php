<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Shared\Category;
use App\Services\Shared\SortOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::select('categories.*')
            ->with('parent')
            ->withCount('products')
            ->leftJoin('categories as p', 'categories.parent_id', '=', 'p.id');

        $type = $request->input('type', 'all');
        if ($type === 'main') {
            $query->whereNull('categories.parent_id');
        } elseif ($type === 'sub') {
            $query->whereNotNull('categories.parent_id');
        }

        if ($request->filled('parent_id')) {
            $query->where('categories.parent_id', $request->input('parent_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('categories.name', 'like', "%{$search}%")
                  ->orWhere('categories.name_ta', 'like', "%{$search}%")
                  ->orWhere('categories.description', 'like', "%{$search}%")
                  ->orWhere('categories.description_ta', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 10;
        }

        if ($type === 'main') {
            $query->orderBy('categories.sort_order', 'asc')->orderBy('categories.name', 'asc');
        } elseif ($type === 'sub') {
            $query->orderByRaw('COALESCE(p.sort_order, 0) ASC, categories.sort_order ASC, categories.name ASC');
        } else {
            $query->orderByRaw('COALESCE(p.sort_order, categories.sort_order) ASC, COALESCE(p.id, categories.id) ASC, categories.parent_id IS NOT NULL ASC, categories.sort_order ASC, categories.name ASC');
        }

        $categories = $query->paginate($perPage)->withQueryString();

        $parentCategories = Category::whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get();
        $totalCount = Category::count();
        $mainCount = Category::whereNull('parent_id')->count();
        $subCount = Category::whereNotNull('parent_id')->count();
        $nextSortOrder = (Category::whereNull('parent_id')->max('sort_order') ?? 0) + 1;

        return view('admin.categories.index', compact('categories', 'parentCategories', 'type', 'totalCount', 'mainCount', 'subCount', 'nextSortOrder'));
    }

    public function show($id)
    {
        $category = Category::with(['parent', 'children' => function ($q) {
            $q->withCount('products');
        }])->withCount('products')->findOrFail($id);

        $products = $category->products()
            ->with(['primaryImage', 'variants'])
            ->latest()
            ->paginate(15);

        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.show', compact('category', 'products', 'parentCategories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        $parentId = !empty($data['parent_id']) ? (int) $data['parent_id'] : null;
        $data['parent_id'] = $parentId;
        $scopeCallback = $parentId ? fn($q) => $q->where('parent_id', $parentId) : fn($q) => $q->whereNull('parent_id');

        $data['sort_order'] = SortOrderService::resolveStoreOrder(
            Category::class,
            isset($data['sort_order']) && $data['sort_order'] !== '' ? (int) $data['sort_order'] : null,
            $scopeCallback
        );

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('assets/categories');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['image'] = 'assets/categories/' . $filename;
        }

        Category::create($data);

        Cache::forget('ggl_categories_tree');
        Cache::forget('ggl_categories_active');
        Cache::forget('storefront_categories_showcase');

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);

        $parentId = array_key_exists('parent_id', $data) && !empty($data['parent_id']) ? (int) $data['parent_id'] : null;
        $data['parent_id'] = $parentId;
        $scopeCallback = $parentId ? fn($q) => $q->where('parent_id', $parentId) : fn($q) => $q->whereNull('parent_id');

        $data['sort_order'] = SortOrderService::resolveUpdateOrder(
            $category,
            isset($data['sort_order']) && $data['sort_order'] !== '' ? (int) $data['sort_order'] : null,
            $scopeCallback
        );

        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path($category->image))) {
                @unlink(public_path($category->image));
            }
            if ($category->image && str_starts_with($category->image, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $category->image));
            }
            $file = $request->file('image');
            $dir = public_path('assets/categories');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['image'] = 'assets/categories/' . $filename;
        }

        $category->update($data);

        Cache::forget('ggl_categories_tree');
        Cache::forget('ggl_categories_active');
        Cache::forget('storefront_categories_showcase');

        if ($request->input('redirect_to') === 'show') {
            return redirect()->route('admin.categories.show', $category->id)->with('success', 'Category updated successfully.');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::withCount('products', 'children')->findOrFail($id);

        if ($category->products_count > 0) {
            return back()->with('error', "Cannot delete category '{$category->name}' because it contains {$category->products_count} active products.");
        }

        if ($category->children_count > 0) {
            return back()->with('error', "Cannot delete category '{$category->name}' because it has subcategories.");
        }

        if ($category->image && file_exists(public_path($category->image))) {
            @unlink(public_path($category->image));
        }
        if ($category->image && str_starts_with($category->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $category->image));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    public function toggleStatus(int $id, Request $request)
    {
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $category->is_active,
                'status' => $category->is_active ? 'active' : 'inactive',
                'label' => $category->is_active ? 'Active' : 'Inactive',
                'message' => "Category status updated to " . ($category->is_active ? 'Active' : 'Inactive') . "."
            ]);
        }

        return back()->with('success', "Category {$category->name} is now " . ($category->is_active ? 'Active' : 'Inactive') . ".");
    }
}
