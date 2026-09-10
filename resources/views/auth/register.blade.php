@extends('layouts.app')

@section('header_title')
    Registration
@endsection

@section('content')
    <div class="auth-container"> <h1>Registration</h1>

        <form method="POST" action="{{ route('signUp') }}" class="auth-form">
            @csrf

            <div>
                <input type="email" id="email" name="email" placeholder="Email address" required>
            </div>

            <div>
                <input type="password" id="password" name="password" placeholder="Password" required>

                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <p class="auth-link">
            Do you have an account?
            <a href="{{ route('login') }}">Log In</a>
        </p>
    </div>
@endsection
