<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        if (!Schema::hasTable('activity_logs')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        if (!Schema::hasTable('activity_logs_old')) {
            DB::statement('ALTER TABLE activity_logs RENAME TO activity_logs_old');
        } else {
            // Jika migrasi sebelumnya pernah gagal, bersihkan table baru
            if (Schema::hasTable('activity_logs')) {
                Schema::drop('activity_logs');
            }
        }

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('action');
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        DB::statement(
            "INSERT INTO activity_logs (id, user_id, tenant_id, action, details, ip_address, user_agent, created_at, updated_at)
             SELECT id, user_id, tenant_id, action, details, ip_address, user_agent, created_at, updated_at
             FROM activity_logs_old"
        );

        Schema::drop('activity_logs_old');
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            return;
        }

        // Tidak ada rollback aman tanpa kehilangan data; biarkan no-op.
    }
};
