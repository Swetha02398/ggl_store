<?php

namespace App\Services\Site;

use App\Models\Shared\Order;
use App\Models\Shared\OrderItem;
use App\Models\Shared\OrderStatusHistory;
use App\Models\Shared\Payment;
use App\Models\Shared\Setting;
use App\Models\Shared\User;
use App\Models\Site\Cart;
use App\Services\Shared\StockService;
use Exception;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    protected StockService $stockService;
    protected CartService $cartService;

    public function __construct(StockService $stockService, CartService $cartService)
    {
        $this->stockService = $stockService;
        $this->cartService = $cartService;
    }

    /**
     * Process checkout and place order inside DB transaction.
     */
    public function processCheckout(array $data, ?User $user, Cart $cart): Order
    {
        $cart->load(['items.variant', 'items.product', 'coupon']);

        // 1. Verify guest checkout permission if user is not logged in
        if (!$user) {
            $guestAllowed = (bool) Setting::get('guest_checkout', '1');
            if (!$guestAllowed) {
                throw new Exception('Guest checkout is currently disabled. Please sign in to complete your order.');
            }
        }

        // 2. Validate cart has items
        if ($cart->items->isEmpty()) {
            throw new Exception('Your cart is empty. Please add natural products to continue.');
        }

        // 3. Pre-validate stock availability for all items
        foreach ($cart->items as $item) {
            if (!$item->variant || $item->variant->stock < $item->quantity) {
                $pName = $item->product?->name ?? 'Product';
                $vLabel = $item->variant?->label ?? '';
                $avail = $item->variant?->stock ?? 0;
                throw new Exception("Insufficient stock for '{$pName} ({$vLabel})'. Only {$avail} units left.");
            }
        }

        // 4. Execute atomic Order creation and stock reduction inside DB transaction
        return DB::transaction(function () use ($data, $user, $cart) {
            
            $subtotal = $cart->subtotal;
            $discount = $cart->discount;
            $shippingFee = $cart->shipping_fee;
            $total = $cart->total;

            $paymentMethod = $data['payment_method'] ?? 'razorpay';
            $isCash = ($paymentMethod === 'cash');

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $user?->id,
                'is_guest' => is_null($user),
                'customer_name' => $data['name'],
                'customer_email' => $data['email'],
                'customer_phone' => $data['phone'],
                'shipping_address_line1' => $data['shipping_address_line1'] ?? $data['address_line1'],
                'shipping_address_line2' => $data['shipping_address_line2'] ?? ($data['address_line2'] ?? null),
                'shipping_city' => $data['shipping_city'] ?? $data['city'],
                'shipping_state' => $data['shipping_state'] ?? $data['state'],
                'shipping_pincode' => $data['shipping_pincode'] ?? $data['pincode'],
                'billing_address_line1' => $data['billing_address_line1'] ?? ($data['address_line1'] ?? null),
                'billing_address_line2' => $data['billing_address_line2'] ?? ($data['address_line2'] ?? null),
                'billing_city' => $data['billing_city'] ?? ($data['city'] ?? null),
                'billing_state' => $data['billing_state'] ?? ($data['state'] ?? null),
                'billing_pincode' => $data['billing_pincode'] ?? ($data['pincode'] ?? null),
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'coupon_code' => $cart->coupon?->code,
                'coupon_discount' => $discount,
                'status' => 'Confirmed',
                'notes' => $data['notes'] ?? null,
            ]);

            // Decrement stock & snapshot line items
            foreach ($cart->items as $item) {
                $variant = $item->variant;

                // Atomic decrement
                $decremented = $this->stockService->decrementStock($variant->id, $item->quantity);
                if (!$decremented) {
                    throw new Exception("Unable to reserve inventory for '{$item->product->name} ({$variant->label})'. Product might have just sold out.");
                }

                // Immutable snapshot
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'variant_label' => $variant->label,
                    'sku' => $variant->sku,
                    'price' => $variant->price,
                    'quantity' => $item->quantity,
                    'total' => round($variant->price * $item->quantity, 2),
                ]);
            }

            // Record Coupon Usage
            if ($cart->coupon) {
                $cart->coupon->increment('used_count');
            }

            // Create Pending Payment Record
            Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => $paymentMethod,
                'amount' => $total,
                'currency' => 'INR',
                'status' => 'pending',
            ]);

            // Log Initial Status History
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'Confirmed',
                'comment' => $isCash
                    ? 'Order placed successfully by customer via Cash on Delivery (COD).'
                    : 'Order placed successfully by customer.',
            ]);

            // Clear Cart
            $this->cartService->clear();

            return $order;
        });
    }
}
