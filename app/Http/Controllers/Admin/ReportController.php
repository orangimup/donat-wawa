<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrderHistoryController;
use App\Models\Order;
use App\Models\Refund;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function download(Request $request)
    {
        if (! is_dir(storage_path('fonts'))) {
            mkdir(storage_path('fonts'), 0775, true);
        }

        $tz = Order::TIMEZONE;
        $input = (string) $request->input('month', '');

        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $input)
            ? Carbon::createFromFormat('Y-m-d', $input . '-01', $tz)->startOfMonth()
            : now($tz)->startOfMonth();

        $from = $month->copy()->utc();
        $to = $month->copy()->endOfMonth()->utc();

        $previous = $month->copy()->subMonth()->startOfMonth();
        $previousFrom = $previous->copy()->utc();
        $previousTo = $previous->copy()->endOfMonth()->utc();

        $orders = Order::query()
            ->with(['items', 'transaction'])
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at')
            ->get();

        $valid = $orders->where('status', '!=', Order::STATUS_REJECTED);

        $paid = $this->paidTotals($from, $to);
        $previousPaid = $this->paidTotals($previousFrom, $previousTo);

        $change = $previousPaid['total'] > 0
            ? round(($paid['total'] - $previousPaid['total']) / $previousPaid['total'] * 100, 1)
            : null;

        $products = $valid
            ->flatMap(fn (Order $order) => $order->items)
            ->groupBy('name')
            ->map(fn ($rows, $name) => [
                'name' => $name,
                'quantity' => (int) $rows->sum('quantity'),
                'total' => (int) $rows->sum(fn ($row) => $row->price * $row->quantity),
            ])
            ->sortByDesc('quantity')
            ->values();

        $summary = [
            'orders' => $orders->count(),
            'done' => $orders->where('status', Order::STATUS_DONE)->count(),
            'running' => $orders->whereIn('status', [
                Order::STATUS_WAITING,
                Order::STATUS_PROCESS,
                Order::STATUS_SHIPPED,
            ])->count(),
            'rejected' => $orders->where('status', Order::STATUS_REJECTED)->count(),
            'items' => (int) $valid->sum(fn (Order $order) => $order->items->sum('quantity')),
            'revenue' => $paid['total'],
        ];

        $comparison = [
            'label' => $previous->translatedFormat('F Y'),
            'change' => $change,
        ];

        $pdf = Pdf::loadView('admin.report', [
            'period' => $month->translatedFormat('F Y'),
            'printedAt' => now($tz)->translatedFormat('d F Y, H:i'),
            'orders' => $orders,
            'products' => $products,
            'summary' => $summary,
            'comparison' => $comparison,
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-donat-wawa-' . $month->format('Y-m') . '.pdf';

        return $request->boolean('unduh')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    public function transactions(Request $request)
    {
        $this->prepareFonts();

        $tz = Order::TIMEZONE;
        $month = $this->resolveMonth($request);
        $from = $month->copy()->utc();
        $to = $month->copy()->endOfMonth()->utc();
        $previous = $month->copy()->subMonth()->startOfMonth();

        $transactions = Transaction::query()
            ->with('order')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $revenue = $this->paidTotals($from, $to)['total'];
        $previousRevenue = $this->paidTotals($previous->copy()->utc(), $previous->copy()->endOfMonth()->utc())['total'];

        $count = fn (array $statuses) => $transactions->whereIn('status', $statuses)->count();

        $summary = [
            'revenue' => $revenue,
            'total' => $transactions->count(),
            'settled' => $count([Transaction::STATUS_SETTLED]),
            'pending' => $count([Transaction::STATUS_PENDING]),
            'failed' => $count([Transaction::STATUS_FAILED, Transaction::STATUS_EXPIRED, Transaction::STATUS_CANCELLED]),
            'refunded' => $count([Transaction::STATUS_REFUNDED]),
        ];

        $methods = $transactions
            ->where('status', Transaction::STATUS_SETTLED)
            ->groupBy(fn (Transaction $trx) => $trx->metode_pembayaran ?: '-')
            ->map(fn ($rows, $method) => [
                'method' => $method,
                'count' => $rows->count(),
                'total' => (int) $rows->sum(fn (Transaction $trx) => $trx->order?->total ?? 0),
            ])
            ->sortByDesc('total')
            ->values();

        $rows = $transactions->map(function (Transaction $trx) use ($tz) {
            $at = ($trx->waktu_bayar ?? $trx->created_at)->copy()->timezone($tz);

            return [
                'code' => $trx->displayCode(),
                'date' => $at->translatedFormat('d M Y H:i'),
                'order' => $trx->order?->display_code ?? '-',
                'customer' => $trx->order?->customer_name ?? '-',
                'method' => $trx->metode_pembayaran ?? '-',
                'amount' => (int) ($trx->order?->total ?? 0),
                'status' => $trx->status,
            ];
        });

        $pdf = Pdf::loadView('admin.report-transactions', [
            'period' => $month->translatedFormat('F Y'),
            'printedAt' => now($tz)->translatedFormat('d F Y, H:i'),
            'summary' => $summary,
            'comparison' => $this->comparison($previous->translatedFormat('F Y'), $revenue, $previousRevenue),
            'methods' => $methods,
            'rows' => $rows,
            'statusLabels' => TransactionController::STATUS_LABELS,
        ])->setPaper('a4', 'landscape');

        return $this->output($pdf, $request, 'laporan-transaksi-donat-wawa-' . $month->format('Y-m') . '.pdf');
    }

    public function refunds(Request $request)
    {
        $this->prepareFonts();

        $tz = Order::TIMEZONE;
        $month = $this->resolveMonth($request);
        $from = $month->copy()->utc();
        $to = $month->copy()->endOfMonth()->utc();
        $previous = $month->copy()->subMonth()->startOfMonth();

        $refunds = Refund::query()
            ->with('order')
            ->whereBetween('tgl_pengajuan', [$from, $to])
            ->orderBy('tgl_pengajuan')
            ->orderBy('id')
            ->get();

        $refundedSum = fn ($rows) => (int) $rows->where('status', Refund::STATUS_REFUNDED)->sum('jumlah_refund');

        $previousRefunded = (int) Refund::query()
            ->where('status', Refund::STATUS_REFUNDED)
            ->whereBetween('tgl_pengajuan', [$previous->copy()->utc(), $previous->copy()->endOfMonth()->utc()])
            ->sum('jumlah_refund');

        $summary = [
            'amount' => $refundedSum($refunds),
            'total' => $refunds->count(),
            'refunded' => $refunds->where('status', Refund::STATUS_REFUNDED)->count(),
            'running' => $refunds->whereIn('status', [Refund::STATUS_PENDING, Refund::STATUS_APPROVED, Refund::STATUS_PICKED_UP])->count(),
            'rejected' => $refunds->where('status', Refund::STATUS_REJECTED)->count(),
        ];

        $reasonLabels = OrderHistoryController::REFUND_REASONS + Refund::SYSTEM_REASONS;

        $reasons = $refunds
            ->groupBy('alasan')
            ->map(fn ($group, $key) => [
                'reason' => $reasonLabels[$key] ?? $key,
                'count' => $group->count(),
                'total' => $refundedSum($group),
            ])
            ->sortByDesc('count')
            ->values();

        $rows = $refunds->map(fn (Refund $refund) => [
            'code' => '#REF-' . $refund->tgl_pengajuan->format('Y') . '-' . str_pad((string) $refund->id, 4, '0', STR_PAD_LEFT),
            'date' => $refund->tgl_pengajuan->copy()->timezone($tz)->translatedFormat('d M Y H:i'),
            'order' => $refund->order?->display_code ?? '-',
            'customer' => $refund->order?->customer_name ?? '-',
            'source' => Refund::SOURCE_LABELS[$refund->asal_refund] ?? $refund->asal_refund,
            'reason' => $reasonLabels[$refund->alasan] ?? $refund->alasan,
            'amount' => (int) $refund->jumlah_refund,
            'status' => $refund->status,
        ]);

        $pdf = Pdf::loadView('admin.report-refunds', [
            'period' => $month->translatedFormat('F Y'),
            'printedAt' => now($tz)->translatedFormat('d F Y, H:i'),
            'summary' => $summary,
            'comparison' => $this->comparison($previous->translatedFormat('F Y'), $summary['amount'], $previousRefunded),
            'reasons' => $reasons,
            'rows' => $rows,
            'statusLabels' => RefundController::STATUS_LABELS,
        ])->setPaper('a4', 'landscape');

        return $this->output($pdf, $request, 'laporan-refund-donat-wawa-' . $month->format('Y-m') . '.pdf');
    }

    private function prepareFonts(): void
    {
        if (! is_dir(storage_path('fonts'))) {
            mkdir(storage_path('fonts'), 0775, true);
        }
    }

    private function resolveMonth(Request $request): Carbon
    {
        $input = (string) $request->input('month', '');
        $tz = Order::TIMEZONE;

        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $input)
            ? Carbon::createFromFormat('Y-m-d', $input . '-01', $tz)->startOfMonth()
            : now($tz)->startOfMonth();
    }

    private function comparison(string $label, int $current, int $previous): string
    {
        if ($previous <= 0) {
            return __('No data for :month', ['month' => $label]);
        }

        $change = round(($current - $previous) / $previous * 100, 1);

        return match (true) {
            $change > 0 => __('Up :percent% from :month', ['percent' => number_format($change, 1, ',', '.'), 'month' => $label]),
            $change < 0 => __('Down :percent% from :month', ['percent' => number_format(abs($change), 1, ',', '.'), 'month' => $label]),
            default => __('Same as :month', ['month' => $label]),
        };
    }

    private function output($pdf, Request $request, string $filename)
    {
        return $request->boolean('unduh')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }

    private function paidTotals($from, $to): array
    {
        $row = Transaction::query()
            ->join('orders', 'orders.id_pesanan', '=', 'transactions.id_pesanan')
            ->where('transactions.status', Transaction::STATUS_SETTLED)
            ->whereBetween('transactions.waktu_bayar', [$from, $to])
            ->selectRaw('COUNT(*) as paid_count, COALESCE(SUM(orders.total), 0) as total, COALESCE(SUM(orders.subtotal), 0) as subtotal, COALESCE(SUM(orders.shipping_fee), 0) as shipping')
            ->first();

        return [
            'count' => (int) ($row->paid_count ?? 0),
            'total' => (int) ($row->total ?? 0),
            'subtotal' => (int) ($row->subtotal ?? 0),
            'shipping' => (int) ($row->shipping ?? 0),
        ];
    }
}