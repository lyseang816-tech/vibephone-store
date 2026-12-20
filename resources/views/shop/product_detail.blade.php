@extends('layout', ['title' => $product->name . ' - PhoneStore'])

@section('content')
<style>
    .detail-back {
        display: inline-block;
        margin-bottom: 16px;
        color: var(--blue-600);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }
    .detail-card {
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        padding: 28px;
        display: grid;
        grid-template-columns: minmax(280px, 420px) minmax(0, 1fr);
        gap: 32px;
        align-items: start;
    }
    @media (max-width: 820px) {
        .detail-card {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 20px;
        }
    }
    .detail-img-box {
        width: 100%;
        aspect-ratio: 1 / 1;
        max-height: 420px;
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .detail-img-box img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }
    .detail-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .detail-title {
        margin: 4px 0;
        font-size: 28px;
        line-height: 1.25;
        color: var(--navy-900);
    }
    .detail-price {
        margin: 4px 0;
        font-size: 24px;
        font-weight: 800;
        color: var(--navy-700);
    }
    .detail-stock {
        margin: 0;
        font-size: 14px;
        color: var(--slate-700);
    }
    .detail-desc {
        margin-top: 10px;
        padding: 14px 16px;
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: 12px;
        color: var(--slate-700);
        font-size: 14px;
        white-space: pre-line;
    }
    .detail-cart-form {
        margin-top: 14px;
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }
    .detail-qty {
        width: 90px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: var(--white);
        color: var(--slate-900);
    }
</style>

<a href="{{ route('products.index') }}" class="detail-back">&larr; Back to Products</a>

<div class="detail-card">
    <div class="detail-img-box">
        @if($product->image)
            <img
                src="{{ asset('images/products/' . basename($product->image)) }}"
                alt="{{ $product->name }}"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
            >
            <span style="display:none; color: var(--slate-500); font-size: 14px;">No Image</span>
        @else
            <span style="color: var(--slate-500); font-size: 14px;">No Image</span>
        @endif
    </div>

    <div class="detail-info">
        <span class="product-badge">{{ $product->category->name ?? 'Phone' }}</span>
        <h1 class="detail-title">{{ $product->name }}</h1>
        <p class="detail-price">${{ number_format($product->price, 2) }}</p>
        <p class="detail-stock"><strong>Stock:</strong> {{ $product->stock }}</p>

        @if($product->description)
            <div class="detail-desc">{{ $product->description }}</div>
        @endif

        <form action="{{ route('cart.add', $product) }}" method="POST" class="detail-cart-form">
            @csrf
            <input
                type="number"
                name="quantity"
                value="1"
                min="1"
                max="{{ max(1, (int) $product->stock) }}"
                class="detail-qty"
                aria-label="Quantity"
            >
            <button type="submit" class="btn-primary-navy" {{ $product->stock < 1 ? 'disabled' : '' }}>
                + Add to Cart
            </button>
        </form>
    </div>
</div>
@endsection