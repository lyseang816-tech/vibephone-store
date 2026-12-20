@extends('layout', ['title' => 'Manage Products - PhoneStore'])

@section('content')
<div class="admin-card" style="margin-bottom:20px;">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN CATALOG 📱</span>
            <h1 class="admin-title">Manage Products</h1>
        </div>
        <a href="{{ route('admin.stock.index') }}" class="btn-outline-blue">&larr; Back to Stock</a>
    </div>

    @if(session('success'))
        <div class="admin-stat-box" style="margin-bottom:16px; border-color:#86efac; background:#f0fdf4;">
            <strong style="color:#166534;">{{ session('success') }}</strong>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px;">
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" class="checkout-input" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="name">Phone Name</label>
                <input id="name" type="text" name="name" class="checkout-input" placeholder="e.g. iPhone 17 Air" required>
            </div>
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="price">Price ($)</label>
                <input id="price" type="number" step="0.01" min="0" name="price" class="checkout-input" required>
            </div>
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="stock">Stock</label>
                <input id="stock" type="number" min="0" name="stock" class="checkout-input" value="10" required>
            </div>
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="status">Status</label>
                <select id="status" name="status" class="checkout-input">
                    <option value="active">active (Show on Home)</option>
                    <option value="inactive">inactive</option>
                </select>
            </div>
            <div class="checkout-field" style="margin-bottom:0;">
                <label for="image">Product Image</label>
                <input id="image" type="file" name="image" accept="image/*" class="checkout-input">
            </div>
        </div>

        <div class="checkout-field" style="margin-top:12px;">
            <label for="description">Description / Details</label>
            <textarea id="description" name="description" rows="2" class="checkout-input"></textarea>
        </div>

        <button type="submit" class="btn-primary-navy">Add Product</button>
    </form>
</div>

<div class="admin-card">
    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><span class="product-badge">{{ $product->status ?? 'active' }}</span></td>
                        <td>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="admin-inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-outline-blue" style="padding:6px 12px; font-size:13px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection