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

        // 1) assignments: tenant_id berasal dari programs.tenant_id
        if (Schema::hasTable('assignments') && !Schema::hasColumn('assignments', 'tenant_id')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });

            // Backfill dari programs
            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE assignments
                    SET tenant_id = (
                        SELECT tenant_id FROM programs WHERE programs.id = assignments.program_id
                    )
                ");
            } else {
                DB::statement("
                    UPDATE assignments a
                    JOIN programs p ON p.id = a.program_id
                    SET a.tenant_id = p.tenant_id
                ");
            }
        }

        // 2) materials: tenant_id berasal dari programs.tenant_id
        if (Schema::hasTable('materials') && !Schema::hasColumn('materials', 'tenant_id')) {
            Schema::table('materials', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });

            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE materials
                    SET tenant_id = (
                        SELECT tenant_id FROM programs WHERE programs.id = materials.program_id
                    )
                ");
            } else {
                DB::statement("
                    UPDATE materials m
                    JOIN programs p ON p.id = m.program_id
                    SET m.tenant_id = p.tenant_id
                ");
            }
        }

        // 3) submissions: jika belum ada tenant_id, ambil dari assignments.tenant_id
        if (Schema::hasTable('submissions') && !Schema::hasColumn('submissions', 'tenant_id')) {
            Schema::table('submissions', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });

            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE submissions
                    SET tenant_id = (
                        SELECT tenant_id FROM assignments WHERE assignments.id = submissions.assignment_id
                    )
                ");
            } else {
                DB::statement("
                    UPDATE submissions s
                    JOIN assignments a ON a.id = s.assignment_id
                    SET s.tenant_id = a.tenant_id
                ");
            }
        }

        // 4) schedules: kalau belum ada, isi dari programs.tenant_id
        if (Schema::hasTable('schedules') && !Schema::hasColumn('schedules', 'tenant_id')) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });

            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE schedules
                    SET tenant_id = (
                        SELECT tenant_id FROM programs WHERE programs.id = schedules.program_id
                    )
                ");
            } else {
                DB::statement("
                    UPDATE schedules sc
                    JOIN programs p ON p.id = sc.program_id
                    SET sc.tenant_id = p.tenant_id
                ");
            }
        }

        // 5) attendances: kalau belum ada, isi dari schedules.tenant_id
        if (Schema::hasTable('attendances') && !Schema::hasColumn('attendances', 'tenant_id')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });

            if ($driver === 'sqlite') {
                DB::statement("
                    UPDATE attendances
                    SET tenant_id = (
                        SELECT tenant_id FROM schedules WHERE schedules.id = attendances.schedule_id
                    )
                ");
            } else {
                DB::statement("
                    UPDATE attendances atd
                    JOIN schedules sc ON sc.id = atd.schedule_id
                    SET atd.tenant_id = sc.tenant_id
                ");
            }
        }
    }

    public function down(): void
    {
        foreach (['assignments','materials','submissions','schedules','attendances'] as $t) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, 'tenant_id')) {
                Schema::table($t, function (Blueprint $table) {
                    $table->dropIndex([$table->getTable().'_tenant_id_index']); // ignore jika tidak ada
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
