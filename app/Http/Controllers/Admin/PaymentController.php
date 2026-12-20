<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('order.user')->latest();

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('transaction_reference', 'like', "%{$q}%")
                    ->orWhere('order_id', $q);
            });
        }

        $payments = $query->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        $alreadyPaid = false;

        DB::transaction(function () use ($payment, &$alreadyPaid) {
            $lockedPayment = Payment::with('order')->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->payment_status === 'paid') {
                $alreadyPaid = true;
                return;
            }

            $lockedPayment->update([
                'payment_status' => 'paid',
                'paid_at'        => $lockedPayment->paid_at ?? now(),
            ]);

            $order = $lockedPayment->order;
            if ($order) {
                $orderUpdates = [];

                if (Schema::hasColumn('orders', 'payment_status')) {
                    $orderUpdates['payment_status'] = 'paid';
                }

                if (Schema::hasColumn('orders', 'order_status')) {
                    $current = strtolower((string) $order->order_status);
                    if ($current === '' || $current === 'pending') {
                        $orderUpdates['order_status'] = 'Confirmed';
                    }
                }

                if (Schema::hasColumn('orders', 'status')) {
                    $current = strtolower((string) $order->status);
                    if ($current === '' || $current === 'pending') {
                        $orderUpdates['status'] = 'Confirmed';
                    }
                }

                if (!empty($orderUpdates)) {
                    $order->update($orderUpdates);
                }
            }

            Log::info('admin.payment.verified', [
                'payment_id' => $lockedPayment->id,
                'order_id'   => $lockedPayment->order_id,
                'admin_id'   => Auth::id(),
                'method'     => $lockedPayment->payment_method,
                'amount'     => $lockedPayment->amount,
            ]);
        });

        if ($alreadyPaid) {
            return back()->with('success', "Payment #{$payment->id} was already verified.");
        }

        return back()->with('success', "Payment #{$payment->id} verified.");
    }
}