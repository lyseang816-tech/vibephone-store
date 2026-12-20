@extends('layout', ['title' => 'Products - Admin'])

@section('content')
@php
    $categoryOptions = $categories ?? \App\Models\Category::orderBy('name')->get();
@endphp

<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN PANEL</span>
            <h1 class="admin-title">Products</h1>
        </div>
        <div class="admin-inline-form">
            <button type="button" id="toggleAddBtn" class="btn-primary-navy">+ Add Product</button>
            <a href="{{ route('admin.stock.index') }}" class="btn-outline-blue">Stock</a>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-stat-box" style="margin-bottom:16px; border-color:#86efac; background:#f0fdf4;">
            <strong style="color:#166534;">{{ session('success') }}</strong>
        </div>
    @endif

    <div id="addProductForm" style="display:{{ $errors->any() ? 'block' : 'none' }}; margin-bottom:20px; padding:16px; border:1px solid var(--slate-200); border-radius:12px;">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px;">
                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Category</label>
                    <select name="category_id" class="checkout-input" required>
                        @foreach($categoryOptions as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Phone Name</label>
                    <input type="text" name="name" class="checkout-input" required>
                </div>

                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Price ($)</label>
                    <input type="number" step="0.01" min="0" name="price" class="checkout-input" required>
                </div>

                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Stock</label>
                    <input type="number" min="0" name="stock" value="10" class="checkout-input" required>
                </div>

                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Status</label>
                    <select name="status" class="checkout-input">
                        <option value="active">active</option>
                        <option value="inactive">inactive</option>
                    </select>
                </div>

                <div class="checkout-field" style="margin-bottom:0;">
                    <label>Image</label>
                    <input type="file" name="image" accept="image/*" class="checkout-input">
                </div>
            </div>

            <div class="checkout-field" style="margin-top:12px;">
                <label>Description</label>
                <textarea name="description" rows="2" class="checkout-input"></textarea>
            </div>

            <button type="submit" class="btn-primary-navy">Save Product</button>
        </form>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="product-badge">{{ $product->status ?? 'active' }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('toggleAddBtn').addEventListener('click', function () {
    const box = document.getElementById('addProductForm');
    box.style.display = box.style.display === 'none' ? 'block' : 'none';
});
</script>
@endsection