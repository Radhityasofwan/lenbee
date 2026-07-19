<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'hourly_rate')) {
                $table->decimal('hourly_rate', 10, 2)->nullable()->after('location');
            }
            if (!Schema::hasColumn('schedules', 'session_report')) {
                $table->text('session_report')->nullable()->after('hourly_rate');
            }
            if (!Schema::hasColumn('schedules', 'status')) {
                $table->string('status')->default('scheduled')->after('session_report');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['hourly_rate', 'session_report', 'status']);
        });
    }
};
