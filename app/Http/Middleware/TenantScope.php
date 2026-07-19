<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    private static array $scoped = [];

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && method_exists(Auth::user(), 'isSystemAdmin') && Auth::user()->isSystemAdmin()) {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->tenant_id) {
            $tenantId = (int) Auth::user()->tenant_id;
            app()->instance('current_tenant_id', $tenantId);
            $request->merge(['tenant_id' => $tenantId]);
            $this->applyTenantScope($tenantId);
        } elseif (Auth::check()) {
            abort(403, 'User not associated with any tenant.');
        }

        return $next($request);
    }

    private function applyTenantScope(int $tenantId): void
    {
                $candidates = [
            \App\Models\Program::class,
            \App\Models\Material::class,
            \App\Models\Assignment::class,
            \App\Models\Schedule::class,
            \App\Models\Score::class,
            \App\Models\Invoice::class,
            \App\Models\Certificate::class,
            \App\Models\Comment::class,
            \App\Models\ActivityLog::class,
            \App\Models\Attendance::class,
            \App\Models\AssignmentSubmission::class,
            \App\Models\Classroom::class, // <— NEW
        ];

        foreach ($candidates as $model) {
            if (isset(self::$scoped[$model]) && self::$scoped[$model] === true) continue;
            if (!class_exists($model)) continue;

            $instance = new $model;
            $table = method_exists($instance, 'getTable') ? $instance->getTable() : null;
            if (!$table || !\App\Support\SchemaCache::hasColumn($table, 'tenant_id')) continue;

            $model::addGlobalScope('tenant', function ($builder) use ($tenantId, $table) {
                $builder->where($table.'.tenant_id', $tenantId);
            });

            self::$scoped[$model] = true;
        }
    }
}
