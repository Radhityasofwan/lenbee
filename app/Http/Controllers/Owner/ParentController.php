<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $q       = (string) $request->get('q', '');
        $status  = (string) $request->get('status', 'all'); // all|active|inactive
        $classroomId = (int) $request->get('classroom_id', 0);

        $query = User::where('tenant_id', $tenantId)->where('role', 'parent');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($status === 'active') {
            $query->where('is_active', 1);
        }
        if ($status === 'inactive') {
            $query->where('is_active', 0);
        }
        if ($classroomId > 0) {
            // Filter parents based on children enrolled in the specified classroom
            $query->whereHas('children', fn($c) =>
                $c->whereHas('classrooms', fn($cr) => $cr->where('classrooms.id', $classroomId))
            );
        }

        $parents = $query->withCount('children')->latest()->paginate(15)->withQueryString();

        return view('owner.parents.index', compact('parents', 'q', 'status'));
    }

    public function create()
    {
        $students = $this->byTenant()
            ->where('role', 'student')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('owner.parents.create', compact('students'));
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
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8'],
            'whatsapp'  => ['required','string','max:20','regex:/^62[0-9]{8,14}$/'],
            'child_ids' => ['nullable', 'array'],
            'child_ids.*' => [
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'student')
                    ->where('tenant_id', $tenantId),
            ],
        ], $messages);

        $parent = User::create([
            'tenant_id' => $tenantId,
            'name'      => $data['name'],
            'email'     => $data['email'],
            'whatsapp'  => $data['whatsapp'],
            'password'  => Hash::make($data['password']),
            'role'      => 'parent',
            'is_active' => 1,
        ]);

        $childIds = array_values(array_unique(array_map('intval', $data['child_ids'] ?? [])));
        if (!empty($childIds)) {
            User::where('tenant_id', $tenantId)
                ->where('role', 'student')
                ->whereIn('id', $childIds)
                ->update(['parent_id' => $parent->id]);
        }

        return redirect()->route('owner.parents.index')->with('success', 'Orang tua ditambahkan.');
    }

    public function edit($id)
    {
        $parent = $this->byTenant()->where('role', 'parent')->findOrFail($id);
        $students = $this->byTenant()
            ->where('role', 'student')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        $selectedChildren = $parent->children()->pluck('id')->all();

        return view('owner.parents.edit', compact('parent', 'students', 'selectedChildren'));
    }

    public function update(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant_id;
        $parent = $this->byTenant()->where('role', 'parent')->findOrFail($id);

        $this->normalizeWhatsapp($request);

        $messages = [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex'    => 'Format WhatsApp gunakan 62xxxxxxxxxx (tanpa spasi).',
        ];

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($parent->id)],
            'password'  => ['nullable', 'string', 'min:8'],
            'whatsapp'  => ['required','string','max:20','regex:/^62[0-9]{8,14}$/'],
            'is_active' => ['required', 'boolean'],
            'child_ids' => ['nullable', 'array'],
            'child_ids.*' => [
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'student')
                    ->where('tenant_id', $tenantId),
            ],
        ], $messages);

        $parent->name = $data['name'];
        $parent->email = $data['email'];
        $parent->whatsapp = $data['whatsapp'];
        if (!empty($data['password'])) {
            $parent->password = Hash::make($data['password']);
        }
        $parent->is_active = (int) $data['is_active'];
        $parent->save();

        $childIds = array_values(array_unique(array_map('intval', $data['child_ids'] ?? [])));

        User::where('tenant_id', $tenantId)
            ->where('role', 'student')
            ->where('parent_id', $parent->id)
            ->when(!empty($childIds), fn($q) => $q->whereNotIn('id', $childIds))
            ->update(['parent_id' => null]);

        if (!empty($childIds)) {
            User::where('tenant_id', $tenantId)
                ->where('role', 'student')
                ->whereIn('id', $childIds)
                ->update(['parent_id' => $parent->id]);
        }

        return redirect()->route('owner.parents.index')->with('success', 'Orang tua diperbarui.');
    }

    public function destroy($id)
    {
        $parent = $this->byTenant()->where('role', 'parent')->findOrFail($id);

        User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role', 'student')
            ->where('parent_id', $parent->id)
            ->update(['parent_id' => null]);

        $parent->delete();

        return back()->with('success', 'Orang tua dihapus.');
    }

    public function toggleStatus($parent)
    {
        $parent = $this->byTenant()->where('role', 'parent')->findOrFail($parent);
        $parent->is_active = ! $parent->is_active;
        $parent->save();

        return back()->with('success', 'Status orang tua diubah.');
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
