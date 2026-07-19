<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('attendances')) return;
        if (! Schema::hasColumn('attendances', 'recorded_at')) return;
        if (DB::getDriverName() === 'sqlite') return;

        // MySQL 5.7/8: set NOT NULL + DEFAULT CURRENT_TIMESTAMP
        DB::statement("
            ALTER TABLE `attendances`
            MODIFY `recorded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ");
    }

    public function down(): void
    {
        if (! Schema::hasTable('attendances')) return;
        if (! Schema::hasColumn('attendances', 'recorded_at')) return;
        if (DB::getDriverName() === 'sqlite') return;

        // Rollback: hapus default (sesuaikan dengan kondisi awal kamu)
        DB::statement("
            ALTER TABLE `attendances`
            MODIFY `recorded_at` TIMESTAMP NOT NULL
        ");
        // Jika sebelumnya NULL boleh, pakai:
        // DB::statement("ALTER TABLE `attendances` MODIFY `recorded_at` TIMESTAMP NULL");
    }
};
