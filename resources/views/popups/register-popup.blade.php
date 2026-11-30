@php
    $registerOpen = old('intent') === 'register';
@endphp

<div class="auth-popup" id="registerPopup" style="display:none;">
    <button type="button" class="auth-close" aria-label="{{ __('Close') }}" onclick="closeAuthPopup()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"></path></svg>
    </button>

    <div class="auth-head">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Donat Wawa" class="auth-logo">
        <h2>{{ __('Welcome!') }}</h2>
        <p>{{ __('Sign up and experience sweet happiness in every bite.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf
        <input type="hidden" name="intent" value="register">

        <div class="auth-field">
            <label for="register-name">{{ __('Full Name') }}</label>
            <div class="auth-input {{ $errors->has('name') && $registerOpen ? 'has-error' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 21c1.5-4.5 5-6 8-6s6.5 1.5 8 6"></path>
                </svg>
                <input type="text" id="register-name" name="name" placeholder="{{ __('Enter your full name') }}"
                    value="{{ $registerOpen ? old('name') : '' }}" required autocomplete="name">
            </div>
            @if ($errors->has('name') && $registerOpen)
                <span class="auth-error">{{ $errors->first('name') }}</span>
            @endif
        </div>

        <div class="auth-field">
            <label for="register-email">{{ __('Email') }}</label>
            <div class="auth-input {{ $errors->has('email') && $registerOpen ? 'has-error' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Z"></path>
                    <path d="m3.5 6.5 8.5 7 8.5-7"></path>
                </svg>
                <input type="email" id="register-email" name="email" placeholder="name@email.com"
                    value="{{ $registerOpen ? old('email') : '' }}" required autocomplete="email">
            </div>
            @if ($errors->has('email') && $registerOpen)
                <span class="auth-error">{{ $errors->first('email') }}</span>
            @endif
        </div>

        <div class="auth-field">
            <label for="register-phone">{{ __('Phone Number') }}</label>
            <div class="auth-input {{ $errors->has('phone') && $registerOpen ? 'has-error' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .3 2 .7 3a2 2 0 0 1-.5 2.1L8 10.1a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c1 .4 2 .6 3 .7a2 2 0 0 1 1.6 2Z">
                    </path>
                </svg>
                <input type="tel" id="register-phone" name="phone" placeholder="08xx xxxx xxxx"
                    value="{{ $registerOpen ? old('phone') : '' }}" required autocomplete="tel">
            </div>
            @if ($errors->has('phone') && $registerOpen)
                <span class="auth-error">{{ $errors->first('phone') }}</span>
            @endif
        </div>

        <div class="auth-field">
            <label for="register-password">{{ __('Password') }}</label>
            <div class="auth-input {{ $errors->has('password') && $registerOpen ? 'has-error' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                </svg>
                <input type="password" id="register-password" name="password" placeholder="{{ __('Minimum 8 characters') }}" required
                    autocomplete="new-password" minlength="8">
                <button type="button" class="auth-eye" aria-label="{{ __('Show password') }}"
                    onclick="toggleAuthPassword(this)">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
            </div>
            @if ($errors->has('password') && $registerOpen)
                <span class="auth-error">{{ $errors->first('password') }}</span>
            @endif
        </div>

        <button type="submit" class="btn btn-primary auth-submit">{{ __('Register Now') }}</button>
    </form>

    <div class="auth-divider"><span>{{ __('or sign up with') }}</span></div>

    <a href="{{ route('auth.google') }}" class="auth-google">
        <svg width="18" height="18" viewBox="0 0 48 48">
            <path fill="#FFC107"
                d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 8 3l6-6C34.1 5.5 29.3 3.5 24 3.5 12.7 3.5 3.5 12.7 3.5 24S12.7 44.5 24 44.5 44.5 35.3 44.5 24c0-1.2-.1-2.4-.9-3.5Z">
            </path>
            <path fill="#FF3D00"
                d="m6.3 14.7 6.6 4.8C14.6 15.9 18.9 13 24 13c3.1 0 5.8 1.1 8 3l6-6C34.1 6.1 29.3 4 24 4 16 4 9.1 8.6 6.3 14.7Z">
            </path>
            <path fill="#4CAF50"
                d="M24 44.5c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.6 26.7 36.5 24 36.5c-5.3 0-9.6-3.3-11.3-8l-6.5 5c2.8 6.1 9.6 11 17.8 11Z">
            </path>
            <path fill="#1976D2"
                d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.2-4.2 5.6l6.2 5.2C40.9 36 44.5 30.6 44.5 24c0-1.2-.1-2.4-.9-3.5Z">
            </path>
        </svg>
        Google
    </a>

    <p class="auth-switch">{{ __('Already have an account?') }} <a href="#" onclick="openAuthPopup('login'); return false;">{{ __('Sign In') }}</a>
    </p>
</div>