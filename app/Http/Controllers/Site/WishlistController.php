<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\ProductVariant;
use App\Services\Site\CartService;
use App\Services\Site\WishlistService;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    protected WishlistService $wishlistService;
    protected CartService $cartService;

    public function __construct(WishlistService $wishlistService, CartService $cartService)
    {
        $this->wishlistService = $wishlistService;
        $this->cartService = $cartService;
    }

    /**
     * Display customer's wishlist items.
     */
    public function index()
    {
        $wishlistItems = $this->wishlistService->getItems();
        return view('site.wishlist.index', compact('wishlistItems'));
    }

    /**
     * Toggle product in/out of wishlist (AJAX or form).
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $productId = (int)$request->input('product_id');
        $result = $this->wishlistService->toggle($productId);

        if ($request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Remove item from wishlist.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $productId = (int)$request->input('product_id');
        $result = $this->wishlistService->remove($productId);

        if ($request->wantsJson()) {
            return response()->json($result, 200);
        }

        return back()->with('success', $result['message']);
    }

    /**
     * Move an item from wishlist into the shopping cart.
     */
    public function moveToCart(Request $request)
    {
        $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $variantId = (int)$request->input('variant_id');
        $productId = (int)$request->input('product_id');

        $result = $this->cartService->addItem($variantId, 1);

        if ($result['success']) {
            $this->wishlistService->remove($productId);
            $result['message'] = 'Item moved to cart successfully!';
            $result['wishlist_count'] = $this->wishlistService->count();
        }

        if ($request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Clear all wishlist items.
     */
    public function clear()
    {
        $this->wishlistService->clear();
        return back()->with('success', 'Your wishlist has been cleared.');
    }

    /**
     * Return wishlist state for current user/session as JSON.
     */
    public function data()
    {
        return response()->json([
            'count' => $this->wishlistService->count(),
            'product_ids' => $this->wishlistService->getProductIds(),
        ]);
    }
}
