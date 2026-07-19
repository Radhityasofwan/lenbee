<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignment_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('assignment_questions')->cascadeOnDelete();
            $table->string('label', 10)->nullable();    // A,B,C...
            $table->text('text');
            $table->boolean('is_correct')->default(false);
            $table->decimal('weight', 5, 2)->default(1); // untuk partial credit
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->index(['question_id','order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_options');
    }
};
