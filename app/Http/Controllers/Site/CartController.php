<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\Site\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('site.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => ['required', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $variantId = (int)$request->input('variant_id');
        $quantity = (int)$request->input('quantity', 1);

        $result = $this->cartService->addItem($variantId, $quantity);

        if ($request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => ['required', 'exists:cart_items,id'],
            'quantity' => ['required', 'integer'],
        ]);

        $itemId = (int)$request->input('item_id');
        $quantity = (int)$request->input('quantity');

        $result = $this->cartService->updateItem($itemId, $quantity);

        if ($request->wantsJson()) {
            $cartData = $this->getCartDataPayload();
            return response()->json(array_merge($result, [
                'cart' => $cartData,
            ]), $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => ['required', 'exists:cart_items,id'],
        ]);

        $this->cartService->removeItem((int)$request->input('item_id'));

        if ($request->wantsJson()) {
            $cartData = $this->getCartDataPayload();
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart' => $cartData,
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $result = $this->cartService->applyCoupon($request->input('code'));

        if ($request->wantsJson()) {
            $cartData = $this->getCartDataPayload();
            return response()->json(array_merge($result, [
                'cart' => $cartData,
            ]), $result['success'] ? 200 : 422);
        }

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(Request $request)
    {
        $this->cartService->removeCoupon();

        if ($request->wantsJson()) {
            $cartData = $this->getCartDataPayload();
            return response()->json([
                'success' => true,
                'message' => 'Coupon removed.',
                'cart' => $cartData,
            ]);
        }

        return back()->with('success', 'Coupon removed.');
    }

    public function data()
    {
        return response()->json($this->getCartDataPayload());
    }

    public function getCartDataPayload(): array
    {
        $cart = $this->cartService->getCart();

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'name' => $item->product?->display_name ?? $item->product?->name ?? 'GGL Product',
                'variant' => $item->variant?->display_label ?? $item->variant?->label ?? '',
                'price' => (float) ($item->variant?->price ?? 0),
                'formatted_price' => number_format($item->variant?->price ?? 0, 2),
                'quantity' => (int) $item->quantity,
                'stock' => (int) ($item->variant?->stock ?? 999),
                'subtotal' => (float) $item->subtotal,
                'formatted_subtotal' => number_format($item->subtotal, 2),
                'thumbnail' => $item->product?->primaryImage?->url ?? asset('images/products/placeholder.svg'),
            ];
        })->values();

        return [
            'count' => (int) $cart->items_count,
            'coupon' => $cart->coupon ? [
                'id' => $cart->coupon->id,
                'code' => $cart->coupon->code,
                'type' => $cart->coupon->type,
                'value' => $cart->coupon->value,
            ] : null,
            'subtotal' => number_format($cart->subtotal, 2),
            'raw_subtotal' => (float) $cart->subtotal,
            'discount' => number_format($cart->discount, 2),
            'raw_discount' => (float) $cart->discount,
            'shipping_fee' => number_format($cart->shipping_fee, 2),
            'raw_shipping_fee' => (float) $cart->shipping_fee,
            'is_free_shipping' => (bool) ($cart->shipping_fee <= 0),
            'total' => number_format($cart->total, 2),
            'raw_total' => (float) $cart->total,
            'items' => $items,
        ];
    }
}
