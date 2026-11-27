<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enquiry::latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->status === 'read') {
                $query->where('is_read', true);
            }
        }

        $enquiries = $query->paginate(15)->withQueryString();
        $unreadCount = Enquiry::where('is_read', false)->count();

        return view('admin.enquiries.index', compact('enquiries', 'unreadCount'));
    }

    public function markRead($id): RedirectResponse
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->update(['is_read' => true]);

        return back()->with('success', 'Enquiry marked as read.');
    }

    public function destroy($id): RedirectResponse
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
