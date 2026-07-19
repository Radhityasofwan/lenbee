<?php

namespace App\Listeners;

use App\Events\MaterialRead;
use App\Models\ActivityLog;
use App\Models\Material;
use App\Services\MissionEvaluator;

class EvaluateMissionsOnMaterialRead
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(MaterialRead $event): void
    {
        // Track material as completed for mission progress
        if (\App\Support\SchemaCache::hasTable('material_reads')) {
            \Illuminate\Support\Facades\DB::table('material_reads')->updateOrInsert(
                ['user_id' => $event->user->id, 'material_id' => $event->materialId],
                ['completed_at' => now(), 'updated_at' => now()]
            );
        }

        // Catat aktivitas
        if (\App\Support\SchemaCache::hasTable('activity_logs')) {
            $material = Material::query()
                ->with('program:id,title')
                ->select('id', 'title', 'program_id')
                ->find($event->materialId);

            if ($material) {
                ActivityLog::logActivity(
                    'material_viewed',
                    $event->user,
                    $event->user?->tenant,
                    [
                        'material_id' => $material->id,
                        'material_title' => $material->title,
                        'program_id' => $material->program_id,
                        'program_title' => $material->program?->title,
                    ]
                );
            }
        }

        $this->evaluator->onMaterialRead($event->user, $event->materialId);
    }
}
