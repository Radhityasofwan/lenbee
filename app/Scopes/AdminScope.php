<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Enums\Role;

class AdminScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->whereIn('role', [Role::SYSTEM_ADMIN->value, Role::OWNER->value]);
    }
}