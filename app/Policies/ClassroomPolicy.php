<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassroomPolicy
{
    use HandlesAuthorization;

    /**
     * Bypass penuh untuk System Admin.
     * Mengembalikan TRUE => semua ability diizinkan.
     */
    public function before(User $user, string $ability)
    {
        $role = $this->roleStr($user);
        if (in_array($role, ['system_admin', 'sysadmin', 'superadmin'], true)) {
            return true;
        }
        return null; // lanjut ke rule spesifik
    }

    /* -------------------- Helpers -------------------- */

    /** Konversi role apapun (string / Enum) menjadi lowercase string. */
    private function roleStr(User $user): string
    {
        $r = $user->role;

        if ($r instanceof \BackedEnum) {
            return strtolower((string) $r->value);
        }
        if ($r instanceof \UnitEnum) {
            return strtolower($r->name);
        }
        return strtolower((string) $r);
    }

    private function sameTenant(User $user, Classroom $classroom): bool
    {
        return (int) $user->tenant_id === (int) $classroom->tenant_id;
    }

    private function isOwner(User $user, Classroom $classroom): bool
    {
        return in_array($this->roleStr($user), ['owner', 'admin'], true)
            && $this->sameTenant($user, $classroom);
    }

    private function isHomeroom(User $user, Classroom $classroom): bool
    {
        return $this->roleStr($user) === 'teacher'
            && $this->sameTenant($user, $classroom)
            && (int) $classroom->homeroom_teacher_id === (int) $user->id;
    }

    /** Guru pendamping / siswa yang terdaftar pada kelas (membership). */
    private function isMember(User $user, Classroom $classroom): bool
    {
        if (!$this->sameTenant($user, $classroom)) return false;

        return $classroom->users()
            ->where('users.id', $user->id)
            ->exists();
    }

    /* -------------------- Abilities -------------------- */

    /** Daftar kelas (index). Owner/Teacher/Student boleh melihat daftar kelasnya. */
    public function viewAny(User $user): bool
    {
        return in_array($this->roleStr($user), ['owner', 'admin', 'teacher', 'student'], true);
    }

    /** Lihat satu kelas. Termasuk siswa/pendamping yang menjadi anggota kelas. */
    public function view(User $user, Classroom $classroom): bool
    {
        if (!$this->sameTenant($user, $classroom)) return false;

        if ($this->isOwner($user, $classroom)) return true;
        if ($this->isHomeroom($user, $classroom)) return true;

        // anggota kelas (siswa atau guru pendamping)
        return $this->isMember($user, $classroom);
    }

    /** Buat kelas: hanya Owner & Teacher. */
    public function create(User $user): bool
    {
        return in_array($this->roleStr($user), ['owner', 'admin', 'teacher'], true);
    }

    /** Ubah kelas: Owner & wali kelas. */
    public function update(User $user, Classroom $classroom): bool
    {
        if (!$this->sameTenant($user, $classroom)) return false;

        return $this->isOwner($user, $classroom) || $this->isHomeroom($user, $classroom);
    }

    /** Hapus kelas: sama seperti update. */
    public function delete(User $user, Classroom $classroom): bool
    {
        return $this->update($user, $classroom);
    }

    /** Kelola anggota: sama seperti update (Owner & wali kelas). */
    public function manageMembers(User $user, Classroom $classroom): bool
    {
        return $this->update($user, $classroom);
    }
}
