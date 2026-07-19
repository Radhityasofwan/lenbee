<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MaterialPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view materials
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Material $material): bool
    {
        // System admin can view all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can view materials in programs from their tenant
        return $user->tenant_id === $material->program->tenant_id;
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
    public function update(User $user, Material $material): bool
    {
        // System admin can update all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Program creator can update materials in their program
        if ($user->id === $material->program->user_id) {
            return true;
        }

        // Owners can update materials in programs from their tenant
        if ($user->isOwner() && $user->tenant_id === $material->program->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Material $material): bool
    {
        // System admin can delete all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Program creator can delete materials in their program
        if ($user->id === $material->program->user_id) {
            return true;
        }

        // Owners can delete materials in programs from their tenant
        if ($user->isOwner() && $user->tenant_id === $material->program->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Material $material): bool
    {
        return $this->delete($user, $material);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Material $material): bool
    {
        return $user->isSystemAdmin() || 
               ($user->isOwner() && $user->tenant_id === $material->program->tenant_id);
    }

    /**
     * Determine whether the user can comment on the material.
     */
    public function comment(User $user, Material $material): bool
    {
        // System admin can comment on all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can comment on materials in programs from their tenant
        return $user->tenant_id === $material->program->tenant_id;
    }

    /**
     * Determine whether the user can download the material.
     */
    public function download(User $user, Material $material): bool
    {
        // System admin can download all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Users can download materials in programs from their tenant
        return $user->tenant_id === $material->program->tenant_id;
    }

    /**
     * Determine whether the user can reorder materials.
     */
    public function reorder(User $user, Material $material): bool
    {
        // System admin can reorder all materials
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Program creator can reorder materials in their program
        if ($user->id === $material->program->user_id) {
            return true;
        }

        // Owners can reorder materials in programs from their tenant
        if ($user->isOwner() && $user->tenant_id === $material->program->tenant_id) {
            return true;
        }

        return false;
    }
}

