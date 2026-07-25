<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class InvoiceController extends Controller
{
    /**
     * GET /student/invoices
     * Tagihan milik siswa. Filter: q, status, from, to.
     */
    public function index(Request $request)
    {
        $me      = $request->user();
        $q       = trim((string) $request->query('q', ''));
        $status  = (string) $request->query('status', '');
        $from    = (string) $request->query('from', '');
        $to      = (string) $request->query('to', '');

        $rc      = \App\Support\SchemaCache::hasColumn('invoices','user_id') ? 'user_id'
                  : (\App\Support\SchemaCache::hasColumn('invoices','student_id') ? 'student_id' : 'user_id');
        $numCol  = \App\Support\SchemaCache::hasColumn('invoices','invoice_number') ? 'invoice_number' : 'id';
        $dateCol = \App\Support\SchemaCache::hasColumn('invoices','due_date') ? 'due_date'
                 : (\App\Support\SchemaCache::hasColumn('invoices','issue_date') ? 'issue_date'
                 : (\App\Support\SchemaCache::hasColumn('invoices','created_at') ? 'created_at' : 'id'));
        $amountCol = \App\Support\SchemaCache::hasColumn('invoices','total_amount') ? 'total_amount' : 'amount';

        $invoices = Invoice::query()
            ->when(\App\Support\SchemaCache::hasColumn('invoices','tenant_id'), fn ($qr) => $qr->where('tenant_id', $me->tenant_id))
            ->where($rc, $me->id)
            ->when($q !== '', fn ($qr) => $qr->where(function ($w) use ($q, $numCol) {
                $w->where($numCol, 'like', "%{$q}%");
                if (\App\Support\SchemaCache::hasColumn('invoices','description')) $w->orWhere('description', 'like', "%{$q}%");
            }))
            ->when($status !== '', fn ($qr) => $qr->where('status', $status))
            ->when($from !== '', fn ($qr) => $qr->whereDate($dateCol, '>=', $from))
            ->when($to   !== '', fn ($qr) => $qr->whereDate($dateCol, '<=', $to))
            ->orderByRaw($dateCol === 'created_at'
                ? 'created_at desc'
                : 'CASE WHEN '.$dateCol.' IS NULL THEN 1 ELSE 0 END, '.$dateCol.' asc')
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        // Stats ringan
        $base = Invoice::query()
            ->when(\App\Support\SchemaCache::hasColumn('invoices','tenant_id'), fn ($qr) => $qr->where('tenant_id', $me->tenant_id))
            ->where($rc, $me->id);

        $totalNominal = (float) (clone $base)->sum($amountCol);
        $totalPaid    = (float) (clone $base)->with('transactions')->get()->sum(fn ($inv) => (float) ($inv->total_paid ?? 0));

        $stats = [
            'count'         => (clone $base)->count(),
            'total_nominal' => $totalNominal,
            'total_paid'    => $totalPaid,
            'total_due'     => max(0, $totalNominal - $totalPaid),
        ];

        return view('student.invoices.index', compact('invoices', 'q', 'status', 'from', 'to', 'stats'));
    }

    public function show(Invoice $invoice)
    {
        $me  = request()->user();
        $rc  = \App\Support\SchemaCache::hasColumn('invoices','user_id') ? 'user_id'
             : (\App\Support\SchemaCache::hasColumn('invoices','student_id') ? 'student_id' : 'user_id');

        if ((\App\Support\SchemaCache::hasColumn('invoices','tenant_id') && (int) $invoice->tenant_id !== (int) $me->tenant_id)
            || (int) $invoice->{$rc} !== (int) $me->id) {
            abort(404);
        }

        $invoice->load([
            'recipient:id,name,email',
            'transactions' => fn ($q) => $q->latest('id'),
            'schedules' => fn ($q) => $q->with('teacher:id,name')->orderBy('start_time'),
        ]);

        return view('student.invoices.show', compact('invoice'));
    }
}
