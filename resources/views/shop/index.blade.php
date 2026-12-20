@extends('layout', ['title' => 'PhoneStore - Home'])

@section('content')
    <div class="category-strip">
        <a href="{{ route('products.index') }}" class="{{ request('category_id') ? '' : 'active' }}">All Phones</a>
        @foreach($categories as $category)
            <a
                href="{{ route('products.index', ['category_id' => $category->id]) }}"
                class="{{ (string) request('category_id') === (string) $category->id ? 'active' : '' }}"
            >
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <section class="hero-banner">
        <span class="hero-kicker">NEW ARRIVALS</span>
        <h1>Upgrade Your Phone Everyday</h1>
        <p>Latest smartphones, great prices, fast delivery with Cash, KHQR &amp; ABA PayWay.</p>
        <a href="{{ route('products.index') }}" class="btn-primary-navy">Shop Now &rarr;</a>
    </section>

    <section style="margin-bottom:28px;">
        <h2 class="section-title">Shop by Category</h2>
        <div class="category-grid">
            @if(count($categories) > 0)
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="category-card">
                        <strong>{{ $category->name }}</strong>
                    </a>
                @endforeach
            @else
                <p>No categories yet.</p>
            @endif
        </div>
    </section>

    <section style="margin-bottom:28px;">
        <div class="section-header">
            <h2 class="section-title" style="margin:0;">Featured Products</h2>
            <a href="{{ route('products.index') }}" class="section-link">View All &rarr;</a>
        </div>

        <div class="products-grid">
            @if(count($featuredProducts) > 0)
                @foreach($featuredProducts as $product)
                    <article class="product-card">
                        <div class="product-img-frame">
                            @if(!empty($product->image))
                                <img
                                    src="{{ asset('images/products/' . basename($product->image)) }}"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <span style="color:#94a3b8; font-size:13px;">No Image</span>
                            @endif
                        </div>

                        <span class="product-badge">{{ $product->category->name ?? 'Phone' }}</span>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p class="product-price">${{ number_format($product->price, 2) }}</p>

                        <div class="product-actions">
                            @auth
                                <a href="{{ route('products.show', $product->id) }}" class="btn-outline-blue">Detail</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-outline-blue">Login for Detail</a>
                            @endauth

                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-primary-navy" style="width:100%;">Add to Cart</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            @else
                <p>No featured phones available yet.</p>
            @endif
        </div>
    </section>

    <section class="promo-grid">
        <div class="promo-card">
            <span class="product-badge">PROMO</span>
            <h3 style="margin:10px 0 6px;">Flash Deals on Flagships</h3>
            <p style="margin:0 0 14px; color:#64748b;">Special prices on top smartphone models.</p>
            <a href="{{ route('products.index', ['filter' => 'price_asc']) }}" class="btn-primary-navy">Explore Deals</a>
        </div>

        <div class="promo-card">
            <span class="product-badge">EASY PAYMENT</span>
            <h3 style="margin:10px 0 6px;">Cash, KHQR &amp; ABA PayWay</h3>
            <p style="margin:0 0 14px; color:#64748b;">Flexible payment and real-time order tracking.</p>
            <a href="{{ route('products.index') }}" class="btn-outline-blue" style="display:inline-block;">Shop Phones</a>
        </div>
    </section>

    <section class="newsletter-card">
        <h3 style="margin:0 0 6px;">Stay Updated</h3>
        <p style="margin:0 0 12px; color:#64748b;">Get new phone arrivals and store promotions.</p>
        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Subscribed!');" class="newsletter-form">
            <input type="email" placeholder="Enter your email" required>
            <button type="submit" class="btn-primary-navy">Subscribe</button>
        </form>
    </section>
@endsection