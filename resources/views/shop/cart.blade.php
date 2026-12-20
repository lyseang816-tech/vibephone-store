@extends('layout', ['title' => 'Shopping Cart - PhoneStore'])

@section('content')
<div class="cart-card">
    <span class="product-badge">SHOPPING CART 🛒</span>
    <h1 class="cart-title" style="margin-top: 10px;">Your Cart</h1>

    @if(empty($cart))
        <p style="color: var(--slate-500); margin: 0 0 16px;">កន្ត្រករបស់អ្នកទទេ។</p>
        <a href="{{ route('products.index') }}" class="btn-primary-navy">Browse Phones</a>
    @else
        <div class="cart-table-wrap">
            <table class="cart-table">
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
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="cart-qty-form">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        value="{{ $item['quantity'] }}"
                                        class="cart-qty-input"
                                        aria-label="Quantity"
                                    >
                                    <button type="submit" class="btn-secondary-soft">Update</button>
                                </form>
                            </td>
                            <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-soft">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <h3 class="cart-total" style="margin:0;">Total: ${{ number_format($total, 2) }}</h3>
            <a href="{{ route('checkout.show') }}" class="btn-primary-navy">Proceed to Checkout &rarr;</a>
        </div>
    @endif
</div>
@endsection