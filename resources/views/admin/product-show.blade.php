@extends('layouts.admin')

@section('title', $item->name . ' — Donat Wawa')

@push('styles')
    @vite(['resources/css/admin/order.css', 'resources/css/admin/transaction.css'])
@endpush

@section('content')

    @php
        $isActive = $item->status === 'active';
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ $item->name }}</h1>
            <p>{{ __('ID Produk') }}: {{ $item->id_produk }}</p>
        </div>
        <span class="admin-status-pill {{ $isActive ? 'admin-status-active' : 'admin-status-inactive' }}">
            {{ __(ucfirst($item->status)) }}
        </span>
    </div>

    <div class="order-detail-grid">

        <div class="order-detail-main">

            {{-- Product info --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Product Info') }}</h2>
                <div class="order-detail-facts">
                    <div>
                        <span class="order-summary-label">{{ __('ID Produk') }}</span>
                        <div class="order-summary-value">{{ $item->id_produk }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Category') }}</span>
                        <div class="order-summary-value">{{ __(ucfirst($item->category)) }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Price') }}</span>
                        <div class="order-summary-value">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Stock') }}</span>
                        <div class="order-summary-value">{{ $item->stock }} pcs</div>
                    </div>

                    @if ($item->category === 'bundle')
                        <div class="is-wide">
                            <span class="order-summary-label">{{ __('Bundle Period') }}</span>
                            <div class="order-summary-value">
                                @if ($item->available_from || $item->available_until)
                                    {{ $item->available_from?->translatedFormat('j F Y') ?? '…' }}
                                    –
                                    {{ $item->available_until?->translatedFormat('j F Y') ?? '…' }}
                                @else
                                    {{ __('Always available') }}
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Description --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Description') }}</h2>
                <p class="order-detail-text">{{ $item->description ?: '-' }}</p>
            </div>
        </div>

        <div class="order-detail-side">

            {{-- Photo --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Product Photo') }}</h2>
                <div class="admin-detail-media">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                </div>
            </div>
        </div>
    </div>

    <p class="order-detail-back"><a href="{{ route('admin.menu-items.index') }}">{{ __('← Back to products') }}</a></p>

@endsection
