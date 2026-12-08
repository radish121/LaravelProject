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

        // all type of sorts available
        $sorts = [
            'newest'     => 'Newest',
            'price_asc'  => 'Price, low to high',
            'price_desc' => 'Price, high to low',
            'name'       => 'Name, A to Z',
        ];

        // default sort when first loading the site
        $sort = (string) $request->query('sort', 'newest');

        // if the sort doesnt exist, default to newest
        if (! array_key_exists($sort, $sorts)) {
            $sort = 'newest';
        }

        // set the sorting column and direction based on the selected option.
        [$column, $direction] = match ($sort) {
            'price_asc'  => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'name'       => ['name', 'asc'],
            default      => ['id', 'desc'],
        };

        $products = Product::query()
            ->when($cat !== 'All', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('name', $cat)))
            ->orderBy($column, $direction)
            ->get();
        
        // return to view for use in blade.php
        return view('product-catalogue', compact('categories', 'cat', 'sorts', 'sort', 'products')); 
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
