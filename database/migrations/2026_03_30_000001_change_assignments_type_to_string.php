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
            // Ubah ke string agar mendukung tipe assignment lebih fleksibel
            $table->string('type', 50)->change();
        });
    }

    public function down(): void
    {
        // Keep as string to avoid data loss / enum constraints
    }
};
