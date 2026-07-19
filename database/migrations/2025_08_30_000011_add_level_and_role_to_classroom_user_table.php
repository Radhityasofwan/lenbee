<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('classroom_user', function (Blueprint $table) {
            if (!Schema::hasColumn('classroom_user', 'level')) {
                $table->enum('level', ['basic','intermediate','advance'])->nullable()->after('user_id');
                $table->index('level', 'classroom_user_level_idx');
            }
            if (!Schema::hasColumn('classroom_user', 'role_in_class')) {
                $table->string('role_in_class', 50)->nullable()->after('level');
                $table->index('role_in_class', 'classroom_user_role_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('classroom_user', function (Blueprint $table) {
            if (Schema::hasColumn('classroom_user', 'role_in_class')) {
                $table->dropIndex('classroom_user_role_idx');
                $table->dropColumn('role_in_class');
            }
            if (Schema::hasColumn('classroom_user', 'level')) {
                $table->dropIndex('classroom_user_level_idx');
                $table->dropColumn('level');
            }
        });
    }
};
