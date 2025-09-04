<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassroomPolicy
{
    use HandlesAuthorization;

    /**
     * Bypass untuk System Admin.
     * Mengembalikan true => semua ability di-allow.
     */
    public function before(User $user, string $ability)
    {
        $role = $this->roleStr($user);
        if (in_array($role, ['system_admin', 'sysadmin', 'superadmin', 'admin'], true)) {
            return true;
        }
        return null; // lanjut ke rule spesifik
    }

    /** ---- Helpers ---- */

    /** Konversi role apapun (string / Enum) menjadi lowercase string. */
    private function roleStr(User $user): string
    {
        $r = $user->role;

        // PHP 8.1 native Enum?
        if ($r instanceof \BackedEnum) {
            return strtolower((string) $r->value);
        }
        if ($r instanceof \UnitEnum) {
            return strtolower($r->name);
        }

        // Fallback: string/cast biasa
        return strtolower((string) $r);
    }

    private function sameTenant(User $user, Classroom $classroom): bool
    {
        return (int) $user->tenant_id === (int) $classroom->tenant_id;
    }

    private function isOwner(User $user, Classroom $classroom): bool
    {
        return $this->roleStr($user) === 'owner' && $this->sameTenant($user, $classroom);
    }

    private function isHomeroom(User $user, Classroom $classroom): bool
    {
        return $this->roleStr($user) === 'teacher'
            && $this->sameTenant($user, $classroom)
            && (int) $classroom->homeroom_teacher_id === (int) $user->id;
    }

    /** ---- Abilities ---- */

    public function viewAny(User $user): bool
    {
        return in_array($this->roleStr($user), ['owner', 'teacher'], true);
    }

    public function view(User $user, Classroom $classroom): bool
    {
        return $this->isOwner($user, $classroom) || $this->isHomeroom($user, $classroom);
    }

    public function create(User $user): bool
    {
        return in_array($this->roleStr($user), ['owner', 'teacher'], true);
    }

    public function update(User $user, Classroom $classroom): bool
    {
        return $this->isOwner($user, $classroom) || $this->isHomeroom($user, $classroom);
    }

    public function delete(User $user, Classroom $classroom): bool
    {
        return $this->isOwner($user, $classroom) || $this->isHomeroom($user, $classroom);
    }

    /** Kelola anggota = sama seperti update */
    public function manageMembers(User $user, Classroom $classroom): bool
    {
        return $this->update($user, $classroom);
    }
}
