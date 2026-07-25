<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UsesGlobalToolbarFilters; // NEW
use App\Models\Schedule;
use App\Models\Program;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // PERBAIKAN: Import Facade Schema
use Illuminate\Validation\Rule;
use App\Events\ScheduleAttended;

class ScheduleController extends Controller
{
    use UsesGlobalToolbarFilters; // NEW

    /**
     * List jadwal milik guru dengan filter & urutan.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $startCol = $this->scheduleStartColumn();
        $now = now();

        $with = [
            'attendances' => fn ($q) => $q->select(['id','schedule_id','student_id','status'])
                ->where('status', '!=', Attendance::STATUS_CANCELLED)
                ->with('student:id,name'),
            'invoices',
        ];

        if ($this->hasScheduleColumn('student_id')) {
            $with[] = 'student:id,name';
        }

        $query = Schedule::with($with)
            ->where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id);

        // Filter: search by title or student name
        $q = trim($request->get('q', ''));
        if ($q !== '') {
            $query->where(function ($qr) use ($q) {
                $qr->where('title', 'like', "%{$q}%");
                if ($this->hasScheduleColumn('student_id')) {
                    $qr->orWhereHas('student', fn($s) => $s->where('name', 'like', "%{$q}%"));
                }
            });
        }

        // Filter: date range
        $from = $request->get('from');
        $to = $request->get('to');
        if ($from) $query->whereDate($startCol, '>=', $from);
        if ($to) $query->whereDate($startCol, '<=', $to);

        // Filter: by student
        $studentId = $request->get('student_id');
        if ($studentId && $this->hasScheduleColumn('student_id')) {
            $query->where('student_id', (int) $studentId);
        }

        // Filter: paid status (via invoices)
        $paid = $request->get('paid');
        if ($paid === '1') {
            $query->whereHas('invoices', fn($q) => $q->where('status', 'paid'));
        } elseif ($paid === '0') {
            $query->where(function ($q) {
                $q->whereDoesntHave('invoices')
                  ->orWhereHas('invoices', fn($iq) => $iq->where('status', '!=', 'paid'));
            });
        }

        // Order
        $sort = in_array($request->get('sort'), ['asc', 'desc']) ? $request->get('sort') : 'asc';
        $query->orderBy($startCol, $sort);

        $schedules = $query->paginate(20)->withQueryString();

        // Inject privateAttendance secara aman (tanpa whereColumn ke schedules)
        if ($this->hasScheduleColumn('student_id')) {
            $schedules->getCollection()->transform(function ($sc) {
                if (!empty($sc->student_id) && $sc->relationLoaded('attendances')) {
                    $sc->privateAttendance = $sc->attendances->firstWhere('student_id', $sc->student_id);
                }
                return $sc;
            });
        }

        // Load stored color preferences for this teacher
        $studentColors = DB::table('teacher_student_colors')
            ->where('teacher_id', $user->id)
            ->pluck('color', 'student_id')
            ->toArray();

        return view('teacher.schedules.index', compact('schedules', 'studentColors'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        [$programs, $students] = $this->getScheduleFormData($user);

        // If program selected, filter students to that program's classroom
        $programId = (int) $request->query('program_id', 0);
        if ($programId > 0 && $students->isNotEmpty()) {
            $classroomId = Program::where('id', $programId)->value('classroom_id');
            if ($classroomId) {
                $classroomStudentIds = DB::table('classroom_user')
                    ->where('classroom_id', $classroomId)
                    ->pluck('user_id')->all();
                $students = $students->filter(fn($name, $id) => in_array($id, $classroomStudentIds));
            }
        }

        return view('teacher.schedules.create', compact('programs', 'students'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'title'         => ['nullable','string','max:255'],
            'program_id'    => ['nullable','integer'],
            'type'          => ['required','in:online,offline'],
            'start_date'    => ['required','date'],
            'start_time_val'=> ['required','date_format:H:i'],
            'end_time_val'  => ['nullable','date_format:H:i'],
            'hourly_rate'   => ['nullable','numeric','min:0'],
            'location'      => ['nullable','string','max:255'],
            'note'          => ['nullable','string'],
            'students'      => ['nullable','array'],
            'students.*'    => ['integer','exists:users,id'],
        ];

        $data = $request->validate($rules);

        // Combine date + time
        $startTime = $data['start_date'] . ' ' . $data['start_time_val'] . ':00';
        $endTime = null;
        if (!empty($data['end_time_val'])) {
            $endTime = $data['start_date'] . ' ' . $data['end_time_val'] . ':00';
        }

        $programId = (int)($data['program_id'] ?? 0);
        $studentIds = $request->input('students', []);

        // Auto-generate title
        $autoTitle = $data['title'] ?? null;
        if (empty($autoTitle) && !empty($studentIds)) {
            $firstStudent = User::find($studentIds[0]);
            $autoTitle = 'Sesi: ' . ($firstStudent->name ?? 'Siswa') . ' — ' . date('d M Y', strtotime($startTime));
        }
        if (empty($autoTitle)) {
            $autoTitle = 'Sesi Jadwal — ' . date('d M Y H:i', strtotime($startTime));
        }

        $baseData = [
            'teacher_id'  => $user->id,
            'tenant_id'   => $user->tenant_id,
            'program_id'  => $programId > 0 ? $programId : null,
            'title'       => $autoTitle,
            'type'        => $data['type'],
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'hourly_rate' => $data['hourly_rate'] ?? null,
            'location'    => $data['location'] ?? null,
            'note'        => $data['note'] ?? null,
            'status'      => Schedule::STATUS_SCHEDULED,
        ];
        if ($this->hasScheduleColumn('scheduled_at')) {
            $baseData['scheduled_at'] = $startTime;
        }

        $studentIds = $request->input('students', []);
        if (empty($studentIds)) {
            Schedule::create($baseData);
        } else {
            foreach ($studentIds as $sid) {
                $baseData['student_id'] = (int) $sid;
                Schedule::create($baseData);
            }
        }

        $count = count($studentIds) ?: 1;
        return redirect()->route('teacher.schedules.index')
            ->with('success', "{$count} jadwal berhasil dibuat.");
    }

    public function show($id)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->with(['program:id,title', 'student:id,name', 'attendances', 'invoices'])
            ->findOrFail($id);

        return view('teacher.schedules.show', compact('schedule'));
    }

    public function edit($id)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($id);

        [$programs, $students] = $this->getScheduleFormData($user);

        return view('teacher.schedules.edit', compact('schedule', 'programs', 'students'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($id);

        $rules = [
            'title'         => ['nullable','string','max:255'],
            'program_id'    => ['nullable','integer'],
            'type'          => ['required','in:online,offline'],
            'start_date'    => ['required','date'],
            'start_time_val'=> ['required','date_format:H:i'],
            'end_time_val'  => ['nullable','date_format:H:i'],
            'hourly_rate'   => ['nullable','numeric','min:0'],
            'location'      => ['nullable','string','max:255'],
            'note'          => ['nullable','string'],
        ];

        if ($this->hasScheduleColumn('student_id')) {
            $rules['student_id'] = ['nullable','integer',
                Rule::exists('users','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('role', 'student')
            ];
        }

        $data = $request->validate($rules);

        // Combine date + time
        $startTime = $data['start_date'] . ' ' . $data['start_time_val'] . ':00';
        $endTime = null;
        if (!empty($data['end_time_val'])) {
            $endTime = $data['start_date'] . ' ' . $data['end_time_val'] . ':00';
        }

        // Auto-generate title if empty
        $autoTitle = $data['title'] ?? null;
        if (empty($autoTitle)) {
            $studentName = $schedule->student->name ?? 'Siswa';
            $autoTitle = 'Sesi: ' . $studentName . ' — ' . date('d M Y', strtotime($startTime));
        }
        $data['title'] = $autoTitle;

        if ($this->hasScheduleColumn('scheduled_at')) {
            $data['scheduled_at'] = $startTime;
        }

        $schedule->update([
            'title'       => $data['title'],
            'type'        => $data['type'],
            'program_id'  => $data['program_id'] ?? $schedule->program_id,
            'student_id'  => $data['student_id'] ?? $schedule->student_id,
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'hourly_rate' => $data['hourly_rate'] ?? $schedule->hourly_rate,
            'location'    => $data['location'] ?? $schedule->location,
            'note'        => $data['note'] ?? $schedule->note,
        ]);

        return redirect()->route('teacher.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->with('invoices') // Load invoices terkait
            ->findOrFail($id);

        // Cek invoice terkait sebelum delete
        $invoiceCount = $schedule->invoices->count();
        $invoiceNumbers = $schedule->invoices->pluck('invoice_number')->implode(', ');

        // Delete schedule (cascade delete akan otomatis dijalankan di model)
        $schedule->delete();

        // Feedback message
        $message = 'Jadwal berhasil dihapus.';
        if ($invoiceCount > 0) {
            $message .= " {$invoiceCount} invoice terkait juga " . ($invoiceCount > 1 ? 'telah dihapus' : 'telah dihapus') . ".";
            if (!empty($invoiceNumbers)) {
                $message .= " ({$invoiceNumbers})";
            }
        }

        return back()->with('success', $message);
    }

    /**
     * Reset jadwal dari completed ke scheduled
     * POST /teacher/schedules/{schedule}/reset
     * Invoice terkait akan dihapus/detach untuk menghindari duplikasi saat auto-generate
     */
    public function reset(Request $request, $scheduleId)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->with('invoices')
            ->findOrFail($scheduleId);

