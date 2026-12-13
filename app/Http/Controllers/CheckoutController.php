<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'កន្ត្រករបស់អ្នកទទេ។');
        }

        $total = collect($cart)->sum(fn ($item) => (float) $item['price'] * (int) $item['quantity']);

        return view('shop.checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'កន្ត្រករបស់អ្នកទទេ។');
        }

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'phone'            => 'required|string|max:30',
            'shipping_address' => 'required|string',
            'payment_method'   => 'required|in:Cash,KHQR,ABA PayWay',
        ]);

        $order = DB::transaction(function () use ($validated, $cart) {
            $total = 0;
            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);
                if ($product->stock < $item['quantity']) {
                    abort(422, "ស្តុកមិនគ្រប់គ្រាន់សម្រាប់ {$product->name}");
                }
                $total += (float) $product->price * (int) $item['quantity'];
            }

            $order = Order::create([
                'user_id'       => Auth::id(),
                'order_number'  => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'phone'         => $validated['phone'],
                'address'       => $validated['shipping_address'],
                'total_amount'  => $total,
                'status'        => 'Pending',
            ]);

            foreach ($cart as $item) {
                $product = Product::findOrFail($item['id']);
                $qty = (int) $item['quantity'];
                $price = (float) $product->price;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $price,
                    'subtotal'   => $price * $qty,
                ]);

                $product->decrement('stock', $qty);
            }

            $method = $validated['payment_method'];
            $reference = match ($method) {
                'KHQR'       => 'KHQR-' . strtoupper(Str::random(10)),
                'ABA PayWay' => 'https://payway.ababank.com/checkout/' . strtoupper(Str::random(10)),
                default      => null,
            };

            Payment::create([
                'order_id'              => $order->id,
                'payment_method'        => $method,
                'payment_status'        => 'pending',
                'amount'                => $total,
                'transaction_reference' => $reference,
                'paid_at'               => null,
            ]);

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.success', $order->id)
            ->with('success', 'បានបញ្ជាទិញ (Place Order) ដោយជោគជ័យ!');
    }

    public function success(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        $order->load(['payment', 'items.product']);

        return view('shop.order_success', compact('order'));
    }
}