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
        $classroomId = (int) $request->get('classroom_id', 0);

        $query = User::where('tenant_id', $tenantId)->where('role', 'student');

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

        $this->normalizeWhatsapp($request);

        $messages = [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex'    => 'Format WhatsApp gunakan 62xxxxxxxxxx (tanpa spasi).',
        ];

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8'],
            'whatsapp' => ['required','string','max:20','regex:/^62[0-9]{8,14}$/'],
        ], $messages);

        User::create([
            'tenant_id' => $tenantId,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'whatsapp'  => $data['whatsapp'],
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

        $this->normalizeWhatsapp($request);

        $messages = [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex'    => 'Format WhatsApp gunakan 62xxxxxxxxxx (tanpa spasi).',
        ];

        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($student->id)],
            'password' => ['nullable','string','min:8'],
            'whatsapp' => ['required','string','max:20','regex:/^62[0-9]{8,14}$/'],
            'is_active'=> ['required','boolean'],
        ], $messages);

        $student->name      = $data['name'];
        $student->email     = $data['email'];
        $student->whatsapp  = $data['whatsapp'];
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

    private function normalizeWhatsapp(Request $request): void
    {
        if ($request->has('whatsapp')) {
            $wa = (string) $request->input('whatsapp', '');
            $wa = preg_replace('/\D+/', '', $wa);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $request->merge(['whatsapp' => $wa]);
        }
    }
}
