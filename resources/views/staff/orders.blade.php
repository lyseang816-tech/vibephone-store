@extends('layout', ['title' => 'Staff Orders - PhoneStore'])

@section('content')
@php
    $flowSteps = $flow ?? ['Confirmed', 'Processing', 'Packed', 'Shipped', 'Delivered'];
@endphp

<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">STAFF FLOW 📦</span>
            <h1 class="admin-title">Confirmed Orders &rarr; Processing &rarr; Packed &rarr; Shipped &rarr; Delivered</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-stat-box staff-alert-success">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if($errors->any())
        <div class="admin-stat-box staff-alert-error">
            <strong>{{ $errors->first() }}</strong>
        </div>
    @endif

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Update Step</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $idx = array_search($order->status, $flowSteps, true);
                        $nextStep = ($idx !== false && isset($flowSteps[$idx + 1])) ? $flowSteps[$idx + 1] : null;
                    @endphp
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            @if(!empty($order->phone))
                                <div class="staff-customer-sub">({{ $order->phone }})</div>
                            @endif
                        </td>
                        <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                        <td><span class="product-badge">{{ $order->status }}</span></td>
                        <td>
                            @if($nextStep)
                                <form action="{{ route('staff.orders.status', $order->id) }}" method="POST" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="admin-select">
                                        @foreach($flowSteps as $step)
                                            <option value="{{ $step }}" @selected($nextStep === $step) @disabled($step !== $nextStep)>
                                                {{ $step }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-primary-navy">Update</button>
                                </form>
                            @else
                                <span class="staff-status-done">Delivered</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="staff-customer-sub">មិនទាន់មាន Confirmed Orders សម្រាប់ Staff ទេ។</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection