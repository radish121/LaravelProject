<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // create a review, or replace the customer's existing one
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        if (! $product->wasPurchasedBy($user)) {
            return back()->withErrors(['review' => 'Only customers who bought this product can review it.']);
        }

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->reviews()->updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('review_success', 'Thanks, your review has been saved.');
    }

    public function destroy(Request $request, Product $product, Review $review)
    {
        abort_unless($review->product_id === $product->id, 404);

        // the owner or an admin can delete
        abort_unless(
            $review->user_id === $request->user()->id || $request->user()->role === 'admin',
            403
        );

        $review->delete();

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('review_success', 'Review deleted.');
    }
}
