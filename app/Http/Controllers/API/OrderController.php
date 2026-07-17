<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'purchases'); // purchases or sales

        $query = $type === 'sales'
            ? $request->user()->sellerOrders()
            : $request->user()->buyerOrders();

        $orders = $query->with([
            'product:id,title,price',
            'product.images' => fn($q) => $q->where('is_primary', true),
            'buyer:id,name,avatar',
            'seller:id,name,avatar',
        ])->latest()->paginate(20);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'payment_method' => 'required|string',
            'delivery_option' => 'required|string',
            'delivery_address' => 'nullable|string',
            'delivery_city' => 'nullable|string',
            'delivery_phone' => 'required|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->status !== 'active') {
            return response()->json(['message' => 'Ce produit n\'est plus disponible.'], 422);
        }
        if ($product->user_id === $request->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas acheter votre propre produit.'], 422);
        }

        $commissionRate = (float) Setting::get('sales_commission', 5);
        $commissionAmount = round($product->price * $commissionRate / 100, 2);
        $sellerAmount = $product->price - $commissionAmount;

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'buyer_id' => $request->user()->id,
            'seller_id' => $product->user_id,
            'product_id' => $product->id,
            'amount' => $product->price,
            'commission_rate' => $commissionRate,
            'commission_amount' => $commissionAmount,
            'seller_amount' => $sellerAmount,
            'currency' => $product->currency,
            'payment_method' => $validated['payment_method'],
            'delivery_option' => $validated['delivery_option'],
            'delivery_address' => $validated['delivery_address'] ?? null,
            'delivery_city' => $validated['delivery_city'] ?? null,
            'delivery_phone' => $validated['delivery_phone'],
        ]);

        $product->update(['status' => 'reserved']);

        $order->load(['product:id,title,price', 'buyer:id,name', 'seller:id,name']);

        return response()->json($order, 201);
    }

    public function show(Request $request, Order $order)
    {
        $userId = $request->user()->id;
        if ($order->buyer_id !== $userId && $order->seller_id !== $userId) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        $order->load([
            'product:id,title,price,description',
            'product.images',
            'buyer:id,name,avatar,phone',
            'seller:id,name,avatar,phone',
            'review',
        ]);

        return response()->json($order);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $userId = $request->user()->id;
        $validated = $request->validate(['status' => 'required|in:paid,shipped,delivered,completed,cancelled']);

        $newStatus = $validated['status'];

        // Verify permissions
        if (in_array($newStatus, ['shipped']) && $order->seller_id !== $userId) {
            return response()->json(['message' => 'Seul le vendeur peut marquer comme expedie.'], 403);
        }
        if (in_array($newStatus, ['delivered', 'completed']) && $order->buyer_id !== $userId) {
            return response()->json(['message' => 'Seul l\'acheteur peut confirmer la reception.'], 403);
        }

        $order->update([
            'status' => $newStatus,
            "{$newStatus}_at" => now(),
        ]);

        if ($newStatus === 'completed') {
            $order->product->update(['status' => 'sold']);
        }
        if ($newStatus === 'cancelled') {
            $order->product->update(['status' => 'active']);
        }

        return response()->json($order);
    }
}
