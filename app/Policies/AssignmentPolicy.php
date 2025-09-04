<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;

class AssignmentPolicy
{
    /**
     * System Admin boleh semuanya.
     */
    public function before(User $user): ?bool
    {
        if ($user->isSystemAdmin()) {
            return true;
        }
        return null;
    }

    /**
     * Lihat daftar assignment (umum untuk peran pengelola).
     */
    public function viewAny(User $user): bool
    {
        return $user->isOwner() || $user->isTeacher();
    }

    /**
     * Lihat detail assignment.
     * - Owner/creator: boleh.
     * - Siswa: hanya jika ditugaskan.
     */
    public function view(User $user, Assignment $assignment): bool
    {
        if ($this->isOwnerOrCreator($user, $assignment)) {
            return true;
        }

        if ($user->isStudent()) {
            return $assignment->students()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Membuat assignment.
     */
    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isTeacher();
    }

    /**
     * Memperbarui assignment.
     * (catatan: builder soal memakai izin terpisah: import/reorder/autograde dkk)
     */
    public function update(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Menghapus assignment.
     */
    public function delete(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Restore assignment.
     */
    public function restore(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Hapus permanen: hanya owner pada tenant yang sama.
     */
    public function forceDelete(User $user, Assignment $assignment): bool
    {
        return $user->isOwner() && $user->tenant_id === $assignment->tenant_id;
    }

    /**
     * Submit tugas: hanya siswa yang ditugaskan.
     */
    public function submit(User $user, Assignment $assignment): bool
    {
        if ($user->isStudent()) {
            return $assignment->students()->where('user_id', $user->id)->exists();
        }
        return false;
    }

    /**
     * Grade submission: owner atau guru pembuat.
     */
    public function grade(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Lihat daftar submission: owner atau guru pembuat.
     */
    public function viewSubmissions(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Lihat statistik: owner atau guru pembuat.
     */
    public function viewStatistics(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * Export data (Excel/Word/PDF/Kunci): owner atau guru pembuat.
     */
    public function export(User $user, Assignment $assignment): bool
    {
        return $this->isOwnerOrCreator($user, $assignment);
    }

    /**
     * ====== IZIN KHUSUS BUILDER / QUESTION MANAGEMENT ======
     * Import soal: HANYA guru pembuat (mengubah konten soal).
     */
    public function import(User $user, Assignment $assignment): bool
    {
        return $this->isCreator($user, $assignment);
    }

    /**
     * Reorder soal: HANYA guru pembuat.
     */
    public function reorder(User $user, Assignment $assignment): bool
    {
        return $this->isCreator($user, $assignment);
    }

    /**
     * Autograde semua submission: HANYA guru pembuat.
     */
    public function autograde(User $user, Assignment $assignment): bool
    {
        return $this->isCreator($user, $assignment);
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Owner tenant yang sama ATAU guru pembuat assignment.
     */
    private function isOwnerOrCreator(User $user, Assignment $assignment): bool
    {
        if ($this->isCreator($user, $assignment)) {
            return true;
        }

        if ($user->isOwner() && $user->tenant_id === $assignment->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Guru pembuat assignment (pemilik soal).
     */
    private function isCreator(User $user, Assignment $assignment): bool
    {
    return $user->isTeacher() && $user->id === $assignment->teacher_id;
    }
}
