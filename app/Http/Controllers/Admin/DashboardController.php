<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'active_products' => Product::where('status', 'active')->count(),
            'new_products_today' => Product::whereDate('created_at', today())->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'revenue' => Order::whereIn('status', ['completed', 'delivered'])->sum('amount'),
            'commission_total' => Order::whereIn('status', ['completed', 'delivered'])->sum('commission_amount'),
        ];

        $recentProducts = Product::with(['user:id,name', 'category:id,name'])
            ->latest()->take(8)->get();

        $recentUsers = User::latest()->take(6)->get();

        $categories = Category::whereNull('parent_id')
            ->withCount(['products' => fn($q) => $q->where('status', 'active')])
            ->orderBy('sort_order')->get();

        return view('admin.dashboard.index', compact('stats', 'recentProducts', 'recentUsers', 'categories'));
    }
}
