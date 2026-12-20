@extends('layout', ['title' => 'Login - PhoneStore'])

@section('content')
<div class="auth-card">
    <span class="product-badge">WELCOME BACK ✨</span>
    <h1 class="auth-title">Login</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="auth-field">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                class="auth-input"
                value="{{ old('email') }}"
                required
                autofocus
            >
            @error('email')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="auth-input"
                required
            >
            @error('password')
                <div style="color:#b91c1c; font-size:13px; margin-top:4px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary-navy" style="width:100%;">Login 🚀</button>
    </form>

    <div class="auth-footer" style="text-align:center;">
        Don't have an account?
        @if (Route::has('register'))
            <a href="{{ route('register') }}">Register</a>
        @else
            <a href="{{ url('/register') }}">Register</a>
        @endif
    </div>
</div>
@endsection