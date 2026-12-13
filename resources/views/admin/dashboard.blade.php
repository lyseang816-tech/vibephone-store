@extends('layout', ['title' => 'Admin Dashboard - PhoneStore'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">ADMIN DASHBOARD 📊</span>
    <h1 class="genz-title">Admin Menu</h1>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
        <a href="{{ route('admin.products.index') }}" class="genz-btn">Products</a>
        <a href="{{ route('admin.categories.index') }}" class="genz-btn">Categories</a>
        <a href="{{ route('admin.orders.index') }}" class="genz-btn">Orders</a>
        <a href="{{ route('admin.customers.index') }}" class="genz-btn">Customers</a>
        <a href="{{ route('admin.payments.index') }}" class="genz-btn">Payments</a>
        <a href="{{ route('admin.reports.index') }}" class="genz-btn genz-btn-cyan">Sales Report</a>
    </div>
</div>

<div class="genz-card">
    <p><strong>Total Sales:</strong> ${{ number_format($stats['total_sales'], 2) }}</p>
    <p><strong>Pending Orders:</strong> {{ $stats['pending_orders'] }} | <strong>Pending Payments:</strong> {{ $stats['pending_payments'] }}</p>
    <p><strong>Orders:</strong> {{ $stats['orders_count'] }} | <strong>Customers:</strong> {{ $stats['customers_count'] }}</p>
    <p><strong>Products:</strong> {{ $stats['products_count'] }} | <strong>Categories:</strong> {{ $stats['categories_count'] }} | <strong>Low Stock (≤5):</strong> {{ $stats['low_stock_count'] }}</p>
</div>

<div class="genz-card">
    <h3 style="margin-top:0;">Low Stock Alert (≤5)</h3>
    @if($lowStockProducts->isEmpty())
        <p style="margin:0;">All products have more than 5 units in stock.</p>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:2px solid rgba(0,0,0,0.1);">
                        <th style="padding:8px;">Product</th>
                        <th style="padding:8px;">Category</th>
                        <th style="padding:8px;">Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $item)
                        <tr style="border-bottom:1px solid rgba(0,0,0,0.08);">
                            <td style="padding:8px;">{{ $item->name }}</td>
                            <td style="padding:8px;">{{ $item->category->name ?? 'N/A' }}</td>
                            <td style="padding:8px;"><strong style="color:#dc2626;">{{ $item->stock }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection