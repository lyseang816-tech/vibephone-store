@extends('layout', ['title' => 'Phones - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">SHOP PHONES 📱</span>
    <h1 class="genz-title">Explore Phones</h1>

    <form action="{{ route('products.index') }}" method="GET" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap:12px; align-items:end;">
        <div>
            <label>Search</label>
            <input type="text" name="search" class="genz-input" style="margin-bottom:0;" value="{{ request('search') }}" placeholder="iPhone, Galaxy...">
        </div>

        <div>
            <label>Category</label>
            <select name="category_id" class="genz-select" style="margin-bottom:0;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Min Price ($)</label>
            <input type="number" step="0.01" name="min_price" class="genz-input" style="margin-bottom:0;" value="{{ request('min_price') }}">
        </div>

        <div>
            <label>Max Price ($)</label>
            <input type="number" step="0.01" name="max_price" class="genz-input" style="margin-bottom:0;" value="{{ request('max_price') }}">
        </div>

        <div>
            <button type="submit" class="genz-btn">Filter ✨</button>
        </div>
    </form>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap:18px;">
    @forelse($products as $product)
        <div class="genz-card" style="margin-bottom:0;">
            <span class="badge-vibe">{{ $product->category->name ?? 'Phone' }}</span>
            <h3 style="margin:10px 0 6px;">{{ $product->name }}</h3>
            <p style="margin:0 0 10px;"><strong>${{ number_format($product->price, 2) }}</strong> · Stock: {{ $product->stock }}</p>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('products.detail', $product->id) }}" class="genz-btn genz-btn-cyan">Detail</a>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="genz-btn">Add to Cart</button>
                </form>
            </div>
        </div>
    @empty
        <div class="genz-card">មិនមានទូរស័ព្ទត្រូវនឹងលក្ខខណ្ឌស្វែងរកទេ។</div>
    @endforelse
</div>
@endsection