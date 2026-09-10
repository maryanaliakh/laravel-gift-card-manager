@extends('layouts.app')

@section('header_title')
    Log In
@endsection

@section('content')
    <div class="auth-container">
        <h1>Log In</h1>

        <form method="POST" action="" class="auth-form">
            @csrf

            <div>
                <input type="email" id="email" name="email" placeholder="Email address" required>
            </div>

            <div>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">Log In</button>
        </form>

        <p class="auth-link">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>
    </div>
@endsection
