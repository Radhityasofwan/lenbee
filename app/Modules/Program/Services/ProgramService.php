<?php

namespace App\Modules\Program\Services;

use App\Models\Program;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProgramService
{
    /**
     * Get paginated programs based on user role and filters.
     */
    public function getPaginatedPrograms(Request $request): LengthAwarePaginator
    {
        $query = Program::with(['user', 'tenant'])
            ->when(!Auth::user()->isSystemAdmin(), function ($query) {
                $query->where('tenant_id', Auth::user()->tenant_id);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->difficulty, function ($query, $difficulty) {
                $query->where('difficulty', $difficulty);
            })
            ->when($request->teacher, function ($query, $teacher) {
                $query->where('user_id', $teacher);
            });

        return $query->latest()->paginate(12);
    }

    /**
     * Get program with detailed information.
     */
    public function getProgramWithDetails(Program $program): Program
    {
        return $program->load([
            'user',
            'tenant',
            'materials' => function ($query) {
                $query->orderBy('order');
            },
            'assignments.submissions',
            'schedules' => function ($query) {
                $query->where('start_time', '>=', now())->orderBy('start_time');
            },
            'scores.student',
            'certificates.student'
        ]);
    }

    /**
     * Create a new program.
     */
    public function createProgram(array $data): Program
    {
        $data['user_id'] = Auth::id();
        $data['tenant_id'] = Auth::user()->tenant_id;

        if (isset($data['cover_art'])) {
            $data['cover_art'] = $this->storeCoverArt($data['cover_art']);
        }

        return Program::create($data);
    }

    /**
     * Update an existing program.
     */
    public function updateProgram(Program $program, array $data): Program
    {
        if (isset($data['cover_art'])) {
            // Delete old cover art
            if ($program->cover_art) {
                Storage::delete($program->cover_art);
            }
            $data['cover_art'] = $this->storeCoverArt($data['cover_art']);
        }

        $program->update($data);

        return $program->fresh();
    }

    /**
     * Delete a program.
     */
    public function deleteProgram(Program $program): bool
    {
        // Delete cover art
        if ($program->cover_art) {
            Storage::delete($program->cover_art);
        }

        return $program->delete();
    }

    /**
     * Get program statistics.
     */
    public function getProgramStatistics(Program $program): array
    {
        $totalMaterials = $program->materials()->count();
        $totalAssignments = $program->assignments()->count();
        $totalSchedules = $program->schedules()->count();
        
        // Get enrolled students (students who have submitted assignments or have scores)
        $enrolledStudents = User::where('tenant_id', $program->tenant_id)
            ->where('role', 'student')
            ->whereHas('assignmentSubmissions.assignment', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->orWhereHas('scores', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->distinct()
            ->count();

        $completedStudents = User::where('tenant_id', $program->tenant_id)
            ->where('role', 'student')
            ->whereHas('certificates', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->count();

        $averageScore = $program->scores()->avg('score') ?? 0;

        return [
            'total_materials' => $totalMaterials,
            'total_assignments' => $totalAssignments,
            'total_schedules' => $totalSchedules,
            'enrolled_students' => $enrolledStudents,
            'completed_students' => $completedStudents,
            'average_score' => round($averageScore, 2),
            'completion_rate' => $enrolledStudents > 0 ? round(($completedStudents / $enrolledStudents) * 100, 2) : 0,
        ];
    }

    /**
     * Get enrolled students for a program.
     */
    public function getEnrolledStudents(Program $program): Collection
    {
        return User::where('tenant_id', $program->tenant_id)
            ->where('role', 'student')
            ->whereHas('assignmentSubmissions.assignment', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->orWhereHas('scores', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->with(['scores' => function ($query) use ($program) {
                $query->where('program_id', $program->id);
            }])
            ->distinct()
            ->get();
    }

    /**
     * Enroll a student in a program.
     */
    public function enrollStudent(Program $program, User $student): void
    {
        // For now, enrollment is implicit when a student submits an assignment
        // or receives a score. This method can be extended for explicit enrollment.
    }

    /**
     * Unenroll a student from a program.
     */
    public function unenrollStudent(Program $program, User $student): void
    {
        // Remove all student data related to this program
        $student->assignmentSubmissions()
            ->whereHas('assignment', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->delete();

        $student->scores()
            ->where('program_id', $program->id)
            ->delete();

        $student->certificates()
            ->where('program_id', $program->id)
            ->delete();
    }

    /**
     * Store cover art file.
     */
    private function storeCoverArt($file): string
    {
        return $file->store('programs/cover-art', 'public');
    }

    /**
     * Get programs for a specific teacher.
     */
    public function getTeacherPrograms(User $teacher): Collection
    {
        return Program::where('user_id', $teacher->id)
            ->with(['materials', 'assignments', 'schedules'])
            ->latest()
            ->get();
    }

    /**
     * Get programs available for a student.
     */
    public function getAvailablePrograms(User $student): Collection
    {
        return Program::where('tenant_id', $student->tenant_id)
            ->with(['user', 'materials'])
            ->latest()
            ->get();
    }

    /**
     * Check if student is enrolled in program.
     */
    public function isStudentEnrolled(Program $program, User $student): bool
    {
        return $student->assignmentSubmissions()
            ->whereHas('assignment', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->exists() ||
            $student->scores()
                ->where('program_id', $program->id)
                ->exists();
    }

    /**
     * Get student progress in program.
     */
    public function getStudentProgress(Program $program, User $student): array
    {
        $totalMaterials = $program->materials()->count();
        $totalAssignments = $program->assignments()->count();

        $completedAssignments = $student->assignmentSubmissions()
            ->whereHas('assignment', function ($query) use ($program) {
                $query->where('program_id', $program->id);
            })
            ->whereIn('status', ['submitted','completed','graded'])
            ->count();

        $averageScore = $student->scores()
            ->where('program_id', $program->id)
            ->avg('score') ?? 0;

        $totalItems = $totalMaterials + $totalAssignments;
        $completedItems = $totalMaterials + $completedAssignments; // Assuming all materials are "viewed"

        return [
            'total_materials' => $totalMaterials,
            'total_assignments' => $totalAssignments,
            'completed_assignments' => $completedAssignments,
            'average_score' => round($averageScore, 2),
            'progress_percentage' => $totalItems > 0 ? round(($completedItems / $totalItems) * 100, 2) : 0,
            'is_completed' => $program->isCompletedByStudent($student),
        ];
    }
}

