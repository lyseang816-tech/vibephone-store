@extends('layout', ['title' => 'Admin Categories - PhoneStore'])

@section('content')
<div class="admin-card">
    <div class="admin-header">
        <div>
            <span class="product-badge">ADMIN CATEGORIES 🗂️</span>
            <h1 class="admin-title">Manage Categories</h1>
        </div>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="admin-filter-bar">
        @csrf
        <input type="text" name="name" class="admin-select" style="min-width:240px;" placeholder="New category name" required>
        <button type="submit" class="btn-primary-navy" style="padding:8px 16px; font-size:13.5px;">Add</button>
    </form>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Phones</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="admin-inline-form">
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