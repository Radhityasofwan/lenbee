<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('submissions')) {
            Schema::create('submissions', function (Blueprint $table) {
                $table->id();

                // multi-tenant
                $table->unsignedBigInteger('tenant_id')->index()->nullable();

                // relasi utama
                $table->unsignedBigInteger('assignment_id')->index();
                $table->unsignedBigInteger('student_id')->index();

                // konten
                $table->string('file_path')->nullable();
                $table->text('text')->nullable();

                // waktu & penilaian
                $table->dateTime('submitted_at')->nullable()->index();
                $table->decimal('grade', 5, 2)->nullable();
                $table->unsignedBigInteger('graded_by')->nullable()->index();

                $table->timestamps();

                // FK opsional (boleh dihapus kalau DB-mu tidak nyaman dengan FK)
                // $table->foreign('assignment_id')->references('id')->on('assignments')->cascadeOnDelete();
                // $table->foreign('student_id')->references('id')->on('users')->cascadeOnDelete();
                // $table->foreign('graded_by')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('submissions')) {
            Schema::dropIfExists('submissions');
        }
    }
};
