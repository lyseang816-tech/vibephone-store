@extends('layout', ['title' => 'Admin Payments - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN PAYMENT VERIFICATION 💳</span>
            <h1 class="admin-title">Payments &amp; Transactions</h1>
        </div>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td><strong>{{ $payment->order->order_number ?? '-' }}</strong></td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->transaction_reference ?? '-' }}</td>
                        <td>${{ number_format($payment->amount, 2) }}</td>
                        <td><span class="product-badge">{{ $payment->payment_status }}</span></td>
                        <td>
                            @if($payment->payment_status !== 'paid')
                                <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-primary-navy" style="padding:7px 14px; font-size:13px;">Mark Paid</button>
                                </form>
                            @else
                                <span style="color:var(--slate-500); font-weight:600;">Verified ✅</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection