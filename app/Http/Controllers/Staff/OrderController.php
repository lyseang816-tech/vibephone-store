<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $col, $newStatus) {
            $lockedOrder = Order::with(['items', 'payment'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            $oldStatus = (string) $lockedOrder->{$col};

            if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
                foreach ($lockedOrder->items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);
                    if ($product) {
                        $product->increment('stock', (int) $item->quantity);
                    }
                }
            }

            $lockedOrder->update([$col => $newStatus]);

            $payment = $lockedOrder->payment;
            if (
                $newStatus === 'Delivered'
                && $payment
                && strtolower((string) $payment->payment_method) === 'cash'
            ) {
                $lockedPayment = \App\Models\Payment::lockForUpdate()->find($payment->id);
                if ($lockedPayment && $lockedPayment->payment_status !== 'paid') {
                    $lockedPayment->update([
                        'payment_status' => 'paid',
                        'paid_at'        => $lockedPayment->paid_at ?? now(),
                    ]);
                }
            }

            Log::info('staff.order.status_updated', [
                'order_id'     => $lockedOrder->id,
                'order_number' => $lockedOrder->order_number,
                'staff_id'     => Auth::id(),
                'column'       => $col,
                'from'         => $oldStatus,
                'to'           => $newStatus,
            ]);
        });

        return back()->with('success', "បានប្ដូរស្ថានភាព Order #{$order->order_number} ទៅជា {$newStatus}");
    }
}