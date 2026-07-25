<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('assignments') && ! Schema::hasColumn('assignments', 'paper_file_path')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->string('paper_file_path')->nullable()->after('description');
            });
        }

        if (Schema::hasTable('assignment_submissions') && ! Schema::hasColumn('assignment_submissions', 'answer_file_path')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->string('answer_file_path')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('assignments', 'paper_file_path')) {
            Schema::table('assignments', fn (Blueprint $t) => $t->dropColumn('paper_file_path'));
        }
        if (Schema::hasColumn('assignment_submissions', 'answer_file_path')) {
            Schema::table('assignment_submissions', fn (Blueprint $t) => $t->dropColumn('answer_file_path'));
        }
    }
};
