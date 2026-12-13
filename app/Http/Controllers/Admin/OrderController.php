<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public const STATUSES = [
        'Pending',
        'Confirmed',
        'Processing',
        'Packed',
        'Shipped',
        'Delivered',
        'Cancelled',
    ];

    public function index()
    {
        $orders = Order::with(['user', 'payment', 'items.product'])->latest()->get();
        $statuses = self::STATUSES;

        return view('admin.orders', compact('orders', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', self::STATUSES),
        ]);

        $order->update(['status' => $validated['status']]);

        if ($validated['status'] === 'Delivered' && $order->payment && $order->payment->payment_method === 'Cash') {
            $order->payment->update([
                'payment_status' => 'paid',
                'paid_at'        => $order->payment->paid_at ?? now(),
            ]);
        }

        return back()->with('success', "បានធ្វើបច្ចុប្បន្នភាពស្ថានភាព Order #{$order->order_number}!");
    }
}