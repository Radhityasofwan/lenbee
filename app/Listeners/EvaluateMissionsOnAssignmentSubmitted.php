<?php

namespace App\Listeners;

use App\Events\AssignmentSubmitted;
use App\Services\MissionEvaluator;

class EvaluateMissionsOnAssignmentSubmitted
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(AssignmentSubmitted $event): void
    {
        $this->evaluator->onAssignmentSubmitted($event->submission);
    }
}
