@extends('layout', ['title' => 'Sales Reports - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN REPORTS 📈</span>
            <h1 class="admin-title">Sales Reports</h1>
        </div>
    </div>

    <div class="admin-stats">
        <div class="admin-stat-box">
            <div class="admin-stat-label">Total Paid Sales</div>
            <div class="admin-stat-value">${{ number_format($totalSales, 2) }}</div>
        </div>
    </div>

    <h3 style="margin:18px 0 8px; color:var(--navy-900);">By Payment Method &amp; Status</h3>
    <div class="cart-table-wrap" style="margin-bottom:18px;">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Transactions</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesByMethod as $row)
                    <tr>
                        <td>{{ $row->payment_method }}</td>
                        <td><span class="product-badge">{{ $row->payment_status }}</span></td>
                        <td>{{ $row->total_count }}</td>
                        <td>${{ number_format($row->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h3 style="margin:18px 0 8px; color:var(--navy-900);">By Order Status</h3>
    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order Status</th>
                    <th>Orders</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ordersByStatus as $row)
                    <tr>
                        <td><span class="product-badge">{{ $row->status }}</span></td>
                        <td>{{ $row->total_orders }}</td>
                        <td>${{ number_format($row->total_value, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection