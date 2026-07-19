<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('assignments') && !Schema::hasColumn('assignments', 'level')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->enum('level', ['basic','intermediate','advance'])->nullable()->after('type');
                $table->index('level');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('assignments') && Schema::hasColumn('assignments', 'level')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dropIndex(['level']);
                $table->dropColumn('level');
            });
        }
    }
};
