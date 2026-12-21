<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    private const SESSION_KEY = 'cart';

    public function index(): View
    {
        $cart = session(self::SESSION_KEY, []);
        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $itemKey => $entry) {
            $product = Product::find($entry['product_id'] ?? null);
            if (! $product) {
                continue;
            }

            $size = (string) ($entry['size'] ?? 'Default');
            $quantity = max(1, (int) ($entry['quantity'] ?? 1));

            $stockRow = ProductStock::where('product_id', $product->id)
                ->where('size', $size)
                ->first();

            $maxStock = $stockRow ? (int) $stockRow->stock : null;
            $unitPrice = (float) $product->price;
            $lineTotal = $unitPrice * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'key' => $itemKey,
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'max_stock' => $maxStock,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
{
    $validated = $request->validate([
        'size'     => ['nullable', 'string', 'max:50'],
        'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
    ]);

    $request->merge([
        'product_id' => $product->id,
        'size'       => $validated['size'] ?? null,
        'quantity'   => $validated['quantity'] ?? 1,
    ]);

    return $this->store($request);
}


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:50'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::with('stocks')->findOrFail($validated['product_id']);
        $quantityToAdd = (int) ($validated['quantity'] ?? 1);

        $requestedSize = $validated['size'] ?? null;
        if (! $requestedSize) {
            $firstStock = $product->stocks->first();
            $requestedSize = $firstStock ? $firstStock->size : 'Default';
        }

        $stockRow = ProductStock::where('product_id', $product->id)
            ->where('size', $requestedSize)
            ->first();

        if ($stockRow && (int) $stockRow->stock < $quantityToAdd) {
            return back()->withErrors([
                'quantity' => "Only {$stockRow->stock} left in stock for size {$requestedSize}.",
            ]);
        }

        $cart = session(self::SESSION_KEY, []);
        $itemKey = base64_encode($product->id . '|' . $requestedSize);
        $currentQty = (int) ($cart[$itemKey]['quantity'] ?? 0);
        $newQty = $currentQty + $quantityToAdd;

        if ($stockRow && (int) $stockRow->stock < $newQty) {
            return back()->withErrors([
                'quantity' => "You already have {$currentQty} in your cart; only {$stockRow->stock} available for size {$requestedSize}.",
            ]);
        }

        $cart[$itemKey] = [
            'product_id' => $product->id,
            'size' => $requestedSize,
            'quantity' => $newQty,
        ];

        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', "{$product->name} ({$requestedSize}) added to cart.");
    }

    public function update(Request $request, string $itemKey): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = session(self::SESSION_KEY, []);
        if (! isset($cart[$itemKey])) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Item not found in cart.']);
        }

        $newQty = (int) $validated['quantity'];
        if ($newQty === 0) {
            unset($cart[$itemKey]);
            session([self::SESSION_KEY => $cart]);
            return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
        }

        $productId = (int) $cart[$itemKey]['product_id'];
        $size = (string) $cart[$itemKey]['size'];

        $stockRow = ProductStock::where('product_id', $productId)
            ->where('size', $size)
            ->first();

        if ($stockRow && (int) $stockRow->stock < $newQty) {
            return redirect()->route('cart.index')->withErrors([
                'quantity' => "Only {$stockRow->stock} left in stock for size {$size}.",
            ]);
        }

        $cart[$itemKey]['quantity'] = $newQty;
        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function destroy(string $itemKey): RedirectResponse
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$itemKey]);
        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