        // Cek apakah jadwal sudah completed
        if (!$schedule->isCompleted()) {
            return back()->with('error', 'Hanya jadwal yang sudah selesai yang bisa di-reset.');
        }

        // Proses invoice terkait SEBELUM reset status
        $invoices = $schedule->invoices;
        $invoiceCount = $invoices->count();
        $deletedInvoices = [];
        $updatedInvoices = [];

        foreach ($invoices as $invoice) {
            // Hitung schedules yang tersisa selain schedule ini
            $remainingSchedules = $invoice->schedules->filter(fn($s) => $s->id !== $schedule->id);

            if ($remainingSchedules->isEmpty()) {
                // Invoice hanya punya 1 schedule (schedule ini), hapus invoice
                $deletedInvoices[] = $invoice->invoice_number;
                $invoice->delete();
            } else {
                // Invoice punya banyak schedule, detach schedule ini + update amount
                $invoice->schedules()->detach($schedule->id);
                $newTotal = $remainingSchedules->sum(fn($s) => $s->total_fee ?? 0);
                $newCount = $remainingSchedules->count();
                $invoice->update([
                    'amount'       => $newTotal,
                    'total_amount' => $newTotal,
                    'description'  => "Biaya les " . $invoice->issue_date?->translatedFormat('F Y') ?? now()->translatedFormat('F Y') . " — {$newCount} sesi",
                ]);
                $updatedInvoices[] = $invoice->invoice_number;
            }
        }

