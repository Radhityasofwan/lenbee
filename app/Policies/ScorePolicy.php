<?php

namespace App\Policies;

use App\Models\Score;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ScorePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view scores (with proper filtering)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Score $score): bool
    {
        // System admin can view all scores
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Students can view their own scores
        if ($user->id === $score->student_id) {
            return true;
        }

        // Teachers can view scores for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        // Owners can view scores for students in their tenant
        if ($user->isOwner() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        // Parents can view their children's scores (if parent-child relationship exists)
        // This would require additional logic to check parent-child relationships

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isTeacher();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Score $score): bool
    {
        // System admin can update all scores
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Teachers can update scores for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        // Owners can update scores for students in their tenant
        if ($user->isOwner() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Score $score): bool
    {
        // System admin can delete all scores
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Teachers can delete scores for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        // Owners can delete scores for students in their tenant
        if ($user->isOwner() && $user->tenant_id === $score->student->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Score $score): bool
    {
        return $this->delete($user, $score);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Score $score): bool
    {
        return $user->isSystemAdmin() || 
               ($user->isOwner() && $user->tenant_id === $score->student->tenant_id);
    }

    /**
     * Determine whether the user can view score statistics.
     */
    public function viewStatistics(User $user, ?User $student = null): bool
    {
        // System admin can view all statistics
        if ($user->isSystemAdmin()) {
            return true;
        }

        // If no specific student, check general access
        if (!$student) {
            return $user->isOwner() || $user->isTeacher();
        }

        // Students can view their own statistics
        if ($user->id === $student->id) {
            return true;
        }

        // Teachers can view statistics for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $student->tenant_id) {
            return true;
        }

        // Owners can view statistics for students in their tenant
        if ($user->isOwner() && $user->tenant_id === $student->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can export score data.
     */
    public function export(User $user): bool
    {
        // System admin can export all score data
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can export score data from their tenant
        if ($user->isOwner()) {
            return true;
        }

        // Teachers can export score data for their students
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can bulk update scores.
     */
    public function bulkUpdate(User $user): bool
    {
        return $user->isOwner() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view grade distribution.
     */
    public function viewGradeDistribution(User $user): bool
    {
        // System admin can view all grade distributions
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can view grade distribution for their tenant
        if ($user->isOwner()) {
            return true;
        }

        // Teachers can view grade distribution for their students
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }
}

