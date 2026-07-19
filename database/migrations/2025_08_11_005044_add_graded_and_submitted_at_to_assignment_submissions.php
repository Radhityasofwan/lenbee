<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('assignment_submissions', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('content')->index();
            }
            if (! Schema::hasColumn('assignment_submissions', 'graded_at')) {
                $table->timestamp('graded_at')->nullable()->after('feedback')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('assignment_submissions', 'graded_at')) {
                $table->dropColumn('graded_at');
            }
            if (Schema::hasColumn('assignment_submissions', 'submitted_at')) {
                $table->dropColumn('submitted_at');
            }
        });
    }
};
