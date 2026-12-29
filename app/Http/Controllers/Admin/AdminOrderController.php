<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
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

    // pending = carts not checked out yet, one per customer
    $carts = CartItem::with(['user', 'product'])
        ->when($q !== '', fn ($query) => $query->whereHas('user', fn ($u) => $u
            ->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))))
        ->latest('updated_at')
        ->get()
        ->groupBy('user_id');

    return view('Admin.orders.index', [
        'carts'    => $carts,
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
            'statuses' => array_diff(Order::STATUSES, ['pending']),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_diff(Order::STATUSES, ['pending']))],
        ]);

        $order->update($data);

        return back()->with('success', 'Order #' . $order->id . ' status updated to ' . ucfirst($data['status']) . '.');
    }
}