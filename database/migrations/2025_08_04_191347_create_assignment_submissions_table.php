<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("assignments", function (Blueprint $table) {
            $table->bigIncrements("id"); // Explicitly define primary key as bigIncrements
            $table->foreignId("program_id")->nullable()->constrained()->onDelete("cascade");
            $table->foreignId("material_id")->nullable()->constrained()->onDelete("cascade");
            $table->foreignId("teacher_id")->constrained("users")->onDelete("cascade");
            $table->string("title");
            $table->text("description")->nullable();
            $table->enum("type", ["multiple_choice", "essay", "file_upload"]);
            $table->datetime("due_date")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("assignments");
    }
};