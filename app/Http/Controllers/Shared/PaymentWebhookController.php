<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\Payment;
use App\Services\Shared\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    protected SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Handle incoming Razorpay Webhook.
     */
    public function handleRazorpay(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret = env('RAZORPAY_WEBHOOK_SECRET');

        // Verify webhook signature if secret is configured
        if (!empty($secret) && !empty($signature)) {
            $expectedSignature = hash_hmac('sha256', $payload, $secret);
            if (!hash_equals($expectedSignature, $signature)) {
                Log::warning('Razorpay webhook signature verification failed.');
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        }

        $data = $request->json()->all();
        $event = $data['event'] ?? null;

        Log::info("Razorpay Webhook Received: {$event}");

        if ($event === 'payment.captured' || $event === 'order.paid') {
            $paymentEntity = $data['payload']['payment']['entity'] ?? [];
            $rzpOrderId = $paymentEntity['order_id'] ?? null;
            $rzpPaymentId = $paymentEntity['id'] ?? null;

            if ($rzpOrderId) {
                $payment = Payment::where('gateway_payment_id', $rzpOrderId)
                    ->orWhere('gateway_payment_id', $rzpPaymentId)
                    ->first();

                if ($payment && $payment->status !== 'paid') {
                    $payment->update([
                        'status' => 'paid',
                        'gateway_payment_id' => $rzpPaymentId,
                        'payment_response' => $data,
                    ]);

                    $order = $payment->order;
                    if ($order && $order->status !== 'Delivered' && $order->status !== 'Shipped') {
                        $order->update(['status' => 'Confirmed']);
                        $this->smsService->sendOrderConfirmation($order);
                    }
                }
            }
        } elseif ($event === 'payment.failed') {
            $paymentEntity = $data['payload']['payment']['entity'] ?? [];
            $rzpOrderId = $paymentEntity['order_id'] ?? null;

            if ($rzpOrderId) {
                $payment = Payment::where('gateway_payment_id', $rzpOrderId)->first();
                if ($payment && $payment->status !== 'paid') {
                    $payment->update([
                        'status' => 'failed',
                        'payment_response' => $data,
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
