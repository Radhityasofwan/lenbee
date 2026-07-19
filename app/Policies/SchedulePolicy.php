<?php

namespace App\Policies;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SchedulePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view schedules
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Schedule $schedule): bool
    {
        // System admin can view all schedules
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can view schedules from their tenant
        return $user->tenant_id === $schedule->tenant_id;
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
    public function update(User $user, Schedule $schedule): bool
    {
        // System admin can update all schedules
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Schedule creator (teacher) can update their schedule
        if ($user->id === $schedule->teacher_id) {
            return true;
        }

        // Owners can update schedules in their tenant
        if ($user->isOwner() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Schedule $schedule): bool
    {
        // System admin can delete all schedules
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Schedule creator (teacher) can delete their schedule
        if ($user->id === $schedule->teacher_id) {
            return true;
        }

        // Owners can delete schedules in their tenant
        if ($user->isOwner() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Schedule $schedule): bool
    {
        return $this->delete($user, $schedule);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Schedule $schedule): bool
    {
        return $user->isSystemAdmin() || 
               ($user->isOwner() && $user->tenant_id === $schedule->tenant_id);
    }

    /**
     * Determine whether the user can join the schedule.
     */
    public function join(User $user, Schedule $schedule): bool
    {
        // Only students can join schedules
        if (!$user->isStudent()) {
            return false;
        }

        // Students can only join schedules from their tenant
        if ($user->tenant_id !== $schedule->tenant_id) {
            return false;
        }

        // For private sessions, only the assigned student can join
        if ($schedule->isPrivate()) {
            return $user->id === $schedule->student_id;
        }

        // For group sessions, any student from the tenant can join
        return true;
    }

    /**
     * Determine whether the user can record attendance.
     */
    public function recordAttendance(User $user, Schedule $schedule): bool
    {
        // System admin can record attendance for all schedules
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Schedule creator (teacher) can record attendance
        if ($user->id === $schedule->teacher_id) {
            return true;
        }

        // Owners can record attendance for schedules in their tenant
        if ($user->isOwner() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view attendance.
     */
    public function viewAttendance(User $user, Schedule $schedule): bool
    {
        // System admin can view all attendance
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Schedule creator (teacher) can view attendance
        if ($user->id === $schedule->teacher_id) {
            return true;
        }

        // Owners can view attendance for schedules in their tenant
        if ($user->isOwner() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        // Students can view their own attendance
        if ($user->isStudent() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can book a private session.
     */
    public function bookPrivateSession(User $user, Schedule $schedule): bool
    {
        // Only students can book private sessions
        if (!$user->isStudent()) {
            return false;
        }

        // Students can only book sessions from their tenant
        if ($user->tenant_id !== $schedule->tenant_id) {
            return false;
        }

        // Schedule must not already have a student assigned
        if ($schedule->student_id) {
            return false;
        }

        // Schedule must be in the future
        return $schedule->isUpcoming();
    }

    /**
     * Determine whether the user can cancel a booking.
     */
    public function cancelBooking(User $user, Schedule $schedule): bool
    {
        // System admin can cancel any booking
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Students can cancel their own bookings
        if ($user->isStudent() && $user->id === $schedule->student_id) {
            return true;
        }

        // Schedule creator (teacher) can cancel bookings
        if ($user->id === $schedule->teacher_id) {
            return true;
        }

        // Owners can cancel bookings for schedules in their tenant
        if ($user->isOwner() && $user->tenant_id === $schedule->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view schedule statistics.
     */
    public function viewStatistics(User $user): bool
    {
        // System admin can view all statistics
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can view statistics for their tenant
        if ($user->isOwner()) {
            return true;
        }

        // Teachers can view statistics for their schedules
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can export schedule data.
     */
    public function export(User $user): bool
    {
        // System admin can export all schedule data
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can export schedule data from their tenant
        if ($user->isOwner()) {
            return true;
        }

        // Teachers can export their schedule data
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }
}

