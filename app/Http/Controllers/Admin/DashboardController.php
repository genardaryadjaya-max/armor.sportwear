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
            'total_products'  => Product::active()->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('order_status', 'pending_payment')->count(),
            'waiting_orders'  => Order::where('order_status', 'waiting_confirmation')->count(),
            'paid_orders'     => Order::where('order_status', 'paid')->count(),
            'processing_orders' => Order::where('order_status', 'processing')->count(),
            'completed_orders'=> Order::where('order_status', 'completed')->count(),
            'total_revenue'   => Order::where('payment_status', 'paid')->sum('total_price'),
        ];

        // 10 order terbaru
        $recentOrders = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
