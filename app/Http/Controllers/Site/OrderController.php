<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Customer Orders History.
     */
    public function history(Request $request): View
    {
        $userId = Auth::guard('web')->id();

        $orders = Order::where('user_id', $userId)
            ->with(['items.product.primaryImage', 'payments'])
            ->latest()
            ->paginate(10);

        return view('site.orders.history', compact('orders'));
    }

    /**
     * Customer Order Detail with Visual Status Stepper & Courier Tracking.
     */
    public function show(string $orderNumber): View
    {
        $userId = Auth::guard('web')->id();

        $order = Order::where('order_number', $orderNumber)
            ->where(function ($query) use ($userId) {
                // If user is authenticated, ensure it's their order
                if ($userId) {
                    $query->where('user_id', $userId);
                }
            })
            ->with(['items.product.primaryImage', 'statusHistory', 'payments'])
            ->firstOrFail();

        return view('site.orders.show', compact('order'));
    }
}
