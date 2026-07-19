<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->text('question');
            $table->json('options');        // ["A. Answer 1", "B. Answer 2", ...]
            $table->string('correct_key');  // "A", "B", "C", "D", ...
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('material_question_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->cascadeOnDelete();
            $table->json('answers');       // {question_id: selected_key}
            $table->integer('score')->default(0);
            $table->integer('total')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_question_answers');
        Schema::dropIfExists('material_questions');
    }
};
