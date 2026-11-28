<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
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
            'sms_enabled' => Setting::get('sms_enabled', '1'),
            'logo_light' => Setting::get('logo_light', config('brand.logo_light')),
            'logo_dark' => Setting::get('logo_dark', config('brand.logo_dark')),
            'instagram_url' => Setting::get('instagram_url', 'https://instagram.com/goldengreenleaf'),
            'facebook_url' => Setting::get('facebook_url', 'https://facebook.com/goldengreenleaf'),
            'whatsapp_number' => Setting::get('whatsapp_number', '918089881225'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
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
            'sms_enabled' => ['nullable', 'boolean'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'logo_light_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
            'logo_dark_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:4096'],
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
        Setting::set('sms_enabled', $request->boolean('sms_enabled') ? '1' : '0');
        Setting::set('instagram_url', $validated['instagram_url'] ?? '');
        Setting::set('facebook_url', $validated['facebook_url'] ?? '');
        Setting::set('whatsapp_number', $validated['whatsapp_number'] ?? '');

        Setting::flushCache();

        return back()->with('success', 'Storefront settings and brand assets updated successfully.');
    }
}
