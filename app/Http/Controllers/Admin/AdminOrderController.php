<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = Order::with('user')
            ->when(in_array($status, Order::STATUSES), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('Admin.orders.index', [
            'orders'   => $orders,
            'statuses' => Order::STATUSES,
            'current'  => $status,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('Admin.orders.show', [
            'order'    => $order,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update($data);

        return back()->with('success', 'Order #' . $order->id . ' status updated to ' . ucfirst($data['status']) . '.');
    }
}