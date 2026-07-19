<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoTenant = Tenant::where('domain', 'demo.lms-mini.com')->first();
        
        if ($demoTenant) {
            $programs = Program::where('tenant_id', $demoTenant->id)->get();
            $teachers = User::where('tenant_id', $demoTenant->id)->where('role', 'teacher')->get();
            $students = User::where('tenant_id', $demoTenant->id)->where('role', 'student')->get();

            // Create group sessions
            foreach ($programs as $index => $program) {
                $teacher = $teachers->skip($index % $teachers->count())->first();
                
                // Past sessions
                for ($i = 1; $i <= 3; $i++) {
                    $startTime = now()->subDays($i * 2)->setHour(10)->setMinute(0);
                    $endTime = $startTime->copy()->addHours(2);
                    
                    $schedule = Schedule::create([
                        'title' => "Sesi {$i} - {$program->title}",
                        'description' => "Pembelajaran {$program->title} sesi ke-{$i}",
                        'program_id' => $program->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $demoTenant->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'type' => $i % 2 == 0 ? 'online' : 'offline',
                        'location' => $i % 2 == 0 ? 'https://zoom.us/j/example' : 'Ruang Kelas A',
                    ]);

                    // Create attendance records
                    $attendingStudents = $students->random(min(8, $students->count()));
                    foreach ($attendingStudents as $student) {
                        Attendance::create([
                            'schedule_id' => $schedule->id,
                            'student_id' => $student->id,
                            'status' => ['present', 'late', 'absent'][rand(0, 2)],
                            'recorded_at' => $startTime->copy()->addMinutes(5),
                        ]);
                    }
                }

                // Upcoming sessions
                for ($i = 1; $i <= 2; $i++) {
                    $startTime = now()->addDays($i * 3)->setHour(14)->setMinute(0);
                    $endTime = $startTime->copy()->addHours(1.5);
                    
                    Schedule::create([
                        'title' => "Sesi Mendatang {$i} - {$program->title}",
                        'description' => "Pembelajaran {$program->title} sesi mendatang ke-{$i}",
                        'program_id' => $program->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $demoTenant->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'type' => 'online',
                        'location' => 'https://meet.google.com/example',
                    ]);
                }
            }

            // Create private sessions
            foreach ($teachers as $teacher) {
                $privateStudents = $students->random(min(3, $students->count()));
                
                foreach ($privateStudents as $student) {
                    $startTime = now()->addDays(rand(1, 7))->setHour(rand(9, 16))->setMinute(0);
                    $endTime = $startTime->copy()->addHour();
                    
                    Schedule::create([
                        'title' => "Sesi Privat - {$student->name}",
                        'description' => "Sesi pembelajaran privat untuk {$student->name}",
                        'teacher_id' => $teacher->id,
                        'student_id' => $student->id,
                        'tenant_id' => $demoTenant->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'type' => 'online',
                        'location' => 'https://zoom.us/j/private',
                    ]);
                }
            }
        }

        // Create schedules for other tenants
        $otherTenants = Tenant::whereNot('domain', 'demo.lms-mini.com')->where('is_active', true)->get();
        
        foreach ($otherTenants as $tenant) {
            $programs = Program::where('tenant_id', $tenant->id)->get();
            $teachers = User::where('tenant_id', $tenant->id)->where('role', 'teacher')->get();
            
            foreach ($programs as $program) {
                $teacher = $teachers->first();
                
                if ($teacher) {
                    // One past session
                    $startTime = now()->subDays(2)->setHour(10)->setMinute(0);
                    $endTime = $startTime->copy()->addHours(2);
                    
                    Schedule::create([
                        'title' => "Sesi 1 - {$program->title}",
                        'description' => "Pembelajaran {$program->title}",
                        'program_id' => $program->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $tenant->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'type' => 'online',
                        'location' => 'https://zoom.us/j/example',
                    ]);

                    // One upcoming session
                    $startTime = now()->addDays(3)->setHour(14)->setMinute(0);
                    $endTime = $startTime->copy()->addHours(1.5);
                    
                    Schedule::create([
                        'title' => "Sesi Mendatang - {$program->title}",
                        'description' => "Pembelajaran {$program->title}",
                        'program_id' => $program->id,
                        'teacher_id' => $teacher->id,
                        'tenant_id' => $tenant->id,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'type' => 'offline',
                        'location' => 'Ruang Kelas 1',
                    ]);
                }
            }
        }
    }
}

