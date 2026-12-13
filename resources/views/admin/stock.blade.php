@extends('layout', ['title' => 'Stock Management - PhoneStore'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">ADMIN STOCK 📦</span>
    <h1 class="genz-title">Stock Management</h1>

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr>
                <th style="text-align:left; padding:8px;">Product</th>
                <th style="text-align:left; padding:8px;">Category</th>
                <th style="text-align:left; padding:8px;">Current Stock</th>
                <th style="text-align:left; padding:8px;">Adjust Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr style="border-top:1px solid rgba(0,0,0,0.08);">
                    <td style="padding:8px;">{{ $product->name }}</td>
                    <td style="padding:8px;">{{ $product->category->name ?? '-' }}</td>
                    <td style="padding:8px;">
                        {{ $product->stock }}
                        @if($product->stock <= 5)
                            <span class="badge-vibe">Low Stock</span>
                        @endif
                    </td>
                    <td style="padding:8px;">
                        <form action="{{ route('admin.stock.update', $product->id) }}" method="POST" style="display:flex; gap:8px; align-items:center;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="stock" min="0" value="{{ $product->stock }}" class="genz-input" style="width:90px; margin:0; padding:6px 10px;" required>
                            <button type="submit" class="genz-btn" style="padding:7px 14px;">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection