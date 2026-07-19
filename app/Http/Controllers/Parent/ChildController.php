<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Schedule;
use App\Models\Score;
use App\Models\Certificate;

class ChildController extends Controller
{
    /**
     * Daftar semua anak milik parent yang sedang login.
     */
    public function index(Request $request)
    {
        $parent   = $request->user();
        $tenantId = $parent?->tenant_id;

        $children = User::query()
            ->where('parent_id', $parent->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('name')
            ->paginate(12);

        return view('parent.children.index', compact('children'));
    }

    /**
     * Ringkasan satu anak.
     */
    public function show(Request $request, User $student)
    {
        $parent = $request->user();
        $this->authorizeChild($parent, $student);

        $tenantId = $parent?->tenant_id;

        $upcomingSchedules = Schedule::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $recentScores = Score::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest()
            ->take(5)
            ->get();

        $recentCertificates = Certificate::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest('issued_date')
            ->take(5)
            ->get();

        return view('parent.children.show', compact(
            'student',
            'upcomingSchedules',
            'recentScores',
            'recentCertificates'
        ));
    }

    /**
     * Progress anak berdasar rata-rata nilai.
     */
    public function progress(Request $request, User $student)
    {
        $parent = $request->user();
        $this->authorizeChild($parent, $student);

        $tenantId = $parent?->tenant_id;

        $stats = Score::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->selectRaw('program_id, AVG(score) as avg_score, COUNT(*) as attempts')
            ->groupBy('program_id')
            ->orderByDesc('avg_score')
            ->get();

        return view('parent.children.progress', compact('student', 'stats'));
    }

    /**
     * Semua nilai anak.
     */
    public function scores(Request $request, User $student)
    {
        $parent = $request->user();
        $this->authorizeChild($parent, $student);

        $tenantId = $parent?->tenant_id;

        $scores = Score::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->latest()
            ->paginate(20);

        return view('parent.children.scores', compact('student', 'scores'));
    }

    /**
     * Jadwal anak (mendatang & lalu).
     */
    public function schedules(Request $request, User $student)
    {
        $parent = $request->user();
        $this->authorizeChild($parent, $student);

        $tenantId = $parent?->tenant_id;

        $upcoming = Schedule::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->paginate(10, ['*'], 'upcoming');

        $past = Schedule::query()
            ->where('student_id', $student->id)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->where('start_time', '<', now())
            ->orderByDesc('start_time')
            ->paginate(10, ['*'], 'past');

        return view('parent.children.schedules', compact('student', 'upcoming', 'past'));
    }

    /**
     * Pastikan $student memang anak dari $parent.
     */
    private function authorizeChild(User $parent, User $student): void
    {
        if ($student->parent_id !== $parent->id) {
            abort(404); // hindari bocor data tenant/anak lain
        }
        if (!is_null($parent->tenant_id) && $student->tenant_id !== $parent->tenant_id) {
            abort(404);
        }
    }
}
