# 📧 Laravel Forgot Password OTP via Email - Complete Architecture & Setup Guide

This comprehensive guide explains step-by-step how the **Forgot Password with Email OTP Verification** is implemented in this project (`dbo`), why it works reliably, and how you can copy and implement/fix it in **any other Laravel project** where OTP emails are failing.

---

## 📑 Table of Contents
1. [🔄 Complete Flow Architecture](#1--complete-flow-architecture)
2. [⚙️ Step 1: Environment Configuration (`.env`)](#2-%EF%B8%8F-step-1-environment-configuration-env)
3. [🛡️ Step 2: Mail Config & Localhost SSL Fix (`config/mail.php`)](#3-%EF%B8%8F-step-2-mail-config--localhost-ssl-fix-configmailphp)
4. [🛣️ Step 3: Routes Definition (`routes/web.php` or `routes/admin.php`)](#4-%EF%B8%8F-step-3-routes-definition-routeswebphp)
5. [📬 Step 4: Email HTML & Plain Text Templates](#5--step-4-email-html--plain-text-templates)
6. [🧠 Step 5: Controller Logic (`AuthController.php`)](#6--step-5-controller-logic-authcontrollerphp)
7. [🎨 Step 6: Frontend Blade Views](#7--step-6-frontend-blade-views)
8. [🚨 Step 7: Troubleshooting Checklist (Why Mail is Not Sending in Your Other Project)](#8--step-7-troubleshooting-checklist-why-mail-is-not-sending-in-your-other-project)
9. [⚡ Step 8: 10-Second Test Route (Quick Verification)](#9--step-8-10-second-test-route-quick-verification)

---

## 1. 🔄 Complete Flow Architecture

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant Browser
    participant Controller as AuthController
    participant MailServer as SMTP Server (Gmail / Custom)
    participant Session as Laravel Session
    participant DB as Database (Users Table)

    User->>Browser: 1. Opens Forgot Password page
    Browser->>User: Renders email input form
    User->>Browser: 2. Submits registered email
    Browser->>Controller: POST /send-otp (email)
    Controller->>DB: Validates email exists in users table
    Controller->>Controller: Generates 6-digit OTP (e.g. rand(100000, 999999))
    Controller->>MailServer: Sends OTP via Direct SMTP / Laravel Mail
    MailServer-->>User: Delivers Email with 6-digit OTP
    Controller->>Session: Stores reset_email, reset_otp, expires_at (10 mins)
    Controller->>Browser: Redirects to /verify-otp
    User->>Browser: 3. Enters 6-digit OTP received in email
    Browser->>Controller: POST /verify-otp (otp)
    Controller->>Session: Validates OTP & checks if expired (>10 mins)
    Controller->>Session: Sets otp_verified = true
    Controller->>Browser: Redirects to /reset-password
    User->>Browser: 4. Enters new password + confirmation
    Browser->>Controller: POST /reset-password (password, password_confirmation)
    Controller->>Session: Checks reset_email & otp_verified == true
    Controller->>DB: Updates user password (Hash::make())
    Controller->>Session: Clears reset session variables
    Controller->>Browser: Redirects to /login with Success Message
```

---

## 2. ⚙️ Step 1: Environment Configuration (`.env`)

In your Laravel project root, open `.env` and configure your SMTP settings.

### Option A: Custom Domain SMTP (e.g., cPanel / Corporate Webmail - Same as this project)
```dotenv
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=465
MAIL_USERNAME=notifications@yourdomain.com
MAIL_PASSWORD=YourStrongEmailPasswordHere
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="notifications@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME} Security"

# Ensure queue is synchronous during development so emails send immediately
QUEUE_CONNECTION=sync
```

### Option B: Gmail SMTP Setup (Most Popular for Personal/Client Projects)
> [!IMPORTANT]
> **Do NOT use your regular Gmail password!** Google requires a **16-character App Password**.
> 1. Go to Google Account > **Security**
> 2. Enable **2-Step Verification**
> 3. Search for **App passwords**
> 4. Create an app named `Laravel` and copy the generated 16-letter password (e.g. `abcd efgh ijkl mnop`).

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=yourgmailaddress@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="yourgmailaddress@gmail.com"
MAIL_FROM_NAME="Your App Name"

QUEUE_CONNECTION=sync
```

### Option C: Mailtrap (For Testing Without Real Inboxes)
```dotenv
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_user
MAIL_PASSWORD=your_mailtrap_pass
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="test@example.com"
MAIL_FROM_NAME="Test App"
```

---

## 3. 🛡️ Step 2: Mail Config & Localhost SSL Fix (`config/mail.php`)

> [!WARNING]
> **CRITICAL FOR XAMPP / WAMP / WINDOWS LOCALHOST:**
> Windows PHP often lacks valid root CA certificates. Without the `stream` configuration below, SwiftMailer/Symfony Mailer will throw:
> `SSL operation failed with code 1. OpenSSL Error: certificate verify failed`

Open `config/mail.php` and ensure your `smtp` driver includes the `stream` SSL bypass options:

```php
// config/mail.php

'mailers' => [
    'smtp' => [
        'transport' => 'smtp',
        'host' => env('MAIL_HOST', 'smtp.mailgun.org'),
        'port' => env('MAIL_PORT', 587),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'username' => env('MAIL_USERNAME'),
        'password' => env('MAIL_PASSWORD'),
        'timeout' => 30,
        'local_domain' => env('MAIL_EHLO_DOMAIN'),
        
        // 👇 ADD THIS STREAM CONFIG FOR LOCALHOST & XAMPP COMPATIBILITY:
        'stream' => [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ],
    ],
    // ...
],
```

---

## 4. 🛣️ Step 3: Routes Definition (`routes/web.php`)

Add the 6 authentication routes for the Forgot Password flow:

```php
// routes/web.php or routes/admin.php
use App\Http\Controllers\Admin\AuthController; // Adjust namespace as needed

// 1. Show Forgot Password Form & Send OTP
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('admin.forgot-password');
Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('admin.send-otp');

// 2. Show Verify OTP Form & Verify OTP Submission
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('admin.verify-otp');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('admin.verify-otp.submit');

// 3. Show Reset Password Form & Save New Password
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('admin.reset-password');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('admin.reset-password.submit');
```

---

## 5. 📬 Step 4: Email HTML & Plain Text Templates

Create the email view templates in `resources/views/emails/`:

### A. `resources/views/emails/otp.blade.php` (Rich HTML Design)
```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 20px; margin: 0;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 25px; border: 1px solid #e2e8f0;">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #5C2D82; margin: 0; font-size: 22px;">{{ config('app.name', 'DOXA INFOTECH') }}</h2>
            <p style="color: #718096; font-size: 13px; margin-top: 4px;">Security Verification Code</p>
        </div>
        <div style="background-color: #f7fafc; border-radius: 6px; padding: 18px; text-align: center; margin: 15px 0; border: 1px dashed #cbd5e0;">
            <p style="color: #4a5568; font-size: 14px; margin: 0 0 10px 0;">Your 6-Digit Password Reset OTP Code is:</p>
            <div style="font-size: 32px; font-weight: bold; letter-spacing: 6px; color: #5C2D82; font-family: monospace;">{{ $otp }}</div>
            <p style="color: #a0aec0; font-size: 12px; margin: 10px 0 0 0;">This code is valid for 10 minutes. Do not share it with anyone.</p>
        </div>
        <p style="color: #718096; font-size: 12px; line-height: 1.5; margin-top: 15px;">If you did not request this verification code, you can safely ignore this email.</p>
        <hr style="border: none; border-top: 1px solid #edf2f7; margin: 15px 0;">
        <div style="text-align: center; color: #a0aec0; font-size: 11px;">
            &copy; {{ date('Y') }} {{ config('app.name', 'DOXA Infotech') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
```

### B. `resources/views/emails/otp_plain.blade.php` (Fallback for Non-HTML Inboxes)
```text
Hello,

Your 6-digit OTP verification code is: {{ $otp }}

This code is valid for 10 minutes. Do not share it with anyone.

If you did not request this, please ignore this email.

Regards,
{{ config('app.name', 'Security Team') }}
```

---

## 6. 🧠 Step 5: Controller Logic (`AuthController.php`)

Here is the complete implementation with dual email delivery (Direct Raw Socket SMTP + Laravel `Mail::send` fallback):

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    /**
     * 1. Show the Forgot Password Page
     */
    public function showForgotPasswordForm()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * 2. Validate email, generate 6-digit OTP, send via Email, and store in session
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'No user account found with this email address.'
        ]);

        // Optional: Check if global email notifications are enabled in settings table
        // $emailNotifications = \Illuminate\Support\Facades\DB::table('settings')
        //     ->where('group', 'notification')
        //     ->where('key', 'email_notifications')
        //     ->value('value');
        // if ($emailNotifications === '0') {
        //     return redirect()->back()->withErrors(['email' => 'Email notifications are disabled.'])->withInput();
        // }

        // Generate 6-Digit random OTP
        $otp = rand(100000, 999999);
        Log::info("Password reset OTP for {$request->email}: {$otp}");

        // Attempt 1: Fast direct socket delivery (Instant delivery bypass)
        $emailSent = $this->sendDirectSmtpOtp($request->email, $otp);

        // Attempt 2: Standard Laravel Mailer fallback
        if (!$emailSent) {
            try {
                Mail::send(['html' => 'emails.otp', 'text' => 'emails.otp_plain'], ['otp' => $otp], function ($message) use ($request, $otp) {
                    $fromAddress = config('mail.from.address', env('MAIL_FROM_ADDRESS'));
                    $fromName = config('mail.from.name', env('MAIL_FROM_NAME', 'Security Team'));
                    $message->to($request->email)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject("Your Verification Code: {$otp}");
                });
                $emailSent = true;
            } catch (\Exception $e) {
                Log::error("Password reset OTP mail failed for {$request->email}: " . $e->getMessage());
            }
        }

        if (!$emailSent) {
            session()->forget(['reset_email', 'reset_otp', 'reset_otp_expires_at', 'otp_verified']);
            return redirect()->back()->withErrors([
                'email' => "We couldn't send the verification email right now. Please check SMTP settings or try again."
            ])->withInput();
        }

        // Store OTP & metadata in session (valid for 10 minutes)
        session([
            'reset_email' => $request->email,
            'reset_otp' => (string) $otp,
            'reset_otp_expires_at' => now()->addMinutes(10),
            'otp_verified' => false
        ]);

        return redirect()->route('admin.verify-otp')->with('success', "A verification code has been sent to {$request->email}. Please check your inbox (and spam folder).");
    }

    /**
     * 3. Show Verify OTP Form
     */
    public function showVerifyOtpForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('admin.forgot-password')->withErrors(['email' => 'Please enter your registered email first.']);
        }
        return view('admin.auth.verify-otp');
    }

    /**
     * 4. Verify the entered OTP against session
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6'
        ]);

        $storedOtp = session('reset_otp');
        $expiresAt = session('reset_otp_expires_at');

        if (!$storedOtp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp' => 'The OTP has expired. Please request a new one.']);
        }

        if ((string)$request->otp !== (string)$storedOtp) {
            return back()->withErrors(['otp' => 'Invalid OTP code. Please check and try again.']);
        }

        // Mark OTP as successfully verified
        session(['otp_verified' => true]);

        return redirect()->route('admin.reset-password')->with('success', 'OTP verified successfully. Please enter your new password.');
    }

    /**
     * 5. Show Reset Password Form
     */
    public function showResetPasswordForm()
    {
        if (!session('reset_email') || !session('otp_verified')) {
            return redirect()->route('admin.forgot-password')->withErrors(['email' => 'Please complete OTP verification first.']);
        }
        return view('admin.auth.reset-password');
    }

    /**
     * 6. Save new password to database & clear session
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed'
        ]);

        if (!session('reset_email') || !session('otp_verified')) {
            return redirect()->route('admin.forgot-password')->withErrors(['email' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', session('reset_email'))->firstOrFail();
        $user->password = Hash::make($request->password);
        $user->save();

        // Clear session keys
        session()->forget(['reset_email', 'reset_otp', 'reset_otp_expires_at', 'otp_verified']);

        return redirect()->route('login')->with('success', 'Password reset successfully! Please login with your new password.');
    }

    /**
     * Direct Socket SMTP Delivery Method (Ultra-fast direct connection)
     */
    private function sendDirectSmtpOtp($toEmail, $otp)
    {
        try {
            $host = env('MAIL_HOST', 'mail.doxainfotech.com');
            $port = env('MAIL_PORT', 465);
            $username = env('MAIL_USERNAME');
            $password = env('MAIL_PASSWORD');
            $from = env('MAIL_FROM_ADDRESS', $username);
            $appName = config('app.name', 'Security Team');

            $smtpServer = ($port == 465) ? "ssl://{$host}" : $host;

            $socket = @fsockopen($smtpServer, $port, $errno, $errstr, 10);
            if (!$socket) return false;

            $read = function() use ($socket) {
                $res = "";
                while ($str = fgets($socket, 515)) {
                    $res .= $str;
                    if (substr($str, 3, 1) == " ") break;
                }
                return $res;
            };

            $send = function($cmd) use ($socket, $read) {
                fputs($socket, $cmd . "\r\n");
                return $read();
            };

            $read();
            $send("EHLO " . (gethostname() ?: 'localhost'));
            $send("AUTH LOGIN");
            $send(base64_encode($username));
            $send(base64_encode($password));
            $send("MAIL FROM: <{$from}>");
            $send("RCPT TO: <{$toEmail}>");
            $send("DATA");

            $msg = "From: {$appName} <{$from}>\r\n" .
                   "To: <{$toEmail}>\r\n" .
                   "Subject: Verification Code: {$otp}\r\n" .
                   "Date: " . date("r") . "\r\n" .
                   "MIME-Version: 1.0\r\n" .
                   "Content-Type: text/plain; charset=UTF-8\r\n\r\n" .
                   "Hello,\r\n\r\n" .
                   "Your 6-digit OTP verification code is: {$otp}\r\n\r\n" .
                   "This code is valid for 10 minutes. Do not share it with anyone.\r\n\r\n" .
                   "Regards,\r\n" .
                   "{$appName}\r\n.\r\n";

            fputs($socket, $msg);
            $res = $read();
            $send("QUIT");
            fclose($socket);

            return strpos($res, '250') !== false;
        } catch (\Throwable $e) {
            Log::error("Direct SMTP OTP failed: " . $e->getMessage());
            return false;
        }
    }
}
```

---

## 7. 🎨 Step 6: Frontend Blade Views

### 1. `resources/views/admin/auth/forgot-password.blade.php`
```blade
<div class="card p-4">
    <h2>Forgot Password?</h2>
    <p>Enter your registered email address to receive a 6-digit OTP code.</p>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.send-otp') }}">
        @csrf
        <div>
            <label>Registered Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <button type="submit">Send OTP</button>
        <a href="{{ route('login') }}">Back to Login</a>
    </form>
</div>
```

### 2. `resources/views/admin/auth/verify-otp.blade.php`
```blade
<div class="card p-4">
    <h2>Enter Verification Code</h2>
    <p>We sent a 6-digit OTP code to <strong>{{ session('reset_email') }}</strong></p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <!-- Hidden Resend Form -->
    <form id="resend-form" method="POST" action="{{ route('admin.send-otp') }}" style="display:none;">
        @csrf
        <input type="hidden" name="email" value="{{ session('reset_email') }}">
    </form>

    <form method="POST" action="{{ route('admin.verify-otp.submit') }}">
        @csrf
        <div>
            <label>6-Digit OTP Code</label>
            <input type="text" name="otp" maxlength="6" pattern="[0-9]{6}" placeholder="------" required autofocus>
        </div>
        <button type="submit">Verify OTP</button>
        <button type="submit" form="resend-form">Resend OTP</button>
        <a href="{{ route('admin.forgot-password') }}">Change Email</a>
    </form>
</div>
```

### 3. `resources/views/admin/auth/reset-password.blade.php`
```blade
<div class="card p-4">
    <h2>Create New Password</h2>
    <p>Set a strong new password for <strong>{{ session('reset_email') }}</strong></p>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.reset-password.submit') }}">
        @csrf
        <div>
            <label>New Password</label>
            <input type="password" name="password" minlength="6" required autofocus>
        </div>
        <div>
            <label>Confirm New Password</label>
            <input type="password" name="password_confirmation" minlength="6" required>
        </div>
        <button type="submit">Reset Password</button>
    </form>
</div>
```

---

## 8. 🚨 Step 7: Troubleshooting Checklist (Why Mail is Not Sending in Your Other Project)

If OTP email is not arriving in your other project, go through these 7 checkpoints:

### 1️⃣ Check Laravel Config Cache (Most Common Cause!)
When you change `.env`, Laravel does **not** automatically reload cached configurations.
Run this command in terminal:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 2️⃣ Check Queue Driver (`QUEUE_CONNECTION`)
If `.env` has:
```dotenv
QUEUE_CONNECTION=database
```
Emails won't be sent until you run the queue worker:
```bash
php artisan queue:work
```
👉 **Fix for immediate sending:** Set `QUEUE_CONNECTION=sync` in `.env`.

### 3️⃣ Gmail Authentication Failed (535-5.7.8 Username and Password not accepted)
- **Cause:** Using regular Gmail account password or 2-Step verification is off.
- **Fix:** You must generate a Google **App Password** (16 characters) and paste it into `MAIL_PASSWORD` without spaces.

### 4️⃣ Port & Encryption Mismatch
| Port | Encryption (`MAIL_ENCRYPTION`) | Recommended For |
|---|---|---|
| `465` | `ssl` | Direct SSL (cPanel / Custom Mail) |
| `587` | `tls` | STARTTLS (Gmail / Mailgun / AWS SES) |
| `25` / `2525` | `null` or `tls` | Mailtrap / Local dev |

### 5️⃣ OpenSSL Certificate Error on Localhost (XAMPP / Windows)
If `storage/logs/laravel.log` shows:
`SSL operation failed with code 1. OpenSSL Error: certificate verify failed`
👉 **Fix:** Add the `stream.ssl` bypass in `config/mail.php` (as shown in Step 2).

### 6️⃣ Check Laravel Log File
Open `storage/logs/laravel.log`. Search for `Password reset OTP` or `mail failed`. It will tell you the exact error code from the mail server.

---

## 9. ⚡ Step 8: 10-Second Test Route (Quick Verification)

To quickly test if your email configuration is working without filling out any forms, add this temporary route to `routes/web.php`:

```php
// Temporary test route in routes/web.php
Route::get('/test-mail', function () {
    try {
        Illuminate\Support\Facades\Mail::raw('Test email from Laravel!', function ($msg) {
            $msg->to('your_personal_email@gmail.com')
                ->subject('Laravel SMTP Test Successful');
        });
        return '<h1>✅ Email sent successfully! Check your inbox.</h1>';
    } catch (\Exception $e) {
        return '<h1>❌ Mail failed:</h1><pre>' . $e->getMessage() . '</pre>';
    }
});
```

Visit `http://localhost:8000/test-mail` (or your project URL) in the browser:
- If it returns `✅ Email sent successfully!`, your SMTP setup is 100% working!
- If it fails, it will display the exact error message on your screen.

---

## 🏁 Summary of Key Differences & Best Practices

1. **Session-based OTP storage**: We store the OTP in `session(['reset_otp' => $otp, 'reset_otp_expires_at' => now()->addMinutes(10)])`. This is clean, safe, and doesn't require extra migration columns.
2. **Dual-channel delivery**: Controller attempts direct socket SMTP first for speed, then falls back to `Mail::send()`.
3. **Stream SSL configuration**: Prevents SSL certificate validation issues on Windows / XAMPP localhost environments.
4. **Instant error visibility**: Always check `storage/logs/laravel.log` to see the generated OTP and any mail server failure reasons.
