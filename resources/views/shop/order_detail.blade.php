{{-- resources/views/shop/order_detail.blade.php --}}
@extends('layout', ['title' => 'Track Order - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">ORDER TRACKING 🚚</span>
    <h1 class="genz-title">Order #{{ $order->order_number }}</h1>
    <p><strong>Current Status:</strong> {{ $order->status }}</p>
    <p><strong>Payment:</strong> {{ $order->payment->payment_method ?? '-' }} — <strong>{{ $order->payment->payment_status ?? 'pending' }}</strong></p>

    <div style="display:flex; flex-wrap:wrap; gap:10px; margin:16px 0;">
        @foreach($steps as $step)
            <span class="badge-vibe" style="{{ $order->status === $step ? 'background:#ff3b8d; color:#fff;' : '' }}">
                {{ $step }}
            </span>
        @endforeach
    </div>

    <a href="{{ route('orders.my') }}" class="genz-btn">← Back to My Orders</a>
</div>
@endsection