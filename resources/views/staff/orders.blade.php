@extends('layout', ['title' => 'Staff Orders - PhoneStore'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">STAFF FLOW 📦</span>
    <h1 class="genz-title">Confirmed Orders → Processing → Packed → Shipped → Delivered</h1>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left; padding:8px;">Order #</th>
                <th style="text-align:left; padding:8px;">Customer</th>
                <th style="text-align:left; padding:8px;">Total</th>
                <th style="text-align:left; padding:8px;">Status</th>
                <th style="text-align:left; padding:8px;">Update Step</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                @php
                    $idx = array_search($order->status, $flow, true);
                    $nextStep = ($idx !== false && isset($flow[$idx + 1])) ? $flow[$idx + 1] : 'Delivered';
                @endphp
                <tr style="border-top:1px solid rgba(0,0,0,0.08);">
                    <td style="padding:8px;">{{ $order->order_number }}</td>
                    <td style="padding:8px;">{{ $order->customer_name }} ({{ $order->phone }})</td>
                    <td style="padding:8px;">${{ number_format($order->total_amount, 2) }}</td>
                    <td style="padding:8px;"><strong>{{ $order->status }}</strong></td>
                    <td style="padding:8px;">
                        <form action="{{ route('staff.orders.status', $order->id) }}" method="POST" style="display:flex; gap:8px; align-items:center;">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="genz-input" style="margin:0; padding:6px 10px;">
                                @foreach($flow as $step)
                                    <option value="{{ $step }}" @selected($nextStep === $step)>{{ $step }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="genz-btn" style="padding:7px 14px;">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:12px;">មិនទាន់មាន Confirmed Orders សម្រាប់ Staff ទេ។</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection