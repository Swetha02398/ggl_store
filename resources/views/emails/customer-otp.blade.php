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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP - Golden Green Leaf</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #F4F7F4; padding: 35px 15px; margin: 0; color: #2D3748;">
    <div style="max-width: 540px; margin: 0 auto; background-color: #FFFFFF; border-radius: 18px; border: 1px solid #E2EADA; overflow: hidden; box-shadow: 0 10px 30px rgba(23, 77, 53, 0.08);">
        
        <!-- Top Green & Gold Brand Header Accent Bar -->
        <div style="background: linear-gradient(90deg, #174D35 0%, #C8A858 50%, #174D35 100%); height: 6px;"></div>

        <!-- Header Content -->
        <div style="text-align: center; padding: 32px 30px 20px 30px; background: linear-gradient(180deg, #FAFCF9 0%, #FFFFFF 100%); border-bottom: 1px solid #EEF3EB;">
            @if(!empty($logoSrc))
            <div style="margin-bottom: 14px;">
                <img src="{{ $logoSrc }}" alt="Golden Green Leaf Logo" style="height: 72px; width: auto; max-width: 140px; display: inline-block; object-fit: contain; vertical-align: middle;">
            </div>
            @endif
            
            <div style="display: inline-block; padding: 4px 14px; border-radius: 20px; background: #EEF5ED; border: 1px solid #C8A858; margin-bottom: 10px;">
                <span style="color: #174D35; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Password Verification</span>
            </div>
            
            <h1 style="color: #174D35; margin: 0; font-size: 24px; font-weight: 800; letter-spacing: 0.5px;">
                Golden Green Leaf
            </h1>
            <p style="color: #657766; font-size: 12px; margin: 5px 0 0 0; font-weight: 500;">
                Pure Nature &amp; Tradition &bull; Pudukkottai, Tamil Nadu
            </p>
        </div>

        <!-- Body Content -->
        <div style="padding: 28px 30px 24px 30px;">
            <!-- Greeting -->
            <div style="margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #4A5568;">
                <p style="margin: 0 0 10px 0; font-weight: 600; color: #174D35;">Hello,</p>
                <p style="margin: 0;">
                    We received a request to reset your password for your registered account (<strong>{{ $email }}</strong>). Use the verification code below to proceed:
                </p>
            </div>

            <!-- OTP Highlight Card -->
            <div style="background: linear-gradient(180deg, #F5FAF4 0%, #EEF6ED 100%); border-radius: 14px; padding: 22px 18px; text-align: center; margin: 24px 0; border: 2px dashed #174D35;">
                <div style="color: #174D35; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; margin-bottom: 8px;">
                    Your One-Time Verification Code (OTP)
                </div>
                <div style="font-size: 40px; font-weight: 800; letter-spacing: 9px; color: #C8A858; font-family: 'Courier New', Courier, monospace; padding: 4px 0; text-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    {{ $otp }}
                </div>
                <div style="color: #556B59; font-size: 12px; margin-top: 8px; font-weight: 500;">
                    ⏱ Valid for <strong>10 minutes</strong>. Do not share this code with anyone.
                </div>
            </div>

            <!-- Security Notice Box -->
            <div style="background-color: #FFFDF5; border-left: 4px solid #C8A858; border-radius: 8px; padding: 12px 16px; margin-bottom: 22px; font-size: 12px; line-height: 1.5; color: #7B5E1E; border-top: 1px solid #F6ECD5; border-right: 1px solid #F6ECD5; border-bottom: 1px solid #F6ECD5;">
                <strong>Security Notice:</strong> If you did not request this password reset, please disregard this email. Your current password remains completely secure.
            </div>

            <!-- Customer Care Helpline -->
            <div style="background-color: #F8FAF7; border-radius: 8px; padding: 12px 14px; text-align: center; font-size: 12px; color: #526052; border: 1px solid #E6ECE2;">
                📞 Need help? Contact customer support at <strong style="color: #174D35;">+91 8089881225</strong> or reply to <strong style="color: #174D35;">support@gglproducts.com</strong>
            </div>
        </div>

        <!-- Footer -->
        <div style="background-color: #F2F6F1; border-top: 1px solid #E2EADA; padding: 22px 28px; text-align: center; color: #647466; font-size: 11px; line-height: 1.6;">
            <p style="margin: 0 0 6px 0; font-weight: 700; color: #174D35; font-size: 12px;">
                Golden Green Leaf &bull; Sree Karkuvel Agencies
            </p>
            <p style="margin: 0 0 6px 0;">
                63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
            </p>
            <p style="margin: 0 0 10px 0; color: #819483;">
                Authentic Farm Harvests of Tamil Nadu &bull; தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்
            </p>
            <div style="border-top: 1px solid #E0E8DC; padding-top: 10px; color: #8FA291; font-size: 10.5px;">
                &copy; {{ date('Y') }} Golden Green Leaf. All rights reserved.
            </div>
        </div>

    </div>
</body>
</html>
