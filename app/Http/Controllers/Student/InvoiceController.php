<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class InvoiceController extends Controller
{
    /** Kolom penerima yang dipakai di tabel invoices: user_id atau student_id */
    private function recipientCol(): string
    {
        return Schema::hasColumn('invoices','user_id')
            ? 'user_id'
            : (Schema::hasColumn('invoices','student_id') ? 'student_id' : 'user_id');
    }

    /** Kolom nomor invoice yang ada */
    private function numberCol(): string
    {
        return Schema::hasColumn('invoices','invoice_number') ? 'invoice_number' : 'id';
    }

    /** Kolom tanggal utama untuk filter/sort */
    private function dateCol(): string
    {
        if (Schema::hasColumn('invoices','due_date'))   return 'due_date';
        if (Schema::hasColumn('invoices','issue_date')) return 'issue_date';
        return Schema::hasColumn('invoices','created_at') ? 'created_at' : 'id';
    }

    public function index(Request $request)
    {
        $me        = Auth::user();
        $tenantId  = (int) $me->tenant_id;
        $rc        = $this->recipientCol();
        $numCol    = $this->numberCol();
        $dateCol   = $this->dateCol();

        $q      = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $from   = (string) $request->query('from', '');
        $to     = (string) $request->query('to', '');

        $invoices = Invoice::query()
            ->where('tenant_id', $tenantId)
            ->where($rc, $me->id)
            ->when($q !== '', fn($qq) => $qq->where($numCol, 'like', "%{$q}%")
                                            ->orWhere('description', 'like', "%{$q}%"))
            ->when($status !== '', fn($qq) => $qq->where('status', $status))
            ->when($from !== '', fn($qq) => $qq->whereDate($dateCol, '>=', $from))
            ->when($to !== '',   fn($qq) => $qq->whereDate($dateCol, '<=', $to))
            ->orderByRaw($dateCol === 'created_at'
                ? 'created_at desc'
                : 'CASE WHEN '.$dateCol.' IS NULL THEN 1 ELSE 0 END, '.$dateCol.' asc')
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        // stats ringan
        $base = Invoice::query()
            ->where('tenant_id', $tenantId)
            ->where($rc, $me->id);

        $totalNominal = (float) (clone $base)->sum('amount');
        $totalPaid    = (float) (clone $base)->with('transactions')->get()
                            ->sum(fn($inv) => (float) $inv->total_paid);

        $stats = [
            'count'         => (clone $base)->count(),
            'total_nominal' => $totalNominal,
            'total_paid'    => $totalPaid,
            'total_due'     => max(0, $totalNominal - $totalPaid),
        ];

        return view('student.invoices.index', compact('invoices','q','status','from','to','stats'));
    }

    public function show(Invoice $invoice)
    {
        $me       = Auth::user();
        $tenantId = (int) $me->tenant_id;
        $rc       = $this->recipientCol();

        // guard tenant & ownership
        if ((int)$invoice->tenant_id !== $tenantId || (int)$invoice->{$rc} !== (int)$me->id) {
            abort(404);
        }

        // eager-load relasi yang ada
        $invoice->load([
            'recipient:id,name,email',
            'transactions' => fn($q) => $q->latest('id'),
        ]);

        return view('student.invoices.show', compact('invoice'));
    }
}
