@extends('layouts.auth')

@section('auth_title', __('Confirm Password'))
@section('auth_subtitle', __('Please confirm your password before continuing'))

@section('content')
<form method="POST" action="{{ route('password.confirm') }}" class="mc-auth-form-body">
    @csrf

    <div class="mb-3">
        <label for="password" class="form-label">{{ __('Password') }}</label>
        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
        @error('password')
            <div class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('Confirm Password') }}</button>

    @if (Route::has('password.request'))
        <div class="text-center mt-4">
            <a class="mc-auth-link" href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
        </div>
    @endif
</form>
@endsection
