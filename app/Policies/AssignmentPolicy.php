<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AssignmentPolicy
{
    use HandlesAuthorization;

    /**
     * Helper: apakah user seorang admin (opsional, jika kamu punya kolom/role seperti ini).
     * Sesuaikan jika berbeda, atau kembalikan selalu false jika tidak ada konsep admin.
     */
    protected function isAdmin(User $user): bool
    {
        return method_exists($user, 'isAdmin')
            ? (bool) $user->isAdmin()
            : (isset($user->role) && $user->role === 'admin');
    }

    /** Helper: apakah user seorang guru? */
    protected function isTeacher(User $user): bool
    {
        return method_exists($user, 'isTeacher')
            ? (bool) $user->isTeacher()
            : (isset($user->role) && $user->role === 'teacher');
    }

    /** Helper: apakah user seorang siswa? */
    protected function isStudent(User $user): bool
    {
        return method_exists($user, 'isStudent')
            ? (bool) $user->isStudent()
            : (isset($user->role) && $user->role === 'student');
    }

    /** Helper: tenant sama jika kolom tenant_id ada. */
    protected function sameTenant(?int $aTenantId, ?int $bTenantId): bool
    {
        return is_null($aTenantId) || is_null($bTenantId) ? true : ($aTenantId === $bTenantId);
    }

    /** Owner guru dari assignment (atau admin). */
    protected function isOwnerOrAdmin(User $user, Assignment $assignment): bool
    {
        if ($this->isAdmin($user)) return true;

        return $this->isTeacher($user)
            && (!\App\Support\SchemaCache::hasColumn('assignments', 'tenant_id') || $assignment->tenant_id === $user->tenant_id)
            && (int) $assignment->teacher_id === (int) $user->id;
    }

    /**
     * Cek apakah siswa boleh mengakses (lihat/kerjakan/submit) assignment
     * berdasarkan assign_scope:
     * - manual : harus ada di pivot assignment_user.
     * - auto   : anggota classroom dari program assignment; jika ada level
     *            efektif (assignment.level || program.level), maka level siswa
     *            (di pivot classroom_user.level) harus cocok/nullable.
     */
    protected function studentMatchesAudience(User $student, Assignment $assignment): bool
    {
        // Syarat dasar
        if (!$this->isStudent($student)) return false;
        if (\App\Support\SchemaCache::hasColumn('assignments', 'tenant_id') && $assignment->tenant_id !== $student->tenant_id) {
            return false;
        }

        $scope = $assignment->assign_scope ?? 'auto';

        if ($scope === 'manual') {
            // Whitelist via pivot assignment_user
            return $assignment->students()
                ->where('users.id', $student->id)
                ->exists();
        }

        // AUTO
        $program = $assignment->program;
        if (!$program) return false;

        // Asumsi Program menyimpan classroom_id (sesuai relasi Classroom::programs())
        $classroomId = $program->classroom_id ?? null;
        if (!$classroomId) return false;

        $q = DB::table('classroom_user')
            ->where('classroom_id', $classroomId)
            ->where('user_id', $student->id);

        // Filter level jika ada effective_level
        $effectiveLevel = $assignment->effective_level; // accessor yang sudah ada pada model kamu
        if ($effectiveLevel && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $q->where(function ($qq) use ($effectiveLevel) {
                $qq->whereNull('level')
                   ->orWhere('level', strtolower((string) $effectiveLevel));
            });
        }

        return $q->exists();
    }

    /* ===================== Abilities untuk SISWA ===================== */

    /** Boleh melihat detail assignment (halaman instruksi/soal)? */
    public function view(User $user, Assignment $assignment): bool
    {
        if ($this->isAdmin($user)) return true;

        // Guru pemilik boleh melihat
        if ($this->isOwnerOrAdmin($user, $assignment)) return true;

        // Siswa: harus match audiens
        return $this->studentMatchesAudience($user, $assignment);
    }

    /** Boleh mulai/mengerjakan (work on) assignment? */
    public function workOn(User $user, Assignment $assignment): bool
    {
        if ($this->isAdmin($user)) return true;

        // Guru pemilik boleh "melihat" namun tidak "mengerjakan" sebagai siswa.
        // Jika ingin izinkan preview, kamu bisa return true di sini untuk guru pemilik.
        if ($this->isOwnerOrAdmin($user, $assignment)) {
            return true; // preview pengerjaan oleh guru (opsional). Set ke false jika tidak ingin.
        }

        return $this->studentMatchesAudience($user, $assignment);
    }

    /** Boleh submit jawaban? (umumnya sama dengan workOn) */
    public function submit(User $user, Assignment $assignment): bool
    {
        if ($this->isAdmin($user)) return true;

        if ($this->isOwnerOrAdmin($user, $assignment)) {
            return true; // izinkan guru melakukan aksi administrasi atas submission (opsional).
        }

        return $this->studentMatchesAudience($user, $assignment);
    }

    /* ===================== Abilities untuk GURU ===================== */

    /** Boleh membuat assignment baru? (harus guru atau admin) */
    public function create(User $user): bool
    {
        return $this->isAdmin($user) || $this->isTeacher($user);
    }

    /** Boleh mengubah assignment? (owner atau admin) */
    public function update(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    /** Boleh menghapus assignment? (owner atau admin) */
    public function delete(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    /** Boleh mengelola soal (builder: tambah/ubah/hapus/reorder)? */
    public function manageQuestions(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    /** Boleh autograde semua submission pada assignment ini? */
    public function autograde(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    /** Boleh kelola audiens (ubah assign_scope, sync manual)? */
    public function manageAudience(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    /** Export/Import (Excel/Word/PDF/Template) — hak milik guru atau admin. */
    public function export(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }

    public function import(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrAdmin($user, $assignment);
    }
}
