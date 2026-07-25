<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /** List invoice + jadwal siap invoice */
    public function index()
    {
        $user = Auth::user();

        // Jadwal completed yang punya tarif & belum di-invoice
        $readyToInvoice = Schedule::where('teacher_id', $user->id)
            ->where('status', Schedule::STATUS_COMPLETED)
            ->whereNotNull('hourly_rate')
            ->where('hourly_rate', '>', 0)
            ->whereDoesntHave('invoices')
            ->with('student:id,name,billing_start_day')
            ->orderBy('start_time', 'desc')
            ->get();

        // Invoice yang sudah dibuat (via schedule atau manual)
        $invoices = Invoice::whereHas('schedules', function ($q) use ($user) {
            $q->where('teacher_id', $user->id);
        })->with(['schedules.student:id,name', 'student:id,name'])
            ->latest()->paginate(15);

        // Students untuk form manual
        $students = User::where('tenant_id', $user->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')->pluck('name', 'id');

        return view('teacher.invoices.index', compact('readyToInvoice', 'invoices', 'students'));
    }

    /** Download PDF untuk satu invoice */
    public function pdf(Invoice $invoice)
    {
        $user = Auth::user();
        abort_unless(
            $invoice->schedules()->where('teacher_id', $user->id)->exists() || $invoice->tenant_id === $user->tenant_id,
            403
        );

        $invoice->load(['schedules.student:id,name', 'student:id,name']);

        $from = $invoice->issue_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $to   = $invoice->issue_date?->format('Y-m-d') ?? now()->format('Y-m-d');

        $html = view('teacher.invoices.pdf-bulk', [
            'invoices' => collect([$invoice]),
            'from'     => $from,
            'to'       => $to,
            'teacher'  => $user,
        ])->render();

        $dompdf = new \Dompdf\Dompdf([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => false,
            'defaultFont'          => 'DejaVu Sans',
        ]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'invoice-' . $invoice->invoice_number . '.pdf';

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /** Detail invoice */
    public function show(Invoice $invoice)
    {
        $user = Auth::user();
        abort_unless(
            $invoice->schedules()->where('teacher_id', $user->id)->exists() || $invoice->tenant_id === $user->tenant_id,
            403
        );

        $invoice->load(['schedules.student:id,name', 'student:id,name']);

        return view('teacher.invoices.show', compact('invoice'));
    }

    /**
     * Gabung jadwal-jadwal terpilih menjadi satu invoice baru.
     * POST /teacher/invoices/merge
     */
    public function merge(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'schedule_ids'   => ['required', 'array', 'min:1'],
            'schedule_ids.*' => ['integer', 'exists:schedules,id'],
        ]);

        $schedules = \App\Models\Schedule::whereIn('id', $validated['schedule_ids'])
            ->where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->where('status', \App\Models\Schedule::STATUS_COMPLETED)
            ->whereDoesntHave('invoices')
            ->with('student:id,name')
            ->orderBy('start_time')
            ->get();

        if ($schedules->isEmpty()) {
            return back()->with('error', 'Tidak ada jadwal valid untuk digabung.');
        }

        // Pastikan semua jadwal milik siswa yang sama
        $studentIds = $schedules->pluck('student_id')->unique();
        if ($studentIds->count() > 1) {
            return back()->with('error', 'Jadwal yang digabung harus milik siswa yang sama.');
        }

        $totalAmount = $schedules->sum(fn($s) => $s->total_fee);
        if ($totalAmount <= 0) {
            return back()->with('error', 'Total biaya Rp 0. Pastikan tarif per jam sudah diisi.');
        }

        $firstDate  = $schedules->first()->start_time->translatedFormat('d M Y');
        $lastDate   = $schedules->last()->start_time->translatedFormat('d M Y');
        $periodDesc = $firstDate === $lastDate ? $firstDate : "{$firstDate} – {$lastDate}";

        $invoice = \App\Models\Invoice::create([
            'tenant_id'      => $user->tenant_id,
            'student_id'     => $studentIds->first(),
            'invoice_number' => \App\Models\Invoice::generateInvoiceNumber($user->tenant),
            'issue_date'     => now(),
            'due_date'       => now()->addDays(7),
            'amount'         => $totalAmount,
            'total_amount'   => $totalAmount,
            'status'         => 'pending',
            'description'    => "Biaya les {$periodDesc} — {$schedules->count()} sesi",
            'category'       => 'les',
        ]);

        $invoice->schedules()->sync($schedules->pluck('id'));

        return redirect()->route('teacher.invoices.show', $invoice)
            ->with('success', "Invoice untuk {$schedules->count()} sesi berhasil digabung.");
    }

    /** Simpan invoice manual */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'student_id'   => ['required', 'integer', 'exists:users,id'],
            'amount'       => ['required', 'numeric', 'min:1'],
            'description'  => ['nullable', 'string', 'max:500'],
            'due_date'     => ['nullable', 'date'],
        ]);

        $tenant = $user->tenant;

        $invoice = Invoice::create([
            'tenant_id'      => $user->tenant_id,
            'student_id'     => $validated['student_id'],
            'invoice_number' => Invoice::generateInvoiceNumber($tenant),
            'issue_date'     => now(),
            'due_date'       => $validated['due_date'] ?? now()->addDays(7),
            'amount'         => $validated['amount'],
            'total_amount'   => $validated['amount'],
            'status'         => 'pending',
            'description'    => $validated['description'] ?? 'Invoice manual',
            'category'       => 'manual',
        ]);

        return redirect()->route('teacher.invoices.show', $invoice)
            ->with('success', 'Invoice manual berhasil dibuat.');
    }

    /** Update status invoice */
    public function update(Request $request, Invoice $invoice)
    {
        $user = Auth::user();
        abort_unless($invoice->tenant_id === $user->tenant_id, 403);

        $validated = $request->validate([
            'status'      => ['nullable', 'in:paid,void,pending'],
            'description' => ['nullable', 'string', 'max:500'],
            'amount'      => ['nullable', 'numeric', 'min:0'],
            'due_date'    => ['nullable', 'date'],
        ]);

        $update = [];
        if (isset($validated['status'])) {
            if ($validated['status'] === 'paid') {
                $update['status'] = 'paid';
                $update['paid_at'] = now();
            } elseif ($validated['status'] === 'void') {
                $update['status'] = 'void';
                $update['paid_at'] = null;
            } else {
                $update['status'] = 'pending';
            }
        }
        if (isset($validated['description'])) $update['description'] = $validated['description'];
        if (isset($validated['amount'])) { $update['amount'] = $validated['amount']; $update['total_amount'] = $validated['amount']; }
        if (isset($validated['due_date'])) $update['due_date'] = $validated['due_date'];

        $invoice->update($update);

        return back()->with('success', 'Invoice diperbarui.');
    }

    /** Hapus invoice */
    public function destroy(Invoice $invoice)
    {
        $user = Auth::user();
        abort_unless($invoice->tenant_id === $user->tenant_id, 403);
        abort_if($invoice->isPaid(), 403, 'Invoice yang sudah lunas tidak bisa dihapus.');

        // Lepas dari jadwal dulu
        $invoice->schedules()->detach();
        $invoice->delete();

        return redirect()->route('teacher.invoices.index')
            ->with('success', 'Invoice dihapus.');
    }
}
