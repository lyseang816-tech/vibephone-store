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

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand-logo">PhoneStore</a>

            @if($role !== 'staff')
                <form action="{{ route('products.index') }}" method="GET" class="header-search">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search phones..."
                        aria-label="Search phones"
                    >
                    <button type="submit" class="btn-primary-navy">Search</button>
                </form>
            @endif

            <nav class="header-nav">
                @if($role === 'staff')
                    <a href="{{ route('staff.orders.index') }}">Staff Orders</a>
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

                @auth
                    <span class="nav-user"><strong>{{ $user->name }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
                        @csrf
                        <button type="submit" class="btn-link-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary-navy">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page-container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <div class="footer-brand">PhoneStore</div>
                <div class="footer-sub">Quality phones &amp; reliable order fulfillment.</div>
            </div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('orders.my') }}">Track Order</a>
            </div>
        </div>
    </footer>
</body>
</html>