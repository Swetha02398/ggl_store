<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('site.home');
        }
        return view('site.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guestSessionId = $request->session()->getId();

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::guard('web')->user();

            if (!$user->is_active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact support.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            // Merge guest session cart & wishlist into permanent customer account
            app(\App\Services\Site\CartService::class)->mergeSessionCartIntoUserCart($user->id, $guestSessionId);
            app(\App\Services\Site\WishlistService::class)->mergeSessionWishlistIntoUser($user->id, $guestSessionId);

            return redirect()->intended(route('site.home'))->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('site.home');
        }
        return view('site.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9]{10}$/'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'phone.regex' => __('Please enter a valid 10-digit mobile number.'),
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('site.login')->with('success', __('Account registered successfully! Please sign in with your credentials.'));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('site.home')->with('success', 'Logged out successfully.');
    }

    public function showForgotPassword()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('site.home');
        }
        return view('site.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No customer account found with this email address. Please register or check the spelling.',
        ]);

        $otp = (string) rand(100000, 999999);
        Log::info("Customer Password Reset OTP for {$request->email}: {$otp}");

        // Attempt 1: Fast direct socket SMTP delivery
        $emailSent = $this->sendDirectSmtpOtp($request->email, $otp);

        // Attempt 2: Standard Laravel Mailer fallback
        if (!$emailSent) {
            try {
                Mail::send(
                    ['html' => 'emails.customer-otp', 'text' => 'emails.customer-otp-plain'],
                    ['otp' => $otp, 'email' => $request->email],
                    function ($message) use ($request, $otp) {
                        $fromAddress = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com');
                        $fromName = config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Golden Green Leaf');
                        $message->to($request->email)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject("Password Reset OTP: {$otp} - Golden Green Leaf");
                    }
                );
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Standard Mail::send failed for {$request->email}: " . $e->getMessage());
            }
        }

        // Local environment fallback
        if (!$emailSent && app()->environment('local')) {
            Log::warning("Local dev fallback: SMTP delivery failed, but proceeding because APP_ENV=local. OTP: {$otp}");
            $emailSent = true;
        }

        if (!$emailSent) {
            session()->forget(['customer_reset_email', 'customer_reset_otp', 'customer_reset_otp_expires_at', 'customer_otp_verified']);
            return back()->withInput()->withErrors([
                'email' => 'Unable to send verification email at this moment. Please check server SMTP configuration or contact support.',
            ]);
        }

        // Store OTP & metadata in session (valid for 10 minutes)
        session([
            'customer_reset_email' => $request->email,
            'customer_reset_otp' => $otp,
            'customer_reset_otp_expires_at' => now()->addMinutes(10),
            'customer_otp_verified' => false,
        ]);

        $successMsg = "A 6-digit verification code (OTP) has been sent to {$request->email}. Valid for 10 minutes.";
        if (app()->environment('local')) {
            $successMsg .= " (Dev Hint: OTP is {$otp})";
        }

        return redirect()->route('site.password.verify')->with('success', $successMsg);
    }

    public function showVerifyOtp()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('site.home');
        }

        if (!session('customer_reset_email')) {
            return redirect()->route('site.password.request')->withErrors([
                'email' => 'Please enter your registered email address first.',
            ]);
        }

        return view('site.auth.verify-otp', [
            'email' => session('customer_reset_email'),
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ], [
            'otp.required' => 'Please enter the 6-digit OTP code received.',
            'otp.digits' => 'The OTP must be exactly 6 digits.',
        ]);

        $storedOtp = session('customer_reset_otp');
        $expiresAt = session('customer_reset_otp_expires_at');

        if (!$storedOtp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp' => 'The OTP verification code has expired. Please request a new one.']);
        }

        if ((string)$request->otp !== (string)$storedOtp) {
            return back()->withErrors(['otp' => 'The entered OTP code is incorrect. Please check and try again.']);
        }

        // Mark OTP as verified
        session(['customer_otp_verified' => true]);

        return redirect()->route('site.password.reset')->with('success', 'OTP verified successfully. Please enter your new password.');
    }

    public function showResetPassword()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('site.home');
        }

        if (!session('customer_reset_email') || !session('customer_otp_verified')) {
            return redirect()->route('site.password.request')->withErrors([
                'email' => 'Security protocol violation: OTP verification must be completed first.',
            ]);
        }

        return view('site.auth.reset-password', [
            'email' => session('customer_reset_email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!session('customer_reset_email') || !session('customer_otp_verified')) {
            return redirect()->route('site.password.request')->withErrors([
                'email' => 'Your verification session has expired. Please restart the recovery protocol.',
            ]);
        }

        $user = User::where('email', session('customer_reset_email'))->first();

        if (!$user) {
            return redirect()->route('site.password.request')->withErrors([
                'email' => 'Customer record could not be found.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear password recovery session keys
        session()->forget([
            'customer_reset_email',
            'customer_reset_otp',
            'customer_reset_otp_expires_at',
            'customer_otp_verified',
        ]);

        return redirect()->route('site.login')->with('success', 'Your password has been updated successfully! Please sign in with your new password.');
    }

    /**
     * Direct Socket SMTP Delivery Method (Fast socket delivery)
     */
    private function sendDirectSmtpOtp($toEmail, $otp)
    {
        try {
            $host = config('mail.mailers.smtp.host') ?: env('MAIL_HOST', 'mail.doxainfoplus.com');
            $port = config('mail.mailers.smtp.port') ?: env('MAIL_PORT', 465);
            $username = config('mail.mailers.smtp.username') ?: env('MAIL_USERNAME');
            $password = config('mail.mailers.smtp.password') ?: env('MAIL_PASSWORD');
            $from = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', $username);
            $appName = config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Golden Green Leaf');

            $smtpServer = ($port == 465) ? "ssl://{$host}" : $host;

            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ]);

            $socket = @stream_socket_client(
                "{$smtpServer}:{$port}",
                $errno,
                $errstr,
                10,
                STREAM_CLIENT_CONNECT,
                $context
            );

            if (!$socket) {
                Log::warning("Direct socket connection failed: {$errno} - {$errstr}");
                return false;
            }

            $read = function () use ($socket) {
                $res = "";
                while ($str = fgets($socket, 515)) {
                    $res .= $str;
                    if (substr($str, 3, 1) == " ") break;
                }
                return $res;
            };

            $send = function ($cmd) use ($socket, $read) {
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

            $brandName = config('brand.name', 'Golden Green Leaf');
            $subject = "Password Reset OTP: {$otp} - {$brandName}";

            $logoPath = public_path('assets/logo/ggl-logo.png');
            if (!file_exists($logoPath)) {
                $logoPath = public_path('images/brand/ggl-logo.png');
            }
            $hasLogo = file_exists($logoPath);
            $logoCid = 'ggl_brand_logo';

            $bodyHtml = view('emails.customer-otp', [
                'otp' => $otp,
                'email' => $toEmail,
                'logoInlineCid' => $logoCid,
            ])->render();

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
                    "Golden Green Leaf\r\n" .
                    "Your 6-Digit Password Reset OTP Code is: {$otp}\r\n" .
                    "This code is strictly confidential and expires in 10 minutes.\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/html; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    $bodyHtml . "\r\n\r\n" .
                    "--{$boundaryAlt}--\r\n\r\n" .
                    "--{$boundaryRelated}\r\n" .
                    "Content-Type: image/png; name=\"ggl-logo.png\"\r\n" .
                    "Content-Transfer-Encoding: base64\r\n" .
                    "Content-ID: <{$logoCid}>\r\n" .
                    "Content-Disposition: inline; filename=\"ggl-logo.png\"\r\n\r\n" .
                    $logoBase64 . "\r\n\r\n" .
                    "--{$boundaryRelated}--\r\n" .
                    ".\r\n";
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
                    "Golden Green Leaf\r\n" .
                    "Your 6-Digit Password Reset OTP Code is: {$otp}\r\n" .
                    "This code is strictly confidential and expires in 10 minutes.\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/html; charset=UTF-8\r\n" .
                    "Content-Transfer-Encoding: 8bit\r\n\r\n" .
                    $bodyHtml . "\r\n\r\n" .
                    "--{$boundaryAlt}--\r\n" .
                    ".\r\n";
            }

            fputs($socket, $msg);
            $res = $read();
            $send("QUIT");
            fclose($socket);

            return strpos($res, '250') !== false;
        } catch (\Throwable $e) {
            Log::error("Direct SMTP Customer OTP error: " . $e->getMessage());
            return false;
        }
    }
}
