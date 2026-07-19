<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignment_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);                 // multiple_choice,true_false,short_answer,essay,matching,file_upload
            $table->enum('grading', ['auto','manual'])->default('auto');
            $table->text('prompt');
            $table->unsignedSmallInteger('points')->default(1);
            $table->unsignedInteger('order')->default(0);
            $table->json('settings')->nullable();       // config per tipe
            $table->timestamps();

            $table->index(['assignment_id','order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_questions');
    }
};
