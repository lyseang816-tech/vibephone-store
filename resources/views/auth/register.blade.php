@extends('layout', ['title' => 'Register - PhoneStore'])

@section('content')
<div class="genz-card" style="max-width:480px; margin:20px auto;">
    <span class="badge-vibe">CREATE ACCOUNT</span>
    <h1 class="genz-title" style="margin:6px 0 12px;">Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div style="margin-bottom:12px;">
            <label style="display:block; margin-bottom:6px;"><strong>Full Name</strong></label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" class="genz-input" style="margin:0;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label style="display:block; margin-bottom:6px;"><strong>Email</strong></label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="genz-input" style="margin:0;" required>
        </div>

        <div style="margin-bottom:12px;">
            <label style="display:block; margin-bottom:6px;"><strong>Phone</strong></label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="012345678" class="genz-input" style="margin:0;">
        </div>

        <div style="margin-bottom:12px;">
            <label style="display:block; margin-bottom:6px;"><strong>Address</strong></label>
            <input type="text" name="address" value="{{ old('address') }}" placeholder="Phnom Penh" class="genz-input" style="margin:0;">
        </div>

        <div style="margin-bottom:12px;">
            <label style="display:block; margin-bottom:6px;"><strong>Password</strong></label>
            <input type="password" name="password" placeholder="Password" class="genz-input" style="margin:0;" required>
        </div>

        <div style="margin-bottom:14px;">
            <label style="display:block; margin-bottom:6px;"><strong>Confirm Password</strong></label>
            <input type="password" name="password_confirmation" placeholder="Confirm password" class="genz-input" style="margin:0;" required>
        </div>

        <button type="submit" class="genz-btn" style="width:100%;">Register</button>
    </form>

    <p style="margin-top:14px; text-align:center;">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
@endsection