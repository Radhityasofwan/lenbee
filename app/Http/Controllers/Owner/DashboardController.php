<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Models\Invoice;
use App\Models\Schedule;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the owner dashboard.
     */
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        // ===== Stats ringkas =====
        $stats = [
            'total_teachers' => User::where('tenant_id', $tenantId)->where('role', 'teacher')->count(),
            'total_students' => User::where('tenant_id', $tenantId)->where('role', 'student')->count(),
            'active_programs' => Program::where('tenant_id', $tenantId)->where('is_active', true)->count(),
            'pending_invoices' => Invoice::where('tenant_id', $tenantId)->where('status', 'pending')->count(),
            'monthly_revenue' => Transaction::whereHas('invoice', function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                })
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'total_revenue' => Transaction::whereHas('invoice', function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                })
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        // ===== Siswa terbaru =====
        $recentStudents = User::where('tenant_id', $tenantId)
            ->where('role', 'student')
            ->latest()
            ->limit(5)
            ->get();

        // ===== Jadwal mendatang =====
        // 1) Ambil jadwal dari sekarang s.d. 14 hari ke depan
        $upcomingSchedules = Schedule::where('tenant_id', $tenantId)
            ->with(['teacher:id,name', 'student:id,name', 'program:id,title'])
            ->whereNotNull('scheduled_at')
            ->whereBetween('scheduled_at', [now()->startOfDay(), now()->addDays(14)->endOfDay()])
            ->orderBy('scheduled_at', 'asc')
            ->limit(10)
            ->get();

        // 2) Fallback: jika tidak ada jadwal mendatang, tampilkan 10 jadwal terbaru (termasuk yang sudah lewat)
        if ($upcomingSchedules->isEmpty()) {
            $upcomingSchedules = Schedule::where('tenant_id', $tenantId)
                ->with(['teacher:id,name', 'student:id,name', 'program:id,title'])
                ->whereNotNull('scheduled_at')
                ->orderBy('scheduled_at', 'desc')
                ->limit(10)
                ->get();
        }

        // ===== Tren pendapatan 30 hari =====
        $revenueTrend = Transaction::whereHas('invoice', function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            })
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30)->startOfDay())
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ===== Program teratas berdasar "enrollments" (opsional fallback count=>0) =====
        // Jika belum ada relasi enrollments, blok ini tetap aman: withCount akan bernilai 0.
        $programStats = Program::where('tenant_id', $tenantId)
            ->withCount(['enrollments' => function ($q) {
                // Pastikan hanya yang status 'active' jika kolom itu ada
                $q->when(
                    \App\Support\SchemaCache::hasColumn('program_user', 'status'),
                    fn ($qq) => $qq->where('status', 'active')
                );
            }])
            ->orderBy('enrollments_count', 'desc')
            ->limit(5)
            ->get(['id', 'title']);

        return view('owner.dashboard', compact(
            'stats',
            'recentStudents',
            'upcomingSchedules',
            'revenueTrend',
            'programStats'
        ));
    }
}
