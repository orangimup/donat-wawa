@extends('layouts.app')

@section('title', __('Reset Password') . ' - Donat Wawa')

@push('styles')
    <style>
        .reset-wrap {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
        }

        .reset-wrap .auth-popup {
            display: block;
            max-height: none;
        }
    </style>
@endpush

@section('content')
    <section class="reset-wrap">
        <div class="auth-popup">
            <div class="auth-head">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Donat Wawa" class="auth-logo">
                <h2>{{ __('Reset Password') }}</h2>
                <p>{{ __('Choose a new password for your account.') }}</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="auth-form">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="auth-field">
                    <label for="reset-email">{{ __('Email') }}</label>
                    <div class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z"></path>
                    <path d="m3.5 6.5 8.5 7 8.5-7"></path>
                </svg>
                        <input type="email" id="reset-email" name="email" value="{{ old('email', $email) }}" required
                            autocomplete="email">
                    </div>
                    @if ($errors->has('email'))
                        <span class="auth-error">{{ $errors->first('email') }}</span>
                    @endif
                </div>

                <div class="auth-field">
                    <label for="reset-password">{{ __('New Password') }}</label>
                    <div class="auth-input {{ $errors->has('password') ? 'has-error' : '' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                </svg>
                        <input type="password" id="reset-password" name="password"
                            placeholder="{{ __('Enter your new password') }}" required autocomplete="new-password" minlength="8">
                        <button type="button" class="auth-eye" aria-label="{{ __('Show password') }}"
                            onclick="toggleAuthPassword(this)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                    @if ($errors->has('password'))
                        <span class="auth-error">{{ $errors->first('password') }}</span>
                    @endif
                </div>

                <div class="auth-field">
                    <label for="reset-password-confirm">{{ __('Confirm New Password') }}</label>
                    <div class="auth-input">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                </svg>
                        <input type="password" id="reset-password-confirm" name="password_confirmation"
                            placeholder="{{ __('Re-enter your new password') }}" required autocomplete="new-password"
                            minlength="8">
                        <button type="button" class="auth-eye" aria-label="{{ __('Show password') }}"
                            onclick="toggleAuthPassword(this)">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary auth-submit">{{ __('Reset Password') }}</button>
            </form>

            <p class="auth-switch"><a href="{{ route('home') }}">{{ __('Back to home') }}</a></p>
        </div>
    </section>
@endsection