<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Index gabungan untuk filter by tenant & tanggal
            $table->index(['tenant_id', 'start_time'], 'idx_tenant_start_time');

            // Index tambahan untuk filter lain
            $table->index('program_id', 'idx_program_id');
            $table->index('teacher_id', 'idx_teacher_id');
            $table->index('student_id', 'idx_student_id');
            $table->index('type', 'idx_type');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropIndex('idx_tenant_start_time');
            $table->dropIndex('idx_program_id');
            $table->dropIndex('idx_teacher_id');
            $table->dropIndex('idx_student_id');
            $table->dropIndex('idx_type');
        });
    }
};
