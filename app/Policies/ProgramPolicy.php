<?php

namespace App\Policies;

use App\Models\Program;
use App\Models\User;

class ProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;

        // tenant guard
        if ($user->tenant_id !== $program->tenant_id) return false;

        // Owner/Teacher: boleh
        if ($user->isOwner() || $user->isTeacher()) return true;

        // Student: wajib enrolled ATAU anggota classroom program (jika ada)
        if ($user->isStudent()) {
            $enrolled = $program->enrollments()->where('users.id', $user->id)->exists();
            if ($enrolled) return true;

            if ($program->classroom_id) {
                $inClass = $user->classrooms()->where('classrooms.id', $program->classroom_id)->exists();
                if ($inClass) return true;
            }
            return false;
        }

        // Parent / lainnya
        return false;
    }

    public function create(User $user): bool
    { return $user->isOwner() || $user->isTeacher(); }

    public function update(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->id === $program->user_id) return true;
        if ($user->isOwner() && $user->tenant_id === $program->tenant_id) return true;
        return false;
    }

    public function delete(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->id === $program->user_id) return true;
        if ($user->isOwner() && $user->tenant_id === $program->tenant_id) return true;
        return false;
    }

    public function restore(User $user, Program $program): bool
    { return $this->delete($user, $program); }

    public function forceDelete(User $user, Program $program): bool
    { return $user->isSystemAdmin() || ($user->isOwner() && $user->tenant_id === $program->tenant_id); }

    public function enroll(User $user, Program $program): bool
    {
        if (!$user->isStudent()) return false;
        if ($user->tenant_id !== $program->tenant_id) return false;

        // Jika program terkait classroom, hanya anggota classroom tsb yang boleh enroll
        if ($program->classroom_id) {
            return $user->classrooms()->where('classrooms.id', $program->classroom_id)->exists();
        }
        return true;
    }

    public function viewStatistics(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->id === $program->user_id) return true;
        if ($user->isOwner() && $user->tenant_id === $program->tenant_id) return true;
        return false;
    }

    public function manageContent(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->id === $program->user_id) return true;
        if ($user->isOwner() && $user->tenant_id === $program->tenant_id) return true;
        return false;
    }

    public function viewStudents(User $user, Program $program): bool
    {
        if ($user->isSystemAdmin()) return true;
        if ($user->id === $program->user_id) return true;
        if ($user->isOwner() && $user->tenant_id === $program->tenant_id) return true;
        if ($user->isTeacher() && $user->tenant_id === $program->tenant_id) return true;
        return false;
    }
}
