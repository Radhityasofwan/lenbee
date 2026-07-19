<?php

namespace App\Listeners;

use App\Events\AssignmentGraded;
use App\Services\MissionEvaluator;
use App\Services\ProgramCompletionService;

class EvaluateMissionsOnAssignmentGraded
{
    public function __construct(
        private MissionEvaluator $evaluator,
        private ProgramCompletionService $programCompletion
    ) {}

    public function handle(AssignmentGraded $event): void
    {
        $submission = $event->submission;
        $this->evaluator->onAssignmentGraded($submission);

        $submission->loadMissing(['student', 'assignment.program']);
        $student = $submission->student;
        $program = $submission->assignment?->program;

        if ($student && $program) {
            $this->programCompletion->checkAndDispatch($student, $program);
        }
    }
}
