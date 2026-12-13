<div class="genz-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <a href="{{ route('home') }}" class="genz-title" style="font-size:22px; text-decoration:none;">VibePhone ✨</a>

    <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <a href="{{ route('products.index') }}" class="badge-vibe" style="text-decoration:none;">Phones</a>
        <a href="{{ route('cart.index') }}" class="badge-vibe" style="text-decoration:none;">
            Cart ({{ collect(session('cart', []))->sum('quantity') }})
        </a>

        @auth
            <a href="{{ route('orders.my') }}" class="badge-vibe" style="text-decoration:none;">My Orders</a>
            @if(auth()->user()->role === 'staff')
                <a href="{{ route('staff.orders.index') }}" class="badge-vibe" style="text-decoration:none;">Staff Orders</a>
            @endif
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.payments.index') }}" class="badge-vibe" style="text-decoration:none;">Admin Payments</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="genz-btn" style="padding:7px 14px;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="genz-btn" style="padding:7px 14px;">Login</a>
            <a href="{{ route('register') }}" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">Register</a>
        @endauth
    </div>
</div>