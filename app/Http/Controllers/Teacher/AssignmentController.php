<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $q    = trim((string) $request->get('q',''));
        $pid  = (int) $request->get('program_id',0);

        $assignments = Assignment::with('program:id,title,classroom_id,level')
            ->where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->when($q !== '', fn($qq) => $qq->where('title','like',"%{$q}%"))
            ->when($pid > 0, fn($qq) => $qq->where('program_id',$pid))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        return view('teacher.assignments.index', compact('assignments','programs','q','pid'));
    }

    public function create()
    {
        $user = Auth::user();

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.assignments.create', compact('programs','levels'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'program_id'  => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'type'        => ['required', Rule::in(array_keys(Assignment::TYPES))],
            'due_date'    => ['nullable','date'],
            'level'       => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        Assignment::create([
            'tenant_id'   => $user->tenant_id,
            'teacher_id'  => $user->id,
            'program_id'  => $data['program_id'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'type'        => $data['type'],
            'due_date'    => $data['due_date'] ?? null,
            'level'       => $data['level'] ?? null,
        ]);

        return redirect()->route('teacher.assignments.index')
            ->with('success','Tugas berhasil dibuat.');
    }

    public function edit($id)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->with('program:id,title')
            ->findOrFail($id);

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->orderBy('title')
            ->pluck('title','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.assignments.edit', compact('assignment','programs','levels'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'program_id'  => ['required','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'type'        => ['required', Rule::in(array_keys(Assignment::TYPES))],
            'due_date'    => ['nullable','date'],
            'level'       => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        $assignment->update([
            'program_id'  => $data['program_id'],
            'title'       => $data['title'],
            'description' => $data['description'] ?? $assignment->description,
            'type'        => $data['type'],
            'due_date'    => $data['due_date'] ?? $assignment->due_date,
            'level'       => $data['level'] ?? $assignment->level,
        ]);

        return redirect()->route('teacher.assignments.index')
            ->with('success','Tugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($id);

        $assignment->delete();

        return back()->with('success','Tugas berhasil dihapus.');
    }

    /** Daftar submission tugas tertentu */
    public function submissions($assignmentId)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->with(['submissions.student:id,name,email'])
            ->findOrFail($assignmentId);

        return view('teacher.assignments.submissions', compact('assignment'));
    }

    /** Detail submission */
    public function showSubmission($assignmentId, $submissionId)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($assignmentId);

        $submission = $assignment->submissions()
            ->with('student:id,name,email')
            ->findOrFail($submissionId);

        return view('teacher.assignments.show-submission', compact('assignment','submission'));
    }

    /** Proses penilaian */
    public function grade(Request $request, $assignmentId)
    {
        $user = Auth::user();

        $assignment = Assignment::where('tenant_id',$user->tenant_id)
            ->where('teacher_id',$user->id)
            ->findOrFail($assignmentId);

        $data = $request->validate([
            'submission_id' => ['required','integer'],
            'grade'         => ['required','numeric','min:0','max:100'],
        ]);

        $submission = $assignment->submissions()->findOrFail($data['submission_id']);
        $submission->update([
            'grade'  => $data['grade'],
            'status' => 'graded',
        ]);

        return back()->with('success','Nilai berhasil disimpan.');
    }
}
