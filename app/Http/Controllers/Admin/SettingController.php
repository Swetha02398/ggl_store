<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Setting;
use App\Services\Shared\OrderNotificationService;
use App\Services\Shared\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            // Brand & Identity
            'brand_name' => Setting::get('brand_name', 'Golden Green Leaf'),
            'brand_tagline' => Setting::get('brand_tagline', 'Pure Natural Harvests of Tamil Nadu'),
            'brand_tagline_ta' => Setting::get('brand_tagline_ta', 'தமிழ்நாட்டின் தூய இயற்கை விளைபொருட்கள்'),
            'company_name' => Setting::get('company_name', 'Sree Karkuvel Agencies'),
            'owner_name' => Setting::get('owner_name', 'Subha'),
            'address' => Setting::get('address', '63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001'),
            'phone_1' => Setting::get('phone_1', '8089881225'),
            'phone_2' => Setting::get('phone_2', '8189828844'),
            'email' => Setting::get('email', 'sreekarkuvelagencies@gmail.com'),
            'support_email' => Setting::get('support_email', 'support@gglproducts.com'),
            'gstin' => Setting::get('gstin', '33FWSPS1961M1ZN'),
            'fssai_licence' => Setting::get('fssai_licence', '12423008000456'),
            'guest_checkout' => Setting::get('guest_checkout', '1'),
            'low_stock_threshold' => Setting::get('low_stock_threshold', '5'),
            'logo_light' => Setting::get('logo_light', config('brand.logo_light')),
            'logo_dark' => Setting::get('logo_dark', config('brand.logo_dark')),
            'instagram_url' => Setting::get('instagram_url', 'https://instagram.com/goldengreenleaf'),
            'facebook_url' => Setting::get('facebook_url', 'https://facebook.com/goldengreenleaf'),
            'whatsapp_number' => Setting::get('whatsapp_number', '918089881225'),

            // 1. Payment Settings (Razorpay & COD) - S.No 15
            'razorpay_enabled' => Setting::get('razorpay_enabled', '1'),
            'cod_enabled' => Setting::get('cod_enabled', '1'),
            'razorpay_mode' => Setting::get('razorpay_mode', env('RAZORPAY_MODE', 'test')),
            'razorpay_key_id' => Setting::get('razorpay_key_id', env('RAZORPAY_KEY', '')),
            'razorpay_key_secret' => Setting::get('razorpay_key_secret', env('RAZORPAY_SECRET', '')),
            'cod_max_amount' => Setting::get('cod_max_amount', '10000'),

            // 2. SMS Gateway & DLT Templates - S.No 20 & 21
            'sms_enabled' => Setting::get('sms_enabled', '1'),
            'sms_provider' => Setting::get('sms_provider', env('SMS_PROVIDER', 'log')),
            'sms_api_key' => Setting::get('sms_api_key', env('SMS_API_KEY', '')),
            'sms_sender_id' => Setting::get('sms_sender_id', env('SMS_SENDER_ID', 'GGLIND')),
            'sms_language' => Setting::get('sms_language', 'en'),
            'sms_dlt_order_confirm' => Setting::get('sms_dlt_order_confirm', env('SMS_DLT_TE_ID', '')),
            'sms_dlt_order_shipped' => Setting::get('sms_dlt_order_shipped', env('SMS_DLT_SHIPPED_ID', '')),
            'sms_dlt_order_delivered' => Setting::get('sms_dlt_order_delivered', env('SMS_DLT_DELIVERED_ID', '')),
            'sms_template_order_confirm' => Setting::get('sms_template_order_confirm', ''),
            'sms_template_order_confirm_ta' => Setting::get('sms_template_order_confirm_ta', ''),
            'sms_template_order_shipped' => Setting::get('sms_template_order_shipped', ''),
            'sms_template_order_shipped_ta' => Setting::get('sms_template_order_shipped_ta', ''),
            'sms_template_order_delivered' => Setting::get('sms_template_order_delivered', ''),
            'sms_template_order_delivered_ta' => Setting::get('sms_template_order_delivered_ta', ''),

            // 3. Email Alerts & SMTP - S.No 22
            'admin_email_alert_enabled' => Setting::get('admin_email_alert_enabled', '1'),
            'customer_order_email_enabled' => Setting::get('customer_order_email_enabled', '1'),
            'admin_notification_email' => Setting::get('admin_notification_email', 'sreekarkuvelagencies@gmail.com'),
            'mail_mailer' => Setting::get('mail_mailer', env('MAIL_MAILER', 'smtp')),
            'mail_host' => Setting::get('mail_host', env('MAIL_HOST', 'mail.doxainfoplus.com')),
            'mail_port' => Setting::get('mail_port', env('MAIL_PORT', '465')),
            'mail_encryption' => Setting::get('mail_encryption', env('MAIL_ENCRYPTION', 'ssl')),
            'mail_username' => Setting::get('mail_username', env('MAIL_USERNAME', 'admin@doxainfoplus.com')),
            'mail_password' => Setting::get('mail_password', env('MAIL_PASSWORD', '')),
            'mail_from_address' => Setting::get('mail_from_address', env('MAIL_FROM_ADDRESS', 'admin@doxainfoplus.com')),
            'mail_from_name' => Setting::get('mail_from_name', env('MAIL_FROM_NAME', 'Golden Green Leaf')),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Store & Brand
            'brand_name' => ['required', 'string', 'max:120'],
            'brand_tagline' => ['nullable', 'string', 'max:255'],
            'brand_tagline_ta' => ['nullable', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:150'],
            'owner_name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'phone_1' => ['required', 'string', 'max:20'],
            'phone_2' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150'],
            'support_email' => ['required', 'email', 'max:150'],
            'gstin' => ['required', 'string', 'max:30'],
            'fssai_licence' => ['nullable', 'string', 'max:50'],
            'guest_checkout' => ['nullable', 'boolean'],
            'low_stock_threshold' => ['required', 'integer', 'min:1'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'logo_light_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'logo_dark_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],

            // Payment Settings (S.No 15)
            'razorpay_enabled' => ['nullable', 'boolean'],
            'cod_enabled' => ['nullable', 'boolean'],
            'razorpay_mode' => ['nullable', 'in:test,live'],
            'razorpay_key_id' => ['nullable', 'string', 'max:255'],
            'razorpay_key_secret' => ['nullable', 'string', 'max:255'],
            'cod_max_amount' => ['nullable', 'numeric', 'min:0'],

            // SMS Gateway & Templates (S.No 20 & 21)
            'sms_enabled' => ['nullable', 'boolean'],
            'sms_provider' => ['nullable', 'string', 'in:log,fast2sms,msg91,textlocal,generic_http'],
            'sms_api_key' => ['nullable', 'string', 'max:255'],
            'sms_sender_id' => ['nullable', 'string', 'max:15'],
            'sms_language' => ['nullable', 'in:en,ta,both'],
            'sms_dlt_order_confirm' => ['nullable', 'string', 'max:50'],
            'sms_dlt_order_shipped' => ['nullable', 'string', 'max:50'],
            'sms_dlt_order_delivered' => ['nullable', 'string', 'max:50'],
            'sms_template_order_confirm' => ['nullable', 'string', 'max:500'],
            'sms_template_order_confirm_ta' => ['nullable', 'string', 'max:500'],
            'sms_template_order_shipped' => ['nullable', 'string', 'max:500'],
            'sms_template_order_shipped_ta' => ['nullable', 'string', 'max:500'],
            'sms_template_order_delivered' => ['nullable', 'string', 'max:500'],
            'sms_template_order_delivered_ta' => ['nullable', 'string', 'max:500'],

            // Email & SMTP (S.No 22)
            'admin_email_alert_enabled' => ['nullable', 'boolean'],
            'customer_order_email_enabled' => ['nullable', 'boolean'],
            'admin_notification_email' => ['nullable', 'email', 'max:150'],
            'mail_mailer' => ['nullable', 'string', 'in:smtp,sendmail,log'],
            'mail_host' => ['nullable', 'string', 'max:255'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_encryption' => ['nullable', 'string', 'in:ssl,tls,none'],
            'mail_username' => ['nullable', 'string', 'max:150'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_from_address' => ['nullable', 'email', 'max:150'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ]);

        // Handle Logo Uploads
        $logoDir = public_path('assets/logo');
        if (!file_exists($logoDir)) {
            mkdir($logoDir, 0755, true);
        }

        if ($request->hasFile('logo_light_file')) {
            $file = $request->file('logo_light_file');
            $filename = 'logo-light-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($logoDir, $filename);
            Setting::set('logo_light', 'assets/logo/' . $filename);
        }

        if ($request->hasFile('logo_dark_file')) {
            $file = $request->file('logo_dark_file');
            $filename = 'logo-dark-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($logoDir, $filename);
            Setting::set('logo_dark', 'assets/logo/' . $filename);
        }

        // 1. General & Brand
        Setting::set('brand_name', $validated['brand_name']);
        Setting::set('brand_tagline', $validated['brand_tagline'] ?? '');
        Setting::set('brand_tagline_ta', $validated['brand_tagline_ta'] ?? '');
        Setting::set('company_name', $validated['company_name']);
        Setting::set('owner_name', $validated['owner_name']);
        Setting::set('address', $validated['address']);
        Setting::set('phone_1', $validated['phone_1']);
        Setting::set('phone_2', $validated['phone_2'] ?? '');
        Setting::set('email', $validated['email']);
        Setting::set('support_email', $validated['support_email']);
        Setting::set('gstin', $validated['gstin']);
        Setting::set('fssai_licence', $validated['fssai_licence'] ?? '');
        Setting::set('guest_checkout', $request->boolean('guest_checkout') ? '1' : '0');
        Setting::set('low_stock_threshold', (string)$validated['low_stock_threshold']);
        Setting::set('instagram_url', $validated['instagram_url'] ?? '');
        Setting::set('facebook_url', $validated['facebook_url'] ?? '');
        Setting::set('whatsapp_number', $validated['whatsapp_number'] ?? '');

        // 2. Payments (S.No 15)
        Setting::set('razorpay_enabled', $request->boolean('razorpay_enabled') ? '1' : '0', 'payment');
        Setting::set('cod_enabled', $request->boolean('cod_enabled') ? '1' : '0', 'payment');
        if (!empty($validated['razorpay_mode'])) {
            Setting::set('razorpay_mode', $validated['razorpay_mode'], 'payment');
        }
        if (!empty($validated['razorpay_key_id'])) {
            Setting::set('razorpay_key_id', $validated['razorpay_key_id'], 'payment');
        }
        if (!empty($validated['razorpay_key_secret'])) {
            Setting::set('razorpay_key_secret', $validated['razorpay_key_secret'], 'payment');
        }
        if (!empty($validated['cod_max_amount'])) {
            Setting::set('cod_max_amount', (string) $validated['cod_max_amount'], 'payment');
        }

        // 3. SMS Gateway & DLT Templates (S.No 20 & 21)
        Setting::set('sms_enabled', $request->boolean('sms_enabled') ? '1' : '0', 'sms');
        if (!empty($validated['sms_provider'])) {
            Setting::set('sms_provider', $validated['sms_provider'], 'sms');
        }
        if (!empty($validated['sms_api_key'])) {
            Setting::set('sms_api_key', $validated['sms_api_key'], 'sms');
        }
        Setting::set('sms_sender_id', $validated['sms_sender_id'] ?? Setting::get('sms_sender_id', 'GGLIND'), 'sms');
        if (!empty($validated['sms_language'])) {
            Setting::set('sms_language', $validated['sms_language'], 'sms');
        }
        Setting::set('sms_dlt_order_confirm', $validated['sms_dlt_order_confirm'] ?? '', 'sms');
        Setting::set('sms_dlt_order_shipped', $validated['sms_dlt_order_shipped'] ?? '', 'sms');
        Setting::set('sms_dlt_order_delivered', $validated['sms_dlt_order_delivered'] ?? '', 'sms');
        Setting::set('sms_template_order_confirm', $validated['sms_template_order_confirm'] ?? '', 'sms');
        Setting::set('sms_template_order_confirm_ta', $validated['sms_template_order_confirm_ta'] ?? '', 'sms');
        Setting::set('sms_template_order_shipped', $validated['sms_template_order_shipped'] ?? '', 'sms');
        Setting::set('sms_template_order_shipped_ta', $validated['sms_template_order_shipped_ta'] ?? '', 'sms');
        Setting::set('sms_template_order_delivered', $validated['sms_template_order_delivered'] ?? '', 'sms');
        Setting::set('sms_template_order_delivered_ta', $validated['sms_template_order_delivered_ta'] ?? '', 'sms');

        // 4. Email & SMTP (S.No 22)
        Setting::set('admin_email_alert_enabled', $request->boolean('admin_email_alert_enabled') ? '1' : '0', 'email');
        Setting::set('customer_order_email_enabled', $request->boolean('customer_order_email_enabled') ? '1' : '0', 'email');
        Setting::set('admin_notification_email', $validated['admin_notification_email'] ?? Setting::get('admin_notification_email', $validated['email']), 'email');
        if (!empty($validated['mail_mailer'])) {
            Setting::set('mail_mailer', $validated['mail_mailer'], 'email');
        }
        if (!empty($validated['mail_host'])) {
            Setting::set('mail_host', $validated['mail_host'], 'email');
        }
        if (!empty($validated['mail_port'])) {
            Setting::set('mail_port', (string) $validated['mail_port'], 'email');
        }
        if (!empty($validated['mail_encryption'])) {
            Setting::set('mail_encryption', $validated['mail_encryption'], 'email');
        }
        if (!empty($validated['mail_username'])) {
            Setting::set('mail_username', $validated['mail_username'], 'email');
        }
        if (!empty($validated['mail_password'])) {
            Setting::set('mail_password', $validated['mail_password'], 'email');
        }
        Setting::set('mail_from_address', $validated['mail_from_address'] ?? Setting::get('mail_from_address', $validated['email']), 'email');
        Setting::set('mail_from_name', $validated['mail_from_name'] ?? Setting::get('mail_from_name', $validated['brand_name']), 'email');

        Setting::flushCache();

        return back()->with('success', 'Storefront, Payment Gateways, SMS DLT, and SMTP settings saved successfully.');
    }

    /**
     * Test SMS dispatch from Admin Settings page.
     */
    public function testSms(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'min:10', 'max:15'],
        ]);

        $smsService = app(SmsService::class);
        $result = $smsService->sendTestSms($request->phone);

        return response()->json($result);
    }

    /**
     * Test SMTP Email dispatch from Admin Settings page.
     */
    public function testEmail(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $orderNotif = app(OrderNotificationService::class);
        $result = $orderNotif->sendTestEmail($request->email);

        return response()->json($result);
    }
}
