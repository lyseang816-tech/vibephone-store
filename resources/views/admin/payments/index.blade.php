@extends('layout', ['title' => 'Payments - Admin'])

@section('content')
<div class="genz-card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <div>
            <span class="badge-vibe">ADMIN PANEL</span>
            <h1 class="genz-title" style="margin:6px 0 0;">Payments</h1>
        </div>
        <a href="{{ route('admin.products.index') }}" class="genz-btn">Manage Products →</a>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search order ID or ref..." style="padding:6px 10px;">
        <select name="method" style="padding:6px 10px;">
            <option value="">All Methods</option>
            <option value="KHQR" @selected(request('method') === 'KHQR')>KHQR</option>
            <option value="Cash" @selected(request('method') === 'Cash')>Cash</option>
        </select>
        <select name="status" style="padding:6px 10px;">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>pending</option>
            <option value="paid" @selected(request('status') === 'paid')>paid</option>
        </select>
        <button type="submit" class="genz-btn">Filter</button>
        <a href="{{ route('admin.payments.index') }}" class="genz-btn">Reset</a>
    </form>

    @if($payments->isEmpty())
        <p>No payment records found yet.</p>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:2px solid rgba(0,0,0,0.1);">
                        <th style="padding:8px;">id</th>
                        <th style="padding:8px;">order_id</th>
                        <th style="padding:8px;">payment_method</th>
                        <th style="padding:8px;">payment_status</th>
                        <th style="padding:8px;">amount</th>
                        <th style="padding:8px;">transaction_reference</th>
                        <th style="padding:8px;">paid_at</th>
                        <th style="padding:8px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr style="border-bottom:1px solid rgba(0,0,0,0.08);">
                            <td style="padding:8px;">{{ $payment->id }}</td>
                            <td style="padding:8px;">{{ $payment->order_id }}</td>
                            <td style="padding:8px;">{{ $payment->payment_method }}</td>
                            <td style="padding:8px;">{{ $payment->payment_status }}</td>
                            <td style="padding:8px;">{{ number_format($payment->amount, 2) }}</td>
                            <td style="padding:8px;">{{ $payment->transaction_reference }}</td>
                            <td style="padding:8px;">{{ $payment->paid_at }}</td>
                            <td style="padding:8px;">
                                @if($payment->payment_status === 'pending')
                                    <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="genz-btn">Verify</button>
                                    </form>
                                @else
                                    <span>Verified</span>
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