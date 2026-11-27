<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Order;
use App\Models\Shared\Product;
use App\Models\Shared\ProductVariant;
use App\Models\Shared\Setting;
use App\Models\Shared\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $threshold = (int) Setting::get('low_stock_threshold', 5);

        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('status', ['Confirmed', 'Packed'])->count();
        $totalProducts = Product::count();
        $lowStockCount = ProductVariant::where('stock', '<=', $threshold)->count();
        $totalCustomers = User::count();
        $totalRevenue = Order::whereHas('payments', fn($p) => $p->where('status', 'paid'))->sum('total');

        $recentOrders = Order::with(['items', 'payments'])
            ->latest()
            ->take(8)
            ->get();

        // 7-day orders chart data (Lightweight, pure SVG/Blade bars)
        $chartData = [];
        $maxDailyOrders = 1;

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Order::whereDate('created_at', $date)->count();
            $sales = Order::whereDate('created_at', $date)
                ->whereHas('payments', fn($p) => $p->where('status', 'paid'))
                ->sum('total');

            if ($count > $maxDailyOrders) {
                $maxDailyOrders = $count;
            }

            $chartData[] = [
                'day' => $date->format('D'),
                'date' => $date->format('d M'),
                'count' => $count,
                'sales' => $sales,
            ];
        }

        return view('admin.dashboard.index', compact(
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'lowStockCount',
            'totalCustomers',
            'totalRevenue',
            'recentOrders',
            'chartData',
            'maxDailyOrders'
        ));
    }
}
