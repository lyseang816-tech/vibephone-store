@extends('layout', ['title' => 'PhoneStore - Home'])

@section('content')
<div class="genz-card">
    {{-- Header + Search + Auth --}}
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
        <strong>PhoneStore</strong>

        <form action="{{ route('products.index') }}" method="GET" style="display:flex; gap:8px; flex:1; max-width:420px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search phones..." class="genz-input" style="margin:0;">
            <button type="submit" class="genz-btn" style="padding:8px 16px;">Search</button>
        </form>

        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            @auth
                <span>{{ auth()->user()->name }}</span>
            @else
                <a href="{{ route('login') }}" class="genz-btn" style="padding:7px 14px;">Login</a>
                <a href="{{ route('register') }}" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">Register</a>
            @endauth
        </div>
    </div>

    {{-- Category Navigation --}}
    <div style="display:flex; gap:10px; flex-wrap:wrap; padding-bottom:16px; border-bottom:1px solid rgba(0,0,0,0.08);">
        <a href="{{ route('products.index') }}" class="badge-vibe" style="text-decoration:none;">All Phones</a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="badge-vibe" style="text-decoration:none;">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Hero Section --}}
    <div class="genz-card" style="margin-top:16px;">
        <span class="badge-vibe">NEW ARRIVALS</span>
        <h1 class="genz-title">Upgrade Your Phone Everyday</h1>
        <p>Latest smartphones, great prices, fast delivery with Cash, KHQR &amp; ABA PayWay.</p>
        <a href="{{ route('products.index') }}" class="genz-btn">Shop Now →</a>
    </div>

    {{-- Category Section --}}
    <div style="margin-top:20px;">
        <h2 class="genz-title" style="font-size:20px;">Shop by Category</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:12px; margin-top:10px;">
            @forelse($categories as $category)
                <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="genz-card" style="margin:0; text-decoration:none; text-align:center;">
                    <strong>{{ $category->name }}</strong>
                </a>
            @empty
                <p>No categories yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Featured Products Section --}}
    <div style="margin-top:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2 class="genz-title" style="font-size:20px; margin:0;">Featured Products</h2>
            <a href="{{ route('products.index') }}" style="text-decoration:none;">View All →</a>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px; margin-top:12px;">
            @forelse($featuredProducts as $product)
                <div class="genz-card" style="margin:0; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        @if(!empty($product->image))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%; height:160px; object-fit:cover; border-radius:12px; margin-bottom:10px;">
                        @endif
                        <span class="badge-vibe">{{ $product->category->name ?? 'Phone' }}</span>
                        <h3 style="margin:10px 0 6px;">{{ $product->name }}</h3>
                        <p style="margin:0 0 10px;"><strong>${{ number_format($product->price, 2) }}</strong></p>
                    </div>

                    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;">
                        @auth
                            <a href="{{ route('products.show', $product->id) }}" class="genz-btn genz-btn-cyan" style="padding:7px 12px;">Detail</a>
                        @else
                            <a href="{{ route('login') }}" class="genz-btn genz-btn-cyan" style="padding:7px 12px;">Login for Detail</a>
                        @endauth

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="genz-btn" style="padding:7px 12px;">Add to Cart</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>No featured phones available yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Promotions Section --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:14px; margin-top:24px;">
        <div class="genz-card" style="margin:0;">
            <span class="badge-vibe">PROMO</span>
            <h3 style="margin:8px 0;">Flash Deals on Flagships</h3>
            <p style="margin:0 0 10px;">Special prices on top smartphone models.</p>
            <a href="{{ route('products.index', ['filter' => 'price_asc']) }}" class="genz-btn" style="padding:7px 14px;">Explore Deals</a>
        </div>

        <div class="genz-card" style="margin:0;">
            <span class="badge-vibe">EASY PAYMENT</span>
            <h3 style="margin:8px 0;">Cash, KHQR &amp; ABA PayWay</h3>
            <p style="margin:0 0 10px;">Flexible payment and real-time order tracking.</p>
            <a href="{{ route('products.index') }}" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">Shop Phones</a>
        </div>
    </div>

    {{-- Newsletter Section --}}
    <div class="genz-card" style="margin-top:24px;">
        <h3 style="margin:0 0 6px;">Stay Updated</h3>
        <p style="margin:0 0 12px;">Get new phone arrivals and store promotions.</p>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Subscribed!');" style="display:flex; gap:8px; flex-wrap:wrap;">
            <input type="email" placeholder="Enter your email" class="genz-input" style="max-width:300px; margin:0;" required>
            <button type="submit" class="genz-btn">Subscribe</button>
        </form>
    </div>

    {{-- Footer Section --}}
    <div style="margin-top:24px; padding-top:16px; border-top:1px solid rgba(0,0,0,0.08); display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <div>
            <strong>PhoneStore</strong>
            <p style="margin:4px 0 0; font-size:14px;">Quality phones &amp; reliable order fulfillment.</p>
        </div>
        <div style="display:flex; gap:14px; align-items:center; flex-wrap:wrap;">
            <a href="{{ route('home') }}" style="text-decoration:none;">Home</a>
            <a href="{{ route('products.index') }}" style="text-decoration:none;">Products</a>
            <a href="{{ route('orders.my') }}" style="text-decoration:none;">Track Order</a>
        </div>
    </div>
</div>
@endsection