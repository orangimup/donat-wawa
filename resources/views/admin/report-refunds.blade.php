@php
    $money = fn ($amount) => 'Rp ' . number_format((int) $amount, 0, ',', '.');
    $title = __('Refund Report');
    $statusColors = [
        'pending' => '#d97706',
        'approved' => '#1d62c9',
        'picked_up' => '#7a3fb0',
        'refunded' => '#2ea44f',
        'rejected' => '#b3261e',
    ];
    $topCount = max(1, (int) $reasons->max('count'));
    $font = fn (string $file) => str_replace('\\', '/', public_path('fonts/' . $file));
    $logoPath = public_path('assets/images/logo-full.png');
    $logo = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }} - {{ $period }}</title>
    <style>
        @font-face { font-family: 'Jakarta'; font-weight: normal; src: url('{{ $font('PlusJakartaSans-Regular.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Jakarta'; font-weight: bold; src: url('{{ $font('PlusJakartaSans-Bold.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Bricolage'; font-weight: normal; src: url('{{ $font('BricolageGrotesque-ExtraBold.ttf') }}') format('truetype'); }
        @font-face { font-family: 'Bricolage'; font-weight: bold; src: url('{{ $font('BricolageGrotesque-ExtraBold.ttf') }}') format('truetype'); }
        @page { margin: 30px 38px 54px 38px; }
        body { margin: 0; font-family: 'Jakarta', DejaVu Sans, sans-serif; font-size: 9.5px; color: #4e342e; }
        table { width: 100%; border-collapse: collapse; }
        .right { text-align: right; } .center { text-align: center; }
        .muted { color: #897c74; } .strong { font-weight: bold; }
        .logo { height: 46px; }
        .eyebrow { font-size: 7.5px; font-weight: bold; letter-spacing: 3px; color: #7b2026; }
        .printed { margin-top: 4px; font-size: 7.5px; color: #897c74; }
        .hero { margin-top: 16px; background: #7b2026; border-radius: 18px; padding: 16px 26px; }
        .hero td { vertical-align: middle; }
        .chip { display: inline-block; padding: 3px 11px; border-radius: 10px; background: #fbbf24; color: #4a1216; font-size: 7.5px; font-weight: bold; letter-spacing: 1.5px; }
        .mon { margin-left: 8px; font-family: 'Bricolage', sans-serif; font-size: 17px; font-weight: bold; color: #fff9f0; }
        .cmp { display: inline-block; padding: 4px 12px; border-radius: 9px; background: rgba(255, 255, 255, 0.17); border: 1px solid rgba(255, 255, 255, 0.35); font-size: 9px; font-weight: bold; color: #ffffff; }
        .hline { height: 1px; background: #a04a50; margin: 14px 0; }
        .strip td { vertical-align: middle; }
        .strip .srev { width: 32%; }
        .strip .sc { padding-left: 20px; border-left: 1px solid #a04a50; }
        .rev-label { font-size: 10px; margin-bottom: 2px; font-weight: bold; letter-spacing: 1.5px; color: #ffffff; }
        .rev { margin-top: 5px; font-family: 'Bricolage', sans-serif; font-size: 32px; line-height: 1; font-weight: bold; color: #ffffff; }
        .stat-val { font-family: 'Bricolage', sans-serif; font-size: 32px; line-height: 1; font-weight: bold; color: #ffffff; }
        .stat-label { margin-top: 7px; font-size: 12px; font-weight: bold; color: #ffffff; }
        .h2 { margin: 24px 0 8px; font-family: 'Bricolage', sans-serif; font-size: 14px; font-weight: bold; color: #4e342e; }
        .data th { padding: 8px 6px; font-size: 8px; font-weight: bold; letter-spacing: 1.2px; text-transform: uppercase; color: #897c74; text-align: left; border-bottom: 1.5px solid #7b2026; }
        .data th.right { text-align: right; } .data th.center { text-align: center; }
        .data td { padding: 8px 6px; border-bottom: 1px solid #efe6e0; vertical-align: middle; }
        .data tr { page-break-inside: avoid; }
        .code { font-weight: bold; color: #7b2026; }
        .dot { font-size: 9px; }
        .bar-bg { background: #f6ece4; height: 6px; border-radius: 3px; }
        .bar { background: #7b2026; height: 6px; border-radius: 3px; }
        .empty { padding: 14px; text-align: center; color: #897c74; }
        .footer { position: fixed; bottom: -38px; left: 0; right: 0; font-size: 7.5px; color: #897c74; border-top: 1px solid #efe6e0; padding-top: 7px; }
        .pagenum:before { content: counter(page); }
    </style>
</head>

<body>
    <div class="footer">
        <table><tr>
            <td>Donat Wawa &middot; {{ $title }} {{ $period }}</td>
            <td class="right">{{ __('Page') }} <span class="pagenum"></span></td>
        </tr></table>
    </div>

    <table>
        <tr>
            <td>
                @if ($logo)
                    <img class="logo" src="{{ $logo }}" alt="Donat Wawa">
                @else
                    <div class="h2" style="margin:0">Donat Wawa</div>
                @endif
            </td>
            <td class="right" style="vertical-align: middle;">
                <div class="eyebrow">{{ strtoupper($title) }}</div>
                <div class="printed">{{ __('Printed on') }}: {{ $printedAt }}</div>
            </td>
        </tr>
    </table>

    <div class="hero">
        <table><tr>
            <td style="vertical-align: middle;">
                <span class="chip">{{ strtoupper(__('Period')) }}</span>
                <span class="mon">{{ $period }}</span>
            </td>
            <td class="right" style="vertical-align: middle;"><span class="cmp">{{ $comparison }}</span></td>
        </tr></table>
        <div class="hline"></div>
        <table class="strip"><tr>
            <td class="srev"><div class="rev-label">{{ strtoupper(__('Total Refunded')) }}</div><div class="rev">{{ $money($summary['amount']) }}</div></td>
            <td class="sc"><div class="stat-val">{{ $summary['total'] }}</div><div class="stat-label">{{ __('Total Requests') }}</div></td>
            <td class="sc"><div class="stat-val">{{ $summary['refunded'] }}</div><div class="stat-label">{{ __('Refunded') }}</div></td>
            <td class="sc"><div class="stat-val">{{ $summary['running'] }}</div><div class="stat-label">{{ __('In Progress') }}</div></td>
            <td class="sc"><div class="stat-val">{{ $summary['rejected'] }}</div><div class="stat-label">{{ __('Rejected') }}</div></td>
        </tr></table>
    </div>

    <div class="h2" style="margin-top: 18px;">{{ __('Refund Reasons') }}</div>
    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 7%">{{ __('No.') }}</th>
                <th style="width: 25%">{{ __('Reason') }}</th>
                <th style="width: 22%"></th>
                <th class="right" style="width: 18%">{{ __('Requests') }}</th>
                <th class="right" style="width: 28%">{{ __('Refunded') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reasons as $reason)
                <tr>
                    <td class="center muted">{{ $loop->iteration }}</td>
                    <td>{{ __($reason['reason']) }}</td>
                    <td><div class="bar-bg"><div class="bar" style="width: {{ max(4, round($reason['count'] / $topCount * 100)) }}%;"></div></div></td>
                    <td class="right">{{ $reason['count'] }}</td>
                    <td class="right strong">{{ $money($reason['total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">{{ __('No refunds in this period.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="h2" style="margin-top: 22px;">{{ __('Refund Details') }}</div>
    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 4%">{{ __('No.') }}</th>
                <th style="width: 11%">{{ __('Refund') }}</th>
                <th style="width: 12%">{{ __('Requested') }}</th>
                <th style="width: 18%">{{ __('Order') }}</th>
                <th style="width: 12%">{{ __('Customer') }}</th>
                <th style="width: 14%">{{ __('Source') }}</th>
                <th style="width: 13%">{{ __('Reason') }}</th>
                <th class="right" style="width: 10%">{{ __('Amount') }}</th>
                <th style="width: 10%">{{ __('Status') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="center muted">{{ $loop->iteration }}</td>
                    <td class="code">{{ $row['code'] }}</td>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['order'] }}</td>
                    <td>{{ $row['customer'] }}</td>
                    <td>{{ __($row['source']) }}</td>
                    <td>{{ __($row['reason']) }}</td>
                    <td class="right strong">{{ $money($row['amount']) }}</td>
                    <td><span class="dot" style="color: {{ $statusColors[$row['status']] ?? '#4e342e' }};">&#9679;</span> <span class="strong" style="color: {{ $statusColors[$row['status']] ?? '#4e342e' }};">{{ __($statusLabels[$row['status']] ?? $row['status']) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">{{ __('No refunds in this period.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>