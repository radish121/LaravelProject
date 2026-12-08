<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get(); // get all category from db

        $cat = (string) $request->query('cat', 'All'); // retrieve all products by default

        // checks whether the selected category actually exists in the db, if not, default to All
        if ($cat !== 'All' && ! $categories->contains('name', $cat)) {
            $cat = 'All';
        }

        $products = Product::query()
            ->when($cat !== 'All', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('name', $cat)))
            ->orderByDesc('id')
            ->get();
        

        return view('product-catalogue', compact('categories', 'cat', 'products'));
    }

    public function createProduct(Request $request){
        // validate incoming request data
        $incomingFields = $request->validate([
            'name' => 'required|string|max:255',
            'short_desc' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'material' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
        ]);

        // handle image upload 
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $incomingFields['image'] = $imagePath;
        }

        // create new product in the database
        Product::create($incomingFields);

        return redirect('/');
        
        // return redirect()->back()->with('success', 'Product created successfully!');
    }
}
