@extends('layouts.auth')

@section('auth_title', 'Reset Password')
@section('auth_subtitle', 'Please enter your email to receive a password reset link.')

@section('content')
@if (session('status'))
    <div class="alert alert-success shadow-sm border-0 mb-4" role="alert">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="mc-auth-form-body">
    @csrf

    <div class="mb-4">
        <label for="email" class="form-label fw-bold small text-uppercase tracking-wider">Email Address</label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@example.com">
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
            Send Reset Link
        </button>
    </div>

    <div class="mt-4 text-center">
        <p class="text-muted small mb-0">Remember your password? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Back to Login</a></p>
    </div>
</form>
@endsection
