<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('assignments') || ! Schema::hasColumn('assignments', 'type')) {
            return;
        }

        Schema::table('assignments', function (Blueprint $table) {
            $table->string('type', 50)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('assignments') || ! Schema::hasColumn('assignments', 'type')) {
            return;
        }

        Schema::table('assignments', function (Blueprint $table) {
            $table->string('type', 50)->nullable(false)->default('multiple_choice')->change();
        });
    }
};
