<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Enquiry;
use App\Models\Shared\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $contact = [
            'address' => Setting::get('address', '63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001'),
            'phone_1' => Setting::get('phone_1', '8089881225'),
            'phone_2' => Setting::get('phone_2', '8189828844'),
            'email' => Setting::get('email', 'sreekarkuvelagencies@gmail.com'),
            'support_email' => Setting::get('support_email', 'support@gglproducts.com'),
            'owner' => Setting::get('owner_name', 'Subha'),
            'gstin' => Setting::get('gstin', '33FWSPS1961M1ZN'),
            'fssai' => Setting::get('fssai_licence', '12423008000456'),
        ];

        return view('site.pages.contact', compact('contact'));
    }

    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\s\-]{10,15}$/'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => $validated['subject'] ?? 'Website Contact Message',
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Thank you for reaching out to Golden Green Leaf! Our customer team in Pudukkottai will get in touch with you shortly.');
    }
}
