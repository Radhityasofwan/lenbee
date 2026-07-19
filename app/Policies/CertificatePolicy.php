<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CertificatePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view certificates (with proper filtering)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Certificate $certificate): bool
    {
        // System admin can view all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Students can view their own certificates
        if ($user->id === $certificate->student_id) {
            return true;
        }

        // Owners can view certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        // Teachers can view certificates for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        // Parents can view their children's certificates (if parent-child relationship exists)
        // This would require additional logic to check parent-child relationships

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isOwner() || $user->isTeacher() || $user->isSystemAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Certificate $certificate): bool
    {
        // System admin can update all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can update certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Certificate $certificate): bool
    {
        // System admin can delete all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can delete certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        // Teachers can delete certificates for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Certificate $certificate): bool
    {
        return $this->delete($user, $certificate);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Certificate $certificate): bool
    {
        return $user->isSystemAdmin();
    }

    /**
     * Determine whether the user can download the certificate.
     */
    public function download(User $user, Certificate $certificate): bool
    {
        // System admin can download all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Students can download their own certificates
        if ($user->id === $certificate->student_id) {
            return true;
        }

        // Owners can download certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        // Teachers can download certificates for students in their tenant
        if ($user->isTeacher() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can regenerate the certificate.
     */
    public function regenerate(User $user, Certificate $certificate): bool
    {
        // System admin can regenerate all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can regenerate certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can validate certificates.
     */
    public function validate(User $user): bool
    {
        // Anyone can validate certificates using validation codes
        return true;
    }

    /**
     * Determine whether the user can view certificate statistics.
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

        // Teachers can view statistics for their students
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can export certificate data.
     */
    public function export(User $user): bool
    {
        // System admin can export all certificate data
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can export certificate data from their tenant
        if ($user->isOwner()) {
            return true;
        }

        // Teachers can export certificate data for their students
        if ($user->isTeacher()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can bulk generate certificates.
     */
    public function bulkGenerate(User $user): bool
    {
        return $user->isOwner() || $user->isSystemAdmin();
    }

    /**
     * Determine whether the user can revoke the certificate.
     */
    public function revoke(User $user, Certificate $certificate): bool
    {
        // System admin can revoke all certificates
        if ($user->isSystemAdmin()) {
            return true;
        }

        // Owners can revoke certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can share the certificate publicly.
     */
    public function share(User $user, Certificate $certificate): bool
    {
        // Students can share their own certificates
        if ($user->id === $certificate->student_id) {
            return true;
        }

        // Owners can share certificates from their tenant
        if ($user->isOwner() && $user->tenant_id === $certificate->tenant_id) {
            return true;
        }

        return false;
    }
}

