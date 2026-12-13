@extends('layout', ['title' => 'Shopping Cart - VibePhone'])

@section('content')
<div class="genz-card">
    <span class="badge-vibe">SHOPPING CART 🛒</span>
    <h1 class="genz-title">Your Cart</h1>

    @if(empty($cart))
        <p>កន្ត្រករបស់អ្នកទទេ។ <a href="{{ route('products.index') }}" class="genz-btn">Browse Phones</a></p>
    @else
        <table class="genz-table">
            <thead>
                <tr>
                    <th>Phone</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td><strong>{{ $item['name'] }}</strong></td>
                        <td>${{ number_format($item['price'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $id) }}" method="POST" style="display:inline-flex; gap:6px;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" min="1" value="{{ $item['quantity'] }}" class="genz-input" style="width:75px; margin:0; padding:6px 10px;">
                                <button type="submit" class="genz-btn genz-btn-cyan" style="padding:6px 12px;">Update</button>
                            </form>
                        </td>
                        <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="genz-btn" style="padding:6px 12px;">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top:20px; display:flex; justify-content:space-between; align-items:center;">
            <h3>Total: ${{ number_format($total, 2) }}</h3>
            <a href="{{ route('checkout.show') }}" class="genz-btn">Proceed to Checkout →</a>
        </div>
    @endif
</div>
@endsection