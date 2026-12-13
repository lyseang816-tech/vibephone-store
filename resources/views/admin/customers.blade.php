@extends('layout', ['title' => 'Admin Customers - VibePhone'])

@section('content')
<div class="genz-card">
    <h1 class="genz-title">Customers 👥</h1>
    <ul>
        @foreach($customers as $customer)
            <li style="margin-bottom:8px;">
                <strong>{{ $customer->name }}</strong> ({{ $customer->email }}) — Orders: {{ $customer->orders_count }}
            </li>
        @endforeach
    </ul>
</div>
@endsection