<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP - Golden Green Leaf</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f7f9f6; padding: 30px 15px; margin: 0; color: #2d3748;">
    <div style="max-width: 520px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; padding: 36px 30px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-block; padding: 5px 14px; border-radius: 20px; background: #eef3ed; border: 1px solid #c8a858; margin-bottom: 12px;">
                <span style="color: #174d35; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Password Verification</span>
            </div>
            <h1 style="color: #174d35; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 0.5px;">
                Golden Green Leaf
            </h1>
            <p style="color: #718096; font-size: 13px; margin: 6px 0 0 0;">
                Pure Nature & Tradition &bull; Pudukkottai, Tamil Nadu
            </p>
        </div>

        <!-- Greeting -->
        <div style="margin-bottom: 20px; font-size: 14px; line-height: 1.6; color: #4a5568;">
            <p style="margin: 0 0 10px 0;">Hello,</p>
            <p style="margin: 0;">
                We received a request to reset your password for your registered account (<strong>{{ $email }}</strong>). Use the verification code below to proceed:
            </p>
        </div>

        <!-- OTP Box -->
        <div style="background-color: #f4f8f4; border-radius: 12px; padding: 22px; text-align: center; margin: 24px 0; border: 2px dashed #174d35;">
            <div style="color: #174d35; font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 6px;">
                Your Verification Code (OTP)
            </div>
            <div style="font-size: 36px; font-weight: 800; letter-spacing: 8px; color: #c8a858; font-family: 'Courier New', Courier, monospace; padding: 6px 0;">
                {{ $otp }}
            </div>
            <div style="color: #718096; font-size: 12px; margin-top: 6px;">
                ⏱ Valid for <strong>10 minutes</strong>. Do not share this code with anyone.
            </div>
        </div>

        <!-- Security Advice -->
        <div style="background-color: #fffaf0; border-left: 3px solid #dd6b20; border-radius: 6px; padding: 12px 14px; margin-bottom: 24px; font-size: 12px; line-height: 1.5; color: #7b341e;">
            <strong>Security Notice:</strong> If you did not request this password reset, please ignore this email. Your current password will remain completely safe.
        </div>

        <!-- Support Info -->
        <p style="color: #718096; font-size: 12px; line-height: 1.5; margin: 0 0 20px 0; text-align: center;">
            Need help? Contact our customer support at <strong>8089881225</strong> or reply to this email.
        </p>

        <!-- Footer -->
        <div style="border-top: 1px solid #e2e8f0; padding-top: 18px; text-align: center; color: #a0aec0; font-size: 11px;">
            &copy; {{ date('Y') }} Golden Green Leaf. Sree Karkuvel Agencies. All rights reserved.
        </div>
    </div>
</body>
</html>
