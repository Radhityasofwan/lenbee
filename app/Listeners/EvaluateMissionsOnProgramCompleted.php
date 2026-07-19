<?php

namespace App\Listeners;

use App\Events\ProgramCompleted;
use App\Models\ActivityLog;
use App\Services\MissionEvaluator;

class EvaluateMissionsOnProgramCompleted
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(ProgramCompleted $event): void
    {
        // log aktivitas program selesai
        if (\App\Support\SchemaCache::hasTable('activity_logs')) {
            ActivityLog::logActivity(
                'program_completed',
                $event->user,
                $event->user->tenant,
                [
                    'program_id' => $event->program->id,
                    'program_title' => $event->program->title ?? $event->program->name,
                ]
            );
        }

        // evaluasi misi yang relevan
        $this->evaluator->evaluateForUser($event->user);
    }
}
