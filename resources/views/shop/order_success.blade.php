@extends('layout', ['title' => 'Order Confirmed - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">ORDER PLACED 🎉</span>
    <h1 class="genz-title">Thank You! {{ $order->order_number }}</h1>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>
    <p><strong>Payment Method:</strong> {{ $order->payment->payment_method ?? 'N/A' }} ({{ $order->payment->payment_status ?? 'pending' }})</p>
    @if(!empty($order->payment->transaction_reference))
        <p><strong>Reference:</strong> {{ $order->payment->transaction_reference }}</p>
    @endif

    <a href="{{ route('orders.my') }}" class="genz-btn">View My Orders</a>
    <a href="{{ route('home') }}" class="genz-btn genz-btn-cyan">Back to Home</a>
</div>
@endsection