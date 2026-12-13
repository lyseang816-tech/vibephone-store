<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sales'     => Payment::where('payment_status', 'paid')->sum('amount'),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'pending_payments'=> Payment::where('payment_status', 'pending')->count(),
            'orders_count'    => Order::count(),
            'customers_count' => User::where('role', 'customer')->count(),
            'products_count'  => Product::count(),
            'low_stock_count' => Product::where('stock', '<=', 5)->count(),
            'categories_count'=> Category::count(),
        ];

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        return view('admin.dashboard', compact('stats', 'lowStockProducts'));
    }
}