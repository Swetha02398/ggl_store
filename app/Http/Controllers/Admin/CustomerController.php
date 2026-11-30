<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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

    public function store(Request $request)
    {
        if ($request->filled('phone')) {
            $cleaned = preg_replace('/[\s\-\(\)\+]/', '', (string)$request->phone);
            if (strlen($cleaned) === 12 && str_starts_with($cleaned, '91')) {
                $cleaned = substr($cleaned, 2);
            }
            $request->merge(['phone' => $cleaned]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'password' => ['required', 'string', 'min:6'],
            'locale' => ['nullable', 'string', 'in:en,ta'],
            'is_active' => ['nullable'],
        ], [
            'name.required' => 'Customer name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.regex' => 'Please enter a valid email address (e.g. name@example.com).',
            'email.unique' => 'This email address is already registered to another customer.',
            'phone.regex' => 'Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must contain at least 6 characters.',
        ]);

        $customer = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'password' => Hash::make($validated['password']),
            'locale' => $validated['locale'] ?? 'en',
            'is_active' => $request->boolean('is_active'),
            'email_verified_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Customer \"{$customer->name}\" created successfully.",
                'customer' => $customer,
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', "Customer \"{$customer->name}\" has been created successfully.");
    }

    public function update(Request $request, int $id)
    {
        $customer = User::findOrFail($id);

        if ($request->filled('phone')) {
            $cleaned = preg_replace('/[\s\-\(\)\+]/', '', (string)$request->phone);
            if (strlen($cleaned) === 12 && str_starts_with($cleaned, '91')) {
                $cleaned = substr($cleaned, 2);
            }
            $request->merge(['phone' => $cleaned]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', 'unique:users,email,' . $customer->id],
            'phone' => ['nullable', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'password' => ['nullable', 'string', 'min:6'],
            'locale' => ['nullable', 'string', 'in:en,ta'],
            'is_active' => ['nullable'],
        ], [
            'name.required' => 'Customer name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.regex' => 'Please enter a valid email address (e.g. name@example.com).',
            'email.unique' => 'This email address is already registered to another customer.',
            'phone.regex' => 'Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9.',
            'password.min' => 'Password must contain at least 6 characters.',
        ]);

        $data = [
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            'locale' => $validated['locale'] ?? $customer->locale ?? 'en',
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $customer->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Customer \"{$customer->name}\" updated successfully.",
                'customer' => $customer,
            ]);
        }

        return redirect()->back()->with('success', "Customer \"{$customer->name}\" has been updated successfully.");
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
