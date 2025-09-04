<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $q       = (string) $request->get('q', '');
        $status  = (string) $request->get('status', 'all');

        $query = User::where('tenant_id', $tenantId)->where('role', 'student');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name','like',"%{$q}%")
                  ->orWhere('email','like',"%{$q}%");
            });
        }
        if ($status === 'active')   $query->where('is_active', 1);
        if ($status === 'inactive') $query->where('is_active', 0);

        $students = $query->latest()->paginate(15)->withQueryString();

        return view('owner.students.index', compact('students','q','status'));
    }

    public function create()
    {
        return view('owner.students.create');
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
            'role'      => 'student',
            'is_active' => 1,
        ]);

        return redirect()->route('owner.students.index')->with('success','Siswa ditambahkan.');
    }

    public function edit($id)
    {
        $student = $this->byTenant()->where('role','student')->findOrFail($id);
        return view('owner.students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = $this->byTenant()->where('role','student')->findOrFail($id);

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($student->id)],
            'password' => ['nullable','string','min:8'],
            'is_active'=> ['required','boolean'],
        ]);

        $student->name      = $data['name'];
        $student->email     = $data['email'];
        if (!empty($data['password'])) $student->password = Hash::make($data['password']);
        $student->is_active = (int) $data['is_active'];
        $student->save();

        return redirect()->route('owner.students.index')->with('success','Siswa diperbarui.');
    }

    public function destroy($id)
    {
        $student = $this->byTenant()->where('role','student')->findOrFail($id);
        $student->delete();

        return back()->with('success','Siswa dihapus.');
    }

    public function toggleStatus($student)
    {
        $student = $this->byTenant()->where('role','student')->findOrFail($student);
        $student->is_active = ! $student->is_active;
        $student->save();

        return back()->with('success', 'Status siswa diubah.');
    }

    private function byTenant()
    {
        return User::where('tenant_id', Auth::user()->tenant_id);
    }
}
