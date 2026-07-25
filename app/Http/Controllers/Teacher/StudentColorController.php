<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UsesGlobalToolbarFilters;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentColorController extends Controller
{
    use UsesGlobalToolbarFilters;

    public function index()
    {
        $user = Auth::user();

        // All students that have ever had a schedule with this teacher
        $students = User::whereIn('id', function ($q) use ($user) {
                $q->select('student_id')
                  ->from('schedules')
                  ->where('teacher_id', $user->id)
                  ->where('tenant_id', $user->tenant_id)
                  ->whereNotNull('student_id');
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $savedColors = DB::table('teacher_student_colors')
            ->where('teacher_id', $user->id)
            ->pluck('color', 'student_id')
            ->toArray();

        return view('teacher.settings.student-colors', compact('students', 'savedColors'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'colors'   => ['nullable', 'array'],
            'colors.*' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $user  = Auth::user();
        $colors = $request->input('colors', []);

        foreach ($colors as $studentId => $hex) {
            $hex = strtoupper(trim($hex));
            if (!preg_match('/^#[0-9A-F]{6}$/', $hex)) continue;

            DB::table('teacher_student_colors')->upsert(
                ['teacher_id' => $user->id, 'student_id' => (int) $studentId, 'color' => $hex],
                ['teacher_id', 'student_id'],
                ['color']
            );
        }

        return back()->with('success', 'Warna identitas siswa berhasil disimpan.');
    }
}
