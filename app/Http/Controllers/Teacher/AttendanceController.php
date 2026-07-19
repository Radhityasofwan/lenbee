<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Schedule, Attendance, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /**
     * Tampilkan halaman kelola absensi untuk satu schedule.
     * GET /teacher/schedules/{schedule}/attendance
     */
    public function manage(Request $request, Schedule $schedule)
    {
        $user = Auth::user();
        abort_unless(
            $schedule->tenant_id === $user->tenant_id && $schedule->teacher_id === $user->id,
            403
        );

        // Eager load yang diperlukan
        $schedule->load([
            'program:id,title',
            // Jika relasi siswa tunggal:
            'student:id,name',
            // Jika punya relasi banyak siswa via classroom, biasanya: 'classroom.students:id,name'
            // sesuaikan dengan relasi yang ada di model Schedule
            'attendances' => fn ($q) => $q
                ->notCancelled()
                ->with('student:id,name'),
        ]);

        // Daftar seluruh siswa (jika schedule tidak terkunci ke 1 siswa)
        $allStudents = collect();
        if (is_null($schedule->student_id)) {
            $allStudents = User::query()
                ->where('tenant_id', $user->tenant_id)
                ->where('role', 'student')
                ->orderBy('name')
                ->get(['id', 'name']);
        }

        // Map attendance by student_id untuk akses cepat di view
        $attMap = $schedule->attendances->keyBy('student_id');

        return view('teacher.attendance.manage', compact('schedule', 'attMap', 'allStudents'));
    }

    /**
     * Simpan/perbarui absensi.
     * POST /teacher/schedules/{schedule}/attendance
     */
    public function update(Request $request, Schedule $schedule)
    {
        $user = Auth::user();
        abort_unless(
            $schedule->tenant_id === $user->tenant_id && $schedule->teacher_id === $user->id,
            403
        );

        // Validasi memakai konstanta STATUS dari model agar konsisten
        $allowedStatuses = array_keys(Attendance::STATUSES);

        $data = $request->validate([
            'statuses'            => ['required', 'array'],
            'statuses.*'          => ['nullable', Rule::in($allowedStatuses)],
        ]);

        foreach ($data['statuses'] as $studentId => $status) {
            if (!$status) {
                // Jika kosong/null, lewati tanpa mengubah data.
                continue;
            }

            Attendance::updateOrCreate(
                [
                    'tenant_id'   => $user->tenant_id,
                    'schedule_id' => $schedule->id,
                    'student_id'  => (int) $studentId,
                ],
                [
                    'status'      => $status,
                    'recorded_at' => now(),
                ]
            );
        }

        return back()->with('success', 'Kehadiran berhasil diperbarui');
    }
}
