<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->status !== 'completed') {
            return response()->json(['message' => 'La commande doit etre terminee pour laisser un avis.'], 422);
        }

        $userId = $request->user()->id;
        $reviewedId = $order->buyer_id === $userId ? $order->seller_id : $order->buyer_id;

        $review = Review::create([
            'reviewer_id' => $userId,
            'reviewed_id' => $reviewedId,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        $review->load('reviewer:id,name,avatar');

        return response()->json($review, 201);
    }

    public function userReviews($userId)
    {
        $reviews = Review::where('reviewed_id', $userId)
            ->with('reviewer:id,name,avatar')
            ->latest()
            ->paginate(20);

        return response()->json($reviews);
    }
}
