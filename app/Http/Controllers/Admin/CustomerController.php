<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show($id): View
    {
        $customer = User::findOrFail($id);
        $orders = Order::where('user_id', $customer->id)
            ->with(['items', 'payments'])
            ->latest()
            ->paginate(10);

        $totalSpent = Order::where('user_id', $customer->id)
            ->whereHas('payments', fn($p) => $p->where('status', 'paid'))
            ->sum('total');

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent'));
    }
}
