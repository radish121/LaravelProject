<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

        // trim spaces and cap the length
        $q = Str::limit(trim((string) $request->query('q', '')), 50, '');

        // escape % and _ so a user can't use them as wildcards (behave like normal characters)
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $products = Product::query();

        // filter by category
        if ($cat !== 'All') {
            $products->whereHas('category', function ($query) use ($cat) {
                $query->where('name', $cat);
            });
        }

        // search by product name or description
        if ($q !== '') {
            $products->where(function ($query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('short_desc', 'like', $like);
            });
        }

        // apply sorting
        $products = $products->orderBy($column, $direction)->get();
        
        // return to view for use in blade.php
        return view('product-catalogue', compact('categories', 'cat', 'sorts', 'sort', 'q', 'products')); 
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
