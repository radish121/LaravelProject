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
    $q      = trim($request->query('q', ''));

    $orders = Order::with('user')
        ->when(in_array($status, Order::STATUSES), fn ($query) => $query->where('status', $status))
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('id', ltrim($q, '#'))
                  ->orWhere('shipping_name', 'like', "%{$q}%")
                  ->orWhereHas('user', function ($u) use ($q) {
                      $u->where('email', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%");
                  });
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    // counts for the status tabs
    $counts = Order::selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    return view('Admin.orders.index', [
        'orders'   => $orders,
        'statuses' => Order::STATUSES,
        'current'  => $status,
        'q'        => $q,
        'counts'   => $counts,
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