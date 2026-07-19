<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Trait for models that have level-based access control.
 * Student's level from classroom_user pivot determines access.
 * Level order: basic(0) → intermediate(1) → advance(2)
 */
trait HasLevelAccess
{
    /**
     * Check if this item is unlocked for the given user.
     * For non-students, always returns true.
     */
    public function isUnlockedFor(User $user): bool
    {
        if (!$user->isStudent()) return true;

        $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];

        // Get the effective level of this item
        $itemLevel = $this->getEffectiveLevel();
        if (empty($itemLevel)) return true; // no level = always unlocked
        $itemIdx = $levelOrder[strtolower($itemLevel)] ?? 0;

        // Get the classroom this item belongs to (via program or direct)
        $classroomId = $this->getEffectiveClassroomId();
        if (empty($classroomId)) return $itemIdx <= 0; // no classroom = basic only

        // Get student's level in this classroom
        $studentLevel = 'basic';
        if (\App\Support\SchemaCache::hasTable('classroom_user') && \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            $sl = DB::table('classroom_user')
                ->where('user_id', $user->id)
                ->where('classroom_id', $classroomId)
                ->value('level');
            if ($sl && $sl !== '') $studentLevel = strtolower($sl);
        }

        $studentIdx = $levelOrder[$studentLevel] ?? 0;
        return $itemIdx <= $studentIdx;
    }

    /**
     * Get the effective level for this model. Override per model if needed.
     */
    protected function getEffectiveLevel(): ?string
    {
        // Check for direct level column
        if (isset($this->attributes['level']) && !empty($this->attributes['level'])) {
            return strtolower($this->attributes['level']);
        }
        // Check if program relationship exists and has level
        if (method_exists($this, 'program') && $this->program) {
            return $this->program->level ?? null;
        }
        return null;
    }

    /**
     * Get the classroom ID for this item. Override per model if needed.
     */
    protected function getEffectiveClassroomId(): ?int
    {
        // Direct classroom_id
        if (isset($this->attributes['classroom_id']) && !empty($this->attributes['classroom_id'])) {
            return (int) $this->attributes['classroom_id'];
        }
        // Via program
        if (method_exists($this, 'program') && $this->program) {
            return $this->program->classroom_id ?? null;
        }
        return null;
    }
}
