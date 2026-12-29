<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        // "Pending" = items still in the cart (not checked out yet)
        $cartItems = in_array($status, [null, 'pending'], true)
            ? CartItem::with('product')->where('user_id', $request->user()->id)->get()->filter(fn ($i) => $i->product)
            : collect();

        $orders = $request->user()->orders()
            ->withSum('items', 'quantity')
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($status === 'pending', fn ($q) => $q->whereRaw('1 = 0'))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('orders.index', [
            'orders'   => $orders,
            'cartItems' => $cartItems,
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
