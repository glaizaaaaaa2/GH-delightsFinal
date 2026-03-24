<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating'   => 'required|integer|min:1|max:5',
            'title'    => 'nullable|string|max:255',
            'body'     => 'required|string|min:10|max:2000',
        ]);

        $user  = Auth::user();
        $order = Order::findOrFail($request->order_id);

        // Ensure the user owns the order and it's delivered
        abort_if($order->user_id !== $user->id, 403);
        abort_if(!$order->isDelivered(), 403, 'You can only review delivered orders.');
        abort_if(!$order->items()->where('product_id', $product->id)->exists(), 403, 'You did not purchase this product.');
        abort_if($user->hasReviewed($product->id, $order->id), 409, 'You already reviewed this product for this order.');

        Review::create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $request->order_id,
            'rating'     => $request->rating,
            'title'      => $request->title,
            'body'       => $request->body,
        ]);

        return back()->with('success', 'Review submitted. Thank you!');
    }

    public function update(Request $request, Review $review)
    {
        abort_if($review->user_id !== Auth::id(), 403);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title'  => 'nullable|string|max:255',
            'body'   => 'required|string|min:10|max:2000',
        ]);

        $review->update($request->only('rating', 'title', 'body'));
        return back()->with('success', 'Review updated.');
    }

    public function destroy(Review $review)
    {
        abort_if($review->user_id !== Auth::id() && !Auth::user()->isAdmin(), 403);
        $review->delete();
        return back()->with('success', 'Review deleted.');
    }
}
