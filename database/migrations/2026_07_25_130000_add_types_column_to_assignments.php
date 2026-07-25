<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('assignments') || Schema::hasColumn('assignments', 'types')) {
            return;
        }

        Schema::table('assignments', function (Blueprint $table) {
            $table->json('types')->nullable()->after('type');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('assignments', 'types')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dropColumn('types');
            });
        }
    }
};
