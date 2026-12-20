{{-- resources/views/shop/my_orders.blade.php --}}
@extends('layout', ['title' => 'My Orders - PhoneStore'])

@section('content')
<div class="cart-card">
    <span class="product-badge">MY ORDERS 📦</span>
    <h1 class="cart-title" style="margin-top: 10px;">Order History &amp; Tracking</h1>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Order Status</th>
                    <th>Track</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td>
                            {{ $order->payment->payment_method ?? '-' }}
                            ({{ $order->payment->payment_status ?? 'pending' }})
                        </td>
                        <td>
                            <span class="product-badge">{{ $order->status }}</span>
                        </td>
                        <td>
                            <a
                                href="{{ route('orders.show', $order->id) }}"
                                class="btn-outline-blue"
                                style="padding: 6px 12px; font-size: 13px;"
                            >
                                Track Order
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="color: var(--slate-500);">មិនទាន់មាន Order នៅឡើយទេ។</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection