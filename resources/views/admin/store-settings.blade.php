@extends('layouts.admin')

@section('title', 'Store Settings — Donat Wawa')

@push('styles')
    @vite('resources/css/admin/store-settings.css')
@endpush

@section('content')

    @php
        $enabled = old('ordering_enabled', $setting->ordering_enabled ? '1' : '0') === '1';

        $openValue = old('order_open', $setting->opensAt());
        $closeValue = old('order_close', $setting->closesAt());
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ __('Store Settings') }}</h1>
            <p>{{ __('Set ordering hours and open or close ordering when you need to.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.store-settings.update') }}" id="storeSettingsForm" class="store-layout">
        @csrf
        @method('PUT')
        <input type="hidden" name="ordering_enabled" id="orderingEnabled" value="{{ $enabled ? '1' : '0' }}">

        <div class="store-main">
            {{-- Terima pesanan --}}
            <section class="admin-card store-card">
                <div class="store-card-row">
                    <div class="store-card-head">
                        <span class="store-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v10"></path>
                                <path d="M18.4 6.6a9 9 0 1 1-12.8 0"></path>
                            </svg>
                        </span>
                        <div>
                            <h2 id="orderingToggleLabel">{{ __('Accept orders') }}</h2>
                            <p>{{ __('Turn this off when you run out of ingredients or the courier is not available.') }}</p>
                        </div>
                    </div>

                    <button type="button" class="admin-toggle-switch {{ $enabled ? 'is-on' : '' }}" id="orderingToggle"
                        role="switch" aria-checked="{{ $enabled ? 'true' : 'false' }}"
                        aria-labelledby="orderingToggleLabel"></button>
                </div>
            </section>

            {{-- Jam pemesanan --}}
            <section class="admin-card store-card">
                <div class="store-card-head">
                    <span class="store-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>
                    </span>
                    <div>
                        <h2>{{ __('Ordering hours (WIB)') }}</h2>
                        <p>{{ __('Customers can only place orders between these times.') }}</p>
                    </div>
                </div>

                <div class="store-hours">
                    <div class="store-field {{ $errors->has('order_open') ? 'has-error' : '' }}">
                        <label for="order_open">{{ __('Opens') }}</label>
                        <input type="time" name="order_open" id="order_open" value="{{ $openValue }}" required>
                        @error('order_open')
                            <span class="store-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="store-field {{ $errors->has('order_close') ? 'has-error' : '' }}">
                        <label for="order_close">{{ __('Closes') }}</label>
                        <input type="time" name="order_close" id="order_close" value="{{ $closeValue }}" required>
                        @error('order_close')
                            <span class="store-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="store-note">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 11v5M12 8h.01"></path>
                    </svg>
                    <p>
                        {{ __('These hours are also shown as the store hours on the Home, About, and footer.') }}
                        {{ __('Orders already placed before closing can still be paid within their payment window.') }}
                    </p>
                </div>
            </section>

            <div class="store-actions">
                <button type="submit" class="admin-btn">{{ __('Save changes') }}</button>
            </div>
        </div>

    </form>

@endsection

@push('scripts')
    <script>
        (function () {
            const toggle = document.getElementById('orderingToggle');
            const input = document.getElementById('orderingEnabled');

            toggle.addEventListener('click', function () {
                const on = input.value !== '1';
                input.value = on ? '1' : '0';
                toggle.classList.toggle('is-on', on);
                toggle.setAttribute('aria-checked', on ? 'true' : 'false');
            });
        })();
    </script>
@endpush