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
        Schema::create('app_settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
        });

        // Seed defaults
        $defaults = [
            ['key' => 'app_name',        'value' => 'LMS Lenbee'],
            ['key' => 'app_short_name',  'value' => 'Lenbee'],
            ['key' => 'app_description', 'value' => 'Platform Belajar Digital'],
            ['key' => 'app_theme_color', 'value' => '#D4A870'],
            ['key' => 'app_bg_color',    'value' => '#F7F2EC'],
        ];
        \Illuminate\Support\Facades\DB::table('app_settings')->insert($defaults);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings'); // no timestamps to drop
    }
};
