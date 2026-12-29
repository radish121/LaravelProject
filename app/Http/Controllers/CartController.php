<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    private const SESSION_KEY = 'cart';

    public function index(): View
    {
        if (Auth::check()) {
            $this->mergeSessionCartIntoDb(Auth::id());

            $cartItems = CartItem::with('product.stocks')
                ->where('user_id', Auth::id())
                ->get();

            $items = [];
            $subtotal = 0.0;

            foreach ($cartItems as $row) {
                $product = $row->product;
                if (! $product) {
                    continue;
                }

                $stockRow = $product->stocks->firstWhere('size', $row->size);
                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * (int) $row->quantity;
                $subtotal += $lineTotal;

                $items[] = [
                    'key' => (string) $row->id,
                    'product' => $product,
                    'size' => $row->size,
                    'quantity' => (int) $row->quantity,
                    'max_stock' => $stockRow ? (int) $stockRow->stock : null,
                    'stock_missing' => $product->stocks->isNotEmpty() && ! $stockRow,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            return view('cart.index', [
                'items' => $items,
                'subtotal' => $subtotal,
            ]);
        }

        $cart = session(self::SESSION_KEY, []);
        $items = [];
        $missingEntries = [];
        $subtotal = 0.0;

        foreach ($cart as $itemKey => $entry) {
            $productId = $entry['product_id'] ?? null;
            $product = $productId ? Product::with('stocks')->find($productId) : null;

            if (! $product) {
                $missingEntries[] = $entry['name'] ?? "Product #{$productId}";
                unset($cart[$itemKey]);
                continue;
            }

            $size = (string) ($entry['size'] ?? 'Default');
            $quantity = max(1, (int) ($entry['quantity'] ?? 1));
            $stockRow = $product->stocks->firstWhere('size', $size);
            $unitPrice = (float) $product->price;
            $lineTotal = $unitPrice * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'key' => $itemKey,
                'product' => $product,
                'size' => $size,
                'quantity' => $quantity,
                'max_stock' => $stockRow ? (int) $stockRow->stock : null,
                'stock_missing' => $product->stocks->isNotEmpty() && ! $stockRow,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        if (! empty($missingEntries)) {
            session([self::SESSION_KEY => $cart]);
            session()->flash(
                'warning',
                'Some items were removed from your cart because they are no longer available: ' . implode(', ', $missingEntries) . '.'
            );
        }

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'size' => ['nullable', 'string', 'max:50'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $request->merge([
            'product_id' => $product->id,
            'size' => $validated['size'] ?? null,
            'quantity' => $validated['quantity'] ?? 1,
        ]);

        return $this->store($request);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:50'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::with('stocks')->findOrFail($validated['product_id']);
        $quantityToAdd = (int) ($validated['quantity'] ?? 1);
        $size = $validated['size'] ?: ($product->stocks->first()?->size ?? 'Default');

        $stockRow = ProductStock::where('product_id', $product->id)
            ->where('size', $size)
            ->first();

        if ($stockRow && (int) $stockRow->stock < $quantityToAdd) {
            return back()->withInput()->withErrors([
                'quantity' => "Only {$stockRow->stock} left in stock for size {$size}.",
            ]);
        }

        if (Auth::check()) {
            $item = CartItem::firstOrNew([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'size' => $size,
            ]);

            $newQty = (int) ($item->quantity ?? 0) + $quantityToAdd;
            if ($stockRow && (int) $stockRow->stock < $newQty) {
                return back()->withInput()->withErrors([
                    'quantity' => "You already have {$item->quantity} in your cart; only {$stockRow->stock} available for size {$size}.",
                ]);
            }

            if ($newQty > 99) {
                return back()->withInput()->withErrors([
                    'quantity' => 'You can only have up to 99 of each item in your cart.',
                ]);
            }

            $item->quantity = $newQty;
            $item->save();
        } else {
            $cart = session(self::SESSION_KEY, []);
            $itemKey = base64_encode($product->id . '|' . $size);
            $currentQty = (int) ($cart[$itemKey]['quantity'] ?? 0);
            $newQty = $currentQty + $quantityToAdd;

            if ($stockRow && (int) $stockRow->stock < $newQty) {
                return back()->withInput()->withErrors([
                    'quantity' => "You already have {$currentQty} in your cart; only {$stockRow->stock} available for size {$size}.",
                ]);
            }

            if ($newQty > 99) {
                return back()->withInput()->withErrors([
                    'quantity' => 'You can only have up to 99 of each item in your cart.',
                ]);
            }

            $cart[$itemKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'size' => $size,
                'quantity' => $newQty,
            ];

            session([self::SESSION_KEY => $cart]);
        }

        return back()->with('success', "{$product->name} ({$size}) added to cart.");
    }

    public function update(Request $request, string $itemKey): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $newQty = (int) $validated['quantity'];

        if (Auth::check()) {
            $item = CartItem::where('user_id', Auth::id())->where('id', $itemKey)->first();
            if (! $item) {
                return redirect()->route('cart.index')->withErrors(['cart' => 'Item not found in cart.']);
            }

            if ($newQty === 0) {
                $item->delete();
                return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
            }

            $stockRow = ProductStock::where('product_id', $item->product_id)
                ->where('size', $item->size)
                ->first();

            if ($stockRow && (int) $stockRow->stock < $newQty) {
                return redirect()->route('cart.index')->withErrors([
                    'quantity' => "Only {$stockRow->stock} left in stock for size {$item->size}.",
                ]);
            }

            $item->update(['quantity' => $newQty]);
            return redirect()->route('cart.index')->with('success', 'Cart updated.');
        }

        $cart = session(self::SESSION_KEY, []);
        if (! isset($cart[$itemKey])) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Item not found in cart.']);
        }

        if ($newQty === 0) {
            unset($cart[$itemKey]);
            session([self::SESSION_KEY => $cart]);
            return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
        }

        $productId = (int) $cart[$itemKey]['product_id'];
        $size = (string) $cart[$itemKey]['size'];
        $stockRow = ProductStock::where('product_id', $productId)->where('size', $size)->first();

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
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->where('id', $itemKey)->delete();
            return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
        }

        $cart = session(self::SESSION_KEY, []);
        unset($cart[$itemKey]);
        session([self::SESSION_KEY => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    private function mergeSessionCartIntoDb(int $userId): void
    {
        $cart = session(self::SESSION_KEY, []);
        if (empty($cart)) {
            return;
        }

        foreach ($cart as $entry) {
            $productId = (int) ($entry['product_id'] ?? 0);
            if (! $productId || ! Product::whereKey($productId)->exists()) {
                continue;
            }

            $size = (string) ($entry['size'] ?? 'Default');
            $qty = max(1, (int) ($entry['quantity'] ?? 1));

            $item = CartItem::firstOrNew([
                'user_id' => $userId,
                'product_id' => $productId,
                'size' => $size,
            ]);

            $item->quantity = (int) ($item->quantity ?? 0) + $qty;
            $item->save();
        }

        session()->forget(self::SESSION_KEY);
    }
}
