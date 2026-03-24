<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'total_revenue'   => Order::where('status', '!=', 'cancelled')->sum('total'),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_products'  => Product::active()->count(),
        ];

        $recent_orders = Order::with('user')->latest()->limit(8)->get();

        $top_products = Product::withCount(['orderItems as sold_count' => function ($q) {
            $q->selectRaw('SUM(quantity)');
        }])->orderByDesc('sold_count')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products'));
    }
}
