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

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $perPage = in_array((int)$request->input('per_page'), [10, 25, 50, 100]) ? (int)$request->input('per_page') : 10;
        $customers = $query->latest()->paginate($perPage)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function toggleStatus(int $id, Request $request)
    {
        $customer = User::findOrFail($id);
        $customer->is_active = !$customer->is_active;
        $customer->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $customer->is_active,
                'status' => $customer->is_active ? 'active' : 'inactive',
                'label' => $customer->is_active ? 'Active' : 'Inactive',
                'message' => "Customer {$customer->name} status set to " . ($customer->is_active ? 'Active' : 'Inactive') . "."
            ]);
        }

        return back()->with('success', "Customer {$customer->name} is now " . ($customer->is_active ? 'Active' : 'Inactive') . ".");
    }

    public function destroy(int $id, Request $request)
    {
        $customer = User::findOrFail($id);
        $name = $customer->name;
        $customer->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Customer \"{$name}\" has been deleted successfully.",
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', "Customer \"{$name}\" has been deleted successfully.");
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
