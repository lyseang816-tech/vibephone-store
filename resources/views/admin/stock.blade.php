@extends('layout', ['title' => 'Stock Management - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN STOCK 📦</span>
            <h1 class="admin-title">Stock Management</h1>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-primary-navy">Manage Products</a>
    </div>

    @if(session('success'))
        <div class="admin-stat-box" style="margin-bottom:16px; border-color:#86efac; background:#f0fdf4;">
            <strong style="color:#166534;">{{ session('success') }}</strong>
        </div>
    @endif

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Current Stock</th>
                    <th>Update Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>
                            {{ $product->stock }}
                            @if($product->stock <= 5)
                                <span class="product-badge" style="margin-left:6px;">Low Stock</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.stock.update', $product->id) }}" method="POST" class="admin-inline-form">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="stock" min="0" value="{{ $product->stock }}" class="admin-input-sm" required>
                                <button type="submit" class="btn-primary-navy" style="padding:7px 14px; font-size:13px;">Update Stock</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="color:var(--slate-500);">មិនទាន់មាន Product នៅឡើយទេ។</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection