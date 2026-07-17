<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()
            ->with(['user:id,name,avatar,city,country', 'images', 'category:id,name'])
            ->withCount('favorites');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%");
            });
        }

        $sort = $request->get('sort', 'recent');
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular' => $query->orderByDesc('views_count'),
            default => $query->latest(),
        };

        $products = $query->paginate($request->get('per_page', 20));

        if ($request->user()) {
            $favoriteIds = $request->user()->favorites()->pluck('product_id')->toArray();
            $products->getCollection()->transform(function ($product) use ($favoriteIds) {
                $product->is_favorited = in_array($product->id, $favoriteIds);
                return $product;
            });
        }

        return response()->json($products);
    }

    public function show(Request $request, Product $product)
    {
        $product->increment('views_count');
        $product->load(['user:id,name,avatar,city,country,created_at', 'images', 'category:id,name']);
        $product->loadCount('favorites');
        $product->is_favorited = $request->user()
            ? $request->user()->favorites()->where('product_id', $product->id)->exists()
            : false;
        $product->user->append(['average_rating', 'total_sales']);

        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:100',
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|string',
            'brand' => 'nullable|string',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
            'is_negotiable' => 'boolean',
            'delivery_options' => 'nullable|array',
            'images' => 'required|array|min:1|max:8',
            'images.*' => 'image|max:10240',
        ]);

        $product = $request->user()->products()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'condition' => $validated['condition'],
            'brand' => $validated['brand'] ?? null,
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
            'city' => $request->user()->city,
            'country' => $request->user()->country,
            'is_negotiable' => $validated['is_negotiable'] ?? true,
            'delivery_options' => $validated['delivery_options'] ?? [],
        ]);

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('products', 'public');
            $product->images()->create([
                'path' => $path,
                'sort_order' => $index,
                'is_primary' => $index === 0,
            ]);
        }

        $product->load(['images', 'category:id,name']);

        return response()->json($product, 201);
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:100',
            'category_id' => 'sometimes|exists:categories,id',
            'condition' => 'sometimes|string',
            'brand' => 'nullable|string',
            'size' => 'nullable|string',
            'color' => 'nullable|string',
            'is_negotiable' => 'boolean',
            'delivery_options' => 'nullable|array',
            'status' => 'sometimes|in:active,sold,reserved',
        ]);

        $product->update($validated);
        $product->load(['images', 'category:id,name']);

        return response()->json($product);
    }

    public function destroy(Request $request, Product $product)
    {
        if ($product->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        $product->update(['status' => 'deleted']);

        return response()->json(['message' => 'Annonce supprimee.']);
    }

    public function myProducts(Request $request)
    {
        $products = $request->user()->products()
            ->with(['images', 'category:id,name'])
            ->withCount('favorites')
            ->latest()
            ->paginate(20);

        return response()->json($products);
    }
}
