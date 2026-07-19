<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

use App\Models\Program;
use App\Models\Assignment;
use App\Models\Schedule;
use App\Models\AssignmentSubmission;

class DashboardController extends Controller
{
    public function index()
    {
        $me   = Auth::user();
        $tz   = config('app.timezone', 'Asia/Jakarta');
        $now  = Carbon::now($tz);

        // ====== KPI kecil (defensif, tanpa kolom "closed_at") ======
        $myPrograms = Program::query()
            ->where('tenant_id', $me->tenant_id)
            ->where(function ($q) use ($me) {
                // fleksibel: owner/creator atau teacher_id kalau ada
                if (\App\Support\SchemaCache::hasColumn('programs', 'user_id')) {
                    $q->orWhere('user_id', $me->id);
                }
                if (\App\Support\SchemaCache::hasColumn('programs', 'teacher_id')) {
                    $q->orWhere('teacher_id', $me->id);
                }
            })
            ->count();

        // Open assignments: gunakan status/due_at bila closed_at tidak ada
        $openAssignmentsQ = Assignment::query()
            ->where('tenant_id', $me->tenant_id)
            ->when(\App\Support\SchemaCache::hasColumn('assignments', 'teacher_id'), fn($q) => $q->where('teacher_id', $me->id));

        if (\App\Support\SchemaCache::hasColumn('assignments', 'closed_at')) {
            $openAssignmentsQ->whereNull('closed_at');
        } elseif (\App\Support\SchemaCache::hasColumn('assignments', 'status')) {
            $openAssignmentsQ->where(function ($q) {
                $q->whereNull('status')->orWhereIn('status', ['open', 'published', 'active']);
            });
        } elseif (\App\Support\SchemaCache::hasColumn('assignments', 'due_at')) {
            $openAssignmentsQ->where(function ($q) use ($now) {
                $q->whereNull('due_at')->orWhere('due_at', '>=', $now->copy()->startOfDay()->utc());
            });
        }
        $openAssignments = (int) $openAssignmentsQ->count();

        // Due today (defensif)
        $dueToday = 0;
        if (\App\Support\SchemaCache::hasColumn('assignments', 'due_at')) {
            $dueToday = (int) Assignment::query()
                ->where('tenant_id', $me->tenant_id)
                ->when(\App\Support\SchemaCache::hasColumn('assignments', 'teacher_id'), fn($q) => $q->where('teacher_id', $me->id))
                ->whereBetween('due_at', [
                    $now->copy()->startOfDay()->utc(),
                    $now->copy()->endOfDay()->utc(),
                ])->count();
        }

        // Upcoming classes
        $upcomingClasses = 0;
        if (class_exists(Schedule::class)) {
            $upcomingQ = Schedule::query()
                ->where('tenant_id', $me->tenant_id);
            if (\App\Support\SchemaCache::hasColumn('schedules', 'teacher_id')) $upcomingQ->where('teacher_id', $me->id);

            // dukung nama kolom yang beda
            $startCol = \App\Support\SchemaCache::hasColumn('schedules', 'scheduled_at') ? 'scheduled_at'
                      : (\App\Support\SchemaCache::hasColumn('schedules', 'start_time') ? 'start_time'
                      : (\App\Support\SchemaCache::hasColumn('schedules', 'start_at') ? 'start_at' : null));

            if ($startCol) $upcomingQ->where($startCol, '>=', $now->copy()->utc());

            $upcomingClasses = (int) $upcomingQ->count();
        }

        // Submissions waiting grade (defensif)
        $toGrade = 0;
        if (class_exists(AssignmentSubmission::class)) {
            $toGradeQ = AssignmentSubmission::query()
                ->where('tenant_id', $me->tenant_id);
            if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'teacher_id')) {
                $toGradeQ->where('teacher_id', $me->id);
            }
            if (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'graded_at')) {
                $toGradeQ->whereNull('graded_at');
            } elseif (\App\Support\SchemaCache::hasColumn('assignment_submissions', 'status')) {
                $toGradeQ->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', 'submitted');
                });
            }
            $toGrade = (int) $toGradeQ->count();
        }

        // ====== Data chart ======
        // 7 hari terakhir submissions (defensif)
        $labels = [];
        $dateMap = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $now->copy()->subDays($i)->startOfDay();
            $key = $d->format('Y-m-d');
            $labels[] = $d->format('d M');
            $dateMap[$key] = 0;
        }

        if (class_exists(AssignmentSubmission::class) && \App\Support\SchemaCache::hasColumn('assignment_submissions', 'submitted_at')) {
            // PERBAIKAN: Ambil data 7 hari terakhir, lalu format timezone & group menggunakan PHP/Carbon
            $submissions = AssignmentSubmission::query()
                ->select('submitted_at')
                ->where('tenant_id', $me->tenant_id)
                ->where('submitted_at', '>=', $now->copy()->subDays(6)->startOfDay()->utc())
                ->get();

            foreach ($submissions as $sub) {
                // Parse ke Carbon, ubah ke timezone aplikasi/lokal, lalu ambil format tanggalnya
                $k = Carbon::parse($sub->submitted_at)->setTimezone($tz)->format('Y-m-d');
                
                // Tambahkan hitungan jika tanggal cocok dengan map 7 hari terakhir
                if (array_key_exists($k, $dateMap)) {
                    $dateMap[$k]++;
                }
            }
        }
        $submissionsSeries = array_values($dateMap);

        // Program levels (pakai kolom difficulty)
        $levelLabels = ['Basic', 'Intermediate', 'Advance'];
        $levelKeys   = ['basic', 'intermediate', 'advance'];
        $levelCounts = [0, 0, 0];
        if (\App\Support\SchemaCache::hasColumn('programs', 'difficulty')) {
            $agg = Program::query()
                ->select('difficulty', DB::raw('COUNT(*) as c'))
                ->where('tenant_id', $me->tenant_id)
                ->groupBy('difficulty')
                ->pluck('c','difficulty');

            foreach ($levelKeys as $i => $k) {
                $levelCounts[$i] = (int) ($agg[$k] ?? 0);
            }
        }

        $stats = [
            'my_programs'      => $myPrograms,
            'open_assignments' => $openAssignments,
            'due_today'        => $dueToday,
            'upcoming_classes' => $upcomingClasses,
            'to_grade'         => $toGrade,
        ];

        $chart = [
            'submissions' => [
                'labels' => $labels,
                'data'   => $submissionsSeries,
            ],
            'levels' => [
                'labels' => $levelLabels,
                'data'   => $levelCounts,
            ],
        ];

        // Next schedules (opsional, aman)
        $nextSchedules = collect();
        if (class_exists(Schedule::class)) {
            $q = Schedule::query()->where('tenant_id', $me->tenant_id);
            if (\App\Support\SchemaCache::hasColumn('schedules', 'teacher_id')) $q->where('teacher_id', $me->id);
            $startCol = \App\Support\SchemaCache::hasColumn('schedules', 'scheduled_at') ? 'scheduled_at'
                      : (\App\Support\SchemaCache::hasColumn('schedules', 'start_time') ? 'start_time'
                      : (\App\Support\SchemaCache::hasColumn('schedules', 'start_at') ? 'start_at' : null));
            if ($startCol) $q->orderBy($startCol)->limit(5);
            $nextSchedules = $q->with('program:id,title')->get();
        }

        $recentSubmissions = collect(); // isi kalau dibutuhkan

        return view('teacher.dashboard', compact('stats', 'chart', 'nextSchedules', 'recentSubmissions'));
    }
}