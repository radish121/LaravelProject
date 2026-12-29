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
    private function rules(Request $request): array
    {
        $isNewCategory = $request->input('category_id') === 'new';

        return [
            'name'          => 'required|string|max:255',
            'short_desc'    => 'nullable|string|max:255',
            'description'   => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'material'      => 'nullable|string|max:255',
            'category_id'   => $isNewCategory ? 'required' : 'required|exists:categories,id',
            // "All" is reserved by the shop's category filter
            'new_category'  => $isNewCategory ? ['required', 'string', 'max:255', 'not_regex:/^all$/i'] : ['exclude'],
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sizes'         => 'required|array|min:1',
            'sizes.*.size'  => 'required|string|max:50|distinct',
            'sizes.*.stock' => 'required|integer|min:0',
        ];
    }

    // swap "new" for a real category id, reusing a category with the same name
    private function resolveCategory(array $data): array
    {
        if ($data['category_id'] === 'new') {
            $name = $data['new_category'];
            $category = Category::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first()
                ?? Category::forceCreate(['name' => $name]);
            $data['category_id'] = $category->id;
        }
        unset($data['new_category']);

        return $data;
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

   public function index(Request $request)
{
    $query = Product::with(['category', 'stocks'])
        ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
            ->where('name', 'like', "%{$s}%")
            ->orWhere('material', 'like', "%{$s}%")))
        ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
        ->when($request->stock === 'low', fn ($q) => $q->whereHas('stocks',
            fn ($s) => $s->where('stock', '>', 0)->where('stock', '<=', 5)))
        ->when($request->stock === 'out', fn ($q) => $q->whereHas('stocks',
            fn ($s) => $s->where('stock', 0)));

    switch ($request->sort) {
        case 'name':       $query->orderBy('name');        break;
        case 'price_asc':  $query->orderBy('price');       break;
        case 'price_desc': $query->orderByDesc('price');   break;
        case 'oldest':     $query->orderBy('id');          break;
        default:           $query->orderByDesc('id');      // newest first
    }

    $products   = $query->paginate(10)->withQueryString();
    $categories = Category::orderBy('name')->get();

    return view('Admin.products.index', compact('products', 'categories'));
}
    public function store(Request $request)
    {
        $data = $this->resolveCategory($request->validate($this->rules($request), ['new_category.not_regex' => '"All" cannot be used as a category name.']));

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create(collect($data)->except('sizes')->all());
        $this->syncStocks($product, $data['sizes']);

        return redirect()->route('admin.products.index')->with('success', 'Product added.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->resolveCategory($request->validate($this->rules($request), ['new_category.not_regex' => '"All" cannot be used as a category name.']));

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