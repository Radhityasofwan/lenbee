<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Score;
use App\Models\Program;
use App\Models\Certificate;
use App\Models\Invoice;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan untuk orang tua.
     */
    public function index(Request $request)
    {
        $parent   = $request->user();                 // user yang login (role: parent)
        $tenantId = $parent?->tenant_id ?? null;      // dibatasi tenant bila ada

        // Ambil anak-anak dari parent ini (fallback ke query sederhana jika relasi belum ada)
        $children = User::query()
            ->where('parent_id', $parent->id)
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->get(['id','name','email','tenant_id']);

        $childIds = $children->pluck('id');

        // Jadwal mendatang untuk anak-anak
        $upcomingSchedules = Schedule::query()
            ->when($childIds->isNotEmpty(), fn($q) => $q->whereIn('student_id', $childIds), fn($q) => $q->whereRaw('1=0'))
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->take(5)
            ->get();

        // Nilai terbaru (jika tabel Score ada)
        $recentScores = Score::query()
            ->when($childIds->isNotEmpty(), fn($q) => $q->whereIn('student_id', $childIds), fn($q) => $q->whereRaw('1=0'))
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->latest()
            ->take(5)
            ->get();

        // Sertifikat terbaru
        $recentCertificates = Certificate::query()
            ->when($childIds->isNotEmpty(), fn($q) => $q->whereIn('student_id', $childIds), fn($q) => $q->whereRaw('1=0'))
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->latest('issued_date')
            ->take(5)
            ->get();

        // Tagihan terbaru (dukung kolom user_id/student_id)
        $hasUserCol    = \App\Support\SchemaCache::hasColumn('invoices', 'user_id');
        $hasStudentCol = \App\Support\SchemaCache::hasColumn('invoices', 'student_id');
        $dateCol       = \App\Support\SchemaCache::hasColumn('invoices', 'issue_date') ? 'issue_date'
                        : (\App\Support\SchemaCache::hasColumn('invoices', 'created_at') ? 'created_at' : 'id');

        $recentInvoices = Invoice::query()
            ->when($childIds->isNotEmpty(), function ($q) use ($childIds, $hasUserCol, $hasStudentCol) {
                $q->where(function ($w) use ($childIds, $hasUserCol, $hasStudentCol) {
                    if ($hasStudentCol) $w->orWhereIn('student_id', $childIds);
                    if ($hasUserCol)    $w->orWhereIn('user_id', $childIds);
                });
            }, fn($q) => $q->whereRaw('1=0'))
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->latest($dateCol)
            ->take(5)
            ->get();

        // Beberapa metrik ringkas
        $metrics = [
            'children_count'   => $children->count(),
            'upcoming_count'   => $upcomingSchedules->count(),
            'certificates_cnt' => $recentCertificates->count(),
            'invoices_cnt'     => $recentInvoices->count(),
        ];

        return view('parent.dashboard', compact(
            'parent',
            'children',
            'upcomingSchedules',
            'recentScores',
            'recentCertificates',
            'recentInvoices',
            'metrics'
        ));
    }
}
