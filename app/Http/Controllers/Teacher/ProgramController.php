<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $q    = trim((string) $request->get('q', ''));

        $programs = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->when($q !== '', fn($query) => $query->where('title','like',"%{$q}%"))
            ->with('classroom:id,name')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('teacher.programs.index', compact('programs','q'));
    }

    public function create()
    {
        $user = Auth::user();

        // hanya classroom milik guru ini
        $classrooms = Classroom::where('tenant_id',$user->tenant_id)
            ->where('homeroom_teacher_id',$user->id)
            ->pluck('name','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.programs.create', compact('classrooms','levels'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title'       => ['nullable','string','max:255'],
            'name'        => ['nullable','string','max:255'], // alias
            'description' => ['nullable','string'],
            'difficulty'  => ['nullable','string','max:50'],
            'cover_art'   => ['nullable','string','max:255'],
            'is_active'   => ['nullable'],
            'classroom_id'=> ['nullable','integer', Rule::exists('classrooms','id')
                                ->where('tenant_id',$user->tenant_id)
                                ->where('homeroom_teacher_id',$user->id)],
            'level'       => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        Program::create([
            'tenant_id'    => $user->tenant_id,
            'user_id'      => $user->id,
            'title'        => $data['title'] ?? $data['name'] ?? '(Untitled Program)',
            'description'  => $data['description'] ?? null,
            'difficulty'   => $data['difficulty']  ?? null,
            'cover_art'    => $data['cover_art']   ?? null,
            'is_active'    => $request->boolean('is_active'),
            'classroom_id' => $data['classroom_id'] ?? null,
            'level'        => $data['level'] ?? null,
        ]);

        return redirect()->route('teacher.programs.index')
            ->with('success','Program berhasil dibuat.');
    }

    public function edit($id)
    {
        $user = Auth::user();

        $program = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->findOrFail($id);

        $classrooms = Classroom::where('tenant_id',$user->tenant_id)
            ->where('homeroom_teacher_id',$user->id)
            ->pluck('name','id');

        $levels = ['basic'=>'Basic','intermediate'=>'Intermediate','advance'=>'Advance'];

        return view('teacher.programs.edit', compact('program','classrooms','levels'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $program = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'title'       => ['nullable','string','max:255'],
            'name'        => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'difficulty'  => ['nullable','string','max:50'],
            'cover_art'   => ['nullable','string','max:255'],
            'is_active'   => ['nullable'],
            'classroom_id'=> ['nullable','integer', Rule::exists('classrooms','id')
                                ->where('tenant_id',$user->tenant_id)
                                ->where('homeroom_teacher_id',$user->id)],
            'level'       => ['nullable', Rule::in(['basic','intermediate','advance'])],
        ]);

        $program->update([
            'title'        => $data['title'] ?? $data['name'] ?? $program->title,
            'description'  => $data['description'] ?? $program->description,
            'difficulty'   => $data['difficulty']  ?? $program->difficulty,
            'cover_art'    => $data['cover_art']   ?? $program->cover_art,
            'is_active'    => $request->boolean('is_active'),
            'classroom_id' => $data['classroom_id'] ?? $program->classroom_id,
            'level'        => $data['level'] ?? $program->level,
        ]);

        return redirect()->route('teacher.programs.index')
            ->with('success','Program berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $program = Program::forTenant($user->tenant_id)
            ->createdBy($user->id)
            ->findOrFail($id);

        $program->delete();

        return back()->with('success','Program berhasil dihapus.');
    }
}
