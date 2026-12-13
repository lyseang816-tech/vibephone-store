<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PhoneStore' }}</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>
    @php
        $user = auth()->user();
        $role = $user?->role;
    @endphp

    <div style="max-width:1100px; margin:20px auto; padding:0 16px;">
        <div class="genz-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:14px 20px;">
            <div style="display:flex; gap:14px; align-items:center; flex-wrap:wrap;">
                @if($role === 'staff')
                    <a href="{{ route('staff.orders.index') }}" class="genz-btn">Staff Orders</a>
                @elseif($role === 'admin')
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.orders.index') }}">Orders</a>
                    <a href="{{ route('admin.payments.index') }}">Payments</a>
                    <a href="{{ route('admin.stock.index') }}">Stock</a>
                @else
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('products.index') }}">Products</a>
                    <a href="{{ route('cart.index') }}">Cart</a>
                    @auth
                        <a href="{{ route('orders.my') }}">My Orders</a>
                    @endauth
                @endif
            </div>

            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                @auth
                    <span><strong>{{ $user->name }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
                        @csrf
                        <button type="submit" class="genz-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="genz-btn">Login</a>
                    <a href="{{ route('register') }}" class="genz-btn">Register</a>
                @endauth
            </div>
        </div>

        @unless(request()->routeIs('home'))

        @endunless

        @if(session('success'))
            <div class="genz-card">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="genz-card">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="genz-card">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>