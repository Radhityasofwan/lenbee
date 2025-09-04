<?php

namespace App\Listeners;

use App\Events\AssignmentGraded;
use App\Services\MissionEvaluator;

class EvaluateMissionsOnAssignmentGraded
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(AssignmentGraded $event): void
    {
        $this->evaluator->onAssignmentGraded($event->submission);
    }
}
