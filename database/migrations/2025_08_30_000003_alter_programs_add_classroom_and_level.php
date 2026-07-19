<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            if (!Schema::hasColumn('programs', 'classroom_id')) {
                $table->foreignId('classroom_id')->nullable()->after('tenant_id')->constrained('classrooms')->nullOnDelete();
                $table->index(['tenant_id', 'classroom_id']);
            }
            if (!Schema::hasColumn('programs', 'level')) {
                $table->enum('level', ['basic','intermediate','advance'])->nullable()->after('difficulty');
                $table->index('level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            if (Schema::hasColumn('programs', 'classroom_id')) {
                $table->dropConstrainedForeignId('classroom_id');
            }
            if (Schema::hasColumn('programs', 'level')) {
                $table->dropColumn('level');
            }
        });
    }
};
