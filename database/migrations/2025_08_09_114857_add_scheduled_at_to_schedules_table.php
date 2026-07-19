<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (!Schema::hasTable('schedules')) {
            return;
        }

        // 1) Tambahkan kolom scheduled_at jika belum ada
        if (!Schema::hasColumn('schedules', 'scheduled_at')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->dateTime('scheduled_at')->nullable()->after('program_id');
                $table->index('scheduled_at');
            });
        }

        // 2) Backfill berurutan agar data terisi sebaik mungkin
        // a) dari start_at (datetime penuh)
        if (Schema::hasColumn('schedules','start_at')) {
            DB::statement("
                UPDATE schedules
                SET scheduled_at = start_at
                WHERE scheduled_at IS NULL
                  AND start_at IS NOT NULL
            ");
        }

        // b) dari start_time (bisa TIME atau DATETIME) -> ambil TIME-nya
        if (Schema::hasColumn('schedules','start_time')) {
            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE schedules
                    SET scheduled_at = date('now') || ' ' || time(start_time)
                    WHERE scheduled_at IS NULL
                      AND start_time IS NOT NULL
                ");
            } else {
                DB::statement("
                    UPDATE schedules
                    SET scheduled_at = CONCAT(CURDATE(), ' ', TIME(start_time))
                    WHERE scheduled_at IS NULL
                      AND start_time IS NOT NULL
                ");
            }
        }

        // c) dari date (DATE) -> set jam 00:00:00
        if (Schema::hasColumn('schedules','date')) {
            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE schedules
                    SET scheduled_at = date || ' 00:00:00'
                    WHERE scheduled_at IS NULL
                      AND date IS NOT NULL
                ");
            } else {
                DB::statement("
                    UPDATE schedules
                    SET scheduled_at = CONCAT(date, ' 00:00:00')
                    WHERE scheduled_at IS NULL
                      AND date IS NOT NULL
                ");
            }
        }

        // d) fallback terakhir -> isi NOW() biar tidak ada NULL
        if ($driver === 'sqlite') {
            DB::statement("
                UPDATE schedules
                SET scheduled_at = datetime('now')
                WHERE scheduled_at IS NULL
            ");
        } else {
            DB::statement("
                UPDATE schedules
                SET scheduled_at = NOW()
                WHERE scheduled_at IS NULL
            ");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('schedules')) {
            return;
        }

        if (Schema::hasColumn('schedules', 'scheduled_at')) {
            Schema::table('schedules', function (Blueprint $table) {
                // Drop index kalau ada (abaikan jika tidak ada)
                try { $table->dropIndex(['scheduled_at']); } catch (\Throwable $e) {}
                $table->dropColumn('scheduled_at');
            });
        }
    }
};
