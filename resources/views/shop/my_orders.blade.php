{{-- resources/views/shop/my_orders.blade.php --}}
@extends('layout', ['title' => 'My Orders - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">MY ORDERS 📦</span>
    <h1 class="genz-title">Order History & Tracking</h1>

    <table class="genz-table">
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
                    <td>{{ $order->payment->payment_method ?? '-' }} ({{ $order->payment->payment_status ?? 'pending' }})</td>
                    <td><span class="badge-vibe">{{ $order->status }}</span></td>
                    <td><a href="{{ route('orders.show', $order->id) }}" class="genz-btn genz-btn-cyan">Track Order</a></td>
                </tr>
            @empty
                <tr><td colspan="5">មិនទាន់មាន Order នៅឡើយទេ។</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection