<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSystemAdmin() || $user->isOwner() || $user->isTeacher();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // System admin can view all users
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can view their own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Owners can view users in their tenant
        if ($user->isOwner() && $user->tenant_id === $model->tenant_id) {
            return true;
        }

        // Teachers can view students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $model->tenant_id && $model->isStudent()) {
            return true;
        }

        // Parents can view their children (if implemented)
        // This would require a parent-child relationship table

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isSystemAdmin() || $user->isOwner();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // System admin can update all users
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can update their own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Owners can update users in their tenant (except system admins)
        if ($user->isOwner() && 
            $user->tenant_id === $model->tenant_id && 
            !$model->isSystemAdmin()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // System admin can delete all users (except themselves)
        if ($user->isSystemAdmin() && $user->id !== $model->id) {
            return true;
        }

        // Owners can delete users in their tenant (except system admins and themselves)
        if ($user->isOwner() && 
            $user->tenant_id === $model->tenant_id && 
            !$model->isSystemAdmin() && 
            $user->id !== $model->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return $this->delete($user, $model);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->isSystemAdmin() && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can assign roles.
     */
    public function assignRole(User $user, User $model): bool
    {
        // System admin can assign any role
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can assign roles within their tenant (except system admin role)
        if ($user->isOwner() && $user->tenant_id === $model->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view user statistics.
     */
    public function viewStatistics(User $user, User $model): bool
    {
        // System admin can view all statistics
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can view statistics for users in their tenant
        if ($user->isOwner() && $user->tenant_id === $model->tenant_id) {
            return true;
        }

        // Teachers can view statistics for students in their tenant
        if ($user->isTeacher() && 
            $user->tenant_id === $model->tenant_id && 
            $model->isStudent()) {
            return true;
        }

        // Users can view their own statistics
        if ($user->id === $model->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can impersonate the model.
     */
    public function impersonate(User $user, User $model): bool
    {
        // Only system admin can impersonate
        if (!$user->isSystemAdmin()) {
            return false;
        }

        // Cannot impersonate themselves
        if ($user->id === $model->id) {
            return false;
        }

        // Cannot impersonate other system admins
        if ($model->isSystemAdmin()) {
            return false;
        }

        return true;
    }
}

