<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExportThemeJson extends Command
{
    protected $signature = 'theme:export-json';
    protected $description = 'Export config/theme.php to config/theme.json for Tailwind';

    public function handle(): int
    {
        $phpConfig = config('theme');
        $jsonPath  = base_path('config/theme.json');

        if (! is_dir(dirname($jsonPath))) {
            @mkdir(dirname($jsonPath), 0777, true);
        }

        file_put_contents($jsonPath, json_encode($phpConfig, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
        $this->info("Theme exported to {$jsonPath}");

        return self::SUCCESS;
    }
}
