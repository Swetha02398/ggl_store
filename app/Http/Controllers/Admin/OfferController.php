<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Offer;
use App\Models\Shared\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $query = Offer::with(['product.primaryImage', 'product.variants']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%")
                  ->orWhereHas('product', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%")
                         ->orWhere('sku', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $offers = $query->latest()->paginate(10)->withQueryString();

        // Products with their primary variants and prices for create/edit modal
        $products = Product::active()
            ->with(['variants', 'primaryImage', 'category'])
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'category_name' => $p->category?->name ?? 'General',
                    'price' => (float) $p->display_price,
                    'image' => $p->image_url,
                    'is_offer' => (bool) $p->is_offer,
                ];
            });

        return view('admin.offers.index', compact('offers', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'badge_text_ta' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $product = Product::with('variants')->findOrFail($data['product_id']);
        $originalPrice = (float) $product->display_price;
        $discountValue = (float) $data['discount_value'];

        if ($data['type'] === 'percentage') {
            if ($discountValue > 100) {
                return back()->withInput()->with('error', 'Percentage discount cannot exceed 100%.');
            }
            $calculatedDiscount = round(($originalPrice * $discountValue) / 100, 2);
        } else {
            if ($discountValue > $originalPrice) {
                return back()->withInput()->with('error', 'Fixed discount cannot be greater than original price (₹' . number_format($originalPrice, 2) . ').');
            }
            $calculatedDiscount = $discountValue;
        }

        $offerPrice = max(0.0, round($originalPrice - $calculatedDiscount, 2));

        $data['original_price'] = $originalPrice;
        $data['calculated_discount'] = $calculatedDiscount;
        $data['offer_price'] = $offerPrice;
        $data['is_active'] = $request->boolean('is_active', true);

        // Auto-generate badge text if empty
        if (empty($data['badge_text'])) {
            $data['badge_text'] = $data['type'] === 'percentage' 
                ? (int) round($discountValue) . '% OFF' 
                : '₹' . (int) round($discountValue) . ' OFF';
        }

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $dir = public_path('assets/offers');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['banner_image'] = 'assets/offers/' . $filename;
        }

        $offer = Offer::create($data);

        // Apply offer to product and variants if active
        if ($offer->is_active) {
            $offer->applyToProduct();
        }

        return redirect()->route('admin.offers.index')->with('success', "Offer '{$offer->title}' created successfully.");
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);

        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'badge_text_ta' => ['nullable', 'string', 'max:50'],
            'type' => ['required', 'in:percentage,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string'],
            'description_ta' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $product = Product::with('variants')->findOrFail($data['product_id']);
        
        // If product changed or was previously applied, get original price
        $originalPrice = $offer->product_id == $data['product_id'] && $offer->original_price > 0
            ? (float) $offer->original_price
            : (float) $product->display_price;

        $discountValue = (float) $data['discount_value'];

        if ($data['type'] === 'percentage') {
            if ($discountValue > 100) {
                return back()->withInput()->with('error', 'Percentage discount cannot exceed 100%.');
            }
            $calculatedDiscount = round(($originalPrice * $discountValue) / 100, 2);
        } else {
            if ($discountValue > $originalPrice) {
                return back()->withInput()->with('error', 'Fixed discount cannot be greater than original price (₹' . number_format($originalPrice, 2) . ').');
            }
            $calculatedDiscount = $discountValue;
        }

        $offerPrice = max(0.0, round($originalPrice - $calculatedDiscount, 2));

        $data['original_price'] = $originalPrice;
        $data['calculated_discount'] = $calculatedDiscount;
        $data['offer_price'] = $offerPrice;
        $data['is_active'] = $request->boolean('is_active', false);

        if (empty($data['badge_text'])) {
            $data['badge_text'] = $data['type'] === 'percentage' 
                ? (int) round($discountValue) . '% OFF' 
                : '₹' . (int) round($discountValue) . ' OFF';
        }

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $dir = public_path('assets/offers');
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = time() . '_' . Str::slug($data['title']) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['banner_image'] = 'assets/offers/' . $filename;
        }

        // If product ID changed, revert old product first
        if ($offer->product_id != $data['product_id']) {
            $offer->revertFromProduct();
        }

        $offer->update($data);

        // Sync product prices according to active status
        if ($offer->is_active) {
            $offer->applyToProduct();
        } else {
            $offer->revertFromProduct();
        }

        return redirect()->route('admin.offers.index')->with('success', "Offer '{$offer->title}' updated successfully.");
    }

    public function destroy($id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);
        $title = $offer->title;

        // Revert product prices back to original
        $offer->revertFromProduct();
        $offer->delete();

        return redirect()->route('admin.offers.index')->with('success', "Offer '{$title}' deleted successfully.");
    }

    public function toggleStatus($id): RedirectResponse
    {
        $offer = Offer::findOrFail($id);
        $offer->is_active = !$offer->is_active;
        $offer->save();

        if ($offer->is_active) {
            $offer->applyToProduct();
            $msg = "Offer '{$offer->title}' activated.";
        } else {
            $offer->revertFromProduct();
            $msg = "Offer '{$offer->title}' paused.";
        }

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $offer->is_active,
                'status' => $offer->is_active ? 'active' : 'inactive',
                'label' => $offer->is_active ? 'Active' : 'Inactive',
                'message' => $msg
            ]);
        }

        return redirect()->route('admin.offers.index')->with('success', $msg);
    }
}
