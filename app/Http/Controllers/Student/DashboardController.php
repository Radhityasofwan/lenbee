<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{ Assignment, AssignmentSubmission, Schedule, Score, Program, Material };
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $tenantId  = Auth::user()->tenant_id;
        $studentId = Auth::id();

        // Programs
        $totalPrograms = Program::query()
            ->when(Schema::hasColumn('programs','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->count();

        // Pending assignments (belum lewat due date)
        $pendingAssignments = Assignment::query()
            ->when(Schema::hasColumn('assignments','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->whereDate('due_date','>=', now())
            ->orderBy('due_date')
            ->take(6)
            ->get();

        // Upcoming schedules — pakai scopes dari Schedule
        $upcomingSchedules = Schedule::query()
            ->forTenant($tenantId)
            ->upcoming() // start_time >= now(), orderBy start_time
            ->take(5)
            ->get();

        // Recent materials
        $recentMaterials = Material::query()
            ->when(Schema::hasColumn('materials','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->latest()
            ->take(5)
            ->get();

        // Recent scores (hindari N+1)
        $recentScores = Score::query()
            ->when(Schema::hasColumn('scores','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->where('student_id',$studentId)
            ->with('assignment')
            ->latest()
            ->take(5)
            ->get();

        // Progress
        $totalActiveAssignments = Assignment::query()
            ->when(Schema::hasColumn('assignments','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->whereDate('due_date','>=', now())
            ->count();

        $mySubmitted = AssignmentSubmission::query()
            ->when(Schema::hasColumn('assignment_submissions','tenant_id'), fn($q)=>$q->where('tenant_id',$tenantId))
            ->where('student_id',$studentId)
            ->where('status','submitted')
            ->count();

        $progressPercent = $totalActiveAssignments > 0
            ? round(($mySubmitted / $totalActiveAssignments) * 100)
            : 0;

        return view('student.dashboard', compact(
            'totalPrograms',
            'pendingAssignments',
            'upcomingSchedules',
            'recentMaterials',
            'recentScores',
            'progressPercent'
        ));
    }
}
