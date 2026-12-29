<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductStock;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    private const PAID = ['paid', 'shipped', 'completed'];   // statuses that count as real sales

    public function index(Request $request)
    {
        [$from, $to, $range] = $this->resolveRange($request);

        $days = (int) $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1;

        // the period of the same length right before this one (for the "vs previous" badges)
        $prevTo   = $from->copy()->subSecond();
        $prevFrom = $prevTo->copy()->subDays($days - 1)->startOfDay();

        $cur  = $this->periodStats($from, $to);
        $prev = $this->periodStats($prevFrom, $prevTo);

        $change = fn ($c, $p) => $p > 0 ? round((($c - $p) / $p) * 100, 1) : null;
        $deltas = [
            'sales'  => $change($cur['sales'],  $prev['sales']),
            'orders' => $change($cur['orders'], $prev['orders']),
            'avg'    => $change($cur['avg'],    $prev['avg']),
        ];

        // one point per day in the range (days with no orders show as 0)
        $daily = Order::whereBetween('created_at', [$from, $to])
            ->selectRaw(
                'DATE(created_at) as d, COUNT(*) as orders,
                 SUM(CASE WHEN status IN (?,?,?) THEN total ELSE 0 END) as sales',
                self::PAID
            )
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        $salesLabels = [];
        $salesData   = [];
        $orderData   = [];
        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            $row           = $daily[$day->toDateString()] ?? null;
            $salesLabels[] = $day->format('d M');
            $salesData[]   = $row ? (float) $row->sales : 0;
            $orderData[]   = $row ? (int) $row->orders : 0;
        }

        // orders by status (doughnut)
        $statusCounts = Order::whereBetween('created_at', [$from, $to])
            ->select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        // top 5 selling products in the range
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereIn('orders.status', self::PAID)
            ->whereBetween('orders.created_at', [$from, $to])
            ->select('products.id', 'products.name', DB::raw('SUM(order_items.quantity) as qty'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // recent orders in the range
        $recent = Order::whereBetween('created_at', [$from, $to])
            ->latest()
            ->limit(6)
            ->get();

        // low stock is always "right now", it doesn't depend on the date range
        $lowStockCount = ProductStock::where('stock', '<=', 5)->count();
        $lowStock = ProductStock::with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(8)
            ->get();

        return view('Admin.dashboard.index', compact(
            'from', 'to', 'range', 'cur', 'deltas',
            'salesLabels', 'salesData', 'orderData', 'statusCounts',
            'topProducts', 'recent', 'lowStock', 'lowStockCount'
        ));
    }

    // totals for one period
    private function periodStats(Carbon $from, Carbon $to): array
    {
        $paidOrders = Order::whereIn('status', self::PAID)->whereBetween('created_at', [$from, $to]);

        $sales     = (float) (clone $paidOrders)->sum('total');
        $paidCount = (clone $paidOrders)->count();

        return [
            'sales'   => $sales,
            'orders'  => Order::whereBetween('created_at', [$from, $to])->count(),
            'pending' => \App\Models\CartItem::whereBetween('updated_at', [$from, $to])->distinct()->count('user_id'),
            'avg'     => $paidCount ? $sales / $paidCount : 0,
        ];
    }

    // reads ?range=7|14|30|90|month or ?from=...&to=...
    private function resolveRange(Request $request): array
    {
        if ($request->filled('from') && $request->filled('to')) {
            try {
                $from = Carbon::parse($request->input('from'))->startOfDay();
                $to   = Carbon::parse($request->input('to'))->endOfDay();

                if ($from->gt($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }
                if ($from->diffInDays($to) > 365) {
                    $from = $to->copy()->subDays(364)->startOfDay();   // keep the chart readable
                }

                return [$from, $to, 'custom'];
            } catch (\Throwable $e) {
                // bad dates: fall through to the default range
            }
        }

        $range = (string) $request->input('range', '14');
        $to    = now()->endOfDay();

        if ($range === 'month') {
            return [now()->startOfMonth(), $to, 'month'];
        }

        $days = in_array($range, ['7', '14', '30', '90'], true) ? (int) $range : 14;

        return [now()->subDays($days - 1)->startOfDay(), $to, (string) $days];
    }
}