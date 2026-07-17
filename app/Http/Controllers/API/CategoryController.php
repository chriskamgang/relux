<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->whereNull('parent_id')
            ->with('children')
            ->withCount(['products' => fn($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }
}
