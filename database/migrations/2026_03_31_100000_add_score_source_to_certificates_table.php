<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (!Schema::hasColumn('certificates', 'score_source')) {
                $table->string('score_source')->nullable()->after('score');
            }
            if (!Schema::hasColumn('certificates', 'score_assignment_id')) {
                $table->unsignedBigInteger('score_assignment_id')->nullable()->after('score_source');
            }
            if (!Schema::hasColumn('certificates', 'score_assignment_ids')) {
                $table->json('score_assignment_ids')->nullable()->after('score_assignment_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'score_assignment_ids')) {
                $table->dropColumn('score_assignment_ids');
            }
            if (Schema::hasColumn('certificates', 'score_assignment_id')) {
                $table->dropColumn('score_assignment_id');
            }
            if (Schema::hasColumn('certificates', 'score_source')) {
                $table->dropColumn('score_source');
            }
        });
    }
};
