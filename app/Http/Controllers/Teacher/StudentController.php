<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UsesGlobalToolbarFilters;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    use UsesGlobalToolbarFilters;

    public function index(Request $request)
    {
        $user = Auth::user();
        $f    = $this->filters($request, $user);

        $students = $this->applyToStudents(User::query(), $f)
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $filterBar = [
            'showClassroom' => true,
            'showStudent'   => false,
            'classrooms'    => \App\Models\Classroom::where('tenant_id', $user->tenant_id)->orderBy('name')->get(['id','name']),
            'filters'       => $f,
        ];

        return view('teacher.students.index', compact('students', 'filterBar'));
    }

    public function create()
    {
        return view('teacher.students.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $this->normalizeWhatsapp($request);

        $data = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password'          => ['required', 'string', 'min:8'],
            'whatsapp'          => ['nullable', 'string', 'max:20'],
            'billing_start_day' => ['nullable', 'integer', 'min:1', 'max:28'],
        ]);

        User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => \Illuminate\Support\Facades\Hash::make($data['password']),
            'whatsapp'          => $data['whatsapp'] ?? null,
            'billing_start_day' => $data['billing_start_day'] ?? null,
            'role'              => 'student',
            'tenant_id'         => $user->tenant_id,
            'is_active'         => true,
        ]);

        return redirect()->route('teacher.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(User $student)
    {
        $user = Auth::user();
        if ($student->tenant_id !== $user->tenant_id || !$student->isStudent()) abort(404);

        // 1) Classroom IDs siswa
        $classroomIds = [];
        if (\App\Support\SchemaCache::hasTable('classroom_user')) {
            $classroomIds = DB::table('classroom_user')
                ->where('user_id', $student->id)
                ->pluck('classroom_id')
                ->all();
        }

        // 2) Program: via classroom + via program_user pivot
        $programIdsFromClassroom = [];
        if (!empty($classroomIds)) {
            $programIdsFromClassroom = \App\Models\Program::whereIn('classroom_id', $classroomIds)
                ->pluck('id')->all();
        }
        $programIdsFromPivot = DB::table('program_user')
            ->where('user_id', $student->id)
            ->pluck('program_id')
            ->all();
        $allProgramIds = array_unique(array_merge($programIdsFromClassroom, $programIdsFromPivot));

        // 3) Semua program terkait (lengkap dgn classroom)
        $programs = \App\Models\Program::whereIn('id', $allProgramIds)
            ->with('classroom:id,name')
            ->orderBy('title')
            ->get();

        // 4) Materi dari semua program tersebut (milik teacher ini)
        $materialIdsFromPrograms = \App\Models\Material::whereIn('program_id', $allProgramIds)
            ->where('tenant_id', $user->tenant_id)
            ->pluck('id')->all();
        $materials = \App\Models\Material::whereIn('id', $materialIdsFromPrograms)
            ->where('tenant_id', $user->tenant_id)
            ->with('program:id,title')
            ->orderBy('title')
            ->get();

        // 5) Tugas: via assignment_user + via program
        $assignmentIdsFromPivot = DB::table('assignment_user')
            ->where('user_id', $student->id)
            ->pluck('assignment_id')
            ->all();
        $assignmentIdsFromProgram = \App\Models\Assignment::whereIn('program_id', $allProgramIds)
            ->pluck('id')->all();
        $allAssignmentIds = array_unique(array_merge($assignmentIdsFromPivot, $assignmentIdsFromProgram));

        $assignments = \App\Models\Assignment::whereIn('id', $allAssignmentIds)
            ->with(['program:id,title', 'questions:id,assignment_id'])
            ->orderBy('title')
            ->get();

        // 6) Submission untuk setiap tugas (oleh siswa ini)
        $submissions = \App\Models\AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $allAssignmentIds)
            ->get()
            ->keyBy('assignment_id');

        // 7) Jadwal: via attendances pivot + via program
        $scheduleIdsFromAttendance = DB::table('attendances')
            ->where('student_id', $student->id)
            ->pluck('schedule_id')
            ->all();
        $scheduleIdsFromProgram = [];
        if (!empty($allProgramIds)) {
            $scheduleIdsFromProgram = \App\Models\Schedule::whereIn('program_id', $allProgramIds)
                ->pluck('id')->all();
        }
        $allScheduleIds = array_unique(array_merge($scheduleIdsFromAttendance, $scheduleIdsFromProgram));

        $schedules = \App\Models\Schedule::whereIn('id', $allScheduleIds)
            ->with(['program:id,title', 'teacher:id,name'])
            ->orderBy('scheduled_at')
            ->get();

        // 8) Attendance untuk setiap jadwal (oleh siswa ini)
        $attendances = \App\Models\Attendance::where('student_id', $student->id)
            ->whereIn('schedule_id', $allScheduleIds)
            ->get()
            ->keyBy('schedule_id');

        // 9) Statistik
        $totalAssignments = $assignments->count();
        $submittedCount = $submissions->whereNotNull('submitted_at')->count();
        $gradedCount = $submissions->where('status', 'graded')->count();
        $totalSchedules = $schedules->count();
        $attendedCount = $attendances->where('status', 'present')->count();
        $totalMaterials = $materials->count();

        return view('teacher.students.show', compact(
            'student', 'programs', 'materials', 'assignments',
            'submissions', 'schedules', 'attendances',
            'totalAssignments', 'submittedCount', 'gradedCount',
            'totalSchedules', 'attendedCount', 'totalMaterials'
        ));
    }

    public function edit(User $student)
    {
        $user = Auth::user();
        if ($student->tenant_id !== $user->tenant_id || !$student->isStudent()) abort(404);
        return view('teacher.students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $user = Auth::user();
        if ($student->tenant_id !== $user->tenant_id || !$student->isStudent()) abort(404);
        $this->normalizeWhatsapp($request);
        $data = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->id)],
            'password'          => ['nullable', 'string', 'min:8'],
            'whatsapp'          => ['nullable', 'string', 'max:20'],
            'billing_start_day' => ['nullable', 'integer', 'min:1', 'max:28'],
            'is_active'         => ['nullable', 'boolean'],
        ]);
        $student->name              = $data['name'];
        $student->email             = $data['email'];
        $student->whatsapp          = $data['whatsapp'] ?? $student->whatsapp;
        $student->billing_start_day = $data['billing_start_day'] ?? null;
        if (!empty($data['password'])) $student->password = \Illuminate\Support\Facades\Hash::make($data['password']);
        $student->is_active = $request->boolean('is_active', $student->is_active);
        $student->save();
        return redirect()->route('teacher.students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(User $student)
    {
        $user = Auth::user();
        if ($student->tenant_id !== $user->tenant_id || !$student->isStudent()) abort(404);
        $student->delete();
        return redirect()->route('teacher.students.index')->with('success', 'Siswa berhasil dihapus.');
    }

    /** JSON: siswa by program. Hanya return siswa yang TERDAFTAR di program tersebut. */
    public function byProgram(Request $request)
    {
        $user      = Auth::user();
        $programId = (int) $request->query('program_id', 0);
        if (! $programId) return response()->json(['data' => []]);

        $tenantId = $user->tenant_id;
        $ids      = collect();

        // Route 1: program_user pivot
        if (\App\Support\SchemaCache::hasTable('program_user')
            && \App\Support\SchemaCache::hasColumn('program_user','user_id')
            && \App\Support\SchemaCache::hasColumn('program_user','program_id')) {
            $ids = DB::table('program_user')->where('program_id', $programId)->pluck('user_id');
        }

        // Route 2: classroom_user (via programs.classroom_id)
        if ($ids->isEmpty() && \App\Support\SchemaCache::hasColumn('programs','classroom_id')
            && \App\Support\SchemaCache::hasTable('classroom_user')
            && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')
            && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')) {
            $classroomId = DB::table('programs')->where('id', $programId)->value('classroom_id');
            if ($classroomId) {
                $ids = DB::table('classroom_user')->where('classroom_id', $classroomId)->pluck('user_id');
            }
        }

        // Filter: hanya siswa dengan role=student dalam tenant
        if ($ids->isNotEmpty()) {
            $students = User::whereIn('id', $ids->unique())
                ->where('role', 'student')
                ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
                ->orderBy('name')
                ->get(['id', 'name']);
            return response()->json(['data' => $students]);
        }

        return response()->json(['data' => []]);
    }

    private function normalizeWhatsapp(Request $request): void
    {
        if ($request->has('whatsapp')) {
            $wa = (string) $request->input('whatsapp', '');
            $wa = preg_replace('/\D+/', '', $wa);
            if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
            $request->merge(['whatsapp' => $wa]);
        }
    }
}
