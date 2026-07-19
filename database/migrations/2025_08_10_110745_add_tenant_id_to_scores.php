<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $driver = DB::getDriverName();

        Schema::table('scores', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable()->after('student_id')->index();
        });

        // Backfill dari users.tenant_id
        if ($driver === 'sqlite') {
            DB::statement('
                UPDATE scores
                SET tenant_id = (
                    SELECT tenant_id FROM users WHERE users.id = scores.student_id
                )
                WHERE tenant_id IS NULL
            ');
        } else {
            DB::statement('
                UPDATE scores s
                JOIN users u ON u.id = s.student_id
                SET s.tenant_id = u.tenant_id
                WHERE s.tenant_id IS NULL
            ');
        }

        // (opsional) Strict:
        // Schema::table('scores', function (Blueprint $table) {
        //     $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
        // });
    }

    public function down(): void
    {
        Schema::table('scores', function (Blueprint $table) {
            $table->dropColumn('tenant_id');
        });
    }
};
