<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\{Schedule, Attendance, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function manage(Request $request, Schedule $schedule)
    {
        $user = Auth::user();
        abort_unless($schedule->tenant_id === $user->tenant_id && $schedule->teacher_id === $user->id, 403);

        $schedule->load([
            'program:id,title',
            'student:id,name',
            'attendances' => fn ($q) => $q->where('status','!=','cancelled')->with('student:id,name'),
        ]);

        $allStudents = collect();
        if (is_null($schedule->student_id)) {
            $allStudents = User::where('tenant_id',$user->tenant_id)
                ->where('role','student')->orderBy('name')->get(['id','name']);
        }

        $attMap = $schedule->attendances->keyBy('student_id');

        return view('teacher.attendance.manage', compact('schedule','attMap','allStudents'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $user = Auth::user();
        abort_unless($schedule->tenant_id === $user->tenant_id && $schedule->teacher_id === $user->id, 403);

        $data = $request->validate([
            'statuses'   => ['required','array'],
            'statuses.*' => ['nullable','in:booked,present,late,absent,cancelled'],
        ]);

        foreach ($data['statuses'] as $studentId => $status) {
            if (!$status) continue;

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

        return back()->with('success','Kehadiran berhasil diperbarui.');
    }
}
