<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['items', 'payments'])->latest();

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20)->withQueryString();

        // Summary Statistics for the filtered scope
        $statsQuery = Order::query();
        if ($request->filled('from_date')) {
            $statsQuery->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $statsQuery->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('status')) {
            $statsQuery->where('status', $request->status);
        }

        $totalOrders = (clone $statsQuery)->count();
        $totalRevenue = (clone $statsQuery)->whereHas('payments', fn($p) => $p->where('status', 'paid'))->sum('total');
        $avgOrderValue = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

        return view('admin.reports.index', compact('orders', 'totalOrders', 'totalRevenue', 'avgOrderValue'));
    }

    public function exportCsv(Request $request): \Illuminate\Http\Response
    {
        $query = Order::with(['items', 'payments'])->latest();

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->get();
        $fileName = 'ggl-orders-report-' . date('Y-m-d-His') . '.csv';

        $handle = fopen('php://temp', 'r+');
        // UTF-8 BOM for Excel
        fputs($handle, "\xEF\xBB\xBF");

        // Header row
        fputcsv($handle, [
            'Order Number',
            'Date',
            'Customer Name',
            'Customer Phone',
            'Customer Email',
            'Shipping City',
            'Shipping State',
            'Items Count',
            'Subtotal (MRP)',
            'Discount',
            'Grand Total',
            'Fulfillment Status',
            'Payment Status',
            'Courier',
            'AWB / Tracking Number',
        ]);

        foreach ($orders as $order) {
            $payment = $order->payments->first();
            fputcsv($handle, [
                $order->order_number,
                $order->created_at->format('Y-m-d H:i:s'),
                $order->customer_name,
                $order->customer_phone,
                $order->customer_email,
                $order->shipping_city,
                $order->shipping_state,
                $order->items->sum('quantity'),
                $order->subtotal,
                $order->discount,
                $order->total,
                $order->status,
                $payment?->status ?? 'pending',
                $order->courier_name ?? 'N/A',
                $order->tracking_number ?? 'N/A',
            ]);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response($csvContent, 200, $headers);
    }
}
