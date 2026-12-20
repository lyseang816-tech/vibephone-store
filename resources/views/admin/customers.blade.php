@extends('layout', ['title' => 'Admin Customers - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN CUSTOMERS 👥</span>
            <h1 class="admin-title">Customers</h1>
        </div>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Orders</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td><strong>{{ $customer->name }}</strong></td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->orders_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection