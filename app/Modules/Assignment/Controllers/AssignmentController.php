<?php

namespace App\Modules\Assignment\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Program;
use App\Modules\Assignment\Requests\StoreAssignmentRequest;
use App\Modules\Assignment\Requests\UpdateAssignmentRequest;
use App\Modules\Assignment\Requests\SubmitAssignmentRequest;
use App\Modules\Assignment\Requests\GradeAssignmentRequest;
use App\Modules\Assignment\Services\AssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function __construct(
        private AssignmentService $assignmentService
    ) {
        $this->middleware(['auth', 'verified', 'tenant']);
    }

    /**
     * Display a listing of assignments for a program.
     */
    public function index(Program $program): View
    {
        $this->authorize('view', $program);

        $assignments = $this->assignmentService->getProgramAssignments($program);

        return view('assignments.index', compact('program', 'assignments'));
    }

    /**
     * Show the form for creating a new assignment.
     */
    public function create(Program $program): View
    {
        $this->authorize('manageContent', $program);

        $materials = $program->materials()->orderBy('order')->get();

        return view('assignments.create', compact('program', 'materials'));
    }

    /**
     * Store a newly created assignment.
     */
    public function store(StoreAssignmentRequest $request, Program $program): RedirectResponse
    {
        $this->authorize('manageContent', $program);

        $assignment = $this->assignmentService->createAssignment($program, $request->validated());

        return redirect()
            ->route('programs.assignments.show', [$program, $assignment])
            ->with('success', 'Tugas berhasil dibuat.');
    }

    /**
     * Display the specified assignment.
     */
    public function show(Program $program, Assignment $assignment): View
    {
        $this->authorize('view', $assignment);

        $assignment = $this->assignmentService->getAssignmentWithDetails($assignment);
        $userSubmission = null;

        if (auth()->user()->isStudent()) {
            $userSubmission = $assignment->getSubmissionByStudent(auth()->user());
        }

        return view('assignments.show', compact('program', 'assignment', 'userSubmission'));
    }

    /**
     * Show the form for editing the assignment.
     */
    public function edit(Program $program, Assignment $assignment): View
    {
        $this->authorize('update', $assignment);

        $materials = $program->materials()->orderBy('order')->get();

        return view('assignments.edit', compact('program', 'assignment', 'materials'));
    }

    /**
     * Update the specified assignment.
     */
    public function update(UpdateAssignmentRequest $request, Program $program, Assignment $assignment): RedirectResponse
    {
        $this->authorize('update', $assignment);

        $this->assignmentService->updateAssignment($assignment, $request->validated());

        return redirect()
            ->route('programs.assignments.show', [$program, $assignment])
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /**
     * Remove the specified assignment.
     */
    public function destroy(Program $program, Assignment $assignment): RedirectResponse
    {
        $this->authorize('delete', $assignment);

        $this->assignmentService->deleteAssignment($assignment);

        return redirect()
            ->route('programs.assignments.index', $program)
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Show assignment submission form.
     */
    public function submit(Program $program, Assignment $assignment): View
    {
        $this->authorize('submit', $assignment);

        $existingSubmission = $assignment->getSubmissionByStudent(auth()->user());

        return view('assignments.submit', compact('program', 'assignment', 'existingSubmission'));
    }

    /**
     * Store assignment submission.
     */
    public function storeSubmission(SubmitAssignmentRequest $request, Program $program, Assignment $assignment): RedirectResponse
    {
        $this->authorize('submit', $assignment);

        $this->assignmentService->submitAssignment($assignment, auth()->user(), $request->validated());

        return redirect()
            ->route('programs.assignments.show', [$program, $assignment])
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    /**
     * Display assignment submissions for grading.
     */
    public function submissions(Program $program, Assignment $assignment): View
    {
        $this->authorize('viewSubmissions', $assignment);

        $submissions = $this->assignmentService->getAssignmentSubmissions($assignment);

        return view('assignments.submissions', compact('program', 'assignment', 'submissions'));
    }

    /**
     * Show grading form for a submission.
     */
    public function grade(Program $program, Assignment $assignment, AssignmentSubmission $submission): View
    {
        $this->authorize('grade', $assignment);

        return view('assignments.grade', compact('program', 'assignment', 'submission'));
    }

    /**
     * Store grade for a submission.
     */
    public function storeGrade(GradeAssignmentRequest $request, Program $program, Assignment $assignment, AssignmentSubmission $submission): RedirectResponse
    {
        $this->authorize('grade', $assignment);

        $this->assignmentService->gradeSubmission($submission, $request->validated());

        return redirect()
            ->route('programs.assignments.submissions', [$program, $assignment])
            ->with('success', 'Nilai berhasil diberikan.');
    }

    /**
     * Download submission file.
     */
    public function downloadSubmission(Program $program, Assignment $assignment, AssignmentSubmission $submission)
    {
        $this->authorize('viewSubmissions', $assignment);

        return $this->assignmentService->downloadSubmission($submission);
    }

    /**
     * Export assignment statistics.
     */
    public function export(Program $program, Assignment $assignment)
    {
        $this->authorize('export', $assignment);

        return $this->assignmentService->exportAssignmentData($assignment);
    }
}

