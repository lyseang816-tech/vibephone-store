@extends('layout', ['title' => 'Admin Dashboard - PhoneStore'])

@section('content')
@php
    $statsData = $stats ?? [];
    $lowStockItems = $lowStockProducts ?? collect();
@endphp

<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN DASHBOARD 📊</span>
            <h1 class="admin-title">Admin Menu</h1>
        </div>
    </div>

    <div class="admin-nav-pills">
        <a href="{{ route('admin.products.index') }}" class="admin-pill">Products</a>
        <a href="{{ route('admin.categories.index') }}" class="admin-pill">Categories</a>
        <a href="{{ route('admin.orders.index') }}" class="admin-pill">Orders</a>
        <a href="{{ route('admin.customers.index') }}" class="admin-pill">Customers</a>
        <a href="{{ route('admin.payments.index') }}" class="admin-pill">Payments</a>
        <a href="{{ route('admin.reports.index') }}" class="btn-outline-blue" style="padding:7px 14px; font-size:13.5px;">Sales Report</a>
    </div>

    <div class="admin-stats">
        <div class="admin-stat-box">
            <div class="admin-stat-label">Total Sales</div>
            <div class="admin-stat-value">${{ number_format((float) ($statsData['total_sales'] ?? 0), 2) }}</div>
        </div>
        <div class="admin-stat-box">
            <div class="admin-stat-label">Pending Orders</div>
            <div class="admin-stat-value">{{ $statsData['pending_orders'] ?? 0 }}</div>
        </div>
        <div class="admin-stat-box">
            <div class="admin-stat-label">Pending Payments</div>
            <div class="admin-stat-value">{{ $statsData['pending_payments'] ?? 0 }}</div>
        </div>
        <div class="admin-stat-box">
            <div class="admin-stat-label">Orders / Customers</div>
            <div class="admin-stat-value">{{ $statsData['orders_count'] ?? 0 }} / {{ $statsData['customers_count'] ?? 0 }}</div>
        </div>
        <div class="admin-stat-box">
            <div class="admin-stat-label">Products / Categories</div>
            <div class="admin-stat-value">{{ $statsData['products_count'] ?? 0 }} / {{ $statsData['categories_count'] ?? 0 }}</div>
        </div>
        <div class="admin-stat-box">
            <div class="admin-stat-label">Low Stock (&le;5)</div>
            <div class="admin-stat-value">{{ $statsData['low_stock_count'] ?? 0 }}</div>
        </div>
    </div>

    <div class="admin-stat-box">
        <strong>Low Stock Alert (&le;5)</strong>
        @if($lowStockItems->isEmpty())
            <p style="margin:6px 0 0; color:var(--slate-500);">All products have more than 5 units in stock.</p>
        @else
            <div class="cart-table-wrap" style="margin-top:10px;">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockItems as $item)
                            <tr>
                                <td><strong>{{ $item->name }}</strong></td>
                                <td>{{ $item->category->name ?? 'N/A' }}</td>
                                <td><strong style="color:#dc2626;">{{ $item->stock }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection