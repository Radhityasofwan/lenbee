<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Drop unique constraint agar student bisa submit ulang (multi-batch) */
    public function up(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            try {
                $table->dropUnique('asub_unique_tenant_assignment_student');
            } catch (\Throwable) {}
        });
    }

    public function down(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->unique(['tenant_id','assignment_id','student_id'], 'asub_unique_tenant_assignment_student');
        });
    }
};
