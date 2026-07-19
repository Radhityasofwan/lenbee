<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration {
    public function up(): void
    {
        $driver = DB::getDriverName();

        // 1) Tambah tenant_id jika belum ada
        if (! Schema::hasColumn('assignment_submissions', 'tenant_id')) {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('student_id')->index();
            });
        }

        // 2) Backfill tenant_id dari assignments (lebih akurat), fallback users
        if ($driver === 'sqlite') {
            DB::statement('
                UPDATE assignment_submissions
                SET tenant_id = (
                    SELECT tenant_id FROM assignments WHERE assignments.id = assignment_submissions.assignment_id
                )
                WHERE tenant_id IS NULL
            ');
            DB::statement('
                UPDATE assignment_submissions
                SET tenant_id = (
                    SELECT tenant_id FROM users WHERE users.id = assignment_submissions.student_id
                )
                WHERE tenant_id IS NULL
            ');
        } else {
            DB::statement('
                UPDATE assignment_submissions s
                JOIN assignments a ON a.id = s.assignment_id
                SET s.tenant_id = a.tenant_id
                WHERE s.tenant_id IS NULL
            ');
            DB::statement('
                UPDATE assignment_submissions s
                JOIN users u ON u.id = s.student_id
                SET s.tenant_id = COALESCE(s.tenant_id, u.tenant_id)
                WHERE s.tenant_id IS NULL
            ');
        }

        // 3) Pastikan ADA index biasa untuk kolom FK agar aman saat drop unique lama
        try { DB::statement('CREATE INDEX idx_asub_assignment_id ON assignment_submissions (assignment_id)'); } catch (\Throwable $e) {}
        try { DB::statement('CREATE INDEX idx_asub_student_id ON assignment_submissions (student_id)'); } catch (\Throwable $e) {}

        // 4) Drop unique lama (nama bisa berbeda antar server; coba 2 cara)
        Schema::table('assignment_submissions', function (Blueprint $table) {
            try {
                // Nama umum yang sering dipakai Laravel
                $table->dropUnique('assignment_submissions_assignment_id_student_id_unique');
            } catch (\Throwable $e) {
                // Fallback: drop by columns (akan throw kalau nama tak cocok, tapi sudah di-handle)
                try { $table->dropUnique(['assignment_id','student_id']); } catch (\Throwable $e2) {}
            }
        });

        // 5) Buat unique baru per-tenant
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->unique(['tenant_id','assignment_id','student_id'], 'asub_unique_tenant_assignment_student');
        });

        // 6) (opsional) jadikan NOT NULL setelah backfill
        try {
            Schema::table('assignment_submissions', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
            });
        } catch (\Throwable $e) {
            // di shared hosting kadang "change()" tidak tersedia; bisa diabaikan
            Log::warning('Could not set tenant_id NOT NULL on assignment_submissions: '.$e->getMessage());
        }
    }

    public function down(): void
    {
        // Balik ke unique lama
        Schema::table('assignment_submissions', function (Blueprint $table) {
            try { $table->dropUnique('asub_unique_tenant_assignment_student'); } catch (\Throwable $e) {}
            // kembalikan unique lama
            try {
                $table->unique(['assignment_id','student_id'], 'assignment_submissions_assignment_id_student_id_unique');
            } catch (\Throwable $e) {}
        });

        // (opsional) hapus index bantuan
        try { DB::statement('DROP INDEX idx_asub_assignment_id ON assignment_submissions'); } catch (\Throwable $e) {}
        try { DB::statement('DROP INDEX idx_asub_student_id ON assignment_submissions'); } catch (\Throwable $e) {}

        // (opsional) tenant_id tetap dibiarkan agar tidak kehilangan data
        // Kalau benar-benar mau revert penuh: drop kolom tenant_id
        // Schema::table('assignment_submissions', function (Blueprint $table) {
        //     $table->dropColumn('tenant_id');
        // });
    }
};
