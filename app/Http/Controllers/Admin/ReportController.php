<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;

class ReportController extends Controller
{
    public function index()
    {
        $totalSales = Payment::where('payment_status', 'paid')->sum('amount');

        $salesByMethod = Payment::selectRaw('payment_method, payment_status, COUNT(*) as total_count, SUM(amount) as total_amount')
            ->groupBy('payment_method', 'payment_status')
            ->get();

        $ordersByStatus = Order::selectRaw('status, COUNT(*) as total_orders, SUM(total_amount) as total_value')
            ->groupBy('status')
            ->get();

        return view('admin.reports', compact('totalSales', 'salesByMethod', 'ordersByStatus'));
    }
}