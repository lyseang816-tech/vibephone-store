@extends('layout', ['title' => 'Payments - Admin'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN PANEL</span>
            <h1 class="admin-title">Payments</h1>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="admin-filter-bar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search order ID or ref..." class="admin-select">
        <select name="method" class="admin-select">
            <option value="">All Methods</option>
            <option value="KHQR" @selected(request('method') === 'KHQR')>KHQR</option>
            <option value="Cash" @selected(request('method') === 'Cash')>Cash</option>
        </select>
        <select name="status" class="admin-select">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>pending</option>
            <option value="paid" @selected(request('status') === 'paid')>paid</option>
        </select>
        <button type="submit" class="btn-primary-navy" style="padding:8px 14px; font-size:13px;">Filter</button>
        <a href="{{ route('admin.payments.index') }}" class="btn-outline-blue" style="padding:8px 14px; font-size:13px;">Reset</a>
    </form>

    @if($payments->isEmpty())
        <p style="color:var(--slate-500); margin:0;">No payment records found yet.</p>
    @else
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>order_id</th>
                        <th>payment_method</th>
                        <th>payment_status</th>
                        <th>amount</th>
                        <th>transaction_reference</th>
                        <th>paid_at</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->order_id }}</td>
                            <td>{{ $payment->payment_method }}</td>
                            <td><span class="product-badge">{{ $payment->payment_status }}</span></td>
                            <td>{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ $payment->transaction_reference }}</td>
                            <td>{{ $payment->paid_at }}</td>
                            <td>
                                @if($payment->payment_status === 'pending')
                                    <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-primary-navy" style="padding:6px 12px; font-size:12.5px;">Verify</button>
                                    </form>
                                @else
                                    <span style="color:var(--slate-500); font-weight:600;">Verified</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection