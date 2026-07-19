<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Allow logout & stop-impersonation across roles
        $routeName = $request->route()?->getName();
        if ($routeName === 'logout' || $routeName === 'impersonate.stop' || $request->is('logout')) {
            return $next($request);
        }

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // SAFE: jika role null (data lama), cegah fatal error
        $roleRaw = $user->role ?? null;
        if ($roleRaw instanceof \BackedEnum) {
            $roleValue = $roleRaw->value;
        } elseif ($roleRaw instanceof \UnitEnum) {
            $roleValue = $roleRaw->name;
        } else {
            $roleValue = is_null($roleRaw) ? null : (string) $roleRaw;
        }

        if (!is_null($roleValue)) {
            $roleValue = strtolower($roleValue);
        }

        if (!in_array($roleValue, $roles, true)) {
            abort(403, 'Access denied. Insufficient permissions.');
        }

        // Additional checks for non-system admin users
        if (!$user->isSystemAdmin()) {
            // Ensure user is active
            if (property_exists($user, 'is_active') && !$user->is_active) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Your account has been deactivated.');
            }

            // Ensure user has a tenant (except for system admins)
            if (!$user->tenant_id) {
                abort(403, 'User not associated with any tenant.');
            }

            // Check if tenant is active
            if ($user->tenant && property_exists($user->tenant, 'is_active') && !$user->tenant->is_active) {
                abort(403, 'Your organization account has been suspended.');
            }
        }

        return $next($request);
    }
}
