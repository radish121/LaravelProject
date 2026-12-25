<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductStock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const SESSION_KEY = 'cart';
    private const SHIPPING_FEE = 5.00;

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart is empty.']);
        }

        [$items, $subtotal] = $this->buildCartSummary($cartItems);
        if (empty($items)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Your cart items are no longer available.']);
        }

        $shippingFee = self::SHIPPING_FEE;
        $total = $subtotal + $shippingFee;

        return view('checkout.index', [
            'user' => $user,
            'items' => $items,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_name'    => ['required', 'string', 'max:150'],
            'shipping_phone'   => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', 'string', 'in:fpx,card,e_wallet,cod'],
        ]);

        $user = $request->user();

        try {
            $order = DB::transaction(function () use ($validated, $user) {
                $cartItems = CartItem::with('product')
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Your cart is empty.',
                    ]);
                }

                $subtotal = 0.0;
                $orderLines = [];

                foreach ($cartItems as $row) {
                    $product = $row->product;
                    if (! $product) {
                        throw ValidationException::withMessages([
                            'cart' => 'One of the products in your cart no longer exists.',
                        ]);
                    }

                    $size = (string) $row->size;
                    $qty = max(1, (int) $row->quantity);

                    $stockRow = ProductStock::where('product_id', $product->id)
                        ->where('size', $size)
                        ->lockForUpdate()
                        ->first();

                    if ($stockRow) {
                        if ((int) $stockRow->stock < $qty) {
                            throw ValidationException::withMessages([
                                'cart' => "Insufficient stock for {$product->name} ({$size}). Available: {$stockRow->stock}.",
                            ]);
                        }
                        $stockRow->decrement('stock', $qty);
                    }

                    $unitPrice = (float) $product->price;
                    $subtotal += $unitPrice * $qty;

                    $orderLines[] = [
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'price' => $unitPrice,
                        'size' => $size,
                    ];
                }

                $shippingFee = self::SHIPPING_FEE;
                $total = $subtotal + $shippingFee;

                // Change 'paid' to 'pending' if your team wants admin approval before marking paid.
                $status = $validated['payment_method'] === 'cod' ? 'pending' : 'paid';

                $order = Order::create([
                    'user_id' => $user->id,
                    'status' => $status,
                    'total' => $total,
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_fee' => $shippingFee,
                    'payment_method' => $validated['payment_method'],
                ]);

                foreach ($orderLines as $line) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $line['product_id'],
                        'quantity' => $line['quantity'],
                        'price' => $line['price'],
                        'size' => $line['size'],
                    ]);
                }

                // Remember phone and address for next time
                $user->update([
                    'name'   => $validated['shipping_name'],
                    'phone'   => $validated['shipping_phone'],
                    'address' => $validated['shipping_address'],
                ]);

                CartItem::where('user_id', $user->id)->delete();

                return $order;
            });
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')->withErrors($e->errors());
        }

        session()->forget(self::SESSION_KEY);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order #{$order->id} placed successfully!");
    }

    private function buildCartSummary($cartItems): array
    {
        $items = [];
        $subtotal = 0.0;

        foreach ($cartItems as $row) {
            $product = $row->product;
            if (! $product) {
                continue;
            }

            $size = (string) $row->size;
            $quantity = max(1, (int) $row->quantity);
            $unitPrice = (float) $product->price;
            $lineTotal = $unitPrice * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        return [$items, $subtotal];
    }
}
