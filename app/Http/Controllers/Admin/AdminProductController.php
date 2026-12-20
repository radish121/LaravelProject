<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'short_desc'    => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'material'      => 'nullable|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sizes'         => 'required|array|min:1',
            'sizes.*.size'  => 'required|string|max:50|distinct',
            'sizes.*.stock' => 'required|integer|min:0',
        ];
    }

    // create/update one product_stocks row per size, remove sizes that were deleted in the form
    private function syncStocks(Product $product, array $sizes): void
    {
        $keep = [];
        foreach ($sizes as $row) {
            $product->stocks()->updateOrCreate(
                ['size' => $row['size']],
                ['stock' => $row['stock']]
            );
            $keep[] = $row['size'];
        }
        $product->stocks()->whereNotIn('size', $keep)->delete();
    }

    public function index()
    {
        $products   = Product::with(['category', 'stocks'])->latest()->paginate(10);
        $categories = Category::orderBy('name')->get();

        return view('Admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create(collect($data)->except('sizes')->all());
        $this->syncStocks($product, $data['sizes']);

        return redirect()->route('admin.products.index')->with('success', 'Product added.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']); // keep the old image
        }

        $product->update(collect($data)->except('sizes')->all());
        $this->syncStocks($product, $data['sizes']);

        return redirect()->route('admin.products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        try {
            DB::transaction(function () use ($product) {
                $product->stocks()->delete();
                $product->delete();
            });
        } catch (QueryException $e) {
            return back()->with('error', 'Cannot delete: this product is used in orders, carts or reviews.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}