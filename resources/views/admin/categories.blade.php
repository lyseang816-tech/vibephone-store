@extends('layout', ['title' => 'Admin Categories - VibePhone'])

@section('content')
<div class="genz-card">
    <h1 class="genz-title">Manage Categories 🗂️</h1>
    <form action="{{ route('admin.categories.store') }}" method="POST" style="display:flex; gap:10px; align-items:center;">
        @csrf
        <input type="text" name="name" class="genz-input" placeholder="New category name" required style="margin:0;">
        <button type="submit" class="genz-btn">Add</button>
    </form>

    <ul style="margin-top:16px;">
        @foreach($categories as $category)
            <li style="margin-bottom:8px;">
                {{ $category->name }} ({{ $category->products_count }} phones)
                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="genz-btn" style="padding:4px 10px;">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
@endsection