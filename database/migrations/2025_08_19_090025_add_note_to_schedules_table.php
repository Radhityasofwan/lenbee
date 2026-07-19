<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Menambahkan kolom 'note' setelah kolom 'location'
            // Tipe data TEXT cocok untuk catatan yang bisa panjang
            $table->text('note')->nullable()->after('location');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Kode untuk menghapus kolom jika migration di-rollback
            $table->dropColumn('note');
        });
    }
};