<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::with(['items', 'payment'])->lockForUpdate()->findOrFail($order->id);
            $oldStatus = $lockedOrder->status;
            $newStatus = $validated['status'];

            if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
                foreach ($lockedOrder->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', (int) $item->quantity);
                    }
                }
            }

            $lockedOrder->update(['status' => $newStatus]);

            if ($newStatus === 'Delivered' && $lockedOrder->payment && $lockedOrder->payment->payment_method === 'Cash') {
                $lockedOrder->payment->update([
                    'payment_status' => 'paid',
                    'paid_at'        => $lockedOrder->payment->paid_at ?? now(),
                ]);
            }

            Log::info('admin.order.status_updated', [
                'order_id'     => $lockedOrder->id,
                'order_number' => $lockedOrder->order_number,
                'admin_id'     => Auth::id(),
                'from'         => $oldStatus,
                'to'           => $newStatus,
            ]);
        });

        return back()->with('success', "បានធ្វើបច្ចុប្បន្នភាពស្ថានភាព Order #{$order->order_number}!");
    }
}