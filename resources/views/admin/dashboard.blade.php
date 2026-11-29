@extends('layouts.admin')

@section('title', 'Dashboard — Donat Wawa')

@push('styles')
    @vite('resources/css/admin/dashboard.css')
@endpush

@section('content')

    @php
        $formatRupiah = fn($amount) => 'Rp ' . number_format($amount, 2, ',', '.');
    @endphp

    <div class="admin-page-header">
        <div>
            <h1>{{ __('Dashboard') }}</h1>
            <p>{{ __('Overview of your bakery\'s performance today.') }}</p>
        </div>
        <div class="admin-header-actions">
            <iframe name="report-dl" style="display:none"></iframe>
            <form method="POST" action="{{ route('admin.report.download') }}" target="_blank" style="display:inline"
                onsubmit="var f=document.createElement('form');f.method='POST';f.action=this.action;f.target='report-dl';f.innerHTML='<input type=hidden name=_token value={{ csrf_token() }}><input type=hidden name=unduh value=1>';document.body.appendChild(f);f.submit();f.remove();">
                @csrf
                <button type="submit" class="admin-btn admin-btn-light">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12"></path>
                        <path d="m7 11 5 5 5-5"></path>
                        <path d="M5 21h14"></path>
                    </svg>
                    {{ __('Download Report') }}
                </button>
            </form>

            <button type="button" class="admin-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                {{ __('New Order') }}
            </button>
        </div>
    </div>

    <div class="dash-stats">
        @foreach ($stats as $stat)
            <div class="dash-stat-card {{ $stat['featured'] ? 'is-featured' : '' }}">
                <div class="dash-stat-head">
                    <h2 class="dash-stat-title">{{ __($stat['title']) }}</h2>
                    <span class="dash-stat-icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1"></circle>
                            <circle cx="19" cy="21" r="1"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </span>
                </div>
                <p class="dash-stat-value">{{ $stat['value'] }}</p>
                <div class="dash-stat-foot">
                    @if ($stat['badge'])
                        <span class="dash-stat-badge">{{ $stat['badge'] }}</span>
                    @endif
                    <span title="{{ __($stat['caption']) }}">{{ __($stat['caption']) }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="dash-grid">
        <div class="dash-card dash-chart-card">
            <div class="dash-chart-head">
                <h2 class="dash-chart-title">
                    <span class="dash-chart-title-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1"></circle>
                            <circle cx="19" cy="21" r="1"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12">
                            </path>
                        </svg>
                    </span>
                    {{ __('Daily order count') }}
                </h2>

                <div class="dash-chart-controls">
                    <div class="dash-range" id="dashRange" role="tablist" aria-label="{{ __('Chart range') }}">
                        <button type="button" class="dash-range-btn is-active" data-range="daily">{{ __('Daily') }}</button>
                        <button type="button" class="dash-range-btn" data-range="weekly">{{ __('Weekly') }}</button>
                        <button type="button" class="dash-range-btn" data-range="monthly">{{ __('Monthly') }}</button>
                    </div>

                    <div class="dash-month-nav" id="dashPeriodNav">
                        <button type="button" class="dash-month-btn" id="dashPrev" aria-label="{{ __('Previous month') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6"></path>
                            </svg>
                        </button>
                        <span class="dash-month-label" id="dashPeriod" aria-live="polite"></span>
                        <button type="button" class="dash-month-btn" id="dashNext" aria-label="{{ __('Next month') }}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="dash-chart" id="dashChart">
                <div class="dash-axis" id="dashAxis" aria-hidden="true"></div>
                <div class="dash-plot">
                    <div class="dash-bars" id="dashBars"></div>
                    <div class="dash-labels" id="dashLabels"></div>
                </div>
            </div>
        </div>

        <div class="dash-side">
            <div class="dash-card dash-trend-card">
                <div class="dash-side-head">
                    <h2 class="dash-side-title">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                            <polyline points="16 7 22 7 22 13"></polyline>
                        </svg>
                        {{ __('Revenue Trend') }}
                    </h2>
                    @if ($trend['change'])
                        <span class="dash-trend-badge" title="{{ __('vs last month') }}">{{ $trend['change'] }}</span>
                    @endif
                </div>

                <div class="dash-trend-split">
                    <div class="dash-trend-split-top">
                        <span>{{ __('Gross') }} <strong>{{ $trend['gross_compact'] }}</strong></span>
                        <span class="is-refund"><i></i>{{ __('Refunds') }} <strong>{{ $trend['refund_compact'] }}</strong></span>
                    </div>
                    <div class="dash-trend-split-bar" title="{{ __('Refunds') }} {{ $trend['refund_share'] }}%">
                        @if ($trend['net_share'] > 0)
                            <i class="is-net" style="width: {{ $trend['net_share'] }}%;"></i>
                        @endif
                        @if ($trend['refund_share'] > 0)
                            <i class="is-refund" style="width: {{ $trend['refund_share'] }}%;"></i>
                        @endif
                    </div>
                </div>

                <div class="dash-trend-plot">
                    <div class="dash-trend-chart">
                        <svg viewBox="0 0 300 100" preserveAspectRatio="none" role="img"
                            aria-label="{{ __('Revenue trend') }}">
                            <defs>
                                <linearGradient id="dashTrendFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#7b2026" stop-opacity="0.38"></stop>
                                    <stop offset="100%" stop-color="#7b2026" stop-opacity="0.12"></stop>
                                </linearGradient>
                            </defs>
                            <path d="{{ $trend['area'] }}" fill="url(#dashTrendFill)"></path>
                            @if ($trend['refund_line'])
                                <path d="{{ $trend['refund_line'] }}" class="dash-trend-line is-refund"></path>
                            @endif
                            <path d="{{ $trend['line'] }}" class="dash-trend-line"></path>
                        </svg>
                    </div>

                    <div class="dash-trend-dots">
                        @foreach ($trend['points'] as $point)
                            <button type="button"
                                class="dash-trend-dot {{ $point['current'] ? 'is-current' : '' }} {{ $loop->first ? 'is-first' : '' }} {{ $loop->last ? 'is-last' : '' }} {{ $point['y'] < 50 ? 'tip-below' : '' }}"
                                style="left: {{ $point['x'] }}%; top: {{ $point['y'] }}%;"
                                aria-label="{{ $point['period'] }}: {{ __('Gross') }} {{ $point['gross_label'] }}, {{ __('Refunds') }} {{ $point['refund_label'] }}, {{ __('Net') }} {{ $point['amount_label'] }}">
                                <span class="dash-trend-tip">
                                    <small>{{ $point['period'] }}</small>
                                    <span class="dash-trend-tip-row"><em>{{ __('Gross') }}</em><b>{{ $point['gross_label'] }}</b></span>
                                    <span class="dash-trend-tip-row"><em>{{ __('Refunds') }}</em><b>-{{ $point['refund_label'] }}</b></span>
                                    <span class="dash-trend-tip-row is-net"><em>{{ __('Net') }}</em><b>{{ $point['amount_label'] }}</b></span>
                                </span>
                            </button>
                            @if ($point['has_refund'])
                                <button type="button"
                                    class="dash-trend-dot is-refund {{ $point['current'] ? 'is-current' : '' }} {{ $loop->first ? 'is-first' : '' }} {{ $loop->last ? 'is-last' : '' }}"
                                    style="left: {{ $point['x'] }}%; top: {{ $point['refund_y'] }}%;"
                                    aria-label="{{ $point['period'] }}: {{ __('Refunds') }} {{ $point['refund_label'] }}">
                                    <span class="dash-trend-tip">
                                        <small>{{ $point['period'] }}</small>
                                        <span class="dash-trend-tip-row"><em>{{ __('Refunds') }}</em><b>-{{ $point['refund_label'] }}</b></span>
                                    </span>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="dash-trend-months">
                    @foreach ($trend['points'] as $point)
                        <div class="dash-trend-month {{ $point['current'] ? 'is-current' : '' }} {{ $loop->first ? 'is-first' : '' }} {{ $loop->last ? 'is-last' : '' }}"
                            style="left: {{ $point['x'] }}%;">
                            <span>{{ $point['month'] }}</span>
                            <strong>{{ $point['compact'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="dash-card dash-top-card">
                <h2 class="dash-side-title">{{ __('Top Product') }}</h2>
                @if ($topProduct)
                    <a href="{{ $topProduct['url'] }}" class="dash-top-item">
                        <img src="{{ $topProduct['image'] }}" alt="{{ $topProduct['name'] }}" class="dash-top-thumb">
                        <div class="dash-top-info">
                            <strong>{{ $topProduct['name'] }}</strong>
                            <span>{{ __(':count sold', ['count' => number_format($topProduct['sold'], 0, ',', '.')]) }}</span>
                        </div>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"></path>
                        </svg>
                    </a>
                @else
                    <p class="dash-empty">{{ __('No sales yet.') }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="dash-card dash-orders-card">
        <div class="dash-orders-head">
            <h2>{{ __('Latest Orders') }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="dash-view-all">{{ __('View All') }}</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table dash-table">
                <thead>
                    <tr>
                        <th>{{ __('No.') }}</th>
                        <th class="dash-col-id">{{ __('Order ID') }}</th>
                        <th>{{ __('Customer') }}</th>
                        <th class="dash-col-items">{{ __('Items') }}</th>
                        <th>{{ __('Total Price') }}</th>
                        <th>{{ __('Type Delivery') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestOrders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="dash-col-id">{{ $order['code'] }}</td>
                            <td>{{ $order['customer'] }}</td>
                            <td class="dash-col-items"><span class="dash-items">{{ $order['items'] }}</span></td>
                            <td class="dash-nowrap">{{ $formatRupiah($order['total']) }}</td>
                            <td class="dash-nowrap">{{ __($order['delivery']) }}</td>
                            <td>
                                <span class="dash-status-pill dash-status-{{ $order['status'] }}">
                                    {{ __($statusLabels[$order['status']]) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="7">{{ __('No orders yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        (function () {
            const DATA = @json($chart);
            const ORDERS_TEXT = @json(__(':count orders'));

            const chartEl = document.getElementById('dashChart');
            const axisEl = document.getElementById('dashAxis');
            const barsEl = document.getElementById('dashBars');
            const labelsEl = document.getElementById('dashLabels');
            const rangeEl = document.getElementById('dashRange');
            const periodEl = document.getElementById('dashPeriod');
            const prevBtn = document.getElementById('dashPrev');
            const nextBtn = document.getElementById('dashNext');

            const state = { range: 'daily', month: DATA.months.length - 1 };

            function niceAxis(max) {
                const steps = [1, 2, 3, 4, 5, 10, 15, 20, 25, 30, 40, 50, 75, 100, 150, 200, 250, 300, 400, 500, 1000];
                const raw = Math.max(max, 1) / 4;
                const step = steps.find(function (s) { return s >= raw; }) || Math.ceil(raw);
                return { step: step, max: step * 4 };
            }

            function currentView() {
                const month = DATA.months[state.month];

                if (state.range === 'monthly') {
                    return { set: DATA.overview, highlight: DATA.overview.keys.indexOf(month.key) };
                }

                const set = month[state.range];

                // Highlight today's bar (or this week) only when viewing the current month.
                let highlight = -1;
                if (month.key === DATA.today.key) {
                    highlight = state.range === 'weekly'
                        ? Math.floor((DATA.today.day - 1) / 7)
                        : DATA.today.day - 1;
                }

                return { set: set, highlight: highlight };
            }

            function render() {
                const view = currentView();
                const set = view.set;
                const highlight = view.highlight;
                const axis = niceAxis(Math.max.apply(null, set.values));
                const dense = set.values.length > 8;

                chartEl.classList.toggle('is-dense', dense);

                periodEl.textContent = DATA.months[state.month].period;
                prevBtn.disabled = state.month <= 0;
                nextBtn.disabled = state.month >= DATA.months.length - 1;

                axisEl.innerHTML = '';
                for (let i = 0; i <= 4; i++) {
                    const tick = document.createElement('span');
                    tick.textContent = axis.step * i;
                    tick.style.bottom = (i * 25) + '%';
                    axisEl.appendChild(tick);
                }

                barsEl.innerHTML = '';
                labelsEl.innerHTML = '';

                set.values.forEach(function (value, index) {
                    const col = document.createElement('div');
                    col.className = 'dash-bar-col';

                    const bar = document.createElement('div');
                    bar.className = 'dash-bar' + (index === highlight ? ' is-active' : '');
                    bar.style.height = '0%';
                    bar.title = set.titles[index] + ': ' + ORDERS_TEXT.replace(':count', value);

                    const tip = document.createElement('span');
                    tip.className = 'dash-bar-tip';
                    tip.textContent = value;
                    bar.appendChild(tip);

                    bar.addEventListener('mouseenter', function () {
                        barsEl.querySelectorAll('.dash-bar').forEach(function (b) { b.classList.remove('is-active'); });
                        bar.classList.add('is-active');
                    });

                    col.appendChild(bar);
                    barsEl.appendChild(col);

                    const label = document.createElement('span');
                    label.textContent = set.labels[index];
                    if (set.values.length > 12 && index !== 0 && (index + 1) % 5 !== 0) {
                        label.className = 'is-minor';
                    }
                    labelsEl.appendChild(label);

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            bar.style.height = (value / axis.max * 100) + '%';
                        });
                    });
                });

                barsEl.onmouseleave = function () {
                    barsEl.querySelectorAll('.dash-bar').forEach(function (b, i) {
                        b.classList.toggle('is-active', i === highlight);
                    });
                };
            }

            rangeEl.querySelectorAll('.dash-range-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    rangeEl.querySelectorAll('.dash-range-btn').forEach(function (b) { b.classList.remove('is-active'); });
                    btn.classList.add('is-active');
                    state.range = btn.dataset.range;
                    render();
                });
            });

            prevBtn.addEventListener('click', function () {
                if (state.month > 0) {
                    state.month--;
                    render();
                }
            });

            nextBtn.addEventListener('click', function () {
                if (state.month < DATA.months.length - 1) {
                    state.month++;
                    render();
                }
            });

            render();
        })();
    </script>
@endpush