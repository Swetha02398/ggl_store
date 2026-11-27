<?php

namespace App\Services\Shared;

use App\Models\Shared\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $provider;
    protected ?string $apiKey;
    protected ?string $senderId;
    protected ?string $dltTemplateId;

    public function __construct()
    {
        $this->provider = env('SMS_PROVIDER', 'log');
        $this->apiKey = env('SMS_API_KEY');
        $this->senderId = env('SMS_SENDER_ID', 'GGLIND');
        $this->dltTemplateId = env('SMS_DLT_TE_ID');
    }

    /**
     * Send order confirmation SMS safely (never throws uncaught exception to caller).
     */
    public function sendOrderConfirmation(Order $order): bool
    {
        $phone = preg_replace('/[^0-9]/', '', $order->customer_phone);
        if (strlen($phone) > 10 && str_starts_with($phone, '91')) {
            $phone = substr($phone, 2);
        }

        $message = "Dear {$order->customer_name}, your Golden Green Leaf order #{$order->order_number} for ₹{$order->total} is confirmed! We are preparing your pure natural harvest. Track in your account. - GGL";

        return $this->send($phone, $message, $this->dltTemplateId);
    }

    /**
     * Provider-agnostic SMS dispatch with Log driver fallback.
     */
    public function send(string $phone, string $message, ?string $templateId = null): bool
    {
        try {
            if ($this->provider === 'log' || empty($this->apiKey)) {
                Log::channel('single')->info("[SMS-LOG-DRIVER] To: +91{$phone} | Template: {$templateId} | Message: {$message}");
                return true;
            }

            // Generic HTTP API Driver
            $response = Http::timeout(5)->post("https://api.sms-gateway-provider.com/v1/send", [
                'api_key' => $this->apiKey,
                'sender' => $this->senderId,
                'to' => $phone,
                'message' => $message,
                'template_id' => $templateId,
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            // Failures must not break the order flow
            Log::warning("SMS delivery failed to {$phone}: " . $e->getMessage());
            return false;
        }
    }
}
