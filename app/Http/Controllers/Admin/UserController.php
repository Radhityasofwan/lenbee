<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Enums\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = (string) $request->get('q', '');

        $users = User::query()
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        $tenants = Tenant::orderBy('name')->get(['id','name']);
        $roles   = collect(Role::cases())->map(fn($r) => $r->value)->all();

        return view('admin.users.create', compact('tenants', 'roles'));
    }

    public function store(Request $request)
    {
        $roles = collect(Role::cases())->map(fn($r) => $r->value)->all();

        $validated = $request->validate([
            'name'       => ['required','string','max:100'],
            'email'      => ['required','email','max:255','unique:users,email'],
            'password'   => ['required','string','min:6','confirmed'],
            'role'       => ['required', Rule::in($roles)],
            'tenant_id'  => ['nullable','integer','exists:tenants,id'],
            'is_active'  => ['required','boolean'],
            'verified'   => ['nullable','boolean'], // opsi verifikasi email langsung
        ]);

        // Wajib tenant untuk role non-system_admin
        if ($validated['role'] !== Role::SYSTEM_ADMIN->value) {
            $request->validate([
                'tenant_id' => ['required','integer','exists:tenants,id'],
            ]);
        }

        $user = new User();
        $user->name     = $validated['name'];
        $user->email    = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role     = Role::from($validated['role']);
        $user->tenant_id= $validated['role'] === Role::SYSTEM_ADMIN->value ? null : $validated['tenant_id'];
        $user->is_active= (bool) $validated['is_active'];
        $user->email_verified_at = $request->boolean('verified') ? now() : null;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $tenants = Tenant::orderBy('name')->get(['id','name']);
        $roles   = collect(Role::cases())->map(fn($r) => $r->value)->all();

        return view('admin.users.edit', compact('user', 'tenants', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $roles = collect(Role::cases())->map(fn($r) => $r->value)->all();

        $validated = $request->validate([
            'name'       => ['required','string','max:100'],
            'email'      => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'password'   => ['nullable','string','min:6','confirmed'],
            'role'       => ['required', Rule::in($roles)],
            'tenant_id'  => ['nullable','integer','exists:tenants,id'],
            'is_active'  => ['required','boolean'],
            'verified'   => ['nullable','boolean'],
        ]);

        // Guard: cegah self-demote dari system_admin ke role lain tanpa sadar
        if ($user->id === auth()->id() && $validated['role'] !== Role::SYSTEM_ADMIN->value) {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun Anda sendiri.']);
        }

        if ($validated['role'] !== Role::SYSTEM_ADMIN->value) {
            $request->validate([
                'tenant_id' => ['required','integer','exists:tenants,id'],
            ]);
        }

        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role      = Role::from($validated['role']);
        $user->tenant_id = $validated['role'] === Role::SYSTEM_ADMIN->value ? null : $validated['tenant_id'];
        $user->is_active = (bool) $validated['is_active'];
        $user->email_verified_at = $request->boolean('verified') ? ($user->email_verified_at ?? now()) : null;

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Gunakan policy agar aman: tidak bisa hapus diri sendiri / admin lain bila policy melarang
        $this->authorize('delete', $user);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Toggle aktif/nonaktif user.
     */
    public function toggleStatus(User $user)
    {
        // Cegah toggle diri sendiri agar tidak mengunci akun
        if ($user->id === auth()->id()) {
            return back()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->is_active = ! (bool) $user->is_active;
        $user->save();

        $msg = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Pengguna {$msg}.");
    }
}
