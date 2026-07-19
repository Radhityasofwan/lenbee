<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kolom jika belum ada
        if (! Schema::hasColumn('programs', 'is_active')) {
            // Jika kolom 'difficulty' ada, letakkan setelahnya
            if (Schema::hasColumn('programs', 'difficulty')) {
                Schema::table('programs', function (Blueprint $table) {
                    $table->boolean('is_active')
                        ->default(false)
                        ->after('difficulty');
                });
            } else {
                // Letakkan di akhir tabel jika 'difficulty' tidak ada
                Schema::table('programs', function (Blueprint $table) {
                    $table->boolean('is_active')->default(false);
                });
            }

            // Pastikan existing row yang mungkin NULL diset ke 0
            // (beberapa DB engine bisa membuat nilai NULL saat penambahan kolom)
            DB::table('programs')
                ->whereNull('is_active')
                ->update(['is_active' => false]);
        }
    }

    public function down(): void
    {
        // Hapus kolom jika ada
        if (Schema::hasColumn('programs', 'is_active')) {
            Schema::table('programs', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};
