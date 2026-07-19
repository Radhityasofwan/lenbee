<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\DB;

/**
 * Trait untuk mendeteksi level siswa dan memfilter konten berdasarkan level.
 *
 * Student level berasal dari pivot classroom_user.level (di-set oleh guru).
 * Jika tidak ada level, default = 'basic'.
 */
trait HasStudentLevel
{
    /** Urutan level: basic < intermediate < advance */
    protected static array $levelOrder = ['basic' => 0, 'intermediate' => 1, 'advance' => 2];

    /** Ambil level tertinggi siswa dari semua classroom yang diikuti */
    protected function studentLevel(\App\Models\User $user): string
    {
        if (! \App\Support\SchemaCache::hasTable('classroom_user')
            || ! \App\Support\SchemaCache::hasColumn('classroom_user', 'level')) {
            return 'basic';
        }

        $levels = DB::table('classroom_user')
            ->where('user_id', (int) $user->id)
            ->whereNotNull('level')->where('level', '!=', '')
            ->pluck('level')->unique()->values()->all();

        if (empty($levels)) return 'basic';

        $order = self::$levelOrder;
        usort($levels, fn($a, $b) => ($order[$b] ?? 0) <=> ($order[$a] ?? 0));
        return strtolower($levels[0]);
    }

    /** Level yang boleh diakses siswa (semua level <= studentLevel) */
    protected function allowedLevels(\App\Models\User $user): array
    {
        $level = $this->studentLevel($user);
        $idx   = self::$levelOrder[$level] ?? 0;
        $allowed = ['basic'];
        if ($idx >= 1) $allowed[] = 'intermediate';
        if ($idx >= 2) $allowed[] = 'advance';
        return $allowed;
    }

    /** Filter query untuk kolom level (case-insensitive) */
    protected function filterByLevel($query, string $column, \App\Models\User $user): void
    {
        $allowed = $this->allowedLevels($user);
        $query->where(function ($q) use ($column, $allowed) {
            $q->whereNull($column)
              ->orWhereIn(DB::raw("LOWER({$column})"), $allowed);
        });
    }
}
