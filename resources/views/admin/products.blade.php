@extends('layout', ['title' => 'Admin Products - VibePhone'])

@section('content')
<div class="genz-card">
    <h1 class="genz-title">Manage Products 📱</h1>
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <label>Category</label>
        <select name="category_id" class="genz-input" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <label>Name</label>
        <input type="text" name="name" class="genz-input" required>

        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="genz-input" required>

        <label>Stock</label>
        <input type="number" name="stock" class="genz-input" value="10" required>

        <label>Status</label>
        <select name="status" class="genz-input">
            <option value="active">active</option>
            <option value="inactive">inactive</option>
        </select>

        <label>Description</label>
        <textarea name="description" rows="2" class="genz-textarea"></textarea>

        <button type="submit" class="genz-btn">Add Product</button>
    </form>
</div>

<div class="genz-card">
    @foreach($products as $product)
        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-top:1px solid rgba(0,0,0,0.08);">
            <div>
                <strong>{{ $product->name }}</strong> ({{ $product->category->name ?? '-' }}) — ${{ number_format($product->price, 2) }} | Stock: {{ $product->stock }}
            </div>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="genz-btn" style="padding:6px 12px;">Delete</button>
            </form>
        </div>
    @endforeach
</div>
@endsection