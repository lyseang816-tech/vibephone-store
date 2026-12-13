@extends('layout', ['title' => $product->name . ' - Phone Store'])

@section('content')
<div class="genz-card">
    <div style="margin-bottom:14px;">
        <a href="{{ route('products.index') }}" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">← Back to Products</a>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; align-items:start;">
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%; max-height:360px; object-fit:cover; border-radius:12px;">
            @else
                <div class="genz-card" style="text-align:center; padding:40px;">No Image</div>
            @endif
        </div>

        <div>
            <span class="badge-vibe">{{ $product->category->name ?? 'Phone' }}</span>
            <h1 class="genz-title" style="margin:8px 0;">{{ $product->name }}</h1>
            <p style="font-size:24px; font-weight:bold; margin:8px 0;">${{ number_format($product->price, 2) }}</p>
            <p style="margin:6px 0;"><strong>Stock:</strong> {{ $product->stock }}</p>
            @if($product->description)
                <div class="genz-card" style="margin-top:12px; padding:12px; white-space:pre-line;">{{ $product->description }}</div>
            @endif

            <form action="{{ route('cart.add', $product) }}" method="POST" style="margin-top:16px; display:flex; gap:10px; align-items:center;">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" class="genz-input" style="width:90px; margin:0;">
                <button type="submit" class="genz-btn">+ Add to Cart</button>
            </form>
        </div>
    </div>
</div>
@endsection