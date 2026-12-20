{{-- resources/views/shop/order_detail.blade.php --}}
@extends('layout', ['title' => 'Track Order - PhoneStore'])

@section('content')
<style>
    .track-card {
        max-width: 760px;
        margin: 0 auto;
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        padding: 28px;
    }
    .track-title {
        margin: 10px 0 14px;
        font-size: 28px;
        color: var(--navy-900);
    }
    .track-meta {
        border-top: 1px solid var(--slate-200);
        margin-bottom: 18px;
    }
    .track-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid var(--slate-200);
        font-size: 14.5px;
    }
    .track-label {
        color: var(--slate-500);
        font-weight: 600;
    }
    .track-value {
        color: var(--slate-900);
        font-weight: 700;
        text-align: right;
    }
    .track-steps {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 16px 0 24px;
    }
    .track-step {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        background: var(--slate-100);
        color: var(--slate-700);
        border: 1px solid var(--slate-200);
    }
    .track-step.is-active {
        background: var(--navy-900);
        color: var(--white);
        border-color: var(--navy-900);
    }
</style>

@php
    $orderSteps = $steps ?? ['Pending', 'Confirmed', 'Packing', 'Shipping', 'Delivered'];
@endphp

<div class="track-card">
    <span class="product-badge">ORDER TRACKING 🚚</span>
    <h1 class="track-title">Order #{{ $order->order_number }}</h1>

    <div class="track-meta">
        <div class="track-row">
            <span class="track-label">Current Status</span>
            <span class="track-value">{{ $order->status }}</span>
        </div>
        <div class="track-row">
            <span class="track-label">Payment</span>
            <span class="track-value">
                {{ $order->payment->payment_method ?? '-' }} — {{ $order->payment->payment_status ?? 'pending' }}
            </span>
        </div>
    </div>

    <div class="track-steps">
        @foreach($orderSteps as $step)
            <span class="track-step {{ $order->status === $step ? 'is-active' : '' }}">
                {{ $step }}
            </span>
        @endforeach
    </div>

    <a href="{{ route('orders.my') }}" class="btn-outline-blue">&larr; Back to My Orders</a>
</div>
@endsection