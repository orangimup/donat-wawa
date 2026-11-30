@extends('layouts.admin')

@section('title', 'Store Settings — Donat Wawa')

@push('styles')
    @vite('resources/css/admin/store-settings.css')
@endpush

@section('content')

    @php
        $enabled = old('ordering_enabled', $setting->ordering_enabled ? '1' : '0') === '1';

        [$pillClass, $pillLabel] = match ($state) {
            \App\Models\StoreSetting::STATE_OPEN,
            \App\Models\StoreSetting::STATE_CLOSING_SOON => ['store-pill-open', 'Open for orders'],
            \App\Models\StoreSetting::STATE_CLOSED_MANUAL => ['store-pill-off', 'Closed by admin'],
            default => ['store-pill-hours', 'Closed, outside ordering hours'],
        };
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ __('Store Settings') }}</h1>
            <p>{{ __('Set ordering hours and open or close ordering when you need to.') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.store-settings.update') }}" id="storeSettingsForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="ordering_enabled" id="orderingEnabled" value="{{ $enabled ? '1' : '0' }}">

        <div class="admin-card store-card">
            <div class="store-card-row">
                <div>
                    <h2 id="orderingToggleLabel">{{ __('Accept orders') }}</h2>
                    <p>{{ __('Turn this off when you run out of ingredients or the courier is not available.') }}</p>
                </div>
                <button type="button" class="admin-toggle-switch {{ $enabled ? 'is-on' : '' }}" id="orderingToggle"
                    role="switch" aria-checked="{{ $enabled ? 'true' : 'false' }}"
                    aria-labelledby="orderingToggleLabel"></button>
            </div>

            <div class="store-status">
                <span>{{ __('Customers currently see:') }}</span>
                <span class="store-pill {{ $pillClass }}">{{ __($pillLabel) }}</span>
            </div>
        </div>

        <div class="admin-card store-card">
            <h2>{{ __('Ordering hours (WIB)') }}</h2>
            <p>{{ __('Customers can only place orders between these times.') }}</p>

            <div class="store-hours">
                <div class="store-field {{ $errors->has('order_open') ? 'has-error' : '' }}">
                    <label for="order_open">{{ __('Opens') }}</label>
                    <input type="time" name="order_open" id="order_open"
                        value="{{ old('order_open', $setting->opensAt()) }}" required>
                    @error('order_open')
                        <span class="store-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="store-field {{ $errors->has('order_close') ? 'has-error' : '' }}">
                    <label for="order_close">{{ __('Closes') }}</label>
                    <input type="time" name="order_close" id="order_close"
                        value="{{ old('order_close', $setting->closesAt()) }}" required>
                    @error('order_close')
                        <span class="store-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <p class="store-note">
                {{ __('These hours are also shown as the store hours on the Home, About, and footer.') }}
                {{ __('Orders already placed before closing can still be paid within their payment window.') }}
            </p>
        </div>

        <div class="store-actions">
            <button type="submit" class="admin-btn">{{ __('Save changes') }}</button>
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
