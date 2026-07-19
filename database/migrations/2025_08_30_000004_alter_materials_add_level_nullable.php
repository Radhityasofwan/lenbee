<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('materials') && !Schema::hasColumn('materials', 'level')) {
            Schema::table('materials', function (Blueprint $table) {
                $table->enum('level', ['basic','intermediate','advance'])->nullable()->after('title');
                $table->index('level');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('materials') && Schema::hasColumn('materials', 'level')) {
            Schema::table('materials', function (Blueprint $table) {
                $table->dropIndex(['level']);
                $table->dropColumn('level');
            });
        }
    }
};
