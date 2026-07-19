<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    /**
     * Daftar kelas global (filter: tenant & q)
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Classroom::class);

        $q        = trim((string) $request->get('q', ''));
        $tenantId = $request->integer('tenant_id') ?: null;

        $query = Classroom::query()
            ->with(['tenant:id,name', 'homeroomTeacher:id,name,avatar_path'])
            ->withCount('users')
            ->latest('id');

        if ($tenantId) $query->where('tenant_id', $tenantId);
        if ($q !== '') $query->where('name', 'like', "%{$q}%");

        $classrooms = $query->paginate(20)->withQueryString();
        $tenants    = Tenant::orderBy('name')->get(['id', 'name']);

        return view('admin.classrooms.index', compact('classrooms', 'tenants', 'tenantId', 'q'));
    }

    /**
     * Form create:
     * - Admin memilih tenant.
     * - Wali kelas otomatis = admin & tidak bisa diubah.
     * - Opsional: pilih siswa (list hanya muncul setelah tenant dipilih).
     */
    public function create(Request $request)
    {
        $this->authorize('create', Classroom::class);

        $tenants   = Tenant::orderBy('name')->get(['id','name']);
        $tenantId  = $request->integer('tenant_id') ?: null;

        $students = collect();
        if ($tenantId) {
            $students = User::query()
                ->where('tenant_id', $tenantId)
                ->where('role', 'student')
                ->orderBy('name')
                ->get(['id','name','email','avatar_path']);
        }

        return view('admin.classrooms.create', compact('tenants', 'tenantId', 'students'));
    }

    /**
     * Simpan kelas:
     * - homeroom_teacher_id = Auth::id()
     * - validasi members agar satu tenant dengan tenant_id yang dipilih
     */
    public function store(Request $request)
    {
        $this->authorize('create', Classroom::class);

        $data = $request->validate([
            'name'       => ['required','string','max:255'],
            'tenant_id'  => ['required','integer','exists:tenants,id'],
            'members'    => ['nullable','array'],
            'members.*'  => ['integer','min:1','exists:users,id'],
        ]);

        $classroom = Classroom::create([
            'tenant_id'           => $data['tenant_id'],
            'name'                => $data['name'],
            'homeroom_teacher_id' => Auth::id(), // dikunci ke admin
        ]);

        // Sinkronisasi anggota (hanya yang satu-tenant)
        if (!empty($data['members'])) {
            $validIds = User::whereIn('id', $data['members'])
                ->where('tenant_id', $data['tenant_id'])
                ->pluck('id')->all();
            $classroom->users()->sync($validIds);
        }

        return to_route('admin.classrooms.index')
            ->with('success', "Classroom '{$classroom->name}' berhasil dibuat.");
    }

    /**
     * Edit:
     * - Admin boleh ubah nama & tenant.
     * - Wali kelas TIDAK bisa diubah.
     * - Opsional: kelola siswa (list dari tenant kelas saat ini).
     */
    public function edit(Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $tenants  = Tenant::orderBy('name')->get(['id','name']);
        $students = User::query()
            ->where('tenant_id', $classroom->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')
            ->get(['id','name','email','avatar_path']);

        $selectedIds = $classroom->users()->pluck('users.id')->all();

        return view('admin.classrooms.edit', compact('classroom','tenants','students','selectedIds'));
    }

    /**
     * Update:
     * - Jika tenant berubah, hanya izinkan anggota dari tenant baru.
     * - Wali kelas tetap (admin pembuat sebelumnya).
     */
    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $data = $request->validate([
            'name'       => ['required','string','max:255'],
            'tenant_id'  => ['required','integer','exists:tenants,id'],
            'members'    => ['nullable','array'],
            'members.*'  => ['integer','min:1','exists:users,id'],
        ]);

        $tenantChanged = ((int)$classroom->tenant_id !== (int)$data['tenant_id']);

        $classroom->update([
            'name'      => $data['name'],
            'tenant_id' => $data['tenant_id'],
        ]);

        $memberIds = $data['members'] ?? [];
        // Filter anggota agar sesuai tenant saat ini
        $validIds = User::whereIn('id', $memberIds)
            ->where('tenant_id', $classroom->tenant_id)
            ->pluck('id')->all();

        // Jika tenant berubah dan tidak ada members dikirim, kosongkan anggota.
        if ($tenantChanged && empty($memberIds)) {
            $classroom->users()->sync([]);
        } else {
            $classroom->users()->sync($validIds);
        }

        return to_route('admin.classrooms.index')
            ->with('success', "Classroom '{$classroom->name}' berhasil diperbarui.");
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete', $classroom);

        $name = $classroom->name;
        $classroom->delete();

        return to_route('admin.classrooms.index')
            ->with('success', "Classroom '{$name}' berhasil dihapus.");
    }

    // Kompatibilitas tombol lama
    public function addMember(Request $request, Classroom $classroom)
    {
        $this->authorize('manageMembers', $classroom);

        $request->validate([
            'user_id' => ['required','integer','exists:users,id'],
        ]);

        $user = User::findOrFail($request->integer('user_id'));

        abort_unless((int)$user->tenant_id === (int)$classroom->tenant_id, 422, 'User bukan dari tenant kelas.');
        $classroom->users()->syncWithoutDetaching([$user->id]);

        return back()->with('success', "Anggota '{$user->name}' ditambahkan.");
    }

    public function removeMember(Classroom $classroom, User $user)
    {
        $this->authorize('manageMembers', $classroom);

        abort_unless((int)$user->tenant_id === (int)$classroom->tenant_id, 403);
        $classroom->users()->detach($user->id);

        return back()->with('success', "Anggota '{$user->name}' dihapus.");
    }
}
