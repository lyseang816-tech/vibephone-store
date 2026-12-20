@extends('layout', ['title' => 'Register - PhoneStore'])

@section('content')
<div class="auth-card" style="max-width:480px;">
    <span class="product-badge">CREATE ACCOUNT</span>
    <h1 class="auth-title">Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="auth-field">
            <label for="name">Full Name</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Your name"
                class="auth-input"
                required
            >
            @error('name')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                class="auth-input"
                required
            >
            @error('email')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="phone">Phone</label>
            <input
                id="phone"
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="012345678"
                class="auth-input"
            >
            @error('phone')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="address">Address</label>
            <input
                id="address"
                type="text"
                name="address"
                value="{{ old('address') }}"
                placeholder="Phnom Penh"
                class="auth-input"
            >
            @error('address')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Password"
                class="auth-input"
                required
            >
            @error('password')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Confirm password"
                class="auth-input"
                required
            >
        </div>

        <button type="submit" class="btn-primary-navy" style="width:100%;">Register</button>
    </form>

    <div class="auth-footer" style="text-align:center;">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </div>
</div>
@endsection