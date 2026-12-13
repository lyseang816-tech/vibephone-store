<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    public const FLOW = [
        'Confirmed',
        'Processing',
        'Packed',
        'Shipped',
        'Delivered',
    ];

    private function statusColumn(): string
    {
        return Schema::hasColumn('orders', 'order_status') ? 'order_status' : 'status';
    }

    public function index()
    {
        $col = $this->statusColumn();

        $orders = Order::with(['payment', 'items.product'])
            ->whereIn($col, self::FLOW)
            ->latest()
            ->get();

        $flow = self::FLOW;

        return view('staff.orders', compact('orders', 'flow', 'col'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', self::FLOW),
        ]);

        $col = $this->statusColumn();
        $order->update([$col => $validated['status']]);

        if (
            $validated['status'] === 'Delivered'
            && $order->payment
            && strtolower((string) $order->payment->payment_method) === 'cash'
        ) {
            $order->payment->update([
                'payment_status' => 'paid',
                'paid_at'        => $order->payment->paid_at ?? now(),
            ]);
        }

        return back()->with('success', "បានប្ដូរស្ថានភាព Order #{$order->order_number} ទៅជា {$validated['status']}");
    }
}