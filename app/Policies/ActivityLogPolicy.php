<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Auth\Access\HandlesAuthorization;

class TenantPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isSystemAdmin();
    }

    public function view(User $user, Tenant $tenant): bool
    {
        return $user->isSystemAdmin() || $user->tenant_id === $tenant->id;
    }

    public function create(User $user): bool
    {
        return $user->isSystemAdmin();
    }

    public function update(User $user, Tenant $tenant): bool
    {
        return $user->isSystemAdmin() || 
              ($user->isOwner() && $user->tenant_id === $tenant->id);
    }

    public function delete(User $user, Tenant $tenant): bool
    {
        return $user->isSystemAdmin();
    }
}