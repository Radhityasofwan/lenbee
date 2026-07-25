<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AssignmentController extends Controller
{
    /* ===================== Util umum ===================== */

    protected function programLabelColumn(): string
    {
        if (\App\Support\SchemaCache::hasColumn('programs', 'title')) return 'title';
        if (\App\Support\SchemaCache::hasColumn('programs', 'name'))  return 'name';
        return 'id';
    }

    /** Scope assignment yg terkait guru aktif – fleksibel terhadap skema */
    protected function scopeForCurrentTeacher(Builder $query): Builder
    {
        $teacherId = (int) auth()->id();
        $asgTable  = $query->getModel()->getTable();

        return $query->where(function (Builder $or) use ($teacherId, $asgTable) {
            if (\App\Support\SchemaCache::hasColumn($asgTable, 'teacher_id')) {
                $or->orWhere($asgTable . '.teacher_id', $teacherId);
            }
            if (\App\Support\SchemaCache::hasColumn($asgTable, 'created_by')) {
                $or->orWhere($asgTable . '.created_by', $teacherId);
            }

            if (!\App\Support\SchemaCache::hasColumn($asgTable, 'program_id') || !\App\Support\SchemaCache::hasTable('programs')) {
                return;
            }

            // via program_user
            if (\App\Support\SchemaCache::hasTable('program_user')
                && \App\Support\SchemaCache::hasColumn('program_user','program_id')
                && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {

                $or->orWhereExists(function ($q) use ($teacherId, $asgTable) {
                    $q->select(DB::raw(1))
                      ->from('programs')
                      ->whereColumn('programs.id', $asgTable.'.program_id')
                      ->whereExists(function ($q2) use ($teacherId) {
                          $q2->select(DB::raw(1))
                             ->from('program_user')
                             ->whereColumn('program_user.program_id', 'programs.id')
                             ->where('program_user.user_id', $teacherId);
                      });
                });
            }

            // programs.teacher_id
            if (\App\Support\SchemaCache::hasColumn('programs','teacher_id')) {
                $or->orWhereExists(function ($q) use ($teacherId, $asgTable) {
                    $q->select(DB::raw(1))
                      ->from('programs')
                      ->whereColumn('programs.id', $asgTable.'.program_id')
                      ->where('programs.teacher_id', $teacherId);
                });
            }

            if (\App\Support\SchemaCache::hasColumn('programs','user_id')) {
                $or->orWhereExists(function ($q) use ($teacherId, $asgTable) {
                    $q->select(DB::raw(1))
                      ->from('programs')
                      ->whereColumn('programs.id', $asgTable.'.program_id')
                      ->where('programs.user_id', $teacherId);
                });
            }

            // via classroom_user
            if (\App\Support\SchemaCache::hasColumn('programs','classroom_id')
                && \App\Support\SchemaCache::hasTable('classroom_user')
                && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
                && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {

                $or->orWhereExists(function ($q) use ($teacherId, $asgTable) {
                    $q->select(DB::raw(1))
                      ->from('programs')
                      ->whereColumn('programs.id', $asgTable.'.program_id')
                      ->whereExists(function ($q2) use ($teacherId) {
                          $q2->select(DB::raw(1))
                             ->from('classroom_user')
                             ->whereColumn('classroom_user.classroom_id', 'programs.classroom_id')
                             ->where('classroom_user.user_id', $teacherId);
                      });
                });
            }
        });
    }

    /** Program untuk guru aktif – fleksibel skema */
    protected function programsForCurrentTeacher(): Builder
    {
        $teacherId = (int) auth()->id();
        $tenantId = auth()->user()?->tenant_id;
        $q = Program::query();

        // Always filter by tenant
        if ($tenantId && \App\Support\SchemaCache::hasColumn('programs', 'tenant_id')) {
            $q->where('programs.tenant_id', $tenantId);
        }

        $q->where(function ($or) use ($teacherId) {
            if (\App\Support\SchemaCache::hasTable('program_user')
                && \App\Support\SchemaCache::hasColumn('program_user','program_id')
                && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {
                $or->orWhereExists(function ($s) use ($teacherId) {
                    $s->select(DB::raw(1))
                      ->from('program_user')
                      ->whereColumn('program_user.program_id','programs.id')
                      ->where('program_user.user_id',$teacherId);
                });
            }

            if (\App\Support\SchemaCache::hasColumn('programs','teacher_id')) {
                $or->orWhere('programs.teacher_id', $teacherId);
            }

            if (\App\Support\SchemaCache::hasColumn('programs','user_id')) {
                $or->orWhere('programs.user_id', $teacherId);
            }

            if (\App\Support\SchemaCache::hasColumn('programs','classroom_id')
                && \App\Support\SchemaCache::hasTable('classroom_user')
                && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
                && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {
                $or->orWhereExists(function ($s) use ($teacherId) {
                    $s->select(DB::raw(1))
                      ->from('classroom_user')
                      ->whereColumn('classroom_user.classroom_id','programs.classroom_id')
                      ->where('classroom_user.user_id',$teacherId);
                });
            }

            if (\App\Support\SchemaCache::hasColumn('programs','created_by')) {
                $or->orWhere('programs.created_by',$teacherId);
            }
        });

        return $q;
    }

    /** Ambil map siswa (id=>nama) yang terkait program */
    protected function studentsForProgram(int $programId)
    {
        $tenantId = auth()->user()->tenant_id ?? null;

        // program_user → users
        if (\App\Support\SchemaCache::hasTable('program_user')
            && \App\Support\SchemaCache::hasTable('users')
            && \App\Support\SchemaCache::hasColumn('program_user','program_id')
            && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {

            $q = DB::table('program_user')
                ->join('users','users.id','=','program_user.user_id')
                ->where('program_user.program_id', $programId);

            if ($tenantId && \App\Support\SchemaCache::hasColumn('users','tenant_id')) {
                $q->where('users.tenant_id', $tenantId);
            }

            if (\App\Support\SchemaCache::hasColumn('program_user','role')) {
                $q->where('program_user.role','student');
            }

            $map = $q->orderBy('users.name')->pluck('users.name','users.id');
            if ($map->isNotEmpty()) return $map;
        }

        // classroom_user (via program.classroom_id)
        $classroomId = null;
        if (\App\Support\SchemaCache::hasColumn('programs','classroom_id')) {
            $classroomId = DB::table('programs')->where('id',$programId)->value('classroom_id');
        }
        if ($classroomId && \App\Support\SchemaCache::hasTable('classroom_user')
            && \App\Support\SchemaCache::hasTable('users')
            && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
            && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {

            $q = DB::table('classroom_user')
                ->join('users','users.id','=','classroom_user.user_id')
                ->where('classroom_user.classroom_id', $classroomId);

            if ($tenantId && \App\Support\SchemaCache::hasColumn('users','tenant_id')) {
                $q->where('users.tenant_id', $tenantId);
            }

            if (\App\Support\SchemaCache::hasColumn('classroom_user','role')) {
                $q->where('classroom_user.role','student');
            }

            $map = $q->orderBy('users.name')->pluck('users.name','users.id');
            if ($map->isNotEmpty()) return $map;
        }

        // fallback: users dengan role student (jika ada)
        if (\App\Support\SchemaCache::hasColumn('users','role')) {
            $q = DB::table('users')->where('role','student');
            if ($tenantId && \App\Support\SchemaCache::hasColumn('users','tenant_id')) {
                $q->where('tenant_id', $tenantId);
            }
            return $q->orderBy('name')->pluck('name','id');
        }

        // spatie/roles (opsional)
        if (\App\Support\SchemaCache::hasTable('roles') && \App\Support\SchemaCache::hasTable('model_has_roles')) {
            $roleId = DB::table('roles')->where('name','student')->value('id');
            if ($roleId) {
                return DB::table('model_has_roles')
                    ->join('users','users.id','=','model_has_roles.model_id')
                    ->where('model_has_roles.model_type', User::class)
                    ->where('model_has_roles.role_id', $roleId)
                    ->orderBy('users.name')
                    ->pluck('users.name','users.id');
            }
        }

        return collect(); // kosong aman
    }

    /** Ambil daftar user_id yang sudah ditugasi assignment */
    protected function getAssignedStudentIds(Assignment $assignment): array
    {
        if (\App\Support\SchemaCache::hasTable('assignment_user')
            && \App\Support\SchemaCache::hasColumn('assignment_user','assignment_id')
            && \App\Support\SchemaCache::hasColumn('assignment_user','user_id')) {
            return DB::table('assignment_user')
                ->where('assignment_id', $assignment->id)
                ->pluck('user_id')->map(fn($v)=>(string)$v)->all();
        }

        $asgTable = $assignment->getTable();
        if (\App\Support\SchemaCache::hasColumn($asgTable,'assigned_student_ids')) {
            $raw = $assignment->assigned_student_ids;
            if (is_string($raw)) {
                $arr = json_decode($raw, true) ?: [];
            } elseif (is_array($raw)) {
                $arr = $raw;
            } else {
                $arr = [];
            }
            return collect($arr)->map(fn($v)=>(string)$v)->all();
        }

        return [];
    }

    /* ===================== Resource ===================== */

    public function index(Request $request)
    {
        $user = Auth::user();
        $classroomId = (int) $request->get('classroom_id', 0);
        $dateFilter = (string) $request->get('date', '');

        $query = Assignment::query()
            ->with(['program.classroom'])
            ->when($request->filled('q'), fn(Builder $q)=>$q->where('title','like','%'.trim($request->q).'%'))
            ->when((int)$request->get('program_id',0)!==0, fn(Builder $q)=>$q->where('program_id',(int)$request->program_id))
            ->when($classroomId > 0, fn($q) => $q->whereHas('program', fn($p) => $p->where('classroom_id', $classroomId)))
            ->when($dateFilter !== '', function($q) use ($dateFilter) {
                $now = now()->startOfDay();
                if ($dateFilter === 'today')       $q->whereDate('due_date', $now);
                elseif ($dateFilter === 'tomorrow')$q->whereDate('due_date', $now->copy()->addDay());
                elseif ($dateFilter === 'upcoming')$q->where('due_date', '>=', $now);
                elseif ($dateFilter === 'overdue')  $q->where('due_date', '<', $now)->whereNotNull('due_date');
            });

        $this->scopeForCurrentTeacher($query);

        $assignments = $query->latest()->paginate(12)->withQueryString();

        $labelCol = $this->programLabelColumn();
        $programs = $this->programsForCurrentTeacher()->orderBy($labelCol)->pluck($labelCol,'id');

        $classrooms = \App\Models\Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where(function ($q) use ($user) {
                $q->where('homeroom_teacher_id', $user->id)
                  ->orWhereHas('teachers', fn($qq) => $qq->where('users.id', $user->id));
            })->orderBy('name')->get(['id','name']);

        return view('teacher.assignments.index', [
            'assignments' => $assignments,
            'programs'    => $programs,
            'classrooms'  => $classrooms,
        ]);
    }

    public function show(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $subs = $assignment->submissions()
            ->with(['student'])
            ->when($request->filled('student_name'), function (Builder $q) use ($request) {
                $name = trim($request->student_name);
                $q->whereHas('student', fn(Builder $s)=>$s->where('name','like',"%{$name}%"));
            })
            ->when($request->has('graded') && $request->graded !== '', function (Builder $q) use ($request) {
                $graded = $request->graded === '1';
                $graded ? $q->whereNotNull('grade') : $q->whereNull('grade');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('teacher.assignments.show', [
            'assignment' => $assignment->load('program.classroom'),
            'subs'       => $subs,
        ]);
    }

    public function submissions(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $submissions = $assignment->submissions()
            ->with(['student'])
            ->when($request->filled('student_name'), function (Builder $q) use ($request) {
                $name = trim($request->student_name);
                $q->whereHas('student', fn(Builder $s)=>$s->where('name','like',"%{$name}%"));
            })
            ->when($request->filled('status'), function (Builder $q) use ($request) {
                if ($request->status === 'graded')   $q->whereNotNull('grade');
                if ($request->status === 'submitted')$q->whereNull('grade');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('teacher.assignments.submissions', [
            'assignment'  => $assignment->load('program.classroom'),
            'submissions' => $submissions,
        ]);
    }

    public function showSubmission(Assignment $assignment, $submissionId)
    {
        $this->authorizeView($assignment);

        $submission = $assignment->submissions()
            ->with(['student','answers','answers.question.options'])
            ->findOrFail($submissionId);

        return view('teacher.assignments.show_submission', [
            'assignment' => $assignment->load('program'),
            'submission' => $submission,
        ]);
    }

    public function grade(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $data = $request->validate([
            'submission_id' => ['required','integer'],
            'grade'         => ['required','numeric','min:0','max:100'],
        ]);

        $submission = $assignment->submissions()->findOrFail($data['submission_id']);
        $submission->grade((float) $data['grade']);

        return back()->with('success','Nilai berhasil disimpan.');
    }

    /** Izinkan siswa upload ulang jawaban kertas (override batas 3×) */
    public function allowReupload(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $data = $request->validate([
            'submission_id' => ['required','integer'],
        ]);

        $submission = $assignment->submissions()->findOrFail($data['submission_id']);
        $submission->update([
            'override_upload_limit' => true,
            'answer_upload_count'   => 0, // reset counter
        ]);

        return back()->with('success', 'Siswa diizinkan untuk upload ulang jawaban kertas.');
    }

    /* ===================== NEW: Kelola Audiens ===================== */

    /** Halaman pilih siswa untuk assignment */
    public function audienceEdit(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $labelCol = $this->programLabelColumn();
        $programs = $this->programsForCurrentTeacher()->orderBy($labelCol)->pluck($labelCol,'id');

        $studentsMap = $this->studentsForProgram((int) $assignment->program_id);
        $assignedIds = $this->getAssignedStudentIds($assignment);

        return view('teacher.assignments.audience', [
            'assignment'          => $assignment->load('program.classroom'),
            'programs'            => $programs,
            'studentsMap'         => $studentsMap,
            'assignedStudentIds'  => $assignedIds,
        ]);
    }

    /** Simpan audiens (pivot assignment_user atau kolom JSON assigned_student_ids) */
    public function audienceUpdate(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $ids = collect($request->input('students', []))
            ->filter(fn($v)=>$v !== null && $v !== '')
            ->map(fn($v)=>(int)$v)->unique()->values();

        if (\App\Support\SchemaCache::hasTable('assignment_user')
            && \App\Support\SchemaCache::hasColumn('assignment_user','assignment_id')
            && \App\Support\SchemaCache::hasColumn('assignment_user','user_id')) {

            DB::table('assignment_user')->where('assignment_id', $assignment->id)->delete();

            if ($ids->isNotEmpty()) {
                DB::table('assignment_user')->insert(
                    $ids->map(fn($id)=>[
                        'assignment_id' => $assignment->id,
                        'user_id'       => $id,
                    ])->all()
                );
            }
        } else {
            $asgTable = $assignment->getTable();
            if (\App\Support\SchemaCache::hasColumn($asgTable,'assigned_student_ids')) {
                // simpan sebagai array/json
                $assignment->assigned_student_ids = $ids->all();
                $assignment->save();
            }
        }

        return back()->with('success','Audiens tugas berhasil diperbarui.');
    }

    /* ===================== CRUD lain (ikuti implementasi asli app) ===================== */

    public function create(Request $request)
    {
        $labelCol = $this->programLabelColumn();
        $programs = $this->programsForCurrentTeacher()->orderBy($labelCol)->pluck($labelCol,'id');

        $programId = (int) $request->query('program_id', 0);

        // Load students: if program selected, filter by program; else show all classroom students
        if ($programId > 0 && $this->programsForCurrentTeacher()->where('programs.id', $programId)->exists()) {
            $studentsMap = $this->studentsForProgram($programId);
        } else {
            // Preload all students from teacher's classrooms
            $studentsMap = $this->allStudentsForTeacher();
        }

        return view('teacher.assignments.create', [
            'programOptions' => $programs,
            'studentsMap'    => $studentsMap,
        ]);
    }

    /** Get all students across all classrooms the teacher teaches in. */
    protected function allStudentsForTeacher(): \Illuminate\Support\Collection
    {
        $teacherId = (int) auth()->id();
        $tenantId = auth()->user()?->tenant_id;

        $classroomIds = \App\Models\Classroom::query()
            ->where('tenant_id', $tenantId)
            ->where(function ($q) use ($teacherId) {
                $q->where('homeroom_teacher_id', $teacherId)
                  ->orWhereHas('teachers', fn($qq) => $qq->where('users.id', $teacherId));
            })->pluck('id');

        if ($classroomIds->isEmpty()) return collect();

        return DB::table('classroom_user')
            ->join('users', 'users.id', '=', 'classroom_user.user_id')
            ->whereIn('classroom_user.classroom_id', $classroomIds)
            ->when($tenantId, fn($q) => $q->where('users.tenant_id', $tenantId))
            ->where('users.role', 'student')
            ->orderBy('users.name')
            ->pluck('users.name', 'users.id');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $allowedTypes = array_keys(Assignment::TYPES);

        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'program_id'  => ['required','integer'],
            'types'       => ['required','array','min:1'],
            'types.*'     => [Rule::in($allowedTypes)],
            'due_date'    => ['required','date'],
            'description' => ['nullable','string'],
            'instructions'=> ['nullable','string'],
            'students'    => ['nullable','array'],
            'students.*'  => ['integer','min:1'],
            'is_active'   => ['nullable','boolean'],
        ]);

        $programId = (int) $data['program_id'];
        abort_unless(
            $this->programsForCurrentTeacher()->where('programs.id', $programId)->exists(),
            403,
            'Program tidak valid.'
        );

        $assignmentData = [
            'title'       => $data['title'],
            'program_id'  => $programId,
            'types'       => $data['types'],
            'type'        => $data['types'][0] ?? 'multiple_choice', // backward compat
            'due_date'    => $data['due_date'],
            'description' => $data['description'] ?? $data['instructions'] ?? null,
        ];

        if (\App\Support\SchemaCache::hasColumn('assignments','tenant_id')) {
            $assignmentData['tenant_id'] = $user->tenant_id;
        }
        if (\App\Support\SchemaCache::hasColumn('assignments','teacher_id')) {
            $assignmentData['teacher_id'] = $user->id;
        }
        if (\App\Support\SchemaCache::hasColumn('assignments','is_active') && array_key_exists('is_active', $data)) {
            $assignmentData['is_active'] = (bool) $data['is_active'];
        }

        $ids = collect($data['students'] ?? [])
            ->filter(fn($v)=>$v !== null && $v !== '')
            ->map(fn($v)=>(int)$v)->unique()->values();

        if (\App\Support\SchemaCache::hasColumn('assignments','assign_scope')) {
            $assignmentData['assign_scope'] = $ids->isNotEmpty() ? 'manual' : 'auto';
        }

        $assignment = Assignment::create($assignmentData);

        $this->syncAssignmentStudents($assignment, $ids);

        $ctx = [];
        if ($request->filled('ctx_classroom_id')) $ctx['classroom_id'] = $request->input('ctx_classroom_id');
        if ($request->filled('ctx_student_id'))   $ctx['student_id']   = $request->input('ctx_student_id');
        $ctx['program_id'] = $programId;

        return redirect()
            ->route('teacher.assignments.builder', array_merge(['assignment' => $assignment->id], $ctx))
            ->with('success','Tugas berhasil dibuat. Silakan lanjutkan ke builder soal.');
    }

    public function edit(Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $labelCol = $this->programLabelColumn();
        $programs = $this->programsForCurrentTeacher()->orderBy($labelCol)->pluck($labelCol,'id');
        $students = $this->studentsForProgram((int) $assignment->program_id);
        $assignedStudentIds = $this->getAssignedStudentIds($assignment);

        return view('teacher.assignments.edit', [
            'assignment' => $assignment->load('program'),
            'programs'   => $programs,
            'students'   => $students,
            'assignedStudentIds' => $assignedStudentIds,
        ]);
    }

    public function update(Request $request, Assignment $assignment)
    {
        $this->authorizeView($assignment);

        $allowedTypes = array_keys(Assignment::TYPES);

        $data = $request->validate([
            'title'       => ['required','string','max:255'],
            'program_id'  => ['required','integer'],
            'types'       => ['required','array','min:1'],
            'types.*'     => [Rule::in($allowedTypes)],
            'due_date'    => ['required','date'],
            'description' => ['nullable','string'],
            'students'    => ['nullable','array'],
            'students.*'  => ['integer','min:1'],
            'is_active'   => ['nullable','boolean'],
        ]);

        $programId = (int) $data['program_id'];
        abort_unless(
            $this->programsForCurrentTeacher()->where('programs.id', $programId)->exists(),
            403,
            'Program tidak valid.'
        );

        $assignmentData = [
            'title'       => $data['title'],
            'program_id'  => $programId,
            'types'       => $data['types'],
            'type'        => $data['types'][0] ?? 'multiple_choice', // backward compat
            'due_date'    => $data['due_date'],
            'description' => $data['description'] ?? null,
        ];

        if (\App\Support\SchemaCache::hasColumn('assignments','is_active') && array_key_exists('is_active', $data)) {
            $assignmentData['is_active'] = (bool) $data['is_active'];
        }

        $ids = collect($data['students'] ?? [])
            ->filter(fn($v)=>$v !== null && $v !== '')
            ->map(fn($v)=>(int)$v)->unique()->values();

        if (\App\Support\SchemaCache::hasColumn('assignments','assign_scope')) {
            $assignmentData['assign_scope'] = $ids->isNotEmpty() ? 'manual' : 'auto';
        }

        $assignment->update($assignmentData);

        $this->syncAssignmentStudents($assignment, $ids);

        return back()->with('success','Tugas berhasil diperbarui.');
    }

    public function destroy(Assignment $assignment)
    {
        $this->authorizeView($assignment);
        $assignment->delete();

        return redirect()->route('teacher.assignments.index')->with('success','Tugas dihapus.');
    }

    /* ===================== Auth helper ===================== */

    protected function authorizeView(Assignment $assignment): void
    {
        $teacherId = (int) auth()->id();
        $asgTable  = $assignment->getTable();
        $owned     = false;

        if (\App\Support\SchemaCache::hasColumn($asgTable,'teacher_id') && (int)$assignment->teacher_id === $teacherId) $owned = true;
        if (\App\Support\SchemaCache::hasColumn($asgTable,'created_by') && (int)$assignment->created_by === $teacherId) $owned = true;

        if (!$owned && \App\Support\SchemaCache::hasColumn($asgTable,'program_id') && $assignment->program_id) {
            $pid = (int) $assignment->program_id;

            if (\App\Support\SchemaCache::hasTable('program_user')
                && \App\Support\SchemaCache::hasColumn('program_user','program_id')
                && \App\Support\SchemaCache::hasColumn('program_user','user_id')) {
                $owned = DB::table('program_user')->where('program_id',$pid)->where('user_id',$teacherId)->exists();
            }

            if (!$owned && \App\Support\SchemaCache::hasColumn('programs','teacher_id')) {
                $owned = DB::table('programs')->where('id',$pid)->where('teacher_id',$teacherId)->exists();
            }

            if (!$owned
                && \App\Support\SchemaCache::hasColumn('programs','classroom_id')
                && \App\Support\SchemaCache::hasTable('classroom_user')
                && \App\Support\SchemaCache::hasColumn('classroom_user','classroom_id')
                && \App\Support\SchemaCache::hasColumn('classroom_user','user_id')) {
                $owned = DB::table('programs')
                    ->join('classroom_user','classroom_user.classroom_id','=','programs.classroom_id')
                    ->where('programs.id',$pid)
                    ->where('classroom_user.user_id',$teacherId)
                    ->exists();
            }
        }

        abort_unless($owned, 403, 'Anda tidak berhak mengakses tugas ini.');
    }

    /**
     * Sinkron siswa untuk assignment dengan validasi tenant & program.
     */
    protected function syncAssignmentStudents(Assignment $assignment, \Illuminate\Support\Collection $ids): void
    {
        $allowedIds = collect($this->studentsForProgram((int) $assignment->program_id))
            ->keys()
            ->map(fn($v)=>(int)$v)
            ->values();

        if ($ids->isNotEmpty()) {
            $invalid = $allowedIds->isEmpty() ? $ids : $ids->diff($allowedIds);
            if ($invalid->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'students' => 'Terdapat siswa yang tidak valid untuk program ini.',
                ]);
            }
        }

        if (\App\Support\SchemaCache::hasTable('assignment_user')
            && \App\Support\SchemaCache::hasColumn('assignment_user','assignment_id')
            && \App\Support\SchemaCache::hasColumn('assignment_user','user_id')) {

            DB::table('assignment_user')->where('assignment_id', $assignment->id)->delete();

            if ($ids->isNotEmpty()) {
                DB::table('assignment_user')->insert(
                    $ids->map(fn($id)=>[
                        'assignment_id' => $assignment->id,
                        'user_id'       => $id,
                    ])->all()
                );
            }
        } else {
            $asgTable = $assignment->getTable();
            if (\App\Support\SchemaCache::hasColumn($asgTable,'assigned_student_ids')) {
                $assignment->assigned_student_ids = $ids->all();
                $assignment->save();
            }
        }
    }
}
