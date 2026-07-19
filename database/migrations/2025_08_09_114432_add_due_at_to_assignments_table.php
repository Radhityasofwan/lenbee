<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignments') && !Schema::hasColumn('assignments', 'due_at')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dateTime('due_at')->nullable()->after('title');
                $table->index('due_at');
            });

            // Backfill kalau ada kolom serupa
            if (Schema::hasColumn('assignments', 'due_date')) {
                DB::statement('UPDATE assignments SET due_at = due_date WHERE due_at IS NULL');
            }
            if (Schema::hasColumn('assignments', 'deadline_at')) {
                DB::statement('UPDATE assignments SET due_at = deadline_at WHERE due_at IS NULL');
            }
            if (Schema::hasColumn('assignments', 'end_date')) {
                DB::statement('UPDATE assignments SET due_at = end_date WHERE due_at IS NULL');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignments') && Schema::hasColumn('assignments', 'due_at')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dropIndex(['due_at']);
                $table->dropColumn('due_at');
            });
        }
    }
};
