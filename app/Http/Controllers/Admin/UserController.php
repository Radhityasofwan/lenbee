<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tenant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Enums\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = (string) $request->get('q', '');
        $role = (string) $request->get('role', '');
        $tenantId = $request->get('tenant_id');
        $status = (string) $request->get('status', '');
        $sort = (string) $request->get('sort', 'created_at');
        $dir = strtolower((string) $request->get('dir', 'desc'));
        $dir = in_array($dir, ['asc', 'desc'], true) ? $dir : 'desc';
        $classroomId = (int) $request->get('classroom_id', 0);

        $query = User::query()
            ->with('tenant')
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($role !== '', fn($w) => $w->where('role', $role))
            ->when($tenantId !== null && $tenantId !== '', fn($w) => $w->where('tenant_id', (int) $tenantId))
            ->when($status !== '', function ($w) use ($status) {
                if ($status === 'active') $w->where('is_active', true);
                if ($status === 'inactive') $w->where('is_active', false);
            })
            ->when($classroomId > 0, fn($w) =>
                $w->whereHas('classrooms', fn($c) => $c->where('classrooms.id', $classroomId))
            );

        $totalUsers = (clone $query)->count();
        $activeUsers = (clone $query)->where('is_active', true)->count();

        $usersQuery = (clone $query);
        if ($sort === 'role') {
            $usersQuery->orderBy('role', $dir);
        } elseif ($sort === 'status') {
            $usersQuery->orderBy('is_active', $dir);
        } elseif ($sort === 'tenant') {
            $usersQuery->orderBy(
                Tenant::select('name')->whereColumn('tenants.id', 'users.tenant_id'),
                $dir
            );
        } else {
            $usersQuery->orderBy('created_at', $dir);
        }

        $users = $usersQuery
            ->paginate(10)
            ->withQueryString();

        $roles = collect(Role::cases())->map(fn($r) => $r->value)->all();
        $tenants = Tenant::orderBy('name')->get(['id','name']);

        return view('admin.users.index', compact(
            'users',
            'q',
            'role',
            'tenantId',
            'status',
            'sort',
            'dir',
            'roles',
            'tenants',
            'totalUsers',
            'activeUsers'
        ));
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

    /**
     * Impersonate user untuk troubleshooting.
     */
    public function impersonate(Request $request, User $user)
    {
        $this->authorize('impersonate', $user);

        if (session()->has('impersonator_id')) {
            return back()->withErrors(['impersonate' => 'Anda sudah dalam mode impersonasi.']);
        }

        $admin = auth()->user();
        if (!$admin instanceof User) {
            return back()->withErrors(['impersonate' => 'Gagal memulai impersonasi.']);
        }

        session([
            'impersonator_id' => $admin->id,
            'impersonator_name' => $admin->name,
            'impersonator_tenant_id' => $admin->tenant_id,
            'impersonator_tenant_name' => $admin->tenant?->name,
            'impersonated_user_id' => $user->id,
            'impersonated_tenant_id' => $user->tenant_id,
            'impersonated_tenant_name' => $user->tenant?->name,
            'impersonator_return' => url()->previous(),
        ]);

        ActivityLog::logActivity(
            'impersonate_start',
            $admin,
            $user->tenant,
            [
                'target_user_id' => $user->id,
                'target_user_email' => $user->email,
                'target_role' => $user->role?->value ?? (string) $user->role,
                'target_tenant_id' => $user->tenant_id,
                'target_tenant_name' => $user->tenant?->name,
                'impersonator_tenant_id' => $admin->tenant_id,
                'impersonator_tenant_name' => $admin->tenant?->name,
            ]
        );

        // Pastikan sesi berganti ke user target (hindari role tetap system_admin)
        Auth::guard('web')->logout();
        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        // Fallback jika login belum berpindah
        if ((int) Auth::id() !== (int) $user->id) {
            Auth::guard('web')->loginUsingId($user->id, true);
            $request->session()->regenerate();
        }

        if ((int) Auth::id() !== (int) $user->id) {
            return back()->withErrors(['impersonate' => 'Gagal memulai impersonasi. Silakan coba lagi.']);
        }

        return redirect($user->getDashboardRoute())
            ->with('success', "Anda login sebagai {$user->name}.");
    }

    /**
     * Bulk action untuk user (aktif/nonaktif/hapus).
     */
    public function bulk(Request $request)
    {
        $validated = $request->validate([
            'action'   => ['required', Rule::in(['activate', 'deactivate', 'delete'])],
            'ids'      => ['required', 'array'],
            'ids.*'    => ['integer', 'exists:users,id'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $selfId = (int) auth()->id();
        $skippedSelf = false;

        if (in_array($selfId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$selfId]));
            $skippedSelf = true;
        }

        if (empty($ids)) {
            return back()->withErrors(['bulk' => 'Tidak ada pengguna valid untuk diproses.']);
        }

        $count = 0;
        if ($validated['action'] === 'activate') {
            $count = User::whereIn('id', $ids)->update(['is_active' => true]);
        } elseif ($validated['action'] === 'deactivate') {
            $count = User::whereIn('id', $ids)->update(['is_active' => false]);
        } else {
            $count = User::whereIn('id', $ids)->delete();
        }

        $label = match ($validated['action']) {
            'activate'   => 'diaktifkan',
            'deactivate' => 'dinonaktifkan',
            default      => 'dihapus',
        };

        $extra = $skippedSelf ? ' (akun Anda tidak ikut diproses)' : '';
        return back()->with('success', "{$count} pengguna {$label}.{$extra}");
    }
}
