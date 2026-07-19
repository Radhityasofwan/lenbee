<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Schedule, Program, Attendance};
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * GET /student/schedules
     * Jadwal dari program yang visible; jadwal privat (student_id) hanya milik siswa.
     * Filter: from, to, q, type, program_id, classroom_id.
     */
    public function index(Request $request)
    {
        $student     = $request->user();
        $from        = (string) $request->query('from', '');
        $to          = (string) $request->query('to', '');
        $q           = trim((string) $request->query('q', ''));
        $type        = (string) $request->query('type', '');
        $programId   = (int) $request->query('program_id', 0);
        $classroomId = (int) $request->query('classroom_id', 0);

        $startCol = $this->startColumn();

        $schedules = Schedule::query()
            // Filter: program visible ATAU program_id null (jadwal langsung teacher-student)
            ->where(function ($q) use ($student, $programId, $classroomId) {
                $q->whereHas('program', function ($p) use ($student, $programId, $classroomId) {
                    $p->visibleTo($student)
                      ->when($programId > 0, fn ($qq) => $qq->where('id', $programId))
                      ->when(
                          $classroomId > 0,
                          fn ($qq) => \App\Support\SchemaCache::hasColumn('programs', 'classroom_id')
                              ? $qq->where('classroom_id', $classroomId)
                              : $qq->whereHas('classroom', fn ($c) => $c->where('classrooms.id', $classroomId))
                      );
                });
                // Juga tampilkan jadwal tanpa program (teacher langsung ke siswa)
                $q->orWhereNull('program_id');
            })
            // jadwal privat: student_id null atau sama dengan siswa
            ->when(
                $this->hasColumn('schedules', 'student_id'),
                fn ($qr) => $qr->where(fn ($w) => $w->whereNull('student_id')->orWhere('student_id', $student->id))
            )
            ->when($from !== '', fn ($qr) => $qr->whereDate($startCol, '>=', $from))
            ->when($to   !== '', fn ($qr) => $qr->whereDate($startCol, '<=', $to))
            ->when($q !== '' && $this->hasColumn('schedules', 'title'), fn ($qr) => $qr->where('title', 'like', "%{$q}%"))
            ->when($type !== '' && $this->hasColumn('schedules', 'type'), fn ($qr) => $qr->where('type', $type))
            ->with(['program:id,title,classroom_id,level', 'teacher:id,name', 'attendances:schedule_id,student_id,status'])
            ->orderBy($startCol, 'asc')
            ->paginate(10)
            ->withQueryString();

        // Status saya (badge) + level locking
        $scheduleIds = $schedules->getCollection()->pluck('id')->all();
        $attendMap = $scheduleIds
            ? Attendance::query()
                ->where('student_id', $student->id)
                ->where('status', '!=', Attendance::STATUS_CANCELLED)
                ->whereIn('schedule_id', $scheduleIds)
                ->pluck('status', 'schedule_id')
            : collect();

        $schedules->getCollection()->transform(function ($s) use ($attendMap, $student) {
            $s->my_status = $attendMap[$s->id] ?? null;
            $s->is_locked = !$s->isUnlockedFor($student);
            return $s;
        });

        // Dropdown program (opsional)
        $programOptions = Program::query()
            ->visibleTo($student)
            ->orderBy('title')
            ->pluck('title', 'id');

        // Build myBookings map for backward compatibility
        $myBookings = [];
        foreach ($attendMap as $sid => $status) {
            if ($status !== Attendance::STATUS_CANCELLED && $status !== Attendance::STATUS_BOOKED) {
                $myBookings[$sid] = $status;
            }
        }

        return view('student.schedules.index', [
            'schedules'      => $schedules,
            'programOptions' => $programOptions,
            'myBookings'     => $myBookings,
            'attMap'         => $attendMap->toArray(),
            'filters'        => compact('from','to','q','type','programId','classroomId'),
        ]);
    }

    /** Booking jadwal (status = booked) */
    public function book(Request $request, Schedule $schedule)
    {
        $student = $request->user();

        // guard tenant jika ada
        if ($this->hasColumn('schedules', 'tenant_id') && (int)$schedule->tenant_id !== (int)$student->tenant_id) {
            abort(403);
        }

        $startCol = $this->startColumn();
        $startAt  = $this->asCarbon($schedule->{$startCol} ?? null);
        abort_if($startAt && $startAt->isPast(), 400, 'Jadwal sudah lewat.');

        if ($this->hasColumn('schedules', 'student_id') && $schedule->student_id && $schedule->student_id != $student->id) {
            abort(403, 'Jadwal privat ini bukan untuk Anda.');
        }

        $attendance = Attendance::updateOrCreate(
            ['student_id' => $student->id, 'schedule_id' => $schedule->id],
            ['tenant_id'  => $student->tenant_id ?? null, 'status' => Attendance::STATUS_BOOKED, 'recorded_at' => now()]
        );

        event(new \App\Events\ScheduleAttended($attendance));

        return back()->with('success', 'Jadwal berhasil dibooking.');
    }

    /** Batalkan booking (status = cancelled) */
    public function cancel(Request $request, Schedule $schedule)
    {
        $student = $request->user();

        $startCol = $this->startColumn();
        $startAt  = $this->asCarbon($schedule->{$startCol} ?? null);
        abort_if($startAt && $startAt->isPast(), 400, 'Tidak dapat membatalkan jadwal yang sudah lewat.');

        $attendance = $student->attendances()->where('schedule_id', $schedule->id)->first();
        if ($attendance) {
            $attendance->update(['status' => Attendance::STATUS_CANCELLED]);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    /* =========================== Calendar =========================== */

    /**
     * Calendar view + JSON data endpoint.
     * GET /student/schedules/calendar
     *
     * Returns the calendar HTML page, or JSON when ?start=&end= query params present,
     * or stats-only JSON when ?stats=1.
     */
    public function calendar(Request $request)
    {
        $student = $request->user();

        // --- Stats-only endpoint ---
        if ($request->has('stats')) {
            return response()->json(['stats' => $this->calendarStats($student)]);
        }

        $startCol = $this->startColumn();

        // --- JSON events for FullCalendar ---
        if ($request->has('start') && $request->has('end')) {
            $from = $request->get('start');
            $to   = $request->get('end');

            $schedules = $this->baseStudentScheduleQuery($student)
                ->whereBetween($startCol, [$from, $to])
                ->with(['teacher:id,name', 'invoices', 'attendances:schedule_id,student_id,status'])
                ->orderBy($startCol)
                ->get();

            $events = $schedules->map(function ($schedule) {
                $isCompleted = $schedule->isCompleted();
                $isCancelled = $schedule->isCancelled();
                $hasInvoice  = $schedule->invoices->isNotEmpty();
                $invoice     = $hasInvoice ? $schedule->invoices->first() : null;
                $isPaid      = $invoice && $invoice->isPaid();

                return [
                    'id'              => $schedule->id,
                    'title'           => $schedule->title ?: 'Sesi',
                    'start'           => $schedule->start_time?->format('Y-m-d\TH:i:s'),
                    'end'             => $schedule->end_time?->format('Y-m-d\TH:i:s'),
                    'backgroundColor' => $isCancelled ? '#9CA3AF' : ($isCompleted ? '#10B981' : '#6366F1'),
                    'borderColor'     => $isCancelled ? '#6B7280' : ($isCompleted ? '#059669' : '#4F46E5'),
                    'textColor'       => '#ffffff',
                    'extendedProps'   => [
                        'teacherName'   => $schedule->teacher->name ?? '—',
                        'type'          => $schedule->type,
                        'status'        => $schedule->status,
                        'location'      => $schedule->location,
                        'isCompleted'   => $isCompleted,
                        'isCancelled'   => $isCancelled,
                        'hasInvoice'    => $hasInvoice,
                        'isPaid'        => $isPaid,
                        'hourlyRate'    => $schedule->hourly_rate ?? 0,
                        'duration'      => $schedule->duration ?? 0,
                        'totalFee'      => $schedule->total_fee ?? 0,
                        'invoiceNumber' => $invoice?->invoice_number ?? null,
                        'sessionReport' => $schedule->session_report,
                        'description'   => $schedule->description,
                    ],
                ];
            })->toArray();

            return response()->json(['events' => $events]);
        }

        // --- HTML page ---
        return view('student.schedules.calendar');
    }

    /**
     * Compute quick stats for the calendar header cards.
     */
    private function calendarStats($student): array
    {
        $startCol = $this->startColumn();
        $base     = $this->baseStudentScheduleQuery($student);

        $total     = (clone $base)->count();
        $completed = (clone $base)->where('status', Schedule::STATUS_COMPLETED)->count();
        $upcoming  = (clone $base)->where('status', Schedule::STATUS_SCHEDULED)
            ->where($startCol, '>=', now())->count();
        $thisMonth = (clone $base)->whereBetween($startCol, [
            now()->startOfMonth()->format('Y-m-d'),
            now()->endOfMonth()->format('Y-m-d'),
        ])->count();

        return compact('total', 'completed', 'upcoming', 'thisMonth');
    }

    /**
     * Shared base query for student's visible schedules.
     */
    private function baseStudentScheduleQuery($student)
    {
        return Schedule::query()
            ->where(function ($q) use ($student) {
                $q->whereHas('program', function ($p) use ($student) {
                    $p->visibleTo($student);
                });
                $q->orWhereNull('program_id');
            })
            ->when(
                $this->hasColumn('schedules', 'student_id'),
                fn ($qr) => $qr->where(fn ($w) => $w->whereNull('student_id')->orWhere('student_id', $student->id))
            );
    }

    /* =========================== Helpers =========================== */

    private function hasColumn(string $table, string $column): bool
    {
        try { return \App\Support\SchemaCache::hasColumn($table, $column); } catch (\Throwable) { return false; }
    }

    private function startColumn(): string
    {
        if ($this->hasColumn('schedules', 'scheduled_at')) return 'scheduled_at';
        if ($this->hasColumn('schedules', 'start_time')) return 'start_time';
        return 'start_at';
    }

    private function asCarbon($value): ?\Illuminate\Support\Carbon
    {
        if (empty($value)) return null;
        try { return $value instanceof \DateTimeInterface ? \Illuminate\Support\Carbon::instance($value) : \Illuminate\Support\Carbon::parse($value); }
        catch (\Throwable) { return null; }
    }
}
