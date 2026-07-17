<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $topSellers = User::withCount(['products as sold_count' => fn($q) => $q->where('status', 'sold')])
            ->having('sold_count', '>', 0)
            ->orderByDesc('sold_count')
            ->take(10)->get();

        $topCategories = Category::withCount(['products' => fn($q) => $q->where('status', 'active')])
            ->orderByDesc('products_count')
            ->take(10)->get();

        $monthlyOrders = Order::select(
            DB::raw("strftime('%Y-%m', created_at) as month"),
            DB::raw('count(*) as count'),
            DB::raw('sum(amount) as revenue')
        )->groupBy('month')->orderByDesc('month')->take(12)->get();

        $usersByCountry = User::select('country', DB::raw('count(*) as count'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('count')
            ->get();

        return view('admin.reports.index', compact('topSellers', 'topCategories', 'monthlyOrders', 'usersByCountry'));
    }
}
