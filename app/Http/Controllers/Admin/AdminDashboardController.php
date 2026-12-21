<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductStock;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $paid = ['paid', 'shipped', 'completed'];   // statuses that count as real sales

        // stat cards
        $totalSales     = Order::whereIn('status', $paid)->sum('total');
        $totalOrders    = Order::count();
        $pendingOrders  = Order::where('status', 'pending')->count();
        $lowStockCount  = ProductStock::where('stock', '<=', 5)->count();

        // sales for the last 14 days (days with no sales show as 0)
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $raw  = Order::whereIn('status', $paid)
            ->where('created_at', '>=', $days->first())
            ->selectRaw('DATE(created_at) as d, SUM(total) as t')
            ->groupBy('d')
            ->pluck('t', 'd');

        $salesLabels = $days->map(fn ($d) => $d->format('d M'))->all();
        $salesData   = $days->map(fn ($d) => (float) ($raw[$d->toDateString()] ?? 0))->all();

        // orders by status (doughnut chart)
        $statusCounts = Order::select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        // top 5 selling products
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereIn('orders.status', $paid)
            ->select('products.name', DB::raw('SUM(order_items.quantity) as qty'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // low-stock alerts (lowest first)
        $lowStock = ProductStock::with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(10)
            ->get();

        return view('Admin.dashboard.index', compact(
            'totalSales', 'totalOrders', 'pendingOrders', 'lowStockCount',
            'salesLabels', 'salesData', 'statusCounts', 'topProducts', 'lowStock'
        ));
    }
}