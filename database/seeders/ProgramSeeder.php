<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            // pastikan minimal ada 1 teacher
            $teachers = User::where('tenant_id', $demoTenant->id)
                           ->where('role', 'teacher')
                           ->get();

            if ($teachers->count() === 0) {
                $teachers[] = User::create([
                    'tenant_id' => $demoTenant->id,
                    'name' => 'Default Teacher',
                    'email' => 'teacher@demo.lms-mini.com',
                    'password' => Hash::make('password'),
                    'role' => 'teacher',
                    'email_verified_at' => now(),
                ]);
            }

            $programs = [
                [
                    'title' => 'Matematika Dasar',
                    'description' => 'Program pembelajaran matematika dasar untuk siswa SMP. Mencakup aljabar, geometri, dan statistik dasar.',
                    'difficulty' => 'beginner',
                    'teacher_index' => 0,
                ],
                [
                    'title' => 'Fisika SMA',
                    'description' => 'Pembelajaran fisika untuk siswa SMA kelas 10-12. Meliputi mekanika, termodinamika, gelombang, dan fisika modern.',
                    'difficulty' => 'intermediate',
                    'teacher_index' => 1,
                ],
                [
                    'title' => 'Bahasa Inggris Conversation',
                    'description' => 'Program percakapan bahasa Inggris untuk meningkatkan kemampuan speaking dan listening.',
                    'difficulty' => 'intermediate',
                    'teacher_index' => 2,
                ],
                [
                    'title' => 'Pemrograman Web Dasar',
                    'description' => 'Belajar membuat website dari nol menggunakan HTML, CSS, dan JavaScript.',
                    'difficulty' => 'beginner',
                    'teacher_index' => 3,
                ],
                [
                    'title' => 'Kimia Organik',
                    'description' => 'Pembelajaran kimia organik tingkat lanjut.',
                    'difficulty' => 'advanced',
                    'teacher_index' => 0,
                ],
                [
                    'title' => 'Ekonomi Mikro',
                    'description' => 'Pengantar ekonomi mikro yang membahas perilaku konsumen, produsen, dan pasar.',
                    'difficulty' => 'intermediate',
                    'teacher_index' => 1,
                ],
                [
                    'title' => 'Desain Grafis',
                    'description' => 'Belajar desain grafis menggunakan Adobe Photoshop dan Illustrator.',
                    'difficulty' => 'beginner',
                    'teacher_index' => 2,
                ],
                [
                    'title' => 'Statistika dan Probabilitas',
                    'description' => 'Program statistika dan probabilitas untuk mahasiswa dan profesional.',
                    'difficulty' => 'advanced',
                    'teacher_index' => 3,
                ],
            ];

            foreach ($programs as $data) {
                // ambil teacher sesuai index, fallback ke first()
                $teacher = $teachers->skip($data['teacher_index'])->first() ?? $teachers->first();

                Program::create([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'difficulty' => $data['difficulty'],
                    'user_id' => $teacher->id,
                    'tenant_id' => $demoTenant->id,
                ]);
            }
        }

        // tenants lain
        $cerdasTenant = Tenant::where('domain', 'cerdas.lms-mini.com')->first();
        if ($cerdasTenant) {
            $teacher = User::where('tenant_id', $cerdasTenant->id)->where('role', 'teacher')->first();
            if ($teacher) {
                Program::create([
                    'title' => 'Bimbel UTBK Matematika',
                    'description' => 'Program bimbingan belajar khusus persiapan UTBK Matematika.',
                    'difficulty' => 'advanced',
                    'user_id' => $teacher->id,
                    'tenant_id' => $cerdasTenant->id,
                ]);
            }
        }

        $mandiriTenant = Tenant::where('domain', 'mandiri.lms-mini.com')->first();
        if ($mandiriTenant) {
            $teacher = User::where('tenant_id', $mandiriTenant->id)->where('role', 'teacher')->first();
            if ($teacher) {
                Program::create([
                    'title' => 'Kursus Online Digital Marketing',
                    'description' => 'SEO, SEM, social media marketing, dan content marketing.',
                    'difficulty' => 'intermediate',
                    'user_id' => $teacher->id,
                    'tenant_id' => $mandiriTenant->id,
                ]);
            }
        }

        $digitalTenant = Tenant::where('domain', 'digital.lms-mini.com')->first();
        if ($digitalTenant) {
            $teacher = User::where('tenant_id', $digitalTenant->id)->where('role', 'teacher')->first();
            if ($teacher) {
                Program::create([
                    'title' => 'Bootcamp Full Stack Developer',
                    'description' => 'Frontend, backend, database, dan deployment.',
                    'difficulty' => 'advanced',
                    'user_id' => $teacher->id,
                    'tenant_id' => $digitalTenant->id,
                ]);
            }
        }
    }
}
