<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('material_id');
            $table->unsignedBigInteger('user_id');

            $table->longText('content');
            $table->timestamps();

            $table->foreign('material_id', 'comments_material_id_fk')
                  ->references('id')->on('materials')
                  ->onDelete('cascade');

            $table->foreign('user_id', 'comments_user_id_fk')
                  ->references('id')->on('users')
                  ->onDelete('cascade');

            $table->index(['material_id', 'created_at'], 'comments_material_created_idx');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('comments')) {
            Schema::table('comments', function (Blueprint $table) {
                foreach (['comments_material_id_fk', 'comments_user_id_fk'] as $fk) {
                    try { $table->dropForeign($fk); } catch (\Throwable $e) {}
                }
                try { $table->dropIndex('comments_material_created_idx'); } catch (\Throwable $e) {}
            });
        }
        Schema::dropIfExists('comments');
    }
};
