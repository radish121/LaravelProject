<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Display the form for creating a review
    public function create(Request $request, Product $product)
    {
        $user = $request->user();

        // Get the order belonging to this user
        $order = Order::where('user_id', $user->id)
            ->findOrFail($request->query('order'));

        // Check whether the product was purchased in this completed order
        abort_unless($product->wasPurchasedBy($user, $order->id), 403);

        // Prevent duplicate reviews for the same product and order
        $existingReview = $product->reviews()
            ->where('user_id', $user->id)
            ->where('order_id', $order->id)
            ->exists();

        abort_if($existingReview, 403);

        return view('reviews.create', compact('product', 'order'));
    }

    // Store a new review
    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        // Get the order belonging to this user
        $request->validate([
            'order_id' => ['required', 'integer'],
        ]);

        $order = Order::where('user_id', $user->id)
            ->findOrFail($request->order_id);

        // Check purchase eligibility for this specific order
        abort_unless($product->wasPurchasedBy($user, $order->id), 403);

        // Prevent duplicate reviews for the same product and order
        $existingReview = $product->reviews()
            ->where('user_id', $user->id)
            ->where('order_id', $order->id)
            ->exists();

        abort_if($existingReview, 403);

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->reviews()->create([
            'user_id' => $user->id,
            'order_id' => $order->id,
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

        // Ensure the review is linked to a valid order
        abort_unless($review->order_id, 403);

        // Check purchase eligibility for the original order
        abort_unless(
            $product->wasPurchasedBy(auth()->user(), $review->order_id),
            403
        );

        $order = Order::findOrFail($review->order_id);

        return view('reviews.edit', compact('product', 'review', 'order'));
    }

    // Update an existing review
    public function update(Request $request, Product $product, Review $review)
    {
        // Ensure the review belongs to this product
        abort_unless($review->product_id === $product->id, 404);

        // Only the review owner can update
        abort_unless($review->user_id === $request->user()->id, 403);

        // Ensure the review is linked to a valid order
        abort_unless($review->order_id, 403);

        // Check purchase eligibility for the original order
        abort_unless(
            $product->wasPurchasedBy($request->user(), $review->order_id),
            403
        );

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
