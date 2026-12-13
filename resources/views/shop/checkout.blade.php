<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - VibePhone</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Kantumruy Pro', Arial, sans-serif;
            background: linear-gradient(135deg, #f3e8ff 0%, #fce7f3 50%, #e0e7ff 100%);
            min-height: 100vh;
            margin: 0;
            padding: 32px 16px;
            color: #1e1b4b;
        }

        .checkout-wrapper {
            max-width: 720px;
            margin: 0 auto;
        }

        .top-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(90deg, #7c3aed, #db2777);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 14px;
            box-shadow: 0 6px 16px rgba(124, 58, 237, 0.25);
        }

        .card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(139, 92, 246, 0.18);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(76, 29, 149, 0.12);
        }

        .card-header {
            border-bottom: 1px solid #f1e8ff;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }

        .card-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(90deg, #5b21b6, #c026d3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-header p {
            margin: 6px 0 0;
            font-size: 14px;
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #312e81;
            margin-bottom: 8px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 15px;
            color: #111827;
            background: #faf8ff;
            border: 1.5px solid #ddd6fe;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            background: #ffffff;
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.14);
        }

        .payment-box {
            margin-top: 14px;
            padding: 18px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f5f3ff 0%, #fdf2f8 100%);
            border: 1.5px dashed #a855f7;
        }

        .payment-title {
            display: inline-block;
            font-size: 15px;
            font-weight: 800;
            color: #6b21a8;
            margin-bottom: 6px;
        }

        .payment-box p {
            margin: 0 0 12px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #4b5563;
        }

        .qr-frame {
            display: inline-block;
            background: #ffffff;
            padding: 12px;
            border-radius: 16px;
            border: 2px solid #e9d5ff;
            box-shadow: 0 10px 24px rgba(107, 33, 168, 0.12);
        }

        .qr-frame img {
            display: block;
            width: 210px;
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .total-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 22px;
            padding: 16px 20px;
            border-radius: 16px;
            background: linear-gradient(90deg, #ede9fe 0%, #fce7f3 100%);
            border: 1px solid #d8b4fe;
        }

        .total-label {
            font-size: 15px;
            font-weight: 700;
            color: #4c1d95;
        }

        .total-value {
            font-size: 22px;
            font-weight: 800;
            color: #6d28d9;
        }

        .btn-submit {
            width: 100%;
            margin-top: 20px;
            padding: 14px 20px;
            border: none;
            border-radius: 14px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(90deg, #7c3aed 0%, #9333ea 55%, #c026d3 100%);
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(124, 58, 237, 0.28);
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(124, 58, 237, 0.36);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .error-box ul {
            margin: 0;
            padding-left: 18px;
        }

        @media (max-width: 540px) {
            .card {
                padding: 20px 16px;
                border-radius: 18px;
            }

            .total-banner {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
        }
    </style>
</head>
<body>
<div class="checkout-wrapper">
    <div class="top-badge">VIBEPONE CHECKOUT</div>

    <div class="card">
        <div class="card-header">
            <h2>Shipping Information &amp; Payment</h2>
            <p>Complete your delivery details and choose how you want to pay.</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.place') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="customer_name">Customer Name</label>
                <input type="text" id="customer_name" name="customer_name"
                       value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                       placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone') }}"
                       placeholder="e.g. 012 345 678" required>
            </div>

            <div class="form-group">
                <label for="shipping_address">Shipping Address</label>
                <textarea id="shipping_address" name="shipping_address" rows="3"
                          placeholder="Street, Sangkat/Khan, City/Province" required>{{ old('shipping_address') }}</textarea>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" onchange="showPayment()" required>
                    <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash on Delivery</option>
                    <option value="KHQR" {{ old('payment_method') == 'KHQR' ? 'selected' : '' }}>KHQR</option>
                </select>
            </div>

            {{-- KHQR Payment Box --}}
            <div id="box-khqr" class="payment-box" style="display: none;">
                <span class="payment-title">KHQR Payment</span>
                <p>Scan the KHQR code below, then click <strong>Place Order</strong>. Payment stays <strong>Pending</strong> until Admin verifies it.</p>
                <div class="qr-frame">
                    <img src="{{ asset('images/khqr.png') }}" alt="KHQR Code">
                </div>
            </div>

            <div class="total-banner">
                <span class="total-label">Total Amount</span>
                <span class="total-value">${{ number_format($total ?? 0, 2) }}</span>
            </div>

            <button type="submit" class="btn-submit">Place Order</button>
        </form>
    </div>
</div>

<script>
    function showPayment() {
        const method = document.getElementById('payment_method').value;
        document.getElementById('box-khqr').style.display = (method === 'KHQR') ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', showPayment);
</script>
</body>
</html>