        // Reset status ke scheduled
        $schedule->update([
            'status' => Schedule::STATUS_SCHEDULED,
            'session_report' => null, // Clear report
        ]);

        // Feedback message
        $message = 'Jadwal berhasil di-reset. Status kembali ke "Terjadwal".';
        if ($invoiceCount > 0) {
            $message .= ' Invoice terkait: ';
            $parts = [];
            if (!empty($deletedInvoices)) {
                $parts[] = count($deletedInvoices) . ' dihapus (' . implode(', ', $deletedInvoices) . ')';
            }
            if (!empty($updatedInvoices)) {
                $parts[] = count($updatedInvoices) . ' diupdate (' . implode(', ', $updatedInvoices) . ')';
            }
            $message .= implode(', ', $parts) . '.';
        }

        return back()->with('success', $message);
    }

    /**
     * Salin jadwal ke tanggal baru — semua field lain tetap sama.
     * POST /teacher/schedules/{schedule}/copy
     */
    public function copy(Request $request, $scheduleId)
    {
        $user = Auth::user();

        $source = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($scheduleId);

        $validated = $request->validate([
            'new_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $newDate = $validated['new_date'];

        // Pertahankan jam yang sama, hanya ganti tanggal
        $newStart = $source->start_time
            ? $newDate . ' ' . $source->start_time->format('H:i:s')
            : $newDate . ' 00:00:00';

        $newEnd = $source->end_time
            ? $newDate . ' ' . $source->end_time->format('H:i:s')
            : null;

        // Auto-generate judul baru dengan tanggal baru
        $baseTitle = preg_replace('/\s*—\s*\d{2}\s+\w+\s+\d{4}$/', '', $source->title ?? '');
        $newTitle  = trim($baseTitle) . ' — ' . \Carbon\Carbon::parse($newDate)->translatedFormat('d M Y');

        $newData = [
            'tenant_id'   => $source->tenant_id,
            'teacher_id'  => $source->teacher_id,
            'program_id'  => $source->program_id,
            'student_id'  => $source->student_id,
            'title'       => $newTitle,
            'type'        => $source->type,
            'start_time'  => $newStart,
            'end_time'    => $newEnd,
            'hourly_rate' => $source->hourly_rate,
            'location'    => $source->location,
            'note'        => $source->note,
            'status'      => Schedule::STATUS_SCHEDULED,
        ];

        if ($this->hasScheduleColumn('scheduled_at')) {
            $newData['scheduled_at'] = $newStart;
        }

        $copy = Schedule::create($newData);

        return redirect()->route('teacher.schedules.index')
            ->with('success', 'Jadwal berhasil disalin ke ' . \Carbon\Carbon::parse($newDate)->translatedFormat('d F Y') . '.');
    }

    /**
     * Record / update kehadiran siswa.
     */
    public function recordAttendance(Request $request, $scheduleId)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($scheduleId);

        $validated = $request->validate([
            'student_id' => ['required','integer',
                Rule::exists('users','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('role', 'student')],
            'status'     => ['required','in:present,absent,late,cancelled'],
        ]);

        $attendance = $schedule->attendances()->updateOrCreate(
            ['student_id' => $validated['student_id'], 'tenant_id' => $user->tenant_id],
            ['status'     => $validated['status'], 'recorded_at' => now()]
        );

        if (in_array($validated['status'], [
            Attendance::STATUS_PRESENT,
            Attendance::STATUS_LATE,
            Attendance::STATUS_ABSENT,
        ], true)) {
            event(new ScheduleAttended($attendance));
        }

        return back()->with('success', 'Absensi berhasil dicatat.');
    }

    /**
     * Selesaikan jadwal — catat absensi + report + tandai completed.
     * POST /teacher/schedules/{schedule}/complete
     */
    public function complete(Request $request, $scheduleId)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($scheduleId);

        $validated = $request->validate([
            'student_id'     => ['required','integer','exists:users,id'],
            'attendance'     => ['required','in:present,late,absent'],
            'session_report' => ['nullable','string','max:5000'],
        ]);

        // Catat absensi
        $attendance = $schedule->attendances()->updateOrCreate(
            ['student_id' => $validated['student_id'], 'tenant_id' => $user->tenant_id],
            ['status' => $validated['attendance'], 'recorded_at' => now()]
        );

        event(new ScheduleAttended($attendance));

        // Simpan report + tandai selesai
        $schedule->update([
            'session_report' => $validated['session_report'] ?? $schedule->session_report,
            'status'         => Schedule::STATUS_COMPLETED,
        ]);

        // Auto-generate invoice: grouping berdasarkan billing_start_day siswa (atau 35 hari rolling)
        $invoice = null;
        $invoiceMsg = '';
        $schedule->refresh();
        if ($schedule->total_fee > 0) {
            $studentId   = $schedule->student_id;
            $tenant      = $user->tenant;
            $student     = \App\Models\User::find($studentId);
            $billingDay  = $student?->billing_start_day;

            if ($billingDay) {
                [$periodStart, $periodEnd] = $this->getBillingPeriod((int) $billingDay, $schedule->start_time);
                $existingInvoice = \App\Models\Invoice::where('student_id', $studentId)
                    ->where('status', 'pending')
                    ->where('category', 'les')
                    ->where('tenant_id', $user->tenant_id)
                    ->whereBetween('issue_date', [$periodStart, $periodEnd])
                    ->orderBy('issue_date', 'desc')
                    ->first();
            } else {
                // Fallback: rolling 35 hari
                [$periodStart, $periodEnd] = [now()->subDays(35)->format('Y-m-d'), now()->format('Y-m-d')];
                $existingInvoice = \App\Models\Invoice::where('student_id', $studentId)
                    ->where('status', 'pending')
                    ->where('category', 'les')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('issue_date', '>=', now()->subDays(35))
                    ->orderBy('issue_date', 'desc')
                    ->first();
            }

            if ($existingInvoice) {
                $existingInvoice->schedules()->attach($schedule->id);
                $existingInvoice->load('schedules');
                $allSchedules = $existingInvoice->schedules->sortBy('start_time');
                $newTotal     = $allSchedules->sum(fn($s) => $s->total_fee);
                $newCount     = $allSchedules->count();
                $firstDate    = \Carbon\Carbon::parse($allSchedules->first()?->start_time)->translatedFormat('d M Y');
                $lastDate     = \Carbon\Carbon::parse($allSchedules->last()?->start_time)->translatedFormat('d M Y');
                $periodDesc   = $firstDate === $lastDate ? $firstDate : "{$firstDate} – {$lastDate}";
                $existingInvoice->update([
                    'amount'       => $newTotal,
                    'total_amount' => $newTotal,
                    'description'  => "Biaya les {$periodDesc} — {$newCount} sesi",
                ]);
                $invoice    = $existingInvoice;
                $invoiceMsg = ' Ditambahkan ke invoice: ' . $invoice->invoice_number . '.';
            } else {
                $periodDesc = $schedule->start_time->translatedFormat('d M Y');
                $invoice = \App\Models\Invoice::create([
                    'tenant_id'      => $user->tenant_id,
                    'student_id'     => $studentId,
                    'invoice_number' => \App\Models\Invoice::generateInvoiceNumber($tenant),
                    'issue_date'     => now(),
                    'due_date'       => now()->addDays(7),
                    'amount'         => $schedule->total_fee,
                    'total_amount'   => $schedule->total_fee,
                    'status'         => 'pending',
                    'description'    => "Biaya les {$periodDesc} — 1 sesi",
                    'category'       => 'les',
                ]);
                $invoice->schedules()->sync([$schedule->id]);
                $invoiceMsg = ' Invoice dibuat: ' . $invoice->invoice_number . '.';
            }
        }

        return back()->with('success', 'Jadwal selesai! Absensi & report tersimpan.' . $invoiceMsg);
    }

    /**
     * Generate invoice dari jadwal yang sudah selesai.
     * POST /teacher/schedules/{schedule}/invoice
     * Mode: single (1 jadwal) atau monthly (gabungan semua completed tanpa invoice di bulan ini)
     */
    public function generateInvoice(Request $request, $scheduleId)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($scheduleId);

        $mode = $request->input('mode', 'single'); // 'single' | 'monthly'

        if ($mode === 'monthly') {
            // Kumpulkan semua jadwal completed dalam 35 hari terakhir yang belum di-invoice
            // (rolling window — mendukung siklus 25 Jul–25 Ags, bukan per bulan kalender)
            $schedules = Schedule::where('tenant_id', $user->tenant_id)
                ->where('teacher_id', $user->id)
                ->where('status', Schedule::STATUS_COMPLETED)
                ->where('student_id', $schedule->student_id)
                ->where('start_time', '>=', now()->subDays(35))
                ->whereDoesntHave('invoices')
                ->orderBy('start_time')
                ->get();

            if ($schedules->isEmpty()) {
                return back()->with('error', 'Tidak ada jadwal selesai yang belum di-invoice dalam 35 hari terakhir.');
            }
        } else {
            $schedules = collect([$schedule]);
        }

        $student = User::find($schedule->student_id);
        $tenant  = $user->tenant;

        // Hitung total
        $totalAmount = $schedules->sum(fn($s) => $s->total_fee);

        if ($totalAmount <= 0) {
            return back()->with('error', 'Total biaya Rp 0. Pastikan tarif per jam sudah diisi.');
        }

        // Deskripsi dengan rentang tanggal aktual
        if ($mode === 'monthly' && $schedules->count() > 1) {
            $firstDate   = $schedules->first()->start_time->translatedFormat('d M Y');
            $lastDate    = $schedules->last()->start_time->translatedFormat('d M Y');
            $description = "Biaya les {$firstDate} – {$lastDate} — {$schedules->count()} sesi";
        } else {
            $description = "Biaya les: {$schedule->title} ({$schedule->start_time->format('d/m/Y')})";
        }

        $invoice = \App\Models\Invoice::create([
            'tenant_id'      => $user->tenant_id,
            'student_id'     => $schedule->student_id,
            'invoice_number' => \App\Models\Invoice::generateInvoiceNumber($tenant),
            'issue_date'     => now(),
            'due_date'       => now()->addDays(7),
            'amount'         => $totalAmount,
            'total_amount'   => $totalAmount,
            'status'         => 'pending',
            'description'    => $description,
            'category'       => 'les',
        ]);

        // Link schedules ke invoice
        $invoice->schedules()->sync($schedules->pluck('id'));

        $msg = $mode === 'monthly'
            ? "Invoice untuk {$schedules->count()} sesi berhasil dibuat."
            : "Invoice untuk jadwal ini berhasil dibuat.";

        return redirect()->route('teacher.invoices.show', $invoice->id)
            ->with('success', $msg);
    }

    /**
     * Dropdown form create/edit.
     */
    private function getScheduleFormData($user): array
    {
        $programs = $this->programsForTeacher($user)
            ->orderBy('title')
            ->pluck('title', 'id');

        $students = collect();
        if ($this->hasScheduleColumn('student_id')) {
            $students = User::where('tenant_id', $user->tenant_id)
                ->where('role', 'student')
                ->orderBy('name')
                ->pluck('name', 'id');
        }

        return [$programs, $students];
    }

    /** Preview invoice HTML sebelum export PDF */
    public function exportInvoicesPreview(Request $request)
    {
        $user = Auth::user();
        $from = $request->get('from', now()->subMonth()->format('Y-m-d'));
        $to   = $request->get('to', now()->format('Y-m-d'));
        $studentId = $request->get('student_id');

        $query = \App\Models\Invoice::whereHas('schedules', fn($q) => $q->where('teacher_id', $user->id))
            ->whereBetween('issue_date', [$from, $to])
            ->where('status', '!=', 'void');
        if ($studentId) $query->where('student_id', $studentId);
        $invoices = $query->with(['schedules.student:id,name', 'student:id,name'])
            ->orderBy('student_id')->orderBy('issue_date')->get();

        return view('teacher.invoices.pdf-bulk', compact('invoices', 'from', 'to'))
            ->with('teacher', $user);
    }

    /**
     * Export invoice PDF — bulk, by date range + optional student filter.
     * POST /teacher/schedules/export-invoices
     * Auto-mark as paid setelah export.
     */
    public function exportInvoices(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'from'       => ['required', 'date'],
            'to'         => ['required', 'date', 'after_or_equal:from'],
            'student_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $from = $validated['from'];
        $to   = $validated['to'];

        $query = \App\Models\Invoice::whereHas('schedules', function ($q) use ($user) {
            $q->where('teacher_id', $user->id);
        })->whereBetween('issue_date', [$from, $to])
          ->where('status', '!=', 'void');

        if (!empty($validated['student_id'])) {
            $query->where('student_id', $validated['student_id']);
        }

        $invoices = $query->with(['schedules.student:id,name', 'student:id,name'])
            ->orderBy('student_id')->orderBy('issue_date')->get();

        if ($invoices->isEmpty()) {
            return back()->with('error', 'Tidak ada invoice dalam rentang tanggal tersebut.');
        }

        // Generate HTML untuk PDF
        $html = view('teacher.invoices.pdf-bulk', [
            'invoices' => $invoices,
            'from'     => $from,
            'to'       => $to,
            'teacher'  => $user,
        ])->render();

        // Render PDF dengan Dompdf native
        $dompdf = new \Dompdf\Dompdf([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => false,
            'defaultFont'          => 'DejaVu Sans',
        ]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Auto-mark semua invoice sebagai paid
        foreach ($invoices as $inv) {
            if (!$inv->isPaid()) {
                $inv->markAsPaid();
            }
        }

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="invoice-' . $from . '-sd-' . $to . '.pdf"');
    }

    /** List invoices for teacher */
    public function invoices()
    {
        $user = Auth::user();
        $invoices = \App\Models\Invoice::whereHas('schedules', function ($q) use ($user) {
            $q->where('teacher_id', $user->id);
        })->with(['schedules.student:id,name', 'student:id,name'])
            ->latest()->paginate(15);

        return view('teacher.invoices.index', compact('invoices'));
    }

    /**
     * Calendar view for schedules (HTML page)
     * GET /teacher/schedules/calendar
     */
    public function calendarView(Request $request)
    {
        $user = Auth::user();
        return view('teacher.schedules.calendar');
    }

    /**
     * Calendar events data (JSON API)
     * GET /teacher/schedules/calendar-data
     */
    public function calendar(Request $request)
    {
        $user = Auth::user();
        $from = $request->get('start', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('end', now()->endOfMonth()->format('Y-m-d'));

        $schedules = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->whereBetween('start_time', [$from, $to])
            ->with(['student:id,name', 'invoices'])
            ->orderBy('start_time')
            ->get();

        // Format for FullCalendar
        $events = $schedules->map(function ($schedule) {
            $isCompleted = $schedule->isCompleted();
            $hasInvoice = $schedule->invoices->isNotEmpty();
            $invoice = $hasInvoice ? $schedule->invoices->first() : null;
            $isPaid = $invoice && $invoice->isPaid();

            return [
                'id' => $schedule->id,
                'title' => $schedule->title,
                'start' => $schedule->start_time?->format('Y-m-d\TH:i:s'),
                'end' => $schedule->end_time?->format('Y-m-d\TH:i:s'),
                'backgroundColor' => $isCompleted ? '#10B981' : '#6366F1',
                'borderColor' => $isCompleted ? '#059669' : '#4F46E5',
                'extendedProps' => [
                    'studentName' => $schedule->student->name ?? '—',
                    'type' => $schedule->type,
                    'status' => $schedule->status,
                    'isCompleted' => $isCompleted,
                    'hasInvoice' => $hasInvoice,
                    'isPaid' => $isPaid,
                    'hourlyRate' => $schedule->hourly_rate ?? 0,
                    'duration' => $schedule->duration ?? 0,
                    'totalFee' => $schedule->total_fee ?? 0,
                    'invoiceNumber' => $invoice?->invoice_number ?? null,
                    'description' => $schedule->description,
                ],
            ];
        })->toArray();

        return response()->json($events);
    }

    private function programsForTeacher($user)
    {
        $teacherId = (int) $user->id;
        $q = Program::query()->where('tenant_id', $user->tenant_id);

        // OR grouping: teacher owns programs via multiple possible relationships
        $q->where(function ($or) use ($teacherId) {
            // via program_user pivot
            if (\App\Support\SchemaCache::hasTable('program_user')
                && \App\Support\SchemaCache::hasColumn('program_user','program_id')
                && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {
                $or->orWhereExists(function ($s) use ($teacherId) {
                    $s->select(DB::raw(1))
                      ->from('program_user')
                      ->whereColumn('program_user.program_id', 'programs.id')
                      ->where('program_user.user_id', $teacherId);
                });
            }

            // via teacher_id column
            if (\App\Support\SchemaCache::hasColumn('programs','teacher_id')) {
                $or->orWhere('programs.teacher_id', $teacherId);
            }

            // via user_id column
            if (\App\Support\SchemaCache::hasColumn('programs','user_id')) {
                $or->orWhere('programs.user_id', $teacherId);
            }

            // via created_by column
            if (\App\Support\SchemaCache::hasColumn('programs','created_by')) {
                $or->orWhere('programs.created_by', $teacherId);
            }

            // via classroom_user membership
            if (\App\Support\SchemaCache::hasColumn('programs','classroom_id')
                && \App\Support\SchemaCache::hasTable('classroom_user')
                && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
                && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {
                $or->orWhereExists(function ($s) use ($teacherId) {
                    $s->select(DB::raw(1))
                      ->from('classroom_user')
                      ->whereColumn('classroom_user.classroom_id', 'programs.classroom_id')
                      ->where('classroom_user.user_id', $teacherId);
                });
            }
        });

        if (\App\Support\SchemaCache::hasColumn('programs','user_id')) {
            $q->where('programs.user_id', $user->id);
        }
        if (\App\Support\SchemaCache::hasColumn('programs','created_by')) {
            $q->orWhere('programs.created_by', $user->id);
        }

        return $q;
    }

    /**
     * Hitung [period_start, period_end] berdasarkan billing_start_day dan tanggal referensi.
     *
     * Contoh: day=5, ref=20 Jul → ['2026-07-05', '2026-08-04']
     *         day=25, ref=20 Jul → ['2026-06-25', '2026-07-24']
     */
    private function getBillingPeriod(int $day, \Carbon\Carbon $ref): array
    {
        $day = min($day, 28);
        if ($ref->day >= $day) {
            $start = $ref->copy()->startOfMonth()->addDays($day - 1);
            $end   = $start->copy()->addMonth()->subDay();
        } else {
            $end   = $ref->copy()->startOfMonth()->addDays($day - 2);
            $start = $end->copy()->subMonth()->addDay();
        }
        return [$start->format('Y-m-d'), $end->format('Y-m-d')];
    }

    private function scheduleStartColumn(): string
    {
        if ($this->hasScheduleColumn('scheduled_at')) return 'scheduled_at';
        if ($this->hasScheduleColumn('start_time'))   return 'start_time';
        return 'start_at';
    }

    private function hasScheduleColumn(string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn('schedules', $column); } catch (\Throwable) { return false; }
    }
}
