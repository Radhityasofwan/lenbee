<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

// ✅ Register custom command
use App\Console\Commands\ExportThemeJson;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * Tambahkan command kustom di sini agar dikenali Artisan.
     * Pastikan file: app/Console/Commands/ExportThemeJson.php
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        ExportThemeJson::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Contoh (opsional): sinkronisasi theme json tiap dini hari
        // $schedule->command('theme:export-json')->dailyAt('02:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        // Muat semua command di folder app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
