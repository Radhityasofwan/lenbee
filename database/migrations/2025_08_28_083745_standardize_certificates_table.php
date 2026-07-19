<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menyeragamkan skema tabel certificates.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Standarisasi Foreign ID Utama (jika belum ada)
            // Ini memastikan foreign key constraint ada dan tipenya benar.
            if (!Schema::hasColumn('certificates', 'tenant_id')) {
                $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('certificates', 'program_id')) {
                $table->foreignId('program_id')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('certificates', 'student_id')) {
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            }

            // Standarisasi kolom tanggal terbit
            // Mengubah nama kolom lama menjadi 'issued_date'
            if (Schema::hasColumn('certificates', 'issue_date')) {
                $table->renameColumn('issue_date', 'issued_date');
            } elseif (Schema::hasColumn('certificates', 'recorded_at')) {
                $table->renameColumn('recorded_at', 'issued_date');
            } elseif (!Schema::hasColumn('certificates', 'issued_date')) {
                // Jika tidak ada kolom tanggal sama sekali, tambahkan yang baru
                $table->timestamp('issued_date')->nullable()->after('student_id');
            }

            // Standarisasi kolom nilai (score)
            // Mengubah nama kolom lama menjadi 'score'
            if (Schema::hasColumn('certificates', 'final_score')) {
                $table->renameColumn('final_score', 'score');
            } elseif (!Schema::hasColumn('certificates', 'score')) {
                // Jika tidak ada kolom nilai, tambahkan yang baru
                $table->decimal('score', 5, 2)->nullable()->after('issued_date');
            }

            // Standarisasi kolom path file
            // Mengubah nama kolom lama menjadi 'file_path'
            if (Schema::hasColumn('certificates', 'certificate_path')) {
                $table->renameColumn('certificate_path', 'file_path');
            } elseif (!Schema::hasColumn('certificates', 'file_path')) {
                // Jika tidak ada kolom path, tambahkan yang baru
                $table->string('file_path')->nullable()->after('validation_code');
            }
        });
    }

    /**
     * Kembalikan perubahan migrasi.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            // Logika rollback bersifat "best-effort", mengembalikan ke nama yang paling umum
            // Anda bisa sesuaikan ini jika diperlukan
            if (Schema::hasColumn('certificates', 'issued_date')) {
                $table->renameColumn('issued_date', 'issue_date');
            }
            if (Schema::hasColumn('certificates', 'score')) {
                $table->renameColumn('score', 'final_score');
            }
            if (Schema::hasColumn('certificates', 'file_path')) {
                $table->renameColumn('file_path', 'certificate_path');
            }
            
            // Hapus foreign key jika ditambahkan oleh migrasi ini
            // Perhatian: Ini hanya contoh, sesuaikan dengan nama constraint di database Anda
            // $table->dropForeign(['tenant_id']);
            // $table->dropForeign(['program_id']);
            // $table->dropForeign(['student_id']);
        });
    }
};