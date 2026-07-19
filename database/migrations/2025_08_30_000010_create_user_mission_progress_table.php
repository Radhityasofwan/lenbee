<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_mission_progress')) {
            Schema::create('user_mission_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mission_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->enum('status', ['pending','in_progress','completed','failed'])->default('pending');
                $table->json('progress_json')->nullable(); // detail progress
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->unique(['mission_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_mission_progress');
    }
};
