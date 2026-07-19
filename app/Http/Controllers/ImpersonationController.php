<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function stop(Request $request)
    {
        if (!session()->has('impersonator_id')) {
            return back();
        }

        $impersonated = $request->user();
        $impersonatorId = (int) session()->pull('impersonator_id');
        $impersonatorName = session()->pull('impersonator_name');
        $impersonatorTenantId = session()->pull('impersonator_tenant_id');
        $impersonatorTenantName = session()->pull('impersonator_tenant_name');
        $impersonatedTenantId = session()->pull('impersonated_tenant_id');
        $impersonatedTenantName = session()->pull('impersonated_tenant_name');
        $returnTo = session()->pull('impersonator_return') ?? '/admin/users';

        $impersonator = User::withoutGlobalScopes()->find($impersonatorId);
        if (!$impersonator) {
            Auth::guard('web')->logout();
            return redirect()->route('login')->withErrors(['impersonate' => 'Gagal kembali ke akun admin.']);
        }

        Auth::login($impersonator);

        $admin = auth()->user();
        if ($admin instanceof User) {
            $targetTenant = $impersonatedTenantId ? Tenant::find($impersonatedTenantId) : null;
            ActivityLog::logActivity(
                'impersonate_stop',
                $admin,
                $targetTenant,
                [
                    'impersonator' => $impersonatorName,
                    'impersonated_user_id' => $impersonated?->id,
                    'impersonated_email' => $impersonated?->email,
                    'target_tenant_id' => $impersonatedTenantId,
                    'target_tenant_name' => $impersonatedTenantName,
                    'impersonator_tenant_id' => $impersonatorTenantId,
                    'impersonator_tenant_name' => $impersonatorTenantName,
                ]
            );
        }

        return redirect($returnTo)->with('success', 'Impersonasi dihentikan.');
    }
}
