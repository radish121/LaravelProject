<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = $request->user()->orders()
            ->withSum('items', 'quantity')
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('orders.index', [
            'orders'   => $orders,
            'current'  => $status,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Request $request, Order $order)
    {
        // customers can only open their own orders
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}
