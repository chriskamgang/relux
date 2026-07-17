<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['user:id,name', 'category:id,name', 'images'])
            ->withCount('favorites');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%$s%")->orWhere('brand', 'like', "%$s%"));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(20)->withQueryString();
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['user', 'category', 'images', 'favorites']);
        return view('admin.products.show', compact('product'));
    }

    public function updateStatus(Request $request, Product $product)
    {
        $request->validate(['status' => 'required|in:active,sold,reserved,deleted']);
        $product->update(['status' => $request->status]);
        return back()->with('success', 'Statut mis a jour.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produit supprime.');
    }
}
