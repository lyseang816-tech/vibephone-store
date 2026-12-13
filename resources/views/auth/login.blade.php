@extends('layout', ['title' => 'Login - VibePhone'])

@section('content')
<div class="genz-card" style="max-width:460px; margin:0 auto;">
    <span class="badge-vibe">WELCOME BACK ✨</span>
    <h1 class="genz-title">Login</h1>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" class="genz-input" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" class="genz-input" required>

        <button type="submit" class="genz-btn">Login 🚀</button>

        <div class="mt-4 text-center text-sm text-gray-600">
        Don't have an account?
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="font-semibold text-purple-600 hover:underline">
                Register
            </a>
        @else
            <a href="{{ url('/register') }}" class="font-semibold text-purple-600 hover:underline">
                Register
            </a>
        @endif
    </div>
    </form>
</div>
@endsection