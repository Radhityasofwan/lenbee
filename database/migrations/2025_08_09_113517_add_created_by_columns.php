<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'programs',
            'materials',
            'assignments',
            'schedules',
            'scores',
            'attendances',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'created_by')) {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($table) {
                    if (Schema::hasColumn($table, 'tenant_id')) {
                        $tableBlueprint->unsignedBigInteger('created_by')->nullable()->after('tenant_id');
                    } else {
                        $tableBlueprint->unsignedBigInteger('created_by')->nullable();
                    }
                    $tableBlueprint->foreign('created_by')->references('id')->on('users')->onDelete('set null');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'programs',
            'materials',
            'assignments',
            'schedules',
            'scores',
            'attendances',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'created_by')) {
                Schema::table($table, function (Blueprint $tableBlueprint) {
                    $tableBlueprint->dropForeign(['created_by']);
                    $tableBlueprint->dropColumn('created_by');
                });
            }
        }
    }
};
