<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('attendances') || !Schema::hasColumn('attendances','status')) return;
        if (DB::getDriverName() === 'sqlite') return;

        DB::statement("
            ALTER TABLE `attendances`
            MODIFY `status` VARCHAR(20) NOT NULL DEFAULT 'booked'
        ");
    }

    public function down(): void
    {
        if (!Schema::hasTable('attendances') || !Schema::hasColumn('attendances','status')) return;
        if (DB::getDriverName() === 'sqlite') return;

        // Sesuaikan dengan tipe lama kamu (contoh: TINYINT(1))
        DB::statement("
            ALTER TABLE `attendances`
            MODIFY `status` TINYINT(1) NOT NULL DEFAULT 0
        ");
    }
};
