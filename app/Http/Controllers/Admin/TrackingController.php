<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\OrderStatusHistory;
use App\Services\Shared\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    /**
     * Update Courier Name & Tracking Number for an Order.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'courier_name' => ['required', 'string', 'max:100'],
            'tracking_number' => ['required', 'string', 'max:100'],
            'tracking_url' => ['nullable', 'url', 'max:255'],
            'mark_as_shipped' => ['nullable', 'boolean'],
        ]);

        $order->courier_name = $validated['courier_name'];
        $order->tracking_number = $validated['tracking_number'];
        $order->tracking_url = $validated['tracking_url'] ?? null;

        $comment = "Courier tracking info assigned: {$validated['courier_name']} (AWB: {$validated['tracking_number']}).";

        if ($request->boolean('mark_as_shipped') && $order->status !== 'Shipped' && $order->status !== 'Delivered') {
            $order->status = 'Shipped';
            $comment .= " Order automatically advanced to Shipped.";
        }

        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'admin_id' => Auth::guard('admin')->id(),
            'status' => $order->status,
            'comment' => $comment,
        ]);

        // Send Shipped Email & SMS if marked as shipped
        if ($order->status === 'Shipped') {
            try {
                $orderNotif = app(\App\Services\Shared\OrderNotificationService::class);
                $orderNotif->sendCustomerOrderStatusUpdate($order, 'Shipped', $comment);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Tracking update email failed: " . $e->getMessage());
            }

            try {
                app(SmsService::class)->sendOrderShipped($order, $order->tracking_number, $order->courier_name);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Tracking update SMS failed: " . $e->getMessage());
            }
        }

        return back()->with('success', "Shipment details updated successfully for Order #{$order->order_number}.");
    }
}
