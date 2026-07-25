<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('assignment_submissions', 'answer_upload_count')) {
                $table->tinyInteger('answer_upload_count')->unsigned()->default(0)->after('answer_file_path');
            }
            if (! Schema::hasColumn('assignment_submissions', 'override_upload_limit')) {
                $table->boolean('override_upload_limit')->default(false)->after('answer_upload_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('assignment_submissions', 'answer_upload_count')) {
                $table->dropColumn('answer_upload_count');
            }
            if (Schema::hasColumn('assignment_submissions', 'override_upload_limit')) {
                $table->dropColumn('override_upload_limit');
            }
        });
    }
};
