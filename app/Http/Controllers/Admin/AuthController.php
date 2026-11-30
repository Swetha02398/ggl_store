<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard("admin")->check()) {
            return redirect()->route("admin.dashboard");
        }
        return view("admin.auth.login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => ["required", "email"],
            "password" => ["required", "string"],
        ]);

        if (Auth::guard("admin")->attempt($credentials, $request->boolean("remember"))) {
            $request->session()->regenerate();
            return redirect()->intended(route("admin.dashboard"));
        }

        return back()->withErrors([
            "email" => "The provided credentials do not match our records.",
        ])->onlyInput("email");
    }

    public function logout(Request $request)
    {
        Auth::guard("admin")->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("admin.login");
    }

    /**
     * Show the Forgot Password Page
     */
    public function showForgotPasswordForm()
    {
        if (Auth::guard("admin")->check()) {
            return redirect()->route("admin.dashboard");
        }
        return view("admin.auth.forgot-password");
    }

    /**
     * Send 6-digit OTP to Admin Email
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ], [
            'email.required' => 'Please enter your administrator email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No administrator account found with this email address.',
        ]);

        $otp = (string) rand(100000, 999999);
        Log::info("Admin Password Reset OTP for {$request->email}: {$otp}");

        // Attempt 1: Fast direct socket SMTP delivery
        $emailSent = $this->sendDirectSmtpOtp($request->email, $otp);

        // Attempt 2: Laravel Mailer fallback
        if (!$emailSent) {
            try {
                Mail::send(
                    ['html' => 'emails.admin-otp', 'text' => 'emails.admin-otp-plain'],
                    ['otp' => $otp, 'email' => $request->email],
                    function ($message) use ($request, $otp) {
                        $fromAddress = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com');
                        $fromName = config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Golden Green Leaf Security');
                        $message->to($request->email)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject("Admin Access OTP Code: {$otp} - Golden Green Leaf");
                    }
                );
                $emailSent = true;
            } catch (\Throwable $e) {
                Log::error("Standard Mail::send failed for {$request->email}: " . $e->getMessage());
            }
        }

        // If local development environment, allow progression even if remote SMTP is unreachable
        if (!$emailSent && app()->environment('local')) {
            Log::warning("Local dev fallback: SMTP delivery failed, but proceeding because APP_ENV=local. OTP: {$otp}");
            $emailSent = true;
        }

        if (!$emailSent) {
            session()->forget(['admin_reset_email', 'admin_reset_otp', 'admin_reset_otp_expires_at', 'admin_otp_verified']);
            return back()->withInput()->withErrors([
                'email' => 'Unable to transmit verification email at this moment. Please check server SMTP configuration or contact IT support.',
            ]);
        }

        // Store OTP & metadata in session (valid for 10 minutes)
        session([
            'admin_reset_email' => $request->email,
            'admin_reset_otp' => $otp,
            'admin_reset_otp_expires_at' => now()->addMinutes(10),
            'admin_otp_verified' => false,
        ]);

        $successMsg = "A 6-digit OTP verification code has been dispatched to {$request->email}. Valid for 10 minutes.";
        if (app()->environment('local')) {
            $successMsg .= " (Dev Hint: OTP is {$otp})";
        }

        return redirect()->route('admin.verify-otp')->with('success', $successMsg);
    }

    /**
     * Show Verify OTP Form
     */
    public function showVerifyOtpForm()
    {
        if (Auth::guard("admin")->check()) {
            return redirect()->route("admin.dashboard");
        }

        if (!session('admin_reset_email')) {
            return redirect()->route('admin.forgot-password')->withErrors([
                'email' => 'Please provide your registered administrator email address first.',
            ]);
        }

        return view('admin.auth.verify-otp', [
            'email' => session('admin_reset_email'),
        ]);
    }

    /**
     * Verify the entered 6-digit OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6',
        ], [
            'otp.required' => 'Please enter the 6-digit OTP code received.',
            'otp.digits' => 'The OTP must be exactly 6 digits.',
        ]);

        $storedOtp = session('admin_reset_otp');
        $expiresAt = session('admin_reset_otp_expires_at');

        if (!$storedOtp || !$expiresAt || now()->greaterThan($expiresAt)) {
            return back()->withErrors(['otp' => 'The OTP verification code has expired. Please request a new one.']);
        }

        if ((string)$request->otp !== (string)$storedOtp) {
            return back()->withErrors(['otp' => 'The entered OTP code is incorrect. Please check and try again.']);
        }

        // Mark OTP as verified
        session(['admin_otp_verified' => true]);

        return redirect()->route('admin.reset-password')->with('success', 'OTP verified successfully. Please define your new access password.');
    }

    /**
     * Show Reset Password Form
     */
    public function showResetPasswordForm()
    {
        if (Auth::guard("admin")->check()) {
            return redirect()->route("admin.dashboard");
        }

        if (!session('admin_reset_email') || !session('admin_otp_verified')) {
            return redirect()->route('admin.forgot-password')->withErrors([
                'email' => 'Security protocol violation: OTP verification must be completed first.',
            ]);
        }

        return view('admin.auth.reset-password', [
            'email' => session('admin_reset_email'),
        ]);
    }

    /**
     * Store New Password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Please provide a new password.',
            'password.min' => 'Password must contain at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        if (!session('admin_reset_email') || !session('admin_otp_verified')) {
            return redirect()->route('admin.forgot-password')->withErrors([
                'email' => 'Your verification session has expired. Please restart the recovery protocol.',
            ]);
        }

        $admin = Admin::where('email', session('admin_reset_email'))->first();

        if (!$admin) {
            return redirect()->route('admin.forgot-password')->withErrors([
                'email' => 'Administrator record could not be found.',
            ]);
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        // Clear password recovery session keys
        session()->forget([
            'admin_reset_email',
            'admin_reset_otp',
            'admin_reset_otp_expires_at',
            'admin_otp_verified',
        ]);

        return redirect()->route('admin.login')->with('success', 'Your administrator password has been updated successfully! Please sign in with your new credentials.');
    }

    /**
     * Direct Socket SMTP Delivery Method (Ultra-fast direct connection)
     */
    private function sendDirectSmtpOtp($toEmail, $otp)
    {
        try {
            $host = config('mail.mailers.smtp.host') ?: env('MAIL_HOST', 'mail.doxainfoplus.com');
            $port = config('mail.mailers.smtp.port') ?: env('MAIL_PORT', 465);
            $username = config('mail.mailers.smtp.username') ?: env('MAIL_USERNAME');
            $password = config('mail.mailers.smtp.password') ?: env('MAIL_PASSWORD');
            $from = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS', $username);
            $appName = config('mail.from.name') ?: env('MAIL_FROM_NAME', 'Golden Green Leaf Security');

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
            $subject = "Admin Access OTP Code: {$otp} - {$brandName}";

            $logoPath = public_path('assets/logo/ggl-logo.png');
            if (!file_exists($logoPath)) {
                $logoPath = public_path('images/brand/ggl-logo.png');
            }
            $hasLogo = file_exists($logoPath);
            $logoCid = 'ggl_brand_logo';

            $bodyHtml = view('emails.admin-otp', [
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
                    "Golden Green Leaf Security Control Center\r\n" .
                    "Your 6-Digit Admin Verification OTP Code is: {$otp}\r\n" .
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
                    "Golden Green Leaf Security Control Center\r\nOTP: {$otp}\r\n\r\n" .
                    "--{$boundaryAlt}\r\n" .
                    "Content-Type: text/html; charset=UTF-8\r\n" .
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
            Log::error("Direct SMTP OTP error: " . $e->getMessage());
            return false;
        }
    }
}
