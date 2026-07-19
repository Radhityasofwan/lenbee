<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan semua seeder yang diperlukan
        $this->call([
            TenantSeeder::class,
            UserSeeder::class,        // pastikan file UserSeeder.php ada di folder Database/Seeders
            ProgramSeeder::class,
            MaterialSeeder::class,
            AssignmentSeeder::class,
            ScheduleSeeder::class,
            ScoreSeeder::class,
            InvoiceSeeder::class,
            CertificateSeeder::class,
        ]);
    }
}
