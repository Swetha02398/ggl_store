<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Security Verification Code - Golden Green Leaf</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #08090a; padding: 30px 15px; margin: 0; color: #e2e8f0;">
    <div style="max-width: 520px; margin: 0 auto; background-color: #121417; border-radius: 16px; padding: 36px 30px; border: 1px solid rgba(200, 168, 88, 0.35); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 28px;">
            <div style="display: inline-block; padding: 6px 16px; border-radius: 20px; background: rgba(200, 168, 88, 0.12); border: 1px solid rgba(200, 168, 88, 0.3); margin-bottom: 12px;">
                <span style="color: #c8a858; font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">Security Alert</span>
            </div>
            <h1 style="color: #f7fafc; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                GGL™ Control Center
            </h1>
            <p style="color: #94a3b8; font-size: 13px; margin: 6px 0 0 0;">
                Administrator Password Recovery Protocol
            </p>
        </div>

        <!-- Greeting -->
        <div style="margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #cbd5e1;">
            <p style="margin: 0 0 10px 0;">Hello Administrator,</p>
            <p style="margin: 0;">
                A password reset request was initiated for your GGL Control Center administrative account (<strong>{{ $email }}</strong>).
            </p>
        </div>

        <!-- OTP Box -->
        <div style="background: linear-gradient(135deg, rgba(200, 168, 88, 0.08) 0%, rgba(34, 197, 94, 0.05) 100%); border-radius: 12px; padding: 24px; text-align: center; margin: 26px 0; border: 1px solid rgba(200, 168, 88, 0.4);">
            <div style="color: #c8a858; font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 600; margin-bottom: 8px;">
                Your One-Time Verification Code (OTP)
            </div>
            <div style="font-size: 38px; font-weight: 800; letter-spacing: 10px; color: #f0d58c; font-family: 'Courier New', Courier, monospace; padding: 6px 0;">
                {{ $otp }}
            </div>
            <div style="color: #94a3b8; font-size: 12px; margin-top: 8px;">
                ⏰ Valid for <strong>10 minutes</strong>. Never share this code.
            </div>
        </div>

        <!-- Security Advice -->
        <div style="background-color: rgba(239, 68, 68, 0.08); border-left: 3px solid #ef4444; border-radius: 6px; padding: 12px 14px; margin-bottom: 24px; font-size: 12px; line-height: 1.5; color: #fca5a5;">
            <strong>Security Notice:</strong> If you did not request this password recovery, someone may be attempting to access your account. Please notify the security team immediately and ensure your primary email credentials are secure.
        </div>

        <p style="color: #64748b; font-size: 12px; line-height: 1.5; margin: 0 0 20px 0; text-align: center;">
            This is an automated system dispatch from Golden Green Leaf Administrative Infrastructure.
        </p>

        <!-- Footer -->
        <div style="border-top: 1px solid rgba(200, 168, 88, 0.2); padding-top: 18px; text-align: center; color: #64748b; font-size: 11px;">
            &copy; {{ date('Y') }} Golden Green Leaf™. All rights reserved.
        </div>
    </div>
</body>
</html>
