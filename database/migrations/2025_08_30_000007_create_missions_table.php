<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('missions')) {
            Schema::create('missions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('scope_type')->nullable(); // 'program','classroom','global'
                $table->unsignedBigInteger('scope_id')->nullable(); // id sesuai scope_type
                $table->string('promotion_level')->nullable(); // contoh: 'intermediate','advance'
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['tenant_id', 'scope_type', 'scope_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
