@extends('layout', ['title' => 'Phones - PhoneStore'])

@section('content')
<style>
    .filter-card {
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr auto;
        gap: 12px;
        align-items: end;
    }
    @media (max-width: 720px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }
    .filter-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--slate-700);
        margin-bottom: 6px;
    }
    .filter-input {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        background: var(--white);
        color: var(--slate-900);
    }
    .product-meta {
        margin: 0;
        font-size: 13.5px;
        color: var(--slate-500);
    }
    .empty-state {
        background: var(--white);
        border: 1px solid var(--slate-200);
        border-radius: 14px;
        padding: 24px;
        color: var(--slate-700);
    }
    .img-placeholder {
        font-size: 13px;
        color: var(--slate-500);
    }
</style>

@if(isset($categories) && $categories->count())
    <div class="category-strip">
        <a
            href="{{ route('products.index', request()->except('category_id')) }}"
            class="{{ request('category_id') ? '' : 'active' }}"
        >
            All Phones
        </a>
        @foreach($categories as $cat)
            <a
                href="{{ route('products.index', array_merge(request()->except('page'), ['category_id' => $cat->id])) }}"
                class="{{ (string) request('category_id') === (string) $cat->id ? 'active' : '' }}"
            >
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
@endif

<div class="filter-card">
    <span class="product-badge">SHOP PHONES</span>
    <h1 class="section-title" style="font-size: 28px; margin-top: 10px;">Explore Phones</h1>

    <form action="{{ route('products.index') }}" method="GET" class="filter-grid">
        @if(request('category_id'))
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
        @endif

        

        <div class="filter-group">
            <label for="filter">Sort Price</label>
            <select id="filter" name="filter" class="filter-input">
                <option value="price_asc" {{ request('filter', 'price_asc') === 'price_asc' ? 'selected' : '' }}>
                    Low to High
                </option>
                <option value="price_desc" {{ request('filter') === 'price_desc' ? 'selected' : '' }}>
                    High to Low
                </option>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-primary-navy" style="min-width: 110px;">Apply</button>
        </div>
    </form>
</div>

<div class="products-grid">
    @forelse($products as $product)
        @php
            $img = $product->image ?? $product->image_url ?? null;
        @endphp

        <div class="product-card">
            <div class="product-img-frame">
                @if($img)
                    <img
                        src="{{ asset('images/products/' . basename($img)) }}"
                        alt="{{ $product->name }}"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                    >
                    <span class="img-placeholder" style="display:none;">No Image</span>
                @else
                    <span class="img-placeholder">No Image</span>
                @endif
            </div>

            <span class="product-badge">{{ $product->category->name ?? 'Phone' }}</span>
            <h3 class="product-title">{{ $product->name }}</h3>
            <p class="product-price">${{ number_format($product->price, 2) }}</p>
            <p class="product-meta">Stock: {{ $product->stock }}</p>

            <div class="product-actions">
                <a href="{{ route('products.show', $product->id) }}" class="btn-outline-blue">Detail</a>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary-navy" style="width:100%;">Add to Cart</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty-state">មិនមានទូរស័ព្ទត្រូវនឹងលក្ខខណ្ឌស្វែងរកទេ។</div>
    @endforelse
</div>
@endsection