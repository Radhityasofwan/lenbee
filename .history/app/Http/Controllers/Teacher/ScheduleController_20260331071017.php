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
        $f    = $this->filters($request, $user); // NEW

        $startCol = $this->scheduleStartColumn();

        // 1. Kondisikan eager loading, hindari load student/privateAttendance jika kolom tidak ada di schedules
        $with = [
            'program:id,title,classroom_id,level',
            'attendances' => fn ($q) => $q->select(['id','schedule_id','student_id','status'])
                ->where('status', '!=', Attendance::STATUS_CANCELLED)
                ->with('student:id,name'),
        ];

        if ($this->hasScheduleColumn('student_id')) {
            $with[] = 'student:id,name';
            $with['privateAttendance'] = fn ($q) => $q->select(['id','schedule_id','student_id','status']);
        }

        $query = Schedule::with($with)
            ->where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->withCount([
                'attendances as booked_count'    => fn ($q) => $q->where('status', Attendance::STATUS_BOOKED),
                'attendances as present_count'   => fn ($q) => $q->whereIn('status', [Attendance::STATUS_PRESENT, Attendance::STATUS_ATTENDED]),
                'attendances as late_count'      => fn ($q) => $q->where('status', Attendance::STATUS_LATE),
                'attendances as absent_count'    => fn ($q) => $q->where('status', Attendance::STATUS_ABSENT),
                'attendances as cancelled_count' => fn ($q) => $q->where('status', Attendance::STATUS_CANCELLED),
                'attendances as active_count'    => fn ($q) => $q->where('status', '!=', Attendance::STATUS_CANCELLED),
                'attendances as total_count',
            ]);

        // Terapkan filter global (classroom_id & student_id) + q (title)
        $query = $this->applyToSchedules($query, $f);
        if ($f['q'] !== '') {
            $query->where('title', 'like', '%'.$f['q'].'%');
        }

        // Filter tanggal opsional (?date=YYYY-mm-dd)
        if ($date = $request->get('date')) {
            $query->whereDate($startCol, $date);
        }

        // Urutkan: yang akan datang dulu
        $now = now();
        $query->orderByRaw('CASE WHEN '.$startCol.' >= ? THEN 0 ELSE 1 END', [$now])
              ->orderBy($startCol, 'asc');

        $schedules = $query->paginate(20)->withQueryString();

        // Hanya kirim filter penunjang yang masih dipakai di view (mis. tanggal & q untuk search lokal)
        $filters = [
            'date' => (string) $request->get('date', ''),
            'q'    => $f['q'],
        ];

        return view('teacher.schedules.index', compact('schedules', 'filters'));
    }

    public function create()
    {
        $user = Auth::user();
        [$programs, $students] = $this->getScheduleFormData($user);

        return view('teacher.schedules.create', compact('programs', 'students'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // 2. Kondisikan validasi input, jangan validasi student_id jika tidak didukung schema
        $rules = [
            'title'      => ['required','string','max:255'],
            'program_id' => ['required','integer'],
            'start_time' => ['required','date'],
            'end_time'   => ['nullable','date','after_or_equal:start_time'],
            'location'   => ['nullable','string','max:255'],
            'note'       => ['nullable','string'],
        ];

        if ($this->hasScheduleColumn('student_id')) {
            $rules['student_id'] = ['nullable','integer',
                Rule::exists('users','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('role', 'student')
            ];
        }

        $data = $request->validate($rules);

        $programId = (int) $data['program_id'];
        abort_unless($this->programsForTeacher($user)->where('programs.id', $programId)->exists(), 403, 'Program tidak valid.');

        $data['teacher_id'] = $user->id;
        $data['tenant_id']  = $user->tenant_id;
        if ($this->hasScheduleColumn('scheduled_at')) {
            $data['scheduled_at'] = $data['start_time'];
        }

        Schedule::create($data);

        return redirect()->route('teacher.schedules.index')
            ->with('success', 'Jadwal berhasil dibuat.');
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

        // 3. Kondisikan validasi update dengan cara yang sama
        $rules = [
            'title'      => ['required','string','max:255'],
            'program_id' => ['required','integer'],
            'start_time' => ['required','date'],
            'end_time'   => ['nullable','date','after_or_equal:start_time'],
            'location'   => ['nullable','string','max:255'],
            'note'       => ['nullable','string'],
        ];

        if ($this->hasScheduleColumn('student_id')) {
            $rules['student_id'] = ['nullable','integer',
                Rule::exists('users','id')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('role', 'student')
            ];
        }

        $data = $request->validate($rules);

        $programId = (int) $data['program_id'];
        abort_unless($this->programsForTeacher($user)->where('programs.id', $programId)->exists(), 403, 'Program tidak valid.');

        if ($this->hasScheduleColumn('scheduled_at')) {
            $data['scheduled_at'] = $data['start_time'];
        }

        $schedule->update($data);

        return redirect()->route('teacher.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $schedule = Schedule::where('tenant_id', $user->tenant_id)
            ->where('teacher_id', $user->id)
            ->findOrFail($id);

        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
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
     * Dropdown form create/edit.
     */
    private function getScheduleFormData($user): array
    {
        $programs = $this->programsForTeacher($user)
            ->orderBy('title')
            ->pluck('title', 'id');

        // 4. Load data students HANYA JIKA skema mendukung (jika tidak, kosongkan)
        $students = collect();
        if ($this->hasScheduleColumn('student_id')) {
            $students = User::where('tenant_id', $user->tenant_id)
                ->where('role', 'student')
                ->orderBy('name')
                ->pluck('name', 'id');
        }

        return [$programs, $students];
    }

    private function programsForTeacher($user)
    {
        $q = Program::query()->where('tenant_id', $user->tenant_id);

        if (\App\Support\SchemaCache::hasTable('program_user')
            && \App\Support\SchemaCache::hasColumn('program_user','program_id')
            && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {
            $q->whereExists(function ($s) use ($user) {
                $s->select(DB::raw(1))
                  ->from('program_user')
                  ->whereColumn('program_user.program_id', 'programs.id')
                  ->where('program_user.user_id', $user->id);
            });
            return $q;
        }

        if (\App\Support\SchemaCache::hasColumn('programs','teacher_id')) {
            $q->where('programs.teacher_id', $user->id);
            return $q;
        }

        if (\App\Support\SchemaCache::hasColumn('programs','classroom_id')
            && \App\Support\SchemaCache::hasTable('classroom_user')
            && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
            && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {
            $q->whereExists(function ($s) use ($user) {
                $s->select(DB::raw(1))
                  ->from('classroom_user')
                  ->whereColumn('classroom_user.classroom_id', 'programs.classroom_id')
                  ->where('classroom_user.user_id', $user->id);
            });
            return $q;
        }

        if (\App\Support\SchemaCache::hasColumn('programs','user_id')) {
            $q->where('programs.user_id', $user->id);
        }
        if (\App\Support\SchemaCache::hasColumn('programs','created_by')) {
            $q->orWhere('programs.created_by', $user->id);
        }

        return $q;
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