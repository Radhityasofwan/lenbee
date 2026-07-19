<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('classroom_user')) {
            Schema::create('classroom_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('role_in_class')->nullable(); // optional: misalnya 'student'|'assistant'
                $table->timestamps();

                $table->unique(['classroom_id', 'user_id']);
                $table->index(['classroom_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('classroom_user');
    }
};
