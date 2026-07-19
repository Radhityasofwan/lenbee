<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF');

        // Bersihkan sisa tabel _old_fix jika ada
        $oldFixTables = DB::select("
            SELECT name FROM sqlite_master
            WHERE type='table' AND name LIKE '%_old_fix'
        ");

        foreach ($oldFixTables as $t) {
            $name = $t->name;
            $base = substr($name, 0, -8);
            if ($base && Schema::hasTable($base)) {
                DB::statement('DROP TABLE "' . $name . '"');
            } elseif ($base) {
                DB::statement('ALTER TABLE "' . $name . '" RENAME TO "' . $base . '"');
            }
        }

        $tables = DB::select("
            SELECT name, sql
            FROM sqlite_master
            WHERE type='table'
              AND sql IS NOT NULL
              AND name NOT LIKE 'sqlite_%'
              AND (sql LIKE '%users_old%' OR sql LIKE '%_old_fix%')
        ");

        foreach ($tables as $t) {
            $table = $t->name;
            $createSql = (string) $t->sql;

            if (in_array($table, ['users', 'users_old'], true)) {
                continue;
            }

            if (!Schema::hasTable($table)) {
                continue;
            }

            $fixedCreateSql = str_replace(['users_old', '_old_fix'], ['users', ''], $createSql);

            $cols = DB::select("PRAGMA table_info(\"{$table}\")");
            $colNames = array_map(fn ($c) => $c->name, $cols);
            if (empty($colNames)) {
                continue;
            }
            $colList = '"' . implode('","', $colNames) . '"';

            $indexes = DB::select(
                "SELECT name, sql
                 FROM sqlite_master
                 WHERE type='index' AND tbl_name=? AND sql IS NOT NULL",
                [$table]
            );

            foreach ($indexes as $idx) {
                DB::statement('DROP INDEX IF EXISTS "' . $idx->name . '"');
            }

            $temp = $table . '__fix';
            DB::statement('DROP TABLE IF EXISTS "' . $temp . '"');

            $pattern = '/^CREATE TABLE\\s+(IF NOT EXISTS\\s+)?\"?'
                . preg_quote($table, '/')
                . '\"?/i';
            $fixedCreateSql = preg_replace($pattern, 'CREATE TABLE "' . $temp . '"', $fixedCreateSql, 1);

            DB::statement($fixedCreateSql);

            DB::statement(
                "INSERT INTO \"{$temp}\" ({$colList})
                 SELECT {$colList} FROM \"{$table}\""
            );

            DB::statement('DROP TABLE "' . $table . '"');
            DB::statement('ALTER TABLE "' . $temp . '" RENAME TO "' . $table . '"');

            foreach ($indexes as $idx) {
                $idxSql = str_replace(['users_old', '_old_fix'], ['users', ''], (string) $idx->sql);
                DB::statement($idxSql);
            }
        }

        DB::statement('PRAGMA foreign_keys=ON');
    }

    public function down(): void
    {
        // No safe rollback
    }
};
