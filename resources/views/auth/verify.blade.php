@extends('layouts.auth')

@section('auth_title', __('Verify Email'))
@section('auth_subtitle', __('Check your inbox for the verification link'))

@section('content')
@if (session('resent'))
    <div class="alert alert-success" role="alert">
        {{ __('A fresh verification link has been sent to your email address.') }}
    </div>
@endif

<div class="mc-auth-form-body">
    <div class="mb-3 text-muted">
        {{ __('Before proceeding, please check your email for a verification link.') }}
    </div>

    <div class="mb-3">
        {{ __('If you did not receive the email') }},
    </div>

    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-lg w-100">{{ __('Request Another Link') }}</button>
    </form>
</div>
@endsection
