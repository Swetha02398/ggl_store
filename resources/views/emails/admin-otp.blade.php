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
    <title>Admin Security Verification Code - Golden Green Leaf</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #070B08; padding: 35px 15px; margin: 0; color: #E2E8F0;">
    <div style="max-width: 540px; margin: 0 auto; background-color: #111A14; border-radius: 18px; border: 1px solid rgba(200, 168, 88, 0.45); overflow: hidden; box-shadow: 0 12px 40px rgba(0, 0, 0, 0.7);">
        
        <!-- Top Gold Accent Bar -->
        <div style="background: linear-gradient(90deg, #174D35 0%, #D4AF37 50%, #174D35 100%); height: 6px;"></div>

        <!-- Header Content -->
        <div style="text-align: center; padding: 32px 30px 22px 30px; background: linear-gradient(180deg, #16241C 0%, #111A14 100%); border-bottom: 1px solid rgba(200, 168, 88, 0.2);">
            @if(!empty($logoSrc))
            <div style="display: inline-block; background: #FFFFFF; padding: 6px 14px; border-radius: 12px; border: 1.5px solid #C8A858; box-shadow: 0 4px 14px rgba(0,0,0,0.3); margin-bottom: 14px;">
                <img src="{{ $logoSrc }}" alt="Golden Green Leaf Logo" style="height: 60px; width: auto; max-width: 130px; display: block; object-fit: contain;">
            </div>
            @endif
            
            <div>
                <div style="display: inline-block; padding: 4px 14px; border-radius: 20px; background: rgba(200, 168, 88, 0.15); border: 1px solid rgba(200, 168, 88, 0.4); margin-bottom: 10px;">
                    <span style="color: #F0D58C; font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">Security Alert &bull; Critical</span>
                </div>
            </div>
            
            <h1 style="color: #F7FAFC; margin: 0; font-size: 22px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                GGL™ Control Center
            </h1>
            <p style="color: #94A3B8; font-size: 12px; margin: 5px 0 0 0; font-weight: 500;">
                Administrator Password Recovery Protocol
            </p>
        </div>

        <!-- Body Content -->
        <div style="padding: 28px 30px 24px 30px;">
            <!-- Greeting -->
            <div style="margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #CBD5E1;">
                <p style="margin: 0 0 10px 0; font-weight: 600; color: #F0D58C;">Hello Administrator,</p>
                <p style="margin: 0;">
                    A password reset request was initiated for your GGL Control Center administrative account (<strong>{{ $email }}</strong>).
                </p>
            </div>

            <!-- OTP Highlight Card -->
            <div style="background: linear-gradient(135deg, rgba(200, 168, 88, 0.12) 0%, rgba(23, 77, 53, 0.3) 100%); border-radius: 14px; padding: 22px 18px; text-align: center; margin: 26px 0; border: 1px solid rgba(200, 168, 88, 0.5); box-shadow: inset 0 0 20px rgba(200, 168, 88, 0.05);">
                <div style="color: #C8A858; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; margin-bottom: 8px;">
                    Your One-Time Verification Code (OTP)
                </div>
                <div style="font-size: 40px; font-weight: 800; letter-spacing: 10px; color: #F5DE9C; font-family: 'Courier New', Courier, monospace; padding: 4px 0; text-shadow: 0 0 12px rgba(200, 168, 88, 0.3);">
                    {{ $otp }}
                </div>
                <div style="color: #94A3B8; font-size: 12px; margin-top: 8px;">
                    ⏰ Valid for <strong>10 minutes</strong>. Strictly confidential. Never share this code.
                </div>
            </div>

            <!-- Security Warning -->
            <div style="background-color: rgba(239, 68, 68, 0.1); border-left: 4px solid #EF4444; border-radius: 8px; padding: 12px 16px; margin-bottom: 22px; font-size: 12px; line-height: 1.5; color: #FCA5A5; border-top: 1px solid rgba(239, 68, 68, 0.2); border-right: 1px solid rgba(239, 68, 68, 0.2); border-bottom: 1px solid rgba(239, 68, 68, 0.2);">
                <strong>Security Notice:</strong> If you did not initiate this recovery protocol, someone may be attempting to access the store administration panel. Please review your server logs and alert the technical team immediately.
            </div>

            <p style="color: #64748B; font-size: 12px; line-height: 1.5; margin: 0; text-align: center;">
                This is an automated system dispatch from Golden Green Leaf Administrative Infrastructure.
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #0B120E; border-top: 1px solid rgba(200, 168, 88, 0.2); padding: 22px 28px; text-align: center; color: #64748B; font-size: 11px; line-height: 1.6;">
            <p style="margin: 0 0 5px 0; font-weight: 700; color: #C8A858; font-size: 12px;">
                Golden Green Leaf (GGL™) &bull; Store Administration Hub
            </p>
            <p style="margin: 0 0 6px 0;">
                Sree Karkuvel Agencies, 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001
            </p>
            <div style="border-top: 1px solid rgba(255, 255, 255, 0.06); padding-top: 10px; color: #475569; font-size: 10.5px;">
                &copy; {{ date('Y') }} Golden Green Leaf. All rights reserved.
            </div>
        </div>

    </div>
</body>
</html>
