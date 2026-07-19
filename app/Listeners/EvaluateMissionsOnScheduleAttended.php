<?php

namespace App\Listeners;

use App\Events\ScheduleAttended;
use App\Services\MissionEvaluator; // pastikan servicenya di namespace ini

class EvaluateMissionsOnScheduleAttended
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(ScheduleAttended $event): void
    {
        $attendance = $event->attendance->loadMissing(['student', 'schedule.program']);

        $user    = $attendance->student;
        $program = $attendance->schedule?->program;

        if (!$user) {
            return;
        }

        $context = [
            'type'        => 'attendance',
            'program_id'  => $program?->id,
            'schedule_id' => $attendance->schedule_id,
            'status'      => $attendance->status,
        ];

        $this->evaluator->evaluateForUser($user, $context);
    }
}
