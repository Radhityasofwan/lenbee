<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('mission_rewards')) {
            Schema::create('mission_rewards', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mission_id')->constrained()->onDelete('cascade');
                $table->string('type'); // 'badge','certificate','points','unlock_level'
                $table->json('config_json')->nullable(); // fleksibel
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_rewards');
    }
};
