<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $q       = (string) $request->get('q', '');
        $status  = (string) $request->get('status', 'all'); // all|active|inactive
        $classroomId = (int) $request->get('classroom_id', 0);

        $query = User::where('tenant_id', $tenantId)->where('role', 'teacher');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name','like',"%{$q}%")
                  ->orWhere('email','like',"%{$q}%");
            });
        }
        if ($status === 'active')   $query->where('is_active', 1);
        if ($status === 'inactive') $query->where('is_active', 0);
        if ($classroomId > 0) {
            $query->whereHas('classrooms', fn($c) => $c->where('classrooms.id', $classroomId));
        }

        $teachers = $query->latest()->paginate(15)->withQueryString();

        return view('owner.teachers.index', compact('teachers','q','status'));
    }

    public function create()
    {
        return view('owner.teachers.create');
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8'],
        ]);

        User::create([
            'tenant_id' => $tenantId,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'role'      => 'teacher',
            'is_active' => 1,
        ]);

        return redirect()->route('owner.teachers.index')->with('success','Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $teacher = $this->byTenant()->where('role','teacher')->findOrFail($id);
        return view('owner.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = $this->byTenant()->where('role','teacher')->findOrFail($id);

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($teacher->id)],
            'password' => ['nullable','string','min:8'],
            'is_active'=> ['required','boolean'],
        ]);

        $teacher->name      = $data['name'];
        $teacher->email     = $data['email'];
        if (!empty($data['password'])) $teacher->password = Hash::make($data['password']);
        $teacher->is_active = (int) $data['is_active'];
        $teacher->save();

        return redirect()->route('owner.teachers.index')->with('success','Guru diperbarui.');
    }

    public function destroy($id)
    {
        $teacher = $this->byTenant()->where('role','teacher')->findOrFail($id);
        $teacher->delete();

        return back()->with('success','Guru dihapus.');
    }

    public function toggleStatus($teacher)
    {
        $teacher = $this->byTenant()->where('role','teacher')->findOrFail($teacher);
        $teacher->is_active = ! $teacher->is_active;
        $teacher->save();

        return back()->with('success', 'Status guru diubah.');
    }

    private function byTenant()
    {
        return User::where('tenant_id', Auth::user()->tenant_id);
    }
}
