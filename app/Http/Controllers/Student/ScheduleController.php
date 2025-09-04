<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Schedule, Program, Attendance};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\ScheduleAttended;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();

        // Map status attendance siswa (kecuali cancelled) -> [schedule_id => status]
        $attendMap = Attendance::query()
            ->where('student_id', $student->id)
            ->where('status', '!=', Attendance::STATUS_CANCELLED)
            ->pluck('status', 'schedule_id');

        $query = Schedule::with(['program', 'teacher'])
            ->where('tenant_id', $student->tenant_id)
            ->where(function ($q) use ($student) {
                $q->whereNull('student_id')->orWhere('student_id', $student->id);
            });

        if ($request->filled('from')) {
            $query->whereDate('start_time', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('start_time', '<=', $request->to);
        }
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        // Utamakan yang sudah dibooking/ada attendance di atas
        $bookedScheduleIds = $attendMap->keys()->all();
        if (!empty($bookedScheduleIds)) {
            $query->orderByRaw('CASE WHEN id IN ('.implode(',', $bookedScheduleIds).') THEN 0 ELSE 1 END');
        }
        $query->orderBy('start_time', 'asc');

        /** @var \Illuminate\Contracts\Pagination\LengthAwarePaginator $schedules */
        $schedules = $query->paginate(10)->withQueryString();

        // Tempelkan my_status ke setiap item (untuk badge di view)
        $schedules->getCollection()->transform(function ($s) use ($attendMap) {
            $s->my_status = $attendMap[$s->id] ?? null; // booked/present/late/absent/dsb
            return $s;
        });

        $programOptions = Program::where('tenant_id', $student->tenant_id)
            ->orderBy('title')
            ->pluck('title', 'id');

        return view('student.schedules.index', [
            'schedules'      => $schedules,
            'programOptions' => $programOptions,
            // tetap kirim untuk kompatibilitas lama (dipakai highlight tombol)
            'myBookings'     => array_flip($bookedScheduleIds),
            'filters'        => $request->only(['from', 'to', 'program_id', 'type', 'q']),
        ]);
    }

    public function book(Request $request, Schedule $schedule)
    {
        $student = $request->user();

        abort_if($schedule->tenant_id != $student->tenant_id, 403);
        abort_if($schedule->start_time->isPast(), 400, 'Jadwal sudah lewat.');
        if ($schedule->student_id && $schedule->student_id != $student->id) {
            abort(403, 'Jadwal privat ini bukan untuk Anda.');
        }

        $attendance = Attendance::updateOrCreate(
            [
                'student_id'  => $student->id,
                'schedule_id' => $schedule->id,
            ],
            [
                'tenant_id'   => $student->tenant_id ?? null,
                'status'      => Attendance::STATUS_BOOKED, // ✅ booked saat reservasi
                'recorded_at' => now(),
            ]
        );

        // Event tetap di-dispatch jika Anda ingin pipeline lain bereaksi (opsional)
        event(new ScheduleAttended($attendance));

        return back()->with('success', 'Jadwal berhasil dibooking.');
    }

    public function cancel(Request $request, Schedule $schedule)
    {
        $student = $request->user();
        abort_if($schedule->start_time->isPast(), 400, 'Tidak dapat membatalkan jadwal yang sudah lewat.');

        $attendance = $student->attendances()
            ->where('schedule_id', $schedule->id)
            ->first();

        if ($attendance) {
            $attendance->update(['status' => Attendance::STATUS_CANCELLED]);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
