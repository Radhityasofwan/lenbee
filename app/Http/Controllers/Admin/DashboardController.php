<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // === KPI ===
        $stats = [
            'total_tenants'   => Tenant::count(),
            'active_tenants'  => Tenant::where('is_active', true)->count(),
            'total_users'     => User::count(),
            'active_users'    => User::where('is_active', true)->count(),
            'total_revenue'   => Transaction::where('status', 'completed')->sum('amount'),
            'monthly_revenue' => Transaction::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        // === Tenant terbaru (lebih ringan) ===
        $recentTenants = Tenant::withCount('users')
            ->latest()
            ->limit(10)
            ->get();

        // === Grafik Pertumbuhan Tenant ===
        $filter = $request->query('filter', 'daily'); // daily | monthly | yearly

        if ($filter === 'yearly') {
            // 5 tahun terakhir
            $start = now()->startOfYear()->subYears(4);
            $end   = now()->endOfYear();

            $raw = Tenant::selectRaw('YEAR(created_at) as y, COUNT(*) as c')
                ->groupBy('y')
                ->orderBy('y')
                ->pluck('c', 'y');

            $tenantLabels = [];
            $tenantCounts = [];
            for ($y = $start->year; $y <= $end->year; $y++) {
                $tenantLabels[] = (string) $y;
                $tenantCounts[] = (int) ($raw[$y] ?? 0);
            }
        } elseif ($filter === 'monthly') {
            // 12 bulan terakhir
            $start = now()->startOfMonth()->subMonths(11);
            $end   = now()->endOfMonth();

            $raw = Tenant::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as c")
                ->whereBetween('created_at', [$start, $end])
                ->groupBy('ym')
                ->orderBy('ym')
                ->pluck('c', 'ym');

            $period = CarbonPeriod::create($start, '1 month', $end);
            $tenantLabels = [];
            $tenantCounts = [];
            foreach ($period as $m) {
                $key = $m->format('Y-m');
                $tenantLabels[] = $m->isoFormat('MMM YYYY'); // contoh: Aug 2025
                $tenantCounts[] = (int) ($raw[$key] ?? 0);
            }
        } else {
            // daily: 30 hari terakhir
            $start = now()->startOfDay()->subDays(29);
            $end   = now()->endOfDay();

            $raw = Tenant::selectRaw('DATE(created_at) as d, COUNT(*) as c')
                ->whereBetween('created_at', [$start, $end])
                ->groupBy('d')
                ->orderBy('d')
                ->pluck('c', 'd');

            $period = CarbonPeriod::create($start, '1 day', $end);
            $tenantLabels = [];
            $tenantCounts = [];
            foreach ($period as $day) {
                $key = $day->toDateString(); // Y-m-d
                $tenantLabels[] = $day->isoFormat('DD MMM'); // contoh: 06 Aug
                $tenantCounts[] = (int) ($raw[$key] ?? 0);
            }
        }

        // === Distribusi user by role (PERBAIKAN) ===
        // Masalah sebelumnya: ->pluck('count', 'role') mencoba menggunakan objek Enum 'role' sebagai key array,
        // yang menyebabkan error "Illegal offset type".
        // Solusi: Ambil collection dengan ->get(), lalu gunakan ->mapWithKeys() untuk membuat array
        // secara manual, dengan mengambil nilai string dari Enum ('role->value') sebagai key.
        $usersByRole = User::select('role', DB::raw('COUNT(*) as count'))
            ->groupBy('role')
            ->orderBy('role')
            ->get()
            ->mapWithKeys(function ($item) {
                // Pastikan $item->role adalah objek Enum sebelum mengakses ->value
                if (is_object($item->role) && property_exists($item->role, 'value')) {
                    return [$item->role->value => $item->count];
                }
                // Fallback jika role bukan enum (seharusnya tidak terjadi dengan casting)
                return [(string) $item->role => $item->count];
            });


        return view('admin.dashboard', [
            'stats'         => $stats,
            'recentTenants' => $recentTenants,
            'tenantLabels'  => $tenantLabels,
            'tenantCounts'  => $tenantCounts,
            'usersByRole'   => $usersByRole,
            'filter'        => $filter,
        ]);
    }
}
