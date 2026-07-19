<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();

            // guru yang menilai (boleh null kalau belum dinilai)
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->dateTime('submitted_at')->nullable();
            $table->decimal('grade', 6, 2)->nullable();     // 0..100
            $table->text('feedback')->nullable();
            $table->string('status', 20)->default('submitted')->index(); // in_progress|submitted|pending|graded

            // kalau pakai multi-tenant, biarkan nullable — controller sudah handle opsional
            $table->unsignedBigInteger('tenant_id')->nullable()->index();

            $table->timestamps();

            // satu submission per (assignment,student)
            $table->unique(['assignment_id','student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
