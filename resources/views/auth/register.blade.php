@extends('layouts.auth')

@section('auth_title', 'Create Account')
@section('auth_subtitle', 'Join MamaCare AI for a safer pregnancy journey.')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label fw-bold small text-uppercase tracking-wider">Full Name</label>
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="e.g. Jane Doe">
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-bold small text-uppercase tracking-wider">Email Address</label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-bold small text-uppercase tracking-wider">Password</label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="••••••••">
        @error('password')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password-confirm" class="form-label fw-bold small text-uppercase tracking-wider">Confirm Password</label>
        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
            Register Now
        </button>
    </div>

    <div class="mt-4 text-center">
        <p class="text-muted small mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Login Here</a></p>
    </div>
</form>
@endsection
