<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * GET /parent/invoices
     * Tagihan anak-anak dari parent yang login. Filter: q, status, from, to.
     */
    public function index(Request $request)
    {
        $parent   = $request->user();
        $tenantId = $parent?->tenant_id ?? null;

        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $from   = (string) $request->query('from', '');
        $to     = (string) $request->query('to', '');

        $childIds = User::query()
            ->where('parent_id', $parent->id)
            ->when($tenantId, fn ($qr) => $qr->where('tenant_id', $tenantId))
            ->pluck('id');

        $hasUserCol    = \App\Support\SchemaCache::hasColumn('invoices', 'user_id');
        $hasStudentCol = \App\Support\SchemaCache::hasColumn('invoices', 'student_id');
        $numCol  = \App\Support\SchemaCache::hasColumn('invoices', 'invoice_number') ? 'invoice_number' : 'id';
        $dateCol = \App\Support\SchemaCache::hasColumn('invoices', 'due_date') ? 'due_date'
                 : (\App\Support\SchemaCache::hasColumn('invoices', 'issue_date') ? 'issue_date'
                 : (\App\Support\SchemaCache::hasColumn('invoices', 'created_at') ? 'created_at' : 'id'));
        $amountCol = \App\Support\SchemaCache::hasColumn('invoices','total_amount') ? 'total_amount' : 'amount';

        $base = Invoice::query()
            ->when(\App\Support\SchemaCache::hasColumn('invoices', 'tenant_id'),
                fn ($qr) => $qr->where('tenant_id', $tenantId))
            ->when($childIds->isNotEmpty(), function ($qr) use ($childIds, $hasUserCol, $hasStudentCol) {
                $qr->where(function ($w) use ($childIds, $hasUserCol, $hasStudentCol) {
                    if ($hasStudentCol) $w->orWhereIn('student_id', $childIds);
                    if ($hasUserCol)    $w->orWhereIn('user_id', $childIds);
                });
            }, fn ($qr) => $qr->whereRaw('1=0'));

        $invoices = (clone $base)
            ->when($q !== '', fn ($qr) => $qr->where(function ($w) use ($q, $numCol) {
                $w->where($numCol, 'like', "%{$q}%");
                if (\App\Support\SchemaCache::hasColumn('invoices', 'description')) $w->orWhere('description', 'like', "%{$q}%");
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

        $totalNominal = (float) (clone $base)->sum($amountCol);
        $totalPaid    = (float) (clone $base)->with('transactions')->get()->sum(fn ($inv) => (float) ($inv->total_paid ?? 0));

        $stats = [
            'count'         => (clone $base)->count(),
            'total_nominal' => $totalNominal,
            'total_paid'    => $totalPaid,
            'total_due'     => max(0, $totalNominal - $totalPaid),
        ];

        return view('student.invoices.index', [
            'invoices'     => $invoices,
            'q'            => $q,
            'status'       => $status,
            'from'         => $from,
            'to'           => $to,
            'stats'        => $stats,
            'routePrefix'  => 'parent',
            'heading'      => 'Tagihan Anak',
            'subtitle'     => 'Pantau status pembayaran anak Anda.',
        ]);
    }

    public function show(Invoice $invoice)
    {
        $parent   = request()->user();
        $tenantId = $parent?->tenant_id ?? null;

        $childIds = User::query()
            ->where('parent_id', $parent->id)
            ->when($tenantId, fn ($qr) => $qr->where('tenant_id', $tenantId))
            ->pluck('id');

        $hasUserCol    = \App\Support\SchemaCache::hasColumn('invoices', 'user_id');
        $hasStudentCol = \App\Support\SchemaCache::hasColumn('invoices', 'student_id');

        $allowed = false;
        if ($hasStudentCol && $childIds->contains((int) $invoice->student_id)) $allowed = true;
        if ($hasUserCol && $childIds->contains((int) $invoice->user_id)) $allowed = true;

        if (($tenantId && \App\Support\SchemaCache::hasColumn('invoices', 'tenant_id') && (int) $invoice->tenant_id !== (int) $tenantId) || !$allowed) {
            abort(404);
        }

        $invoice->load(['recipient:id,name,email', 'transactions' => fn ($q) => $q->latest('id')]);

        return view('student.invoices.show', [
            'invoice'     => $invoice,
            'routePrefix' => 'parent',
        ]);
    }
}
