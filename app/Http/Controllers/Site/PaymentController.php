<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\Payment;
use App\Services\Shared\SmsService;
use App\Services\Site\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    protected SmsService $smsService;

    public function __construct(PaymentService $paymentService, SmsService $smsService)
    {
        $this->paymentService = $paymentService;
        $this->smsService = $smsService;
    }

    /**
     * Verify Razorpay Payment Callback.
     */
    public function verify(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'order_number' => ['required', 'string'],
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['nullable', 'string'],
        ]);

        $orderNumber = $request->input('order_number');
        $rzpOrderId = $request->input('razorpay_order_id');
        $rzpPaymentId = $request->input('razorpay_payment_id');
        $signature = $request->input('razorpay_signature', '');

        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $payment = $order->payments()->latest()->first();

        $isValid = $this->paymentService->verifyRazorpaySignature($rzpOrderId, $rzpPaymentId, $signature);

        if ($isValid) {
            // Update Payment Status
            if ($payment) {
                $payment->update([
                    'gateway_payment_id' => $rzpPaymentId,
                    'status' => 'paid',
                    'payment_response' => [
                        'razorpay_order_id' => $rzpOrderId,
                        'razorpay_payment_id' => $rzpPaymentId,
                        'verified_at' => now()->toIso8601String(),
                    ],
                ]);
            }

            // Ensure order status is Confirmed
            if ($order->status !== 'Delivered' && $order->status !== 'Shipped' && $order->status !== 'Packed') {
                $order->update(['status' => 'Confirmed']);
            }

            // Send Confirmation SMS safely
            $this->smsService->sendOrderConfirmation($order);

            // Send Admin & Customer Email Notifications (S.No 22)
            try {
                $orderNotif = app(\App\Services\Shared\OrderNotificationService::class);
                $orderNotif->sendAdminOrderAlert($order);
                $orderNotif->sendCustomerOrderConfirmation($order);
            } catch (\Throwable $e) {
                Log::warning("Order email notifications failed for order {$orderNumber}: " . $e->getMessage());
            }

            $thankYouUrl = route('site.checkout.thankyou', $order->order_number);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'redirect_url' => $thankYouUrl,
                ]);
            }

            return redirect()->to($thankYouUrl);
        }

        // Payment Verification Failed
        Log::warning("Payment signature verification failed for order {$orderNumber}.");

        if ($payment) {
            $payment->update(['status' => 'failed']);
        }

        $failedUrl = route('site.checkout.failed', $order->order_number);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification could not be confirmed.',
                'redirect_url' => $failedUrl,
            ], 400);
        }

        return redirect()->to($failedUrl)->with('error', 'Payment verification failed. Please try again.');
    }

    /**
     * Retry payment on an existing order.
     */
    public function retry(string $orderNumber): JsonResponse|RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        $rzpData = $this->paymentService->createRazorpayOrder($order);

        // Record a new pending payment attempt
        Payment::create([
            'order_id' => $order->id,
            'payment_gateway' => 'razorpay',
            'gateway_payment_id' => $rzpData['order_id'],
            'amount' => $order->total,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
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
}
