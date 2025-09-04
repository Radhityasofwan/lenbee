<?php

namespace App\Listeners;

use App\Events\MaterialRead;
use App\Services\MissionEvaluator;

class EvaluateMissionsOnMaterialRead
{
    public function __construct(private MissionEvaluator $evaluator) {}

    public function handle(MaterialRead $event): void
    {
        $this->evaluator->onMaterialRead($event->user, $event->materialId);
    }
}
