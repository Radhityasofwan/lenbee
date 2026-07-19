<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = [
            [
                'name' => 'Demo Learning Center',
                'domain' => 'demo.lms-mini.com',
                'database_name' => 'u871240427_demo_lms',
                'is_active' => true,
                'settings' => json_encode([
                    'theme' => 'default',
                    'timezone' => 'Asia/Jakarta',
                    'language' => 'id',
                    'features' => [
                        'certificates' => true,
                        'invoicing' => true,
                        'schedules' => true,
                        'assignments' => true,
                    ],
                ]),
            ],
            [
                'name' => 'Bimbel Cerdas',
                'domain' => 'cerdas.lms-mini.com',
                'database_name' => 'u871240427_cerdas_lms',
                'is_active' => true,
                'settings' => json_encode([
                    'theme' => 'blue',
                    'timezone' => 'Asia/Jakarta',
                    'language' => 'id',
                    'features' => [
                        'certificates' => true,
                        'invoicing' => true,
                        'schedules' => true,
                        'assignments' => true,
                    ],
                ]),
            ],
            [
                'name' => 'Kursus Online Mandiri',
                'domain' => 'mandiri.lms-mini.com',
                'database_name' => 'u871240427_mandiri_lms',
                'is_active' => true,
                'settings' => json_encode([
                    'theme' => 'green',
                    'timezone' => 'Asia/Jakarta',
                    'language' => 'id',
                    'features' => [
                        'certificates' => true,
                        'invoicing' => false,
                        'schedules' => true,
                        'assignments' => true,
                    ],
                ]),
            ],
            [
                'name' => 'Akademi Digital',
                'domain' => 'digital.lms-mini.com',
                'database_name' => 'u871240427_digital_lms',
                'is_active' => true,
                'settings' => json_encode([
                    'theme' => 'purple',
                    'timezone' => 'Asia/Jakarta',
                    'language' => 'id',
                    'features' => [
                        'certificates' => true,
                        'invoicing' => true,
                        'schedules' => true,
                        'assignments' => true,
                    ],
                ]),
            ],
            [
                'name' => 'Inactive Tenant',
                'domain' => 'inactive.lms-mini.com',
                'database_name' => 'u871240427_inactive_lms',
                'is_active' => false,
                'settings' => json_encode([
                    'theme' => 'default',
                    'timezone' => 'Asia/Jakarta',
                    'language' => 'id',
                    'features' => [
                        'certificates' => false,
                        'invoicing' => false,
                        'schedules' => false,
                        'assignments' => false,
                    ],
                ]),
            ],
        ];

        foreach ($tenants as $tenantData) {
            Tenant::firstOrCreate(
                [
                    'domain' => $tenantData['domain']
                ],
                $tenantData
            );
        }
    }
}