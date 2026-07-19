<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', ActivityLog::class);

        $q = (string) $request->get('q', '');
        $action = (string) $request->get('action', '');
        $tenantId = $request->get('tenant_id');
        $userId = $request->get('user_id');

        $query = ActivityLog::query()
            ->with(['user', 'tenant'])
            ->when($q !== '', function ($w) use ($q) {
                $w->where(function ($x) use ($q) {
                    $x->where('action', 'like', "%{$q}%")
                      ->orWhere('ip_address', 'like', "%{$q}%")
                      ->orWhereHas('user', function ($u) use ($q) {
                          $u->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%");
                      })
                      ->orWhereHas('tenant', function ($t) use ($q) {
                          $t->where('name', 'like', "%{$q}%");
                      });
                });
            })
            ->when($action !== '', fn($w) => $w->where('action', $action))
            ->when($tenantId !== null && $tenantId !== '', fn($w) => $w->where('tenant_id', (int) $tenantId))
            ->when($userId !== null && $userId !== '', fn($w) => $w->where('user_id', (int) $userId));

        $totalLogs = (clone $query)->count();

        $logs = $query->latest()->paginate(15)->withQueryString();

        $tenants = Tenant::orderBy('name')->get(['id', 'name']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $actions = collect(ActivityLog::ACTIVITY_TYPES)->keys()->all();

        return view('admin.audit-logs.index', compact(
            'logs',
            'q',
            'action',
            'tenantId',
            'userId',
            'tenants',
            'users',
            'actions',
            'totalLogs'
        ));
    }
}
