<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Shared\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::with('parent')->withCount('products');

        $type = $request->input('type', 'all');
        if ($type === 'main') {
            $query->whereNull('parent_id');
        } elseif ($type === 'sub') {
            $query->whereNotNull('parent_id');
        }

        if ($request->filled('parent_id')) {
            $query->where('parent_id', $request->input('parent_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('name_ta', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('description_ta', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 50);
        if ($perPage <= 0 || $perPage > 200) {
            $perPage = 50;
        }

        $categories = $query->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, sort_order ASC, name ASC')
            ->paginate($perPage)
            ->withQueryString();

        $parentCategories = Category::whereNull('parent_id')->orderBy('sort_order')->orderBy('name')->get();
        $totalCount = Category::count();
        $mainCount = Category::whereNull('parent_id')->count();
        $subCount = Category::whereNotNull('parent_id')->count();

        return view('admin.categories.index', compact('categories', 'parentCategories', 'type', 'totalCount', 'mainCount', 'subCount'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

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

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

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
}
