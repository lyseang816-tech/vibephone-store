@extends('layout', ['title' => 'Admin Orders - VibePhone'])

@section('content')
<div class="genz-card">
    <h1 class="genz-title">All Orders 📦</h1>
    @foreach($orders as $order)
        <div style="padding:10px 0; border-top:1px solid rgba(0,0,0,0.08);">
            <strong>{{ $order->order_number }}</strong> — {{ $order->customer_name }} — ${{ number_format($order->total_amount, 2) }} — <em>{{ $order->status }}</em>
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display:inline-flex; gap:8px; margin-left:10px;">
                @csrf
                @method('PATCH')
                <select name="status" class="genz-input" style="margin:0; padding:5px 8px;">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="genz-btn" style="padding:6px 12px;">Save</button>
            </form>
        </div>
    @endforeach
</div>
@endsection