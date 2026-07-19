<?php

namespace App\Listeners\Mission;

use App\Events\ScheduleAttended;
use App\Services\Missions\MissionEvaluator;

class OnScheduleAttended
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(ScheduleAttended $event): void
    {
        $attendance = $event->attendance->loadMissing(['student', 'schedule.program']);
        $user   = $attendance->student;          // User model (student)
        $program= $attendance->schedule?->program;

        if (!$user) return;

        $context = [
            'type'     => 'attendance',
            'program_id' => $program?->id,
            'schedule_id'=> $attendance->schedule_id,
            'status'     => $attendance->status,
        ];

        $this->evaluator->evaluateForUser($user, $context);
    }
}
