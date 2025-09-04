<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AssignmentSubmission;
use App\Models\Program;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Halaman utama laporan guru.
     */
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'pending_submissions' => AssignmentSubmission::whereNull('grade')
                ->whereHas('assignment', fn($q) =>
                    $q->where('teacher_id',$user->id)
                      ->where('tenant_id',$user->tenant_id))
                ->count(),
            'total_programs' => Program::where('tenant_id',$user->tenant_id)
                ->where('user_id',$user->id)
                ->count(),
            'average_score' => (float) Score::whereHas('program', fn($q) =>
                    $q->where('user_id',$user->id)
                      ->where('tenant_id',$user->tenant_id))
                ->avg('score'),
        ];

        $programs = Program::where('tenant_id',$user->tenant_id)
            ->where('user_id',$user->id)
            ->orderBy('title')
            ->pluck('title','id');

        return view('teacher.reports.index', compact('stats','programs'));
    }

    /**
     * Ekspor laporan guru dalam format CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'type'       => ['required','in:scores,attendance'],
            'program_id' => ['nullable','integer',
                Rule::exists('programs','id')
                    ->where('tenant_id',$user->tenant_id)
                    ->where('user_id',$user->id)],
        ]);

        $type      = $data['type'];
        $programId = $data['program_id'] ?? null;

        $fileName = "laporan-{$type}-".now()->format('Y-m-d').".csv";
        $headers  = [
            "Content-Type"        => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
        ];

        if ($type === 'scores') {
            $columns = ['Siswa','Program','Tugas','Nilai'];

            $callback = function() use ($columns,$user,$programId) {
                $out = fopen('php://output','w');
                fputcsv($out,$columns,';');

                Score::with(['student:id,name','program:id,title,user_id,tenant_id','assignment:id,title'])
                    ->whereHas('program', fn($q) =>
                        $q->where('user_id',$user->id)
                          ->where('tenant_id',$user->tenant_id))
                    ->when($programId, fn($q) => $q->where('program_id',$programId))
                    ->chunk(200, function($scores) use ($out) {
                        foreach ($scores as $score) {
                            fputcsv($out,[
                                $score->student->name ?? 'N/A',
                                $score->program->title ?? 'N/A',
                                $score->assignment->title ?? 'N/A',
                                $score->score,
                            ],';');
                        }
                    });

                fclose($out);
            };
        } else {
            // Placeholder untuk ekspor absensi
            $columns = ['Absensi belum tersedia'];
            $callback = function() use ($columns) {
                $out = fopen('php://output','w');
                fputcsv($out,$columns,';');
                fclose($out);
            };
        }

        return response()->stream($callback,200,$headers);
    }
}
