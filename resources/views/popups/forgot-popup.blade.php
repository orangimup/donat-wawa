@php
    $forgotOpen = old('intent') === 'forgot';
@endphp

<div class="auth-popup" id="forgotPopup" style="display:none;">
    <button type="button" class="auth-close" aria-label="{{ __('Close') }}" onclick="closeAuthPopup()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"></path></svg>
    </button>

    <div class="auth-head">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Donat Wawa" class="auth-logo">
        <h2>{{ __('Forgot your password?') }}</h2>
        <p>{{ __('Enter your email and we will send you a link to reset your password.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf
        <input type="hidden" name="intent" value="forgot">

        <div class="auth-field">
            <label for="forgot-email">{{ __('Email') }}</label>
            <div class="auth-input {{ $errors->has('email') && $forgotOpen ? 'has-error' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z"></path>
                    <path d="m3.5 6.5 8.5 7 8.5-7"></path>
                </svg>
                <input type="email" id="forgot-email" name="email" placeholder="name@email.com"
                    value="{{ $forgotOpen ? old('email') : '' }}" required autocomplete="email">
            </div>
            @if ($errors->has('email') && $forgotOpen)
                <span class="auth-error">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <button type="submit" class="btn btn-primary auth-submit">{{ __('Send Reset Link') }}</button>
    </form>

    <p class="auth-switch"><a href="#" onclick="openAuthPopup('login'); return false;">{{ __('Back to sign in') }}</a></p>
</div>
