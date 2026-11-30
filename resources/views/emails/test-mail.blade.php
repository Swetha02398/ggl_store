<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMTP Configuration Test - Golden Green Leaf</title>
</head>
<body style="margin: 0; padding: 20px; font-family: sans-serif; background-color: #F8F7F1; color: #292D27;">
    <div style="max-width: 500px; margin: 0 auto; background: #FFFFFF; border-radius: 12px; border: 1px solid #E5D5A5; padding: 24px;">
        <h2 style="color: #174D35; margin-top: 0;">✅ SMTP Test Successful</h2>
        <p style="font-size: 14px; line-height: 1.5; color: #4F574B;">
            This email confirms that your outgoing SMTP email service for <strong>Golden Green Leaf</strong> is configured properly and ready to deliver real-time order alerts.
        </p>
        <div style="background: #F9F8F3; padding: 12px; border-radius: 8px; font-size: 12px; font-family: monospace; border: 1px solid #E5D5A5; margin: 16px 0;">
            Dispatched At: {{ now()->format('Y-m-d H:i:s') }}<br>
            Server Host: {{ config('mail.mailers.smtp.host') }}<br>
            Server Port: {{ config('mail.mailers.smtp.port') }}
        </div>
        <p style="font-size: 11px; color: #768071; margin-bottom: 0;">Golden Green Leaf • Automated System Test</p>
    </div>
</body>
</html>
