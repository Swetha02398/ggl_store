<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\Setting;
use App\Services\Site\CartService;
use App\Services\Site\CheckoutService;
use App\Services\Site\PaymentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    protected CheckoutService $checkoutService;
    protected CartService $cartService;
    protected PaymentService $paymentService;

    public function __construct(
        CheckoutService $checkoutService,
        CartService $cartService,
        PaymentService $paymentService
    ) {
        $this->checkoutService = $checkoutService;
        $this->cartService = $cartService;
        $this->paymentService = $paymentService;
    }

    /**
     * Display Checkout Page.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $isBuyNow = $request->boolean('buy_now');
        $cart = $isBuyNow
            ? $this->cartService->getBuyNowCart()
            : $this->cartService->getCart();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route($isBuyNow ? 'site.products.index' : 'site.cart.index')
                ->with('info', $isBuyNow ? 'Your Buy Now session expired. Please select a product.' : 'Your cart is empty. Please add items before checking out.');
        }

        $user = Auth::guard('web')->user();
        $lastOrder = $user
            ? Order::where('user_id', $user->id)->latest()->first()
            : null;

        // Check if guest checkout is allowed
        if (!$user) {
            $guestAllowed = (bool) Setting::get('guest_checkout', '1');
            if (!$guestAllowed) {
                return redirect()->route('site.login')->with('info', 'Please sign in to complete your checkout.');
            }
        }

        $isRazorpayEnabled = \App\Services\Site\PaymentService::isRazorpayEnabled();
        $isCodEnabled = \App\Services\Site\PaymentService::isCodEnabled();

        $availableCoupons = \App\Models\Shared\Coupon::available()
            ->orderBy('min_order_value', 'asc')
            ->get();

        return view('site.checkout.index', compact('cart', 'user', 'lastOrder', 'isRazorpayEnabled', 'isCodEnabled', 'availableCoupons', 'isBuyNow'));
    }

    /**
     * Process Checkout Form & Generate Payment Order (Razorpay or Cash on Delivery).
     */
    public function process(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\s\-]{10,15}$/'],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'same_as_billing' => ['nullable'],
            'shipping_address_line1' => ['nullable', 'string', 'max:255'],
            'shipping_address_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['nullable', 'string', 'max:100'],
            'shipping_state' => ['nullable', 'string', 'max:100'],
            'shipping_pincode' => ['nullable', 'string', 'max:10'],
            'payment_method' => ['nullable', 'string', 'in:razorpay,cash'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $sameAsBilling = filter_var($request->input('same_as_billing', true), FILTER_VALIDATE_BOOLEAN);

        // If shipping is different from billing, validate shipping address fields
        if (!$sameAsBilling) {
            $request->validate([
                'shipping_address_line1' => ['required', 'string', 'max:255'],
                'shipping_city' => ['required', 'string', 'max:100'],
                'shipping_state' => ['required', 'string', 'max:100'],
                'shipping_pincode' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            ]);
        }

        $isRazorpayEnabled = \App\Services\Site\PaymentService::isRazorpayEnabled();
        $isCodEnabled = \App\Services\Site\PaymentService::isCodEnabled();

        $paymentMethod = $request->input('payment_method', $isRazorpayEnabled ? 'razorpay' : 'cash');
        if (!in_array($paymentMethod, ['razorpay', 'cash'])) {
            $paymentMethod = $isRazorpayEnabled ? 'razorpay' : 'cash';
        }

        if ($paymentMethod === 'cash' && !$isCodEnabled) {
            throw new Exception('Cash on Delivery (COD) is currently not available. Please choose Online Payment.');
        }

        if ($paymentMethod === 'razorpay' && !$isRazorpayEnabled) {
            throw new Exception('Online Payment is currently not available. Please choose Cash on Delivery.');
        }

        $checkoutData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address_line1' => $validated['address_line1'],
            'address_line2' => $validated['address_line2'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'billing_address_line1' => $validated['address_line1'],
            'billing_address_line2' => $validated['address_line2'] ?? null,
            'billing_city' => $validated['city'],
            'billing_state' => $validated['state'],
            'billing_pincode' => $validated['pincode'],
            'shipping_address_line1' => $sameAsBilling ? $validated['address_line1'] : ($request->input('shipping_address_line1') ?: $validated['address_line1']),
            'shipping_address_line2' => $sameAsBilling ? ($validated['address_line2'] ?? null) : $request->input('shipping_address_line2'),
            'shipping_city' => $sameAsBilling ? $validated['city'] : ($request->input('shipping_city') ?: $validated['city']),
            'shipping_state' => $sameAsBilling ? $validated['state'] : ($request->input('shipping_state') ?: $validated['state']),
            'shipping_pincode' => $sameAsBilling ? $validated['pincode'] : ($request->input('shipping_pincode') ?: $validated['pincode']),
            'payment_method' => $paymentMethod,
            'notes' => $validated['notes'] ?? null,
        ];

        try {
            $user = Auth::guard('web')->user();
        $lastOrder = $user
            ? Order::where('user_id', $user->id)->latest()->first()
            : null;
            $isBuyNow = $request->boolean('buy_now');
            $cart = $isBuyNow
                ? $this->cartService->getBuyNowCart()
                : $this->cartService->getCart();

            if (!$cart || $cart->items->isEmpty()) {
                throw new Exception($isBuyNow ? 'Your Buy Now session expired. Please try again.' : 'Your cart is empty.');
            }

            // Atomic checkout & inventory deduction
            $order = $this->checkoutService->processCheckout($checkoutData, $user, $cart, $isBuyNow);

            // Handle Cash on Delivery (Cash)
            if ($paymentMethod === 'cash') {
                // SMS Notification
                try {
                    app(\App\Services\Shared\SmsService::class)->sendOrderConfirmation($order);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('SMS warning on COD order: ' . $e->getMessage());
                }

                // Admin & Customer Email Notifications (S.No 22)
                try {
                    $orderNotif = app(\App\Services\Shared\OrderNotificationService::class);
                    $orderNotif->sendAdminOrderAlert($order);
                    $orderNotif->sendCustomerOrderConfirmation($order);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Order alert email warning on COD: ' . $e->getMessage());
                }

                $thankYouUrl = route('site.checkout.thankyou', $order->order_number);

                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'is_cash' => true,
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'redirect_url' => $thankYouUrl,
                        'message' => 'Your order has been placed successfully with Cash on Delivery.',
                    ]);
                }

                return redirect()->route('site.checkout.thankyou', $order->order_number);
            }

            // Generate Razorpay Order for Online Payment
            $rzpData = $this->paymentService->createRazorpayOrder($order);

            // Update pending payment record with razorpay order id
            $order->payments()->latest()->first()?->update([
                'gateway_payment_id' => $rzpData['order_id'],
            ]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'is_cash' => false,
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'razorpay_order_id' => $rzpData['order_id'],
                    'amount' => $rzpData['amount'],
                    'currency' => $rzpData['currency'],
                    'key' => $rzpData['key'],
                    'customer' => [
                        'name' => $order->customer_name,
                        'email' => $order->customer_email,
                        'phone' => $order->customer_phone,
                    ],
                ]);
            }

            // Fallback for direct form submit without JS
            return redirect()->route('site.checkout.thankyou', $order->order_number);

        } catch (Exception $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Order Confirmation / Thank You Page.
     */
    public function thankYou(string $orderNumber): View|RedirectResponse
    {
        $order = Order::with(['items.product.images', 'statusHistory', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('site.checkout.thank-you', compact('order'));
    }

    /**
     * Order Failed Page with Retry.
     */
    public function failed(string $orderNumber): View|RedirectResponse
    {
        $order = Order::with(['items', 'payments'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('site.checkout.failed', compact('order'));
    }
}
