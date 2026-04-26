@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card mt-4 border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white text-center py-4 border-0">
                <div class="small text-uppercase opacity-75">Welcome Back</div>
                <h4 class="mb-0 mt-1"><i class="fas fa-right-to-bracket me-2"></i>{{ __('Login to LAAM') }}</h4>
            </div>

            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">

                        @error('email')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">

                        @error('password')
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-dark btn-lg rounded-3">
                            <i class="fas fa-sign-in-alt me-2"></i>{{ __('Login') }}
                        </button>
                    </div>

                    <hr class="my-4">

                    <div class="text-center">
                        @if (Route::has('password.request'))
                            <p>
                                <a class="text-decoration-none" href="{{ route('password.request') }}">
                                    <i class="fas fa-key"></i> {{ __('Forgot Your Password?') }}
                                </a>
                            </p>
                        @endif

                        @if (Route::has('register'))
                            <p class="mb-0">
                                {{ __("Don't have an account?") }}
                                <a class="text-decoration-none fw-bold text-dark" href="{{ route('register') }}">
                                    {{ __('Register now') }}
                                </a>
                            </p>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
