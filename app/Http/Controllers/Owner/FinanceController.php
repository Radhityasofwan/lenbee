<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        // Ambil filter
        $dateFrom = $request->input('date_from'); // Y-m-d
        $dateTo   = $request->input('date_to');   // Y-m-d
        $sort     = $request->input('sort', 'latest'); // latest|oldest
        $status   = $request->input('status', 'all');  // all|completed|pending|failed

        // Base query: hindari scope tenant di Transaction (tidak ada kolom tenant_id)
        $base = Transaction::withoutGlobalScope('tenant')
            ->whereHas('invoice', fn($q) => $q->where('tenant_id', $tenantId));

        // Terapkan filter tanggal (inklusif)
        if ($dateFrom) {
            $base->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $base->whereDate('created_at', '<=', $dateTo);
        }

        // Filter status (opsional)
        if (in_array($status, ['completed','pending','failed'], true)) {
            $base->where('status', $status);
        }

        // Ringkasan (bulan berjalan) tidak terpengaruh filter agar tetap konsisten
        $summary = [
            'revenue_month' => Transaction::withoutGlobalScope('tenant')
                ->whereHas('invoice', fn($q) => $q->where('tenant_id', $tenantId))
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),

            'revenue_total' => Transaction::withoutGlobalScope('tenant')
                ->whereHas('invoice', fn($q) => $q->where('tenant_id', $tenantId))
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        // Sorting
        $base->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        // Listing
        $latest = (clone $base)
            ->with('invoice')
            ->paginate(20)
            ->withQueryString();

        return view('owner.finances.index', compact(
            'summary', 'latest', 'dateFrom', 'dateTo', 'sort', 'status'
        ));
    }

    /**
     * Export transaksi ke CSV sesuai periode/filter yang tampil di index.
     * Query string: date_from, date_to, status, sort (opsional).
     */
    public function export(Request $request): StreamedResponse
    {
        $tenantId = Auth::user()->tenant_id;

        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');
        $status   = $request->input('status', 'all');
        $sort     = $request->input('sort', 'latest');

        $query = Transaction::withoutGlobalScope('tenant')
            ->with('invoice:id,tenant_id')
            ->whereHas('invoice', fn($q) => $q->where('tenant_id', $tenantId));

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if (in_array($status, ['completed','pending','failed'], true)) {
            $query->where('status', $status);
        }

        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        $period = ($dateFrom ?: 'all') . '_' . ($dateTo ?: 'all');
        $filename = 'transactions_' . $period . '_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            // BOM untuk Excel Windows agar UTF-8 terbaca baik
            fwrite($out, "\xEF\xBB\xBF");

            // Header CSV
            fputcsv($out, ['Tanggal', 'Invoice ID', 'Status', 'Jumlah']);

            $query->chunk(1000, function ($rows) use ($out) {
                foreach ($rows as $tx) {
                    fputcsv($out, [
                        optional($tx->created_at)->format('Y-m-d H:i:s'),
                        optional($tx->invoice)->id,
                        $tx->status,
                        $tx->amount,
                    ]);
                }
            });

            fclose($out);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Cache-Control'       => 'no-store, no-cache',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
