<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $q        = trim((string) $request->query('q', ''));
        $status   = (string) $request->query('status', '');
        $category = (string) $request->query('category', '');
        $from     = (string) $request->query('from', '');
        $to       = (string) $request->query('to', '');

        $amountCol = \App\Support\SchemaCache::hasColumn('invoices', 'total_amount') ? 'total_amount' : 'amount';

        $base = Invoice::query()
            ->with([
                'student:id,name,email,whatsapp,parent_id',
                'student.parent:id,name,whatsapp',
                'parent:id,name,email,whatsapp',
            ])
            ->where('tenant_id', $tenantId);

        $invoices = (clone $base)
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('invoice_number', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%")
                      ->orWhereHas('student', function ($s) use ($q) {
                          $s->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                      });
                });
            })
            ->when($status !== '', fn ($qr) => $qr->where('status', $status))
            ->when($category !== '', fn ($qr) => $qr->where('category', $category))
            ->when($from !== '', fn ($qr) => $qr->whereDate('issue_date', '>=', $from))
            ->when($to   !== '', fn ($qr) => $qr->whereDate('issue_date', '<=', $to))
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date asc')
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total'        => (clone $base)->count(),
            'pending'      => (clone $base)->where('status', 'pending')->count(),
            'paid'         => (clone $base)->where('status', 'paid')->count(),
            'overdue'      => (clone $base)->where('status', 'pending')->whereDate('due_date', '<', now())->count(),
            'void'         => (clone $base)->where('status', 'void')->count(),
            'total_amount' => (float) (clone $base)->sum($amountCol),
        ];

        $categories = Invoice::query()
            ->where('tenant_id', $tenantId)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('owner.invoices.index', compact(
            'invoices',
            'q',
            'status',
            'category',
            'from',
            'to',
            'stats',
            'categories'
        ));
    }

    public function create()
    {
        $tenantId = Auth::user()->tenant_id;

        $students = User::where('tenant_id', $tenantId)
            ->where('role', 'student')
            ->with('parent:id,name,whatsapp')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'whatsapp', 'parent_id']);

        $categories = Invoice::query()
            ->where('tenant_id', $tenantId)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('owner.invoices.create', compact('students', 'categories'));
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $data = $request->validate([
            'student_id'  => [
                'required',
                Rule::exists('users', 'id')->where('tenant_id', $tenantId)->where('role', 'student'),
            ],
            'category'    => ['nullable', 'string', 'max:100'],
            'issue_date'  => ['nullable', 'date'],
            'due_date'    => ['required', 'date', 'after_or_equal:today'],
            'amount'      => ['required', 'numeric', 'min:0'],
            'tax_amount'  => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'notes'       => ['nullable', 'string'],
        ]);

        $student = User::where('tenant_id', $tenantId)->where('role', 'student')->findOrFail($data['student_id']);

        $amount = (float) $data['amount'];
        $tax = (float) ($data['tax_amount'] ?? 0);
        $total = $amount + $tax;

        $invoice = Invoice::create([
            'tenant_id'      => $tenantId,
            'student_id'     => $student->id,
            'parent_id'      => $student->parent_id,
            'invoice_number' => Invoice::generateInvoiceNumber($student->tenant),
            'issue_date'     => $data['issue_date'] ?? now()->toDateString(),
            'due_date'       => $data['due_date'],
            'amount'         => $amount,
            'tax_amount'     => $tax,
            'total_amount'   => $total,
            'status'         => 'pending',
            'category'       => $data['category'] ?? null,
            'description'    => $data['description'] ?? null,
            'notes'          => $data['notes'] ?? null,
        ]);

        ActivityLog::logActivity('invoice_created', Auth::user(), Auth::user()->tenant, [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'student_id' => $student->id,
            'student_name' => $student->name,
            'amount' => $total,
        ]);

        return redirect()->route('owner.invoices.show', $invoice)->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        $invoice->load([
            'student:id,name,email,whatsapp,parent_id',
            'student.parent:id,name,whatsapp',
            'parent:id,name,email,whatsapp',
            'transactions' => fn ($q) => $q->latest('id'),
        ]);

        return view('owner.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        if ($invoice->status !== 'pending') {
            return back()->withErrors(['invoice' => 'Invoice tidak bisa diubah karena status sudah final.']);
        }

        $tenantId = Auth::user()->tenant_id;
        $students = User::where('tenant_id', $tenantId)
            ->where('role', 'student')
            ->with('parent:id,name,whatsapp')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'whatsapp', 'parent_id']);

        $categories = Invoice::query()
            ->where('tenant_id', $tenantId)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('owner.invoices.edit', compact('invoice', 'students', 'categories'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        if ($invoice->status !== 'pending') {
            return back()->withErrors(['invoice' => 'Invoice tidak bisa diubah karena status sudah final.']);
        }

        $tenantId = Auth::user()->tenant_id;

        $data = $request->validate([
            'student_id'  => [
                'required',
                Rule::exists('users', 'id')->where('tenant_id', $tenantId)->where('role', 'student'),
            ],
            'category'    => ['nullable', 'string', 'max:100'],
            'issue_date'  => ['nullable', 'date'],
            'due_date'    => ['required', 'date'],
            'amount'      => ['required', 'numeric', 'min:0'],
            'tax_amount'  => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'notes'       => ['nullable', 'string'],
            'status'      => ['nullable', Rule::in(['pending', 'paid', 'defaulted', 'void'])],
        ]);

        $student = User::where('tenant_id', $tenantId)->where('role', 'student')->findOrFail($data['student_id']);

        $amount = (float) $data['amount'];
        $tax = (float) ($data['tax_amount'] ?? 0);
        $total = $amount + $tax;

        $invoice->update([
            'student_id'   => $student->id,
            'parent_id'    => $student->parent_id,
            'issue_date'   => $data['issue_date'] ?? $invoice->issue_date,
            'due_date'     => $data['due_date'],
            'amount'       => $amount,
            'tax_amount'   => $tax,
            'total_amount' => $total,
            'category'     => $data['category'] ?? null,
            'description'  => $data['description'] ?? null,
            'notes'        => $data['notes'] ?? null,
        ]);

        return redirect()->route('owner.invoices.show', $invoice)->with('success', 'Invoice berhasil diperbarui.');
    }

    public function void(Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        if ($invoice->status === 'paid') {
            return back()->withErrors(['invoice' => 'Invoice yang sudah lunas tidak dapat dibatalkan.']);
        }

        $invoice->update(['status' => 'void', 'paid_at' => null]);

        ActivityLog::logActivity('invoice_voided', Auth::user(), Auth::user()->tenant, [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'student_id' => $invoice->student_id,
        ]);

        return back()->with('success', 'Invoice berhasil dibatalkan.');
    }

    /**
     * Catat pembayaran manual (owner/admin).
     */
    public function storePayment(Request $request, Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        if (in_array($invoice->status, ['paid', 'void'], true)) {
            return back()->withErrors(['payment' => 'Invoice sudah selesai/dibatalkan.']);
        }

        $remaining = (float) $invoice->remaining_amount;

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'max:50'],
            'transaction_date' => ['nullable', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['amount'] > $remaining + 0.01) {
            return back()->withErrors(['amount' => 'Nominal pembayaran melebihi sisa tagihan.']);
        }

        $transaction = Transaction::create([
            'invoice_id' => $invoice->id,
            'user_id' => Auth::id(),
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'transaction_date' => $data['transaction_date'] ?? now(),
            'reference_number' => $data['reference_number'] ?? Transaction::generateReference(),
            'status' => 'completed',
            'notes' => $data['notes'] ?? null,
        ]);

        $transaction->markAsCompleted();

        ActivityLog::logActivity('payment_made', Auth::user(), Auth::user()->tenant, [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number ?? ('INV-' . $invoice->id),
            'transaction_id' => $transaction->id,
            'amount' => $transaction->amount,
            'payment_method' => $transaction->payment_method,
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Kirim pengingat via WhatsApp (redirect ke wa.me) + log aktivitas.
     */
    public function remind(Request $request, Invoice $invoice)
    {
        $this->ensureTenant($invoice);

        if (in_array($invoice->status, ['paid', 'void'], true)) {
            return back()->withErrors(['invoice' => 'Invoice sudah selesai/dibatalkan, tidak perlu diingatkan.']);
        }

        $target = strtolower((string) $request->query('to', 'student'));

        $student = $invoice->student ?? $invoice->student()->first();
        $parent  = $invoice->parent ?? $student?->parent;

        $recipient = $target === 'parent' ? $parent : $student;
        if (!$recipient) {
            return back()->withErrors(['invoice' => 'Penerima tidak ditemukan.']);
        }

        $number = preg_replace('/\D+/', '', (string) $recipient->whatsapp);
        if ($number === '') {
            $label = $target === 'parent' ? 'orang tua' : 'siswa';
            return back()->withErrors(['invoice' => "Nomor WhatsApp {$label} belum tersedia."]);
        }

        $amount = (float) ($invoice->total_amount ?? $invoice->amount ?? 0);
        $invNo = $invoice->invoice_number ?? ('INV-' . $invoice->id);
        $fmt    = 'Rp ' . number_format($amount, 0, ',', '.');
        $due    = $invoice->due_date?->format('d/m/Y') ?? '-';
        $category = $invoice->category ? "Kategori {$invoice->category}. " : '';

        $studentName = $student?->name ?? 'siswa';
        $message = $target === 'parent'
            ? "Halo {$recipient->name}, ini pengingat tagihan {$invNo} untuk {$studentName}. {$category}Total {$fmt}. Jatuh tempo {$due}. Terima kasih."
            : "Halo {$recipient->name}, ini pengingat tagihan {$invNo}. {$category}Total {$fmt}. Jatuh tempo {$due}. Terima kasih.";

        ActivityLog::logActivity('invoice_reminder_sent', Auth::user(), Auth::user()->tenant, [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invNo,
            'target_user_id' => $recipient->id,
            'target_role' => $recipient->role?->value ?? (string) $recipient->role,
            'target_whatsapp' => $number,
            'target_type' => $target,
        ]);

        $link = 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
        return redirect()->away($link);
    }

    private function ensureTenant(Invoice $invoice): void
    {
        $tenantId = Auth::user()->tenant_id;
        if ((int) $invoice->tenant_id !== (int) $tenantId) {
            abort(404);
        }
    }
}
