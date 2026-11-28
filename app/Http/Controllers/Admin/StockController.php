<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateStockRequest;
use App\Models\Shared\Category;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\Setting;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $threshold = (int) Setting::get('low_stock_threshold', 5);
        $tab = $request->input('tab', 'all');

        $query = ProductVariant::with(['product.category', 'product.primaryImage']);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                  ->orWhere('label', 'like', "%{$search}%")
                  ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->whereHas('product', fn ($pq) => $pq->where('category_id', $request->input('category')));
        }

        // Tab filters
        if ($tab === 'low_stock') {
            $query->where('stock', '<=', $threshold)->where('stock', '>', 0);
        } elseif ($tab === 'zero_stock') {
            $query->where('stock', '<=', 0);
        }

        $variants = $query->orderBy('stock', 'asc')->paginate(20)->withQueryString();

        // Metrics for dashboard tabs
        $totalVariants = ProductVariant::count();
        $lowStockCount = ProductVariant::where('stock', '<=', $threshold)->where('stock', '>', 0)->count();
        $zeroStockCount = ProductVariant::where('stock', '<=', 0)->count();

        $categories = Category::orderBy('name')->get();

        return view('admin.stock.index', compact(
            'variants', 
            'threshold', 
            'tab', 
            'totalVariants', 
            'lowStockCount', 
            'zeroStockCount',
            'categories'
        ));
    }

    public function update(UpdateStockRequest $request)
    {
        $variant = ProductVariant::findOrFail($request->input('variant_id'));
        $oldStock = $variant->stock;
        $variant->update(['stock' => (int) $request->input('stock')]);

        if ($request->wantsJson()) {
            $threshold = (int) Setting::get('low_stock_threshold', 5);
            $zeroStockCount = ProductVariant::where('stock', '<=', 0)->count();
            $lowStockCount = ProductVariant::where('stock', '<=', $threshold)->where('stock', '>', 0)->count();
            $totalVariants = ProductVariant::count();

            return response()->json([
                'success' => true,
                'message' => "Stock updated for {$variant->product->name} ({$variant->label}) from {$oldStock} to {$variant->stock}.",
                'variant_id' => $variant->id,
                'stock' => (int) $variant->stock,
                'threshold' => $threshold,
                'status' => $variant->stock <= 0 ? 'out_of_stock' : ($variant->stock <= $threshold ? 'low_stock' : 'in_stock'),
                'status_label' => $variant->stock <= 0 ? 'Out of Stock' : ($variant->stock <= $threshold ? 'Low Stock' : 'In Stock'),
                'zero_stock_count' => $zeroStockCount,
                'low_stock_count' => $lowStockCount,
                'total_variants' => $totalVariants,
            ]);
        }

        return back()->with('success', "Stock updated for '{$variant->product->name}' ({$variant->label}) to {$variant->stock} units.");
    }

    public function updateThreshold(Request $request)
    {
        $validated = $request->validate([
            'threshold' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        Setting::set('low_stock_threshold', (string)$validated['threshold'], 'stock');

        return back()->with('success', "Low stock threshold updated to {$validated['threshold']} units.");
    }
}
