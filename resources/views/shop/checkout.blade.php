@extends('layout', ['title' => 'Checkout - PhoneStore'])

@section('content')
<style>
    .checkout-payment-box {
        margin-top: 14px;
        padding: 18px;
        border-radius: 12px;
        background: var(--slate-50);
        border: 1.5px dashed #cbd5e1;
    }
    .checkout-payment-title {
        display: inline-block;
        font-size: 14px;
        font-weight: 700;
        color: var(--navy-900);
        margin-bottom: 6px;
    }
    .checkout-payment-box p {
        margin: 0 0 12px;
        font-size: 13.5px;
        line-height: 1.55;
        color: var(--slate-700);
    }
    .checkout-qr-frame {
        display: inline-block;
        background: var(--white);
        padding: 12px;
        border-radius: 12px;
        border: 1px solid var(--slate-200);
    }
    .checkout-qr-frame img {
        display: block;
        width: 210px;
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }
    .checkout-error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 18px;
        font-size: 14px;
    }
    .checkout-error-box ul {
        margin: 0;
        padding-left: 18px;
    }
</style>

<div class="checkout-card">
    <span class="product-badge">PHONESTORE CHECKOUT</span>
    <h1 class="checkout-title">Shipping Information &amp; Payment</h1>
    <p class="checkout-subtitle">Complete your delivery details and choose how you want to pay.</p>

    @if ($errors->any())
        <div class="checkout-error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf

        <div class="checkout-field">
            <label for="customer_name">Customer Name</label>
            <input
                type="text"
                id="customer_name"
                name="customer_name"
                class="checkout-input"
                value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                placeholder="Enter full name"
                required
            >
        </div>

        <div class="checkout-field">
            <label for="phone">Phone Number</label>
            <input
                type="text"
                id="phone"
                name="phone"
                class="checkout-input"
                value="{{ old('phone', auth()->user()->phone ?? '') }}"
                placeholder="e.g. 012 345 678"
                required
            >
        </div>

        <div class="checkout-field">
            <label for="shipping_address">Shipping Address</label>
            <textarea
                id="shipping_address"
                name="shipping_address"
                rows="3"
                class="checkout-input"
                placeholder="Street, Sangkat/Khan, City/Province"
                required
            >{{ old('shipping_address', auth()->user()->address ?? '') }}</textarea>
        </div>

        <div class="checkout-field">
            <label for="payment_method">Payment Method</label>
            <select name="payment_method" id="payment_method" class="checkout-input" onchange="showPayment()" required>
                <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash on Delivery</option>
                <option value="KHQR" {{ old('payment_method') == 'KHQR' ? 'selected' : '' }}>KHQR</option>
            </select>
        </div>

        {{-- KHQR Payment Box --}}
        <div id="box-khqr" class="checkout-payment-box" style="display: none;">
            <span class="checkout-payment-title">KHQR Payment</span>
            <p>Scan the KHQR code below, then click <strong>Place Order</strong>. Payment stays <strong>Pending</strong> until Admin verifies it.</p>
            <div class="checkout-qr-frame">
                <img src="{{ asset('images/khqr.png') }}" alt="KHQR Code">
            </div>
        </div>

        <div class="checkout-total-box">
            <span class="checkout-total-label">Total Amount</span>
            <span class="checkout-total-value">${{ number_format($total ?? 0, 2) }}</span>
        </div>

        <button type="submit" class="btn-primary-navy" style="width:100%;">Place Order</button>
    </form>
</div>

<script>
    function showPayment() {
        const method = document.getElementById('payment_method').value;
        document.getElementById('box-khqr').style.display = (method === 'KHQR') ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', showPayment);
</script>
@endsection