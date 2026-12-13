@extends('layout', ['title' => 'Sales Reports - VibePhone'])

@section('content')
<div class="genz-card">
    <h1 class="genz-title">Sales Reports 📈</h1>
    <p><strong>Total Paid Sales:</strong> ${{ number_format($totalSales, 2) }}</p>

    <h3>By Payment Method & Status</h3>
    <ul>
        @foreach($salesByMethod as $row)
            <li>{{ $row->payment_method }} ({{ $row->payment_status }}): {{ $row->total_count }} txns — ${{ number_format($row->total_amount, 2) }}</li>
        @endforeach
    </ul>

    <h3>By Order Status</h3>
    <ul>
        @foreach($ordersByStatus as $row)
            <li>{{ $row->status }}: {{ $row->total_orders }} orders — ${{ number_format($row->total_value, 2) }}</li>
        @endforeach
    </ul>
</div>
@endsection