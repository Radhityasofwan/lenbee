<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function index()
    {
        $owner   = Auth::user();
        $tenantId = (int) $owner->tenant_id;

        $classrooms = Classroom::query()
            ->where('tenant_id', $tenantId)
            ->with(['homeroomTeacher:id,name,avatar_path'])
            ->withCount('users')
            ->orderByDesc('id')
            ->get();

        return view('owner.classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        $owner = Auth::user();
        $teachers = User::where('tenant_id', $owner->tenant_id)
            ->where('role', 'teacher')
            ->orderBy('name')
            ->get(['id','name','avatar_path']);

        return view('owner.classrooms.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $owner = Auth::user();

        $request->validate([
            'name' => ['required','string','max:255'],
            'homeroom_teacher_id' => ['required','integer','exists:users,id'],
        ]);

        $wali = User::where('id', $request->integer('homeroom_teacher_id'))
            ->where('tenant_id', $owner->tenant_id)
            ->where('role', 'teacher')
            ->firstOrFail();

        $classroom = Classroom::create([
            'tenant_id'           => $owner->tenant_id,
            'name'                => $request->string('name'),
            'homeroom_teacher_id' => $wali->id,
        ]);

        return redirect()->route('owner.classrooms.index')
            ->with('success', "Kelas '{$classroom->name}' berhasil dibuat.");
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $owner = Auth::user();
        $teachers = User::where('tenant_id', $owner->tenant_id)
            ->where('role', 'teacher')
            ->orderBy('name')
            ->get(['id','name','avatar_path']);

        $members = $classroom->users()->orderBy('name')->paginate(10);

        return view('owner.classrooms.edit', compact('classroom','teachers','members'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $request->validate([
            'name' => ['required','string','max:255'],
            'homeroom_teacher_id' => ['nullable','integer','exists:users,id'],
        ]);

        $data = ['name' => $request->string('name')];

        if ($request->filled('homeroom_teacher_id')) {
            $owner = Auth::user();
            $wali = User::where('id', $request->integer('homeroom_teacher_id'))
                ->where('tenant_id', $owner->tenant_id)
                ->where('role', 'teacher')
                ->firstOrFail();
            $data['homeroom_teacher_id'] = $wali->id;
        }

        $classroom->update($data);

        return redirect()->route('owner.classrooms.index')
            ->with('success', "Kelas '{$classroom->name}' berhasil diperbarui.");
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', $classroom);

        $name = $classroom->name;
        $classroom->delete();

        return redirect()->route('owner.classrooms.index')
            ->with('success', "Kelas '{$name}' berhasil dihapus.");
    }

    public function addMember(Request $request, Classroom $classroom)
    {
        $this->authorize('manageMembers', $classroom);

        $request->validate([
            'user_id' => ['required','integer','exists:users,id'],
        ]);

        $user = User::where('id', $request->integer('user_id'))
            ->where('tenant_id', $classroom->tenant_id)->firstOrFail();

        $classroom->users()->syncWithoutDetaching([$user->id]);

        return back()->with('success', "Anggota '{$user->name}' ditambahkan ke kelas.");
    }

    public function removeMember(Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers', $classroom);

        abort_unless((int)$user->tenant_id === (int)$classroom->tenant_id, 403);

        $classroom->users()->detach($user->id);

        return back()->with('success', "Anggota '{$user->name}' dihapus dari kelas.");
    }
}
