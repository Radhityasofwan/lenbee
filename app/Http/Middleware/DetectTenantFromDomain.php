<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-detect tenant dari domain yang digunakan.
 *
 * Cara kerja:
 * 1. User buka cendekia.lenbee.site → middleware cek HTTP_HOST
 * 2. Cari tenant dgn domain = cendekia.lenbee.site
 * 3. Set tenant context → semua query otomatis terfilter tenant_id
 *
 * Untuk localhost/127.0.0.1 → skip (pakai login biasa).
 */
class DetectTenantFromDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        // Skip local development
        if (in_array($host, ['localhost', '127.0.0.1', '0.0.0.0'])) {
            return $next($request);
        }

        // Cari tenant by domain
        $tenant = Tenant::where('domain', $host)->where('is_active', true)->first();

        if ($tenant) {
            // Simpan ke session — dipakai tenant.scope middleware
            session(['detected_tenant_id' => $tenant->id]);

            // Jika tenant punya database sendiri, switch connection
            if (!empty($tenant->database_name)) {
                config([
                    'database.connections.tenant.database' => $tenant->database_name,
                    'database.connections.tenant.host'     => config('database.connections.mysql.host'),
                    'database.connections.tenant.username'  => config('database.connections.mysql.username'),
                    'database.connections.tenant.password'  => config('database.connections.mysql.password'),
                    'database.connections.tenant.driver'    => 'mysql',
                ]);
            }
        }

        return $next($request);
    }
}
