@extends('layout', ['title' => 'Admin Payments - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">ADMIN PAYMENT VERIFICATION 💳</span>
    <h1 class="genz-title">Payments & Transactions</h1>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left; padding:8px;">Order #</th>
                <th style="text-align:left; padding:8px;">Method</th>
                <th style="text-align:left; padding:8px;">Reference</th>
                <th style="text-align:left; padding:8px;">Amount</th>
                <th style="text-align:left; padding:8px;">Status</th>
                <th style="text-align:left; padding:8px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
                <tr style="border-top:1px solid rgba(0,0,0,0.08);">
                    <td style="padding:8px;">{{ $payment->order->order_number ?? '-' }}</td>
                    <td style="padding:8px;">{{ $payment->payment_method }}</td>
                    <td style="padding:8px;">{{ $payment->transaction_reference ?? '-' }}</td>
                    <td style="padding:8px;">${{ number_format($payment->amount, 2) }}</td>
                    <td style="padding:8px;">{{ $payment->payment_status }}</td>
                    <td style="padding:8px;">
                        @if($payment->payment_status !== 'paid')
                            <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">Mark Paid</button>
                            </form>
                        @else
                            <span>Verified ✅</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection