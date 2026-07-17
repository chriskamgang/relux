<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;

class UserController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);
        $user->append(['average_rating', 'total_sales']);
        $user->products_count = $user->products()->active()->count();
        $user->reviews_count = $user->reviewsReceived()->count();

        return response()->json($user);
    }

    public function products($id)
    {
        $products = Product::where('user_id', $id)
            ->active()
            ->with(['images', 'category:id,name'])
            ->withCount('favorites')
            ->latest()
            ->paginate(20);

        return response()->json($products);
    }
}
