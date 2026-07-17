<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['buyer:id,name', 'seller:id,name', 'product:id,title,price']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('order_number', 'like', "%$s%");
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['buyer', 'seller', 'product.images', 'review']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,paid,shipped,delivered,completed,cancelled,refunded']);
        $order->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            $order->product->update(['status' => 'sold']);
        }
        if ($request->status === 'cancelled') {
            $order->product->update(['status' => 'active']);
        }

        return back()->with('success', 'Statut de la commande mis a jour.');
    }
}
