<?php

namespace App\Modules\Assignment\Services;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Program;
use App\Models\Score;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class AssignmentService
{
    /**
     * Get all assignments for a program.
     */
    public function getProgramAssignments(Program $program): Collection
    {
        return $program->assignments()
            ->with(['teacher', 'material', 'submissions'])
            ->latest()
            ->get();
    }

    /**
     * Get assignment with detailed information.
     */
    public function getAssignmentWithDetails(Assignment $assignment): Assignment
    {
        return $assignment->load([
            'program',
            'material',
            'teacher',
            'submissions.student',
            'scores.student'
        ]);
    }

    /**
     * Create a new assignment.
     */
    public function createAssignment(Program $program, array $data): Assignment
    {
        $data['program_id'] = $program->id;
        $data['teacher_id'] = Auth::id();

        return Assignment::create($data);
    }

    /**
     * Update an existing assignment.
     */
    public function updateAssignment(Assignment $assignment, array $data): Assignment
    {
        $assignment->update($data);

        return $assignment->fresh();
    }

    /**
     * Delete an assignment.
     */
    public function deleteAssignment(Assignment $assignment): bool
    {
        // Delete all related submissions and their files
        foreach ($assignment->submissions as $submission) {
            $this->deleteSubmissionFiles($submission);
        }

        return $assignment->delete();
    }

    /**
     * Submit an assignment.
     */
    public function submitAssignment(Assignment $assignment, User $student, array $data): AssignmentSubmission
    {
        // Check if student already has a submission
        $submission = $assignment->getSubmissionByStudent($student);

        if ($submission) {
            // Update existing submission
            $this->updateSubmission($submission, $data);
        } else {
            // Create new submission
            $submission = $this->createSubmission($assignment, $student, $data);
        }

        // Mark as completed if submitted
        if (isset($data['submit']) && $data['submit']) {
            $submission->markAsCompleted();
        }

        return $submission;
    }

    /**
     * Create a new submission.
     */
    private function createSubmission(Assignment $assignment, User $student, array $data): AssignmentSubmission
    {
        $submissionData = [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'status' => 'in_progress',
        ];

        if (\App\Support\SchemaCache::hasColumn((new AssignmentSubmission)->getTable(), 'tenant_id')) {
            $submissionData['tenant_id'] = $assignment->tenant_id ?? $student->tenant_id ?? null;
        }

        // Handle different assignment types
        switch ($assignment->type) {
            case 'multiple_choice':
                $submissionData['content'] = json_encode($data['answers'] ?? []);
                break;
            case 'essay':
                $submissionData['content'] = $data['content'] ?? '';
                break;
            case 'file_upload':
                if (isset($data['file'])) {
                    $submissionData['content'] = $this->storeSubmissionFile($data['file']);
                }
                break;
        }

        return AssignmentSubmission::create($submissionData);
    }

    /**
     * Update an existing submission.
     */
    private function updateSubmission(AssignmentSubmission $submission, array $data): void
    {
        $updateData = [];

        // Handle different assignment types
        switch ($submission->assignment->type) {
            case 'multiple_choice':
                $updateData['content'] = json_encode($data['answers'] ?? []);
                break;
            case 'essay':
                $updateData['content'] = $data['content'] ?? '';
                break;
            case 'file_upload':
                if (isset($data['file'])) {
                    // Delete old file
                    if ($submission->content) {
                        Storage::delete($submission->content);
                    }
                    $updateData['content'] = $this->storeSubmissionFile($data['file']);
                }
                break;
        }

        $submission->update($updateData);
    }

    /**
     * Grade a submission.
     */
    public function gradeSubmission(AssignmentSubmission $submission, array $data): void
    {
        $submission->grade($data['grade'], $data['feedback'] ?? null);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'assignment_graded',
            Auth::user(),
            Auth::user()->tenant,
            [
                'assignment_id' => $submission->assignment_id,
                'assignment_title' => $submission->assignment->title,
                'student_id' => $submission->student_id,
                'student_name' => $submission->student->name,
                'grade' => $data['grade'],
            ]
        );
    }

    /**
     * Get assignment submissions.
     */
    public function getAssignmentSubmissions(Assignment $assignment): Collection
    {
        return $assignment->submissions()
            ->with(['student'])
            ->latest()
            ->get();
    }

    /**
     * Store submission file.
     */
    private function storeSubmissionFile($file): string
    {
        return $file->store('assignments/submissions', 'public');
    }

    /**
     * Delete submission files.
     */
    private function deleteSubmissionFiles(AssignmentSubmission $submission): void
    {
        if ($submission->assignment->type === 'file_upload' && $submission->content) {
            Storage::delete($submission->content);
        }
    }

    /**
     * Download submission file.
     */
    public function downloadSubmission(AssignmentSubmission $submission): Response
    {
        if ($submission->assignment->type !== 'file_upload' || !$submission->content) {
            abort(404, 'File tidak ditemukan.');
        }

        if (!Storage::exists($submission->content)) {
            abort(404, 'File tidak ditemukan.');
        }

        $fileName = $submission->student->name . '_' . $submission->assignment->title;
        $extension = pathinfo($submission->content, PATHINFO_EXTENSION);

        return Storage::download($submission->content, $fileName . '.' . $extension);
    }

    /**
     * Get assignment statistics.
     */
    public function getAssignmentStatistics(Assignment $assignment): array
    {
        $totalSubmissions = $assignment->submissions()->count();
        $gradedSubmissions = $assignment->submissions()->where('status', 'graded')->count();
        $pendingSubmissions = $assignment->submissions()
            ->whereIn('status', ['submitted','completed'])
            ->count();
        $averageScore = $assignment->submissions()->whereNotNull('grade')->avg('grade') ?? 0;

        return [
            'total_submissions' => $totalSubmissions,
            'graded_submissions' => $gradedSubmissions,
            'pending_submissions' => $pendingSubmissions,
            'average_score' => round($averageScore, 2),
            'grading_progress' => $totalSubmissions > 0 ? round(($gradedSubmissions / $totalSubmissions) * 100, 2) : 0,
        ];
    }

    /**
     * Export assignment data.
     */
    public function exportAssignmentData(Assignment $assignment)
    {
        $submissions = $this->getAssignmentSubmissions($assignment);
        
        $csvData = [];
        $csvData[] = ['Nama Siswa', 'Status', 'Nilai', 'Tanggal Pengumpulan', 'Tanggal Dinilai', 'Feedback'];

        foreach ($submissions as $submission) {
            $csvData[] = [
                $submission->student->name,
                $submission->status_display_name,
                $submission->grade ?? '-',
                $submission->submitted_at ? $submission->submitted_at->format('d/m/Y H:i') : '-',
                $submission->graded_at ? $submission->graded_at->format('d/m/Y H:i') : '-',
                $submission->feedback ?? '-',
            ];
        }

        $filename = 'assignment_' . $assignment->id . '_' . now()->format('Y-m-d') . '.csv';
        
        $handle = fopen('php://temp', 'w+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get assignments for a specific student.
     */
    public function getStudentAssignments(User $student, Program $program = null): Collection
    {
        $query = Assignment::with(['program', 'teacher', 'submissions' => function ($q) use ($student) {
            $q->where('student_id', $student->id);
        }]);

        if ($program) {
            $query->where('program_id', $program->id);
        } else {
            $query->whereHas('program', function ($q) use ($student) {
                $q->where('tenant_id', $student->tenant_id);
            });
        }

        return $query->latest()->get();
    }

    /**
     * Get overdue assignments for a student.
     */
    public function getOverdueAssignments(User $student): Collection
    {
        return Assignment::whereHas('program', function ($q) use ($student) {
            $q->where('tenant_id', $student->tenant_id);
        })
        ->where('due_date', '<', now())
        ->whereDoesntHave('submissions', function ($q) use ($student) {
            $q->where('student_id', $student->id)
              ->whereNotNull('submitted_at');
        })
        ->with(['program', 'teacher'])
        ->get();
    }

    /**
     * Get upcoming assignments for a student.
     */
    public function getUpcomingAssignments(User $student, int $days = 7): Collection
    {
        return Assignment::whereHas('program', function ($q) use ($student) {
            $q->where('tenant_id', $student->tenant_id);
        })
        ->where('due_date', '>', now())
        ->where('due_date', '<=', now()->addDays($days))
        ->whereDoesntHave('submissions', function ($q) use ($student) {
            $q->where('student_id', $student->id)
              ->whereNotNull('submitted_at');
        })
        ->with(['program', 'teacher'])
        ->orderBy('due_date')
        ->get();
    }
}

