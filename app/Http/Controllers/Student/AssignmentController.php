<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Assignment, AssignmentSubmission, AssignmentAnswer};
use App\Services\AssignmentGrader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\AssignmentSubmitted;
use App\Events\AssignmentGraded;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();

        $query = $student->assignmentsAsStudent()->with('program');

        if ($q = $request->get('q')) {
            $query->where('title', 'like', "%{$q}%");
        }

        $assignments = $query->orderBy('due_date', 'desc')->paginate(15)->withQueryString();

        $submissions = AssignmentSubmission::query()
            ->where('student_id', $student->id)
            ->whereIn('assignment_id', $assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        return view('student.assignments.index', compact('assignments', 'submissions', 'q'));
    }

    public function show(Assignment $assignment)
    {
        abort_unless($assignment->students()->where('user_id', Auth::id())->exists(), 403);

        $student = Auth::user();
        
        $assignment->load(['program', 'questions.options']);
        
        $submission = $assignment->submissions()->firstOrCreate(
            ['student_id' => $student->id],
            ['tenant_id' => $student->tenant_id, 'status' => 'in_progress']
        );

        $submission->load('answers');

        return view('student.assignments.work', compact('assignment', 'submission'));
    }

    public function submit(Assignment $assignment, Request $request, AssignmentGrader $grader)
    {
        abort_unless($assignment->students()->where('user_id', Auth::id())->exists(), 403);
        
        $student = Auth::user();
        $submission = $assignment->submissions()->where('student_id', $student->id)->firstOrFail();

        foreach ($assignment->questions as $q) {
            $payload = [];
            if (in_array($q->type, ['multiple_choice', 'true_false', 'matching'])) {
                $payload['selected_option_ids'] = $request->input("q.{$q->id}.options", []);
            } elseif ($q->type === 'file_upload' && $file = $request->file("q.{$q->id}.file")) {
                $payload['answer_file_path'] = $file->store('assignment_uploads', 'public');
            } else {
                $payload['answer_text'] = $request->input("q.{$q->id}.text");
            }
            
            if (!empty(array_filter($payload))) {
                 $submission->answers()->updateOrCreate(['question_id' => $q->id], $payload);
            }
        }

        $submission->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Dispatch event → evaluasi mission (submit + grading otomatis)
        event(new AssignmentSubmitted($submission));

        $grader->grade($submission);

        // Dispatch event → evaluasi mission dengan nilai
        event(new AssignmentGraded($submission));

        return redirect()
            ->route('student.assignments.result', $assignment->id)
            ->with('success', 'Tugas berhasil dikirim. Skor otomatis telah diproses.');
    }

    public function result(Assignment $assignment)
    {
        abort_unless($assignment->students()->where('user_id', Auth::id())->exists(), 403);

        $student = Auth::user();
        
        $submission = $assignment->submissions()
            ->with(['answers.question.options'])
            ->where('student_id', $student->id)
            ->firstOrFail();

        return view('student.assignments.result', compact('assignment', 'submission'));
    }
}
