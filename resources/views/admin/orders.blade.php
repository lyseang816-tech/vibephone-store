@extends('layout', ['title' => 'Admin Orders - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN ORDERS 📦</span>
            <h1 class="admin-title">All Orders</h1>
        </div>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="product-badge">{{ $order->status }}</span></td>
                        <td>
                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="admin-inline-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="admin-select">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary-navy" style="padding:7px 14px; font-size:13px;">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="color:var(--slate-500);">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection