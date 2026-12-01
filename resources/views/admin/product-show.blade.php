@extends('layouts.admin')

@section('title', $item->name . ' — Donat Wawa')

@section('content')

    <div class="admin-page-header">
        <div>
            <h1>{{ $item->name }}</h1>
            <p>{{ __('ID Produk') }}: {{ $item->id_produk }}</p>
        </div>
        <div class="admin-header-actions">
            <a href="{{ route('admin.menu-items.index') }}" class="admin-btn admin-btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5"></path>
                    <path d="m12 19-7-7 7-7"></path>
                </svg>
                {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="admin-card admin-detail">
        <div class="admin-detail-media">
            <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
        </div>

        <div class="admin-detail-body">
            <dl class="admin-detail-list">
                <div>
                    <dt>{{ __('ID Produk') }}</dt>
                    <dd>{{ $item->id_produk }}</dd>
                </div>
                <div>
                    <dt>{{ __('Category') }}</dt>
                    <dd>{{ __(ucfirst($item->category)) }}</dd>
                </div>
                <div>
                    <dt>{{ __('Price') }}</dt>
                    <dd>Rp {{ number_format($item->price, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt>{{ __('Stock') }}</dt>
                    <dd>{{ $item->stock }} pcs</dd>
                </div>
                <div>
                    <dt>{{ __('Status') }}</dt>
                    <dd>
                        <span
                            class="admin-status-pill {{ $item->status === 'active' ? 'admin-status-active' : 'admin-status-inactive' }}">
                            {{ __(ucfirst($item->status)) }}
                        </span>
                    </dd>
                </div>

                @if ($item->category === 'bundle')
                    <div>
                        <dt>{{ __('Bundle Period') }}</dt>
                        <dd>
                            @if ($item->available_from || $item->available_until)
                                {{ $item->available_from?->translatedFormat('j F Y') ?? '…' }}
                                –
                                {{ $item->available_until?->translatedFormat('j F Y') ?? '…' }}
                            @else
                                {{ __('Always available') }}
                            @endif
                        </dd>
                    </div>
                @endif

                <div class="full">
                    <dt>{{ __('Description') }}</dt>
                    <dd>{{ $item->description ?: '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>

@endsection