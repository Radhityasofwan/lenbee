<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('assignment_answers')) {
            Schema::create('assignment_answers', function (Blueprint $table) {
                $table->bigIncrements('id');

                // kalau FK kamu kemarin bikin error, pakai kolom biasa + index
                $table->unsignedBigInteger('submission_id')->index();
                $table->unsignedBigInteger('question_id')->index();

                $table->longText('answer_text')->nullable();
                $table->json('selected_option_ids')->nullable();
                $table->string('answer_file_path')->nullable();
                $table->decimal('score', 6, 2)->nullable();
                $table->text('feedback')->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();

                $table->unique(['submission_id','question_id']);
            });
        } else {
            // (opsional) pastikan kolom penting ada, tambahkan jika belum
            Schema::table('assignment_answers', function (Blueprint $table) {
                if (!Schema::hasColumn('assignment_answers','submission_id')) {
                    $table->unsignedBigInteger('submission_id')->index()->after('id');
                }
                if (!Schema::hasColumn('assignment_answers','question_id')) {
                    $table->unsignedBigInteger('question_id')->index()->after('submission_id');
                }
                if (!Schema::hasColumn('assignment_answers','score')) {
                    $table->decimal('score', 6, 2)->nullable()->after('answer_file_path');
                }
                // tambahkan pengecekan kolom lain bila diperlukan
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_answers');
    }
};