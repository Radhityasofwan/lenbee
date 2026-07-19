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
    /**
     * List program milik guru.
     * - Mendukung filter q (search) & classroom_id (dari toolbar global).
     * - Selalu batasi ke tenant & pembuat (guru saat ini).
     */
    public function index(Request $request)
    {
        $user        = Auth::user();
        $q           = trim((string) $request->query('q', ''));
        $classroomId = (int) $request->query('classroom_id', 0);

        $programs = Program::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('user_id', $user->id)
            ->when($q !== '', fn ($qq) => $qq->where('title', 'like', '%'.$q.'%'))
            ->when($classroomId > 0, fn ($qq) => $qq->where('classroom_id', $classroomId))
            ->with('classroom:id,name')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where(function ($q) use ($user) {
                $q->where('homeroom_teacher_id', $user->id)
                  ->orWhereHas('teachers', fn($qq) => $qq->where('users.id', $user->id));
            })
            ->orderBy('name')->get(['id','name']);

        return view('teacher.programs.index', [
            'programs'   => $programs,
            'q'          => $q,
            'classrooms' => $classrooms,
        ]);
    }

    /**
     * Form create.
     * - Prefill classroom_id dari query (toolbar).
     * - Dropdown kelas hanya menampilkan kelas yang benar-benar diajar guru
     *   (wali kelas ATAU terdaftar sebagai teacher di pivot).
     */
    public function create(Request $request)
    {
        $user        = Auth::user();
        $classroomId = (int) $request->query('classroom_id', 0);

        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where(function ($q) use ($user) {
                $q->where('homeroom_teacher_id', $user->id)
                  ->orWhereHas('teachers', fn ($qq) => $qq->where('users.id', $user->id));
            })
            ->orderBy('name')
            ->pluck('name', 'id');

        $levels = ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance'];

        // kirim classromId ke view untuk prefill
        return view('teacher.programs.create', compact('classrooms', 'levels', 'classroomId'));
    }

    /**
     * Simpan program baru.
     * - Validasi classroom_id hanya memastikan EXISTS dalam tenant;
     *   lalu ada guard tambahan memastikan guru memang mengajar kelas itu
     *   (wali kelas atau teachers pivot).
     * - Redirect mempertahankan query konteks.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'difficulty'   => ['nullable', 'string', 'max:50'],
            'cover_art'    => ['nullable', 'string', 'max:255'],
            'is_active'    => ['nullable'],
            'classroom_id' => [
                'nullable',
                'integer',
                Rule::exists('classrooms', 'id')->where(fn ($q) => $q->where('tenant_id', $user->tenant_id)),
            ],
            'level'        => ['nullable', Rule::in(['basic', 'intermediate', 'advance'])],
        ]);

        // Guard akses kelas (jika diisi)
        if (!empty($data['classroom_id'])) {
            $teaches = Classroom::query()
                ->where('tenant_id', $user->tenant_id)
                ->where('id', $data['classroom_id'])
                ->where(function ($q) use ($user) {
                    $q->where('homeroom_teacher_id', $user->id)
                      ->orWhereHas('teachers', fn ($qq) => $qq->where('users.id', $user->id));
                })
                ->exists();

            abort_unless($teaches, 403, 'Anda tidak berhak membuat Program pada kelas ini.');
        }

        Program::create([
            'tenant_id'    => $user->tenant_id,
            'user_id'      => $user->id,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'difficulty'   => $data['difficulty'] ?? null,
            'cover_art'    => $data['cover_art'] ?? null,
            'is_active'    => $request->boolean('is_active'),
            'classroom_id' => $data['classroom_id'] ?? null,
            'level'        => $data['level'] ?? null,
        ]);

        // bawa kembali konteks filter ke index
        return redirect()
            ->route('teacher.programs.index', $request->only(['classroom_id', 'student_id', 'program_id']))
            ->with('success', 'Program berhasil dibuat.');
    }

    /**
     * Form edit.
     * - Hanya program milik guru saat ini (tenant + user_id).
     * - Dropdown kelas sama seperti create().
     */
    public function edit($id)
    {
        $user = Auth::user();

        $program = Program::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $classrooms = Classroom::query()
            ->where('tenant_id', $user->tenant_id)
            ->where(function ($q) use ($user) {
                $q->where('homeroom_teacher_id', $user->id)
                  ->orWhereHas('teachers', fn ($qq) => $qq->where('users.id', $user->id));
            })
            ->orderBy('name')
            ->pluck('name', 'id');

        $levels = ['basic' => 'Basic', 'intermediate' => 'Intermediate', 'advance' => 'Advance'];

        return view('teacher.programs.edit', compact('program', 'classrooms', 'levels'));
    }

    /**
     * Update program.
     * - Validasi + guard akses kelas (jika classroom_id diubah).
     * - Redirect mempertahankan konteks filter.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        $program = Program::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $data = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'difficulty'   => ['nullable', 'string', 'max:50'],
            'cover_art'    => ['nullable', 'string', 'max:255'],
            'is_active'    => ['nullable'],
            'classroom_id' => [
                'nullable',
                'integer',
                Rule::exists('classrooms', 'id')->where(fn ($q) => $q->where('tenant_id', $user->tenant_id)),
            ],
            'level'        => ['nullable', Rule::in(['basic', 'intermediate', 'advance'])],
        ]);

        if (!empty($data['classroom_id'])) {
            $teaches = Classroom::query()
                ->where('tenant_id', $user->tenant_id)
                ->where('id', $data['classroom_id'])
                ->where(function ($q) use ($user) {
                    $q->where('homeroom_teacher_id', $user->id)
                      ->orWhereHas('teachers', fn ($qq) => $qq->where('users.id', $user->id));
                })
                ->exists();

            abort_unless($teaches, 403, 'Anda tidak berhak mengelola Program pada kelas ini.');
        }

        $program->update([
            'title'        => $data['title'],
            'description'  => $data['description'] ?? $program->description,
            'difficulty'   => $data['difficulty'] ?? $program->difficulty,
            'cover_art'    => $data['cover_art'] ?? $program->cover_art,
            'is_active'    => $request->boolean('is_active'),
            'classroom_id' => $data['classroom_id'] ?? $program->classroom_id,
            'level'        => $data['level'] ?? $program->level,
        ]);

        return redirect()
            ->route('teacher.programs.index', $request->only(['classroom_id', 'student_id', 'program_id']))
            ->with('success', 'Program berhasil diperbarui.');
    }

    /**
     * Hapus program milik guru.
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $program = Program::query()
            ->where('tenant_id', $user->tenant_id)
            ->where('user_id', $user->id)
            ->findOrFail($id);

        $program->delete();

        return back()->with('success', 'Program berhasil dihapus.');
    }
}
