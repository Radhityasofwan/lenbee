<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Program;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Jalankan database seeder.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();

            foreach ($programs as $program) {
                $this->createMaterialsForProgram($program);
            }
        }

        // Buat materi basic untuk semua tenant lain
        $otherTenants = Tenant::where('is_active', true)
                             ->where('domain', '!=', 'demo.lms-mini.com')
                             ->get();
        
        foreach ($otherTenants as $tenant) {
            $programs = Program::where('tenant_id', $tenant->id)->get();
            
            foreach ($programs as $program) {
                $this->createBasicMaterialsForProgram($program);
            }
        }
    }

    private function createMaterialsForProgram(Program $program): void
    {
        $materials = [];

        switch ($program->title) {
            case 'Matematika Dasar':
                $materials = [
                    [
                        'title' => 'Pengenalan Aljabar',
                        'type' => 'text',
                        'content' => 'Dasar-dasar aljabar: variabel, konstanta, operasi dasar.',
                        'order' => 1,
                    ],
                    [
                        'title' => 'Video: Operasi Bilangan Bulat',
                        'type' => 'video',
                        'content' => 'https://www.youtube.com/watch?v=example1',
                        'order' => 2,
                    ],
                    [
                        'title' => 'Geometri Dasar',
                        'type' => 'text',
                        'content' => 'Konsep titik, garis, bidang, sudut, dan bangun datar.',
                        'order' => 3,
                    ],
                ];
                break;

            case 'Fisika SMA':
                $materials = [
                    [
                        'title' => 'Kinematika Gerak Lurus',
                        'type' => 'text',
                        'content' => 'Gerak lurus beraturan dan GLBB.',
                        'order' => 1,
                    ],
                    [
                        'title' => 'Video: Hukum Newton',
                        'type' => 'video',
                        'content' => 'https://www.youtube.com/watch?v=example2',
                        'order' => 2,
                    ],
                    [
                        'title' => 'Dinamika Partikel',
                        'type' => 'text',
                        'content' => 'Penerapan hukum Newton pada benda.',
                        'order' => 3,
                    ],
                ];
                break;

            case 'Bahasa Inggris Conversation':
                $materials = [
                    [
                        'title' => 'Basic Greetings and Introductions',
                        'type' => 'text',
                        'content' => 'Materi tentang salam dan perkenalan.',
                        'order' => 1,
                    ],
                    [
                        'title' => 'Video: Daily Conversations',
                        'type' => 'video',
                        'content' => 'https://www.youtube.com/watch?v=example3',
                        'order' => 2,
                    ],
                ];
                break;

            case 'Pemrograman Web Dasar':
                $materials = [
                    [
                        'title' => 'Pengenalan HTML',
                        'type' => 'text',
                        'content' => 'Struktur dasar HTML dan tag penting.',
                        'order' => 1,
                    ],
                    [
                        'title' => 'Video: CSS Fundamentals',
                        'type' => 'video',
                        'content' => 'https://www.youtube.com/watch?v=example4',
                        'order' => 2,
                    ],
                    [
                        'title' => 'JavaScript Basics',
                        'type' => 'text',
                        'content' => 'Dasar-dasar variabel, fungsi, dan DOM.',
                        'order' => 3,
                    ],
                ];
                break;

            default:
                $materials = [
                    [
                        'title' => 'Materi Pengantar',
                        'type' => 'text',
                        'content' => 'Pengantar untuk program ' . $program->title,
                        'order' => 1,
                    ],
                    [
                        'title' => 'Video Pembelajaran',
                        'type' => 'video',
                        'content' => 'https://www.youtube.com/watch?v=example',
                        'order' => 2,
                    ],
                ];
                break;
        }

        foreach ($materials as $materialData) {
            $materialData['program_id'] = $program->id;
            Material::firstOrCreate(
                ['title' => $materialData['title'], 'program_id' => $program->id],
                $materialData
            );
        }
    }

    private function createBasicMaterialsForProgram(Program $program): void
    {
        $materials = [
            [
                'title' => 'Materi Pengantar',
                'type' => 'text',
                'content' => 'Selamat datang di program ' . $program->title,
                'order' => 1,
                'program_id' => $program->id,
            ],
            [
                'title' => 'Video Pembelajaran',
                'type' => 'video',
                'content' => 'https://www.youtube.com/watch?v=example',
                'order' => 2,
                'program_id' => $program->id,
            ],
        ];

        foreach ($materials as $materialData) {
            Material::firstOrCreate(
                ['title' => $materialData['title'], 'program_id' => $program->id],
                $materialData
            );
        }
    }
}
