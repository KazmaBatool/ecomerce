@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card mt-4 border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white text-center py-4 border-0">
                <div class="small text-uppercase opacity-75">Create Your Account</div>
                <h4 class="mb-0 mt-1"><i class="fas fa-user-plus me-2"></i>{{ __('Join LAAM') }}</h4>
            </div>

            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">{{ __('Full Name') }}</label>
                        <input id="name" type="text" class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Enter your full name">

                        @error('name')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter your email">

                        @error('email')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter a password">

                        @error('password')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                        <small class="text-muted">Password must be at least 8 characters</small>
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                        <input id="password-confirm" type="password" class="form-control form-control-lg rounded-3" name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter your password">
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-dark btn-lg rounded-3">
                            <i class="fas fa-user-plus me-2"></i>{{ __('Register') }}
                        </button>
                    </div>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="mb-0">
                            {{ __('Already have an account?') }}
                            <a class="text-decoration-none fw-bold text-dark" href="{{ route('login') }}">
                                {{ __('Login here') }}
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
