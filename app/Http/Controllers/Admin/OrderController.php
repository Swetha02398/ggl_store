<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\OrderStatusHistory;
use App\Services\Shared\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display Orders List with comprehensive filters.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['items', 'payments'])->latest();

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Payment Status Filter
        if ($request->filled('payment_status')) {
            $payStatus = $request->payment_status;
            $query->whereHas('payments', function ($q) use ($payStatus) {
                $q->where('status', $payStatus);
            });
        }

        // Date Range Filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $query->paginate(10)->withQueryString();

        // Quick Stats for Top Bar
        $stats = [
            'total_orders' => Order::count(),
            'confirmed' => Order::where('status', 'Confirmed')->count(),
            'packed' => Order::where('status', 'Packed')->count(),
            'shipped' => Order::where('status', 'Shipped')->count(),
            'delivered' => Order::where('status', 'Delivered')->count(),
            'total_revenue' => Order::whereHas('payments', fn($p) => $p->where('status', 'paid'))->sum('total'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display Order Detail.
     */
    public function show($id): View
    {
        $order = Order::with(['items.product.images', 'statusHistory.admin', 'payments'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update Order Fulfillment Status and Log History.
     */
    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:Confirmed,Packed,Shipped,Delivered,Cancelled'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $oldStatus = $order->status;
        $order->status = $validated['status'];
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'admin_id' => Auth::guard('admin')->id(),
            'status' => $validated['status'],
            'comment' => $validated['comment'] ?? "Status updated from {$oldStatus} to {$validated['status']} by admin.",
        ]);

        // Send Order Status Email to Customer (S.No 22)
        try {
            $orderNotif = app(\App\Services\Shared\OrderNotificationService::class);
            $orderNotif->sendCustomerOrderStatusUpdate($order, $validated['status'], $validated['comment'] ?? null);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Status update Email failed for order {$order->order_number}: " . $e->getMessage());
        }

        // Send Order Status SMS (S.No 21)
        try {
            $smsService = app(SmsService::class);
            if ($validated['status'] === 'Shipped') {
                $smsService->sendOrderShipped($order, $order->tracking_number, $order->courier_name);
            } elseif ($validated['status'] === 'Delivered') {
                $smsService->sendOrderDelivered($order);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Status update SMS failed for order {$order->order_number}: " . $e->getMessage());
        }

        return back()->with('success', "Order #{$order->order_number} status updated to {$validated['status']}.");
    }

    /**
     * Print-friendly Packing Slip / Invoice.
     */
    public function printSlip($id): View
    {
        $order = Order::with(['items', 'payments'])->findOrFail($id);

        return view('admin.orders.print', compact('order'));
    }

    /**
     * Permanently remove the order and its related records.
     */
    public function destroy(int $id, Request $request)
    {
        $order = Order::findOrFail($id);
        $orderNumber = $order->order_number;

        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->statusHistory()->delete();
            $order->payments()->delete();
            $order->delete();
        });

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Order #{$orderNumber} has been deleted successfully.",
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', "Order #{$orderNumber} has been deleted successfully.");
    }
}
