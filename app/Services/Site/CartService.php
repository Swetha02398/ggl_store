<?php

namespace App\Services\Site;

use App\Models\Shared\ProductVariant;
use App\Models\Site\Cart;
use App\Models\Site\CartItem;
use App\Services\Shared\CouponService;
use App\Services\Shared\StockService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected StockService $stockService;
    protected CouponService $couponService;

    public function __construct(StockService $stockService, CouponService $couponService)
    {
        $this->stockService = $stockService;
        $this->couponService = $couponService;
    }

    /**
     * Get or create the active cart (logged-in user cart or guest session cart).
     */
    public function getCart(): Cart
    {
        $userId = Auth::guard('web')->id();
        $sessionId = Session::getId();

        if ($userId) {
            $cart = Cart::firstOrCreate(['user_id' => $userId]);
        } else {
            $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        }

        return $cart->load(['items.product.primaryImage', 'items.variant', 'coupon']);
    }

    /**
     * Merge guest session cart into user's database cart upon login.
     */
    public function mergeSessionCartIntoUserCart(int $userId, string $sessionId): void
    {
        $sessionCart = Cart::where('session_id', $sessionId)->with('items')->first();
        if (!$sessionCart || $sessionCart->items->isEmpty()) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($sessionCart->items as $sessionItem) {
            $existing = CartItem::where('cart_id', $userCart->id)
                ->where('variant_id', $sessionItem->variant_id)
                ->first();

            $variant = ProductVariant::find($sessionItem->variant_id);
            if (!$variant || $variant->stock <= 0) {
                continue;
            }

            if ($existing) {
                $newQty = min($existing->quantity + $sessionItem->quantity, $variant->stock);
                $existing->update(['quantity' => $newQty]);
            } else {
                $qty = min($sessionItem->quantity, $variant->stock);
                CartItem::create([
                    'cart_id' => $userCart->id,
                    'product_id' => $sessionItem->product_id,
                    'variant_id' => $sessionItem->variant_id,
                    'quantity' => $qty,
                ]);
            }
        }

        // Copy coupon if user cart doesn't have one
        if (!$userCart->coupon_id && $sessionCart->coupon_id) {
            $userCart->update(['coupon_id' => $sessionCart->coupon_id]);
        }

        $sessionCart->delete();
    }

    /**
     * Add a variant to cart with stock validation.
     */
    public function addItem(int $variantId, int $quantity = 1): array
    {
        $variant = ProductVariant::with('product')->find($variantId);
        if (!$variant || !$variant->product) {
            return ['success' => false, 'message' => 'Product variant not found.'];
        }

        if ($variant->stock <= 0) {
            return ['success' => false, 'message' => "Sorry, '{$variant->product->name} ({$variant->label})' is currently out of stock."];
        }

        $cart = $this->getCart();

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('variant_id', $variantId)
            ->first();

        $desiredQty = $existingItem ? ($existingItem->quantity + $quantity) : $quantity;

        if ($desiredQty > $variant->stock) {
            return [
                'success' => false,
                'message' => "Cannot add {$quantity} more. Only {$variant->stock} units are in stock.",
            ];
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $desiredQty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'quantity' => $quantity,
            ]);
        }

        return [
            'success' => true,
            'message' => "Added '{$variant->product->name} ({$variant->label})' to cart.",
            'cart_count' => $this->getCart()->items_count,
            'count' => $this->getCart()->items_count,
        ];
    }

    /**
     * Update item quantity in cart.
     */
    public function updateItem(int $itemId, int $quantity): array
    {
        $cart = $this->getCart();
        $item = CartItem::where('cart_id', $cart->id)->find($itemId);

        if (!$item) {
            return ['success' => false, 'message' => 'Item not found in cart.'];
        }

        if ($quantity <= 0) {
            $item->delete();
            return ['success' => true, 'message' => 'Item removed from cart.'];
        }

        $variant = $item->variant;
        if ($variant && $quantity > $variant->stock) {
            $item->update(['quantity' => $variant->stock]);
            return [
                'success' => false,
                'message' => "Only {$variant->stock} units available in stock.",
                'quantity' => $variant->stock,
            ];
        }

        $item->update(['quantity' => $quantity]);

        return ['success' => true, 'message' => 'Cart updated.'];
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(int $itemId): bool
    {
        $cart = $this->getCart();
        return CartItem::where('cart_id', $cart->id)->where('id', $itemId)->delete() > 0;
    }

    /**
     * Apply coupon code.
     */
    public function applyCoupon(string $code): array
    {
        $cart = $this->getCart();
        $subtotal = $cart->subtotal;

        $result = $this->couponService->validateCoupon($code, $subtotal);
        if ($result['success']) {
            $cart->update(['coupon_id' => $result['coupon']->id]);
        }

        return $result;
    }

    /**
     * Remove applied coupon.
     */
    public function removeCoupon(): bool
    {
        $cart = $this->getCart();
        return $cart->update(['coupon_id' => null]);
    }

    /**
     * Clear all cart items.
     */
    public function clear(): void
    {
        $cart = $this->getCart();
        $cart->items()->delete();
        $cart->update(['coupon_id' => null]);
    }
}
