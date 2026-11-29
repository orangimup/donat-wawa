@extends('layouts.admin')

@section('title', 'Transaction Detail — Donat Wawa')

@push('styles')
    @vite(['resources/css/admin/order.css', 'resources/css/admin/transaction.css'])
@endpush

@section('content')

    @php
        $formatRupiah = fn ($amount) => 'Rp ' . number_format($amount, 0, ',', '.');
        $order = $trx['order'];
        $refund = $trx['refund'];
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ __('Transaction Detail') }}</h1>
            <p>{{ $trx['code'] }} &bull; {{ $order['code'] }} &bull; {{ $trx['created_label'] }}</p>
        </div>
        <span class="trx-status-pill trx-status-{{ $trx['status'] }}">
            {{ __($statusLabels[$trx['status']] ?? ucfirst((string) $trx['status'])) }}
        </span>
    </div>

    <div class="order-detail-grid">

        <div class="order-detail-main">

            {{-- Transaction info --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Transaction Info') }}</h2>
                <div class="order-detail-facts">
                    <div>
                        <span class="order-summary-label">{{ __('Transaction ID') }}</span>
                        <div class="order-summary-value">{{ $trx['code'] }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Order ID') }}</span>
                        <div class="order-summary-value">
                            <a href="{{ route('admin.orders.show', $order['id']) }}">{{ $order['code'] }}</a>
                        </div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Method') }}</span>
                        <div class="order-summary-value">{{ $trx['method'] }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Created at') }}</span>
                        <div class="order-summary-value">{{ $trx['created_label'] }}</div>
                    </div>
                    @if ($trx['deadline_label'])
                        <div>
                            <span class="order-summary-label">{{ __('Payment deadline') }}</span>
                            <div class="order-summary-value">{{ $trx['deadline_label'] }}</div>
                        </div>
                    @endif
                    @if ($trx['paid_label'])
                        <div>
                            <span class="order-summary-label">{{ __('Paid at') }}</span>
                            <div class="order-summary-value">{{ $trx['paid_label'] }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Customer --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Customer') }}</h2>
                <div class="order-detail-facts">
                    <div>
                        <span class="order-summary-label">{{ __('Customer') }}</span>
                        <div class="order-summary-value">{{ $order['customer'] }}</div>
                    </div>
                    <div>
                        <span class="order-summary-label">{{ __('Phone') }}</span>
                        <div class="order-summary-value">{{ $order['phone'] }}</div>
                    </div>
                    <div class="is-wide">
                        <span class="order-summary-label">{{ __('Email') }}</span>
                        <div class="order-summary-value">{{ $order['email'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Items --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Ordered Items') }}</h2>
                <div class="admin-table-wrap">
                    <table class="admin-table order-detail-items">
                        <thead>
                            <tr>
                                <th>{{ __('Product') }}</th>
                                <th class="is-num">{{ __('Price') }}</th>
                                <th class="is-num">{{ __('Qty') }}</th>
                                <th class="is-num">{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order['items'] as $item)
                                <tr>
                                    <td>
                                        <div class="order-detail-product">
                                            <img src="{{ $item['image'] }}" alt="" width="40" height="40">
                                            <span>{{ $item['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="is-num">{{ $formatRupiah($item['price']) }}</td>
                                    <td class="is-num">{{ $item['qty'] }}</td>
                                    <td class="is-num is-strong">{{ $formatRupiah($item['line_total']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="order-detail-side">

            {{-- Amount --}}
            <div class="admin-card order-detail-card">
                <h2 class="order-detail-title">{{ __('Payment') }}</h2>
                <div class="order-summary">
                    <div class="order-summary-row">
                        <div>
                            <span class="order-summary-label">{{ __('Subtotal') }}</span>
                            <div class="order-summary-value">{{ $formatRupiah($order['subtotal']) }}</div>
                        </div>
                        <div>
                            <span class="order-summary-label">{{ __('Shipping fee') }}</span>
                            <div class="order-summary-value">{{ $formatRupiah($order['shipping_fee']) }}</div>
                        </div>
                    </div>
                    <div class="order-summary-row">
                        <div>
                            <span class="order-summary-label">{{ __('Total') }}</span>
                            <div class="order-summary-value is-total">{{ $formatRupiah($order['total']) }}</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.orders.show', $order['id']) }}" class="admin-btn admin-btn-ghost trx-detail-btn">{{ __('View order') }}</a>
            </div>

            @if ($refund)
                <div class="admin-card order-detail-card order-refund-card">
                    <div class="order-refund-card-head">
                        <h2 class="order-detail-title">{{ __('Refund') }}</h2>
                        <span class="order-refund-pill order-refund-{{ $refund['status'] }}">{{ match ($refund['status']) { 'refunded' => __('Refunded'), 'rejected' => __('Refund rejected'), default => __('Refund pending') } }}</span>
                    </div>
                    <div class="order-refund-card-facts">
                        <div>
                            <span class="order-summary-label">{{ __('Refund Amount') }}</span>
                            <div class="order-refund-card-value is-amount">{{ $formatRupiah($refund['amount']) }}</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.refund.show', $refund['id']) }}" class="admin-btn admin-btn-ghost order-detail-link order-refund-card-btn">{{ __('View refund') }}</a>
                </div>
            @endif
        </div>
    </div>

    <p class="order-detail-back"><a href="{{ route('admin.transactions.index') }}">{{ __('← Back to transactions') }}</a></p>

@endsection