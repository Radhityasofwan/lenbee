<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Make title nullable (auto-generated if empty)
            $table->string('title')->nullable()->change();
            // Make program_id nullable (optional)
            if (Schema::hasColumn('schedules', 'program_id')) {
                $table->foreignId('program_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        // No structural changes needed for rollback
    }
};
