<?php

namespace App\Services\Shared;

use App\Models\Shared\Order;
use App\Models\Shared\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    /**
     * Apply dynamic runtime SMTP settings stored in Setting database.
     */
    public function configureDynamicSmtp(): void
    {
        $host = Setting::get('mail_host');
        $port = Setting::get('mail_port');
        $username = Setting::get('mail_username');
        $password = Setting::get('mail_password');
        $encryption = Setting::get('mail_encryption');
        $fromAddress = Setting::get('mail_from_address');
        $fromName = Setting::get('mail_from_name');

        if ($host) {
            Config::set('mail.mailers.smtp.host', $host);
        }
        if ($port) {
            Config::set('mail.mailers.smtp.port', (int) $port);
        }
        if ($username) {
            Config::set('mail.mailers.smtp.username', $username);
        }
        if ($password) {
            Config::set('mail.mailers.smtp.password', $password);
        }
        if ($encryption !== null) {
            Config::set('mail.mailers.smtp.encryption', $encryption === 'none' ? null : $encryption);
        }
        if ($fromAddress) {
            Config::set('mail.from.address', $fromAddress);
        }
        if ($fromName) {
            Config::set('mail.from.name', $fromName);
        }
    }

    /**
     * Send instant order alert to Store Admin (S.No 22).
     */
    public function sendAdminOrderAlert(Order $order): bool
    {
        $enabled = (bool) Setting::get('admin_email_alert_enabled', '1');
        if (!$enabled) {
            return false;
        }

        $adminEmail = Setting::get('admin_notification_email') 
            ?: Setting::get('email', env('MAIL_FROM_ADDRESS', 'sreekarkuvelagencies@gmail.com'));

        $this->configureDynamicSmtp();
        $order->loadMissing(['items', 'payments']);

        $subject = "🔔 New Order #{$order->order_number} Received (₹" . number_format($order->total, 2) . ") - Golden Green Leaf";

        // Try Laravel Mailer
        try {
            Mail::send('emails.admin-new-order', ['order' => $order], function ($message) use ($adminEmail, $subject) {
                $fromAddress = Config::get('mail.from.address', env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com'));
                $fromName = Config::get('mail.from.name', env('MAIL_FROM_NAME', 'Golden Green Leaf Orders'));
                $message->from($fromAddress, $fromName)
                        ->to($adminEmail)
                        ->subject($subject);
            });

            Log::info("[AdminOrderAlert] Email successfully sent to {$adminEmail} for Order #{$order->order_number}");
            return true;
        } catch (\Throwable $e) {
            Log::warning("[AdminOrderAlert] Mail::send failed: " . $e->getMessage() . ". Attempting direct socket delivery fallback.");
            
            // Direct Socket Fallback
            return $this->sendDirectSocketEmail(
                $adminEmail,
                $subject,
                view('emails.admin-new-order', ['order' => $order, 'logoInlineCid' => 'ggl_brand_logo'])->render()
            );
        }
    }

    /**
     * Send order invoice / confirmation to customer.
     */
    public function sendCustomerOrderConfirmation(Order $order): bool
    {
        $enabled = (bool) Setting::get('customer_order_email_enabled', '1');
        if (!$enabled || empty($order->customer_email)) {
            return false;
        }

        $this->configureDynamicSmtp();
        $order->loadMissing(['items', 'payments']);

        $subject = "Order Confirmed: #{$order->order_number} - Golden Green Leaf";

        try {
            Mail::send('emails.customer-order-confirmation', ['order' => $order], function ($message) use ($order, $subject) {
                $fromAddress = Config::get('mail.from.address', env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com'));
                $fromName = Config::get('mail.from.name', env('MAIL_FROM_NAME', 'Golden Green Leaf'));
                $message->from($fromAddress, $fromName)
                        ->to($order->customer_email, $order->customer_name)
                        ->subject($subject);
            });

            Log::info("[CustomerOrderEmail] Confirmation successfully sent to {$order->customer_email}");
            return true;
        } catch (\Throwable $e) {
            Log::warning("[CustomerOrderEmail] Mail::send failed: " . $e->getMessage() . ". Trying socket fallback.");
            
            return $this->sendDirectSocketEmail(
                $order->customer_email,
                $subject,
                view('emails.customer-order-confirmation', ['order' => $order, 'logoInlineCid' => 'ggl_brand_logo'])->render()
            );
        }
    }

    /**
     * Send order status update notification to customer (Confirmed, Packed, Shipped, Delivered, Cancelled).
     */
    public function sendCustomerOrderStatusUpdate(Order $order, string $newStatus, ?string $comment = null): bool
    {
        $enabled = (bool) Setting::get('customer_order_email_enabled', '1');
        if (!$enabled || empty($order->customer_email)) {
            return false;
        }

        $this->configureDynamicSmtp();
        $order->loadMissing(['items', 'payments']);

        // Determine status-specific email subject
        $subject = match ($newStatus) {
            'Packed' => "🎁 Your Order #{$order->order_number} is Packed & Ready - Golden Green Leaf",
            'Shipped' => "🚚 Your Order #{$order->order_number} has been Shipped - Golden Green Leaf",
            'Delivered' => "🎉 Your Order #{$order->order_number} has been Delivered! - Golden Green Leaf",
            'Cancelled' => "⚠️ Important: Your Order #{$order->order_number} has been Cancelled - Golden Green Leaf",
            default => "Order #{$order->order_number} Status Update: {$newStatus} - Golden Green Leaf",
        };

        try {
            Mail::send('emails.customer-order-status-update', [
                'order' => $order,
                'status' => $newStatus,
                'comment' => $comment,
            ], function ($message) use ($order, $subject) {
                $fromAddress = Config::get('mail.from.address', env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com'));
                $fromName = Config::get('mail.from.name', env('MAIL_FROM_NAME', 'Golden Green Leaf'));
                $message->from($fromAddress, $fromName)
                        ->to($order->customer_email, $order->customer_name)
                        ->subject($subject);
            });

            Log::info("[CustomerStatusEmail] Status update ({$newStatus}) sent to {$order->customer_email} for order #{$order->order_number}");
            return true;
        } catch (\Throwable $e) {
            Log::warning("[CustomerStatusEmail] Mail::send failed: " . $e->getMessage() . ". Trying socket fallback.");

            return $this->sendDirectSocketEmail(
                $order->customer_email,
                $subject,
                view('emails.customer-order-status-update', [
                    'order' => $order,
                    'status' => $newStatus,
                    'comment' => $comment,
                    'logoInlineCid' => 'ggl_brand_logo',
                ])->render()
            );
        }
    }

    /**
     * Test outgoing SMTP connection from Admin Settings panel.
     */
    public function sendTestEmail(string $recipientEmail): array
    {
        $this->configureDynamicSmtp();
        $subject = "Test Email from Golden Green Leaf Store (" . now()->format('d M Y, h:i A') . ")";
        $host = Config::get('mail.mailers.smtp.host');
        $port = Config::get('mail.mailers.smtp.port');

        try {
            Mail::send('emails.test-mail', [], function ($message) use ($recipientEmail, $subject) {
                $fromAddress = Config::get('mail.from.address', env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com'));
                $fromName = Config::get('mail.from.name', env('MAIL_FROM_NAME', 'Golden Green Leaf System'));
                $message->from($fromAddress, $fromName)
                        ->to($recipientEmail)
                        ->subject($subject);
            });

            return [
                'success' => true,
                'message' => "Test email successfully delivered to {$recipientEmail} via SMTP ({$host}:{$port})!",
            ];
        } catch (\Throwable $e) {
            Log::warning("[TestEmail] Laravel Mail failed: " . $e->getMessage() . ". Trying direct socket test.");

            $directSuccess = $this->sendDirectSocketEmail(
                $recipientEmail,
                $subject,
                view('emails.test-mail', ['logoInlineCid' => 'ggl_brand_logo'])->render()
            );

            if ($directSuccess) {
                return [
                    'success' => true,
                    'message' => "Test email delivered successfully to {$recipientEmail} via direct SMTP socket ({$host}:{$port})!",
                ];
            }

            return [
                'success' => false,
                'message' => "SMTP delivery failed: " . $e->getMessage(),
            ];
        }
    }

    /**
     * Direct Socket SMTP Delivery (Ultra-fast, bypasses local driver hangs & SSL issues).
     */
    protected function sendDirectSocketEmail(string $toEmail, string $subject, string $htmlBody): bool
    {
        try {
            $host = Config::get('mail.mailers.smtp.host') ?: env('MAIL_HOST', 'mail.doxainfoplus.com');
            $port = (int) (Config::get('mail.mailers.smtp.port') ?: env('MAIL_PORT', 465));
            $username = Config::get('mail.mailers.smtp.username') ?: env('MAIL_USERNAME');
            $password = Config::get('mail.mailers.smtp.password') ?: env('MAIL_PASSWORD');
            $from = Config::get('mail.from.address') ?: env('MAIL_FROM_ADDRESS', $username);
            $appName = Config::get('mail.from.name') ?: env('MAIL_FROM_NAME', 'Golden Green Leaf');

            $smtpServer = ($port == 465) ? "ssl://{$host}" : $host;

            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ]);

            $socket = @stream_socket_client(
                $smtpServer . ':' . $port,
                $errno,
                $errstr,
                8,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if (!$socket) {
                Log::warning("[SocketSMTP] Connection failed to {$host}:{$port} - {$errstr} ({$errno})");
                return false;
            }

            stream_set_timeout($socket, 8);

            $read = function () use ($socket) {
                $response = '';
                while ($line = fgets($socket, 512)) {
                    $response .= $line;
                    if (substr($line, 3, 1) == ' ') break;
                }
                return $response;
            };

            $send = function ($cmd) use ($socket, $read) {
                fputs($socket, $cmd . "\r\n");
                return $read();
            };

            $read(); // banner
            $send("EHLO " . gethostname());
            $send("AUTH LOGIN");
            $send(base64_encode($username));
            $send(base64_encode($password));
            $send("MAIL FROM: <{$from}>");
            $send("RCPT TO: <{$toEmail}>");
            $send("DATA");

            $logoPath = public_path('assets/logo/ggl-logo.png');
            if (!file_exists($logoPath)) {
                $logoPath = public_path('images/brand/ggl-logo.png');
            }
            $hasLogo = file_exists($logoPath);
            $logoCid = 'ggl_brand_logo';

            $boundaryRelated = "----=_Rel_" . md5(uniqid('rel_', true));
            $boundaryAlt = "----=_Alt_" . md5(uniqid('alt_', true));

            if ($hasLogo) {
                $logoBase64 = chunk_split(base64_encode(file_get_contents($logoPath)));
                $msg = "From: =?UTF-8?B?" . base64_encode($appName) . "?= <{$from}>\r\n" .
                    "To: <{$toEmail}>\r\n" .
                    "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n" .
                    "Date: " . date("r") . "\r\n" .
                    "MIME-Version: 1.0\r\n" .
                    "Content-Type: multipart/related; boundary=\"{$boundaryRelated}\"\r\n\r\n" .
                    "--{$boundaryRelated}\r\n" .
                    "Content-Type: multipart/alternative; boundary=\"{$boundaryAlt}\"\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/plain; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    strip_tags($htmlBody) . "\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/html; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    $htmlBody . "\r\n\r\n" .
                    "--{$boundaryAlt}--\r\n\r\n" .
                    "--{$boundaryRelated}\r\n" .
                    "Content-Type: image/png; name=\"ggl-logo.png\"\r\n" .
                    "Content-Transfer-Encoding: base64\r\n" .
                    "Content-ID: <{$logoCid}>\r\n" .
                    "Content-Disposition: inline; filename=\"ggl-logo.png\"\r\n\r\n" .
                    $logoBase64 . "\r\n\r\n" .
                    "--{$boundaryRelated}--\r\n" .
                    ".";
            } else {
                $msg = "From: =?UTF-8?B?" . base64_encode($appName) . "?= <{$from}>\r\n" .
                    "To: <{$toEmail}>\r\n" .
                    "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n" .
                    "Date: " . date("r") . "\r\n" .
                    "MIME-Version: 1.0\r\n" .
                    "Content-Type: multipart/alternative; boundary=\"{$boundaryAlt}\"\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/plain; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    strip_tags($htmlBody) . "\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/html; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    $htmlBody . "\r\n\r\n" .
                    "--{$boundaryAlt}--\r\n" .
                    ".";
            }

            $res = $send($msg);
            $send("QUIT");
            fclose($socket);

            return str_contains($res, '250');
        } catch (\Throwable $e) {
            Log::warning("[SocketSMTP] Exception: " . $e->getMessage());
            return false;
        }
    }
}
