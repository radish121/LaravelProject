<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Display the form for creating a review
    public function create(Product $product)
    {
        // Only customers with completed purchases can review
        abort_unless($product->wasPurchasedBy(auth()->user()), 403);

        // Prevent duplicate reviews
        $existingReview = $product->reviews()
            ->where('user_id', auth()->id())
            ->exists();

        abort_if($existingReview, 403);

        return view('reviews.create', compact('product'));
    }

    // Store a new review
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        // Check purchase eligibility
        if (! $product->wasPurchasedBy($user)) {
            return back()->withErrors([
                'review' => 'Only customers who bought this product can review it.'
            ]);
        }

        // Prevent duplicate reviews
        $existingReview = $product->reviews()
            ->where('user_id', $user->id)
            ->exists();

        if ($existingReview) {
            abort(403);
        }

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->reviews()->create([
            'user_id' => $user->id,
            ...$data,
        ]);

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('success', 'Thanks, your review has been saved.');
    }

    // Display the form for editing an existing review
    public function edit(Product $product, Review $review)
    {
        // Ensure the review belongs to this product
        abort_unless($review->product_id === $product->id, 404);

        // Only the review owner can edit
        abort_unless($review->user_id === auth()->id(), 403);

        // Check purchase eligibility
        abort_unless($product->wasPurchasedBy(auth()->user()), 403);

        return view('reviews.edit', compact('product', 'review'));
    }

    // Update an existing review
    public function update(Request $request, Product $product, Review $review)
    {
        // Ensure the review belongs to this product
        abort_unless($review->product_id === $product->id, 404);

        // Only the review owner can update
        abort_unless($review->user_id === $request->user()->id, 403);

        // Check purchase eligibility
        abort_unless($product->wasPurchasedBy($request->user()), 403);

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $review->update($data);

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('success', 'Your review has been updated.');
    }

    // Delete an existing review
    public function destroy(Request $request, Product $product, Review $review)
    {
        // Ensure the review belongs to this product
        abort_unless($review->product_id === $product->id, 404);

        // The owner or an admin can delete
        abort_unless(
            $review->user_id === $request->user()->id ||
            $request->user()->role === 'admin',
            403
        );

        $review->delete();

        return redirect()->to(route('products.show', $product) . '#reviews')
            ->with('success', 'Review deleted.');
    }
}