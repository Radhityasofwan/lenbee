<?php

namespace App\Modules\Schedule\Services;

use App\Models\Attendance;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleService
{
    /**
     * Get paginated schedules based on user role and filters.
     */
    public function getPaginatedSchedules(Request $request): LengthAwarePaginator
    {
        $query = Schedule::with(['tenant', 'program', 'teacher', 'student'])
            ->when(!Auth::user()->isSystemAdmin(), function ($query) {
                $query->where('tenant_id', Auth::user()->tenant_id);
            })
            ->when(Auth::user()->isTeacher(), function ($query) {
                $query->where('teacher_id', Auth::user()->id);
            })
            ->when(Auth::user()->isStudent(), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('student_id') // Group sessions
                      ->orWhere('student_id', Auth::user()->id); // Private sessions for this student
                });
            })
            ->when($request->program_id, function ($query, $programId) {
                $query->where('program_id', $programId);
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($request->date, function ($query, $date) {
                $query->whereDate('start_time', $date);
            })
            ->when($request->status, function ($query, $status) {
                switch ($status) {
                    case 'upcoming':
                        $query->where('start_time', '>', now());
                        break;
                    case 'ongoing':
                        $query->where('start_time', '<=', now())
                              ->where('end_time', '>', now());
                        break;
                    case 'completed':
                        $query->where('end_time', '<', now());
                        break;
                }
            });

        return $query->orderBy('start_time')->paginate(15);
    }

    /**
     * Get schedule with detailed information.
     */
    public function getScheduleWithDetails(Schedule $schedule): Schedule
    {
        return $schedule->load([
            'tenant',
            'program.user',
            'teacher',
            'student',
            'attendances.student'
        ]);
    }

    /**
     * Create a new schedule.
     */
    public function createSchedule(array $data): Schedule
    {
        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['teacher_id'] = Auth::id();

        return Schedule::create($data);
    }

    /**
     * Update an existing schedule.
     */
    public function updateSchedule(Schedule $schedule, array $data): Schedule
    {
        $schedule->update($data);

        return $schedule->fresh();
    }

    /**
     * Delete a schedule.
     */
    public function deleteSchedule(Schedule $schedule): bool
    {
        return $schedule->delete();
    }

    /**
     * Get available programs for schedule creation.
     */
    public function getAvailablePrograms(): Collection
    {
        $query = Program::where('tenant_id', Auth::user()->tenant_id);

        if (Auth::user()->isTeacher()) {
            $query->where('user_id', Auth::id());
        }

        return $query->orderBy('title')->get();
    }

    /**
     * Get available students for private sessions.
     */
    public function getAvailableStudents(): Collection
    {
        return User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role', 'student')
            ->orderBy('name')
            ->get();
    }

    /**
     * Join a schedule session.
     */
    public function joinSchedule(Schedule $schedule, User $user): array
    {
        if (!$schedule->canStudentJoin($user)) {
            return [
                'success' => false,
                'message' => 'Anda tidak dapat bergabung dengan sesi ini.',
            ];
        }

        if (!$schedule->isOngoing() && !$schedule->isUpcoming()) {
            return [
                'success' => false,
                'message' => 'Sesi ini sudah berakhir.',
            ];
        }

        // Record attendance if session is ongoing
        if ($schedule->isOngoing()) {
            $this->recordStudentAttendance($schedule, $user, 'present');
        }

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'schedule_joined',
            $user,
            $user->tenant,
            [
                'schedule_id' => $schedule->id,
                'schedule_title' => $schedule->title,
                'program_id' => $schedule->program_id,
                'program_title' => $schedule->program?->title,
            ]
        );

        $redirectUrl = null;
        if ($schedule->isOnline() && $schedule->join_url) {
            $redirectUrl = $schedule->join_url;
        }

        return [
            'success' => true,
            'message' => 'Berhasil bergabung dengan sesi.',
            'redirect_url' => $redirectUrl,
        ];
    }

    /**
     * Book a private session.
     */
    public function bookPrivateSession(Schedule $schedule, User $student): void
    {
        $schedule->update(['student_id' => $student->id]);

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'private_session_booked',
            $student,
            $student->tenant,
            [
                'schedule_id' => $schedule->id,
                'schedule_title' => $schedule->title,
                'teacher_id' => $schedule->teacher_id,
                'teacher_name' => $schedule->teacher->name,
            ]
        );
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Schedule $schedule): void
    {
        $schedule->update(['student_id' => null]);
    }

    /**
     * Get schedule attendances.
     */
    public function getScheduleAttendances(Schedule $schedule): Collection
    {
        return $schedule->attendances()
            ->with(['student'])
            ->get();
    }

    /**
     * Record attendances for multiple students.
     */
    public function recordAttendances(Schedule $schedule, array $attendances): void
    {
        foreach ($attendances as $attendanceData) {
            $this->recordStudentAttendance(
                $schedule,
                User::find($attendanceData['student_id']),
                $attendanceData['status']
            );
        }
    }

    /**
     * Record attendance for a single student.
     */
    private function recordStudentAttendance(Schedule $schedule, User $student, string $status): void
    {
        Attendance::updateOrCreate(
            [
                'schedule_id' => $schedule->id,
                'student_id' => $student->id,
            ],
            [
                'status' => $status,
                'recorded_at' => now(),
            ]
        );

        // Log activity
        \App\Models\ActivityLog::logActivity(
            'attendance_recorded',
            Auth::user(),
            Auth::user()->tenant,
            [
                'schedule_id' => $schedule->id,
                'schedule_title' => $schedule->title,
                'student_id' => $student->id,
                'student_name' => $student->name,
                'status' => $status,
            ]
        );
    }

    /**
     * Get schedules for calendar view.
     */
    public function getCalendarSchedules(Request $request): Collection
    {
        $query = Schedule::with(['program', 'teacher', 'student'])
            ->when(!Auth::user()->isSystemAdmin(), function ($query) {
                $query->where('tenant_id', Auth::user()->tenant_id);
            })
            ->when(Auth::user()->isTeacher(), function ($query) {
                $query->where('teacher_id', Auth::user()->id);
            })
            ->when(Auth::user()->isStudent(), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('student_id')
                      ->orWhere('student_id', Auth::user()->id);
                });
            });

        if ($request->start && $request->end) {
            $query->whereBetween('start_time', [$request->start, $request->end]);
        }

        return $query->get();
    }

    /**
     * Get calendar events in FullCalendar format.
     */
    public function getCalendarEvents(Request $request): array
    {
        $schedules = $this->getCalendarSchedules($request);

        return $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'title' => $schedule->title,
                'start' => $schedule->start_time->toISOString(),
                'end' => $schedule->end_time->toISOString(),
                'backgroundColor' => $this->getScheduleColor($schedule),
                'borderColor' => $this->getScheduleColor($schedule),
                'url' => route('schedules.show', $schedule),
                'extendedProps' => [
                    'type' => $schedule->type,
                    'program' => $schedule->program?->title,
                    'teacher' => $schedule->teacher->name,
                    'student' => $schedule->student?->name,
                    'location' => $schedule->location,
                    'status' => $schedule->status,
                ],
            ];
        })->toArray();
    }

    /**
     * Get color for schedule based on type and status.
     */
    private function getScheduleColor(Schedule $schedule): string
    {
        if ($schedule->isCompleted()) {
            return '#6b7280'; // Gray
        }

        if ($schedule->isOngoing()) {
            return '#10b981'; // Green
        }

        return match ($schedule->type) {
            'online' => '#3b82f6', // Blue
            'offline' => '#f59e0b', // Amber
            default => '#6366f1', // Indigo
        };
    }

    /**
     * Export schedule data.
     */
    public function exportScheduleData(Request $request)
    {
        $schedules = $this->getCalendarSchedules($request);

        $csvData = [];
        $csvData[] = [
            'Judul', 'Program', 'Guru', 'Siswa', 'Tipe', 'Mulai', 'Selesai', 'Lokasi', 'Status'
        ];

        foreach ($schedules as $schedule) {
            $csvData[] = [
                $schedule->title,
                $schedule->program?->title ?? '-',
                $schedule->teacher->name,
                $schedule->student?->name ?? 'Grup',
                $schedule->type_display_name,
                $schedule->start_time->format('d/m/Y H:i'),
                $schedule->end_time->format('d/m/Y H:i'),
                $schedule->location ?? '-',
                $schedule->status,
            ];
        }

        $filename = 'schedules_' . now()->format('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'w+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get upcoming schedules for a user.
     */
    public function getUpcomingSchedules(User $user, int $limit = 5): Collection
    {
        $query = Schedule::where('tenant_id', $user->tenant_id)
            ->where('start_time', '>', now())
            ->with(['program', 'teacher', 'student']);

        if ($user->isTeacher()) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->isStudent()) {
            $query->where(function ($q) use ($user) {
                $q->whereNull('student_id')
                  ->orWhere('student_id', $user->id);
            });
        }

        return $query->orderBy('start_time')
            ->limit($limit)
            ->get();
    }

    /**
     * Get schedule statistics.
     */
    public function getScheduleStatistics(): array
    {
        $tenantId = Auth::user()->tenant_id;

        $totalSchedules = Schedule::where('tenant_id', $tenantId)->count();
        $upcomingSchedules = Schedule::where('tenant_id', $tenantId)
            ->where('start_time', '>', now())
            ->count();
        $completedSchedules = Schedule::where('tenant_id', $tenantId)
            ->where('end_time', '<', now())
            ->count();
        $onlineSchedules = Schedule::where('tenant_id', $tenantId)
            ->where('type', 'online')
            ->count();

        return [
            'total_schedules' => $totalSchedules,
            'upcoming_schedules' => $upcomingSchedules,
            'completed_schedules' => $completedSchedules,
            'online_schedules' => $onlineSchedules,
            'offline_schedules' => $totalSchedules - $onlineSchedules,
        ];
    }
}

