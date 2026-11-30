<?php

namespace App\Services\Shared;

use App\Models\Shared\Order;
use App\Models\Shared\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected bool $enabled;
    protected string $provider;
    protected ?string $apiKey;
    protected ?string $senderId;
    protected ?string $dltOrderConfirm;
    protected ?string $dltOrderShipped;
    protected ?string $dltOrderDelivered;
    protected string $language;

    public function __construct()
    {
        $this->enabled = (bool) Setting::get('sms_enabled', env('SMS_ENABLED', '1'));
        $this->provider = Setting::get('sms_provider', env('SMS_PROVIDER', 'log'));
        $this->apiKey = Setting::get('sms_api_key', env('SMS_API_KEY', ''));
        $this->senderId = Setting::get('sms_sender_id', env('SMS_SENDER_ID', 'GGLIND')) ?: 'GGLIND';
        $this->dltOrderConfirm = Setting::get('sms_dlt_order_confirm', env('SMS_DLT_TE_ID', ''));
        $this->dltOrderShipped = Setting::get('sms_dlt_order_shipped', env('SMS_DLT_SHIPPED_ID', ''));
        $this->dltOrderDelivered = Setting::get('sms_dlt_order_delivered', env('SMS_DLT_DELIVERED_ID', ''));
        $this->language = Setting::get('sms_language', 'en'); // 'en', 'ta', 'both'
    }

    /**
     * Sanitize phone number to standard 10-digit Indian mobile.
     */
    protected function cleanPhone(string $rawPhone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (strlen($phone) > 10 && str_starts_with($phone, '91')) {
            $phone = substr($phone, 2);
        }
        return substr($phone, -10);
    }

    /**
     * Send order confirmation SMS (S.No 20).
     */
    public function sendOrderConfirmation(Order $order): bool
    {
        if (!$this->enabled) {
            return false;
        }

        $phone = $this->cleanPhone($order->customer_phone);
        $orderNum = $order->order_number;
        $amount = number_format($order->total, 2);
        $customerName = strtok($order->customer_name, ' ') ?: $order->customer_name;

        if ($this->language === 'ta') {
            $message = Setting::get('sms_template_order_confirm_ta') 
                ?: "அன்புள்ள {$customerName}, உங்கள் Golden Green Leaf ஆர்டர் #{$orderNum} (ரூ.{$amount}) வெற்றிகரமாகப் பெறப்பட்டது! இயற்கை விளைபொருட்கள் விரைவில் அனுப்பி வைக்கப்படும். - GGL";
        } elseif ($this->language === 'both') {
            $message = "Dear {$customerName}, Golden Green Leaf order #{$orderNum} for Rs.{$amount} is confirmed! உங்கள் ஆர்டர் உறுதியானது. நன்றி! - GGL";
        } else {
            $message = Setting::get('sms_template_order_confirm')
                ?: "Dear {$customerName}, your Golden Green Leaf order #{$orderNum} for Rs.{$amount} is confirmed! We are preparing your pure natural harvest. - GGL";
        }

        return $this->send($phone, $message, $this->dltOrderConfirm);
    }

    /**
     * Send order shipped SMS with courier & tracking details (S.No 21).
     */
    public function sendOrderShipped(Order $order, ?string $trackingNumber = null, ?string $courier = null): bool
    {
        if (!$this->enabled) {
            return false;
        }

        $phone = $this->cleanPhone($order->customer_phone);
        $orderNum = $order->order_number;
        $customerName = strtok($order->customer_name, ' ') ?: $order->customer_name;
        $courierName = $courier ?: 'Standard Courier';
        $tracking = $trackingNumber ?: 'Updated in portal';

        if ($this->language === 'ta') {
            $message = Setting::get('sms_template_order_shipped_ta')
                ?: "அன்புள்ள {$customerName}, உங்கள் Golden Green Leaf ஆர்டர் #{$orderNum} அனுப்பப்பட்டுவிட்டது ({$courierName} - {$tracking}). விரைவில் டெலிவரி செய்யப்படும். - GGL";
        } elseif ($this->language === 'both') {
            $message = "Dear {$customerName}, GGL order #{$orderNum} is SHIPPED via {$courierName} (Track: {$tracking}). உங்கள் பார்சல் அனுப்பப்பட்டது! - GGL";
        } else {
            $message = Setting::get('sms_template_order_shipped')
                ?: "Dear {$customerName}, your Golden Green Leaf order #{$orderNum} has been SHIPPED via {$courierName}. Tracking: {$tracking}. Delivered soon! - GGL";
        }

        return $this->send($phone, $message, $this->dltOrderShipped);
    }

    /**
     * Send order delivered SMS (S.No 21).
     */
    public function sendOrderDelivered(Order $order): bool
    {
        if (!$this->enabled) {
            return false;
        }

        $phone = $this->cleanPhone($order->customer_phone);
        $orderNum = $order->order_number;
        $customerName = strtok($order->customer_name, ' ') ?: $order->customer_name;

        if ($this->language === 'ta') {
            $message = Setting::get('sms_template_order_delivered_ta')
                ?: "அன்புள்ள {$customerName}, உங்கள் Golden Green Leaf ஆர்டர் #{$orderNum} டெலிவரி செய்யப்பட்டது! இயற்கை விளைபொருட்களைத் தேர்ந்தெடுத்தமைக்கு நன்றி. - GGL";
        } elseif ($this->language === 'both') {
            $message = "Dear {$customerName}, GGL order #{$orderNum} is DELIVERED! தூய இயற்கை விளைபொருட்களைத் தேர்ந்தெடுத்தமைக்கு நன்றி! - GGL";
        } else {
            $message = Setting::get('sms_template_order_delivered')
                ?: "Dear {$customerName}, your Golden Green Leaf order #{$orderNum} has been DELIVERED! Thank you for choosing pure natural harvest. Visit again: gglproducts.com - GGL";
        }

        return $this->send($phone, $message, $this->dltOrderDelivered);
    }

    /**
     * Direct SMS dispatch with multi-provider integration.
     */
    public function send(string $phone, string $message, ?string $templateId = null): bool
    {
        $phone = $this->cleanPhone($phone);
        if (strlen($phone) !== 10) {
            Log::warning("[SMS] Invalid 10-digit Indian phone number: '{$phone}'");
            return false;
        }

        try {
            // Driver: Log
            if ($this->provider === 'log' || empty($this->apiKey)) {
                Log::channel('single')->info("[SMS-LOG-DRIVER] Provider: {$this->provider} | To: +91{$phone} | Sender: {$this->senderId} | Template: {$templateId} | Message: {$message}");
                return true;
            }

            // Driver: Fast2SMS (DLT Route)
            if ($this->provider === 'fast2sms') {
                $response = Http::withHeaders([
                    'authorization' => $this->apiKey,
                ])->timeout(8)->post('https://www.fast2sms.com/dev/bulkV2', [
                    'route' => 'dlt',
                    'sender_id' => $this->senderId,
                    'message' => $templateId, // Template ID in Fast2SMS
                    'variables_values' => urlencode($message),
                    'flash' => 0,
                    'numbers' => $phone,
                ]);

                if ($response->successful()) {
                    return true;
                }
                Log::warning("[SMS-Fast2SMS] Failed: " . $response->body());
                return false;
            }

            // Driver: MSG91 Flow
            if ($this->provider === 'msg91') {
                $response = Http::withHeaders([
                    'authkey' => $this->apiKey,
                    'content-type' => 'application/json',
                ])->timeout(8)->post('https://api.msg91.com/api/v5/flow/', [
                    'template_id' => $templateId,
                    'short_url' => '1',
                    'recipients' => [
                        [
                            'mobiles' => '91' . $phone,
                            'message' => $message,
                        ],
                    ],
                ]);

                if ($response->successful()) {
                    return true;
                }
                Log::warning("[SMS-MSG91] Failed: " . $response->body());
                return false;
            }

            // Driver: Textlocal
            if ($this->provider === 'textlocal') {
                $response = Http::asForm()->timeout(8)->post('https://api.textlocal.in/send/', [
                    'apikey' => $this->apiKey,
                    'numbers' => '91' . $phone,
                    'message' => rawurlencode($message),
                    'sender' => $this->senderId,
                    'test' => 'false',
                ]);

                if ($response->successful()) {
                    $json = $response->json();
                    if (($json['status'] ?? '') === 'success') {
                        return true;
                    }
                }
                Log::warning("[SMS-Textlocal] Failed: " . $response->body());
                return false;
            }

            // Driver: Generic HTTP Provider
            $response = Http::timeout(8)->post("https://api.sms-gateway-provider.com/v1/send", [
                'api_key' => $this->apiKey,
                'sender' => $this->senderId,
                'to' => '91' . $phone,
                'message' => $message,
                'template_id' => $templateId,
            ]);

            return $response->successful();

        } catch (\Throwable $e) {
            // Failures must never crash caller
            Log::warning("SMS delivery failed to +91{$phone}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send test SMS to verify provider credentials from Admin Settings.
     */
    public function sendTestSms(string $phone, string $customMessage = ''): array
    {
        $phone = $this->cleanPhone($phone);
        if (strlen($phone) !== 10) {
            return [
                'success' => false,
                'message' => 'Please provide a valid 10-digit Indian phone number.',
            ];
        }

        $testMsg = !empty($customMessage) 
            ? $customMessage 
            : "Golden Green Leaf Test SMS: Configuration verified successfully at " . now()->format('d M Y, h:i A') . ". Provider: {$this->provider}.";

        $success = $this->send($phone, $testMsg, $this->dltOrderConfirm);

        return [
            'success' => $success,
            'provider' => $this->provider,
            'phone' => '+91' . $phone,
            'message' => $success 
                ? "Test SMS dispatched successfully via {$this->provider} driver to +91{$phone}."
                : "Failed to dispatch SMS via {$this->provider}. Check API Key / Sender ID / DLT Template in logs.",
        ];
    }
}
