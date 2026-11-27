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
    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('site.cart.index')->with('info', 'Your cart is empty. Please add items before checking out.');
        }

        $user = Auth::guard('web')->user();

        // Check if guest checkout is allowed
        if (!$user) {
            $guestAllowed = (bool) Setting::get('guest_checkout', '1');
            if (!$guestAllowed) {
                return redirect()->route('site.login')->with('info', 'Please sign in to complete your checkout.');
            }
        }

        return view('site.checkout.index', compact('cart', 'user'));
    }

    /**
     * Process Checkout Form & Generate Razorpay Order.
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
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $user = Auth::guard('web')->user();
            $cart = $this->cartService->getCart();

            // Atomic checkout & inventory deduction
            $order = $this->checkoutService->processCheckout($validated, $user, $cart);

            // Generate Razorpay Order
            $rzpData = $this->paymentService->createRazorpayOrder($order);

            // Update pending payment record with razorpay order id
            $order->payments()->latest()->first()?->update([
                'gateway_payment_id' => $rzpData['order_id'],
            ]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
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
