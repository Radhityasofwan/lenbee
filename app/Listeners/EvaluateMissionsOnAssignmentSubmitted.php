<?php

namespace App\Listeners;

use App\Events\AssignmentSubmitted;
use App\Services\MissionEvaluator;
use App\Services\ProgramCompletionService;

class EvaluateMissionsOnAssignmentSubmitted
{
    public function __construct(
        private MissionEvaluator $evaluator,
        private ProgramCompletionService $programCompletion
    ) {}

    public function handle(AssignmentSubmitted $event): void
    {
        $submission = $event->submission;
        $this->evaluator->onAssignmentSubmitted($submission);

        $submission->loadMissing(['student', 'assignment.program']);
        $student = $submission->student;
        $program = $submission->assignment?->program;

        if ($student && $program) {
            $this->programCompletion->checkAndDispatch($student, $program);
        }
    }
}
