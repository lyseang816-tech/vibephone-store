@extends('layout', ['title' => 'Product Management - Admin'])

@section('content')
<div class="genz-card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
        <div>
            <span class="badge-vibe">ADMIN PANEL</span>
            <h1 class="genz-title" style="margin:6px 0 0;">Product Management</h1>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ url('/') }}" class="genz-btn genz-btn-cyan" style="padding:8px 14px;">← Back to Store</a>
            <a href="{{ route('admin.dashboard') }}" class="genz-btn" style="padding:8px 14px;">Dashboard</a>
        </div>
    </div>

    @if(session('success'))
        <div class="genz-card" style="margin-top:0; margin-bottom:16px; padding:12px 16px;">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if($errors->any())
        <div class="genz-card" style="margin-top:0; margin-bottom:16px; padding:12px 16px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add New Product --}}
    <div class="genz-card" style="margin-top:0;">
        <h2 class="genz-title" style="font-size:20px; margin-top:0;">Add New Product</h2>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:12px;">
                <label style="display:block; margin-bottom:6px;"><strong>Category</strong></label>
                <select name="category_id" class="genz-input" style="margin:0;" required>
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block; margin-bottom:6px;"><strong>Product Name</strong></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. iPhone 17 Pro Max" class="genz-input" style="margin:0;" required>
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block; margin-bottom:6px;"><strong>Description</strong></label>
                <textarea name="description" rows="4" placeholder="Specs, storage, color, warranty..." class="genz-input" style="margin:0;">{{ old('description') }}</textarea>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px; margin-bottom:12px;">
                <div>
                    <label style="display:block; margin-bottom:6px;"><strong>Price ($)</strong></label>
                    <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" placeholder="0.00" class="genz-input" style="margin:0;" required>
                </div>

                <div>
                    <label style="display:block; margin-bottom:6px;"><strong>Stock</strong></label>
                    <input type="number" min="0" name="stock" value="{{ old('stock', 10) }}" placeholder="0" class="genz-input" style="margin:0;" required>
                </div>

                <div>
                    <label style="display:block; margin-bottom:6px;"><strong>Status</strong></label>
                    <select name="status" class="genz-input" style="margin:0;" required>
                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="display:block; margin-bottom:6px;"><strong>Product Image</strong></label>
                <input type="file" name="image" accept="image/*" class="genz-input" style="margin:0;">
            </div>

            <button type="submit" class="genz-btn" style="width:100%;">+ Add Product</button>
        </form>
    </div>

    {{-- Product List --}}
    <div class="genz-card" style="margin-top:20px; overflow-x:auto;">
        <h2 class="genz-title" style="font-size:20px; margin-top:0;">Product List</h2>

        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="border-bottom:2px solid rgba(0,0,0,0.1);">
                    <th style="padding:10px;">ID</th>
                    <th style="padding:10px;">Image</th>
                    <th style="padding:10px;">Name</th>
                    <th style="padding:10px;">Category</th>
                    <th style="padding:10px;">Price</th>
                    <th style="padding:10px;">Stock</th>
                    <th style="padding:10px;">Status</th>
                    <th style="padding:10px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr style="border-bottom:1px solid rgba(0,0,0,0.08);">
                        <td style="padding:10px;">{{ $product->id }}</td>
                        <td style="padding:10px;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:56px; height:56px; object-fit:cover; border-radius:8px;">
                            @else
                                <span class="badge-vibe">No Image</span>
                            @endif
                        </td>
                        <td style="padding:10px;"><strong>{{ $product->name }}</strong></td>
                        <td style="padding:10px;">{{ $product->category->name ?? '-' }}</td>
                        <td style="padding:10px;">${{ number_format($product->price, 2) }}</td>
                        <td style="padding:10px;">{{ $product->stock }}</td>
                        <td style="padding:10px;">
                            <span class="badge-vibe">{{ ucfirst($product->status ?? 'active') }}</span>
                        </td>
                        <td style="padding:10px;">
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                <button type="button" onclick="toggleEdit({{ $product->id }})" class="genz-btn genz-btn-cyan" style="padding:6px 10px;">Edit</button>

                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="genz-btn" style="padding:6px 10px;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Inline Edit Row --}}
                    <tr id="edit-row-{{ $product->id }}" style="display:none; background:rgba(0,0,0,0.02);">
                        <td colspan="8" style="padding:14px;">
                            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:10px; margin-bottom:10px;">
                                    <select name="category_id" class="genz-input" style="margin:0;" required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <input type="text" name="name" value="{{ $product->name }}" class="genz-input" style="margin:0;" required>
                                    <input type="number" step="0.01" min="0" name="price" value="{{ $product->price }}" class="genz-input" style="margin:0;" required>
                                    <input type="number" min="0" name="stock" value="{{ $product->stock }}" class="genz-input" style="margin:0;" required>

                                    <select name="status" class="genz-input" style="margin:0;" required>
                                        <option value="active" {{ ($product->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ ($product->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>

                                    <input type="file" name="image" accept="image/*" class="genz-input" style="margin:0;">
                                </div>

                                <textarea name="description" rows="3" placeholder="Description" class="genz-input" style="margin-bottom:10px;">{{ $product->description }}</textarea>

                                <button type="submit" class="genz-btn" style="padding:7px 14px;">Save Changes</button>
                                <button type="button" onclick="toggleEdit({{ $product->id }})" class="genz-btn genz-btn-cyan" style="padding:7px 14px;">Cancel</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding:14px; text-align:center;">No products found. Add your first phone above.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleEdit(id) {
    const row = document.getElementById('edit-row-' + id);
    if (!row) return;
    row.style.display = (row.style.display === 'none' || row.style.display === '') ? 'table-row' : 'none';
}
</script>
@endsection