<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingController extends Controller
{
    /**
     * Display Shipping Charges & Delivery configuration page.
     */
    public function index(): View
    {
        $shipping = [
            'shipping_fee_default' => Setting::get('shipping_fee_default', '0.00'),
            'shipping_free_threshold' => Setting::get('shipping_free_threshold', '499.00'),
            'shipping_enable_free' => Setting::get('shipping_enable_free', '1'),
            'shipping_estimated_days' => Setting::get('shipping_estimated_days', '2 - 4 Business Days in TN, 4 - 7 Days across India'),
            'shipping_estimated_days_ta' => Setting::get('shipping_estimated_days_ta', 'தமிழ்நாட்டிற்குள் 2 - 4 வேலை நாட்கள், பிற மாநிலங்களுக்கு 4 - 7 நாட்கள்'),
            'shipping_notes' => Setting::get('shipping_notes', 'All orders are safely packed and dispatched via trusted courier partners (ST Courier / Professional / DTDC).'),
            'shipping_couriers' => Setting::get('shipping_couriers', 'ST Courier, Professional Courier, DTDC, India Post Speed Post'),
        ];

        return view('admin.shipping.index', compact('shipping'));
    }

    /**
     * Update Shipping Charges & Delivery settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_fee_default' => ['required', 'numeric', 'min:0'],
            'shipping_free_threshold' => ['required', 'numeric', 'min:0'],
            'shipping_enable_free' => ['nullable', 'boolean'],
            'shipping_estimated_days' => ['nullable', 'string', 'max:255'],
            'shipping_estimated_days_ta' => ['nullable', 'string', 'max:255'],
            'shipping_notes' => ['nullable', 'string', 'max:500'],
            'shipping_couriers' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::set('shipping_fee_default', number_format((float)$validated['shipping_fee_default'], 2, '.', ''), 'shipping');
        Setting::set('shipping_free_threshold', number_format((float)$validated['shipping_free_threshold'], 2, '.', ''), 'shipping');
        Setting::set('shipping_enable_free', $request->boolean('shipping_enable_free') ? '1' : '0', 'shipping');
        if ($request->has('shipping_estimated_days')) {
            Setting::set('shipping_estimated_days', $request->input('shipping_estimated_days', ''), 'shipping');
        }
        if ($request->has('shipping_estimated_days_ta')) {
            Setting::set('shipping_estimated_days_ta', $request->input('shipping_estimated_days_ta', ''), 'shipping');
        }
        if ($request->has('shipping_notes')) {
            Setting::set('shipping_notes', $request->input('shipping_notes', ''), 'shipping');
        }
        if ($request->has('shipping_couriers')) {
            Setting::set('shipping_couriers', $request->input('shipping_couriers', ''), 'shipping');
        }

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping charges and delivery configurations updated successfully.');
    }
}
