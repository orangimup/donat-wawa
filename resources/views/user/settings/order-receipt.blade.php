@extends('layouts.app')

@section('title', 'Donat Wawa - ' . __('Order Receipt'))
@section('body-class', 'rc-body')
@section('hide-footer')
@endsection

@push('styles')
    @vite('resources/css/order-history.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .rc-body,
        html:has(.rc-body) {
            background: #fff;
        }

        .rc-page {
            --paper: #f4efe6;
            --ink: #1c1917;
            --ink-soft: #57524d;
            --mono: "Space Mono", "Courier New", ui-monospace, monospace;
            padding-top: 28px;
            padding-bottom: 80px;
        }

        .rc-stage {
            display: flex;
            justify-content: center;
            padding-top: 12px;
        }

        /* Bayangan lewat filter supaya mengikuti tepi zigzag */
        .receipt-wrap {
            width: 100%;
            max-width: 400px;
            filter: drop-shadow(0 18px 24px rgba(60, 20, 22, 0.16));
            font-family: var(--mono);
            color: var(--ink);
        }

        .receipt {
            --tooth: 10px;
            position: relative;
            padding: 44px 30px 40px;
            background: var(--paper);
            text-transform: uppercase;
            -webkit-mask:
                conic-gradient(from -45deg at bottom, #0000, #000 1deg 89deg, #0000 90deg) bottom / calc(var(--tooth) * 2) 51% repeat-x,
                conic-gradient(from 135deg at top, #0000, #000 1deg 89deg, #0000 90deg) top / calc(var(--tooth) * 2) 51% repeat-x;
            mask:
                conic-gradient(from -45deg at bottom, #0000, #000 1deg 89deg, #0000 90deg) bottom / calc(var(--tooth) * 2) 51% repeat-x,
                conic-gradient(from 135deg at top, #0000, #000 1deg 89deg, #0000 90deg) top / calc(var(--tooth) * 2) 51% repeat-x;
        }

        .r-head { text-align: center; }
        .r-brand { margin: 0 0 6px; font-size: 12px; font-weight: 700; letter-spacing: 0.28em; color: var(--maroon); }
        .r-title { margin: 0; font-size: 26px; line-height: 1.15; font-weight: 700; letter-spacing: 0.02em; color: var(--ink); }
        .r-date { margin: 14px 0 0; font-size: 12px; letter-spacing: 0.22em; color: var(--ink-soft); }
        .r-code { margin: 6px 0 0; font-size: 12px; font-weight: 700; letter-spacing: 0.12em; }
        .r-line { height: 0; margin: 20px 0; border: 0; border-top: 2px dashed var(--ink); }
        .r-label { font-size: 12px; font-weight: 700; letter-spacing: 0.08em; }
        .r-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; font-size: 13.5px; line-height: 1.5; }
        .r-row + .r-row { margin-top: 14px; }
        .r-row .r-name { flex: 1; min-width: 0; }
        .r-row .r-name small { display: block; font-size: 11.5px; color: var(--ink-soft); }
        .r-row .r-amount { flex-shrink: 0; font-weight: 700; white-space: nowrap; }
        .r-sum .r-row { margin-top: 8px; font-size: 13px; }
        .r-sum .r-row:first-child { margin-top: 0; }
        .r-total { display: flex; justify-content: space-between; align-items: baseline; font-size: 18px; font-weight: 700; }
        .r-meta { font-size: 12px; line-height: 1.7; }
        .r-meta .r-row { font-size: 12px; margin-top: 4px; }
        .r-meta .r-amount { font-weight: 400; text-align: right; }
        .r-address { margin: 10px 0 0; font-size: 12px; line-height: 1.6; color: var(--ink-soft); }
        .r-foot { text-align: center; }
        .r-thanks { margin: 0 0 10px; font-size: 12.5px; letter-spacing: 0.14em; line-height: 1.7; }
        .r-barcode {
            height: 44px; margin: 18px auto 8px; max-width: 240px;
            background: repeating-linear-gradient(90deg,
                var(--ink) 0 2px, transparent 2px 4px,
                var(--ink) 4px 5px, transparent 5px 9px,
                var(--ink) 9px 12px, transparent 12px 14px,
                var(--ink) 14px 15px, transparent 15px 18px);
        }
        .r-handled { margin: 0; font-size: 11px; font-weight: 700; letter-spacing: 0.22em; }

        @media print {
            @page { margin: 12mm; }
            .navbar, .od-topbar, .store-notice { display: none !important; }
            .rc-page { padding: 0; }
            .receipt-wrap { filter: none; }
            .receipt { -webkit-mask: none; mask: none; border: 1px solid #ccc; }
        }
    </style>
@endpush

@section('content')

    @php
        $formatRupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
        $wasPaid = $order['paid'] || $order['refund_status'] !== null;
        $user = auth()->user();
    @endphp

    <div class="container-ww rc-page">

        <div class="od-topbar">
            <a href="{{ route('settings.orders.show', $order['id']) }}" class="od-back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"></path>
                </svg>
                {{ __('Back to Order Detail') }}
            </a>

            <div class="od-topbar-actions">
                <button type="button" class="od-invoice-btn" onclick="window.print()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9V2h12v7"></path>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    {{ __('Print / Save as PDF') }}
                </button>
            </div>
        </div>

        <div class="rc-stage">
        <div class="receipt-wrap">
            <div class="receipt">
                <div class="r-head">
                    <p class="r-brand">Donat Wawa</p>
                    <h1 class="r-title">{{ __('Order Receipt') }}</h1>
                    <p class="r-date">{{ $order['placed_at']->translatedFormat('d F Y, H:i') }} WIB</p>
                    <p class="r-code">{{ $order['code'] }}</p>
                </div>

                <hr class="r-line">
                <div class="r-label">{{ __('Item') }}</div>
                <hr class="r-line" style="margin-top: 12px;">

                @foreach ($order['items'] as $item)
                    <div class="r-row">
                        <div class="r-name">
                            {{ $item['name'] }}
                            <small>{{ $item['qty'] }} x {{ $formatRupiah($item['price']) }}</small>
                        </div>
                        <div class="r-amount">{{ $formatRupiah($item['price'] * $item['qty']) }}</div>
                    </div>
                @endforeach

                <hr class="r-line">

                <div class="r-sum">
                    <div class="r-row">
                        <span>{{ __('Products Subtotal') }}</span>
                        <span>{{ $formatRupiah($order['subtotal']) }}</span>
                    </div>
                    <div class="r-row">
                        <span>{{ __('Shipping Fee') }}</span>
                        <span>{{ $formatRupiah($order['shipping_fee']) }}</span>
                    </div>
                </div>

                <hr class="r-line" style="margin: 16px 0;">

                <div class="r-total">
                    <span>{{ __('Total') }}</span>
                    <span>{{ $formatRupiah($order['total']) }}</span>
                </div>

                <hr class="r-line">

                <div class="r-meta">
                    <div class="r-row">
                        <span>{{ __('Payment Method') }}</span>
                        <span class="r-amount">{{ $order['method'] !== '-' ? $order['method'] : __('Unpaid') }}</span>
                    </div>
                    <div class="r-row">
                        <span>{{ __('Status') }}</span>
                        <span class="r-amount">
                            @if ($order['refund_status'] === 'refunded')
                                {{ __('Refunded') }}
                            @elseif ($wasPaid)
                                {{ __('Paid') }}
                            @else
                                {{ __('Unpaid') }}
                            @endif
                        </span>
                    </div>
                    @if ($order['paid_at'])
                        <div class="r-row">
                            <span>{{ __('Payment Time') }}</span>
                            <span class="r-amount">{{ $order['paid_at']->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                    <div class="r-row">
                        <span>{{ __('Customer') }}</span>
                        <span class="r-amount">{{ $user->name }}</span>
                    </div>
                    <p class="r-address">{{ $order['address_lines'] }}</p>
                </div>

                <hr class="r-line">

                <div class="r-foot">
                    <p class="r-thanks">{{ __('Thank you for ordering') }}<br>{{ __('Enjoy your donuts!') }}</p>
                    <div class="r-barcode" aria-hidden="true"></div>
                    <p class="r-handled">{{ __('Handled by Donat Wawa') }}</p>
                </div>
            </div>
        </div>
        </div>
    </div>

@endsection