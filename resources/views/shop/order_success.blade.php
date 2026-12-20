@extends('layout', ['title' => 'Order Confirmed - PhoneStore'])

@section('content')
<style>
    .success-card {
        max-width: 680px;
        margin: 0 auto;
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        padding: 28px;
    }
    .success-title {
        margin: 12px 0 18px;
        font-size: 30px;
        line-height: 1.2;
        color: var(--navy-900);
    }
    .success-meta {
        border-top: 1px solid var(--slate-200);
        margin-bottom: 22px;
    }
    .success-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--slate-200);
        font-size: 14.5px;
    }
    .success-label {
        color: var(--slate-500);
        font-weight: 600;
    }
    .success-value {
        color: var(--slate-900);
        font-weight: 700;
        text-align: right;
    }
    .success-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
</style>

<div class="success-card">
    <span class="product-badge">ORDER PLACED 🎉</span>
    <h1 class="success-title">Thank You! {{ $order->order_number }}</h1>

    <div class="success-meta">
        <div class="success-row">
            <span class="success-label">Status</span>
            <span class="success-value">{{ $order->status }}</span>
        </div>
        <div class="success-row">
            <span class="success-label">Total</span>
            <span class="success-value">${{ number_format($order->total_amount, 2) }}</span>
        </div>
        <div class="success-row">
            <span class="success-label">Payment Method</span>
            <span class="success-value">
                {{ $order->payment->payment_method ?? 'N/A' }}
                ({{ $order->payment->payment_status ?? 'pending' }})
            </span>
        </div>
        @if(!empty($order->payment->transaction_reference))
            <div class="success-row">
                <span class="success-label">Reference</span>
                <span class="success-value">{{ $order->payment->transaction_reference }}</span>
            </div>
        @endif
    </div>

    <div class="success-actions">
        <a href="{{ route('orders.my') }}" class="btn-primary-navy">View My Orders</a>
        <a href="{{ route('home') }}" class="btn-outline-blue">Back to Home</a>
    </div>
</div>
@endsection