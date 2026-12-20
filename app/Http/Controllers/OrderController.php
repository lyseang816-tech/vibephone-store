<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart', []);
        $totalAmount = collect($cart)->sum(function ($item) {
            return ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        });

        return view('checkout', compact('cart', 'totalAmount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => ['required', 'string', 'max:255'],
            'phone'            => ['required', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method'   => ['required', 'in:cash,khqr,payway'],
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        $totalAmount = collect($cart)->sum(function ($item) {
            return ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        });

        $order = DB::transaction(function () use ($validated, $cart, $totalAmount) {
            $order = Order::create([
                'user_id'          => auth()->id(),
                'order_number'     => 'ORD-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'customer_name'    => $validated['customer_name'],
                'phone'            => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'payment_method'   => $validated['payment_method'],
                'payment_status'   => 'pending',
                'order_status'     => 'pending',
                'total_amount'     => $totalAmount,
            ]);

            foreach ($cart as $productId => $item) {
                $qty = (int) ($item['quantity'] ?? 1);
                $price = (float) ($item['price'] ?? 0);

                $order->items()->create([
                    'product_id' => $item['id'] ?? $productId,
                    'quantity'   => $qty,
                    'price'      => $price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.success', $order->id);
    }

    public function success($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('order_success', compact('order'));
    }

    public function myOrders()
    {
        $orders = \App\Models\Order::with('payment')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('shop.my_orders', compact('orders'));
    }

    public function markAsPaid($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'payment_status' => 'paid',
        ]);

        return back()->with('success', 'Order marked as Paid.');
    }
   public function show(Order $order)
{
    $user = auth()->user();

    $isOwner = (int) $order->user_id === (int) $user->id;
    $isStaffOrAdmin = in_array($user->role ?? null, ['admin', 'staff'], true);

    abort_unless($isOwner || $isStaffOrAdmin, 403);

    $order->load(['items.product', 'payment']);

    $steps = ['Pending', 'Confirmed', 'Packing', 'Shipping', 'Delivered'];

    return view('shop.order_detail', compact('order', 'steps'));
}
}