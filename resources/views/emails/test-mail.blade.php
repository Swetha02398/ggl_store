@php
    $logoPath = public_path('assets/logo/ggl-logo.png');
    if (!file_exists($logoPath)) {
        $logoPath = public_path('images/brand/ggl-logo.png');
    }
    $logoSrc = '';
    if (isset($message) && is_object($message) && method_exists($message, 'embed') && file_exists($logoPath)) {
        $logoSrc = $message->embed($logoPath);
    } elseif (isset($logoInlineCid)) {
        $logoSrc = 'cid:' . $logoInlineCid;
    } elseif (file_exists($logoPath)) {
        $logoSrc = asset('assets/logo/ggl-logo.png');
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMTP Configuration Test - Golden Green Leaf</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F7F4; color: #292D27;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F4F7F4; padding: 35px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 540px; background-color: #FFFFFF; border-radius: 18px; border: 1px solid #E2EADA; overflow: hidden; box-shadow: 0 10px 30px rgba(23, 77, 53, 0.08);" cellspacing="0" cellpadding="0" border="0">
                    
                    <!-- Top Gold Accent Stripe -->
                    <tr>
                        <td style="background: linear-gradient(90deg, #174D35 0%, #D4AF37 50%, #174D35 100%); height: 6px;"></td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td style="padding: 30px 30px 20px 30px; text-align: center; background: linear-gradient(180deg, #FAFCF9 0%, #FFFFFF 100%); border-bottom: 1px solid #EEF3EB;">
                            @if(!empty($logoSrc))
                            <div style="margin-bottom: 14px;">
                                <img src="{{ $logoSrc }}" alt="Golden Green Leaf Logo" style="height: 64px; width: auto; max-width: 130px; display: inline-block; object-fit: contain;">
                            </div>
                            @endif
                            <div style="display: inline-block; padding: 4px 14px; border-radius: 20px; background: #EEF5ED; border: 1px solid #C8A858; margin-bottom: 8px;">
                                <span style="color: #174D35; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Diagnostic Dispatch</span>
                            </div>
                            <h1 style="color: #174D35; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: 0.5px;">
                                Golden Green Leaf
                            </h1>
                            <p style="color: #657766; font-size: 12px; margin: 4px 0 0 0;">
                                Store Administration &bull; Pudukkottai, Tamil Nadu
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 26px 30px;">
                            <div style="background-color: #F5FAF4; border: 1px solid #C8E6C9; border-radius: 10px; padding: 14px 16px; margin-bottom: 20px;">
                                <h2 style="color: #174D35; margin: 0 0 6px 0; font-size: 16px; font-weight: 700;">
                                    ✅ SMTP Outgoing Dispatch Successful
                                </h2>
                                <p style="font-size: 13px; line-height: 1.5; color: #2B6E4F; margin: 0;">
                                    Your outgoing email transport for <strong>Golden Green Leaf</strong> is configured properly and active. Real-time order alerts and customer notifications are ready.
                                </p>
                            </div>

                            <!-- Diagnostic Info -->
                            <div style="background: #F8FAF7; padding: 14px 16px; border-radius: 10px; font-size: 12px; font-family: 'Courier New', Courier, monospace; border: 1px solid #E2EADA; line-height: 1.8; color: #374151;">
                                <strong style="color: #174D35; font-family: sans-serif;">System Connection Metrics:</strong><br>
                                &bull; Dispatched At: {{ now()->format('d M Y, h:i:s A') }}<br>
                                &bull; Server Host: {{ config('mail.mailers.smtp.host') }}<br>
                                &bull; Server Port: {{ config('mail.mailers.smtp.port') }}<br>
                                &bull; Encryption: {{ config('mail.mailers.smtp.encryption') ?: 'none' }}
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F2F6F1; padding: 20px 30px; text-align: center; border-top: 1px solid #E2EADA; font-size: 11px; color: #647466; line-height: 1.6;">
                            <p style="margin: 0 0 4px 0; font-weight: 700; color: #174D35; font-size: 12px;">
                                Golden Green Leaf (GGL) &bull; Sree Karkuvel Agencies
                            </p>
                            <p style="margin: 0 0 6px 0;">
                                63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
                            </p>
                            <div style="border-top: 1px solid #E0E8DC; padding-top: 8px; color: #8FA291; font-size: 10.5px;">
                                &copy; {{ date('Y') }} Golden Green Leaf. All rights reserved.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
