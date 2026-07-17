<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = $request->user()->favoriteProducts()
            ->with(['images', 'user:id,name,avatar,city'])
            ->withCount('favorites')
            ->latest('favorites.created_at')
            ->paginate(20);

        $favorites->getCollection()->transform(function ($product) {
            $product->is_favorited = true;
            return $product;
        });

        return response()->json($favorites);
    }

    public function toggle(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $existing = Favorite::where('user_id', $request->user()->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['is_favorited' => false]);
        }

        Favorite::create([
            'user_id' => $request->user()->id,
            'product_id' => $request->product_id,
        ]);

        return response()->json(['is_favorited' => true]);
    }
}
