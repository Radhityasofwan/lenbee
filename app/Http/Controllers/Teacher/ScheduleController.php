<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Program;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Events\ScheduleAttended;

class ScheduleController extends Controller
{
    /**
     * List jadwal milik guru dengan filter & urutan.
     */
    public function index(Request $request)
    {
        $user    = Auth::user();
        $filters = $request->only(['date','program_id','q']);

        $query = Schedule::with(['program:id,title,classroom_id,level','student:id,name'])
            ->where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->withCount([
                // hitung status penting (tidak menghitung cancelled)
                'attendances as booked_count'  => fn($q) => $q->where('status', Attendance::STATUS_BOOKED),
                'attendances as present_count' => fn($q) => $q->where('status', Attendance::STATUS_PRESENT),
                'attendances as late_count'    => fn($q) => $q->where('status', Attendance::STATUS_LATE),
                'attendances as absent_count'  => fn($q) => $q->where('status', Attendance::STATUS_ABSENT),
            ]);

        if (!empty($filters['date'])) {
            $query->whereDate('start_time',$filters['date']);
        }
        if (!empty($filters['program_id'])) {
            $query->where('program_id',$filters['program_id']);
        }
        if (!empty($filters['q'])) {
            $query->where('title','like','%'.$filters['q'].'%');
        }

        // urutkan: jadwal akan datang dulu, lalu jadwal lama
        $now = now();
        $query->orderByRaw('CASE WHEN start_time >= ? THEN 0 ELSE 1 END',[$now])
              ->orderBy('start_time','asc');

        $schedules = $query->paginate(20)->withQueryString();

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        return view('teacher.schedules.index', compact('schedules','programs','filters'));
    }

    public function create()
    {
        $user = Auth::user();
        [$programs,$students] = $this->getScheduleFormData($user);

        return view('teacher.schedules.create', compact('programs','students'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title'      => ['required','string','max:255'],
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'student_id' => ['nullable','integer',
                Rule::exists('users','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('role','student')],
            'start_time' => ['required','date'],
            'end_time'   => ['nullable','date','after_or_equal:start_time'],
            'location'   => ['nullable','string','max:255'],
            'note'       => ['nullable','string'],
        ]);

        $data['teacher_id'] = $user->id;
        $data['tenant_id']  = $user->tenant_id;

        Schedule::create($data);

        return redirect()->route('teacher.schedules.index')
            ->with('success','Jadwal berhasil dibuat.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $schedule = Schedule::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($id);

        [$programs,$students] = $this->getScheduleFormData($user);

        return view('teacher.schedules.edit', compact('schedule','programs','students'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $schedule = Schedule::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'title'      => ['required','string','max:255'],
            'program_id' => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'student_id' => ['nullable','integer',
                Rule::exists('users','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('role','student')],
            'start_time' => ['required','date'],
            'end_time'   => ['nullable','date','after_or_equal:start_time'],
            'location'   => ['nullable','string','max:255'],
            'note'       => ['nullable','string'],
        ]);

        $schedule->update($data);

        return redirect()->route('teacher.schedules.index')
            ->with('success','Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $schedule = Schedule::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($id);

        $schedule->delete();

        return back()->with('success','Jadwal berhasil dihapus.');
    }

    /**
     * Record / update kehadiran siswa.
     * - Jika sebelumnya booked, status diupdate ke present/late/absent.
     * - Trigger event untuk evaluator saat status kehadiran valid.
     */
    public function recordAttendance(Request $request, $scheduleId)
    {
        $user = Auth::user();
        $schedule = Schedule::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($scheduleId);

        $validated = $request->validate([
            'student_id' => ['required','integer',
                Rule::exists('users','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('role','student')],
            // selaraskan dengan konstanta Attendance
            'status'     => ['required','in:present,absent,late,cancelled'],
        ]);

        $attendance = $schedule->attendances()->updateOrCreate(
            ['student_id' => $validated['student_id'], 'tenant_id' => $user->tenant_id],
            ['status'     => $validated['status'], 'recorded_at' => now()]
        );

        // Hanya kirim event untuk status kehadiran (present/late/absent)
        if (in_array($validated['status'], [
            Attendance::STATUS_PRESENT,
            Attendance::STATUS_LATE,
            Attendance::STATUS_ABSENT,
        ], true)) {
            event(new ScheduleAttended($attendance));
        }

        return back()->with('success','Absensi berhasil dicatat.');
    }

    /**
     * Utility: ambil data dropdown program & siswa.
     */
    private function getScheduleFormData($user): array
    {
        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        $students = User::where('tenant_id',$user->tenant_id)
            ->where('role','student')
            ->orderBy('name')
            ->pluck('name','id');

        return [$programs,$students];
    }
}
